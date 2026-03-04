<?php
/**
 * Admin Class - AI Content Generator Pro
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class AICGP_Admin {
    
    private static ?AICGP_Admin $instance = null;
    
    public static function get_instance(): AICGP_Admin {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('admin_menu', array($this, 'add_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_head', array($this, 'admin_menu_styles'));
    }
    
    /**
     * Add custom styles for admin menu
     */
    public function admin_menu_styles(): void {
        ?>
        <style>
            /* Menu principal */
            #toplevel_page_ai-content-generator-pro .wp-menu-image {
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
            }
            #toplevel_page_ai-content-generator-pro .wp-menu-image::before {
                content: "\f339" !important;
                font-family: dashicons !important;
                font-size: 18px !important;
            }
            
            /* Menu items hover effects */
            #toplevel_page_ai-content-generator-pro .wp-submenu li a {
                display: flex;
                align-items: center;
                gap: 6px;
                transition: all 0.15s ease;
            }
            
            #toplevel_page_ai-content-generator-pro .wp-submenu li a:hover {
                padding-left: 12px !important;
            }
            
            /* Active menu item */
            #toplevel_page_ai-content-generator-pro .wp-submenu li.current a {
                font-weight: 600;
            }
            
            /* Menu item indicators */
            .aicgp-menu-item {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 18px;
                height: 18px;
                border-radius: 3px;
                font-size: 10px;
                font-weight: 600;
                margin-right: 2px;
            }
            
            .aicgp-menu-indicator {
                display: inline-block;
                width: 6px;
                height: 6px;
                border-radius: 50%;
                margin-right: 8px;
            }
        </style>
        <?php
    }
    
    public function add_menu(): void {
        // Menu principal
        add_menu_page(
            'AI Content Generator Pro',
            'AI Generator',
            'manage_options',
            'ai-content-generator-pro',
            array($this, 'render_dashboard'),
            'dashicons-superhero',
            30
        );
        
        // Dashboard
        add_submenu_page(
            'ai-content-generator-pro',
            'Dashboard',
            'Dashboard',
            'manage_options',
            'ai-content-generator-pro',
            array($this, 'render_dashboard')
        );
        
        // APIs Externas
        add_submenu_page(
            'ai-content-generator-pro',
            'APIs Externas',
            'APIs Externas',
            'manage_options',
            'aicgp-apis',
            array($this, 'render_apis')
        );
        
        // Modelos LLM
        add_submenu_page(
            'ai-content-generator-pro',
            'Modelos LLM',
            'Modelos LLM',
            'manage_options',
            'aicgp-models',
            array($this, 'render_models')
        );
        
        // Contenido
        add_submenu_page(
            'ai-content-generator-pro',
            'Generador de Contenido',
            'Contenido',
            'manage_options',
            'aicgp-content',
            array($this, 'render_content')
        );
        
        // Blogs
        add_submenu_page(
            'ai-content-generator-pro',
            'Blog Generator',
            'Blogs',
            'manage_options',
            'aicgp-blogs',
            array($this, 'render_blogs')
        );
        
        // Plantillas
        add_submenu_page(
            'ai-content-generator-pro',
            'Plantillas',
            'Plantillas',
            'manage_options',
            'aicgp-templates',
            array($this, 'render_templates')
        );
        
        // Historial
        add_submenu_page(
            'ai-content-generator-pro',
            'Historial',
            'Historial',
            'manage_options',
            'aicgp-history',
            array($this, 'render_history')
        );
        
        // Sistema
        add_submenu_page(
            'ai-content-generator-pro',
            'Sistema',
            'Sistema',
            'manage_options',
            'aicgp-system',
            array($this, 'render_system')
        );
        
        // Configuracion
        add_submenu_page(
            'ai-content-generator-pro',
            'Configuracion',
            'Configuracion',
            'manage_options',
            'aicgp-settings',
            array($this, 'render_settings')
        );
        
        // Logs
        add_submenu_page(
            'ai-content-generator-pro',
            'Logs del Sistema',
            'Logs',
            'manage_options',
            'aicgp-logs',
            array($this, 'render_logs')
        );
    }
    
    public function register_settings(): void {
        register_setting('aicgp_settings', 'aicgp_settings');
        register_setting('aicgp_providers', 'aicgp_providers');
        register_setting('aicgp_token_optimizer_config', 'aicgp_token_optimizer_config');
        register_setting('aicgp_logger_settings', 'aicgp_logger_settings');
    }
    
    // Render methods
    public function render_dashboard(): void {
        include AICGP_DIR . 'templates/admin/main-page.php';
    }
    
    public function render_apis(): void {
        include AICGP_DIR . 'templates/admin/apis-page.php';
    }
    
    public function render_models(): void {
        include AICGP_DIR . 'templates/admin/models-page.php';
    }
    
    public function render_content(): void {
        include AICGP_DIR . 'templates/admin/content-page.php';
    }
    
    public function render_blogs(): void {
        include AICGP_DIR . 'templates/admin/blogs-page.php';
    }
    
    public function render_templates(): void {
        include AICGP_DIR . 'templates/admin/templates-page.php';
    }
    
    public function render_history(): void {
        include AICGP_DIR . 'templates/admin/history-page.php';
    }
    
    public function render_system(): void {
        include AICGP_DIR . 'templates/admin/system-page.php';
    }
    
    public function render_settings(): void {
        include AICGP_DIR . 'templates/admin/settings-page.php';
    }
    
    public function render_logs(): void {
        include AICGP_DIR . 'templates/admin/logs-page.php';
    }
}
