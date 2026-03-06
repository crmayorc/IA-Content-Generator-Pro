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
            <a href="<?php echo admin_url('admin.php?page=aicgp-content'); ?>" class="aicgp-nav-item active" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: var(--aicgp-neon-blue); background: rgba(0, 212, 255, 0.1); margin-bottom: 4px;">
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
                    Generador de Contenido
                </h1>
                <p style="color: var(--aicgp-text-muted); margin: 4px 0 0;">Crea contenido optimizado con inteligencia artificial</p>
            </div>
        </header>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
        <!-- Panel Principal -->
        <div>
            <!-- Selector de Tipo -->
            <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden; margin-bottom: 20px;">
                <div style="padding: 20px;">
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px;">
                        <button onclick="setContentTab('blog')" class="content-type-btn active aicgp-btn aicgp-btn-secondary" data-type="blog" style="flex-direction: column; padding: 15px; display: flex; align-items: center; gap: 8px;">
                            <span class="dashicons dashicons-edit-large" style="font-size: 24px; width: 24px; height: 24px;"></span>
                            <span style="margin-top: 5px; font-size: 13px;">Blog Post</span>
                        </button>
                        <button onclick="setContentTab('product')" class="content-type-btn aicgp-btn aicgp-btn-secondary" data-type="product" style="flex-direction: column; padding: 15px; display: flex; align-items: center; gap: 8px;">
                            <span class="dashicons dashicons-cart" style="font-size: 24px; width: 24px; height: 24px;"></span>
                            <span style="margin-top: 5px; font-size: 13px;">Producto</span>
                        </button>
                        <button onclick="setContentTab('social')" class="content-type-btn aicgp-btn aicgp-btn-secondary" data-type="social" style="flex-direction: column; padding: 15px; display: flex; align-items: center; gap: 8px;">
                            <span class="dashicons dashicons-share" style="font-size: 24px; width: 24px; height: 24px;"></span>
                            <span style="margin-top: 5px; font-size: 13px;">Redes</span>
                        </button>
                        <button onclick="setContentTab('email')" class="content-type-btn aicgp-btn aicgp-btn-secondary" data-type="email" style="flex-direction: column; padding: 15px; display: flex; align-items: center; gap: 8px;">
                            <span class="dashicons dashicons-email-alt" style="font-size: 24px; width: 24px; height: 24px;"></span>
                            <span style="margin-top: 5px; font-size: 13px;">Email</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Formulario -->
            <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden;">
                <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(0, 111, 238, 0.05), rgba(147, 83, 211, 0.05));">
                    <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                        <span class="dashicons dashicons-edit" style="color: var(--aicgp-neon-blue);"></span>
                        Configuracion del Contenido
                    </h3>
                </div>
                <div style="padding: 20px;">
                    <div style="margin-bottom: 16px;">
                        <label for="content-keyword" style="display: block; font-size: 13px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Tema / Palabra Clave Principal</label>
                        <input type="text" id="content-keyword" placeholder="Ej: marketing digital, inteligencia artificial..." style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                    </div>
                    
                    <div style="margin-bottom: 16px;">
                        <label for="content-instructions" style="display: block; font-size: 13px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Instrucciones Adicionales</label>
                        <textarea id="content-instructions" rows="3" placeholder="Describe el estilo, tono, audiencia objetivo..." style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px; resize: vertical;"></textarea>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 16px;">
                        <div>
                            <label for="content-model" style="display: block; font-size: 13px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Modelo</label>
                            <select id="content-model" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                                <option value="gpt-4">GPT-4 (Calidad)</option>
                                <option value="gpt-4-turbo">GPT-4 Turbo (Rapido)</option>
                                <option value="gpt-3.5-turbo" selected>GPT-3.5 Turbo (Economico)</option>
                                <option value="claude-3-sonnet">Claude 3 Sonnet</option>
                            </select>
                        </div>
                        <div>
                            <label for="content-length" style="display: block; font-size: 13px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Longitud</label>
                            <select id="content-length" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                                <option value="short">Corto (~500 palabras)</option>
                                <option value="medium" selected>Medio (~1000 palabras)</option>
                                <option value="long">Largo (~2000 palabras)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 10px;">
                        <button onclick="generateContent()" class="aicgp-btn aicgp-btn-primary" style="flex: 1; padding: 12px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <span class="dashicons dashicons-admin-customizer"></span>
                            Generar Contenido
                        </button>
                        <button onclick="optimizeContent()" class="aicgp-btn aicgp-btn-secondary" style="padding: 12px 20px; display: flex; align-items: center; gap: 8px;">
                            <span class="dashicons dashicons-update"></span>
                            Optimizar
                        </button>
                    </div>
                </div>
            </div>

            <!-- Resultado -->
            <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden; margin-top: 20px;">
                <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(0, 255, 136, 0.05), rgba(0, 212, 255, 0.05)); display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                        <span class="dashicons dashicons-media-document" style="color: var(--aicgp-neon-green);"></span>
                        Resultado
                    </h3>
                    <div style="display: flex; gap: 8px;">
                        <button onclick="copyContent()" class="aicgp-btn aicgp-btn-secondary" style="padding: 8px 12px; display: flex; align-items: center; gap: 6px;">
                            <span class="dashicons dashicons-clipboard" style="font-size: 16px;"></span>
                            Copiar
                        </button>
                        <button onclick="saveAsDraft()" class="aicgp-btn aicgp-btn-success" style="padding: 8px 12px; display: flex; align-items: center; gap: 6px;">
                            <span class="dashicons dashicons-saved" style="font-size: 16px;"></span>
                            Guardar
                        </button>
                    </div>
                </div>
                <div style="padding: 20px;">
                    <div id="content-result" style="min-height: 200px; padding: 20px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px;">
                        <p style="color: var(--aicgp-text-muted); text-align: center; margin: 60px 0;">
                            El contenido generado aparecera aqui...
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Lateral -->
        <div>
            <!-- Estadisticas de Tokens -->
            <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden; margin-bottom: 20px;">
                <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(255, 214, 0, 0.05), rgba(243, 18, 96, 0.05));">
                    <h3 style="margin: 0; font-size: 16px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                        <span class="dashicons dashicons-chart-area" style="color: var(--aicgp-neon-yellow);"></span>
                        Estimacion de Tokens
                    </h3>
                </div>
                <div style="padding: 20px;">
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <div style="display: flex; justify-content: space-between; padding: 12px; background: var(--aicgp-bg-tertiary); border-radius: 8px;">
                            <span style="color: var(--aicgp-text-muted); font-size: 12px;">Input Tokens</span>
                            <span style="font-weight: 600; color: var(--aicgp-text-primary);" id="est-input-tokens">~150</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 12px; background: var(--aicgp-bg-tertiary); border-radius: 8px;">
                            <span style="color: var(--aicgp-text-muted); font-size: 12px;">Output Tokens</span>
                            <span style="font-weight: 600; color: var(--aicgp-text-primary);" id="est-output-tokens">~800</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 12px; background: rgba(0, 255, 136, 0.1); border-radius: 8px; border: 1px solid var(--aicgp-neon-green);">
                            <span style="color: var(--aicgp-neon-green); font-size: 12px; font-weight: 600;">Costo Estimado</span>
                            <span style="color: var(--aicgp-neon-green); font-weight: 600;" id="est-cost">$0.002</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Opciones Avanzadas -->
            <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden;">
                <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(147, 83, 211, 0.05), rgba(0, 212, 255, 0.05));">
                    <h3 style="margin: 0; font-size: 16px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                        <span class="dashicons dashicons-admin-tools" style="color: var(--aicgp-neon-purple);"></span>
                        Opciones Avanzadas
                    </h3>
                </div>
                <div style="padding: 20px;">
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <label style="display: flex; align-items: center; gap: 10px; padding: 12px; background: var(--aicgp-bg-tertiary); border-radius: 8px; cursor: pointer;">
                            <input type="checkbox" id="opt-seo" checked style="width: 16px; height: 16px;">
                            <span style="font-size: 13px; color: var(--aicgp-text-primary);">Optimizacion SEO</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 10px; padding: 12px; background: var(--aicgp-bg-tertiary); border-radius: 8px; cursor: pointer;">
                            <input type="checkbox" id="opt-keywords" checked style="width: 16px; height: 16px;">
                            <span style="font-size: 13px; color: var(--aicgp-text-primary);">Keywords automaticas</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 10px; padding: 12px; background: var(--aicgp-bg-tertiary); border-radius: 8px; cursor: pointer;">
                            <input type="checkbox" id="opt-headings" checked style="width: 16px; height: 16px;">
                            <span style="font-size: 13px; color: var(--aicgp-text-primary);">Estructura H2/H3</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 10px; padding: 12px; background: var(--aicgp-bg-tertiary); border-radius: 8px; cursor: pointer;">
                            <input type="checkbox" id="opt-meta" style="width: 16px; height: 16px;">
                            <span style="font-size: 13px; color: var(--aicgp-text-primary);">Generar meta tags</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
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
