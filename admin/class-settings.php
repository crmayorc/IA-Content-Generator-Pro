<?php
/**
 * Settings Class - AI Content Generator Pro v1.2.1
 * 
 * @package AIContentGeneratorPro
 * @version 1.2.1
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class AICGP_Settings {
    
    private static ?AICGP_Settings $instance = null;
    private static string $option_name = 'aicgp_settings';
    
    public static function get_instance(): AICGP_Settings {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public static function get(?string $key = null, mixed $default = null): mixed {
        $settings = get_option(self::$option_name, array());
        
        if ($key === null) {
            return $settings;
        }
        
        return isset($settings[$key]) ? $settings[$key] : $default;
    }
    
    public static function set(string $key, mixed $value): bool {
        $settings = self::get();
        $settings[$key] = $value;
        return update_option(self::$option_name, $settings);
    }
    
    public static function delete(string $key): bool {
        $settings = self::get();
        if (isset($settings[$key])) {
            unset($settings[$key]);
            return update_option(self::$option_name, $settings);
        }
        return false;
    }
    
    public static function get_all(): array {
        return self::get();
    }
    
    public static function reset(): bool {
        return delete_option(self::$option_name);
    }
}
