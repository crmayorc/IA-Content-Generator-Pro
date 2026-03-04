<?php
/**
 * Logger Class - AI Content Generator Pro v1.2.1
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class AICGP_Logger {
    
    private static string $version = '1.2.1';
    
    public static function log(string $message, string $level = 'info'): void {
        if (defined('WP_DEBUG') && WP_DEBUG === true) {
            error_log('[AICGP v' . self::$version . '] ' . strtoupper($level) . ': ' . $message);
        }
    }
    
    public static function info(string $message): void {
        self::log($message, 'info');
    }
    
    public static function warning(string $message): void {
        self::log($message, 'warning');
    }
    
    public static function error(string $message): void {
        self::log($message, 'error');
    }
    
    public static function debug(string $message): void {
        if (defined('WP_DEBUG') && WP_DEBUG === true) {
            self::log($message, 'debug');
        }
    }
}
