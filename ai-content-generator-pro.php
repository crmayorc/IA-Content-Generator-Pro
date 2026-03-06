<?php
/**
 * Plugin Name: AI Content Generator Pro
 * Plugin URI: https://heroui.io/ai-content-generator
 * Description: Sistema completo de generación de contenido con IA, optimización de tokens, componentes HeroUI y análisis SEO integrado.
 * Version: 1.3.0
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
 * @version 1.3.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Plugin Constants
define('AICGP_VERSION', '1.3.0');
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
        'theme_mode' => 'dark', // New: light, dark, or system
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
 * Get current theme mode
 */
function aicgp_get_theme_mode(): string {
    $settings = get_option('aicgp_settings', array());
    return $settings['theme_mode'] ?? 'dark';
}

/**
 * Get effective theme (resolves 'system' to actual value)
 */
function aicgp_get_effective_theme(): string {
    $mode = aicgp_get_theme_mode();
    
    if ($mode === 'system') {
        $scheme = isset($_COOKIE['prefers-color-scheme']) ? sanitize_text_field(wp_unslash($_COOKIE['prefers-color-scheme'])) : 'dark';
        return in_array($scheme, ['light', 'dark'], true) ? $scheme : 'dark';
    }
    
    return $mode;
}

/**
 * Admin menu icon styles - Theme aware
 */
function aicgp_admin_icon_styles(): void {
    $theme = aicgp_get_effective_theme();
    $is_dark = $theme === 'dark';
    
    // Theme colors
    if ($is_dark) {
        $bg_color = '#111827';
        $text_color = '#B8C5D6';
        $accent_color = '#00D4FF';
        $accent_rgba = 'rgba(0, 212, 255, 0.1)';
        $accent_bg = 'rgba(0, 212, 255, 0.15)';
    } else {
        $bg_color = '#F9FAFB';
        $text_color = '#374151';
        $accent_color = '#006FEE';
        $accent_rgba = 'rgba(0, 111, 238, 0.1)';
        $accent_bg = 'rgba(0, 111, 238, 0.1)';
    }
    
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
        
        /* Menu lateral estilos - Theme: ' . esc_attr($theme) . ' */
        #toplevel_page_ai-content-generator-pro .wp-submenu {
            border-top: 1px solid rgba(0, 212, 255, 0.1);
            background: ' . esc_attr($bg_color) . ';
        }
        
        #toplevel_page_ai-content-generator-pro .wp-submenu li a {
            padding: 8px 12px;
            transition: all 0.2s ease;
            color: ' . esc_attr($text_color) . ';
        }
        
        #toplevel_page_ai-content-generator-pro .wp-submenu li a:hover {
            background: ' . esc_attr($accent_rgba) . ';
            padding-left: 16px;
            color: ' . esc_attr($accent_color) . ';
        }
        
        #toplevel_page_ai-content-generator-pro .wp-submenu li.current a {
            font-weight: 500;
            background: ' . esc_attr($accent_bg) . ';
            color: ' . esc_attr($accent_color) . ';
        }
        
        /* Badges - Theme aware */
        .aicgp-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 8px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .aicgp-badge-success { 
            background: rgba(0, 255, 136, 0.15); 
            color: #00FF88; 
            border: 1px solid rgba(0, 255, 136, 0.3);
        }
        .aicgp-badge-warning { 
            background: rgba(255, 214, 0, 0.15); 
            color: #FFD600; 
            border: 1px solid rgba(255, 214, 0, 0.3);
        }
        .aicgp-badge-danger { 
            background: rgba(255, 0, 110, 0.15); 
            color: #FF006E; 
            border: 1px solid rgba(255, 0, 110, 0.3);
        }
        .aicgp-badge-info { 
            background: rgba(0, 212, 255, 0.15); 
            color: #00D4FF; 
            border: 1px solid rgba(0, 212, 255, 0.3);
        }
        .aicgp-badge-secondary { 
            background: rgba(107, 122, 144, 0.15); 
            color: #6B7A90; 
            border: 1px solid rgba(107, 122, 144, 0.3);
        }
        
        /* Status indicators - Neon LED Style */
        .aicgp-status {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 6px;
            position: relative;
        }
        .aicgp-status::after {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 4px;
            height: 4px;
            background: white;
            border-radius: 50%;
            opacity: 0.5;
        }
        .aicgp-status-online { 
            background: #00FF88; 
            box-shadow: 0 0 10px #00FF88, 0 0 20px rgba(0, 255, 136, 0.3);
        }
        .aicgp-status-offline { 
            background: #FF006E; 
            box-shadow: 0 0 10px #FF006E, 0 0 20px rgba(255, 0, 110, 0.3);
        }
        .aicgp-status-warning { 
            background: #FFD600; 
            box-shadow: 0 0 10px #FFD600, 0 0 20px rgba(255, 214, 0, 0.3);
        }
    </style>';
}
add_action('admin_head', 'aicgp_admin_icon_styles');

