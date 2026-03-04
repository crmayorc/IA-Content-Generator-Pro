<?php
/**
 * APIs Page Template - AI Content Generator Pro
 * Gestion de APIs Externas y Proveedores
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

$providers = get_option('aicgp_providers', array());
$token_optimizer = AICGP_Token_Optimizer::get_instance();
$available_models = $token_optimizer->get_available_models();

// Procesar acciones
if (isset($_POST['aicgp_add_provider']) && check_admin_referer('aicgp_provider_action')) {
    $new_provider = array(
        'id' => uniqid('provider_'),
        'name' => sanitize_text_field(wp_unslash($_POST['provider_name'] ?? '')),
        'api_key' => sanitize_text_field(wp_unslash($_POST['api_key'] ?? '')),
        'endpoint' => esc_url_raw(wp_unslash($_POST['endpoint'] ?? '')),
        'type' => sanitize_text_field(wp_unslash($_POST['provider_type'] ?? 'openai')),
        'connected' => false,
        'created_at' => current_time('mysql'),
    );
    
    if (!empty($new_provider['name']) && !empty($new_provider['api_key'])) {
        $providers[] = $new_provider;
        update_option('aicgp_providers', $providers);
        AICGP_System_Logger::get_instance()->info('Proveedor agregado: ' . $new_provider['name'], 'api');
        echo '<div class="notice notice-success is-dismissible"><p>Proveedor agregado correctamente.</p></div>';
    }
}

// Eliminar proveedor
if (isset($_GET['delete_provider']) && check_admin_referer('aicgp_delete_provider')) {
    $delete_id = sanitize_text_field(wp_unslash($_GET['delete_provider']));
    $providers = array_filter($providers, function($p) use ($delete_id) {
        return ($p['id'] ?? '') !== $delete_id;
    });
    update_option('aicgp_providers', array_values($providers));
    AICGP_System_Logger::get_instance()->info('Proveedor eliminado', 'api');
    echo '<div class="notice notice-success is-dismissible"><p>Proveedor eliminado.</p></div>';
}

$providers = get_option('aicgp_providers', array());
$connected_count = 0;
foreach ($providers as $p) {
    if (!empty($p['connected'])) $connected_count++;
}
?>
<div class="wrap aicgp-wrap">
    <!-- Header -->
    <div class="aicgp-header">
        <div>
            <h1>APIs Externas</h1>
            <p class="aicgp-version">Gestion de proveedores de IA y configuracion de APIs</p>
        </div>
        <div class="aicgp-header-actions">
            <button onclick="aicgpTestAllConnections()" class="aicgp-btn aicgp-btn-secondary">
                <span class="dashicons dashicons-update"></span>
                Probar Conexiones
            </button>
        </div>
    </div>

    <!-- KPIs de APIs -->
    <div class="aicgp-kpis">
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon primary">
                <span class="dashicons dashicons-cloud"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Proveedores</div>
                <div class="aicgp-kpi-value"><?php echo count($providers); ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon success">
                <span class="dashicons dashicons-yes-alt"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Conectados</div>
                <div class="aicgp-kpi-value"><?php echo esc_html($connected_count); ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon danger">
                <span class="dashicons dashicons-warning"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Desconectados</div>
                <div class="aicgp-kpi-value"><?php echo count($providers) - $connected_count; ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon secondary">
                <span class="dashicons dashicons-analytics"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Modelos Disp.</div>
                <div class="aicgp-kpi-value">12</div>
            </div>
        </div>
    </div>

    <div class="aicgp-grid-2">
        <!-- Formulario Agregar Proveedor -->
        <div class="aicgp-card">
            <div class="aicgp-card-header">
                <h2>
                    <span class="dashicons dashicons-plus-alt2" style="color: #00a32a;"></span>
                    Agregar Nuevo Proveedor
                </h2>
            </div>
            <div class="aicgp-card-body">
                <form method="post" id="aicgp-add-provider-form">
                    <?php wp_nonce_field('aicgp_provider_action'); ?>
                    
                    <div class="aicgp-form-group">
                        <label for="provider_type">Tipo de Proveedor</label>
                        <select name="provider_type" id="provider_type">
                            <?php foreach ($available_models as $key => $provider_info) : ?>
                            <option value="<?php echo esc_attr($key); ?>"><?php echo esc_html($provider_info['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="aicgp-form-group">
                        <label for="provider_name">Nombre Personalizado</label>
                        <input type="text" name="provider_name" id="provider_name" placeholder="Mi API OpenAI" required>
                    </div>
                    
                    <div class="aicgp-form-group">
                        <label for="api_key">API Key</label>
                        <input type="password" name="api_key" id="api_key" placeholder="sk-..." required>
                        <p class="description">Tu clave API se almacenara encriptada</p>
                    </div>
                    
                    <div class="aicgp-form-group">
                        <label for="endpoint">Endpoint Personalizado (Opcional)</label>
                        <input type="url" name="endpoint" id="endpoint" placeholder="https://api.openai.com/v1">
                        <p class="description">Dejar vacio para usar el endpoint por defecto</p>
                    </div>
                    
                    <button type="submit" name="aicgp_add_provider" class="aicgp-btn aicgp-btn-primary aicgp-btn-lg" style="width: 100%;">
                        <span class="dashicons dashicons-plus-alt2"></span>
                        Agregar Proveedor
                    </button>
                </form>
            </div>
        </div>

        <!-- Proveedores Configurados -->
        <div class="aicgp-card">
            <div class="aicgp-card-header">
                <h2>
                    <span class="dashicons dashicons-list-view" style="color: #2271b1;"></span>
                    Proveedores Configurados
                </h2>
            </div>
            <div class="aicgp-card-body">
                <?php if (empty($providers)) : ?>
                    <div class="aicgp-empty">
                        <span class="dashicons dashicons-cloud" style="font-size: 48px; width: 48px; height: 48px;"></span>
                        <h3>No hay proveedores configurados</h3>
                        <p>Agrega tu primera API para comenzar</p>
                    </div>
                <?php else : ?>
                    <div class="aicgp-provider-list">
                        <?php foreach ($providers as $provider) : ?>
                        <div class="aicgp-provider-item">
                            <div class="aicgp-provider-info">
                                <div class="aicgp-provider-icon">
                                    <span class="dashicons dashicons-cloud"></span>
                                </div>
                                <div>
                                    <div class="aicgp-provider-name"><?php echo esc_html($provider['name']); ?></div>
                                    <div class="aicgp-provider-meta">
                                        <span class="aicgp-status aicgp-status-<?php echo !empty($provider['connected']) ? 'online' : 'offline'; ?>"></span>
                                        <?php echo !empty($provider['connected']) ? 'Conectado' : 'Desconectado'; ?>
                                        <?php if (!empty($provider['type'])) : ?>
                                        | <?php echo esc_html(strtoupper($provider['type'])); ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="aicgp-provider-actions">
                                <button onclick="aicgpTestProvider('<?php echo esc_js($provider['id']); ?>')" class="aicgp-btn aicgp-btn-secondary aicgp-btn-sm">
                                    <span class="dashicons dashicons-update"></span>
                                </button>
                                <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=aicgp-apis&delete_provider=' . $provider['id']), 'aicgp_delete_provider'); ?>" 
                                   class="aicgp-btn aicgp-btn-danger aicgp-btn-sm"
                                   onclick="return confirm('Eliminar este proveedor?')">
                                    <span class="dashicons dashicons-trash"></span>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modelos Disponibles -->
    <div class="aicgp-card" style="margin-top: 20px;">
        <div class="aicgp-card-header">
            <h2>
                <span class="dashicons dashicons-robot" style="color: #9353d3;"></span>
                Modelos Disponibles por Proveedor
            </h2>
        </div>
        <div class="aicgp-card-body">
            <div class="aicgp-grid-3">
                <?php foreach ($available_models as $provider_key => $provider_info) : ?>
                <div class="aicgp-model-card">
                    <h3><?php echo esc_html($provider_info['name']); ?></h3>
                    <div class="aicgp-model-list">
                        <?php foreach ($provider_info['models'] as $model_key => $model) : ?>
                        <div class="aicgp-model-item">
                            <span class="name"><?php echo esc_html($model['name']); ?></span>
                            <div class="meta">
                                <span><?php echo number_format($model['context']); ?> ctx</span>
                                <span>$<?php echo esc_html($model['cost_input']); ?>/1K</span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
function aicgpTestProvider(providerId) {
    jQuery.post(aicgp_ajax.ajax_url, {
        action: 'aicgp_test_provider',
        nonce: aicgp_ajax.nonce,
        provider_id: providerId
    }, function(res) {
        if (res.success) {
            alert(res.data.message);
            location.reload();
        } else {
            alert(res.data.message || 'Error al conectar');
        }
    });
}

function aicgpTestAllConnections() {
    jQuery.post(aicgp_ajax.ajax_url, {
        action: 'aicgp_auto_connect',
        nonce: aicgp_ajax.nonce
    }, function(res) {
        if (res.success) {
            alert(res.data.available + ' de ' + res.data.total + ' conectados');
            location.reload();
        }
    });
}
</script>
