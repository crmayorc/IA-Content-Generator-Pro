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
$theme_mode = aicgp_get_theme_mode();
$log_stats = AICGP_System_Logger::get_instance()->get_stats();
$providers = get_option('aicgp_providers', array());
$connected = 0;
foreach ($providers as $p) {
    if (!empty($p['connected'])) $connected++;
}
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
            <a href="<?php echo admin_url('admin.php?page=aicgp-history'); ?>" class="aicgp-nav-item active" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: var(--aicgp-neon-blue); background: rgba(0, 212, 255, 0.1); margin-bottom: 4px;">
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
                    Historial
                </h1>
                <p style="color: var(--aicgp-text-muted); margin: 4px 0 0;">Registro de todas las generaciones y uso de tokens</p>
            </div>
            <button onclick="exportHistory()" class="aicgp-btn aicgp-btn-secondary" style="display: flex; align-items: center; gap: 8px;">
                <span class="dashicons dashicons-download"></span>
                Exportar
            </button>
        </header>

        <!-- KPI Cards -->
        <div class="aicgp-kpi-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px;">
            <div class="aicgp-kpi-card blue" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(0, 212, 255, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(0, 212, 255, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-chart-area" style="color: var(--aicgp-neon-blue);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Total Tokens</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo number_format($usage_stats['total_tokens'] ?? 0); ?></div>
            </div>
            
            <div class="aicgp-kpi-card yellow" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(255, 214, 0, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(255, 214, 0, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-money-alt" style="color: var(--aicgp-neon-yellow);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Costo Total</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);">$<?php echo number_format($usage_stats['total_cost'] ?? 0, 4); ?></div>
            </div>
            
            <div class="aicgp-kpi-card purple" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(168, 85, 247, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(168, 85, 247, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-update" style="color: var(--aicgp-neon-purple);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Requests</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo number_format($usage_stats['total_requests'] ?? 0); ?></div>
            </div>
            
            <div class="aicgp-kpi-card green" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(0, 255, 136, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(0, 255, 136, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-saved" style="color: var(--aicgp-neon-green);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Tokens Ahorrados</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo number_format($usage_stats['total_saved'] ?? 0); ?></div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
        <!-- Grafico de Uso -->
        <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden;">
            <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(0, 111, 238, 0.05), rgba(147, 83, 211, 0.05));">
                <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                    <span class="dashicons dashicons-chart-bar" style="color: var(--aicgp-neon-blue);"></span>
                    Uso Diario (Ultimos 30 dias)
                </h3>
            </div>
            <div style="padding: 20px;">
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
                        $color = $tokens > 0 ? 'var(--aicgp-neon-blue)' : 'var(--aicgp-border-color)';
                        echo '<div style="flex: 1; background: ' . $color . '; border-radius: 3px 3px 0 0; height: ' . $height . 'px;" title="' . $date . ': ' . number_format($tokens) . ' tokens"></div>';
                    }
                    ?>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 10px; color: var(--aicgp-text-muted); padding: 0 3px;">
                    <span>Hace 30 dias</span>
                    <span>Hoy</span>
                </div>
            </div>
        </div>

        <!-- Top Modelos -->
        <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden;">
            <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(255, 214, 0, 0.05), rgba(243, 18, 96, 0.05));">
                <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                    <span class="dashicons dashicons-awards" style="color: var(--aicgp-neon-yellow);"></span>
                    Top Modelos
                </h3>
            </div>
            <div style="padding: 20px;">
                <?php
                $usage_by_model = $token_optimizer->get_usage_by_model('month');
                if (empty($usage_by_model)) :
                ?>
                <div style="text-align: center; padding: 40px;">
                    <p style="color: var(--aicgp-text-muted);">Sin datos aun</p>
                </div>
                <?php else : ?>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <?php foreach (array_slice($usage_by_model, 0, 5) as $model) : ?>
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 12px;">
                        <div>
                            <div style="font-weight: 500; font-size: 14px; color: var(--aicgp-text-primary);"><?php echo esc_html($model['model']); ?></div>
                            <div style="font-size: 12px; color: var(--aicgp-text-muted);"><?php echo number_format($model['requests']); ?> requests</div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-weight: 600; color: var(--aicgp-neon-green); font-size: 14px;">$<?php echo number_format($model['cost'], 4); ?></div>
                            <div style="font-size: 12px; color: var(--aicgp-text-muted);"><?php echo number_format($model['tokens']); ?> tokens</div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Tabla de Historial -->
    <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden; margin-top: 24px;">
        <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(147, 83, 211, 0.05), rgba(0, 255, 136, 0.05));">
            <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                <span class="dashicons dashicons-list-view" style="color: var(--aicgp-neon-purple);"></span>
                Registro de Generaciones
            </h3>
        </div>
        <div style="padding: 0; overflow-x: auto;">
            <?php if (empty($logs)) : ?>
            <div style="text-align: center; padding: 60px;">
                <span class="dashicons dashicons-backup" style="font-size: 48px; width: 48px; height: 48px; color: var(--aicgp-text-muted);"></span>
                <h4 style="margin: 16px 0 8px; color: var(--aicgp-text-primary);">No hay registros de generacion</h4>
                <p style="color: var(--aicgp-text-muted); margin: 0;">Los registros apareceran cuando generes contenido</p>
            </div>
            <?php else : ?>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: var(--aicgp-bg-tertiary);">
                        <th style="padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Fecha</th>
                        <th style="padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Proveedor</th>
                        <th style="padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Modelo</th>
                        <th style="padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Tokens</th>
                        <th style="padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Tiempo</th>
                        <th style="padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $log) : ?>
                    <tr style="border-bottom: 1px solid var(--aicgp-border-color);">
                        <td style="padding: 14px 16px; font-size: 13px; color: var(--aicgp-text-primary);"><?php echo esc_html(date('d M Y H:i', strtotime($log->created_at))); ?></td>
                        <td style="padding: 14px 16px; font-size: 13px; color: var(--aicgp-text-primary);"><?php echo esc_html($log->provider); ?></td>
                        <td style="padding: 14px 16px; font-size: 13px; color: var(--aicgp-text-primary);"><?php echo esc_html($log->model); ?></td>
                        <td style="padding: 14px 16px; font-size: 13px; color: var(--aicgp-text-primary);"><?php echo number_format($log->tokens_used); ?></td>
                        <td style="padding: 14px 16px; font-size: 13px; color: var(--aicgp-text-primary);"><?php echo round($log->generation_time, 2); ?>s</td>
                        <td style="padding: 14px 16px;">
                            <span class="aicgp-badge aicgp-badge-<?php echo $log->status === 'success' ? 'success' : 'danger'; ?>" style="padding: 4px 10px; font-size: 11px;">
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
</main>
</div>

<script>
function exportHistory() {
    window.location.href = '<?php echo admin_url('admin-ajax.php?action=aicgp_export_history&nonce=' . wp_create_nonce('aicgp_export_history')); ?>';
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
