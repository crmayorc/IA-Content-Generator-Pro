<?php
/**
 * Logs Page Template - AI Content Generator Pro
 * Visor de Logs del Sistema
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

$logger = AICGP_System_Logger::get_instance();
$log_stats = $logger->get_stats();

// Parametros de filtrado
$filter_level = isset($_GET['log_level']) ? sanitize_text_field(wp_unslash($_GET['log_level'])) : '';
$filter_category = isset($_GET['log_category']) ? sanitize_text_field(wp_unslash($_GET['log_category'])) : '';
$search = isset($_GET['log_search']) ? sanitize_text_field(wp_unslash($_GET['log_search'])) : '';
$page = isset($_GET['log_page']) ? max(1, intval($_GET['log_page'])) : 1;

$args = array(
    'level' => $filter_level,
    'category' => $filter_category,
    'search' => $search,
    'per_page' => 50,
    'page' => $page,
);

$logs = $logger->get_logs($args);
$total_logs = $logger->count_logs($args);
$total_pages = ceil($total_logs / 50);

// Procesar acciones
if (isset($_POST['aicgp_clear_logs']) && check_admin_referer('aicgp_logs_action')) {
    $logger->clear_all();
    echo '<div class="notice notice-success is-dismissible"><p>Todos los logs han sido eliminados.</p></div>';
    $logs = array();
    $log_stats = $logger->get_stats();
}
?>
<div class="wrap aicgp-wrap">
    <!-- Header -->
    <div class="aicgp-header">
        <div>
            <h1>Logs del Sistema</h1>
            <p class="aicgp-version">Monitoreo y debugging del plugin</p>
        </div>
        <div class="aicgp-header-actions">
            <button onclick="exportLogs()" class="aicgp-btn aicgp-btn-secondary">
                <span class="dashicons dashicons-download"></span>
                Exportar
            </button>
            <button onclick="refreshLogs()" class="aicgp-btn aicgp-btn-secondary">
                <span class="dashicons dashicons-update"></span>
                Actualizar
            </button>
        </div>
    </div>

    <!-- KPIs -->
    <div class="aicgp-kpis">
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon primary">
                <span class="dashicons dashicons-list-view"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Total Logs</div>
                <div class="aicgp-kpi-value"><?php echo number_format($log_stats['total']); ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon info">
                <span class="dashicons dashicons-calendar-alt"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Hoy</div>
                <div class="aicgp-kpi-value"><?php echo number_format($log_stats['today']); ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon danger">
                <span class="dashicons dashicons-warning"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Errores</div>
                <div class="aicgp-kpi-value"><?php echo number_format($log_stats['errors']); ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon warning">
                <span class="dashicons dashicons-flag"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Warnings</div>
                <div class="aicgp-kpi-value"><?php echo number_format($log_stats['warnings']); ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon danger">
                <span class="dashicons dashicons-dismiss"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Criticos</div>
                <div class="aicgp-kpi-value"><?php echo number_format($log_stats['critical']); ?></div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="aicgp-card" style="margin-bottom: 20px;">
        <div class="aicgp-card-body">
            <form method="get" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
                <input type="hidden" name="page" value="aicgp-logs">
                
                <div class="aicgp-form-group" style="min-width: 150px; margin-bottom: 0;">
                    <label for="log_level">Nivel</label>
                    <select name="log_level" id="log_level">
                        <option value="">Todos</option>
                        <option value="debug" <?php selected($filter_level, 'debug'); ?>>Debug</option>
                        <option value="info" <?php selected($filter_level, 'info'); ?>>Info</option>
                        <option value="warning" <?php selected($filter_level, 'warning'); ?>>Warning</option>
                        <option value="error" <?php selected($filter_level, 'error'); ?>>Error</option>
                        <option value="critical" <?php selected($filter_level, 'critical'); ?>>Critical</option>
                    </select>
                </div>
                
                <div class="aicgp-form-group" style="min-width: 150px; margin-bottom: 0;">
                    <label for="log_category">Categoria</label>
                    <select name="log_category" id="log_category">
                        <option value="">Todas</option>
                        <option value="api" <?php selected($filter_category, 'api'); ?>>API</option>
                        <option value="token" <?php selected($filter_category, 'token'); ?>>Token</option>
                        <option value="cache" <?php selected($filter_category, 'cache'); ?>>Cache</option>
                        <option value="system" <?php selected($filter_category, 'system'); ?>>System</option>
                        <option value="security" <?php selected($filter_category, 'security'); ?>>Security</option>
                        <option value="content" <?php selected($filter_category, 'content'); ?>>Content</option>
                    </select>
                </div>
                
                <div class="aicgp-form-group" style="min-width: 200px; flex: 1; margin-bottom: 0;">
                    <label for="log_search">Buscar</label>
                    <input type="text" name="log_search" id="log_search" placeholder="Buscar en logs..." value="<?php echo esc_attr($search); ?>">
                </div>
                
                <button type="submit" class="aicgp-btn aicgp-btn-primary aicgp-btn-sm">Filtrar</button>
                <a href="<?php echo admin_url('admin.php?page=aicgp-logs'); ?>" class="aicgp-btn aicgp-btn-secondary aicgp-btn-sm">Limpiar</a>
            </form>
        </div>
    </div>

    <!-- Lista de Logs -->
    <div class="aicgp-card">
        <div class="aicgp-card-header">
            <h2>
                <span class="dashicons dashicons-editor-alignleft" style="color: #9353d3;"></span>
                Registros
            </h2>
            <form method="post" style="display: inline;">
                <?php wp_nonce_field('aicgp_logs_action'); ?>
                <button type="submit" name="aicgp_clear_logs" class="aicgp-btn aicgp-btn-danger aicgp-btn-sm" onclick="return confirm('Eliminar todos los logs?')">
                    <span class="dashicons dashicons-trash"></span>
                    Limpiar Todo
                </button>
            </form>
        </div>
        <div class="aicgp-card-body" style="padding: 0;">
            <?php if (empty($logs)) : ?>
            <div class="aicgp-empty" style="padding: 60px;">
                <span class="dashicons dashicons-editor-alignleft" style="font-size: 48px; width: 48px; height: 48px;"></span>
                <h3>No hay logs para mostrar</h3>
            </div>
            <?php else : ?>
            <div style="max-height: 600px; overflow-y: auto;">
                <table class="aicgp-table">
                    <thead style="position: sticky; top: 0; background: #f6f7f7; z-index: 1;">
                        <tr>
                            <th style="width: 150px;">Fecha</th>
                            <th style="width: 80px;">Nivel</th>
                            <th style="width: 100px;">Categoria</th>
                            <th>Mensaje</th>
                            <th style="width: 80px;">Usuario</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log) : 
                            $level_colors = array(
                                'debug' => 'secondary',
                                'info' => 'info',
                                'warning' => 'warning',
                                'error' => 'danger',
                                'critical' => 'danger',
                            );
                            $level_color = $level_colors[$log['level'] ?? 'info'] ?? 'secondary';
                        ?>
                        <tr onclick="toggleLogDetails(<?php echo esc_attr($log['id']); ?>)" style="cursor: pointer;">
                            <td>
                                <span style="font-size: 12px; color: #787c82;">
                                    <?php echo esc_html(date('d M H:i:s', strtotime($log['created_at']))); ?>
                                </span>
                            </td>
                            <td>
                                <span class="aicgp-badge aicgp-badge-<?php echo esc_attr($level_color); ?>">
                                    <?php echo esc_html(strtoupper($log['level'])); ?>
                                </span>
                            </td>
                            <td>
                                <span style="font-size: 12px; color: #787c82;">
                                    <?php echo esc_html($log['category']); ?>
                                </span>
                            </td>
                            <td>
                                <span style="font-size: 13px;">
                                    <?php echo esc_html(wp_trim_words($log['message'], 20)); ?>
                                </span>
                            </td>
                            <td>
                                <span style="font-size: 11px; color: #787c82;">
                                    <?php echo $log['user_id'] ? esc_html($log['user_id']) : 'System'; ?>
                                </span>
                            </td>
                        </tr>
                        <tr id="log-details-<?php echo esc_attr($log['id']); ?>" style="display: none;">
                            <td colspan="5" style="padding: 0;">
                                <div style="padding: 15px; background: #f6f7f7; border-top: 1px solid #dcdcde;">
                                    <div style="font-size: 12px; margin-bottom: 8px;">
                                        <strong>IP:</strong> <?php echo esc_html($log['ip_address']); ?>
                                    </div>
                                    <?php if (!empty($log['context'])) : ?>
                                    <div style="font-size: 12px; font-family: monospace; background: #fff; padding: 10px; border-radius: 4px; overflow-x: auto; border: 1px solid #dcdcde;">
                                        <pre style="margin: 0; color: #787c82;"><?php echo esc_html(json_encode(json_decode($log['context']), JSON_PRETTY_PRINT)); ?></pre>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if ($total_pages > 1) : ?>
            <div style="padding: 15px; display: flex; justify-content: center; gap: 8px; border-top: 1px solid #dcdcde;">
                <?php for ($i = 1; $i <= min($total_pages, 10); $i++) : ?>
                <a href="<?php echo add_query_arg('log_page', $i); ?>" 
                   class="aicgp-btn <?php echo $i === $page ? 'aicgp-btn-primary' : 'aicgp-btn-secondary'; ?> aicgp-btn-sm" 
                   style="padding: 6px 12px;">
                    <?php echo $i; ?>
                </a>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function toggleLogDetails(id) {
    const row = document.getElementById('log-details-' + id);
    row.style.display = row.style.display === 'none' ? 'table-row' : 'none';
}

function refreshLogs() {
    location.reload();
}

function exportLogs() {
    window.location.href = '<?php echo admin_url('admin-ajax.php?action=aicgp_export_logs&nonce=' . wp_create_nonce('aicgp_export_logs')); ?>';
}
</script>
