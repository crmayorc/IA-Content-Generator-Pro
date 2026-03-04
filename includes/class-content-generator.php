<?php
/**
 * Content Generator Class - AI Content Generator Pro v1.2.1
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class AICGP_Content_Generator {
    
    private static ?AICGP_Content_Generator $instance = null;
    
    public static function get_instance(): AICGP_Content_Generator {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function generate(string $prompt, array $options = array()): array|WP_Error {
        $provider = isset($options['provider']) ? $options['provider'] : get_option('aicgp_default_provider', 'openai');
        $model = isset($options['model']) ? $options['model'] : get_option('aicgp_default_model', 'gpt-4');
        
        return AICGP_API_Manager::get_instance()->call($provider, $model, $prompt, $options);
    }
}