/**
 * Enqueue admin scripts and styles - Theme aware
 */
function aicgp_enqueue_admin_assets(string $hook): void {
    if (strpos($hook, 'ai-content-generator-pro') === false && strpos($hook, 'aicgp') === false) {
        return;
    }
    
    $theme = aicgp_get_effective_theme();
    
    // Main admin styles based on theme
    wp_enqueue_style('aicgp-admin-styles', AICGP_URL . 'assets/css/admin-styles.css', array(), AICGP_VERSION);
    
    // Complementary admin styles
    wp_enqueue_style('aicgp-admin', AICGP_URL . 'assets/css/admin.css', array('aicgp-admin-styles'), AICGP_VERSION);
    
    // HeroUI Components (already loaded but we can enhance with theme)
    wp_enqueue_style('aicgp-heroui', AICGP_URL . 'assets/css/heroui-components.css', array('aicgp-admin-styles'), AICGP_VERSION);
    
    // Theme-specific overrides
    if ($theme === 'light') {
        wp_enqueue_style('aicgp-theme-light', AICGP_URL . 'assets/css/theme-light.css', array('aicgp-admin-styles'), AICGP_VERSION);
    }
    
    // Dashboard styles
    wp_enqueue_style('aicgp-dashboard', AICGP_URL . 'assets/css/dashboard.css', array('aicgp-admin-styles'), AICGP_VERSION);
    
    wp_enqueue_script('aicgp-admin', AICGP_URL . 'assets/js/admin.js', array('jquery'), AICGP_VERSION, true);
    
    // Pass theme to JavaScript
    wp_localize_script('aicgp-admin', 'aicgp_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('aicgp_ajax_nonce'),
        'version' => AICGP_VERSION,
        'theme' => $theme,
        'providers' => get_option('aicgp_providers', array()),
        'settings' => get_option('aicgp_settings', array()),
        'token_stats' => get_option('aicgp_token_stats', array()),
    ));
    
    // Add theme class to body
    add_filter('admin_body_class', function($classes) use ($theme) {
        return $classes . ' aicgp-theme-' . $theme;
    });
}
add_action('admin_enqueue_scripts', 'aicgp_enqueue_admin_assets');

/**
 * AJAX handler for theme switching
 */
function aicgp_switch_theme(): void {
    check_ajax_referer('aicgp_ajax_nonce', 'nonce');
    
    // Verify user capability
    if (!current_user_can('manage_options')) {
        wp_send_json_error(array('message' => 'Unauthorized'));
    }
    
    $theme = isset($_POST['theme']) ? sanitize_text_field($_POST['theme']) : 'dark';
    
    if (!in_array($theme, ['light', 'dark'], true)) {
        wp_send_json_error(array('message' => 'Invalid theme'));
    }
    
    $settings = get_option('aicgp_settings', array());
    $settings['theme_mode'] = $theme;
    update_option('aicgp_settings', $settings);
    
    wp_send_json_success(array(
        'theme' => $theme,
        'effective_theme' => aicgp_get_effective_theme()
    ));
}
add_action('wp_ajax_aicgp_switch_theme', 'aicgp_switch_theme');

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

/**
 * Get token usage percentage change vs previous month
 * @return array ['percentage' => float, 'current' => int, 'previous' => int]
 */
