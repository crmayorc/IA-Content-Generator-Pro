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
<div class="wrap aicgp-wrap">
    <!-- Header -->
    <div class="aicgp-header">
        <div>
            <h1>Configuracion</h1>
            <p class="aicgp-version">Ajustes generales y avanzados del plugin</p>
        </div>
    </div>

    <div class="aicgp-grid-2">
        <!-- Configuracion General -->
        <div class="aicgp-card">
            <div class="aicgp-card-header">
                <h2>
                    <span class="dashicons dashicons-admin-settings" style="color: #2271b1;"></span>
                    Configuracion General
                </h2>
            </div>
            <div class="aicgp-card-body">
                <form method="post">
                    <?php wp_nonce_field('aicgp_settings_action'); ?>
                    
                    <div class="aicgp-form-group">
                        <label for="language">Idioma por Defecto</label>
                        <select name="language" id="language">
                            <option value="es" <?php selected($settings['language'] ?? 'es', 'es'); ?>>Espanol</option>
                            <option value="en" <?php selected($settings['language'] ?? '', 'en'); ?>>English</option>
                            <option value="pt" <?php selected($settings['language'] ?? '', 'pt'); ?>>Portugues</option>
                            <option value="fr" <?php selected($settings['language'] ?? '', 'fr'); ?>>Frances</option>
                        </select>
                    </div>
                    
                    <div class="aicgp-form-group">
                        <label for="default_tone">Tono por Defecto</label>
                        <select name="default_tone" id="default_tone">
                            <option value="professional" <?php selected($settings['default_tone'] ?? 'professional', 'professional'); ?>>Profesional</option>
                            <option value="casual" <?php selected($settings['default_tone'] ?? '', 'casual'); ?>>Casual</option>
                            <option value="formal" <?php selected($settings['default_tone'] ?? '', 'formal'); ?>>Formal</option>
                            <option value="friendly" <?php selected($settings['default_tone'] ?? '', 'friendly'); ?>>Amigable</option>
                        </select>
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label class="aicgp-checkbox" style="margin-bottom: 8px;">
                            <input type="checkbox" name="auto_save" <?php checked(!empty($settings['auto_save'])); ?>>
                            <span>Auto-guardar borradores</span>
                        </label>
                        <label class="aicgp-checkbox" style="margin-bottom: 8px;">
                            <input type="checkbox" name="seo_analysis" <?php checked(!empty($settings['seo_analysis'])); ?>>
                            <span>Analisis SEO automatico</span>
                        </label>
                        <label class="aicgp-checkbox" style="margin-bottom: 8px;">
                            <input type="checkbox" name="token_optimization" <?php checked(!empty($settings['token_optimization'])); ?>>
                            <span>Optimizacion de tokens</span>
                        </label>
                        <label class="aicgp-checkbox" style="margin-bottom: 8px;">
                            <input type="checkbox" name="cache_enabled" <?php checked(!empty($settings['cache_enabled'])); ?>>
                            <span>Cache de respuestas</span>
                        </label>
                        <label class="aicgp-checkbox" style="padding: 10px; background: #fcf0f1; border-radius: 4px; border: 1px solid #d86d77;">
                            <input type="checkbox" name="debug_mode" <?php checked(!empty($settings['debug_mode'])); ?>>
                            <span style="color: #d63638;">Modo debug (solo desarrollo)</span>
                        </label>
                    </div>
                    
                    <button type="submit" name="aicgp_save_settings" class="aicgp-btn aicgp-btn-primary" style="width: 100%;">
                        <span class="dashicons dashicons-saved"></span>
                        Guardar Configuracion
                    </button>
                </form>
            </div>
        </div>

        <!-- Configuracion de Tokens -->
        <div class="aicgp-card">
            <div class="aicgp-card-header">
                <h2>
                    <span class="dashicons dashicons-target" style="color: #00a32a;"></span>
                    Optimizacion de Tokens
                </h2>
            </div>
            <div class="aicgp-card-body">
                <form method="post">
                    <?php wp_nonce_field('aicgp_token_config_action'); ?>
                    
                    <div style="margin-bottom: 15px;">
                        <div style="font-size: 13px; font-weight: 600; margin-bottom: 12px;">Limites de Tokens por Tipo</div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <div class="aicgp-form-group">
                                <label style="font-size: 11px;">Blog Posts</label>
                                <input type="number" name="max_tokens_blog" value="<?php echo esc_attr($token_config['max_tokens_blog'] ?? 4000); ?>">
                            </div>
                            <div class="aicgp-form-group">
                                <label style="font-size: 11px;">Resumenes</label>
                                <input type="number" name="max_tokens_summary" value="<?php echo esc_attr($token_config['max_tokens_summary'] ?? 500); ?>">
                            </div>
                            <div class="aicgp-form-group">
                                <label style="font-size: 11px;">Por Defecto</label>
                                <input type="number" name="max_tokens_default" value="<?php echo esc_attr($token_config['max_tokens_default'] ?? 2000); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <div style="font-size: 13px; font-weight: 600; margin-bottom: 12px;">Temperatura por Estilo</div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <div class="aicgp-form-group">
                                <label style="font-size: 11px;">Creativo</label>
                                <input type="number" name="temperature_creative" value="<?php echo esc_attr($token_config['temperature_creative'] ?? 0.8); ?>" step="0.1" min="0" max="2">
                            </div>
                            <div class="aicgp-form-group">
                                <label style="font-size: 11px;">Factual</label>
                                <input type="number" name="temperature_factual" value="<?php echo esc_attr($token_config['temperature_factual'] ?? 0.3); ?>" step="0.1" min="0" max="2">
                            </div>
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label class="aicgp-checkbox" style="margin-bottom: 8px;">
                            <input type="checkbox" name="token_cache_enabled" <?php checked(!empty($token_config['cache_enabled'])); ?>>
                            <span>Cache de prompts optimizados</span>
                        </label>
                        <label class="aicgp-checkbox">
                            <input type="checkbox" name="prompt_optimization" <?php checked(!empty($token_config['prompt_optimization'])); ?>>
                            <span>Optimizacion automatica de prompts</span>
                        </label>
                    </div>
                    
                    <button type="submit" name="aicgp_save_token_config" class="aicgp-btn aicgp-btn-secondary" style="width: 100%;">
                        <span class="dashicons dashicons-saved"></span>
                        Guardar Config. Tokens
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Informacion del Plugin -->
    <div class="aicgp-card" style="margin-top: 20px;">
        <div class="aicgp-card-header">
            <h2>
                <span class="dashicons dashicons-info" style="color: #2271b1;"></span>
                Informacion del Plugin
            </h2>
        </div>
        <div class="aicgp-card-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div style="padding: 15px; background: #f6f7f7; border-radius: 4px;">
                    <div style="font-size: 11px; color: #787c82; margin-bottom: 4px;">Version</div>
                    <div style="font-size: 18px; font-weight: 600;"><?php echo esc_html(AICGP_VERSION); ?></div>
                </div>
                <div style="padding: 15px; background: #f6f7f7; border-radius: 4px;">
                    <div style="font-size: 11px; color: #787c82; margin-bottom: 4px;">Autor</div>
                    <div style="font-size: 18px; font-weight: 600;">Cristian Mayor</div>
                </div>
                <div style="padding: 15px; background: #f6f7f7; border-radius: 4px;">
                    <div style="font-size: 11px; color: #787c82; margin-bottom: 4px;">Requiere PHP</div>
                    <div style="font-size: 18px; font-weight: 600;">8.0+</div>
                </div>
                <div style="padding: 15px; background: #f6f7f7; border-radius: 4px;">
                    <div style="font-size: 11px; color: #787c82; margin-bottom: 4px;">Requiere WordPress</div>
                    <div style="font-size: 18px; font-weight: 600;">6.0+</div>
                </div>
            </div>
        </div>
    </div>
</div>
