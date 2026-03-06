<?php
/**
 * Templates Page Template - AI Content Generator Pro
 * Gestion de Plantillas Personalizadas
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

global $wpdb;
$table_name = $wpdb->prefix . 'aicgp_templates';

$theme_mode = aicgp_get_theme_mode();
$providers = get_option('aicgp_providers', array());
$log_stats = AICGP_System_Logger::get_instance()->get_stats();

$connected = 0;
foreach ($providers as $p) {
    if (!empty($p['connected'])) $connected++;
}

// Crear tabla si no existe
if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table_name (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        name varchar(100) NOT NULL,
        description text,
        category varchar(50) DEFAULT 'general',
        prompt_template longtext NOT NULL,
        default_params longtext,
        is_active tinyint(1) DEFAULT 1,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        KEY category (category),
        KEY is_active (is_active)
    ) $charset_collate;";
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
}

// Procesar acciones
if (isset($_POST['aicgp_save_template']) && check_admin_referer('aicgp_template_action')) {
    $template_data = array(
        'name' => sanitize_text_field(wp_unslash($_POST['template_name'] ?? '')),
        'description' => sanitize_textarea_field(wp_unslash($_POST['template_description'] ?? '')),
        'category' => sanitize_text_field(wp_unslash($_POST['template_category'] ?? 'general')),
        'prompt_template' => wp_kses_post(wp_unslash($_POST['prompt_template'] ?? '')),
        'default_params' => wp_json_encode($_POST['default_params'] ?? array()),
        'is_active' => 1,
    );
    
    if (!empty($template_data['name']) && !empty($template_data['prompt_template'])) {
        $wpdb->insert($table_name, $template_data);
        AICGP_System_Logger::get_instance()->info('Plantilla creada: ' . $template_data['name'], 'content');
        echo '<div class="notice notice-success is-dismissible"><p>Plantilla guardada.</p></div>';
    }
}

// Eliminar plantilla
if (isset($_GET['delete_template']) && check_admin_referer('aicgp_delete_template')) {
    $delete_id = intval($_GET['delete_template']);
    $wpdb->delete($table_name, array('id' => $delete_id));
    echo '<div class="notice notice-success is-dismissible"><p>Plantilla eliminada.</p></div>';
}

// Obtener plantillas
$templates = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC");
$default_templates = array(
    array('name' => 'Blog Post SEO', 'category' => 'Blog', 'icon' => 'edit-large'),
    array('name' => 'Descripcion Producto', 'category' => 'E-commerce', 'icon' => 'cart'),
    array('name' => 'Email Marketing', 'category' => 'Email', 'icon' => 'email-alt'),
    array('name' => 'Redes Sociales', 'category' => 'Social', 'icon' => 'share'),
    array('name' => 'Meta Descripcion', 'category' => 'SEO', 'icon' => 'editor-code'),
    array('name' => 'Landing Page', 'category' => 'Marketing', 'icon' => 'layout'),
);
?>
<div class="aicgp-dashboard" style="display: flex; min-height: calc(100vh - 32px); background: var(--aicgp-bg-primary);">
    
    <!-- Sidebar Navigation -->
    <nav class="aicgp-sidebar" style="width: 260px; background: var(--aicgp-bg-secondary); border-right: 1px solid var(--aicgp-border-color); padding: 20px 0; position: fixed; height: 100vh; overflow-y: auto;">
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
        
        <!-- Theme Toggle Switch -->
        <div style="padding: 16px 20px; border-bottom: 1px solid var(--aicgp-border-color);">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div style="font-size: 11px; color: var(--aicgp-text-muted); text-transform: uppercase; letter-spacing: 1px;">Modo Oscuro</div>
                <label class="aicgp-theme-switch" style="position: relative; display: inline-block; width: 48px; height: 26px;">
                    <input type="checkbox" id="theme-toggle-switch" <?php checked($theme_mode, 'dark'); ?> style="opacity: 0; width: 0; height: 0;">
                    <span class="aicgp-theme-slider" style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); transition: 0.3s; border-radius: 26px;"></span>
                </label>
            </div>
            <div id="theme-label" style="font-size: 12px; color: var(--aicgp-text-secondary); margin-top: 8px; text-align: center;">
                <?php echo $theme_mode === 'dark' ? 'Oscuro activado' : 'Claro activado'; ?>
            </div>
        </div>
        
        <!-- Navigation Menu -->
        <div style="padding: 16px 12px;">
            <div style="font-size: 11px; color: var(--aicgp-text-muted); margin-bottom: 8px; padding: 0 8px; text-transform: uppercase; letter-spacing: 1px;">Principal</div>
            <a href="<?php echo admin_url('admin.php?page=ai-content-generator-pro'); ?>" class="aicgp-nav-item" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: var(--aicgp-text-secondary); margin-bottom: 4px;">
                <span class="dashicons dashicons-dashboard"></span>
                <span style="font-weight: 500;">Dashboard</span>
            </a>
            <a href="<?php echo admin_url('admin.php?page=aicgp-content'); ?>" class="aicgp-nav-item" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: var(--aicgp-text-secondary); margin-bottom: 4px;">
                <span class="dashicons dashicons-admin-generic"></span>
                <span style="font-weight: 500;">Generar</span>
            </a>
            <a href="<?php echo admin_url('admin.php?page=aicgp-apis'); ?>" class="aicgp-nav-item" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: var(--aicgp-text-secondary); margin-bottom: 4px;">
                <span class="dashicons dashicons-cloud"></span>
                <span style="font-weight: 500;">APIs</span>
                <?php if ($connected > 0): ?>
                <span class="aicgp-status aicgp-status-online" style="margin-left: auto;"></span>
                <?php endif; ?>
            </a>
            
            <div style="font-size: 11px; color: var(--aicgp-text-muted); margin: 16px 0 8px; padding: 0 8px; text-transform: uppercase; letter-spacing: 1px;">Contenido</div>
            <a href="<?php echo admin_url('admin.php?page=aicgp-blogs'); ?>" class="aicgp-nav-item" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: var(--aicgp-text-secondary); margin-bottom: 4px;">
                <span class="dashicons dashicons-edit-large"></span>
                <span style="font-weight: 500;">Blogs</span>
            </a>
            <a href="<?php echo admin_url('admin.php?page=aicgp-templates'); ?>" class="aicgp-nav-item active" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: var(--aicgp-neon-blue); background: rgba(0, 212, 255, 0.1);">
                <span class="dashicons dashicons-media-document"></span>
                <span style="font-weight: 500;">Plantillas</span>
            </a>
            <a href="<?php echo admin_url('admin.php?page=aicgp-history'); ?>" class="aicgp-nav-item" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: var(--aicgp-text-secondary); margin-bottom: 4px;">
                <span class="dashicons dashicons-backup"></span>
                <span style="font-weight: 500;">Historial</span>
            </a>
            
            <div style="font-size: 11px; color: var(--aicgp-text-muted); margin: 16px 0 8px; padding: 0 8px; text-transform: uppercase; letter-spacing: 1px;">Sistema</div>
            <a href="<?php echo admin_url('admin.php?page=aicgp-models'); ?>" class="aicgp-nav-item" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: var(--aicgp-text-secondary); margin-bottom: 4px;">
                <span class="dashicons dashicons-analytics"></span>
                <span style="font-weight: 500;">Modelos</span>
            </a>
            <a href="<?php echo admin_url('admin.php?page=aicgp-settings'); ?>" class="aicgp-nav-item" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: var(--aicgp-text-secondary); margin-bottom: 4px;">
                <span class="dashicons dashicons-admin-settings"></span>
                <span style="font-weight: 500;">Ajustes</span>
            </a>
            <a href="<?php echo admin_url('admin.php?page=aicgp-logs'); ?>" class="aicgp-nav-item" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: var(--aicgp-text-secondary); margin-bottom: 4px;">
                <span class="dashicons dashicons-editor-alignleft"></span>
                <span style="font-weight: 500;">Logs</span>
                <?php if ($log_stats['errors'] > 0): ?>
                <span class="aicgp-badge aicgp-badge-danger" style="margin-left: auto;"><?php echo $log_stats['errors']; ?></span>
                <?php endif; ?>
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <main style="flex: 1; margin-left: 260px; padding: 24px;">
        
        <!-- Header -->
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <div>
                <h1 style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary); margin: 0;">
                    Plantillas
                </h1>
                <p style="color: var(--aicgp-text-muted); margin: 4px 0 0;">Gestiona plantillas personalizadas para generar contenido</p>
            </div>
            <button onclick="openTemplateModal()" style="padding: 10px 20px; background: linear-gradient(135deg, var(--aicgp-neon-blue), var(--aicgp-neon-purple)); border: none; border-radius: 10px; color: white; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                <span class="dashicons dashicons-plus-alt2"></span>
                Nueva Plantilla
            </button>
        </header>

        <!-- Categorias -->
        <div style="display: flex; gap: 8px; margin-bottom: 24px; flex-wrap: wrap;">
            <button class="aicgp-tab active" data-category="all" style="padding: 8px 16px; background: var(--aicgp-neon-blue); border: none; border-radius: 20px; color: white; font-weight: 500; cursor: pointer;">Todas</button>
            <button class="aicgp-tab" data-category="Blog" style="padding: 8px 16px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 20px; color: var(--aicgp-text-secondary); font-weight: 500; cursor: pointer;">Blog</button>
            <button class="aicgp-tab" data-category="E-commerce" style="padding: 8px 16px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 20px; color: var(--aicgp-text-secondary); font-weight: 500; cursor: pointer;">E-commerce</button>
            <button class="aicgp-tab" data-category="Email" style="padding: 8px 16px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 20px; color: var(--aicgp-text-secondary); font-weight: 500; cursor: pointer;">Email</button>
            <button class="aicgp-tab" data-category="Social" style="padding: 8px 16px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 20px; color: var(--aicgp-text-secondary); font-weight: 500; cursor: pointer;">Social</button>
            <button class="aicgp-tab" data-category="SEO" style="padding: 8px 16px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 20px; color: var(--aicgp-text-secondary); font-weight: 500; cursor: pointer;">SEO</button>
            <button class="aicgp-tab" data-category="Marketing" style="padding: 8px 16px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 20px; color: var(--aicgp-text-secondary); font-weight: 500; cursor: pointer;">Marketing</button>
        </div>

        <!-- Plantillas Predefinidas -->
        <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden; margin-bottom: 24px;">
            <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(0, 212, 255, 0.05), rgba(168, 85, 247, 0.05));">
                <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                    <span class="dashicons dashicons-target" style="color: var(--aicgp-neon-blue);"></span>
                    Plantillas Predefinidas
                </h3>
            </div>
            <div style="padding: 20px;">
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;">
                    <?php foreach ($default_templates as $template) : ?>
                    <div style="background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 12px; padding: 16px;">
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                            <span class="dashicons dashicons-<?php echo esc_attr($template['icon']); ?>" style="font-size: 24px; width: 24px; height: 24px; color: var(--aicgp-neon-blue);"></span>
                            <div>
                                <strong style="font-size: 14px; color: var(--aicgp-text-primary);"><?php echo esc_html($template['name']); ?></strong>
                                <br><span class="aicgp-badge aicgp-badge-secondary" style="font-size: 10px;"><?php echo esc_html($template['category']); ?></span>
                            </div>
                        </div>
                        <p style="font-size: 12px; color: var(--aicgp-text-muted); margin: 0 0 12px 0;">Plantilla optimizada para generar <?php echo strtolower($template['name']); ?></p>
                        <button onclick="useTemplate('<?php echo esc_js($template['name']); ?>')" style="width: 100%; padding: 8px; background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-weight: 500; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;">
                            <span class="dashicons dashicons-admin-customizer"></span>
                            Usar Plantilla
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Plantillas Personalizadas -->
        <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden;">
            <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(147, 83, 211, 0.05), rgba(0, 212, 255, 0.05));">
                <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                    <span class="dashicons dashicons-media-document" style="color: var(--aicgp-neon-purple);"></span>
                    Mis Plantillas Personalizadas
                </h3>
            </div>
            <?php if (empty($templates)) : ?>
                <div style="text-align: center; padding: 60px;">
                    <span class="dashicons dashicons-media-document" style="font-size: 48px; width: 48px; height: 48px; color: var(--aicgp-text-muted);"></span>
                    <h4 style="margin: 16px 0 8px; color: var(--aicgp-text-primary);">No tienes plantillas personalizadas</h4>
                    <p style="color: var(--aicgp-text-muted);">Crea tu primera plantilla para reutilizar prompts</p>
                </div>
            <?php else : ?>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead style="background: var(--aicgp-bg-tertiary);">
                            <tr>
                                <th style="padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase;">Nombre</th>
                                <th style="padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase;">Categoria</th>
                                <th style="padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase;">Descripcion</th>
                                <th style="padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase;">Creada</th>
                                <th style="padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($templates as $template) : ?>
                            <tr style="border-bottom: 1px solid var(--aicgp-border-color);">
                                <td style="padding: 14px 16px;"><strong style="color: var(--aicgp-text-primary);"><?php echo esc_html($template->name); ?></strong></td>
                                <td style="padding: 14px 16px;"><span class="aicgp-badge aicgp-badge-secondary"><?php echo esc_html($template->category); ?></span></td>
                                <td style="padding: 14px 16px;"><span style="color: var(--aicgp-text-muted); font-size: 13px;"><?php echo esc_html(wp_trim_words($template->description ?? '', 10)); ?></span></td>
                                <td style="padding: 14px 16px;"><span style="color: var(--aicgp-text-muted); font-size: 12px;"><?php echo date('d M Y', strtotime($template->created_at)); ?></span></td>
                                <td style="padding: 14px 16px;">
                                    <div style="display: flex; gap: 5px;">
                                        <button onclick="editTemplate(<?php echo esc_js($template->id); ?>)" style="padding: 6px 10px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 6px; cursor: pointer;">
                                            <span class="dashicons dashicons-edit"></span>
                                        </button>
                                        <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=aicgp-templates&delete_template=' . $template->id), 'aicgp_delete_template'); ?>" 
                                           style="padding: 6px 10px; background: rgba(255, 0, 110, 0.1); border: 1px solid rgba(255, 0, 110, 0.3); border-radius: 6px; color: var(--aicgp-neon-pink); cursor: pointer;"
                                           onclick="return confirm('Eliminar esta plantilla?')">
                                            <span class="dashicons dashicons-trash"></span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<!-- Modal Nueva Plantilla -->
<div id="template-modal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.6); z-index:10000; align-items:center; justify-content:center">
    <div style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; width:90%; max-width:600px; max-height:90vh; overflow-y:auto;">
        <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(0, 255, 136, 0.05), rgba(0, 212, 255, 0.05));">
            <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                <span class="dashicons dashicons-plus-alt2" style="color: var(--aicgp-neon-green);"></span>
                Nueva Plantilla
            </h3>
        </div>
        <div style="padding: 20px;">
            <form method="post">
                <?php wp_nonce_field('aicgp_template_action'); ?>
                
                <div style="margin-bottom: 16px;">
                    <label for="template_name" style="display: block; font-size: 12px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Nombre de la Plantilla</label>
                    <input type="text" name="template_name" id="template_name" placeholder="Ej: Articulo de Blog SEO" required style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                </div>
                
                <div style="margin-bottom: 16px;">
                    <label for="template_category" style="display: block; font-size: 12px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Categoria</label>
                    <select name="template_category" id="template_category" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                        <option value="Blog">Blog</option>
                        <option value="E-commerce">E-commerce</option>
                        <option value="Email">Email</option>
                        <option value="Social">Social</option>
                        <option value="SEO">SEO</option>
                        <option value="Marketing">Marketing</option>
                        <option value="general">General</option>
                    </select>
                </div>
                
                <div style="margin-bottom: 16px;">
                    <label for="template_description" style="display: block; font-size: 12px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Descripcion</label>
                    <textarea name="template_description" id="template_description" rows="2" placeholder="Describe brevemente esta plantilla..." style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px; resize: vertical;"></textarea>
                </div>
                
                <div style="margin-bottom: 16px;">
                    <label for="prompt_template" style="display: block; font-size: 12px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Template del Prompt</label>
                    <textarea name="prompt_template" id="prompt_template" rows="6" placeholder="Escribe el prompt usando variables como {{keyword}}, {{titulo}}, {{idioma}}..." required style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px; resize: vertical; font-family: monospace;"></textarea>
                    <p style="font-size: 12px; color: var(--aicgp-text-muted); margin-top: 4px;">Variables disponibles: {{keyword}}, {{titulo}}, {{idioma}}, {{longitud}}</p>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <button type="button" onclick="closeTemplateModal()" style="flex: 1; padding: 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 10px; color: var(--aicgp-text-primary); font-weight: 600; cursor: pointer;">Cancelar</button>
                    <button type="submit" name="aicgp_save_template" style="flex: 1; padding: 12px; background: linear-gradient(135deg, var(--aicgp-neon-blue), var(--aicgp-neon-purple)); border: none; border-radius: 10px; color: white; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                        <span class="dashicons dashicons-saved"></span>
                        Guardar Plantilla
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openTemplateModal() {
    document.getElementById('template-modal').style.display = 'flex';
}

function closeTemplateModal() {
    document.getElementById('template-modal').style.display = 'none';
}

function useTemplate(name) {
    window.location.href = '<?php echo admin_url('admin.php?page=aicgp-content'); ?>&template=' + encodeURIComponent(name);
}

// Tabs
document.querySelectorAll('.aicgp-tab').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.aicgp-tab').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
    });
});

jQuery(document).ready(function($) {
    // Toggle switch handler
    $('#theme-toggle-switch').on('change', function() {
        var theme = $(this).is(':checked') ? 'dark' : 'light';
        $.ajax({
            url: aicgp_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'aicgp_switch_theme',
                nonce: aicgp_ajax.nonce,
                theme: theme
            },
            success: function(response) {
                if (response.success) {
                    $('#theme-label').text(theme === 'dark' ? 'Oscuro activado' : 'Claro activado');
                    location.reload();
                }
            }
        });
    });
    
    // Legacy button handler
    $('.aicgp-theme-btn').on('click', function() {
        var theme = $(this).data('theme');
        $.ajax({
            url: aicgp_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'aicgp_switch_theme',
                nonce: aicgp_ajax.nonce,
                theme: theme
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                }
            }
        });
    });
});
</script>
