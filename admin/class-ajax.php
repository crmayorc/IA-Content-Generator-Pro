<?php
/**
 * AJAX Handler - AI Content Generator Pro v1.2.1
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class AICGP_Ajax {
    
    private static ?AICGP_Ajax $instance = null;
    
    public static function get_instance(): AICGP_Ajax {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        // Core actions
        add_action('wp_ajax_aicgp_generate_content', array($this, 'generate_content'));
        add_action('wp_ajax_aicgp_generate_blog', array($this, 'generate_blog'));
        add_action('wp_ajax_aicgp_test_provider', array($this, 'test_provider'));
        add_action('wp_ajax_aicgp_auto_connect', array($this, 'auto_connect'));
        add_action('wp_ajax_aicgp_save_settings', array($this, 'save_settings'));
        
        // Token optimization
        add_action('wp_ajax_aicgp_estimate_tokens', array($this, 'estimate_tokens'));
        add_action('wp_ajax_aicgp_get_optimal_config', array($this, 'get_optimal_config'));
        
        // System actions
        add_action('wp_ajax_aicgp_create_tables', array($this, 'create_tables'));
        add_action('wp_ajax_aicgp_clear_cache', array($this, 'clear_cache'));
        add_action('wp_ajax_aicgp_clear_logs', array($this, 'clear_logs'));
        add_action('wp_ajax_aicgp_reset_stats', array($this, 'reset_stats'));
        
        // Export
        add_action('wp_ajax_aicgp_export_history', array($this, 'export_history'));
        add_action('wp_ajax_aicgp_export_logs', array($this, 'export_logs'));
    }
    
    private function verify_nonce(): void {
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        if (!wp_verify_nonce($nonce, 'aicgp_ajax_nonce')) {
            wp_send_json_error(array('message' => __('Invalid nonce', 'ai-content-generator-pro')));
        }
    }
    
    private function verify_permissions(): void {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Insufficient permissions', 'ai-content-generator-pro')));
        }
    }
    
    public function generate_content(): void {
        $this->verify_nonce();
        $this->verify_permissions();
        
        $keyword = isset($_POST['keyword']) ? sanitize_text_field(wp_unslash($_POST['keyword'])) : '';
        $instructions = isset($_POST['instructions']) ? sanitize_textarea_field(wp_unslash($_POST['instructions'])) : '';
        $model = isset($_POST['model']) ? sanitize_text_field(wp_unslash($_POST['model'])) : 'gpt-3.5-turbo';
        $type = isset($_POST['type']) ? sanitize_text_field(wp_unslash($_POST['type'])) : 'blog';
        
        if (empty($keyword)) {
            wp_send_json_error(array('message' => __('Keyword is required', 'ai-content-generator-pro')));
        }
        
        $token_optimizer = AICGP_Token_Optimizer::get_instance();
        $optimal_config = $token_optimizer->get_optimal_config($type . '_post');
        
        // Estimate tokens
        $prompt = "Escribe un artículo sobre: {$keyword}. {$instructions}";
        $optimization = $token_optimizer->optimize_prompt($prompt, $type);
        
        // Simulate content generation (replace with actual API call)
        $content = $this->simulate_content_generation($keyword, $instructions);
        $tokens_used = $token_optimizer->estimate_tokens($content);
        $cost = $token_optimizer->estimate_cost($optimization['optimized_tokens'], $tokens_used, $model);
        
        // Log token usage
        $token_optimizer->log_token_usage(array(
            'provider' => 'openai',
            'model' => $model,
            'input_tokens' => $optimization['optimized_tokens'],
            'output_tokens' => $tokens_used,
            'total_tokens' => $optimization['optimized_tokens'] + $tokens_used,
            'cost' => $cost,
            'content_type' => $type,
            'optimized' => 1,
            'saved_tokens' => $optimization['saved_tokens'],
            'response_time' => 2.5,
        ));
        
        AICGP_System_Logger::get_instance()->api_log('openai', $model, $tokens_used, 2.5, true);
        
        wp_send_json_success(array(
            'content' => $content,
            'tokens' => $tokens_used,
            'cost' => $cost,
            'saved_tokens' => $optimization['saved_tokens'],
        ));
    }
    
    public function generate_blog(): void {
        $this->verify_nonce();
        $this->verify_permissions();
        
        $title = isset($_POST['title']) ? sanitize_text_field(wp_unslash($_POST['title'])) : '';
        $keyword = isset($_POST['keyword']) ? sanitize_text_field(wp_unslash($_POST['keyword'])) : '';
        $category = isset($_POST['category']) ? intval($_POST['category']) : 0;
        $length = isset($_POST['length']) ? intval($_POST['length']) : 2500;
        
        if (empty($title) && empty($keyword)) {
            wp_send_json_error(array('message' => __('Title or keyword is required', 'ai-content-generator-pro')));
        }
        
        $content = $this->simulate_content_generation($title ?: $keyword, '');
        
        // Create post
        $post_data = array(
            'post_title' => $title ?: $keyword,
            'post_content' => $content,
            'post_status' => 'draft',
            'post_author' => get_current_user_id(),
            'post_category' => $category ? array($category) : array(),
        );
        
        $post_id = wp_insert_post($post_data);
        
        if (is_wp_error($post_id)) {
            wp_send_json_error(array('message' => $post_id->get_error_message()));
        }
        
        add_post_meta($post_id, '_aicgp_generated', '1');
        add_post_meta($post_id, '_aicgp_keyword', $keyword);
        
        AICGP_System_Logger::get_instance()->info('Blog generado: ' . $title, 'content', array('post_id' => $post_id));
        
        wp_send_json_success(array(
            'post_id' => $post_id,
            'edit_url' => get_edit_post_link($post_id, 'raw'),
        ));
    }
    
    public function test_provider(): void {
        $this->verify_nonce();
        $this->verify_permissions();
        
        $provider_id = isset($_POST['provider_id']) ? sanitize_text_field(wp_unslash($_POST['provider_id'])) : '';
        
        $providers = get_option('aicgp_providers', array());
        
        foreach ($providers as $key => $provider) {
            if (isset($provider['id']) && $provider['id'] === $provider_id) {
                // Simulate connection test
                $providers[$key]['connected'] = true;
                $providers[$key]['last_check'] = current_time('mysql');
                update_option('aicgp_providers', $providers);
                
                AICGP_System_Logger::get_instance()->info('Proveedor conectado: ' . $provider['name'], 'api');
                
                wp_send_json_success(array(
                    'connected' => true,
                    'message' => 'Conexión exitosa',
                    'provider' => $provider_id,
                ));
            }
        }
        
        wp_send_json_error(array('message' => __('Provider not found', 'ai-content-generator-pro')));
    }
    
    public function auto_connect(): void {
        $this->verify_nonce();
        $this->verify_permissions();
        
        $providers = get_option('aicgp_providers', array());
        $connected = array();
        
        foreach ($providers as $key => $provider) {
            // Simulate connection test
            $providers[$key]['connected'] = true;
            $providers[$key]['last_check'] = current_time('mysql');
            
            if (isset($provider['id'])) {
                $connected[] = $provider['id'];
            }
        }
        
        update_option('aicgp_providers', $providers);
        
        wp_send_json_success(array(
            'connected' => $connected,
            'total' => count($providers),
            'available' => count($connected),
        ));
    }
    
    public function save_settings(): void {
        $this->verify_nonce();
        $this->verify_permissions();
        
        parse_str(isset($_POST['settings']) ? wp_unslash($_POST['settings']) : '', $settings_array);
        
        $sanitized = array();
        foreach ($settings_array as $key => $value) {
            $sanitized[sanitize_key($key)] = sanitize_text_field($value);
        }
        
        update_option('aicgp_settings', $sanitized);
        
        AICGP_System_Logger::get_instance()->info('Configuración guardada', 'system');
        
        wp_send_json_success(array('message' => __('Settings saved', 'ai-content-generator-pro')));
    }
    
    public function estimate_tokens(): void {
        $this->verify_nonce();
        
        $text = isset($_POST['text']) ? wp_unslash($_POST['text']) : '';
        $optimizer = AICGP_Token_Optimizer::get_instance();
        
        wp_send_json_success(array(
            'tokens' => $optimizer->estimate_tokens($text),
        ));
    }
    
    public function get_optimal_config(): void {
        $this->verify_nonce();
        
        $type = isset($_POST['type']) ? sanitize_text_field(wp_unslash($_POST['type'])) : 'blog_post';
        $optimizer = AICGP_Token_Optimizer::get_instance();
        
        wp_send_json_success($optimizer->get_optimal_config($type));
    }
    
    public function create_tables(): void {
        $this->verify_nonce();
        $this->verify_permissions();
        
        aicgp_activate();
        
        wp_send_json_success(array('message' => 'Tables created'));
    }
    
    public function clear_cache(): void {
        $this->verify_nonce();
        $this->verify_permissions();
        
        AICGP_Cache::flush();
        
        wp_send_json_success(array('message' => 'Cache cleared'));
    }
    
    public function clear_logs(): void {
        $this->verify_nonce();
        $this->verify_permissions();
        
        AICGP_System_Logger::get_instance()->clear_all();
        
        wp_send_json_success(array('message' => 'Logs cleared'));
    }
    
    public function reset_stats(): void {
        $this->verify_nonce();
        $this->verify_permissions();
        
        AICGP_Token_Optimizer::get_instance()->reset_stats();
        
        wp_send_json_success(array('message' => 'Stats reset'));
    }
    
    public function export_history(): void {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }
        
        $logger = AICGP_System_Logger::get_instance();
        $data = $logger->export_logs('json');
        
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="aicgp-history-' . date('Y-m-d') . '.json"');
        echo $data;
        exit;
    }
    
    public function export_logs(): void {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }
        
        $logger = AICGP_System_Logger::get_instance();
        $data = $logger->export_logs('json');
        
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="aicgp-logs-' . date('Y-m-d') . '.json"');
        echo $data;
        exit;
    }
    
    private function simulate_content_generation(string $keyword, string $instructions): string {
        // Simulated content - replace with actual API call
        $content = "<h2>Introducción a {$keyword}</h2>\n\n";
        $content .= "<p>En este artículo exploraremos todo lo relacionado con {$keyword}. ";
        
        if (!empty($instructions)) {
            $content .= "Nos enfocaremos en: {$instructions}. ";
        }
        
        $content .= "Este tema es fundamental para comprender el panorama actual de la industria.</p>\n\n";
        
        $content .= "<h2>¿Qué es {$keyword}?</h2>\n\n";
        $content .= "<p>{$keyword} se refiere a un conjunto de técnicas y metodologías que permiten optimizar procesos y mejorar resultados. ";
        $content .= "En los últimos años, ha cobrado especial relevancia debido a los avances tecnológicos y las nuevas demandas del mercado.</p>\n\n";
        
        $content .= "<h2>Beneficios principales</h2>\n\n";
        $content .= "<ul>\n";
        $content .= "<li><strong>Mejora la eficiencia:</strong> Permite optimizar recursos y tiempo.</li>\n";
        $content .= "<li><strong>Aumenta la productividad:</strong> Los equipos pueden enfocarse en tareas de mayor valor.</li>\n";
        $content .= "<li><strong>Reduce costos:</strong> La automatización de procesos genera ahorros significativos.</li>\n";
        $content .= "<li><strong>Mejora la calidad:</strong> Los resultados son más consistentes y predecibles.</li>\n";
        $content .= "</ul>\n\n";
        
        $content .= "<h2>Conclusión</h2>\n\n";
        $content .= "<p>{$keyword} representa una oportunidad única para transformar la manera en que trabajamos. ";
        $content .= "Implementar estas estrategias puede marcar la diferencia entre el éxito y el estancamiento.</p>";
        
        return $content;
    }
}
