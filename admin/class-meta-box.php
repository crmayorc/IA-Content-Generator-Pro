<?php
/**
 * Meta Box Class - AI Content Generator Pro v1.2.1
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class AICGP_Meta_Box {
    
    private static ?AICGP_Meta_Box $instance = null;
    
    public static function get_instance(): AICGP_Meta_Box {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
        add_action('save_post', array($this, 'save_meta_box'));
    }
    
    public function add_meta_boxes(): void {
        add_meta_box(
            'aicgp_content_generator',
            __('AI Content Generator Pro', 'ai-content-generator-pro'),
            array($this, 'render_meta_box'),
            'post',
            'side',
            'high'
        );
        
        add_meta_box(
            'aicgp_content_generator',
            __('AI Content Generator Pro', 'ai-content-generator-pro'),
            array($this, 'render_meta_box'),
            'page',
            'side',
            'high'
        );
    }
    
    public function render_meta_box(WP_Post $post): void {
        wp_nonce_field('aicgp_meta_box', 'aicgp_meta_box_nonce');
        include AICGP_DIR . 'templates/admin/meta-box.php';
    }
    
    public function save_meta_box(int $post_id): void {
        // Verify nonce
        if (!isset($_POST['aicgp_meta_box_nonce'])) {
            return;
        }
        
        $nonce = sanitize_text_field(wp_unslash($_POST['aicgp_meta_box_nonce']));
        if (!wp_verify_nonce($nonce, 'aicgp_meta_box')) {
            return;
        }
        
        // Check autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        // Check permissions
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
        
        // Save meta box data
        if (isset($_POST['aicgp_keyword'])) {
            update_post_meta($post_id, '_aicgp_keyword', sanitize_text_field(wp_unslash($_POST['aicgp_keyword'])));
        }
        
        if (isset($_POST['aicgp_content_type'])) {
            update_post_meta($post_id, '_aicgp_content_type', sanitize_text_field(wp_unslash($_POST['aicgp_content_type'])));
        }
    }
}
