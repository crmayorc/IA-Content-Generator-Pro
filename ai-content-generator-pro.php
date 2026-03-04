<?php
/**
 * Plugin Name: AI Content Generator Pro
 * Plugin URI: https://heroui.io/ai-content-generator
 * Description: Sistema completo de generación de contenido con IA, optimización de tokens, componentes HeroUI y análisis SEO integrado.
 * Version: 1.2.2
 * Author: Cristian Mayor
 * Author URI: https://cristianmayor.com
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: ai-content-generator-pro
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * 
 * @package AIContentGeneratorPro
 * @version 1.2.2
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Plugin Constants
define('AICGP_VERSION', '1.2.2');
define('AICGP_DIR', plugin_dir_path(__FILE__));
define('AICGP_URL', plugin_dir_url(__FILE__));
define('AICGP_BASENAME', plugin_basename(__FILE__));

// Load required classes
require_once AICGP_DIR . 'includes/class-heroui-icons.php';
require_once AICGP_DIR . 'includes/class-token-optimizer.php';
require_once AICGP_DIR . 'includes/class-system-logger.php';
require_once AICGP_DIR . 'includes/class-security.php';
require_once AICGP_DIR . 'includes/class-api-manager.php';
require_once AICGP_DIR . 'includes/class-content-generator.php';
require_once AICGP_DIR . 'includes/class-seo-optimizer.php';
require_once AICGP_DIR . 'includes/class-cache.php';
require_once AICGP_DIR . 'includes/class-analysis-engine.php';
require_once AICGP_DIR . 'includes/class-auto-connect.php';

/**
 * Initialize Plugin
 */
function aicgp_init(): void {
    load_plugin_textdomain('ai-content-generator-pro', false, dirname(AICGP_BASENAME) . '/languages');
    
    if (is_admin()) {
        require_once AICGP_DIR . 'admin/class-admin.php';
        require_once AICGP_DIR . 'admin/class-ajax.php';
        require_once AICGP_DIR . 'admin/class-settings.php';
        require_once AICGP_DIR . 'admin/class-meta-box.php';
        
        AICGP_Admin::get_instance();
        AICGP_Ajax::get_instance();
        AICGP_Meta_Box::get_instance();
    }
}
add_action('plugins_loaded', 'aicgp_init');

/**
 * Plugin Activation
 */
function aicgp_activate(): void {
    global $wpdb;
    
    $charset_collate = $wpdb->get_charset_collate();
    
    // Tabla de logs de generación
    $table_logs = $wpdb->prefix . 'aicgp_generation_logs';
    $sql_logs = "CREATE TABLE $table_logs (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        post_id bigint(20) NOT NULL,
        provider varchar(50) NOT NULL,
        model varchar(100) NOT NULL,
        tokens_used int(11) DEFAULT 0,
        generation_time float DEFAULT 0,
        status varchar(20) DEFAULT 'success',
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY post_id (post_id),
        KEY created_at (created_at)
    ) $charset_collate;";
    
    // Tabla de logs de tokens
    $table_tokens = $wpdb->prefix . 'aicgp_token_logs';
    $sql_tokens = "CREATE TABLE $table_tokens (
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
    
    // Tabla de logs del sistema
    $table_system = $wpdb->prefix . 'aicgp_system_logs';
    $sql_system = "CREATE TABLE $table_system (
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
    
    // Tabla de plantillas personalizadas
    $table_templates = $wpdb->prefix . 'aicgp_templates';
    $sql_templates = "CREATE TABLE $table_templates (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        name varchar(100) NOT NULL,
        description text,
        category varchar(50) DEFAULT 'general',
        prompt_template longtext NOT NULL,
        default_params longtext,
        is_active tinyint(1) DEFAULT 1,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY category (category),
        KEY is_active (is_active)
    ) $charset_collate;";
    
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql_logs);
    dbDelta($sql_tokens);
    dbDelta($sql_system);
    dbDelta($sql_templates);
    
    // Add default options
    add_option('aicgp_version', AICGP_VERSION);
    add_option('aicgp_providers', array());
    add_option('aicgp_settings', array(
        'default_provider' => 'openai',
        'default_model' => 'gpt-4',
        'max_tokens' => 2000,
        'temperature' => 0.7,
        'auto_save' => true,
        'seo_analysis' => true,
        'token_optimization' => true,
        'cache_enabled' => true,
        'debug_mode' => false,
    ));
    add_option('aicgp_token_stats', array(
        'total_tokens' => 0,
        'total_cost' => 0,
        'total_requests' => 0,
        'tokens_saved' => 0,
    ));
    
    // Schedule cleanup
    if (!wp_next_scheduled('aicgp_daily_cleanup')) {
        wp_schedule_event(time(), 'daily', 'aicgp_daily_cleanup');
    }
    
    // Log activation
    AICGP_System_Logger::get_instance()->info('Plugin activado', 'system', array('version' => AICGP_VERSION));
}
register_activation_hook(__FILE__, 'aicgp_activate');

