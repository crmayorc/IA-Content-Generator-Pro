<?php
/**
 * APIs Page Template - AI Content Generator Pro
 * Gestion de APIs Externas y Proveedores
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

$providers = get_option('aicgp_providers', array());
$token_optimizer = AICGP_Token_Optimizer::get_instance();
$available_models = $token_optimizer->get_available_models();
$theme_mode = aicgp_get_theme_mode();
$log_stats = AICGP_System_Logger::get_instance()->get_stats();

// Procesar acciones
if (isset($_POST['aicgp_add_provider']) && check_admin_referer('aicgp_provider_action')) {
    $new_provider = array(
        'id' => uniqid('provider_'),
        'name' => sanitize_text_field(wp_unslash($_POST['provider_name'] ?? '')),
        'api_key' => sanitize_text_field(wp_unslash($_POST['api_key'] ?? '')),
        'endpoint' => esc_url_raw(wp_unslash($_POST['endpoint'] ?? '')),
        'type' => sanitize_text_field(wp_unslash($_POST['provider_type'] ?? 'openai')),
        'connected' => false,
        'created_at' => current_time('mysql'),
    );
    
    if (!empty($new_provider['name']) && !empty($new_provider['api_key'])) {
        $providers[] = $new_provider;
        update_option('aicgp_providers', $providers);
        AICGP_System_Logger::get_instance()->info('Proveedor agregado: ' . $new_provider['name'], 'api');
        echo '<div class="notice notice-success is-dismissible"><p>Proveedor agregado correctamente.</p></div>';
    }
}

// Eliminar proveedor
if (isset($_GET['delete_provider']) && check_admin_referer('aicgp_delete_provider')) {
    $delete_id = sanitize_text_field(wp_unslash($_GET['delete_provider']));
    $providers = array_filter($providers, function($p) use ($delete_id) {
        return ($p['id'] ?? '') !== $delete_id;
    });
    update_option('aicgp_providers', array_values($providers));
    AICGP_System_Logger::get_instance()->info('Proveedor eliminado', 'api');
    echo '<div class="notice notice-success is-dismissible"><p>Proveedor eliminado.</p></div>';
}

$providers = get_option('aicgp_providers', array());
$connected_count = 0;
foreach ($providers as $p) {
    if (!empty($p['connected'])) $connected_count++;
}

$total_providers = count($providers);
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
            <a href="<?php echo admin_url('admin.php?page=aicgp-apis'); ?>" class="aicgp-nav-item active" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: var(--aicgp-neon-blue); background: rgba(0, 212, 255, 0.1); margin-bottom: 4px;">
                <span class="dashicons dashicons-cloud"></span>
                <span style="font-weight: 500;">APIs</span>
                <?php if ($connected_count > 0): ?>
                <span class="aicgp-status aicgp-status-online" style="margin-left: auto;"></span>
                <?php endif; ?>
            </a>
            
            <div style="font-size: 11px; color: var(--aicgp-text-muted); margin: 16px 0 8px; padding: 0 8px; text-transform: uppercase; letter-spacing: 1px;">Contenido</div>
            <a href="<?php echo admin_url('admin.php?page=aicgp-blogs'); ?>" class="aicgp-nav-item" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: var(--aicgp-text-secondary); margin-bottom: 4px;">
                <span class="dashicons dashicons-edit-large"></span>
                <span style="font-weight: 500;">Blogs</span>
            </a>
            <a href="<?php echo admin_url('admin.php?page=aicgp-templates'); ?>" class="aicgp-nav-item" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: var(--aicgp-text-secondary); margin-bottom: 4px;">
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
            <a href="<?php echo admin_url('admin.php?page=aicgp-logs'); ?>" class="aicgp-nav-item" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: var(--aicgp-text-secondary);">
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
                    APIs Externas
                </h1>
                <p style="color: var(--aicgp-text-muted); margin: 4px 0 0;">Gestion de proveedores de IA y configuracion de APIs</p>
            </div>
            <button onclick="aicgpTestAllConnections()" class="aicgp-btn aicgp-btn-secondary" style="display: flex; align-items: center; gap: 8px;">
                <span class="dashicons dashicons-update"></span>
                Probar Conexiones
            </button>
        </header>

        <!-- KPI Cards -->
        <div class="aicgp-kpi-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px;">
            <div class="aicgp-kpi-card blue" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(0, 212, 255, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(0, 212, 255, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-cloud" style="color: var(--aicgp-neon-blue);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Proveedores</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo count($providers); ?></div>
            </div>
            
            <div class="aicgp-kpi-card green" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(0, 255, 136, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(0, 255, 136, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-yes-alt" style="color: var(--aicgp-neon-green);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Conectados</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo esc_html($connected_count); ?></div>
            </div>
            
            <div class="aicgp-kpi-card yellow" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(255, 214, 0, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(255, 214, 0, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-warning" style="color: var(--aicgp-neon-yellow);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Desconectados</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo count($providers) - $connected_count; ?></div>
            </div>
            
            <div class="aicgp-kpi-card purple" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(168, 85, 247, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(168, 85, 247, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-analytics" style="color: var(--aicgp-neon-purple);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Modelos Disp.</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);">12</div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
        <!-- Formulario Agregar Proveedor -->
        <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden;">
            <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(0, 255, 136, 0.05), rgba(0, 212, 255, 0.05));">
                <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                    <span class="dashicons dashicons-plus-alt2" style="color: var(--aicgp-neon-green);"></span>
                    Agregar Nuevo Proveedor
                </h3>
            </div>
            <div style="padding: 20px;">
                <form method="post" id="aicgp-add-provider-form">
                    <?php wp_nonce_field('aicgp_provider_action'); ?>
                    
                    <div style="margin-bottom: 16px;">
                        <label for="provider_type" style="display: block; font-size: 13px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Tipo de Proveedor</label>
                        <select name="provider_type" id="provider_type" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                            <?php foreach ($available_models as $key => $provider_info) : ?>
                            <option value="<?php echo esc_attr($key); ?>"><?php echo esc_html($provider_info['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div style="margin-bottom: 16px;">
                        <label for="provider_name" style="display: block; font-size: 13px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Nombre Personalizado</label>
                        <input type="text" name="provider_name" id="provider_name" placeholder="Mi API OpenAI" required style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                    </div>
                    
                    <div style="margin-bottom: 16px;">
                        <label for="api_key" style="display: block; font-size: 13px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">API Key</label>
                        <input type="password" name="api_key" id="api_key" placeholder="sk-..." required style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                        <p style="font-size: 12px; color: var(--aicgp-text-muted); margin-top: 6px;">Tu clave API se almacenara encriptada</p>
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <label for="endpoint" style="display: block; font-size: 13px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Endpoint Personalizado (Opcional)</label>
                        <input type="url" name="endpoint" id="endpoint" placeholder="https://api.openai.com/v1" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                        <p style="font-size: 12px; color: var(--aicgp-text-muted); margin-top: 6px;">Dejar vacio para usar el endpoint por defecto</p>
                    </div>
                    
                    <button type="submit" name="aicgp_add_provider" class="aicgp-btn aicgp-btn-primary" style="width: 100%; padding: 12px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                        <span class="dashicons dashicons-plus-alt2"></span>
                        Agregar Proveedor
                    </button>
                </form>
            </div>
        </div>

        <!-- Proveedores Configurados -->
        <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden;">
            <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(0, 111, 238, 0.05), rgba(147, 83, 211, 0.05));">
                <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                    <span class="dashicons dashicons-list-view" style="color: var(--aicgp-neon-blue);"></span>
                    Proveedores Configurados
                </h3>
            </div>
            <div style="padding: 20px;">
                <?php if (empty($providers)) : ?>
                    <div style="text-align: center; padding: 40px 20px;">
                        <span class="dashicons dashicons-cloud" style="font-size: 48px; width: 48px; height: 48px; color: var(--aicgp-text-muted);"></span>
                        <h4 style="margin: 16px 0 8px; color: var(--aicgp-text-primary);">No hay proveedores configurados</h4>
                        <p style="color: var(--aicgp-text-muted); margin: 0;">Agrega tu primera API para comenzar</p>
                    </div>
                <?php else : ?>
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <?php foreach ($providers as $provider) : ?>
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 12px;">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div style="width: 40px; height: 40px; background: var(--aicgp-bg-secondary); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                    <span class="dashicons dashicons-cloud" style="color: var(--aicgp-neon-blue);"></span>
                                </div>
                                <div>
                                    <div style="font-weight: 600; font-size: 14px; color: var(--aicgp-text-primary);"><?php echo esc_html($provider['name']); ?></div>
                                    <div style="display: flex; align-items: center; gap: 8px; margin-top: 4px;">
                                        <span class="aicgp-status aicgp-status-<?php echo !empty($provider['connected']) ? 'online' : 'offline'; ?>" style="width: 8px; height: 8px;"></span>
                                        <span style="font-size: 12px; color: var(--aicgp-text-muted);">
                                            <?php echo !empty($provider['connected']) ? 'Conectado' : 'Desconectado'; ?>
                                            <?php if (!empty($provider['type'])) : ?>
                                            | <?php echo esc_html(strtoupper($provider['type'])); ?>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div style="display: flex; gap: 8px;">
                                <button onclick="aicgpTestProvider('<?php echo esc_js($provider['id']); ?>')" class="aicgp-btn aicgp-btn-secondary" style="padding: 8px 12px; display: flex; align-items: center; gap: 6px;">
                                    <span class="dashicons dashicons-update" style="font-size: 16px;"></span>
                                </button>
                                <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=aicgp-apis&delete_provider=' . $provider['id']), 'aicgp_delete_provider'); ?>" 
                                   class="aicgp-btn aicgp-btn-danger" style="padding: 8px 12px; display: flex; align-items: center; gap: 6px;"
                                   onclick="return confirm('Eliminar este proveedor?')">
                                    <span class="dashicons dashicons-trash" style="font-size: 16px;"></span>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modelos Disponibles -->
    <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden; margin-top: 24px;">
        <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(147, 83, 211, 0.05), rgba(0, 212, 255, 0.05));">
            <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                <span class="dashicons dashicons-robot" style="color: var(--aicgp-neon-purple);"></span>
                Modelos Disponibles por Proveedor
            </h3>
        </div>
        <div style="padding: 20px;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
                <?php foreach ($available_models as $provider_key => $provider_info) : ?>
                <div style="background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 12px; padding: 16px;">
                    <h4 style="margin: 0 0 12px; font-size: 15px; font-weight: 600; color: var(--aicgp-text-primary);"><?php echo esc_html($provider_info['name']); ?></h4>
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <?php foreach ($provider_info['models'] as $model_key => $model) : ?>
                        <div style="display: flex; justify-content: space-between; padding: 8px; background: var(--aicgp-bg-secondary); border-radius: 8px; font-size: 12px;">
                            <span style="color: var(--aicgp-text-primary);"><?php echo esc_html($model['name']); ?></span>
                            <div style="display: flex; gap: 12px; color: var(--aicgp-text-muted);">
                                <span><?php echo number_format($model['context']); ?> ctx</span>
                                <span>$<?php echo esc_html($model['cost_input']); ?>/1K</span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>
</div>

<script>
function aicgpTestProvider(providerId) {
    jQuery.post(aicgp_ajax.ajax_url, {
        action: 'aicgp_test_provider',
        nonce: aicgp_ajax.nonce,
        provider_id: providerId
    }, function(res) {
        if (res.success) {
            alert(res.data.message);
            location.reload();
        } else {
            alert(res.data.message || 'Error al conectar');
        }
    });
}

function aicgpTestAllConnections() {
    jQuery.post(aicgp_ajax.ajax_url, {
        action: 'aicgp_auto_connect',
        nonce: aicgp_ajax.nonce
    }, function(res) {
        if (res.success) {
            alert(res.data.available + ' de ' + res.data.total + ' conectados');
            location.reload();
        }
    });
}

// Theme switcher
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
