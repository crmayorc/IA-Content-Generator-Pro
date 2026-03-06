<?php
/**
 * System Page Template - AI Content Generator Pro
 * Diagnostico del Sistema
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

global $wpdb;

$theme_mode = aicgp_get_theme_mode();
$providers = get_option('aicgp_providers', array());
$log_stats = AICGP_System_Logger::get_instance()->get_stats();

$connected = 0;
foreach ($providers as $p) {
    if (!empty($p['connected'])) $connected++;
}

// Informacion del sistema
$system_info = array(
    'php_version' => phpversion(),
    'wp_version' => get_bloginfo('version'),
    'mysql_version' => $wpdb->db_version(),
    'memory_limit' => ini_get('memory_limit'),
    'max_execution_time' => ini_get('max_execution_time'),
    'upload_max_filesize' => ini_get('upload_max_filesize'),
    'post_max_size' => ini_get('post_max_size'),
);

// Verificar requisitos
$checks = array(
    'php_version' => version_compare(phpversion(), '8.0', '>='),
    'wp_version' => version_compare(get_bloginfo('version'), '6.0', '>='),
    'curl' => function_exists('curl_init'),
    'json' => function_exists('json_encode'),
    'mbstring' => extension_loaded('mbstring'),
    'openssl' => extension_loaded('openssl'),
);

// Verificar tablas
$tables = array(
    $wpdb->prefix . 'aicgp_generation_logs',
    $wpdb->prefix . 'aicgp_token_logs',
    $wpdb->prefix . 'aicgp_system_logs',
    $wpdb->prefix . 'aicgp_templates',
);

$table_status = array();
foreach ($tables as $table) {
    $table_status[$table] = $wpdb->get_var("SHOW TABLES LIKE '$table'") === $table;
}

$all_ok = !in_array(false, $checks, true);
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
                    Sistema
                </h1>
                <p style="color: var(--aicgp-text-muted); margin: 4px 0 0;">Diagnostico y estado del sistema</p>
            </div>
            <button onclick="runDiagnostics()" style="padding: 10px 20px; background: linear-gradient(135deg, var(--aicgp-neon-blue), var(--aicgp-neon-purple)); border: none; border-radius: 10px; color: white; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                <span class="dashicons dashicons-update"></span>
                Ejecutar Diagnostico
            </button>
        </header>

        <!-- Estado General -->
        <div class="aicgp-kpi-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px;">
            <div class="aicgp-kpi-card <?php echo $all_ok ? 'green' : 'yellow'; ?>" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(<?php echo $all_ok ? '0, 255, 136' : '255, 214, 0'; ?>, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(<?php echo $all_ok ? '0, 255, 136' : '255, 214, 0'; ?>, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-<?php echo $all_ok ? 'yes-alt' : 'warning'; ?>" style="color: var(--aicgp-<?php echo $all_ok ? 'neon-green' : 'neon-yellow'; ?>);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Estado General</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo $all_ok ? 'OK' : 'Alertas'; ?></div>
            </div>
            
            <div class="aicgp-kpi-card blue" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(0, 212, 255, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(0, 212, 255, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-editor-code" style="color: var(--aicgp-neon-blue);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">PHP Version</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo esc_html($system_info['php_version']); ?></div>
            </div>
            
            <div class="aicgp-kpi-card purple" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(168, 85, 247, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(168, 85, 247, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-wordpress-alt" style="color: var(--aicgp-neon-purple);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">WordPress</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo esc_html($system_info['wp_version']); ?></div>
            </div>
            
            <div class="aicgp-kpi-card yellow" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(255, 214, 0, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(255, 214, 0, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-database" style="color: var(--aicgp-neon-yellow);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">MySQL</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo esc_html($system_info['mysql_version']); ?></div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
            <!-- Verificaciones -->
            <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden; margin-bottom: 24px;">
                <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(0, 255, 136, 0.05), rgba(0, 212, 255, 0.05));">
                    <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                        <span class="dashicons dashicons-yes-alt" style="color: var(--aicgp-neon-green);"></span>
                        Verificaciones del Sistema
                    </h3>
                </div>
                <div style="padding: 20px;">
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <?php
                        $check_items = array(
                            'php_version' => array('label' => 'PHP 8.0+', 'desc' => 'Version actual: ' . $system_info['php_version']),
                            'wp_version' => array('label' => 'WordPress 6.0+', 'desc' => 'Version actual: ' . $system_info['wp_version']),
                            'curl' => array('label' => 'cURL Extension', 'desc' => 'Requerido para APIs'),
                            'json' => array('label' => 'JSON Support', 'desc' => 'Requerido para respuestas API'),
                            'mbstring' => array('label' => 'Mbstring Extension', 'desc' => 'Para manejo de strings'),
                            'openssl' => array('label' => 'OpenSSL Extension', 'desc' => 'Para conexiones seguras'),
                        );
                        foreach ($check_items as $key => $item) :
                        ?>
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px; background: var(--aicgp-bg-tertiary); border-radius: 10px;">
                            <div>
                                <div style="font-weight: 500; font-size: 14px; color: var(--aicgp-text-primary);"><?php echo esc_html($item['label']); ?></div>
                                <div style="font-size: 11px; color: var(--aicgp-text-muted);"><?php echo esc_html($item['desc']); ?></div>
                            </div>
                            <span class="aicgp-badge aicgp-badge-<?php echo $checks[$key] ? 'success' : 'danger'; ?>">
                                <?php echo $checks[$key] ? 'OK' : 'Error'; ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Estado de Tablas -->
            <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden; margin-bottom: 24px;">
                <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(147, 83, 211, 0.05), rgba(0, 212, 255, 0.05));">
                    <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                        <span class="dashicons dashicons-database" style="color: var(--aicgp-neon-purple);"></span>
                        Estado de Tablas
                    </h3>
                </div>
                <div style="padding: 20px;">
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <?php
                        $table_names = array(
                            $wpdb->prefix . 'aicgp_generation_logs' => 'Logs de Generacion',
                            $wpdb->prefix . 'aicgp_token_logs' => 'Logs de Tokens',
                            $wpdb->prefix . 'aicgp_system_logs' => 'Logs del Sistema',
                            $wpdb->prefix . 'aicgp_templates' => 'Plantillas',
                        );
                        foreach ($table_names as $table => $name) :
                        ?>
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px; background: var(--aicgp-bg-tertiary); border-radius: 10px;">
                            <div>
                                <div style="font-weight: 500; font-size: 14px; color: var(--aicgp-text-primary);"><?php echo esc_html($name); ?></div>
                                <div style="font-size: 11px; color: var(--aicgp-text-muted); font-family: monospace;"><?php echo esc_html($table); ?></div>
                            </div>
                            <span class="aicgp-badge aicgp-badge-<?php echo $table_status[$table] ? 'success' : 'danger'; ?>">
                                <?php echo $table_status[$table] ? 'Creada' : 'Falta'; ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <?php if (in_array(false, $table_status, true)) : ?>
                    <div style="margin-top: 16px;">
                        <button onclick="createTables()" style="width: 100%; padding: 12px 20px; background: linear-gradient(135deg, var(--aicgp-neon-blue), var(--aicgp-neon-purple)); border: none; border-radius: 10px; color: white; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <span class="dashicons dashicons-plus-alt2"></span>
                            Crear Tablas Faltantes
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Configuracion PHP -->
        <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden; margin-bottom: 24px;">
            <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(0, 212, 255, 0.05), rgba(147, 83, 211, 0.05));">
                <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                    <span class="dashicons dashicons-admin-tools" style="color: var(--aicgp-neon-blue);"></span>
                    Configuracion PHP
                </h3>
            </div>
            <div style="padding: 20px;">
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;">
                    <?php
                    $config_items = array(
                        'memory_limit' => array('label' => 'Memory Limit', 'recommended' => '256M'),
                        'max_execution_time' => array('label' => 'Max Execution Time', 'recommended' => '300s'),
                        'upload_max_filesize' => array('label' => 'Upload Max Size', 'recommended' => '64M'),
                        'post_max_size' => array('label' => 'Post Max Size', 'recommended' => '64M'),
                    );
                    foreach ($config_items as $key => $item) :
                        $current = $system_info[$key];
                    ?>
                    <div style="padding: 16px; background: var(--aicgp-bg-tertiary); border-radius: 12px; text-align: center;">
                        <div style="font-size: 12px; color: var(--aicgp-text-muted); margin-bottom: 4px;"><?php echo esc_html($item['label']); ?></div>
                        <div style="font-size: 20px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo esc_html($current); ?></div>
                        <div style="font-size: 11px; color: var(--aicgp-text-muted);">Recomendado: <?php echo esc_html($item['recommended']); ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Acciones del Sistema -->
        <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden; margin-bottom: 24px;">
            <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(255, 214, 0, 0.05), rgba(0, 212, 255, 0.05));">
                <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                    <span class="dashicons dashicons-admin-generic" style="color: var(--aicgp-neon-yellow);"></span>
                    Acciones del Sistema
                </h3>
            </div>
            <div style="padding: 20px;">
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;">
                    <button onclick="clearCache()" style="padding: 20px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 12px; color: var(--aicgp-text-primary); cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 8px;">
                        <span class="dashicons dashicons-update" style="font-size: 24px; width: 24px; height: 24px; color: var(--aicgp-neon-blue);"></span>
                        <span style="font-weight: 500;">Limpiar Cache</span>
                    </button>
                    <button onclick="clearLogs()" style="padding: 20px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 12px; color: var(--aicgp-text-primary); cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 8px;">
                        <span class="dashicons dashicons-trash" style="font-size: 24px; width: 24px; height: 24px; color: var(--aicgp-neon-yellow);"></span>
                        <span style="font-weight: 500;">Limpiar Logs</span>
                    </button>
                    <button onclick="resetStats()" style="padding: 20px; background: rgba(255, 0, 110, 0.1); border: 1px solid rgba(255, 0, 110, 0.3); border-radius: 12px; color: var(--aicgp-neon-pink); cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 8px;">
                        <span class="dashicons dashicons-image-rotate" style="font-size: 24px; width: 24px; height: 24px;"></span>
                        <span style="font-weight: 500;">Resetear Estadisticas</span>
                    </button>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
function runDiagnostics() {
    location.reload();
}

function createTables() {
    jQuery.post(aicgp_ajax.ajax_url, {
        action: 'aicgp_create_tables',
        nonce: aicgp_ajax.nonce
    }, function(res) {
        if (res.success) {
            alert('Tablas creadas correctamente');
            location.reload();
        } else {
            alert('Error al crear tablas');
        }
    });
}

function clearCache() {
    jQuery.post(aicgp_ajax.ajax_url, {
        action: 'aicgp_clear_cache',
        nonce: aicgp_ajax.nonce
    }, function(res) {
        alert('Cache limpiado');
    });
}

function clearLogs() {
    if (confirm('Estas seguro de limpiar todos los logs?')) {
        jQuery.post(aicgp_ajax.ajax_url, {
            action: 'aicgp_clear_logs',
            nonce: aicgp_ajax.nonce
        }, function(res) {
            alert('Logs eliminados');
            location.reload();
        });
    }
}

function resetStats() {
    if (confirm('Estas seguro de resetear todas las estadisticas? Esta accion no se puede deshacer.')) {
        jQuery.post(aicgp_ajax.ajax_url, {
            action: 'aicgp_reset_stats',
            nonce: aicgp_ajax.nonce
        }, function(res) {
            alert('Estadisticas reseteadas');
            location.reload();
        });
    }
}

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