/**
 * Plugin Deactivation
 */
function aicgp_deactivate(): void {
    wp_clear_scheduled_hook('aicgp_daily_cleanup');
    wp_clear_scheduled_hook('aicgp_cleanup_logs');
    
    AICGP_System_Logger::get_instance()->info('Plugin desactivado', 'system');
}
register_deactivation_hook(__FILE__, 'aicgp_deactivate');

/**
 * Add plugin action links
 */
function aicgp_plugin_action_links(array $links): array {
    $plugin_links = array(
        '<a href="' . esc_url(admin_url('admin.php?page=ai-content-generator-pro')) . '">' . __('Dashboard', 'ai-content-generator-pro') . '</a>',
        '<a href="' . esc_url(admin_url('admin.php?page=aicgp-settings')) . '">' . __('Settings', 'ai-content-generator-pro') . '</a>',
        '<a href="' . esc_url(admin_url('admin.php?page=aicgp-apis')) . '">' . __('API Keys', 'ai-content-generator-pro') . '</a>',
    );
    return array_merge($plugin_links, $links);
}
add_filter('plugin_action_links_' . AICGP_BASENAME, 'aicgp_plugin_action_links');

/**
 * Admin menu icon styles
 */
function aicgp_admin_icon_styles(): void {
    echo '<style id="aicgp-admin-styles">
        /* Menu principal icon */
        #toplevel_page_ai-content-generator-pro .wp-menu-image {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }
        #toplevel_page_ai-content-generator-pro .wp-menu-image::before {
            content: "\f323" !important;
            font-family: dashicons !important;
            font-size: 18px !important;
        }
        
        /* Menu lateral estilos */
        #toplevel_page_ai-content-generator-pro .wp-submenu {
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        
        #toplevel_page_ai-content-generator-pro .wp-submenu li a {
            padding: 8px 12px;
            transition: all 0.15s ease;
        }
        
        #toplevel_page_ai-content-generator-pro .wp-submenu li a:hover {
            background: rgba(255,255,255,0.05);
            padding-left: 16px;
        }
        
        #toplevel_page_ai-content-generator-pro .wp-submenu li.current a {
            font-weight: 500;
            background: rgba(0,0,0,0.1);
        }
        
        /* Badges */
        .aicgp-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .aicgp-badge-success { background: #edfaef; color: #00a32a; border: 1px solid #68de7c; }
        .aicgp-badge-warning { background: #fcf9e8; color: #9a6700; border: 1px solid #f0b849; }
        .aicgp-badge-danger { background: #fcf0f1; color: #d63638; border: 1px solid #d86d77; }
        .aicgp-badge-info { background: #e7f4ff; color: #2271b1; border: 1px solid #72aee6; }
        .aicgp-badge-secondary { background: #f0f0f1; color: #50575e; border: 1px solid #dcdcde; }
        
        /* Status indicators */
        .aicgp-status {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 5px;
        }
        .aicgp-status-online { background: #00a32a; }
        .aicgp-status-offline { background: #d63638; }
        .aicgp-status-warning { background: #dba617; }
    </style>';
}
add_action('admin_head', 'aicgp_admin_icon_styles');

/**
 * Enqueue admin scripts and styles
 */
function aicgp_enqueue_admin_assets(string $hook): void {
    if (strpos($hook, 'ai-content-generator-pro') === false && strpos($hook, 'aicgp') === false) {
        return;
    }
    
    // WordPress native admin styles
    wp_enqueue_style('aicgp-admin-styles', AICGP_URL . 'assets/css/admin-styles.css', array(), AICGP_VERSION);
    
    wp_enqueue_script('aicgp-admin', AICGP_URL . 'assets/js/admin.js', array('jquery'), AICGP_VERSION, true);
    
    wp_localize_script('aicgp-admin', 'aicgp_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('aicgp_ajax_nonce'),
        'version' => AICGP_VERSION,
        'providers' => get_option('aicgp_providers', array()),
        'settings' => get_option('aicgp_settings', array()),
        'token_stats' => get_option('aicgp_token_stats', array()),
    ));
}
add_action('admin_enqueue_scripts', 'aicgp_enqueue_admin_assets');

/**
 * Daily cleanup task
 */
function aicgp_daily_cleanup(): void {
    AICGP_System_Logger::get_instance()->cleanup_old_logs();
}
add_action('aicgp_daily_cleanup', 'aicgp_daily_cleanup');

/**
 * Helper functions
 */
function aicgp_get_version(): string {
    return AICGP_VERSION;
}

function aicgp_get_providers(): array {
    return get_option('aicgp_providers', array());
}

function aicgp_get_settings(): array {
    return get_option('aicgp_settings', array());
}

function aicgp_get_token_optimizer(): AICGP_Token_Optimizer {
    return AICGP_Token_Optimizer::get_instance();
}

function aicgp_get_logger(): AICGP_System_Logger {
    return AICGP_System_Logger::get_instance();
}
