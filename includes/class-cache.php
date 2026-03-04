<?php
/**
 * Cache Class - AI Content Generator Pro v1.2.1
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class AICGP_Cache {
    
    private static string $prefix = 'aicgp_cache_';
    
    public static function get(string $key): mixed {
        return get_transient(self::$prefix . $key);
    }
    
    public static function set(string $key, mixed $value, int $expiration = 3600): bool {
        return set_transient(self::$prefix . $key, $value, $expiration);
    }
    
    public static function delete(string $key): bool {
        return delete_transient(self::$prefix . $key);
    }
    
    public static function flush(): void {
        // Flush all plugin cache
        global $wpdb;
        $wpdb->query(
            $wpdb->prepare(
                "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",
                '_transient_' . self::$prefix . '%'
            )
        );
    }
}
