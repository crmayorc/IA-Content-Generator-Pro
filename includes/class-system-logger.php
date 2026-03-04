<?php
/**
 * System Logger Class - AI Content Generator Pro v1.2.1
 * 
 * Sistema avanzado de logs para debugging y monitoreo
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class AICGP_System_Logger {
    
    private static ?AICGP_System_Logger $instance = null;
    
    // Niveles de log
    public const LEVEL_DEBUG = 'debug';
    public const LEVEL_INFO = 'info';
    public const LEVEL_WARNING = 'warning';
    public const LEVEL_ERROR = 'error';
    public const LEVEL_CRITICAL = 'critical';
    
    // Categorías de log
    public const CAT_API = 'api';
    public const CAT_TOKEN = 'token';
    public const CAT_CACHE = 'cache';
    public const CAT_SYSTEM = 'system';
    public const CAT_SECURITY = 'security';
    public const CAT_CONTENT = 'content';
    
    private string $version = '1.2.1';
    private bool $enabled = true;
    private int $max_entries = 1000;
    private int $retention_days = 30;
    
    public static function get_instance(): AICGP_System_Logger {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        $this->maybe_create_log_table();
        $this->load_settings();
        $this->schedule_cleanup();
    }
    
    /**
     * Crear tabla de logs
     */
    private function maybe_create_log_table(): void {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'aicgp_system_logs';
        
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
            $charset_collate = $wpdb->get_charset_collate();
            
            $sql = "CREATE TABLE $table_name (
                id bigint(20) NOT NULL AUTO_INCREMENT,
                level varchar(20) NOT NULL DEFAULT 'info',
                category varchar(50) NOT NULL DEFAULT 'system',
                message text NOT NULL,
                context longtext,
                user_id bigint(20) DEFAULT 0,
                ip_address varchar(45) DEFAULT '',
                user_agent varchar(255) DEFAULT '',
                request_uri varchar(500) DEFAULT '',
                created_at datetime DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                KEY level (level),
                KEY category (category),
                KEY created_at (created_at)
            ) $charset_collate;";
            
            require_once ABSPATH . 'wp-admin/includes/upgrade.php';
            dbDelta($sql);
        }
    }
    
    /**
     * Cargar configuración
     */
    private function load_settings(): void {
        $settings = get_option('aicgp_logger_settings', array());
        
        $this->enabled = $settings['enabled'] ?? true;
        $this->max_entries = $settings['max_entries'] ?? 1000;
        $this->retention_days = $settings['retention_days'] ?? 30;
    }
    
    /**
     * Programar limpieza automática
     */
    private function schedule_cleanup(): void {
        if (!wp_next_scheduled('aicgp_cleanup_logs')) {
            wp_schedule_event(time(), 'daily', 'aicgp_cleanup_logs');
        }
        
        add_action('aicgp_cleanup_logs', array($this, 'cleanup_old_logs'));
    }
    
    /**
     * Registrar entrada de log
     */
    public function log(string $message, string $level = self::LEVEL_INFO, string $category = self::CAT_SYSTEM, array $context = array()): bool {
        if (!$this->enabled) {
            return false;
        }
        
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'aicgp_system_logs';
        
        // Obtener datos del usuario actual
        $user_id = get_current_user_id();
        $ip_address = $this->get_client_ip();
        $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? substr(sanitize_text_field(wp_unslash($_SERVER['HTTP_USER_AGENT'])), 0, 255) : '';
        $request_uri = isset($_SERVER['REQUEST_URI']) ? sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'])) : '';
        
        $result = $wpdb->insert(
            $table_name,
            array(
                'level' => sanitize_text_field($level),
                'category' => sanitize_text_field($category),
                'message' => sanitize_text_field($message),
                'context' => wp_json_encode($context),
                'user_id' => $user_id,
                'ip_address' => $ip_address,
                'user_agent' => $user_agent,
                'request_uri' => substr($request_uri, 0, 500),
                'created_at' => current_time('mysql'),
            ),
            array('%s', '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s')
        );
        
        // También loguear en error_log de PHP si es error o crítico
        if (in_array($level, array(self::LEVEL_ERROR, self::LEVEL_CRITICAL), true)) {
            error_log("[AICGP v{$this->version}] " . strtoupper($level) . " [{$category}]: {$message}");
        }
        
        return $result !== false;
    }
    
    /**
     * Métodos de acceso rápido
     */
    public function debug(string $message, string $category = self::CAT_SYSTEM, array $context = array()): bool {
        return $this->log($message, self::LEVEL_DEBUG, $category, $context);
    }
    
    public function info(string $message, string $category = self::CAT_SYSTEM, array $context = array()): bool {
        return $this->log($message, self::LEVEL_INFO, $category, $context);
    }
    
    public function warning(string $message, string $category = self::CAT_SYSTEM, array $context = array()): bool {
        return $this->log($message, self::LEVEL_WARNING, $category, $context);
    }
    
    public function error(string $message, string $category = self::CAT_SYSTEM, array $context = array()): bool {
        return $this->log($message, self::LEVEL_ERROR, $category, $context);
    }
    
    public function critical(string $message, string $category = self::CAT_SYSTEM, array $context = array()): bool {
        return $this->log($message, self::LEVEL_CRITICAL, $category, $context);
    }
    
    /**
     * Log de API
     */
    public function api_log(string $provider, string $model, int $tokens, float $response_time, bool $success, array $details = array()): bool {
        return $this->log(
            "API Call: {$provider}/{$model} - {$tokens} tokens - " . round($response_time, 2) . "s - " . ($success ? 'Success' : 'Failed'),
            $success ? self::LEVEL_INFO : self::LEVEL_ERROR,
            self::CAT_API,
            array_merge(array(
                'provider' => $provider,
                'model' => $model,
                'tokens' => $tokens,
                'response_time' => $response_time,
                'success' => $success,
            ), $details)
        );
    }
    
    /**
     * Log de seguridad
     */
    public function security_log(string $event, string $details = '', array $context = array()): bool {
        return $this->log(
            "Security: {$event}" . ($details ? " - {$details}" : ''),
            self::LEVEL_WARNING,
            self::CAT_SECURITY,
            $context
        );
    }
    
    /**
     * Obtener logs
     */
    public function get_logs(array $args = array()): array {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'aicgp_system_logs';
        
        $defaults = array(
            'level' => '',
            'category' => '',
            'search' => '',
            'date_from' => '',
            'date_to' => '',
            'per_page' => 50,
            'page' => 1,
            'orderby' => 'created_at',
            'order' => 'DESC',
        );
        
        $args = wp_parse_args($args, $defaults);
        
        $where = array('1=1');
        
        if (!empty($args['level'])) {
            $where[] = $wpdb->prepare('level = %s', $args['level']);
        }
        
        if (!empty($args['category'])) {
            $where[] = $wpdb->prepare('category = %s', $args['category']);
        }
        
        if (!empty($args['search'])) {
            $where[] = $wpdb->prepare('message LIKE %s', '%' . $wpdb->esc_like($args['search']) . '%');
        }
        
        if (!empty($args['date_from'])) {
            $where[] = $wpdb->prepare('DATE(created_at) >= %s', $args['date_from']);
        }
        
        if (!empty($args['date_to'])) {
            $where[] = $wpdb->prepare('DATE(created_at) <= %s', $args['date_to']);
        }
        
        $where_clause = implode(' AND ', $where);
        
        // Validar orderby
        $allowed_orderby = array('id', 'level', 'category', 'created_at');
        $orderby = in_array($args['orderby'], $allowed_orderby, true) ? $args['orderby'] : 'created_at';
        $order = strtoupper($args['order']) === 'ASC' ? 'ASC' : 'DESC';
        
        $offset = ($args['page'] - 1) * $args['per_page'];
        
        return $wpdb->get_results(
            "SELECT * FROM $table_name 
            WHERE $where_clause 
            ORDER BY {$orderby} {$order} 
            LIMIT {$args['per_page']} 
            OFFSET {$offset}",
            ARRAY_A
        );
    }
    
    /**
     * Contar logs
     */
    public function count_logs(array $args = array()): int {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'aicgp_system_logs';
        
        $where = array('1=1');
        
        if (!empty($args['level'])) {
            $where[] = $wpdb->prepare('level = %s', $args['level']);
        }
        
        if (!empty($args['category'])) {
            $where[] = $wpdb->prepare('category = %s', $args['category']);
        }
        
        if (!empty($args['search'])) {
            $where[] = $wpdb->prepare('message LIKE %s', '%' . $wpdb->esc_like($args['search']) . '%');
        }
        
        $where_clause = implode(' AND ', $where);
        
        return (int) $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE $where_clause");
    }
    
    /**
     * Obtener estadísticas de logs
     */
    public function get_stats(): array {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'aicgp_system_logs';
        
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
            return $this->get_default_stats();
        }
        
        $stats = $wpdb->get_row(
            "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN level = 'error' THEN 1 ELSE 0 END) as errors,
                SUM(CASE WHEN level = 'warning' THEN 1 ELSE 0 END) as warnings,
                SUM(CASE WHEN level = 'critical' THEN 1 ELSE 0 END) as critical,
                SUM(CASE WHEN DATE(created_at) = CURDATE() THEN 1 ELSE 0 END) as today
            FROM $table_name",
            ARRAY_A
        );
        
        // Estadísticas por categoría
        $by_category = $wpdb->get_results(
            "SELECT category, COUNT(*) as count 
            FROM $table_name 
            GROUP BY category 
            ORDER BY count DESC 
            LIMIT 10",
            ARRAY_A
        );
        
        // Estadísticas por nivel
        $by_level = $wpdb->get_results(
            "SELECT level, COUNT(*) as count 
            FROM $table_name 
            GROUP BY level 
            ORDER BY count DESC",
            ARRAY_A
        );
        
        return array(
            'total' => (int) ($stats['total'] ?? 0),
            'errors' => (int) ($stats['errors'] ?? 0),
            'warnings' => (int) ($stats['warnings'] ?? 0),
            'critical' => (int) ($stats['critical'] ?? 0),
            'today' => (int) ($stats['today'] ?? 0),
            'by_category' => $by_category,
            'by_level' => $by_level,
        );
    }
    
    /**
     * Estadísticas por defecto
     */
    private function get_default_stats(): array {
        return array(
            'total' => 0,
            'errors' => 0,
            'warnings' => 0,
            'critical' => 0,
            'today' => 0,
            'by_category' => array(),
            'by_level' => array(),
        );
    }
    
    /**
     * Limpiar logs antiguos
     */
    public function cleanup_old_logs(): int {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'aicgp_system_logs';
        
        $result = $wpdb->query(
            $wpdb->prepare(
                "DELETE FROM $table_name WHERE created_at < DATE_SUB(NOW(), INTERVAL %d DAY)",
                $this->retention_days
            )
        );
        
        // También limitar a máximo de entradas
        $count = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
        
        if ($count > $this->max_entries) {
            $wpdb->query(
                $wpdb->prepare(
                    "DELETE FROM $table_name ORDER BY created_at ASC LIMIT %d",
                    $count - $this->max_entries
                )
            );
        }
        
        return (int) $result;
    }
    
    /**
     * Limpiar todos los logs
     */
    public function clear_all(): bool {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'aicgp_system_logs';
        
        return $wpdb->query("TRUNCATE TABLE $table_name") !== false;
    }
    
    /**
     * Exportar logs
     */
    public function export_logs(string $format = 'json', array $args = array()): string {
        $logs = $this->get_logs(array_merge($args, array('per_page' => 10000)));
        
        switch ($format) {
            case 'csv':
                return $this->export_csv($logs);
            case 'json':
            default:
                return wp_json_encode($logs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }
    }
    
    /**
     * Exportar a CSV
     */
    private function export_csv(array $logs): string {
        $output = '';
        
        if (!empty($logs)) {
            // Headers
            $output .= implode(',', array_keys($logs[0])) . "\n";
            
            // Data
            foreach ($logs as $log) {
                $row = array();
                foreach ($log as $value) {
                    $row[] = '"' . str_replace('"', '""', $value ?? '') . '"';
                }
                $output .= implode(',', $row) . "\n";
            }
        }
        
        return $output;
    }
    
    /**
     * Obtener IP del cliente
     */
    private function get_client_ip(): string {
        $ip = '';
        
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = sanitize_text_field(wp_unslash($_SERVER['HTTP_CLIENT_IP']));
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = sanitize_text_field(wp_unslash($_SERVER['HTTP_X_FORWARDED_FOR']));
        } elseif (!empty($_SERVER['REMOTE_ADDR'])) {
            $ip = sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR']));
        }
        
        return substr($ip, 0, 45);
    }
    
    /**
     * Guardar configuración
     */
    public function save_settings(array $settings): bool {
        $this->enabled = $settings['enabled'] ?? true;
        $this->max_entries = $settings['max_entries'] ?? 1000;
        $this->retention_days = $settings['retention_days'] ?? 30;
        
        return update_option('aicgp_logger_settings', array(
            'enabled' => $this->enabled,
            'max_entries' => $this->max_entries,
            'retention_days' => $this->retention_days,
        ));
    }
    
    /**
     * Obtener configuración
     */
    public function get_settings(): array {
        return array(
            'enabled' => $this->enabled,
            'max_entries' => $this->max_entries,
            'retention_days' => $this->retention_days,
        );
    }
}
