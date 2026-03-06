<?php
/**
 * Settings Page Template - AI Content Generator Pro
 * Configuracion Avanzada del Plugin
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

$settings = get_option('aicgp_settings', array());
$token_optimizer = AICGP_Token_Optimizer::get_instance();
$token_config = $token_optimizer->get_config();
$theme_mode = aicgp_get_theme_mode();
$providers = get_option('aicgp_providers', array());
$log_stats = AICGP_System_Logger::get_instance()->get_stats();

$connected = 0;
foreach ($providers as $p) {
    if (!empty($p['connected'])) $connected++;
}

// Procesar guardado
if (isset($_POST['aicgp_save_settings']) && check_admin_referer('aicgp_settings_action')) {
    $new_settings = array(
        'default_provider' => sanitize_text_field(wp_unslash($_POST['default_provider'] ?? 'openai')),
        'default_model' => sanitize_text_field(wp_unslash($_POST['default_model'] ?? 'gpt-4')),
        'max_tokens' => intval($_POST['max_tokens'] ?? 2000),
        'temperature' => floatval($_POST['temperature'] ?? 0.7),
        'auto_save' => isset($_POST['auto_save']),
        'seo_analysis' => isset($_POST['seo_analysis']),
        'token_optimization' => isset($_POST['token_optimization']),
        'cache_enabled' => isset($_POST['cache_enabled']),
        'debug_mode' => isset($_POST['debug_mode']),
        'language' => sanitize_text_field(wp_unslash($_POST['language'] ?? 'es')),
        'default_tone' => sanitize_text_field(wp_unslash($_POST['default_tone'] ?? 'professional')),
    );
    
    update_option('aicgp_settings', $new_settings);
    AICGP_System_Logger::get_instance()->info('Configuracion actualizada', 'system');
    echo '<div class="notice notice-success is-dismissible"><p>Configuracion guardada correctamente.</p></div>';
    $settings = get_option('aicgp_settings', array());
}

// Guardar config de tokens
if (isset($_POST['aicgp_save_token_config']) && check_admin_referer('aicgp_token_config_action')) {
    $token_settings = array(
        'max_tokens_default' => intval($_POST['max_tokens_default'] ?? 2000),
        'max_tokens_blog' => intval($_POST['max_tokens_blog'] ?? 4000),
        'max_tokens_summary' => intval($_POST['max_tokens_summary'] ?? 500),
        'temperature_creative' => floatval($_POST['temperature_creative'] ?? 0.8),
        'temperature_factual' => floatval($_POST['temperature_factual'] ?? 0.3),
        'cache_enabled' => isset($_POST['token_cache_enabled']),
        'prompt_optimization' => isset($_POST['prompt_optimization']),
    );
    
    $token_optimizer->save_config($token_settings);
    echo '<div class="notice notice-success is-dismissible"><p>Configuracion de tokens guardada.</p></div>';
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
            <a href="<?php echo admin_url('admin.php?page=aicgp-settings'); ?>" class="aicgp-nav-item active" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: var(--aicgp-neon-blue); background: rgba(0, 212, 255, 0.1);">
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
                    Configuracion
                </h1>
                <p style="color: var(--aicgp-text-muted); margin: 4px 0 0;">Ajustes generales y avanzados del plugin</p>
            </div>
        </header>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
            <!-- Configuracion General -->
            <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden; margin-bottom: 24px;">
                <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(0, 212, 255, 0.05), rgba(168, 85, 247, 0.05));">
                    <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                        <span class="dashicons dashicons-admin-settings" style="color: var(--aicgp-neon-blue);"></span>
                        Configuracion General
                    </h3>
                </div>
                <div style="padding: 20px;">
                    <form method="post">
                        <?php wp_nonce_field('aicgp_settings_action'); ?>
                        
                        <div style="margin-bottom: 16px;">
                            <label for="language" style="display: block; font-size: 12px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Idioma por Defecto</label>
                            <select name="language" id="language" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                                <option value="es" <?php selected($settings['language'] ?? 'es', 'es'); ?>>Espanol</option>
                                <option value="en" <?php selected($settings['language'] ?? '', 'en'); ?>>English</option>
                                <option value="pt" <?php selected($settings['language'] ?? '', 'pt'); ?>>Portugues</option>
                                <option value="fr" <?php selected($settings['language'] ?? '', 'fr'); ?>>Frances</option>
                            </select>
                        </div>
                        
                        <div style="margin-bottom: 16px;">
                            <label for="default_tone" style="display: block; font-size: 12px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Tono por Defecto</label>
                            <select name="default_tone" id="default_tone" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                                <option value="professional" <?php selected($settings['default_tone'] ?? 'professional', 'professional'); ?>>Profesional</option>
                                <option value="casual" <?php selected($settings['default_tone'] ?? '', 'casual'); ?>>Casual</option>
                                <option value="formal" <?php selected($settings['default_tone'] ?? '', 'formal'); ?>>Formal</option>
                                <option value="friendly" <?php selected($settings['default_tone'] ?? '', 'friendly'); ?>>Amigable</option>
                            </select>
                        </div>
                        
                        <div style="margin-bottom: 16px;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin-bottom: 10px;">
                                <input type="checkbox" name="auto_save" <?php checked(!empty($settings['auto_save'])); ?> style="width: 18px; height: 18px; accent-color: var(--aicgp-neon-blue);">
                                <span style="color: var(--aicgp-text-primary);">Auto-guardar borradores</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin-bottom: 10px;">
                                <input type="checkbox" name="seo_analysis" <?php checked(!empty($settings['seo_analysis'])); ?> style="width: 18px; height: 18px; accent-color: var(--aicgp-neon-blue);">
                                <span style="color: var(--aicgp-text-primary);">Analisis SEO automatico</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin-bottom: 10px;">
                                <input type="checkbox" name="token_optimization" <?php checked(!empty($settings['token_optimization'])); ?> style="width: 18px; height: 18px; accent-color: var(--aicgp-neon-blue);">
                                <span style="color: var(--aicgp-text-primary);">Optimizacion de tokens</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin-bottom: 10px;">
                                <input type="checkbox" name="cache_enabled" <?php checked(!empty($settings['cache_enabled'])); ?> style="width: 18px; height: 18px; accent-color: var(--aicgp-neon-blue);">
                                <span style="color: var(--aicgp-text-primary);">Cache de respuestas</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 10px; background: rgba(255, 0, 110, 0.1); border-radius: 8px; border: 1px solid rgba(255, 0, 110, 0.3);">
                                <input type="checkbox" name="debug_mode" <?php checked(!empty($settings['debug_mode'])); ?> style="width: 18px; height: 18px; accent-color: var(--aicgp-neon-pink);">
                                <span style="color: var(--aicgp-neon-pink);">Modo debug (solo desarrollo)</span>
                            </label>
                        </div>
                        
                        <button type="submit" name="aicgp_save_settings" style="width: 100%; padding: 12px 20px; background: linear-gradient(135deg, var(--aicgp-neon-blue), var(--aicgp-neon-purple)); border: none; border-radius: 10px; color: white; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <span class="dashicons dashicons-saved"></span>
                            Guardar Configuracion
                        </button>
                    </form>
                </div>
            </div>

            <!-- Configuracion de Tokens -->
            <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden; margin-bottom: 24px;">
                <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(0, 255, 136, 0.05), rgba(0, 212, 255, 0.05));">
                    <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                        <span class="dashicons dashicons-target" style="color: var(--aicgp-neon-green);"></span>
                        Optimizacion de Tokens
                    </h3>
                </div>
                <div style="padding: 20px;">
                    <form method="post">
                        <?php wp_nonce_field('aicgp_token_config_action'); ?>
                        
                        <div style="margin-bottom: 16px;">
                            <div style="font-size: 13px; font-weight: 600; margin-bottom: 12px; color: var(--aicgp-text-primary);">Limites de Tokens por Tipo</div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                                <div>
                                    <label style="font-size: 11px; color: var(--aicgp-text-muted); display: block; margin-bottom: 4px;">Blog Posts</label>
                                    <input type="number" name="max_tokens_blog" value="<?php echo esc_attr($token_config['max_tokens_blog'] ?? 4000); ?>" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                                </div>
                                <div>
                                    <label style="font-size: 11px; color: var(--aicgp-text-muted); display: block; margin-bottom: 4px;">Resumenes</label>
                                    <input type="number" name="max_tokens_summary" value="<?php echo esc_attr($token_config['max_tokens_summary'] ?? 500); ?>" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                                </div>
                                <div>
                                    <label style="font-size: 11px; color: var(--aicgp-text-muted); display: block; margin-bottom: 4px;">Por Defecto</label>
                                    <input type="number" name="max_tokens_default" value="<?php echo esc_attr($token_config['max_tokens_default'] ?? 2000); ?>" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                                </div>
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 16px;">
                            <div style="font-size: 13px; font-weight: 600; margin-bottom: 12px; color: var(--aicgp-text-primary);">Temperatura por Estilo</div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                                <div>
                                    <label style="font-size: 11px; color: var(--aicgp-text-muted); display: block; margin-bottom: 4px;">Creativo</label>
                                    <input type="number" name="temperature_creative" value="<?php echo esc_attr($token_config['temperature_creative'] ?? 0.8); ?>" step="0.1" min="0" max="2" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                                </div>
                                <div>
                                    <label style="font-size: 11px; color: var(--aicgp-text-muted); display: block; margin-bottom: 4px;">Factual</label>
                                    <input type="number" name="temperature_factual" value="<?php echo esc_attr($token_config['temperature_factual'] ?? 0.3); ?>" step="0.1" min="0" max="2" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                                </div>
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin-bottom: 10px;">
                                <input type="checkbox" name="token_cache_enabled" <?php checked(!empty($token_config['cache_enabled'])); ?> style="width: 18px; height: 18px; accent-color: var(--aicgp-neon-blue);">
                                <span style="color: var(--aicgp-text-primary);">Cache de prompts optimizados</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="checkbox" name="prompt_optimization" <?php checked(!empty($token_config['prompt_optimization'])); ?> style="width: 18px; height: 18px; accent-color: var(--aicgp-neon-blue);">
                                <span style="color: var(--aicgp-text-primary);">Optimizacion automatica de prompts</span>
                            </label>
                        </div>
                        
                        <button type="submit" name="aicgp_save_token_config" style="width: 100%; padding: 12px 20px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 10px; color: var(--aicgp-text-primary); font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <span class="dashicons dashicons-saved"></span>
                            Guardar Config. Tokens
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Informacion del Plugin -->
        <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden; margin-bottom: 24px;">
            <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(0, 212, 255, 0.05), rgba(147, 83, 211, 0.05));">
                <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                    <span class="dashicons dashicons-info" style="color: var(--aicgp-neon-blue);"></span>
                    Informacion del Plugin
                </h3>
            </div>
            <div style="padding: 20px;">
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;">
                    <div style="padding: 16px; background: var(--aicgp-bg-tertiary); border-radius: 12px; text-align: center;">
                        <div style="font-size: 11px; color: var(--aicgp-text-muted); margin-bottom: 4px;">Version</div>
                        <div style="font-size: 18px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo esc_html(AICGP_VERSION); ?></div>
                    </div>
                    <div style="padding: 16px; background: var(--aicgp-bg-tertiary); border-radius: 12px; text-align: center;">
                        <div style="font-size: 11px; color: var(--aicgp-text-muted); margin-bottom: 4px;">Autor</div>
                        <div style="font-size: 18px; font-weight: 700; color: var(--aicgp-text-primary);">Cristian Mayor</div>
                    </div>
                    <div style="padding: 16px; background: var(--aicgp-bg-tertiary); border-radius: 12px; text-align: center;">
                        <div style="font-size: 11px; color: var(--aicgp-text-muted); margin-bottom: 4px;">Requiere PHP</div>
                        <div style="font-size: 18px; font-weight: 700; color: var(--aicgp-text-primary);">8.0+</div>
                    </div>
                    <div style="padding: 16px; background: var(--aicgp-bg-tertiary); border-radius: 12px; text-align: center;">
                        <div style="font-size: 11px; color: var(--aicgp-text-muted); margin-bottom: 4px;">Requiere WP</div>
                        <div style="font-size: 18px; font-weight: 700; color: var(--aicgp-text-primary);">6.0+</div>
                    </div>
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
