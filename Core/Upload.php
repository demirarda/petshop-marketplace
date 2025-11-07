<?php

namespace Core;

class Upload
{
    /**
     * Store a single uploaded file with validation
     *
     * @param array $file Single file array from $_FILES
     * @param array $options
     *  - destination (string) Absolute or relative path
     *  - relative_to (string) Base path for relative_path return value
     *  - public_url_base (string) Base URL for public_url return value
     *  - allowed_extensions (array)
     *  - allowed_mimes (array)
     *  - max_size (int) bytes
     *  - prefix (string) file name prefix
     *
     * @throws \RuntimeException
     */
    public static function store(array $file, array $options = []): array
    {
        if (!isset($file['error'])) {
            throw new \RuntimeException('Geçersiz dosya yükleme isteği.');
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException(self::uploadErrorMessage($file['error']));
        }

        $config = self::uploadConfig();

        $maxSize = $options['max_size'] ?? ($config['max_size'] ?? 5 * 1024 * 1024);
        if ($file['size'] > $maxSize) {
            throw new \RuntimeException('Dosya boyutu izin verilen sınırı aşıyor.');
        }

        $allowedExtensions = array_map('strtolower', $options['allowed_extensions'] ?? ($config['allowed_types'] ?? []));
        $originalExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        $detectedMime = self::detectMime($file['tmp_name'], $file['type'] ?? null);
        $allowedMimes = self::normalizeMimes($options['allowed_mimes'] ?? self::mimesForExtensions($allowedExtensions));

        if (!empty($allowedMimes) && !in_array($detectedMime, $allowedMimes, true)) {
            throw new \RuntimeException('Dosya türüne izin verilmiyor.');
        }

        $extension = $originalExtension;
        if (!empty($allowedExtensions) && !in_array($extension, $allowedExtensions, true)) {
            $fromMime = self::extensionFromMime($detectedMime);
            if ($fromMime && in_array($fromMime, $allowedExtensions, true)) {
                $extension = $fromMime;
            } else {
                throw new \RuntimeException('Dosya uzantısına izin verilmiyor.');
            }
        }

        if ($extension === '') {
            $extension = $originalExtension ?: ($allowedExtensions[0] ?? 'bin');
        }

        $destination = self::resolvePath($options['destination'] ?? ($config['upload_path'] ?? 'storage/uploads'));
        self::ensureDirectory($destination);

        $prefix = $options['prefix'] ?? 'file_';
        $filename = $prefix . bin2hex(random_bytes(12)) . '.' . $extension;
        $targetPath = $destination . DIRECTORY_SEPARATOR . $filename;

        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            throw new \RuntimeException('Dosya kaydedilemedi.');
        }

        @chmod($targetPath, 0644);

        $relativePath = $filename;
        if (!empty($options['relative_to'])) {
            $relativePath = ltrim(str_replace(
                rtrim(self::resolvePath($options['relative_to']), DIRECTORY_SEPARATOR),
                '',
                $targetPath
            ), DIRECTORY_SEPARATOR);
        }

        $publicUrl = null;
        if (!empty($options['public_url_base'])) {
            $publicUrl = rtrim($options['public_url_base'], '/') . '/' . str_replace(DIRECTORY_SEPARATOR, '/', $relativePath);
        }

        return [
            'filename' => $filename,
            'path' => $targetPath,
            'relative_path' => $relativePath,
            'mime' => $detectedMime,
            'size' => $file['size'],
            'original_name' => $file['name'],
            'public_url' => $publicUrl,
        ];
    }

    private static function uploadConfig(): array
    {
        static $config = null;
        if ($config === null) {
            $configFile = __DIR__ . '/../config/app.php';
            $config = file_exists($configFile) ? require $configFile : [];
            $config = $config['upload'] ?? [];
        }
        return $config;
    }

    private static function resolvePath(string $path): string
    {
        if (str_starts_with($path, '/')) {
            return rtrim($path, DIRECTORY_SEPARATOR);
        }

        return rtrim(dirname(__DIR__) . '/' . ltrim($path, '/'), DIRECTORY_SEPARATOR);
    }

    private static function ensureDirectory(string $path): void
    {
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }

        if (!is_writable($path)) {
            throw new \RuntimeException('Yükleme dizini yazılabilir değil.');
        }
    }

    private static function detectMime(string $tmpPath, ?string $fallback): string
    {
        if (class_exists(\finfo::class)) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($tmpPath);
            if ($mime !== false) {
                return strtolower($mime);
            }
        }

        if (!empty($fallback)) {
            return strtolower($fallback);
        }

        return 'application/octet-stream';
    }

    private static function normalizeMimes(array $mimes): array
    {
        return array_values(array_filter(array_map(fn($mime) => strtolower(trim($mime)), $mimes)));
    }

    private static function mimesForExtensions(array $extensions): array
    {
        $map = [
            'jpg' => ['image/jpeg'],
            'jpeg' => ['image/jpeg'],
            'png' => ['image/png'],
            'gif' => ['image/gif'],
            'webp' => ['image/webp'],
            'svg' => ['image/svg+xml'],
            'pdf' => ['application/pdf'],
            'doc' => ['application/msword'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
            'xls' => ['application/vnd.ms-excel'],
            'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
            'ppt' => ['application/vnd.ms-powerpoint'],
            'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation'],
            'mp4' => ['video/mp4'],
            'mov' => ['video/quicktime'],
            'avi' => ['video/x-msvideo'],
            'mp3' => ['audio/mpeg'],
            'wav' => ['audio/wav'],
        ];

        $mimes = [];
        foreach ($extensions as $ext) {
            $ext = strtolower($ext);
            if (isset($map[$ext])) {
                $mimes = array_merge($mimes, $map[$ext]);
            }
        }

        return array_unique($mimes);
    }

    private static function extensionFromMime(string $mime): ?string
    {
        $map = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            'image/svg+xml' => 'svg',
            'application/pdf' => 'pdf',
            'application/msword' => 'doc',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            'application/vnd.ms-excel' => 'xls',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
            'application/vnd.ms-powerpoint' => 'ppt',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'pptx',
            'video/mp4' => 'mp4',
            'video/quicktime' => 'mov',
            'video/x-msvideo' => 'avi',
            'audio/mpeg' => 'mp3',
            'audio/wav' => 'wav',
        ];

        return $map[$mime] ?? null;
    }

    private static function uploadErrorMessage(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE => 'Dosya boyutu sunucu limitini aşıyor.',
            UPLOAD_ERR_FORM_SIZE => 'Dosya boyutu form limitini aşıyor.',
            UPLOAD_ERR_PARTIAL => 'Dosya kısmen yüklendi.',
            UPLOAD_ERR_NO_FILE => 'Herhangi bir dosya seçilmedi.',
            UPLOAD_ERR_NO_TMP_DIR => 'Geçici dizin bulunamadı.',
            UPLOAD_ERR_CANT_WRITE => 'Dosya diske yazılamadı.',
            UPLOAD_ERR_EXTENSION => 'Dosya yüklemesi uzantı tarafından engellendi.',
            default => 'Dosya yükleme sırasında bilinmeyen bir hata oluştu.',
        };
    }
}

