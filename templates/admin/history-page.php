<?php
/**
 * History Page Template - AI Content Generator Pro
 * Historial de Generaciones y Estadisticas
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

global $wpdb;
$table_name = $wpdb->prefix . 'aicgp_generation_logs';

// Verificar tabla
$logs = array();
if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name) {
    $logs = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC LIMIT 100");
}

$token_optimizer = AICGP_Token_Optimizer::get_instance();
$usage_stats = $token_optimizer->get_usage_stats('month');
$daily_usage = $token_optimizer->get_daily_usage(30);
?>
<div class="wrap aicgp-wrap">
    <!-- Header -->
    <div class="aicgp-header">
        <div>
            <h1>Historial</h1>
            <p class="aicgp-version">Registro de todas las generaciones y uso de tokens</p>
        </div>
        <div class="aicgp-header-actions">
            <button onclick="exportHistory()" class="aicgp-btn aicgp-btn-secondary">
                <span class="dashicons dashicons-download"></span>
                Exportar
            </button>
        </div>
    </div>

    <!-- KPIs -->
    <div class="aicgp-kpis">
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon primary">
                <span class="dashicons dashicons-chart-area"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Total Tokens</div>
                <div class="aicgp-kpi-value"><?php echo number_format($usage_stats['total_tokens'] ?? 0); ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon warning">
                <span class="dashicons dashicons-money-alt"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Costo Total</div>
                <div class="aicgp-kpi-value">$<?php echo number_format($usage_stats['total_cost'] ?? 0, 4); ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon secondary">
                <span class="dashicons dashicons-update"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Requests</div>
                <div class="aicgp-kpi-value"><?php echo number_format($usage_stats['total_requests'] ?? 0); ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon success">
                <span class="dashicons dashicons-saved"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Tokens Ahorrados</div>
                <div class="aicgp-kpi-value"><?php echo number_format($usage_stats['total_saved'] ?? 0); ?></div>
            </div>
        </div>
    </div>

    <div class="aicgp-grid-2">
        <!-- Grafico de Uso -->
        <div class="aicgp-card">
            <div class="aicgp-card-header">
                <h2>
                    <span class="dashicons dashicons-chart-bar" style="color: #2271b1;"></span>
                    Uso Diario (Ultimos 30 dias)
                </h2>
            </div>
            <div class="aicgp-card-body">
                <div id="usage-chart" style="height: 200px; display: flex; align-items: end; gap: 3px; padding: 20px 0;">
                    <?php
                    $max_tokens = 1;
                    foreach ($daily_usage as $day) {
                        $max_tokens = max($max_tokens, $day['tokens']);
                    }
                    for ($i = 29; $i >= 0; $i--) {
                        $date = date('Y-m-d', strtotime("-$i days"));
                        $day_data = array_filter($daily_usage, function($d) use ($date) {
                            return $d['date'] === $date;
                        });
                        $tokens = !empty($day_data) ? reset($day_data)['tokens'] : 0;
                        $height = $max_tokens > 0 ? max(5, ($tokens / $max_tokens) * 180) : 5;
                        $color = $tokens > 0 ? '#2271b1' : '#dcdcde';
                        echo '<div style="flex: 1; background: ' . $color . '; border-radius: 3px 3px 0 0; height: ' . $height . 'px;" title="' . $date . ': ' . number_format($tokens) . ' tokens"></div>';
                    }
                    ?>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 10px; color: #787c82; padding: 0 3px;">
                    <span>Hace 30 dias</span>
                    <span>Hoy</span>
                </div>
            </div>
        </div>

        <!-- Top Modelos -->
        <div class="aicgp-card">
            <div class="aicgp-card-header">
                <h2>
                    <span class="dashicons dashicons-awards" style="color: #dba617;"></span>
                    Top Modelos
                </h2>
            </div>
            <div class="aicgp-card-body">
                <?php
                $usage_by_model = $token_optimizer->get_usage_by_model('month');
                if (empty($usage_by_model)) :
                ?>
                <div class="aicgp-empty" style="padding: 40px;">
                    <p>Sin datos aun</p>
                </div>
                <?php else : ?>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <?php foreach (array_slice($usage_by_model, 0, 5) as $model) : ?>
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 12px; background: #f6f7f7; border-radius: 4px;">
                        <div>
                            <div style="font-weight: 500; font-size: 13px;"><?php echo esc_html($model['model']); ?></div>
                            <div style="font-size: 11px; color: #787c82;"><?php echo number_format($model['requests']); ?> requests</div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-weight: 600; color: #00a32a; font-size: 13px;">$<?php echo number_format($model['cost'], 4); ?></div>
                            <div style="font-size: 11px; color: #787c82;"><?php echo number_format($model['tokens']); ?> tokens</div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Tabla de Historial -->
    <div class="aicgp-card" style="margin-top: 20px;">
        <div class="aicgp-card-header">
            <h2>
                <span class="dashicons dashicons-list-view" style="color: #9353d3;"></span>
                Registro de Generaciones
            </h2>
        </div>
        <div class="aicgp-card-body" style="padding: 0;">
            <?php if (empty($logs)) : ?>
            <div class="aicgp-empty" style="padding: 60px;">
                <span class="dashicons dashicons-backup" style="font-size: 48px; width: 48px; height: 48px;"></span>
                <h3>No hay registros de generacion</h3>
                <p>Los registros apareceran cuando generes contenido</p>
            </div>
            <?php else : ?>
            <table class="aicgp-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Proveedor</th>
                        <th>Modelo</th>
                        <th>Tokens</th>
                        <th>Tiempo</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $log) : ?>
                    <tr>
                        <td><?php echo esc_html(date('d M Y H:i', strtotime($log->created_at))); ?></td>
                        <td><?php echo esc_html($log->provider); ?></td>
                        <td><?php echo esc_html($log->model); ?></td>
                        <td><?php echo number_format($log->tokens_used); ?></td>
                        <td><?php echo round($log->generation_time, 2); ?>s</td>
                        <td>
                            <span class="aicgp-badge aicgp-badge-<?php echo $log->status === 'success' ? 'success' : 'danger'; ?>">
                                <?php echo esc_html($log->status === 'success' ? 'Exitoso' : 'Error'); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function exportHistory() {
    window.location.href = '<?php echo admin_url('admin-ajax.php?action=aicgp_export_history&nonce=' . wp_create_nonce('aicgp_export_history')); ?>';
}
</script>
