<?php

namespace Core;

class ErrorHandler
{
    private static string $logPath;
    private static array $config = [];
    
    public static function init(array $config = [])
    {
        self::$config = $config;
        $logPath = $config['logging']['path'] ?? (__DIR__ . '/../storage/logs/app.log');
        self::$logPath = $logPath;
        $logDir = dirname($logPath);
        
        // Create logs directory if not exists
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        // Set error handlers
        set_error_handler([self::class, 'handleError']);
        set_exception_handler([self::class, 'handleException']);
        register_shutdown_function([self::class, 'handleShutdown']);
    }
    
    /**
     * Handle PHP errors
     */
    public static function handleError($level, $message, $file = '', $line = 0)
    {
        // Don't log suppressed errors (@)
        if (error_reporting() === 0) {
            return false;
        }
        
        // Ignore deprecation warnings in development
        if ($level === E_DEPRECATED || $level === E_USER_DEPRECATED) {
            return false;
        }
        
        throw new \ErrorException($message, 0, $level, $file, $line);
    }
    
    /**
     * Handle exceptions
     */
    public static function handleException($exception)
    {
        // Log the exception
        self::log($exception);
        
        // Check if headers have already been sent
        if (!headers_sent()) {
            http_response_code(500);
        }
        
        if (self::isDebugMode()) {
            // Show detailed error in debug mode
            echo self::renderDebugPage($exception);
        } else {
            // Show generic error page in production
            echo self::renderErrorPage();
        }
        
        exit(1);
    }
    
    /**
     * Handle fatal errors
     */
    public static function handleShutdown()
    {
        $error = error_get_last();
        
        if ($error && in_array($error['type'], [E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_PARSE])) {
            self::log(new \ErrorException(
                $error['message'],
                0,
                $error['type'],
                $error['file'],
                $error['line']
            ));
            
            if (!self::isDebugMode()) {
                echo self::renderErrorPage();
            }
        }
    }
    
    /**
     * Log error/exception
     */
    private static function log($exception)
    {
        $context = [
            'exception' => [
                'class' => get_class($exception),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString(),
            ]
        ];

        try {
            Logger::error($exception->getMessage(), $context);
        } catch (\Throwable $e) {
            self::fallbackLog($exception);
        }
    }
    
    /**
     * Check if debug mode is enabled
     */
    private static function isDebugMode()
    {
        if (!empty(self::$config)) {
            return (bool)(self::$config['debug'] ?? false);
        }

        $config = require __DIR__ . '/../config/app.php';
        return $config['debug'] ?? false;
    }
    
    /**
     * Render debug error page
     */
    private static function renderDebugPage($exception)
    {
        ob_start();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Error - <?= get_class($exception) ?></title>
            <style>
                body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
                .container { max-width: 1200px; margin: 0 auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .header { background: #DC2626; color: white; padding: 30px; }
                .header h1 { margin: 0; font-size: 24px; }
                .header p { margin: 10px 0 0; opacity: 0.9; }
                .content { padding: 30px; }
                .error-details { background: #FEF2F2; border-left: 4px solid #DC2626; padding: 20px; margin: 20px 0; border-radius: 4px; }
                .stack-trace { background: #1F2937; color: #E5E7EB; padding: 20px; border-radius: 4px; overflow-x: auto; font-family: 'Courier New', monospace; font-size: 13px; line-height: 1.6; }
                .file-line { color: #FCA5A5; }
                pre { margin: 0; white-space: pre-wrap; word-wrap: break-word; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>⚠️ <?= get_class($exception) ?></h1>
                    <p><?= htmlspecialchars($exception->getMessage()) ?></p>
                </div>
                <div class="content">
                    <div class="error-details">
                        <p><strong>File:</strong> <span class="file-line"><?= $exception->getFile() ?></span></p>
                        <p><strong>Line:</strong> <span class="file-line"><?= $exception->getLine() ?></span></p>
                    </div>
                    
                    <h3>Stack Trace:</h3>
                    <div class="stack-trace">
                        <pre><?= htmlspecialchars($exception->getTraceAsString()) ?></pre>
                    </div>
                </div>
            </div>
        </body>
        </html>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Render generic error page (production)
     */
    private static function renderErrorPage()
    {
        ob_start();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Bir Hata Oluştu</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f5f5f5; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
                .container { text-align: center; padding: 40px; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 500px; }
                h1 { color: #DC2626; font-size: 48px; margin: 0; }
                p { color: #666; margin: 20px 0; }
                a { display: inline-block; background: #3B82F6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin-top: 20px; }
                a:hover { background: #2563EB; }
            </style>
        </head>
        <body>
            <div class="container">
                <h1>😔</h1>
                <h2>Bir Hata Oluştu</h2>
                <p>Üzgünüz, bir şeyler yanlış gitti. Lütfen daha sonra tekrar deneyin.</p>
                <a href="/">Ana Sayfaya Dön</a>
            </div>
        </body>
        </html>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Log custom message
     */
    public static function logError($message, $context = [])
    {
        try {
            Logger::error($message, $context);
        } catch (\Throwable $e) {
            $exception = new \RuntimeException($message);
            self::fallbackLog($exception, $context);
        }
    }

    private static function fallbackLog($exception, $context = [])
    {
        $logFile = self::$logPath ?: (__DIR__ . '/../storage/logs/error.log');
        $dir = dirname($logFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $timestamp = date('Y-m-d H:i:s');
        $logMessage = sprintf(
            "[%s] %s: %s in %s:%d\nContext: %s\nStack trace:\n%s\n%s\n\n",
            $timestamp,
            get_class($exception),
            $exception->getMessage(),
            $exception->getFile(),
            $exception->getLine(),
            !empty($context) ? json_encode($context, JSON_PRETTY_PRINT) : '{}',
            $exception instanceof \Throwable ? $exception->getTraceAsString() : '',
            str_repeat('=', 80)
        );

        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }
}

