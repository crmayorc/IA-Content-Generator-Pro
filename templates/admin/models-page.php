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
<div class="wrap aicgp-wrap">
    <!-- Header -->
    <div class="aicgp-header">
        <div>
            <h1>Modelos LLM</h1>
            <p class="aicgp-version">Configuracion y seleccion de modelos de lenguaje</p>
        </div>
    </div>

    <!-- KPIs de Modelos -->
    <div class="aicgp-kpis">
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon primary">
                <span class="dashicons dashicons-analytics"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Modelos Disp.</div>
                <div class="aicgp-kpi-value"><?php echo esc_html($total_models); ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon secondary">
                <span class="dashicons dashicons-cloud"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Proveedores</div>
                <div class="aicgp-kpi-value"><?php echo count($available_models); ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon warning">
                <span class="dashicons dashicons-star-filled"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Modelo Activo</div>
                <div class="aicgp-kpi-value" style="font-size: 16px;"><?php echo esc_html($settings['default_model'] ?? 'gpt-4'); ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon success">
                <span class="dashicons dashicons-editor-code"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Contexto Max</div>
                <div class="aicgp-kpi-value">128K</div>
            </div>
        </div>
    </div>

    <div class="aicgp-grid-2">
        <!-- Configuracion de Modelo -->
        <div class="aicgp-card">
            <div class="aicgp-card-header">
                <h2>
                    <span class="dashicons dashicons-admin-settings" style="color: #2271b1;"></span>
                    Configuracion Principal
                </h2>
            </div>
            <div class="aicgp-card-body">
                <form method="post">
                    <?php wp_nonce_field('aicgp_model_config'); ?>
                    
                    <div class="aicgp-form-group">
                        <label for="default_provider">Proveedor por Defecto</label>
                        <select name="default_provider" id="default_provider">
                            <?php foreach ($available_models as $key => $provider) : ?>
                            <option value="<?php echo esc_attr($key); ?>" <?php selected($settings['default_provider'] ?? 'openai', $key); ?>>
                                <?php echo esc_html($provider['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="aicgp-form-group">
                        <label for="default_model">Modelo Principal</label>
                        <select name="default_model" id="default_model">
                            <?php foreach ($available_models as $provider_key => $provider) : ?>
                                <?php foreach ($provider['models'] as $model_key => $model) : ?>
                                <option value="<?php echo esc_attr($model_key); ?>" <?php selected($settings['default_model'] ?? 'gpt-4', $model_key); ?>>
                                    <?php echo esc_html($model['name']); ?> (<?php echo esc_html($provider['name']); ?>)
                                </option>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="aicgp-form-group">
                        <label for="fallback_model">Modelo Fallback</label>
                        <select name="fallback_model" id="fallback_model">
                            <option value="">-- Sin fallback --</option>
                            <?php foreach ($available_models as $provider_key => $provider) : ?>
                                <?php foreach ($provider['models'] as $model_key => $model) : ?>
                                <option value="<?php echo esc_attr($model_key); ?>" <?php selected($settings['fallback_model'] ?? '', $model_key); ?>>
                                    <?php echo esc_html($model['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </select>
                        <p class="description">Se usa si el modelo principal falla</p>
                    </div>
                    
                    <div class="aicgp-form-group">
                        <label for="max_tokens">Max Tokens</label>
                        <input type="number" name="max_tokens" id="max_tokens" value="<?php echo esc_attr($settings['max_tokens'] ?? 2000); ?>" min="100" max="128000">
                    </div>
                    
                    <div class="aicgp-form-group">
                        <label for="temperature">Temperatura: <strong id="temp-value"><?php echo esc_html($settings['temperature'] ?? 0.7); ?></strong></label>
                        <input type="range" name="temperature" id="temperature" value="<?php echo esc_attr($settings['temperature'] ?? 0.7); ?>" min="0" max="2" step="0.1" style="width:100%" oninput="document.getElementById('temp-value').textContent = this.value">
                        <p class="description">0 = Determinista, 2 = Muy creativo</p>
                    </div>
                    
                    <div class="aicgp-form-group">
                        <label class="aicgp-checkbox">
                            <input type="checkbox" name="enable_fallback" <?php checked(!empty($settings['enable_fallback'])); ?>>
                            <span>Habilitar fallback automatico</span>
                        </label>
                    </div>
                    
                    <div class="aicgp-form-group">
                        <label class="aicgp-checkbox">
                            <input type="checkbox" name="auto_select_best" <?php checked(!empty($settings['auto_select_best'])); ?>>
                            <span>Auto-seleccionar mejor modelo segun tarea</span>
                        </label>
                    </div>
                    
                    <button type="submit" name="aicgp_save_model_config" class="aicgp-btn aicgp-btn-primary aicgp-btn-lg" style="width: 100%;">
                        <span class="dashicons dashicons-saved"></span>
                        Guardar Configuracion
                    </button>
                </form>
            </div>
        </div>

        <!-- Comparativa de Modelos -->
        <div class="aicgp-card">
            <div class="aicgp-card-header">
                <h2>
                    <span class="dashicons dashicons-chart-bar" style="color: #9353d3;"></span>
                    Comparativa de Modelos
                </h2>
            </div>
            <div class="aicgp-card-body" style="padding: 0;">
                <table class="aicgp-table">
                    <thead>
                        <tr>
                            <th>Modelo</th>
                            <th>Contexto</th>
                            <th>Costo Input</th>
                            <th>Costo Output</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($available_models as $provider_key => $provider) : ?>
                            <?php foreach ($provider['models'] as $model_key => $model) : ?>
                            <tr>
                                <td>
                                    <strong><?php echo esc_html($model['name']); ?></strong>
                                    <br><small style="color: #787c82;"><?php echo esc_html($provider['name']); ?></small>
                                </td>
                                <td><?php echo number_format($model['context']); ?></td>
                                <td>$<?php echo esc_html($model['cost_input']); ?>/1K</td>
                                <td>$<?php echo esc_html($model['cost_output']); ?>/1K</td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Configuracion Optima por Tipo -->
    <div class="aicgp-card" style="margin-top: 20px;">
        <div class="aicgp-card-header">
            <h2>
                <span class="dashicons dashicons-target" style="color: #00a32a;"></span>
                Configuracion Optima por Tipo de Contenido
            </h2>
        </div>
        <div class="aicgp-card-body">
            <div class="aicgp-grid-3">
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
                <div class="aicgp-model-card">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                        <span class="dashicons dashicons-<?php echo esc_attr($config['icon']); ?>" style="color: #2271b1; font-size: 20px;"></span>
                        <strong><?php echo esc_html($config['name']); ?></strong>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 12px;">
                        <div style="color: #787c82;">Max Tokens:</div>
                        <div><?php echo esc_html($optimal['max_tokens']); ?></div>
                        <div style="color: #787c82;">Temperatura:</div>
                        <div><?php echo esc_html($optimal['temperature']); ?></div>
                        <div style="color: #787c82;">Top P:</div>
                        <div><?php echo esc_html($optimal['top_p']); ?></div>
                        <div style="color: #787c82;">Freq Penalty:</div>
                        <div><?php echo esc_html($optimal['frequency_penalty']); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
