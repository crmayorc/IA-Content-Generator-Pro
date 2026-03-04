<?php
/**
 * Blogs Page Template - AI Content Generator Pro
 * Generador de Blogs con IA
 * 
 * @package AIContentGeneratorPro
 * @requires PHP 8.0
 * @requires WordPress 6.0
 */

if (!defined('ABSPATH')) {
    exit;
}

// Obtener posts generados
$args = array(
    'post_type' => 'post',
    'posts_per_page' => 20,
    'meta_key' => '_aicgp_generated',
    'meta_value' => '1',
    'orderby' => 'date',
    'order' => 'DESC',
);
$generated_posts = get_posts($args);

// Obtener categorias
$categories = get_categories(array('hide_empty' => false));

$token_optimizer = AICGP_Token_Optimizer::get_instance();
$stats = get_option('aicgp_token_stats', array());
?>
<div class="wrap aicgp-wrap">
    <!-- Header -->
    <div class="aicgp-header">
        <div>
            <h1>Blog Generator</h1>
            <p class="aicgp-version">Genera articulos de blog completos optimizados para SEO</p>
        </div>
        <div class="aicgp-header-actions">
            <a href="<?php echo admin_url('post-new.php'); ?>" class="aicgp-btn aicgp-btn-secondary">
                <span class="dashicons dashicons-plus-alt2"></span>
                Nuevo Manual
            </a>
        </div>
    </div>

    <!-- KPIs -->
    <div class="aicgp-kpis">
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon primary">
                <span class="dashicons dashicons-edit-large"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Posts Generados</div>
                <div class="aicgp-kpi-value"><?php echo count($generated_posts); ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon success">
                <span class="dashicons dashicons-yes-alt"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Posts Publicados</div>
                <div class="aicgp-kpi-value"><?php echo count(array_filter($generated_posts, function($p) { return $p->post_status === 'publish'; })); ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon warning">
                <span class="dashicons dashicons-media-default"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Borradores</div>
                <div class="aicgp-kpi-value"><?php echo count(array_filter($generated_posts, function($p) { return $p->post_status === 'draft'; })); ?></div>
            </div>
        </div>
        
        <div class="aicgp-kpi-card">
            <div class="aicgp-kpi-icon secondary">
                <span class="dashicons dashicons-chart-area"></span>
            </div>
            <div class="aicgp-kpi-content">
                <div class="aicgp-kpi-label">Tokens Usados</div>
                <div class="aicgp-kpi-value"><?php echo number_format($stats['total_tokens'] ?? 0); ?></div>
            </div>
        </div>
    </div>

    <div class="aicgp-grid-2">
        <!-- Generador de Blog -->
        <div class="aicgp-card">
            <div class="aicgp-card-header">
                <h2>
                    <span class="dashicons dashicons-admin-customizer" style="color: #2271b1;"></span>
                    Generar Nuevo Articulo
                </h2>
            </div>
            <div class="aicgp-card-body">
                <div class="aicgp-form-group">
                    <label for="blog-title">Titulo del Articulo</label>
                    <input type="text" id="blog-title" placeholder="Ej: 10 tendencias de marketing para 2024">
                </div>
                
                <div class="aicgp-form-group">
                    <label for="blog-keyword">Palabra Clave Principal</label>
                    <input type="text" id="blog-keyword" placeholder="Ej: marketing digital">
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="aicgp-form-group">
                        <label for="blog-category">Categoria</label>
                        <select id="blog-category">
                            <option value="">Sin categoria</option>
                            <?php foreach ($categories as $cat) : ?>
                            <option value="<?php echo esc_attr($cat->term_id); ?>"><?php echo esc_html($cat->name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="aicgp-form-group">
                        <label for="blog-length">Longitud</label>
                        <select id="blog-length">
                            <option value="1500">Corto (~1500 palabras)</option>
                            <option value="2500" selected>Medio (~2500 palabras)</option>
                            <option value="4000">Largo (~4000 palabras)</option>
                        </select>
                    </div>
                </div>
                
                <div class="aicgp-form-group">
                    <label for="blog-instructions">Instrucciones Adicionales</label>
                    <textarea id="blog-instructions" rows="3" placeholder="Tono, audiencia objetivo, puntos a cubrir..."></textarea>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label class="aicgp-checkbox" style="margin-bottom: 8px;">
                        <input type="checkbox" id="blog-seo" checked>
                        <span>Optimizacion SEO automatica</span>
                    </label>
                    <label class="aicgp-checkbox" style="margin-bottom: 8px;">
                        <input type="checkbox" id="blog-images" checked>
                        <span>Sugerir imagenes</span>
                    </label>
                    <label class="aicgp-checkbox">
                        <input type="checkbox" id="blog-links" checked>
                        <span>Enlaces internos automaticos</span>
                    </label>
                </div>
                
                <button onclick="generateBlog()" class="aicgp-btn aicgp-btn-primary aicgp-btn-lg" style="width: 100%;">
                    <span class="dashicons dashicons-admin-customizer"></span>
                    Generar Articulo Completo
                </button>
                
                <div id="blog-progress" style="display: none; margin-top: 15px;">
                    <div class="aicgp-progress">
                        <div class="aicgp-progress-bar" id="blog-progress-bar" style="width: 0%;"></div>
                    </div>
                    <p id="blog-status" style="font-size: 12px; color: #787c82; margin-top: 8px; text-align: center;">Iniciando...</p>
                </div>
            </div>
        </div>

        <!-- Articulos Recientes -->
        <div class="aicgp-card">
            <div class="aicgp-card-header">
                <h2>
                    <span class="dashicons dashicons-book-alt" style="color: #9353d3;"></span>
                    Articulos Generados
                </h2>
            </div>
            <div class="aicgp-card-body" style="max-height: 500px; overflow-y: auto;">
                <?php if (empty($generated_posts)) : ?>
                    <div class="aicgp-empty">
                        <span class="dashicons dashicons-edit-large" style="font-size: 48px; width: 48px; height: 48px;"></span>
                        <h3>No hay articulos generados</h3>
                        <p>Crea tu primer articulo con IA</p>
                    </div>
                <?php else : ?>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <?php foreach ($generated_posts as $post) : ?>
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 12px; background: #f6f7f7; border-radius: 4px;">
                            <div style="flex: 1;">
                                <div style="font-weight: 500; font-size: 14px;"><?php echo esc_html(wp_trim_words($post->post_title, 8)); ?></div>
                                <div style="display: flex; align-items: center; gap: 8px; margin-top: 4px;">
                                    <span class="aicgp-badge aicgp-badge-<?php echo $post->post_status === 'publish' ? 'success' : 'warning'; ?>">
                                        <?php echo $post->post_status === 'publish' ? 'Publicado' : 'Borrador'; ?>
                                    </span>
                                    <span style="font-size: 11px; color: #787c82;">
                                        <?php echo get_the_date('d M Y', $post->ID); ?>
                                    </span>
                                </div>
                            </div>
                            <div style="display: flex; gap: 5px;">
                                <a href="<?php echo get_edit_post_link($post->ID); ?>" class="aicgp-btn aicgp-btn-secondary aicgp-btn-sm">
                                    <span class="dashicons dashicons-edit"></span>
                                </a>
                                <a href="<?php echo get_permalink($post->ID); ?>" target="_blank" class="aicgp-btn aicgp-btn-secondary aicgp-btn-sm">
                                    <span class="dashicons dashicons-visibility"></span>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Generador de Ideas -->
    <div class="aicgp-card" style="margin-top: 20px;">
        <div class="aicgp-card-header">
            <h2>
                <span class="dashicons dashicons-lightbulb" style="color: #dba617;"></span>
                Generador de Ideas de Articulos
            </h2>
        </div>
        <div class="aicgp-card-body">
            <div style="display: grid; grid-template-columns: 1fr auto; gap: 15px; margin-bottom: 15px;">
                <input type="text" id="ideas-keyword" placeholder="Ingresa un tema para generar ideas de articulos...">
                <button onclick="generateIdeas()" class="aicgp-btn aicgp-btn-primary">
                    <span class="dashicons dashicons-admin-customizer"></span>
                    Generar Ideas
                </button>
            </div>
            <div id="ideas-result" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 10px;">
                <!-- Ideas apareceran aqui -->
            </div>
        </div>
    </div>
</div>

<script>
function generateBlog() {
    const title = document.getElementById('blog-title').value;
    const keyword = document.getElementById('blog-keyword').value;
    
    if (!title && !keyword) {
        alert('Ingresa un titulo o palabra clave');
        return;
    }
    
    document.getElementById('blog-progress').style.display = 'block';
    document.getElementById('blog-progress-bar').style.width = '10%';
    document.getElementById('blog-status').textContent = 'Analizando tema...';
    
    const steps = [
        { progress: 25, text: 'Generando estructura...' },
        { progress: 50, text: 'Escribiendo contenido...' },
        { progress: 75, text: 'Optimizando SEO...' },
        { progress: 90, text: 'Finalizando...' }
    ];
    
    let stepIndex = 0;
    const interval = setInterval(() => {
        if (stepIndex < steps.length) {
            document.getElementById('blog-progress-bar').style.width = steps[stepIndex].progress + '%';
            document.getElementById('blog-status').textContent = steps[stepIndex].text;
            stepIndex++;
        }
    }, 800);
    
    jQuery.post(aicgp_ajax.ajax_url, {
        action: 'aicgp_generate_blog',
        nonce: aicgp_ajax.nonce,
        title: title,
        keyword: keyword,
        category: document.getElementById('blog-category').value,
        length: document.getElementById('blog-length').value,
        instructions: document.getElementById('blog-instructions').value
    }, function(res) {
        clearInterval(interval);
        document.getElementById('blog-progress-bar').style.width = '100%';
        document.getElementById('blog-status').textContent = 'Completado!';
        
        if (res.success) {
            alert('Articulo generado correctamente');
            setTimeout(() => location.reload(), 1500);
        } else {
            alert(res.data.message || 'Error al generar');
        }
    });
}

function generateIdeas() {
    const keyword = document.getElementById('ideas-keyword').value;
    if (!keyword) {
        alert('Ingresa un tema');
        return;
    }
    
    const ideas = [
        'Guia completa de ' + keyword + ' para principiantes',
        '10 errores comunes en ' + keyword + ' y como evitarlos',
        'El futuro de ' + keyword + ': tendencias 2024',
        'Casos de exito: como implementar ' + keyword,
        keyword + ' vs alternativas: comparativa completa'
    ];
    
    let html = '';
    ideas.forEach((idea, i) => {
        html += '<div style="padding: 12px; background: #f6f7f7; border-radius: 4px; cursor: pointer;" onclick="useIdea(\'' + idea.replace(/'/g, "\\'") + '\')">';
        html += '<div style="display: flex; justify-content: space-between; align-items: center;">';
        html += '<span style="font-size: 13px;">' + idea + '</span>';
        html += '<button class="aicgp-btn aicgp-btn-secondary aicgp-btn-sm"><span class="dashicons dashicons-plus-alt2"></span></button>';
        html += '</div></div>';
    });
    
    document.getElementById('ideas-result').innerHTML = html;
}

function useIdea(idea) {
    document.getElementById('blog-title').value = idea;
    document.getElementById('blog-keyword').focus();
    alert('Idea seleccionada');
}
</script>
