<?php

namespace Core;

class Mailer
{
    private static $config;
    
    public static function init()
    {
        self::$config = require __DIR__ . '/../config/app.php';
    }
    
    /**
     * Send email
     */
    public static function send($to, $subject, $template, $data = [])
    {
        if (!self::$config) {
            self::init();
        }
        
        // For development: Log emails instead of sending
        if (self::$config['debug'] ?? true) {
            return self::logEmail($to, $subject, $template, $data);
        }
        
        // TODO: Implement actual email sending with PHPMailer or similar
        // For now, just log
        return self::logEmail($to, $subject, $template, $data);
    }
    
    /**
     * Log email to file (development)
     */
    private static function logEmail($to, $subject, $template, $data)
    {
        $logDir = __DIR__ . '/../storage/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        $logFile = $logDir . '/emails.log';
        $timestamp = date('Y-m-d H:i:s');
        
        $content = self::renderTemplate($template, $data);
        
        $logEntry = sprintf(
            "[%s] TO: %s | SUBJECT: %s | TEMPLATE: %s\n%s\n\n",
            $timestamp,
            $to,
            $subject,
            $template,
            str_repeat('-', 80)
        );
        
        file_put_contents($logFile, $logEntry, FILE_APPEND);
        
        return true;
    }
    
    /**
     * Render email template
     */
    private static function renderTemplate($template, $data)
    {
        $templatePath = __DIR__ . '/../app/Views/emails/' . $template . '.php';
        
        if (!file_exists($templatePath)) {
            return "Template not found: $template";
        }
        
        extract($data);
        
        ob_start();
        include $templatePath;
        return ob_get_clean();
    }
    
    /**
     * Quick email methods
     */
    public static function sendOrderConfirmation($order, $user)
    {
        return self::send(
            $user->email,
            'Siparişiniz Alındı - #' . $order->order_number,
            'order-confirmation',
            ['order' => $order, 'user' => $user]
        );
    }
    
    public static function sendAppointmentConfirmation($appointment, $user, $vet)
    {
        return self::send(
            $user->email,
            'Randevu Onayı - ' . $vet->clinic_name,
            'appointment-confirmation',
            ['appointment' => $appointment, 'user' => $user, 'vet' => $vet]
        );
    }
    
    public static function sendPasswordReset($user, $token)
    {
        return self::send(
            $user->email,
            'Şifre Sıfırlama Talebi',
            'password-reset',
            ['user' => $user, 'token' => $token]
        );
    }
    
    public static function sendWelcomeEmail($user)
    {
        return self::send(
            $user->email,
            'Hoş Geldiniz - PetShop Marketplace',
            'welcome',
            ['user' => $user]
        );
    }
}