function aicgp_get_token_percentage_change(): array {
    global $wpdb;
    
    $table_tokens = $wpdb->prefix . 'aicgp_token_logs';
    
    // Get current month start
    $current_month_start = date('Y-m-01 00:00:00');
    $previous_month_start = date('Y-m-01 00:00:00', strtotime('-1 month'));
    $previous_month_end = date('Y-m-t 23:59:59', strtotime('-1 month'));
    
    // Get current month tokens
    $current_tokens = (int) $wpdb->get_var($wpdb->prepare(
        "SELECT COALESCE(SUM(total_tokens), 0) FROM $table_tokens WHERE created_at >= %s",
        $current_month_start
    ));
    
    // Get previous month tokens
    $previous_tokens = (int) $wpdb->get_var($wpdb->prepare(
        "SELECT COALESCE(SUM(total_tokens), 0) FROM $table_tokens WHERE created_at >= %s AND created_at <= %s",
        $previous_month_start,
        $previous_month_end
    ));
    
    // Calculate percentage change
    $percentage = 0;
    if ($previous_tokens > 0) {
        $percentage = round((($current_tokens - $previous_tokens) / $previous_tokens) * 100, 1);
    } elseif ($current_tokens > 0) {
        $percentage = 100; // First month with data
    }
    
    return array(
        'percentage' => $percentage,
        'current' => $current_tokens,
        'previous' => $previous_tokens
    );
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

/**
 * Generate common sidebar navigation
 */
function aicgp_render_sidebar(string $current_page = ''): void {
    $theme_mode = aicgp_get_theme_mode();
    $providers = get_option('aicgp_providers', array());
    $log_stats = AICGP_System_Logger::get_instance()->get_stats();
    
    $connected = 0;
    foreach ($providers as $p) {
        if (!empty($p['connected'])) $connected++;
    }
    
    $nav_items = array(
        'ai-content-generator-pro' => array('icon' => 'dashboard', 'label' => 'Dashboard', 'url' => 'ai-content-generator-pro'),
        'aicgp-content' => array('icon' => 'admin-generic', 'label' => 'Generar', 'url' => 'aicgp-content'),
        'aicgp-apis' => array('icon' => 'cloud', 'label' => 'APIs', 'url' => 'aicgp-apis'),
        'aicgp-blogs' => array('icon' => 'edit-large', 'label' => 'Blogs', 'url' => 'aicgp-blogs'),
        'aicgp-templates' => array('icon' => 'media-document', 'label' => 'Plantillas', 'url' => 'aicgp-templates'),
        'aicgp-history' => array('icon' => 'backup', 'label' => 'Historial', 'url' => 'aicgp-history'),
        'aicgp-models' => array('icon' => 'analytics', 'label' => 'Modelos', 'url' => 'aicgp-models'),
        'aicgp-settings' => array('icon' => 'admin-settings', 'label' => 'Ajustes', 'url' => 'aicgp-settings'),
        'aicgp-logs' => array('icon' => 'editor-alignleft', 'label' => 'Logs', 'url' => 'aicgp-logs'),
    );
    ?>
    <nav class="aicgp-sidebar" style="width: 260px; background: var(--aicgp-bg-secondary); border-right: 1px solid var(--aicgp-border-color); padding: 20px 0; position: fixed; height: 100vh; overflow-y: auto; z-index: 100;">
        <!-- Logo -->
        <div style="padding: 0 20px 20px; border-bottom: 1px solid var(--aicgp-border-color);">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 42px; height: 42px; background: linear-gradient(135deg, var(--aicgp-neon-blue), var(--aicgp-neon-purple)); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <span class="dashicons dashicons-superhero" style="color: white; font-size: 22px;"></span>
                </div>
                <div>
                    <div style="font-weight: 700; font-size: 16px; color: var(--aicgp-text-primary);">AI Content</div>
                    <div style="font-size: 11px; color: var(--aicgp-neon-green);">v<?php echo AICGP_VERSION; ?></div>
                </div>
            </div>
        </div>
        
        <!-- Theme Toggle -->
        <div style="padding: 16px 20px; border-bottom: 1px solid var(--aicgp-border-color);">
            <div style="font-size: 11px; color: var(--aicgp-text-muted); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px;">Tema</div>
            <div style="display: flex; gap: 6px;">
                <button class="aicgp-theme-btn" data-theme="light" style="flex: 1; padding: 8px; background: <?php echo $theme_mode === 'light' ? 'var(--aicgp-neon-blue)' : 'var(--aicgp-bg-tertiary)'; ?>; border: 1px solid var(--aicgp-border-color); border-radius: 8px; cursor: pointer; color: <?php echo $theme_mode === 'light' ? 'white' : 'var(--aicgp-text-secondary)'; ?>;">
                    <span class="dashicons dashicons-sun" style="font-size: 16px;"></span>
                </button>
                <button class="aicgp-theme-btn" data-theme="dark" style="flex: 1; padding: 8px; background: <?php echo $theme_mode === 'dark' ? 'var(--aicgp-neon-purple)' : 'var(--aicgp-bg-tertiary)'; ?>; border: 1px solid var(--aicgp-border-color); border-radius: 8px; cursor: pointer; color: <?php echo $theme_mode === 'dark' ? 'white' : 'var(--aicgp-text-secondary)'; ?>;">
                    <span class="dashicons dashicons-moon" style="font-size: 16px;"></span>
                </button>
                <button class="aicgp-theme-btn" data-theme="system" style="flex: 1; padding: 8px; background: <?php echo $theme_mode === 'system' ? 'var(--aicgp-neon-green)' : 'var(--aicgp-bg-tertiary)'; ?>; border: 1px solid var(--aicgp-border-color); border-radius: 8px; cursor: pointer; color: <?php echo $theme_mode === 'system' ? 'white' : 'var(--aicgp-text-secondary)'; ?>;">
                    <span class="dashicons dashicons-desktop" style="font-size: 16px;"></span>
                </button>
            </div>
        </div>
        
        <!-- Navigation Menu -->
        <div style="padding: 16px 12px;">
            <?php foreach ($nav_items as $page => $item): ?>
            <a href="<?php echo admin_url('admin.php?page=' . $item['url']); ?>" 
               class="aicgp-nav-item <?php echo $current_page === $page ? 'active' : ''; ?>"
               style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: <?php echo $current_page === $page ? 'var(--aicgp-neon-blue)' : 'var(--aicgp-text-secondary)'; ?>; <?php echo $current_page === $page ? 'background: rgba(0, 212, 255, 0.1);' : ''; ?> margin-bottom: 4px;">
                <span class="dashicons dashicons-<?php echo $item['icon']; ?>"></span>
                <span style="font-weight: 500;"><?php echo $item['label']; ?></span>
                <?php if ($page === 'aicgp-apis' && $connected > 0): ?>
                <span class="aicgp-status aicgp-status-online" style="margin-left: auto;"></span>
                <?php endif; ?>
                <?php if ($page === 'aicgp-logs' && $log_stats['errors'] > 0): ?>
                <span class="aicgp-badge aicgp-badge-danger" style="margin-left: auto;"><?php echo $log_stats['errors']; ?></span>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </div>
    </nav>
    <?php
}

/**
 * Render page header
 */
function aicgp_render_header(string $title, string $subtitle = '', string $action_url = '', string $action_label = ''): void {
    ?>
    <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; padding: 24px; background: var(--aicgp-bg-card); border-bottom: 1px solid var(--aicgp-border-color); border-radius: 16px 16px 0 0;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary); margin: 0;"><?php echo $title; ?></h1>
            <?php if ($subtitle): ?>
            <p style="color: var(--aicgp-text-muted); margin: 4px 0 0;"><?php echo $subtitle; ?></p>
            <?php endif; ?>
        </div>
        <?php if ($action_url && $action_label): ?>
        <a href="<?php echo $action_url; ?>" class="aicgp-btn aicgp-btn-primary" style="display: flex; align-items: center; gap: 8px;">
            <span class="dashicons dashicons-plus"></span>
            <?php echo $action_label; ?>
        </a>
        <?php endif; ?>
    </header>
    <?php
}

/**
 * Render card widget
 */
function aicgp_card(string $title, string $content = '', array $buttons = array()): void {
    ?>
    <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden; margin-bottom: 24px;">
        <?php if ($title): ?>
        <div style="padding: 16px 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(0, 212, 255, 0.05), rgba(168, 85, 247, 0.05));">
            <h3 style="margin: 0; font-size: 16px; font-weight: 600; color: var(--aicgp-text-primary);"><?php echo $title; ?></h3>
        </div>
        <?php endif; ?>
        <?php if ($content): ?>
        <div style="padding: 20px;"><?php echo $content; ?></div>
        <?php endif; ?>
    </div>
    <?php
}
