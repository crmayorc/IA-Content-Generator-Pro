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
$theme_mode = aicgp_get_theme_mode();
$providers = get_option('aicgp_providers', array());
$connected = 0;
foreach ($providers as $p) {
    if (!empty($p['connected'])) $connected++;
}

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
            <a href="<?php echo admin_url('admin.php?page=aicgp-logs'); ?>" class="aicgp-nav-item active" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: var(--aicgp-neon-blue); background: rgba(0, 212, 255, 0.1);">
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
                    Logs del Sistema
                </h1>
                <p style="color: var(--aicgp-text-muted); margin: 4px 0 0;">Monitoreo y debugging del plugin</p>
            </div>
            <div style="display: flex; gap: 8px;">
                <button onclick="exportLogs()" class="aicgp-btn aicgp-btn-secondary" style="display: flex; align-items: center; gap: 8px;">
                    <span class="dashicons dashicons-download"></span>
                    Exportar
                </button>
                <button onclick="refreshLogs()" class="aicgp-btn aicgp-btn-secondary" style="display: flex; align-items: center; gap: 8px;">
                    <span class="dashicons dashicons-update"></span>
                    Actualizar
                </button>
            </div>
        </header>

        <!-- KPI Cards -->
        <div class="aicgp-kpi-grid" style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 16px; margin-bottom: 24px;">
            <div class="aicgp-kpi-card blue" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(0, 212, 255, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(0, 212, 255, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-list-view" style="color: var(--aicgp-neon-blue);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Total Logs</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo number_format($log_stats['total']); ?></div>
            </div>
            
            <div class="aicgp-kpi-card purple" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(168, 85, 247, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(168, 85, 247, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-calendar-alt" style="color: var(--aicgp-neon-purple);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Hoy</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo number_format($log_stats['today']); ?></div>
            </div>
            
            <div class="aicgp-kpi-card red" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(243, 18, 96, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(243, 18, 96, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-warning" style="color: var(--aicgp-neon-pink);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Errores</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo number_format($log_stats['errors']); ?></div>
            </div>
            
            <div class="aicgp-kpi-card yellow" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(255, 214, 0, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(255, 214, 0, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-flag" style="color: var(--aicgp-neon-yellow);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Warnings</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo number_format($log_stats['warnings']); ?></div>
            </div>
            
            <div class="aicgp-kpi-card red" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(243, 18, 96, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(243, 18, 96, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-dismiss" style="color: var(--aicgp-neon-pink);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Criticos</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo number_format($log_stats['critical']); ?></div>
            </div>
        </div>

        <!-- Filtros -->
        <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden; margin-bottom: 24px;">
            <div style="padding: 20px;">
                <form method="get" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
                    <input type="hidden" name="page" value="aicgp-logs">
                    
                    <div style="min-width: 150px; margin-bottom: 0;">
                        <label for="log_level" style="display: block; font-size: 12px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Nivel</label>
                        <select name="log_level" id="log_level" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                            <option value="">Todos</option>
                            <option value="debug" <?php selected($filter_level, 'debug'); ?>>Debug</option>
                            <option value="info" <?php selected($filter_level, 'info'); ?>>Info</option>
                            <option value="warning" <?php selected($filter_level, 'warning'); ?>>Warning</option>
                            <option value="error" <?php selected($filter_level, 'error'); ?>>Error</option>
                            <option value="critical" <?php selected($filter_level, 'critical'); ?>>Critical</option>
                        </select>
                    </div>
                    
                    <div style="min-width: 150px; margin-bottom: 0;">
                        <label for="log_category" style="display: block; font-size: 12px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Categoria</label>
                        <select name="log_category" id="log_category" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                            <option value="">Todas</option>
                            <option value="api" <?php selected($filter_category, 'api'); ?>>API</option>
                            <option value="token" <?php selected($filter_category, 'token'); ?>>Token</option>
                            <option value="cache" <?php selected($filter_category, 'cache'); ?>>Cache</option>
                            <option value="system" <?php selected($filter_category, 'system'); ?>>System</option>
                            <option value="security" <?php selected($filter_category, 'security'); ?>>Security</option>
                            <option value="content" <?php selected($filter_category, 'content'); ?>>Content</option>
                        </select>
                    </div>
                    
                    <div style="min-width: 200px; flex: 1; margin-bottom: 0;">
                        <label for="log_search" style="display: block; font-size: 12px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Buscar</label>
                        <input type="text" name="log_search" id="log_search" placeholder="Buscar en logs..." value="<?php echo esc_attr($search); ?>" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                    </div>
                    
                    <button type="submit" class="aicgp-btn aicgp-btn-primary" style="padding: 10px 20px; display: flex; align-items: center; gap: 8px;">Filtrar</button>
                    <a href="<?php echo admin_url('admin.php?page=aicgp-logs'); ?>" class="aicgp-btn aicgp-btn-secondary" style="padding: 10px 20px; display: flex; align-items: center; gap: 8px;">Limpiar</a>
                </form>
            </div>
        </div>

    <!-- Lista de Logs -->
    <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden;">
        <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(147, 83, 211, 0.05), rgba(0, 212, 255, 0.05)); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                <span class="dashicons dashicons-editor-alignleft" style="color: var(--aicgp-neon-purple);"></span>
                Registros
            </h3>
            <form method="post" style="display: inline;">
                <?php wp_nonce_field('aicgp_logs_action'); ?>
                <button type="submit" name="aicgp_clear_logs" class="aicgp-btn aicgp-btn-danger" style="padding: 8px 16px; display: flex; align-items: center; gap: 6px;" onclick="return confirm('Eliminar todos los logs?')">
                    <span class="dashicons dashicons-trash" style="font-size: 16px;"></span>
                    Limpiar Todo
                </button>
            </form>
        </div>
        <div style="padding: 0; overflow-x: auto;">
            <?php if (empty($logs)) : ?>
            <div style="text-align: center; padding: 60px;">
                <span class="dashicons dashicons-editor-alignleft" style="font-size: 48px; width: 48px; height: 48px; color: var(--aicgp-text-muted);"></span>
                <h4 style="margin: 16px 0 8px; color: var(--aicgp-text-primary);">No hay logs para mostrar</h4>
            </div>
            <?php else : ?>
            <div style="max-height: 600px; overflow-y: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="position: sticky; top: 0; background: var(--aicgp-bg-tertiary); z-index: 1;">
                        <tr>
                            <th style="width: 150px; padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase;">Fecha</th>
                            <th style="width: 80px; padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase;">Nivel</th>
                            <th style="width: 100px; padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase;">Categoria</th>
                            <th style="padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase;">Mensaje</th>
                            <th style="width: 80px; padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase;">Usuario</th>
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
                        <tr onclick="toggleLogDetails(<?php echo esc_attr($log['id']); ?>)" style="cursor: pointer; border-bottom: 1px solid var(--aicgp-border-color);">
                            <td style="padding: 14px 16px;">
                                <span style="font-size: 12px; color: var(--aicgp-text-muted);">
                                    <?php echo esc_html(date('d M H:i:s', strtotime($log['created_at']))); ?>
                                </span>
                            </td>
                            <td style="padding: 14px 16px;">
                                <span class="aicgp-badge aicgp-badge-<?php echo esc_attr($level_color); ?>" style="padding: 4px 10px; font-size: 10px;">
                                    <?php echo esc_html(strtoupper($log['level'])); ?>
                                </span>
                            </td>
                            <td style="padding: 14px 16px;">
                                <span style="font-size: 12px; color: var(--aicgp-text-muted);">
                                    <?php echo esc_html($log['category']); ?>
                                </span>
                            </td>
                            <td style="padding: 14px 16px;">
                                <span style="font-size: 13px; color: var(--aicgp-text-primary);">
                                    <?php echo esc_html(wp_trim_words($log['message'], 20)); ?>
                                </span>
                            </td>
                            <td style="padding: 14px 16px;">
                                <span style="font-size: 11px; color: var(--aicgp-text-muted);">
                                    <?php echo $log['user_id'] ? esc_html($log['user_id']) : 'System'; ?>
                                </span>
                            </td>
                        </tr>
                        <tr id="log-details-<?php echo esc_attr($log['id']); ?>" style="display: none;">
                            <td colspan="5" style="padding: 0;">
                                <div style="padding: 15px; background: var(--aicgp-bg-tertiary); border-top: 1px solid var(--aicgp-border-color);">
                                    <div style="font-size: 12px; margin-bottom: 8px;">
                                        <strong>IP:</strong> <?php echo esc_html($log['ip_address']); ?>
                                    </div>
                                    <?php if (!empty($log['context'])) : ?>
                                    <div style="font-size: 12px; font-family: monospace; background: var(--aicgp-bg-secondary); padding: 10px; border-radius: 8px; overflow-x: auto; border: 1px solid var(--aicgp-border-color);">
                                        <pre style="margin: 0; color: var(--aicgp-text-muted);"><?php echo esc_html(json_encode(json_decode($log['context']), JSON_PRETTY_PRINT)); ?></pre>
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
            <div style="padding: 15px; display: flex; justify-content: center; gap: 8px; border-top: 1px solid var(--aicgp-border-color);">
                <?php for ($i = 1; $i <= min($total_pages, 10); $i++) : ?>
                <a href="<?php echo add_query_arg('log_page', $i); ?>" 
                   class="aicgp-btn <?php echo $i === $page ? 'aicgp-btn-primary' : 'aicgp-btn-secondary'; ?>" 
                   style="padding: 8px 14px;">
                    <?php echo $i; ?>
                </a>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</main>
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
