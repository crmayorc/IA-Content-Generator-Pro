<?php
/**
 * Main Dashboard - AI Content Generator Pro
 * Dashboard tipo aplicación con Sidebar
 * 
 * @package AIContentGeneratorPro
 */

if (!defined('ABSPATH')) {
    exit;
}

$providers = get_option('aicgp_providers', array());
$token_stats = get_option('aicgp_token_stats', array());
$log_stats = AICGP_System_Logger::get_instance()->get_stats();
$theme_mode = aicgp_get_theme_mode();

// Get dynamic percentage change for tokens
$token_change = aicgp_get_token_percentage_change();

$connected = 0;
$total_providers = count($providers);
foreach ($providers as $p) {
    if (!empty($p['connected'])) {
        $connected++;
    }
}
?>
<div class="aicgp-dashboard">
    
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
        <div class="aicgp-nav-section">
            <div class="aicgp-nav-section-label">Principal</div>
            <a href="<?php echo admin_url('admin.php?page=ai-content-generator-pro'); ?>" class="aicgp-nav-item active">
                <span class="dashicons dashicons-dashboard"></span>
                <span class="aicgp-nav-item-text">Dashboard</span>
            </a>
            <a href="<?php echo admin_url('admin.php?page=aicgp-content'); ?>" class="aicgp-nav-item">
                <span class="dashicons dashicons-admin-generic"></span>
                <span class="aicgp-nav-item-text">Generar</span>
            </a>
            <a href="<?php echo admin_url('admin.php?page=aicgp-apis'); ?>" class="aicgp-nav-item">
                <span class="dashicons dashicons-cloud"></span>
                <span class="aicgp-nav-item-text">APIs</span>
                <?php if ($connected > 0): ?>
                <span class="aicgp-status aicgp-status-online" style="margin-left: auto;"></span>
                <?php endif; ?>
            </a>
            
            <div class="aicgp-nav-section-label">Contenido</div>
            <a href="<?php echo admin_url('admin.php?page=aicgp-blogs'); ?>" class="aicgp-nav-item">
                <span class="dashicons dashicons-edit-large"></span>
                <span class="aicgp-nav-item-text">Blogs</span>
            </a>
            <a href="<?php echo admin_url('admin.php?page=aicgp-templates'); ?>" class="aicgp-nav-item">
                <span class="dashicons dashicons-media-document"></span>
                <span class="aicgp-nav-item-text">Plantillas</span>
            </a>
            <a href="<?php echo admin_url('admin.php?page=aicgp-history'); ?>" class="aicgp-nav-item">
                <span class="dashicons dashicons-backup"></span>
                <span class="aicgp-nav-item-text">Historial</span>
            </a>
            
            <div class="aicgp-nav-section-label">Sistema</div>
            <a href="<?php echo admin_url('admin.php?page=aicgp-models'); ?>" class="aicgp-nav-item">
                <span class="dashicons dashicons-analytics"></span>
                <span class="aicgp-nav-item-text">Modelos</span>
            </a>
            <a href="<?php echo admin_url('admin.php?page=aicgp-settings'); ?>" class="aicgp-nav-item">
                <span class="dashicons dashicons-admin-settings"></span>
                <span class="aicgp-nav-item-text">Ajustes</span>
            </a>
            <a href="<?php echo admin_url('admin.php?page=aicgp-logs'); ?>" class="aicgp-nav-item">
                <span class="dashicons dashicons-editor-alignleft"></span>
                <span class="aicgp-nav-item-text">Logs</span>
                <?php if ($log_stats['errors'] > 0): ?>
                <span class="aicgp-badge aicgp-badge-danger" style="margin-left: auto;"><?php echo $log_stats['errors']; ?></span>
                <?php endif; ?>
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="aicgp-main-content">
        
        <!-- Header -->
        <header class="aicgp-page-header">
            <div>
                <h1 class="aicgp-page-title">Dashboard</h1>
                <p class="aicgp-page-subtitle">Resumen de tu generación de contenido con IA</p>
            </div>
            <a href="<?php echo admin_url('admin.php?page=aicgp-content'); ?>" class="aicgp-btn aicgp-btn-primary">
                <span class="dashicons dashicons-plus"></span>
                Nuevo Contenido
            </a>
        </header>

        <!-- KPI Cards -->
        <div class="aicgp-kpi-grid">
            <!-- Tokens -->
            <div class="aicgp-kpi-card blue">
                <div class="aicgp-kpi-header">
                    <div class="aicgp-kpi-icon">
                        <span class="dashicons dashicons-chart-area"></span>
                    </div>
                    <span class="aicgp-kpi-label">Tokens</span>
                </div>
                <div class="aicgp-kpi-value"><?php echo number_format($token_stats['total_tokens'] ?? 0); ?></div>
                <div class="aicgp-kpi-footer <?php echo $token_change['percentage'] >= 0 ? 'positive' : 'negative'; ?>">
                    <?php 
                    $percent_display = $token_change['percentage'] >= 0 ? '+' . $token_change['percentage'] : $token_change['percentage'];
                    echo $percent_display;
                    ?>% vs mes anterior
                </div>
            </div>

            <!-- Cost -->
            <div class="aicgp-kpi-card yellow">
                <div class="aicgp-kpi-header">
                    <div class="aicgp-kpi-icon">
                        <span class="dashicons dashicons-money-alt"></span>
                    </div>
                    <span class="aicgp-kpi-label">Costo</span>
                </div>
                <div class="aicgp-kpi-value">$<?php echo number_format($token_stats['total_cost'] ?? 0, 4); ?></div>
                <div class="aicgp-kpi-footer">Total gastado</div>
            </div>

            <!-- APIs -->
            <div class="aicgp-kpi-card <?php echo $connected > 0 ? 'green' : 'pink'; ?>">
                <div class="aicgp-kpi-header">
                    <div class="aicgp-kpi-icon">
                        <span class="dashicons dashicons-admin-links"></span>
                    </div>
                    <span class="aicgp-kpi-label">APIs</span>
                </div>
                <div class="aicgp-kpi-value"><?php echo esc_html($connected); ?>/<?php echo $total_providers; ?></div>
                <div class="aicgp-kpi-footer <?php echo $connected > 0 ? 'positive' : ''; ?>">
                    <?php echo $connected > 0 ? 'Conectado' : 'Sin configurar'; ?>
                </div>
            </div>

            <!-- Saved -->
            <div class="aicgp-kpi-card purple">
                <div class="aicgp-kpi-header">
                    <div class="aicgp-kpi-icon">
                        <span class="dashicons dashicons-saved"></span>
                    </div>
                    <span class="aicgp-kpi-label">Ahorrado</span>
                </div>
                <div class="aicgp-kpi-value"><?php echo number_format($token_stats['tokens_saved'] ?? 0); ?></div>
                <div class="aicgp-kpi-footer">Tokens optimizados</div>
            </div>
        </div>

        <!-- Main Grid -->
        <div class="aicgp-main-grid">
            
            <!-- Quick Generate Widget -->
            <div class="aicgp-card">
                <div class="aicgp-card-header">
                    <h3>
                        <span class="dashicons dashicons-admin-generic"></span>
                        Generación Rápida
                    </h3>
                </div>
                <div class="aicgp-card-body">
                    <div class="aicgp-quick-generate-grid">
                        <a href="<?php echo admin_url('admin.php?page=aicgp-blogs'); ?>" class="aicgp-quick-generate-item blog">
                            <div class="aicgp-quick-generate-icon">
                                <span class="dashicons dashicons-edit-large"></span>
                            </div>
                            <span class="aicgp-quick-generate-label">Blog</span>
                        </a>
                        <a href="<?php echo admin_url('admin.php?page=aicgp-content'); ?>" class="aicgp-quick-generate-item image">
                            <div class="aicgp-quick-generate-icon">
                                <span class="dashicons dashicons-format-image"></span>
                            </div>
                            <span class="aicgp-quick-generate-label">Imagen</span>
                        </a>
                        <a href="<?php echo admin_url('admin.php?page=aicgp-content'); ?>" class="aicgp-quick-generate-item web">
                            <div class="aicgp-quick-generate-icon">
                                <span class="dashicons dashicons-layout"></span>
                            </div>
                            <span class="aicgp-quick-generate-label">Web</span>
                        </a>
                        <a href="<?php echo admin_url('admin.php?page=aicgp-content'); ?>" class="aicgp-quick-generate-item social">
                            <div class="aicgp-quick-generate-icon">
                                <span class="dashicons dashicons-share"></span>
                            </div>
                            <span class="aicgp-quick-generate-label">Social</span>
                        </a>
                        <a href="<?php echo admin_url('admin.php?page=aicgp-content'); ?>" class="aicgp-quick-generate-item email">
                            <div class="aicgp-quick-generate-icon">
                                <span class="dashicons dashicons-email-alt"></span>
                            </div>
                            <span class="aicgp-quick-generate-label">Email</span>
                        </a>
                        <a href="<?php echo admin_url('admin.php?page=aicgp-content'); ?>" class="aicgp-quick-generate-item meta">
                            <div class="aicgp-quick-generate-icon">
                                <span class="dashicons dashicons-editor-code"></span>
                            </div>
                            <span class="aicgp-quick-generate-label">Meta</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sidebar Widgets -->
            <div class="aicgp-widgets">
                
                <!-- API Status Widget -->
                <?php if (empty($providers)) : ?>
                <div class="aicgp-api-status-empty">
                    <div class="aicgp-api-status-empty-icon">
                        <span class="dashicons dashicons-cloud"></span>
                    </div>
                    <h4>Sin APIs</h4>
                    <p>Configura tus API keys</p>
                    <a href="<?php echo admin_url('admin.php?page=aicgp-apis'); ?>" class="aicgp-btn aicgp-btn-primary">
                        <span class="dashicons dashicons-plus"></span>
                        Agregar
                    </a>
                </div>
                <?php else : ?>
                <div class="aicgp-widget">
                    <div class="aicgp-widget-header">
                        <h4>Proveedores</h4>
                        <span class="aicgp-badge <?php echo $connected > 0 ? 'success' : 'warning'; ?>"><?php echo $connected; ?>/<?php echo $total_providers; ?></span>
                    </div>
                    <div class="aicgp-widget-body">
                        <?php foreach (array_slice($providers, 0, 3) as $p) : ?>
                        <div class="aicgp-provider-item">
                            <div class="aicgp-provider-icon">
                                <span class="dashicons dashicons-cloud"></span>
                            </div>
                            <div class="aicgp-provider-info">
                                <div class="aicgp-provider-name"><?php echo ucfirst($p['name']); ?></div>
                                <div class="aicgp-provider-model"><?php echo !empty($p['model']) ? $p['model'] : 'Sin modelo'; ?></div>
                            </div>
                            <div class="aicgp-provider-status aicgp-status aicgp-status-<?php echo !empty($p['connected']) ? 'online' : 'offline'; ?>"></div>
                        </div>
                        <?php endforeach; ?>
                        <?php if ($total_providers > 3) : ?>
                        <a href="<?php echo admin_url('admin.php?page=aicgp-apis'); ?>" style="display: block; text-align: center; padding: 10px; color: var(--aicgp-neon-blue); font-size: 13px; text-decoration: none;">Ver todos (<?php echo $total_providers; ?>)</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- System Status Widget -->
                <div class="aicgp-widget">
                    <div class="aicgp-widget-header">
                        <h4>Sistema</h4>
                    </div>
                    <div class="aicgp-widget-body">
                        <div class="aicgp-system-stat">
                            <span class="aicgp-system-stat-label">Versión</span>
                            <span class="aicgp-system-stat-value"><?php echo AICGP_VERSION; ?></span>
                        </div>
                        <div class="aicgp-system-stat">
                            <span class="aicgp-system-stat-label">Solicitudes</span>
                            <span class="aicgp-system-stat-value"><?php echo number_format($token_stats['total_requests'] ?? 0); ?></span>
                        </div>
                        <div class="aicgp-system-stat">
                            <span class="aicgp-system-stat-label">Logs</span>
                            <span class="aicgp-system-stat-value <?php echo $log_stats['errors'] > 0 ? 'error' : 'success'; ?>">
                                <?php echo $log_stats['errors']; ?> errores
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>
</div>

<!-- Theme Switcher Script -->
<script>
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
    
    // Legacy button handler (for other pages)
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
