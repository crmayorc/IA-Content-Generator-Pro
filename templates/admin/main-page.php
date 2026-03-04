<?php
/**
 * Main Dashboard - AI Content Generator Pro
 * Panel Principal con KPIs y Resumen
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

$providers = get_option('aicgp_providers', array());
$token_stats = get_option('aicgp_token_stats', array());
$token_optimizer = AICGP_Token_Optimizer::get_instance();
$log_stats = AICGP_System_Logger::get_instance()->get_stats();

$connected = 0;
foreach ($providers as $p) {
    if (!empty($p['connected'])) {
        $connected++;
    }
}
?>
<div class="wrap aicgp-wrap">
    <!-- Header -->
    <div class="aicgp-header">
        <div>
            <h1>AI Content Generator Pro</h1>
            <p class="aicgp-version">Version <?php echo esc_html(AICGP_VERSION); ?> | Sistema de generacion con IA</p>
        </div>
        <div class="aicgp-header-actions">
            <a href="<?php echo admin_url('admin.php?page=aicgp-content'); ?>" class="aicgp-btn aicgp-btn-primary">
                <span class="dashicons dashicons-admin-customizer"></span>
                Generar Contenido
            </a>
            <a href="<?php echo admin_url('admin.php?page=aicgp-settings'); ?>" class="aicgp-btn aicgp-btn-secondary">
                <span class="dashicons dashicons-admin-settings"></span>
                Ajustes
            </a>
        </div>
    </div>

    <!-- KPIs Principales -->
    <div class="aicgp-kpis">
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon primary">
                <span class="dashicons dashicons-chart-area"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Tokens Usados</div>
                <div class="aicgp-kpi-value"><?php echo number_format($token_stats['total_tokens'] ?? 0); ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon warning">
                <span class="dashicons dashicons-money-alt"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Costo Total</div>
                <div class="aicgp-kpi-value">$<?php echo number_format($token_stats['total_cost'] ?? 0, 4); ?></div>
            </div>
        </div>
        
        <a href="<?php echo admin_url('admin.php?page=aicgp-apis'); ?>" style="text-decoration: none;">
            <div class="aicgp-kpi-card">
                <div class="aicgp-kpi-icon <?php echo $connected > 0 ? 'success' : 'danger'; ?>">
                    <span class="dashicons dashicons-admin-links"></span>
                </div>
                <div class="aicgp-kpi-content">
                    <div class="aicgp-kpi-label">APIs Conectadas</div>
                    <div class="aicgp-kpi-value"><?php echo esc_html($connected); ?>/<?php echo count($providers); ?></div>
                </div>
            </div>
        </a>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon success">
                <span class="dashicons dashicons-saved"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Tokens Ahorrados</div>
                <div class="aicgp-kpi-value"><?php echo number_format($token_stats['tokens_saved'] ?? 0); ?></div>
            </div>
        </div>
    </div>

    <div class="aicgp-grid-2">
        <!-- Servicios de Generacion -->
        <div class="aicgp-card">
            <div class="aicgp-card-header">
                <h2>
                    <span class="dashicons dashicons-admin-customizer" style="color: #2271b1;"></span>
                    Servicios de Generacion
                </h2>
                <span class="aicgp-badge aicgp-badge-info">6 tipos disponibles</span>
            </div>
            <div class="aicgp-card-body">
                <div class="aicgp-services">
                    <a href="<?php echo admin_url('admin.php?page=aicgp-blogs'); ?>" class="aicgp-service-item">
                        <div class="aicgp-service-icon" style="background: #e7f4ff; color: #2271b1;">
                            <span class="dashicons dashicons-edit-large"></span>
                        </div>
                        <div class="aicgp-service-info">
                            <h3>Blog / Articulos</h3>
                            <p>Contenido SEO optimizado</p>
                        </div>
                    </a>
                    
                    <a href="<?php echo admin_url('admin.php?page=aicgp-content'); ?>" class="aicgp-service-item">
                        <div class="aicgp-service-icon" style="background: #f0e6fa; color: #9353d3;">
                            <span class="dashicons dashicons-format-image"></span>
                        </div>
                        <div class="aicgp-service-info">
                            <h3>Imagenes IA</h3>
                            <p>DALL-E, Midjourney</p>
                        </div>
                    </a>
                    
                    <a href="<?php echo admin_url('admin.php?page=aicgp-content'); ?>" class="aicgp-service-item">
                        <div class="aicgp-service-icon" style="background: #edfaef; color: #00a32a;">
                            <span class="dashicons dashicons-layout"></span>
                        </div>
                        <div class="aicgp-service-info">
                            <h3>Secciones Web</h3>
                            <p>CTA, Hero, Features</p>
                        </div>
                    </a>
                    
                    <a href="<?php echo admin_url('admin.php?page=aicgp-content'); ?>" class="aicgp-service-item">
                        <div class="aicgp-service-icon" style="background: #fcf9e8; color: #dba617;">
                            <span class="dashicons dashicons-share"></span>
                        </div>
                        <div class="aicgp-service-info">
                            <h3>Redes Sociales</h3>
                            <p>Posts optimizados</p>
                        </div>
                    </a>
                    
                    <a href="<?php echo admin_url('admin.php?page=aicgp-content'); ?>" class="aicgp-service-item">
                        <div class="aicgp-service-icon" style="background: #fcf0f1; color: #d63638;">
                            <span class="dashicons dashicons-email-alt"></span>
                        </div>
                        <div class="aicgp-service-info">
                            <h3>Email Marketing</h3>
                            <p>Newsletters, promos</p>
                        </div>
                    </a>
                    
                    <a href="<?php echo admin_url('admin.php?page=aicgp-content'); ?>" class="aicgp-service-item">
                        <div class="aicgp-service-icon" style="background: #f0f0f1; color: #50575e;">
                            <span class="dashicons dashicons-editor-code"></span>
                        </div>
                        <div class="aicgp-service-info">
                            <h3>Meta Tags</h3>
                            <p>SEO tecnico</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Panel Lateral -->
        <div>
            <!-- Estado de APIs -->
            <?php if (empty($providers)) : ?>
            <div class="aicgp-card">
                <div class="aicgp-card-body" style="text-align: center; padding: 40px;">
                    <div style="font-size: 48px; margin-bottom: 15px;">
                        <span class="dashicons dashicons-cloud" style="font-size: 48px; width: 48px; height: 48px; color: #787c82;"></span>
                    </div>
                    <h3 style="font-size: 16px; margin: 0 0 8px 0;">Sin APIs configuradas</h3>
                    <p style="color: #787c82; margin: 0 0 20px 0;">Agrega tus API keys para comenzar</p>
                    <a href="<?php echo admin_url('admin.php?page=aicgp-apis'); ?>" class="aicgp-btn aicgp-btn-primary">
                        <span class="dashicons dashicons-plus-alt2"></span>
                        Agregar API Key
                    </a>
                </div>
            </div>
            <?php else : ?>
            <div class="aicgp-card">
                <div class="aicgp-card-header">
                    <h2>
                        <span class="dashicons dashicons-cloud" style="color: #2271b1;"></span>
                        Proveedores de IA
                    </h2>
                </div>
                <div class="aicgp-card-body">
                    <div class="aicgp-provider-list">
                        <?php foreach (array_slice($providers, 0, 4) as $p) : ?>
                        <div class="aicgp-provider-item" style="padding: 12px;">
                            <div class="aicgp-provider-info">
                                <div class="aicgp-provider-icon">
                                    <span class="dashicons dashicons-cloud"></span>
                                </div>
                                <div>
                                    <div class="aicgp-provider-name"><?php echo esc_html($p['name']); ?></div>
                                    <div class="aicgp-provider-meta">
                                        <span class="aicgp-status aicgp-status-<?php echo !empty($p['connected']) ? 'online' : 'offline'; ?>"></span>
                                        <?php echo !empty($p['connected']) ? 'Conectado' : 'Desconectado'; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($providers) > 4) : ?>
                    <a href="<?php echo admin_url('admin.php?page=aicgp-apis'); ?>" class="aicgp-btn aicgp-btn-secondary" style="width: 100%; justify-content: center; margin-top: 10px;">
                        Ver todos (<?php echo count($providers); ?>)
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Acceso Rapido -->
            <div class="aicgp-card" style="margin-top: 20px;">
                <div class="aicgp-card-header">
                    <h2>
                        <span class="dashicons dashicons-clock" style="color: #dba617;"></span>
                        Acceso Rapido
                    </h2>
                </div>
                <div class="aicgp-card-body" style="padding: 10px;">
                    <a href="<?php echo admin_url('admin.php?page=aicgp-models'); ?>" class="aicgp-menu-item">
                        <span class="dashicons dashicons-dashboard"></span>
                        <span>Configurar Modelos</span>
                    </a>
                    <a href="<?php echo admin_url('admin.php?page=aicgp-templates'); ?>" class="aicgp-menu-item">
                        <span class="dashicons dashicons-media-document"></span>
                        <span>Mis Plantillas</span>
                    </a>
                    <a href="<?php echo admin_url('admin.php?page=aicgp-system'); ?>" class="aicgp-menu-item">
                        <span class="dashicons dashicons-admin-tools"></span>
                        <span>Diagnostico Sistema</span>
                    </a>
                    <a href="<?php echo admin_url('admin.php?page=aicgp-logs'); ?>" class="aicgp-menu-item">
                        <span class="dashicons dashicons-editor-alignleft"></span>
                        <span>Ver Logs</span>
                        <?php if ($log_stats['errors'] > 0 || $log_stats['critical'] > 0) : ?>
                        <span class="aicgp-badge aicgp-badge-danger" style="margin-left: auto;"><?php echo esc_html($log_stats['errors'] + $log_stats['critical']); ?></span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Completo -->
    <div class="aicgp-card" style="margin-top: 20px;">
        <div class="aicgp-card-header">
            <h2>
                <span class="dashicons dashicons-menu" style="color: #2271b1;"></span>
                Menu Completo
            </h2>
        </div>
        <div class="aicgp-card-body">
            <div class="aicgp-menu-grid">
                <a href="<?php echo admin_url('admin.php?page=ai-content-generator-pro'); ?>" class="aicgp-menu-item">
                    <span class="dashicons dashicons-dashboard" style="color: #2271b1;"></span>
                    <span>Dashboard</span>
                </a>
                <a href="<?php echo admin_url('admin.php?page=aicgp-apis'); ?>" class="aicgp-menu-item">
                    <span class="dashicons dashicons-cloud" style="color: #9353d3;"></span>
                    <span>APIs Externas</span>
                </a>
                <a href="<?php echo admin_url('admin.php?page=aicgp-models'); ?>" class="aicgp-menu-item">
                    <span class="dashicons dashicons-analytics" style="color: #00a32a;"></span>
                    <span>Modelos LLM</span>
                </a>
                <a href="<?php echo admin_url('admin.php?page=aicgp-content'); ?>" class="aicgp-menu-item">
                    <span class="dashicons dashicons-admin-customizer" style="color: #dba617;"></span>
                    <span>Contenido</span>
                </a>
                <a href="<?php echo admin_url('admin.php?page=aicgp-blogs'); ?>" class="aicgp-menu-item">
                    <span class="dashicons dashicons-edit-large" style="color: #d63638;"></span>
                    <span>Blogs</span>
                </a>
                <a href="<?php echo admin_url('admin.php?page=aicgp-templates'); ?>" class="aicgp-menu-item">
                    <span class="dashicons dashicons-media-document" style="color: #2271b1;"></span>
                    <span>Plantillas</span>
                </a>
                <a href="<?php echo admin_url('admin.php?page=aicgp-history'); ?>" class="aicgp-menu-item">
                    <span class="dashicons dashicons-backup" style="color: #9353d3;"></span>
                    <span>Historial</span>
                </a>
                <a href="<?php echo admin_url('admin.php?page=aicgp-system'); ?>" class="aicgp-menu-item">
                    <span class="dashicons dashicons-admin-tools" style="color: #50575e;"></span>
                    <span>Sistema</span>
                </a>
                <a href="<?php echo admin_url('admin.php?page=aicgp-settings'); ?>" class="aicgp-menu-item">
                    <span class="dashicons dashicons-admin-settings" style="color: #00a32a;"></span>
                    <span>Configuracion</span>
                </a>
                <a href="<?php echo admin_url('admin.php?page=aicgp-logs'); ?>" class="aicgp-menu-item">
                    <span class="dashicons dashicons-editor-alignleft" style="color: #d63638;"></span>
                    <span>Logs</span>
                </a>
            </div>
        </div>
    </div>
</div>
