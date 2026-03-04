<?php
/**
 * Token Optimizer Class - AI Content Generator Pro v1.2.1
 * 
 * Sistema avanzado de optimización de tokens para APIs de IA
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class AICGP_Token_Optimizer {
    
    private static ?AICGP_Token_Optimizer $instance = null;
    
    // Configuración de optimización
    private array $config = array(
        'max_tokens_default' => 2000,
        'max_tokens_blog' => 4000,
        'max_tokens_summary' => 500,
        'max_tokens_meta' => 160,
        'temperature_creative' => 0.8,
        'temperature_factual' => 0.3,
        'temperature_balanced' => 0.5,
        'cache_enabled' => true,
        'cache_ttl' => 3600,
        'compression_enabled' => true,
        'prompt_optimization' => true,
        'context_window_management' => true,
    );
    
    // Costos por 1K tokens (USD)
    private array $token_costs = array(
        'gpt-4' => array('input' => 0.03, 'output' => 0.06),
        'gpt-4-turbo' => array('input' => 0.01, 'output' => 0.03),
        'gpt-3.5-turbo' => array('input' => 0.0005, 'output' => 0.0015),
        'claude-3-opus' => array('input' => 0.015, 'output' => 0.075),
        'claude-3-sonnet' => array('input' => 0.003, 'output' => 0.015),
        'gemini-pro' => array('input' => 0.00025, 'output' => 0.0005),
    );
    
    // Contadores de uso
    private int $total_tokens_used = 0;
    private float $total_cost = 0.0;
    
    public static function get_instance(): AICGP_Token_Optimizer {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        $this->load_config();
        $this->load_usage_stats();
    }
    
    /**
     * Optimizar prompt antes de enviar
     */
    public function optimize_prompt(string $prompt, string $type = 'general'): array {
        $original_tokens = $this->estimate_tokens($prompt);
        $optimized_prompt = $prompt;
        
        if ($this->config['prompt_optimization']) {
            $optimized_prompt = $this->apply_optimizations($prompt, $type);
        }
        
        $optimized_tokens = $this->estimate_tokens($optimized_prompt);
        $saved_tokens = $original_tokens - $optimized_tokens;
        
        return array(
            'original_prompt' => $prompt,
            'optimized_prompt' => $optimized_prompt,
            'original_tokens' => $original_tokens,
            'optimized_tokens' => $optimized_tokens,
            'saved_tokens' => $saved_tokens,
            'savings_percent' => $original_tokens > 0 ? round(($saved_tokens / $original_tokens) * 100, 2) : 0,
        );
    }
    
    /**
     * Aplicar optimizaciones al prompt
     */
    private function apply_optimizations(string $prompt, string $type): string {
        // Eliminar espacios extras
        $prompt = preg_replace('/\s+/', ' ', $prompt);
        
        // Eliminar líneas vacías múltiples
        $prompt = preg_replace('/\n{3,}/', "\n\n", $prompt);
        
        // Optimizar según tipo
        switch ($type) {
            case 'blog':
                $prompt = $this->optimize_blog_prompt($prompt);
                break;
            case 'summary':
                $prompt = $this->optimize_summary_prompt($prompt);
                break;
            case 'meta':
                $prompt = $this->optimize_meta_prompt($prompt);
                break;
            case 'code':
                $prompt = $this->optimize_code_prompt($prompt);
                break;
        }
        
        return trim($prompt);
    }
    
    /**
     * Optimización específica para blogs
     */
    private function optimize_blog_prompt(string $prompt): string {
        // Comprimir instrucciones repetitivas
        $prompt = str_replace(
            array('Por favor,', 'Por favor', 'Necesito que', 'Quiero que'),
            '',
            $prompt
        );
        return $prompt;
    }
    
    /**
     * Optimización para resúmenes
     */
    private function optimize_summary_prompt(string $prompt): string {
        // Comprimir a formato conciso
        return $prompt;
    }
    
    /**
     * Optimización para meta tags
     */
    private function optimize_meta_prompt(string $prompt): string {
        // Limitar a caracteres esenciales
        if (strlen($prompt) > 200) {
            $prompt = substr($prompt, 0, 200);
        }
        return $prompt;
    }
    
    /**
     * Optimización para código
     */
    private function optimize_code_prompt(string $prompt): string {
        // Eliminar comentarios innecesarios en ejemplos
        return $prompt;
    }
    
    /**
     * Estimar tokens de un texto
     * Aproximación: ~4 caracteres = 1 token para español
     */
    public function estimate_tokens(string $text): int {
        $char_count = strlen($text);
        $word_count = str_word_count($text);
        
        // Promedio de ambas estimaciones para mayor precisión
        $tokens_by_char = (int) ($char_count / 4);
        $tokens_by_word = (int) ($word_count * 1.3);
        
        return (int) (($tokens_by_char + $tokens_by_word) / 2);
    }
    
    /**
     * Calcular costo estimado
     */
    public function estimate_cost(int $input_tokens, int $output_tokens, string $model): float {
        if (!isset($this->token_costs[$model])) {
            $model = 'gpt-3.5-turbo'; // Default al más económico
        }
        
        $costs = $this->token_costs[$model];
        $input_cost = ($input_tokens / 1000) * $costs['input'];
        $output_cost = ($output_tokens / 1000) * $costs['output'];
        
        return round($input_cost + $output_cost, 6);
    }
    
    /**
     * Obtener configuración óptima para tipo de contenido
     */
    public function get_optimal_config(string $content_type): array {
        $configs = array(
            'blog_post' => array(
                'max_tokens' => $this->config['max_tokens_blog'],
                'temperature' => $this->config['temperature_creative'],
                'top_p' => 0.9,
                'frequency_penalty' => 0.3,
                'presence_penalty' => 0.5,
            ),
            'product_description' => array(
                'max_tokens' => 500,
                'temperature' => $this->config['temperature_balanced'],
                'top_p' => 0.85,
                'frequency_penalty' => 0.2,
                'presence_penalty' => 0.3,
            ),
            'meta_description' => array(
                'max_tokens' => $this->config['max_tokens_meta'],
                'temperature' => $this->config['temperature_factual'],
                'top_p' => 0.7,
                'frequency_penalty' => 0.1,
                'presence_penalty' => 0.1,
            ),
            'social_media' => array(
                'max_tokens' => 280,
                'temperature' => $this->config['temperature_creative'],
                'top_p' => 0.95,
                'frequency_penalty' => 0.5,
                'presence_penalty' => 0.6,
            ),
            'email' => array(
                'max_tokens' => 1000,
                'temperature' => $this->config['temperature_balanced'],
                'top_p' => 0.8,
                'frequency_penalty' => 0.2,
                'presence_penalty' => 0.3,
            ),
            'summary' => array(
                'max_tokens' => $this->config['max_tokens_summary'],
                'temperature' => $this->config['temperature_factual'],
                'top_p' => 0.6,
                'frequency_penalty' => 0.0,
                'presence_penalty' => 0.0,
            ),
            'code' => array(
                'max_tokens' => 2000,
                'temperature' => 0.2,
                'top_p' => 0.5,
                'frequency_penalty' => 0.0,
                'presence_penalty' => 0.0,
            ),
        );
        
        return $configs[$content_type] ?? $configs['blog_post'];
    }
    
    /**
     * Gestionar ventana de contexto
     */
    public function manage_context_window(string $content, int $max_context = 4096): string {
        $current_tokens = $this->estimate_tokens($content);
        
        if ($current_tokens <= $max_context) {
            return $content;
        }
        
        // Estrategia de truncamiento inteligente
        $sentences = preg_split('/(?<=[.!?])\s+/', $content, -1, PREG_SPLIT_NO_EMPTY);
        $result = '';
        $current_length = 0;
        $max_chars = $max_context * 4; // ~4 chars per token
        
        foreach ($sentences as $sentence) {
            if ($current_length + strlen($sentence) <= $max_chars) {
                $result .= $sentence . ' ';
                $current_length += strlen($sentence) + 1;
            } else {
                break;
            }
        }
        
        return trim($result);
    }
    
    /**
     * Registrar uso de tokens
     */
    public function log_token_usage(array $data): void {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'aicgp_token_logs';
        
        // Crear tabla si no existe
        $this->maybe_create_token_table();
        
        $wpdb->insert(
            $table_name,
            array(
                'provider' => sanitize_text_field($data['provider'] ?? 'unknown'),
                'model' => sanitize_text_field($data['model'] ?? 'unknown'),
                'input_tokens' => intval($data['input_tokens'] ?? 0),
                'output_tokens' => intval($data['output_tokens'] ?? 0),
                'total_tokens' => intval($data['total_tokens'] ?? 0),
                'cost' => floatval($data['cost'] ?? 0),
                'content_type' => sanitize_text_field($data['content_type'] ?? 'general'),
                'optimized' => isset($data['optimized']) ? 1 : 0,
                'saved_tokens' => intval($data['saved_tokens'] ?? 0),
                'response_time' => floatval($data['response_time'] ?? 0),
                'created_at' => current_time('mysql'),
            ),
            array('%s', '%s', '%d', '%d', '%d', '%f', '%s', '%d', '%d', '%f', '%s')
        );
        
        $this->update_usage_stats($data);
    }
    
    /**
     * Crear tabla de logs de tokens
     */
    private function maybe_create_token_table(): void {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'aicgp_token_logs';
        
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
            $charset_collate = $wpdb->get_charset_collate();
            
            $sql = "CREATE TABLE $table_name (
                id bigint(20) NOT NULL AUTO_INCREMENT,
                provider varchar(50) NOT NULL,
                model varchar(100) NOT NULL,
                input_tokens int(11) DEFAULT 0,
                output_tokens int(11) DEFAULT 0,
                total_tokens int(11) DEFAULT 0,
                cost decimal(10,6) DEFAULT 0.000000,
                content_type varchar(50) DEFAULT 'general',
                optimized tinyint(1) DEFAULT 0,
                saved_tokens int(11) DEFAULT 0,
                response_time float DEFAULT 0,
                created_at datetime DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                KEY provider (provider),
                KEY model (model),
                KEY created_at (created_at)
            ) $charset_collate;";
            
            require_once ABSPATH . 'wp-admin/includes/upgrade.php';
            dbDelta($sql);
        }
    }
    
    /**
     * Actualizar estadísticas de uso
     */
    private function update_usage_stats(array $data): void {
        $stats = get_option('aicgp_token_stats', array(
            'total_tokens' => 0,
            'total_cost' => 0,
            'total_requests' => 0,
            'tokens_saved' => 0,
        ));
        
        $stats['total_tokens'] += intval($data['total_tokens'] ?? 0);
        $stats['total_cost'] += floatval($data['cost'] ?? 0);
        $stats['total_requests'] += 1;
        $stats['tokens_saved'] += intval($data['saved_tokens'] ?? 0);
        
        update_option('aicgp_token_stats', $stats);
    }
    
    /**
     * Obtener estadísticas de uso
     */
    public function get_usage_stats(string $period = 'month'): array {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'aicgp_token_logs';
        
        // Verificar si la tabla existe
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
            return $this->get_default_stats();
        }
        
        $date_condition = $this->get_date_condition($period);
        
        $stats = $wpdb->get_row(
            "SELECT 
                COUNT(*) as total_requests,
                SUM(input_tokens) as total_input_tokens,
                SUM(output_tokens) as total_output_tokens,
                SUM(total_tokens) as total_tokens,
                SUM(cost) as total_cost,
                SUM(saved_tokens) as total_saved,
                AVG(response_time) as avg_response_time
            FROM $table_name 
            WHERE $date_condition",
            ARRAY_A
        );
        
        return $stats ?: $this->get_default_stats();
    }
    
    /**
     * Obtener condición de fecha según período
     */
    private function get_date_condition(string $period): string {
        switch ($period) {
            case 'today':
                return "DATE(created_at) = CURDATE()";
            case 'week':
                return "created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
            case 'month':
                return "created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
            case 'year':
                return "created_at >= DATE_SUB(NOW(), INTERVAL 1 YEAR)";
            default:
                return "1=1";
        }
    }
    
    /**
     * Estadísticas por defecto
     */
    private function get_default_stats(): array {
        return array(
            'total_requests' => 0,
            'total_input_tokens' => 0,
            'total_output_tokens' => 0,
            'total_tokens' => 0,
            'total_cost' => 0.0,
            'total_saved' => 0,
            'avg_response_time' => 0,
        );
    }
    
    /**
     * Obtener uso por modelo
     */
    public function get_usage_by_model(string $period = 'month'): array {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'aicgp_token_logs';
        
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
            return array();
        }
        
        $date_condition = $this->get_date_condition($period);
        
        return $wpdb->get_results(
            "SELECT 
                model,
                provider,
                COUNT(*) as requests,
                SUM(total_tokens) as tokens,
                SUM(cost) as cost,
                AVG(response_time) as avg_time
            FROM $table_name 
            WHERE $date_condition
            GROUP BY model, provider
            ORDER BY tokens DESC",
            ARRAY_A
        );
    }
    
    /**
     * Obtener uso por día
     */
    public function get_daily_usage(int $days = 30): array {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'aicgp_token_logs';
        
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
            return array();
        }
        
        return $wpdb->get_results(
            $wpdb->prepare(
                "SELECT 
                    DATE(created_at) as date,
                    COUNT(*) as requests,
                    SUM(total_tokens) as tokens,
                    SUM(cost) as cost
                FROM $table_name 
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL %d DAY)
                GROUP BY DATE(created_at)
                ORDER BY date ASC",
                $days
            ),
            ARRAY_A
        );
    }
    
    /**
     * Cargar configuración
     */
    private function load_config(): void {
        $saved_config = get_option('aicgp_token_optimizer_config', array());
        $this->config = array_merge($this->config, $saved_config);
    }
    
    /**
     * Guardar configuración
     */
    public function save_config(array $config): bool {
        $this->config = array_merge($this->config, $config);
        return update_option('aicgp_token_optimizer_config', $this->config);
    }
    
    /**
     * Obtener configuración actual
     */
    public function get_config(): array {
        return $this->config;
    }
    
    /**
     * Cargar estadísticas de uso
     */
    private function load_usage_stats(): void {
        $stats = get_option('aicgp_token_stats', array());
        $this->total_tokens_used = $stats['total_tokens'] ?? 0;
        $this->total_cost = $stats['total_cost'] ?? 0.0;
    }
    
    /**
     * Obtener modelos disponibles con costos
     */
    public function get_available_models(): array {
        return array(
            'openai' => array(
                'name' => 'OpenAI',
                'models' => array(
                    'gpt-4' => array('name' => 'GPT-4', 'context' => 8192, 'cost_input' => 0.03, 'cost_output' => 0.06),
                    'gpt-4-turbo' => array('name' => 'GPT-4 Turbo', 'context' => 128000, 'cost_input' => 0.01, 'cost_output' => 0.03),
                    'gpt-3.5-turbo' => array('name' => 'GPT-3.5 Turbo', 'context' => 16385, 'cost_input' => 0.0005, 'cost_output' => 0.0015),
                ),
            ),
            'anthropic' => array(
                'name' => 'Anthropic',
                'models' => array(
                    'claude-3-opus' => array('name' => 'Claude 3 Opus', 'context' => 200000, 'cost_input' => 0.015, 'cost_output' => 0.075),
                    'claude-3-sonnet' => array('name' => 'Claude 3 Sonnet', 'context' => 200000, 'cost_input' => 0.003, 'cost_output' => 0.015),
                    'claude-3-haiku' => array('name' => 'Claude 3 Haiku', 'context' => 200000, 'cost_input' => 0.00025, 'cost_output' => 0.00125),
                ),
            ),
            'google' => array(
                'name' => 'Google AI',
                'models' => array(
                    'gemini-pro' => array('name' => 'Gemini Pro', 'context' => 32760, 'cost_input' => 0.00025, 'cost_output' => 0.0005),
                    'gemini-ultra' => array('name' => 'Gemini Ultra', 'context' => 32760, 'cost_input' => 0.0025, 'cost_output' => 0.0075),
                ),
            ),
            'groq' => array(
                'name' => 'Groq',
                'models' => array(
                    'llama2-70b' => array('name' => 'Llama 2 70B', 'context' => 4096, 'cost_input' => 0.0007, 'cost_output' => 0.0008),
                    'mixtral-8x7b' => array('name' => 'Mixtral 8x7B', 'context' => 32768, 'cost_input' => 0.00027, 'cost_output' => 0.00027),
                ),
            ),
        );
    }
    
    /**
     * Resetear estadísticas
     */
    public function reset_stats(): bool {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'aicgp_token_logs';
        
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name) {
            $wpdb->query("TRUNCATE TABLE $table_name");
        }
        
        return update_option('aicgp_token_stats', array(
            'total_tokens' => 0,
            'total_cost' => 0,
            'total_requests' => 0,
            'tokens_saved' => 0,
        ));
    }
}
