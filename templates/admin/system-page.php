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
<div class="wrap aicgp-wrap">
    <!-- Header -->
    <div class="aicgp-header">
        <div>
            <h1>Sistema</h1>
            <p class="aicgp-version">Diagnostico y estado del sistema</p>
        </div>
        <button onclick="runDiagnostics()" class="aicgp-btn aicgp-btn-primary">
            <span class="dashicons dashicons-update"></span>
            Ejecutar Diagnostico
        </button>
    </div>

    <!-- Estado General -->
    <div class="aicgp-kpis">
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon <?php echo $all_ok ? 'success' : 'warning'; ?>">
                <span class="dashicons dashicons-<?php echo $all_ok ? 'yes-alt' : 'warning'; ?>"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Estado General</div>
                <div class="aicgp-kpi-value"><?php echo $all_ok ? 'OK' : 'Alertas'; ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon primary">
                <span class="dashicons dashicons-editor-code"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">PHP Version</div>
                <div class="aicgp-kpi-value"><?php echo esc_html($system_info['php_version']); ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon secondary">
                <span class="dashicons dashicons-wordpress-alt"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">WordPress</div>
                <div class="aicgp-kpi-value"><?php echo esc_html($system_info['wp_version']); ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon warning">
                <span class="dashicons dashicons-database"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">MySQL</div>
                <div class="aicgp-kpi-value"><?php echo esc_html($system_info['mysql_version']); ?></div>
            </div>
        </div>
    </div>

    <div class="aicgp-grid-2">
        <!-- Verificaciones -->
        <div class="aicgp-card">
            <div class="aicgp-card-header">
                <h2>
                    <span class="dashicons dashicons-yes-alt" style="color: #00a32a;"></span>
                    Verificaciones del Sistema
                </h2>
            </div>
            <div class="aicgp-card-body">
                <div style="display: flex; flex-direction: column; gap: 10px;">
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
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 12px; background: #f6f7f7; border-radius: 4px;">
                        <div>
                            <div style="font-weight: 500; font-size: 14px;"><?php echo esc_html($item['label']); ?></div>
                            <div style="font-size: 11px; color: #787c82;"><?php echo esc_html($item['desc']); ?></div>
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
        <div class="aicgp-card">
            <div class="aicgp-card-header">
                <h2>
                    <span class="dashicons dashicons-database" style="color: #9353d3;"></span>
                    Estado de Tablas
                </h2>
            </div>
            <div class="aicgp-card-body">
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <?php
                    $table_names = array(
                        $wpdb->prefix . 'aicgp_generation_logs' => 'Logs de Generacion',
                        $wpdb->prefix . 'aicgp_token_logs' => 'Logs de Tokens',
                        $wpdb->prefix . 'aicgp_system_logs' => 'Logs del Sistema',
                        $wpdb->prefix . 'aicgp_templates' => 'Plantillas',
                    );
                    foreach ($table_names as $table => $name) :
                    ?>
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 12px; background: #f6f7f7; border-radius: 4px;">
                        <div>
                            <div style="font-weight: 500; font-size: 14px;"><?php echo esc_html($name); ?></div>
                            <div style="font-size: 11px; color: #787c82; font-family: monospace;"><?php echo esc_html($table); ?></div>
                        </div>
                        <span class="aicgp-badge aicgp-badge-<?php echo $table_status[$table] ? 'success' : 'danger'; ?>">
                            <?php echo $table_status[$table] ? 'Creada' : 'Falta'; ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if (in_array(false, $table_status, true)) : ?>
                <div style="margin-top: 15px;">
                    <button onclick="createTables()" class="aicgp-btn aicgp-btn-primary" style="width: 100%;">
                        <span class="dashicons dashicons-plus-alt2"></span>
                        Crear Tablas Faltantes
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Configuracion PHP -->
    <div class="aicgp-card" style="margin-top: 20px;">
        <div class="aicgp-card-header">
            <h2>
                <span class="dashicons dashicons-admin-tools" style="color: #2271b1;"></span>
                Configuracion PHP
            </h2>
        </div>
        <div class="aicgp-card-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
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
                <div style="padding: 15px; background: #f6f7f7; border-radius: 4px;">
                    <div style="font-size: 12px; color: #787c82; margin-bottom: 4px;"><?php echo esc_html($item['label']); ?></div>
                    <div style="font-size: 20px; font-weight: 700;"><?php echo esc_html($current); ?></div>
                    <div style="font-size: 11px; color: #787c82;">Recomendado: <?php echo esc_html($item['recommended']); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Acciones del Sistema -->
    <div class="aicgp-card" style="margin-top: 20px;">
        <div class="aicgp-card-header">
            <h2>
                <span class="dashicons dashicons-admin-generic" style="color: #dba617;"></span>
                Acciones del Sistema
            </h2>
        </div>
        <div class="aicgp-card-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <button onclick="clearCache()" class="aicgp-btn aicgp-btn-secondary" style="padding: 20px; flex-direction: column;">
                    <span class="dashicons dashicons-update" style="font-size: 24px; width: 24px; height: 24px;"></span>
                    <span style="margin-top: 8px;">Limpiar Cache</span>
                </button>
                <button onclick="clearLogs()" class="aicgp-btn aicgp-btn-secondary" style="padding: 20px; flex-direction: column;">
                    <span class="dashicons dashicons-trash" style="font-size: 24px; width: 24px; height: 24px;"></span>
                    <span style="margin-top: 8px;">Limpiar Logs</span>
                </button>
                <button onclick="resetStats()" class="aicgp-btn aicgp-btn-danger" style="padding: 20px; flex-direction: column;">
                    <span class="dashicons dashicons-image-rotate" style="font-size: 24px; width: 24px; height: 24px;"></span>
                    <span style="margin-top: 8px;">Resetear Estadisticas</span>
                </button>
            </div>
        </div>
    </div>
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
</script>
