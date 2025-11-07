<?php

namespace Core;

class TwoFactorAuth
{
    private static $secretLength = 32;
    private static $window = 1; // Allow 1 time step before/after current time
    
    /**
     * Generate a new 2FA secret
     */
    public static function generateSecret()
    {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = '';
        for ($i = 0; $i < self::$secretLength; $i++) {
            $secret .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $secret;
    }
    
    /**
     * Generate QR code URL for Google Authenticator
     */
    public static function getQRCodeUrl($email, $secret, $issuer = 'Pet Shop')
    {
        $url = sprintf(
            'otpauth://totp/%s:%s?secret=%s&issuer=%s',
            rawurlencode($issuer),
            rawurlencode($email),
            $secret,
            rawurlencode($issuer)
        );
        return $url;
    }
    
    /**
     * Generate QR code image URL using Google Charts API
     */
    public static function getQRCodeImageUrl($email, $secret, $issuer = 'Pet Shop')
    {
        $qrUrl = self::getQRCodeUrl($email, $secret, $issuer);
        return sprintf(
            'https://chart.googleapis.com/chart?chs=200x200&chld=M|0&cht=qr&chl=%s',
            urlencode($qrUrl)
        );
    }
    
    /**
     * Verify TOTP code
     */
    public static function verifyCode($secret, $code)
    {
        $timeSlice = floor(time() / 30);
        
        // Check current time slice and window
        for ($i = -self::$window; $i <= self::$window; $i++) {
            if (self::calculateCode($secret, $timeSlice + $i) === $code) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Calculate TOTP code for given secret and time slice
     */
    private static function calculateCode($secret, $timeSlice)
    {
        $secretKey = self::base32Decode($secret);
        $time = pack('N*', 0) . pack('N*', $timeSlice);
        $hm = hash_hmac('sha1', $time, $secretKey, true);
        $offset = ord($hm[19]) & 0xf;
        $code = (
            ((ord($hm[$offset + 0]) & 0x7f) << 24) |
            ((ord($hm[$offset + 1]) & 0xff) << 16) |
            ((ord($hm[$offset + 2]) & 0xff) << 8) |
            (ord($hm[$offset + 3]) & 0xff)
        ) % 1000000;
        
        return str_pad($code, 6, '0', STR_PAD_LEFT);
    }
    
    /**
     * Base32 decode
     */
    private static function base32Decode($secret)
    {
        $base32chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $base32charsFlipped = array_flip(str_split($base32chars));
        
        $paddingCharCount = substr_count($secret, '=');
        $allowedValues = array(6, 4, 3, 1, 0);
        if (!in_array($paddingCharCount, $allowedValues)) {
            return false;
        }
        
        for ($i = 0; $i < 4; $i++) {
            if ($paddingCharCount == $allowedValues[$i] &&
                substr($secret, -($allowedValues[$i])) != str_repeat('=', $allowedValues[$i])) {
                return false;
            }
        }
        
        $secret = str_replace('=', '', $secret);
        $secret = str_split($secret);
        $binaryString = '';
        
        for ($i = 0; $i < count($secret); $i = $i + 8) {
            $x = '';
            if (!in_array($secret[$i], $base32charsFlipped)) {
                return false;
            }
            for ($j = 0; $j < 8; $j++) {
                $x .= str_pad(base_convert(@$base32charsFlipped[@$secret[$i + $j]], 10, 2), 5, '0', STR_PAD_LEFT);
            }
            $eightBits = str_split($x, 8);
            for ($z = 0; $z < count($eightBits); $z++) {
                $binaryString .= (($y = chr(base_convert($eightBits[$z], 2, 10))) || ord($y) == 48) ? $y : '';
            }
        }
        
        return $binaryString;
    }
    
    /**
     * Generate backup codes
     */
    public static function generateBackupCodes($count = 10)
    {
        $codes = [];
        for ($i = 0; $i < $count; $i++) {
            $codes[] = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
        }
        return $codes;
    }
    
    /**
     * Verify backup code
     */
    public static function verifyBackupCode($backupCodes, $code)
    {
        $codes = json_decode($backupCodes, true);
        if (!$codes) {
            return false;
        }
        
        $key = array_search($code, $codes);
        if ($key !== false) {
            // Remove used backup code
            unset($codes[$key]);
            return json_encode(array_values($codes));
        }
        
        return false;
    }
    
    /**
     * Check if user has 2FA enabled
     */
    public static function isEnabled($user)
    {
        return $user->two_factor_enabled == 1;
    }
    
    /**
     * Enable 2FA for user
     */
    public static function enable($user, $secret, $backupCodes)
    {
        $db = Database::getInstance();
        return $db->query(
            "UPDATE users SET two_factor_secret = ?, two_factor_enabled = 1, two_factor_backup_codes = ?, two_factor_verified_at = ? WHERE id = ?",
            [$secret, json_encode($backupCodes), date('Y-m-d H:i:s'), $user->id]
        );
    }
    
    /**
     * Disable 2FA for user
     */
    public static function disable($user)
    {
        $db = Database::getInstance();
        return $db->query(
            "UPDATE users SET two_factor_secret = NULL, two_factor_enabled = 0, two_factor_backup_codes = NULL, two_factor_verified_at = NULL WHERE id = ?",
            [$user->id]
        );
    }
}
