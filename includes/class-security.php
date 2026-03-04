<?php
/**
 * Security Class - AI Content Generator Pro v1.2.1
 * 
 * Clase de seguridad para protección del plugin
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class AICGP_Security {
    
    private static ?AICGP_Security $instance = null;
    
    // Nonce actions
    public const NONCE_AJAX = 'aicgp_ajax_nonce';
    public const NONCE_SETTINGS = 'aicgp_settings_nonce';
    public const NONCE_PROVIDER = 'aicgp_provider_action';
    public const NONCE_TEMPLATE = 'aicgp_template_action';
    
    // Rate limiting
    private array $rate_limits = array();
    private int $max_requests_per_minute = 60;
    
    public static function get_instance(): AICGP_Security {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('plugins_loaded', array($this, 'init_security_measures'));
    }
    
    /**
     * Inicializar medidas de seguridad
     */
    public function init_security_measures(): void {
        // Sanitización automática de inputs
        add_filter('aicgp_sanitize_input', array($this, 'sanitize_input'));
        
        // Validación de nonces en AJAX
        add_action('wp_ajax_aicgp_verify_nonce', array($this, 'ajax_verify_nonce'));
    }
    
    /**
     * Crear nonce
     */
    public static function create_nonce(string $action = self::NONCE_AJAX): string {
        return wp_create_nonce($action);
    }
    
    /**
     * Verificar nonce
     */
    public static function verify_nonce(string $nonce, string $action = self::NONCE_AJAX): bool {
        return wp_verify_nonce($nonce, $action) !== false;
    }
    
    /**
     * Verificar permisos de administrador
     */
    public static function verify_admin_permissions(): bool {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array(
                'message' => __('Permisos insuficientes', 'ai-content-generator-pro'),
                'code' => 'forbidden'
            ));
            exit;
        }
        return true;
    }
    
    /**
     * Sanitizar input genérico
     */
    public function sanitize_input(mixed $input, string $type = 'text'): mixed {
        if (is_array($input)) {
            return array_map(function($item) use ($type) {
                return $this->sanitize_input($item, $type);
            }, $input);
        }
        
        switch ($type) {
            case 'email':
                return sanitize_email($input);
            case 'url':
                return esc_url_raw($input);
            case 'int':
                return intval($input);
            case 'float':
                return floatval($input);
            case 'bool':
                return filter_var($input, FILTER_VALIDATE_BOOLEAN);
            case 'textarea':
                return sanitize_textarea_field($input);
            case 'html':
                return wp_kses_post($input);
            case 'key':
                return sanitize_key($input);
            case 'text':
            default:
                return sanitize_text_field($input);
        }
    }
    
    /**
     * Verificar rate limiting
     */
    public function check_rate_limit(string $action = 'default'): bool {
        $ip = $this->get_client_ip();
        $key = $action . '_' . $ip;
        $current_time = time();
        
        if (!isset($this->rate_limits[$key])) {
            $this->rate_limits[$key] = array(
                'count' => 1,
                'reset_at' => $current_time + 60
            );
            return true;
        }
        
        if ($current_time > $this->rate_limits[$key]['reset_at']) {
            $this->rate_limits[$key] = array(
                'count' => 1,
                'reset_at' => $current_time + 60
            );
            return true;
        }
        
        if ($this->rate_limits[$key]['count'] >= $this->max_requests_per_minute) {
            AICGP_System_Logger::get_instance()->security_log(
                'Rate limit exceeded',
                "Action: $action, IP: $ip"
            );
            return false;
        }
        
        $this->rate_limits[$key]['count']++;
        return true;
    }
    
    /**
     * Obtener IP del cliente de forma segura
     */
    public function get_client_ip(): string {
        $ip = '';
        
        $headers = array(
            'HTTP_CF_CONNECTING_IP',     // Cloudflare
            'HTTP_X_FORWARDED_FOR',      // Proxy
            'HTTP_X_REAL_IP',            // Nginx
            'HTTP_CLIENT_IP',            // General
            'REMOTE_ADDR',               // Direct
        );
        
        foreach ($headers as $header) {
            if (!empty($_SERVER[$header])) {
                $ip = sanitize_text_field(wp_unslash($_SERVER[$header]));
                // Si hay múltiples IPs, tomar la primera
                if (strpos($ip, ',') !== false) {
                    $ips = explode(',', $ip);
                    $ip = trim($ips[0]);
                }
                break;
            }
        }
        
        // Validar IP
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return substr($ip, 0, 45);
        }
        
        return '0.0.0.0';
    }
    
    /**
     * Escape seguro para atributos HTML
     */
    public static function esc_attr(mixed $value): string {
        return esc_attr((string) $value);
    }
    
    /**
     * Escape seguro para HTML
     */
    public static function esc_html(mixed $value): string {
        return esc_html((string) $value);
    }
    
    /**
     * Escape seguro para URLs
     */
    public static function esc_url(string $url): string {
        return esc_url($url);
    }
    
    /**
     * Escape para JavaScript
     */
    public static function esc_js(string $value): string {
        return esc_js($value);
    }
    
    /**
     * Validar API Key
     */
    public static function validate_api_key(string $api_key, string $provider): array {
        $patterns = array(
            'openai' => '/^sk-[a-zA-Z0-9]{20,}$/',
            'anthropic' => '/^sk-ant-[a-zA-Z0-9-]{20,}$/',
            'google' => '/^AIza[a-zA-Z0-9_-]{35}$/',
            'groq' => '/^gsk_[a-zA-Z0-9]{20,}$/',
        );
        
        $result = array(
            'valid' => false,
            'message' => '',
            'masked' => '',
        );
        
        if (empty($api_key)) {
            $result['message'] = __('API Key vacía', 'ai-content-generator-pro');
            return $result;
        }
        
        // Sanitizar
        $api_key = sanitize_text_field($api_key);
        
        // Verificar patrón si existe
        if (isset($patterns[$provider])) {
            if (!preg_match($patterns[$provider], $api_key)) {
                $result['message'] = sprintf(
                    __('Formato de API Key inválido para %s', 'ai-content-generator-pro'),
                    strtoupper($provider)
                );
                return $result;
            }
        }
        
        // Enmascarar para mostrar
        $length = strlen($api_key);
        if ($length > 10) {
            $result['masked'] = substr($api_key, 0, 7) . str_repeat('*', $length - 14) . substr($api_key, -7);
        } else {
            $result['masked'] = str_repeat('*', $length);
        }
        
        $result['valid'] = true;
        $result['message'] = __('API Key válida', 'ai-content-generator-pro');
        
        return $result;
    }
    
    /**
     * AJAX: Verificar nonce
     */
    public function ajax_verify_nonce(): void {
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        
        if (self::verify_nonce($nonce)) {
            wp_send_json_success(array('valid' => true));
        } else {
            wp_send_json_error(array('valid' => false, 'message' => 'Nonce inválido'));
        }
    }
    
    /**
     * Generar token CSRF
     */
    public static function generate_csrf_token(): string {
        if (!isset($_SESSION)) {
            session_start();
        }
        
        $token = bin2hex(random_bytes(32));
        $_SESSION['aicgp_csrf_token'] = $token;
        
        return $token;
    }
    
    /**
     * Verificar token CSRF
     */
    public static function verify_csrf_token(string $token): bool {
        if (!isset($_SESSION)) {
            session_start();
        }
        
        if (!isset($_SESSION['aicgp_csrf_token'])) {
            return false;
        }
        
        return hash_equals($_SESSION['aicgp_csrf_token'], $token);
    }
    
    /**
     * Log de actividad sospechosa
     */
    public static function log_suspicious_activity(string $activity, array $context = array()): void {
        $logger = AICGP_System_Logger::get_instance();
        $logger->security_log($activity, '', array_merge($context, array(
            'ip' => self::get_instance()->get_client_ip(),
            'user_agent' => isset($_SERVER['HTTP_USER_AGENT']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_USER_AGENT'])) : '',
            'request_uri' => isset($_SERVER['REQUEST_URI']) ? sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'])) : '',
        )));
    }
}
