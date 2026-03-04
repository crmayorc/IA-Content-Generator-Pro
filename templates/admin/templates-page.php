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
        PRIMARY KEY (id),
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
<div class="wrap aicgp-wrap">
    <!-- Header -->
    <div class="aicgp-header">
        <div>
            <h1>Plantillas</h1>
            <p class="aicgp-version">Gestiona plantillas personalizadas para generar contenido</p>
        </div>
        <button onclick="openTemplateModal()" class="aicgp-btn aicgp-btn-primary">
            <span class="dashicons dashicons-plus-alt2"></span>
            Nueva Plantilla
        </button>
    </div>

    <!-- Categorias -->
    <div class="aicgp-tabs" style="margin-bottom: 20px;">
        <button class="aicgp-tab active" data-category="all">Todas</button>
        <button class="aicgp-tab" data-category="Blog">Blog</button>
        <button class="aicgp-tab" data-category="E-commerce">E-commerce</button>
        <button class="aicgp-tab" data-category="Email">Email</button>
        <button class="aicgp-tab" data-category="Social">Social</button>
        <button class="aicgp-tab" data-category="SEO">SEO</button>
        <button class="aicgp-tab" data-category="Marketing">Marketing</button>
    </div>

    <!-- Plantillas Predefinidas -->
    <div class="aicgp-card" style="margin-bottom: 20px;">
        <div class="aicgp-card-header">
            <h2>
                <span class="dashicons dashicons-target" style="color: #2271b1;"></span>
                Plantillas Predefinidas
            </h2>
        </div>
        <div class="aicgp-card-body">
            <div class="aicgp-grid-3">
                <?php foreach ($default_templates as $template) : ?>
                <div class="aicgp-model-card">
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                        <span class="dashicons dashicons-<?php echo esc_attr($template['icon']); ?>" style="font-size: 24px; width: 24px; height: 24px; color: #2271b1;"></span>
                        <div>
                            <strong style="font-size: 14px;"><?php echo esc_html($template['name']); ?></strong>
                            <br><span class="aicgp-badge aicgp-badge-secondary" style="font-size: 10px;"><?php echo esc_html($template['category']); ?></span>
                        </div>
                    </div>
                    <p style="font-size: 12px; color: #787c82; margin: 0 0 12px 0;">Plantilla optimizada para generar <?php echo strtolower($template['name']); ?></p>
                    <button onclick="useTemplate('<?php echo esc_js($template['name']); ?>')" class="aicgp-btn aicgp-btn-outline aicgp-btn-sm" style="width: 100%;">
                        <span class="dashicons dashicons-admin-customizer"></span>
                        Usar Plantilla
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Plantillas Personalizadas -->
    <div class="aicgp-card">
        <div class="aicgp-card-header">
            <h2>
                <span class="dashicons dashicons-media-document" style="color: #9353d3;"></span>
                Mis Plantillas Personalizadas
            </h2>
        </div>
        <div class="aicgp-card-body" style="padding: 0;">
            <?php if (empty($templates)) : ?>
                <div class="aicgp-empty">
                    <span class="dashicons dashicons-media-document" style="font-size: 48px; width: 48px; height: 48px;"></span>
                    <h3>No tienes plantillas personalizadas</h3>
                    <p>Crea tu primera plantilla para reutilizar prompts</p>
                </div>
            <?php else : ?>
                <table class="aicgp-table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Categoria</th>
                            <th>Descripcion</th>
                            <th>Creada</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($templates as $template) : ?>
                        <tr>
                            <td><strong><?php echo esc_html($template->name); ?></strong></td>
                            <td><span class="aicgp-badge aicgp-badge-secondary"><?php echo esc_html($template->category); ?></span></td>
                            <td><span style="color: #787c82; font-size: 13px;"><?php echo esc_html(wp_trim_words($template->description ?? '', 10)); ?></span></td>
                            <td><span style="color: #787c82; font-size: 12px;"><?php echo date('d M Y', strtotime($template->created_at)); ?></span></td>
                            <td>
                                <div style="display: flex; gap: 5px;">
                                    <button onclick="editTemplate(<?php echo esc_js($template->id); ?>)" class="aicgp-btn aicgp-btn-secondary aicgp-btn-sm">
                                        <span class="dashicons dashicons-edit"></span>
                                    </button>
                                    <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=aicgp-templates&delete_template=' . $template->id), 'aicgp_delete_template'); ?>" 
                                       class="aicgp-btn aicgp-btn-danger aicgp-btn-sm"
                                       onclick="return confirm('Eliminar esta plantilla?')">
                                        <span class="dashicons dashicons-trash"></span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Nueva Plantilla -->
<div id="template-modal" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.6);z-index:10000;align-items:center;justify-content:center">
    <div class="aicgp-card" style="width:90%;max-width:600px;max-height:90vh;overflow-y:auto;">
        <div class="aicgp-card-header">
            <h2>
                <span class="dashicons dashicons-plus-alt2" style="color: #00a32a;"></span>
                Nueva Plantilla
            </h2>
        </div>
        <div class="aicgp-card-body">
            <form method="post">
                <?php wp_nonce_field('aicgp_template_action'); ?>
                
                <div class="aicgp-form-group">
                    <label for="template_name">Nombre de la Plantilla</label>
                    <input type="text" name="template_name" id="template_name" placeholder="Ej: Articulo de Blog SEO" required>
                </div>
                
                <div class="aicgp-form-group">
                    <label for="template_category">Categoria</label>
                    <select name="template_category" id="template_category">
                        <option value="Blog">Blog</option>
                        <option value="E-commerce">E-commerce</option>
                        <option value="Email">Email</option>
                        <option value="Social">Social</option>
                        <option value="SEO">SEO</option>
                        <option value="Marketing">Marketing</option>
                        <option value="general">General</option>
                    </select>
                </div>
                
                <div class="aicgp-form-group">
                    <label for="template_description">Descripcion</label>
                    <textarea name="template_description" id="template_description" rows="2" placeholder="Describe brevemente esta plantilla..."></textarea>
                </div>
                
                <div class="aicgp-form-group">
                    <label for="prompt_template">Template del Prompt</label>
                    <textarea name="prompt_template" id="prompt_template" rows="6" placeholder="Escribe el prompt usando variables como {{keyword}}, {{titulo}}, {{idioma}}..." required></textarea>
                    <p class="description">Variables disponibles: {{keyword}}, {{titulo}}, {{idioma}}, {{longitud}}</p>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <button type="button" onclick="closeTemplateModal()" class="aicgp-btn aicgp-btn-secondary" style="flex: 1;">Cancelar</button>
                    <button type="submit" name="aicgp_save_template" class="aicgp-btn aicgp-btn-primary" style="flex: 1;">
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
</script>
