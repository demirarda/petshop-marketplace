<?php

namespace Core;

class Logger
{
    private static ?\Monolog\Logger $logger = null;
    private static array $config = [];
    private static bool $monologAvailable = false;
    private static string $fallbackPath = '';

    public static function init(array $config = []): void
    {
        if (self::$logger !== null) {
            return;
        }

        self::$config = $config;

        $path = self::resolvePath($config['path'] ?? dirname(__DIR__) . '/storage/logs/app.log');
        self::$fallbackPath = $path;
        self::ensureDirectory(dirname($path));

        if (!class_exists(\Monolog\Logger::class)) {
            self::$monologAvailable = false;
            return;
        }

        self::$monologAvailable = true;

        $channel = $config['channel'] ?? 'app';
        $level = self::mapLevel($config['level'] ?? 'info');
        $days = (int)($config['days'] ?? 14);
        $useStdout = (bool)($config['use_stdout'] ?? false);

        $logger = new \Monolog\Logger($channel);
        $logger->pushProcessor(new \Monolog\Processor\UidProcessor());
        $logger->pushProcessor(new \Monolog\Processor\IntrospectionProcessor());

        $handler = ($config['channel'] ?? 'daily') === 'daily'
            ? new \Monolog\Handler\RotatingFileHandler($path, max($days, 1), $level, true, 0644)
            : new \Monolog\Handler\StreamHandler($path, $level, true, 0644);

        $handler->setFormatter(self::formatter());
        $logger->pushHandler($handler);

        if ($useStdout) {
            $stdoutHandler = new \Monolog\Handler\StreamHandler('php://stdout', $level, true, 0644);
            $stdoutHandler->setFormatter(self::formatter());
            $logger->pushHandler($stdoutHandler);
        }

        self::$logger = $logger;
    }

    public static function get(): ?\Monolog\Logger
    {
        if (!self::$monologAvailable) {
            return null;
        }

        if (self::$logger === null) {
            self::init();
        }

        return self::$logger;
    }

    public static function emergency(string|\Stringable $message, array $context = []): void
    {
        self::log('emergency', $message, $context);
    }

    public static function alert(string|\Stringable $message, array $context = []): void
    {
        self::log('alert', $message, $context);
    }

    public static function critical(string|\Stringable $message, array $context = []): void
    {
        self::log('critical', $message, $context);
    }

    public static function error(string|\Stringable $message, array $context = []): void
    {
        self::log('error', $message, $context);
    }

    public static function warning(string|\Stringable $message, array $context = []): void
    {
        self::log('warning', $message, $context);
    }

    public static function notice(string|\Stringable $message, array $context = []): void
    {
        self::log('notice', $message, $context);
    }

    public static function info(string|\Stringable $message, array $context = []): void
    {
        self::log('info', $message, $context);
    }

    public static function debug(string|\Stringable $message, array $context = []): void
    {
        self::log('debug', $message, $context);
    }

    private static function log(string $level, string|\Stringable $message, array $context = []): void
    {
        if (self::$monologAvailable && self::get() !== null) {
            self::$logger?->$level((string)$message, $context);
            return;
        }

        self::fallbackLog($level, (string)$message, $context);
    }

    private static function formatter(): \Monolog\Formatter\LineFormatter
    {
        $format = "[%datetime%] %channel%.%level_name%: %message% %context% %extra%\n";
        return new \Monolog\Formatter\LineFormatter($format, 'Y-m-d H:i:s', true, true);
    }

    private static function mapLevel(string $level): int
    {
        return match (strtolower($level)) {
            'debug' => \Monolog\Logger::DEBUG,
            'info' => \Monolog\Logger::INFO,
            'notice' => \Monolog\Logger::NOTICE,
            'warning' => \Monolog\Logger::WARNING,
            'error' => \Monolog\Logger::ERROR,
            'critical' => \Monolog\Logger::CRITICAL,
            'alert' => \Monolog\Logger::ALERT,
            'emergency' => \Monolog\Logger::EMERGENCY,
            default => \Monolog\Logger::INFO,
        };
    }

    private static function resolvePath(string $path): string
    {
        if ($path === '') {
            return dirname(__DIR__) . '/storage/logs/app.log';
        }

        if (str_starts_with($path, '/')) {
            return $path;
        }

        return dirname(__DIR__) . '/' . ltrim($path, '/');
    }

    private static function ensureDirectory(string $dir): void
    {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        if (!is_writable($dir)) {
            throw new \RuntimeException("Log dizini yazılabilir değil: {$dir}");
        }
    }

    private static function fallbackLog(string $level, string $message, array $context = []): void
    {
        $timestamp = date('Y-m-d H:i:s');
        $contextStr = !empty($context) ? json_encode($context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '';
        $logMessage = sprintf("[%s] %s: %s %s\n", $timestamp, strtoupper($level), $message, $contextStr);
        file_put_contents(self::$fallbackPath, $logMessage, FILE_APPEND);
    }
}

