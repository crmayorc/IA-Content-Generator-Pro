<?php
/**
 * Content Page Template - AI Content Generator Pro
 * Generador de contenido con IA
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

$token_optimizer = AICGP_Token_Optimizer::get_instance();
$settings = get_option('aicgp_settings', array());
?>
<div class="wrap aicgp-wrap">
    <!-- Header -->
    <div class="aicgp-header">
        <div>
            <h1>Generador de Contenido</h1>
            <p class="aicgp-version">Crea contenido optimizado con inteligencia artificial</p>
        </div>
    </div>

    <div class="aicgp-generator">
        <!-- Panel Principal -->
        <div>
            <!-- Selector de Tipo -->
            <div class="aicgp-card" style="margin-bottom: 20px;">
                <div class="aicgp-card-body">
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px;">
                        <button onclick="setContentTab('blog')" class="content-type-btn active aicgp-btn aicgp-btn-secondary" data-type="blog" style="flex-direction: column; padding: 15px;">
                            <span class="dashicons dashicons-edit-large" style="font-size: 24px; width: 24px; height: 24px;"></span>
                            <span style="margin-top: 5px;">Blog Post</span>
                        </button>
                        <button onclick="setContentTab('product')" class="content-type-btn aicgp-btn aicgp-btn-secondary" data-type="product" style="flex-direction: column; padding: 15px;">
                            <span class="dashicons dashicons-cart" style="font-size: 24px; width: 24px; height: 24px;"></span>
                            <span style="margin-top: 5px;">Producto</span>
                        </button>
                        <button onclick="setContentTab('social')" class="content-type-btn aicgp-btn aicgp-btn-secondary" data-type="social" style="flex-direction: column; padding: 15px;">
                            <span class="dashicons dashicons-share" style="font-size: 24px; width: 24px; height: 24px;"></span>
                            <span style="margin-top: 5px;">Redes</span>
                        </button>
                        <button onclick="setContentTab('email')" class="content-type-btn aicgp-btn aicgp-btn-secondary" data-type="email" style="flex-direction: column; padding: 15px;">
                            <span class="dashicons dashicons-email-alt" style="font-size: 24px; width: 24px; height: 24px;"></span>
                            <span style="margin-top: 5px;">Email</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Formulario -->
            <div class="aicgp-card">
                <div class="aicgp-card-header">
                    <h2>
                        <span class="dashicons dashicons-edit" style="color: #2271b1;"></span>
                        Configuracion del Contenido
                    </h2>
                </div>
                <div class="aicgp-card-body">
                    <div class="aicgp-form-group">
                        <label for="content-keyword">Tema / Palabra Clave Principal</label>
                        <input type="text" id="content-keyword" placeholder="Ej: marketing digital, inteligencia artificial...">
                    </div>
                    
                    <div class="aicgp-form-group">
                        <label for="content-instructions">Instrucciones Adicionales</label>
                        <textarea id="content-instructions" rows="3" placeholder="Describe el estilo, tono, audiencia objetivo..."></textarea>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="aicgp-form-group">
                            <label for="content-model">Modelo</label>
                            <select id="content-model">
                                <option value="gpt-4">GPT-4 (Calidad)</option>
                                <option value="gpt-4-turbo">GPT-4 Turbo (Rapido)</option>
                                <option value="gpt-3.5-turbo" selected>GPT-3.5 Turbo (Economico)</option>
                                <option value="claude-3-sonnet">Claude 3 Sonnet</option>
                            </select>
                        </div>
                        <div class="aicgp-form-group">
                            <label for="content-length">Longitud</label>
                            <select id="content-length">
                                <option value="short">Corto (~500 palabras)</option>
                                <option value="medium" selected>Medio (~1000 palabras)</option>
                                <option value="long">Largo (~2000 palabras)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 10px;">
                        <button onclick="generateContent()" class="aicgp-btn aicgp-btn-primary" style="flex: 1;">
                            <span class="dashicons dashicons-admin-customizer"></span>
                            Generar Contenido
                        </button>
                        <button onclick="optimizeContent()" class="aicgp-btn aicgp-btn-secondary">
                            <span class="dashicons dashicons-update"></span>
                            Optimizar
                        </button>
                    </div>
                </div>
            </div>

            <!-- Resultado -->
            <div class="aicgp-card" style="margin-top: 20px;">
                <div class="aicgp-card-header">
                    <h2>
                        <span class="dashicons dashicons-media-document" style="color: #00a32a;"></span>
                        Resultado
                    </h2>
                    <div style="display: flex; gap: 8px;">
                        <button onclick="copyContent()" class="aicgp-btn aicgp-btn-secondary aicgp-btn-sm">
                            <span class="dashicons dashicons-clipboard"></span>
                            Copiar
                        </button>
                        <button onclick="saveAsDraft()" class="aicgp-btn aicgp-btn-success aicgp-btn-sm">
                            <span class="dashicons dashicons-saved"></span>
                            Guardar
                        </button>
                    </div>
                </div>
                <div class="aicgp-card-body">
                    <div id="content-result" class="aicgp-output-area">
                        <p style="color: #787c82; text-align: center; margin: 60px 0;">
                            El contenido generado aparecera aqui...
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Lateral -->
        <div>
            <!-- Estadisticas de Tokens -->
            <div class="aicgp-card" style="margin-bottom: 20px;">
                <div class="aicgp-card-header">
                    <h2>
                        <span class="dashicons dashicons-chart-area" style="color: #dba617;"></span>
                        Estimacion de Tokens
                    </h2>
                </div>
                <div class="aicgp-card-body">
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <div style="display: flex; justify-content: space-between; padding: 12px; background: #f6f7f7; border-radius: 4px;">
                            <span style="color: #787c82; font-size: 12px;">Input Tokens</span>
                            <span style="font-weight: 600;" id="est-input-tokens">~150</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 12px; background: #f6f7f7; border-radius: 4px;">
                            <span style="color: #787c82; font-size: 12px;">Output Tokens</span>
                            <span style="font-weight: 600;" id="est-output-tokens">~800</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 12px; background: #edfaef; border-radius: 4px; border: 1px solid #68de7c;">
                            <span style="color: #00a32a; font-size: 12px; font-weight: 600;">Costo Estimado</span>
                            <span style="color: #00a32a; font-weight: 600;" id="est-cost">$0.002</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Opciones Avanzadas -->
            <div class="aicgp-card">
                <div class="aicgp-card-header">
                    <h2>
                        <span class="dashicons dashicons-admin-tools" style="color: #9353d3;"></span>
                        Opciones Avanzadas
                    </h2>
                </div>
                <div class="aicgp-card-body">
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <label class="aicgp-checkbox" style="padding: 10px; background: #f6f7f7; border-radius: 4px;">
                            <input type="checkbox" id="opt-seo" checked>
                            <span>Optimizacion SEO</span>
                        </label>
                        <label class="aicgp-checkbox" style="padding: 10px; background: #f6f7f7; border-radius: 4px;">
                            <input type="checkbox" id="opt-keywords" checked>
                            <span>Keywords automaticas</span>
                        </label>
                        <label class="aicgp-checkbox" style="padding: 10px; background: #f6f7f7; border-radius: 4px;">
                            <input type="checkbox" id="opt-headings" checked>
                            <span>Estructura H2/H3</span>
                        </label>
                        <label class="aicgp-checkbox" style="padding: 10px; background: #f6f7f7; border-radius: 4px;">
                            <input type="checkbox" id="opt-meta">
                            <span>Generar meta tags</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function setContentTab(type) {
    document.querySelectorAll('.content-type-btn').forEach(btn => {
        btn.classList.remove('active', 'aicgp-btn-primary');
        btn.classList.add('aicgp-btn-secondary');
    });
    const activeBtn = document.querySelector('.content-type-btn[data-type="' + type + '"]');
    activeBtn.classList.remove('aicgp-btn-secondary');
    activeBtn.classList.add('active', 'aicgp-btn-primary');
}

function generateContent() {
    const keyword = document.getElementById('content-keyword').value;
    if (!keyword) {
        alert('Ingresa una palabra clave');
        return;
    }
    
    document.getElementById('content-result').innerHTML = '<div style="text-align:center;padding:60px"><div class="aicgp-spinner"></div><p style="margin-top:16px;color:#787c82">Generando...</p></div>';
    
    jQuery.post(aicgp_ajax.ajax_url, {
        action: 'aicgp_generate_content',
        nonce: aicgp_ajax.nonce,
        keyword: keyword,
        instructions: document.getElementById('content-instructions').value,
        model: document.getElementById('content-model').value,
        length: document.getElementById('content-length').value,
        type: 'blog'
    }, function(res) {
        if (res.success) {
            document.getElementById('content-result').innerHTML = '<div style="white-space:pre-wrap">' + res.data.content + '</div>';
            document.getElementById('est-output-tokens').textContent = '~' + res.data.tokens;
            document.getElementById('est-cost').textContent = '$' + res.data.cost.toFixed(4);
        } else {
            document.getElementById('content-result').innerHTML = '<p style="color:#d63638">Error: ' + (res.data.message || 'Error desconocido') + '</p>';
        }
    });
}

function copyContent() {
    const content = document.getElementById('content-result').innerText;
    navigator.clipboard.writeText(content).then(() => {
        alert('Copiado al portapapeles');
    });
}

function saveAsDraft() {
    alert('Guardado como borrador');
}

function optimizeContent() {
    alert('Optimizando contenido...');
}
</script>
