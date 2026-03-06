<?php
/**
 * Models Page Template - AI Content Generator Pro
 * Configuracion de Modelos LLM y optimizacion
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

$token_optimizer = AICGP_Token_Optimizer::get_instance();
$available_models = $token_optimizer->get_available_models();
$settings = get_option('aicgp_settings', array());
$usage_by_model = $token_optimizer->get_usage_by_model('month');
$theme_mode = aicgp_get_theme_mode();
$providers = get_option('aicgp_providers', array());
$log_stats = AICGP_System_Logger::get_instance()->get_stats();

$connected = 0;
foreach ($providers as $p) {
    if (!empty($p['connected'])) $connected++;
}

// Procesar guardado de configuracion
if (isset($_POST['aicgp_save_model_config']) && check_admin_referer('aicgp_model_config')) {
    $new_settings = array(
        'default_provider' => sanitize_text_field(wp_unslash($_POST['default_provider'] ?? 'openai')),
        'default_model' => sanitize_text_field(wp_unslash($_POST['default_model'] ?? 'gpt-4')),
        'fallback_model' => sanitize_text_field(wp_unslash($_POST['fallback_model'] ?? 'gpt-3.5-turbo')),
        'max_tokens' => intval($_POST['max_tokens'] ?? 2000),
        'temperature' => floatval($_POST['temperature'] ?? 0.7),
        'enable_fallback' => isset($_POST['enable_fallback']),
        'auto_select_best' => isset($_POST['auto_select_best']),
    );
    
    update_option('aicgp_settings', array_merge($settings, $new_settings));
    AICGP_System_Logger::get_instance()->info('Configuracion de modelos actualizada', 'system');
    echo '<div class="notice notice-success is-dismissible"><p>Configuracion guardada.</p></div>';
    $settings = get_option('aicgp_settings', array());
}

$total_models = 0;
foreach ($available_models as $provider) {
    $total_models += count($provider['models']);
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
            <a href="<?php echo admin_url('admin.php?page=aicgp-models'); ?>" class="aicgp-nav-item active" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: var(--aicgp-neon-blue); background: rgba(0, 212, 255, 0.1);">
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
                    Modelos LLM
                </h1>
                <p style="color: var(--aicgp-text-muted); margin: 4px 0 0;">Configuracion y seleccion de modelos de lenguaje</p>
            </div>
        </header>

        <!-- KPIs de Modelos -->
        <div class="aicgp-kpi-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px;">
            <div class="aicgp-kpi-card blue" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(0, 212, 255, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(0, 212, 255, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-analytics" style="color: var(--aicgp-neon-blue);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Modelos Disp.</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo esc_html($total_models); ?></div>
            </div>
            
            <div class="aicgp-kpi-card purple" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(168, 85, 247, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(168, 85, 247, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-cloud" style="color: var(--aicgp-neon-purple);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Proveedores</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo count($available_models); ?></div>
            </div>
            
            <div class="aicgp-kpi-card yellow" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(255, 214, 0, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(255, 214, 0, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-star-filled" style="color: var(--aicgp-neon-yellow);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Modelo Activo</span>
                </div>
                <div style="font-size: 18px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo esc_html($settings['default_model'] ?? 'gpt-4'); ?></div>
            </div>
            
            <div class="aicgp-kpi-card green" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(0, 255, 136, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(0, 255, 136, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-editor-code" style="color: var(--aicgp-neon-green);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Contexto Max</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);">128K</div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
            <!-- Configuracion de Modelo -->
            <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden; margin-bottom: 24px;">
                <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(0, 212, 255, 0.05), rgba(168, 85, 247, 0.05));">
                    <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                        <span class="dashicons dashicons-admin-settings" style="color: var(--aicgp-neon-blue);"></span>
                        Configuracion Principal
                    </h3>
                </div>
                <div style="padding: 20px;">
                    <form method="post">
                        <?php wp_nonce_field('aicgp_model_config'); ?>
                        
                        <div style="margin-bottom: 16px;">
                            <label for="default_provider" style="display: block; font-size: 12px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Proveedor por Defecto</label>
                            <select name="default_provider" id="default_provider" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                                <?php foreach ($available_models as $key => $provider) : ?>
                                <option value="<?php echo esc_attr($key); ?>" <?php selected($settings['default_provider'] ?? 'openai', $key); ?>>
                                    <?php echo esc_html($provider['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div style="margin-bottom: 16px;">
                            <label for="default_model" style="display: block; font-size: 12px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Modelo Principal</label>
                            <select name="default_model" id="default_model" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                                <?php foreach ($available_models as $provider_key => $provider) : ?>
                                    <?php foreach ($provider['models'] as $model_key => $model) : ?>
                                    <option value="<?php echo esc_attr($model_key); ?>" <?php selected($settings['default_model'] ?? 'gpt-4', $model_key); ?>>
                                        <?php echo esc_html($model['name']); ?> (<?php echo esc_html($provider['name']); ?>)
                                    </option>
                                    <?php endforeach; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div style="margin-bottom: 16px;">
                            <label for="fallback_model" style="display: block; font-size: 12px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Modelo Fallback</label>
                            <select name="fallback_model" id="fallback_model" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                                <option value="">-- Sin fallback --</option>
                                <?php foreach ($available_models as $provider_key => $provider) : ?>
                                    <?php foreach ($provider['models'] as $model_key => $model) : ?>
                                    <option value="<?php echo esc_attr($model_key); ?>" <?php selected($settings['fallback_model'] ?? '', $model_key); ?>>
                                        <?php echo esc_html($model['name']); ?>
                                    </option>
                                    <?php endforeach; ?>
                                <?php endforeach; ?>
                            </select>
                            <p style="font-size: 12px; color: var(--aicgp-text-muted); margin-top: 4px;">Se usa si el modelo principal falla</p>
                        </div>
                        
                        <div style="margin-bottom: 16px;">
                            <label for="max_tokens" style="display: block; font-size: 12px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Max Tokens</label>
                            <input type="number" name="max_tokens" id="max_tokens" value="<?php echo esc_attr($settings['max_tokens'] ?? 2000); ?>" min="100" max="128000" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                        </div>
                        
                        <div style="margin-bottom: 16px;">
                            <label for="temperature" style="display: block; font-size: 12px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Temperatura: <strong id="temp-value"><?php echo esc_html($settings['temperature'] ?? 0.7); ?></strong></label>
                            <input type="range" name="temperature" id="temperature" value="<?php echo esc_attr($settings['temperature'] ?? 0.7); ?>" min="0" max="2" step="0.1" style="width:100%" oninput="document.getElementById('temp-value').textContent = this.value">
                            <p style="font-size: 12px; color: var(--aicgp-text-muted); margin-top: 4px;">0 = Determinista, 2 = Muy creativo</p>
                        </div>
                        
                        <div style="margin-bottom: 16px;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="checkbox" name="enable_fallback" <?php checked(!empty($settings['enable_fallback'])); ?> style="width: 18px; height: 18px; accent-color: var(--aicgp-neon-blue);">
                                <span style="color: var(--aicgp-text-primary);">Habilitar fallback automatico</span>
                            </label>
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="checkbox" name="auto_select_best" <?php checked(!empty($settings['auto_select_best'])); ?> style="width: 18px; height: 18px; accent-color: var(--aicgp-neon-blue);">
                                <span style="color: var(--aicgp-text-primary);">Auto-seleccionar mejor modelo segun tarea</span>
                            </label>
                        </div>
                        
                        <button type="submit" name="aicgp_save_model_config" style="width: 100%; padding: 12px 20px; background: linear-gradient(135deg, var(--aicgp-neon-blue), var(--aicgp-neon-purple)); border: none; border-radius: 10px; color: white; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <span class="dashicons dashicons-saved"></span>
                            Guardar Configuracion
                        </button>
                    </form>
                </div>
            </div>

            <!-- Comparativa de Modelos -->
            <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden; margin-bottom: 24px;">
                <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(147, 83, 211, 0.05), rgba(0, 212, 255, 0.05));">
                    <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                        <span class="dashicons dashicons-chart-bar" style="color: var(--aicgp-neon-purple);"></span>
                        Comparativa de Modelos
                    </h3>
                </div>
                <div style="max-height: 400px; overflow-y: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead style="position: sticky; top: 0; background: var(--aicgp-bg-tertiary); z-index: 1;">
                            <tr>
                                <th style="padding: 12px; text-align: left; font-size: 11px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase;">Modelo</th>
                                <th style="padding: 12px; text-align: left; font-size: 11px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase;">Contexto</th>
                                <th style="padding: 12px; text-align: left; font-size: 11px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase;">Costo Input</th>
                                <th style="padding: 12px; text-align: left; font-size: 11px; font-weight: 600; color: var(--aicgp-text-muted); text-transform: uppercase;">Costo Output</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($available_models as $provider_key => $provider) : ?>
                                <?php foreach ($provider['models'] as $model_key => $model) : ?>
                                <tr style="border-bottom: 1px solid var(--aicgp-border-color);">
                                    <td style="padding: 12px;">
                                        <strong style="color: var(--aicgp-text-primary);"><?php echo esc_html($model['name']); ?></strong>
                                        <br><small style="color: var(--aicgp-text-muted);"><?php echo esc_html($provider['name']); ?></small>
                                    </td>
                                    <td style="padding: 12px; color: var(--aicgp-text-secondary);"><?php echo number_format($model['context']); ?></td>
                                    <td style="padding: 12px; color: var(--aicgp-text-secondary);">$<?php echo esc_html($model['cost_input']); ?>/1K</td>
                                    <td style="padding: 12px; color: var(--aicgp-text-secondary);">$<?php echo esc_html($model['cost_output']); ?>/1K</td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Configuracion Optima por Tipo -->
        <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden; margin-bottom: 24px;">
            <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(0, 255, 136, 0.05), rgba(0, 212, 255, 0.05));">
                <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                    <span class="dashicons dashicons-target" style="color: var(--aicgp-neon-green);"></span>
                    Configuracion Optima por Tipo de Contenido
                </h3>
            </div>
            <div style="padding: 20px;">
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;">
                    <?php
                    $content_types = array(
                        'blog_post' => array('name' => 'Blog Post', 'icon' => 'edit-large'),
                        'product_description' => array('name' => 'Descripcion Producto', 'icon' => 'cart'),
                        'meta_description' => array('name' => 'Meta Descripcion', 'icon' => 'editor-code'),
                        'social_media' => array('name' => 'Redes Sociales', 'icon' => 'share'),
                        'email' => array('name' => 'Email Marketing', 'icon' => 'email-alt'),
                        'code' => array('name' => 'Codigo', 'icon' => 'editor-code'),
                    );
                    foreach ($content_types as $type => $config) :
                        $optimal = $token_optimizer->get_optimal_config($type);
                    ?>
                    <div style="background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 12px; padding: 16px;">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                            <span class="dashicons dashicons-<?php echo esc_attr($config['icon']); ?>" style="color: var(--aicgp-neon-blue); font-size: 20px;"></span>
                            <strong style="color: var(--aicgp-text-primary);"><?php echo esc_html($config['name']); ?></strong>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 12px;">
                            <div style="color: var(--aicgp-text-muted);">Max Tokens:</div>
                            <div style="color: var(--aicgp-text-primary);"><?php echo esc_html($optimal['max_tokens']); ?></div>
                            <div style="color: var(--aicgp-text-muted);">Temperatura:</div>
                            <div style="color: var(--aicgp-text-primary);"><?php echo esc_html($optimal['temperature']); ?></div>
                            <div style="color: var(--aicgp-text-muted);">Top P:</div>
                            <div style="color: var(--aicgp-text-primary);"><?php echo esc_html($optimal['top_p']); ?></div>
                            <div style="color: var(--aicgp-text-muted);">Freq Penalty:</div>
                            <div style="color: var(--aicgp-text-primary);"><?php echo esc_html($optimal['frequency_penalty']); ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>
</div>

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
