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
            <a href="<?php echo admin_url('admin.php?page=aicgp-blogs'); ?>" class="aicgp-nav-item active" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; border-radius: 10px; text-decoration: none; color: var(--aicgp-neon-blue); background: rgba(0, 212, 255, 0.1); margin-bottom: 4px;">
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
                    Blog Generator
                </h1>
                <p style="color: var(--aicgp-text-muted); margin: 4px 0 0;">Genera articulos de blog completos optimizados para SEO</p>
            </div>
            <a href="<?php echo admin_url('post-new.php'); ?>" class="aicgp-btn aicgp-btn-secondary" style="display: flex; align-items: center; gap: 8px;">
                <span class="dashicons dashicons-plus-alt2"></span>
                Nuevo Manual
            </a>
        </header>

        <!-- KPI Cards -->
        <div class="aicgp-kpi-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px;">
            <div class="aicgp-kpi-card blue" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(0, 212, 255, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(0, 212, 255, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-edit-large" style="color: var(--aicgp-neon-blue);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Posts Generados</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo count($generated_posts); ?></div>
            </div>
            
            <div class="aicgp-kpi-card green" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(0, 255, 136, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(0, 255, 136, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-yes-alt" style="color: var(--aicgp-neon-green);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Posts Publicados</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo count(array_filter($generated_posts, function($p) { return $p->post_status === 'publish'; })); ?></div>
            </div>
            
            <div class="aicgp-kpi-card yellow" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(255, 214, 0, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(255, 214, 0, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-media-default" style="color: var(--aicgp-neon-yellow);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Borradores</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo count(array_filter($generated_posts, function($p) { return $p->post_status === 'draft'; })); ?></div>
            </div>
            
            <div class="aicgp-kpi-card purple" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; padding: 20px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(168, 85, 247, 0.1); border-radius: 50%;"></div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 44px; height: 44px; background: rgba(168, 85, 247, 0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-chart-area" style="color: var(--aicgp-neon-purple);"></span>
                    </div>
                    <span style="font-size: 13px; color: var(--aicgp-text-muted);">Tokens Usados</span>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: var(--aicgp-text-primary);"><?php echo number_format($stats['total_tokens'] ?? 0); ?></div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
        <!-- Generador de Blog -->
        <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden;">
            <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(0, 111, 238, 0.05), rgba(147, 83, 211, 0.05));">
                <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                    <span class="dashicons dashicons-admin-customizer" style="color: var(--aicgp-neon-blue);"></span>
                    Generar Nuevo Articulo
                </h3>
            </div>
            <div style="padding: 20px;">
                <div style="margin-bottom: 16px;">
                    <label for="blog-title" style="display: block; font-size: 13px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Titulo del Articulo</label>
                    <input type="text" id="blog-title" placeholder="Ej: 10 tendencias de marketing para 2024" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                </div>
                
                <div style="margin-bottom: 16px;">
                    <label for="blog-keyword" style="display: block; font-size: 13px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Palabra Clave Principal</label>
                    <input type="text" id="blog-keyword" placeholder="Ej: marketing digital" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 16px;">
                    <div>
                        <label for="blog-category" style="display: block; font-size: 13px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Categoria</label>
                        <select id="blog-category" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                            <option value="">Sin categoria</option>
                            <?php foreach ($categories as $cat) : ?>
                            <option value="<?php echo esc_attr($cat->term_id); ?>"><?php echo esc_html($cat->name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="blog-length" style="display: block; font-size: 13px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Longitud</label>
                        <select id="blog-length" style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                            <option value="1500">Corto (~1500 palabras)</option>
                            <option value="2500" selected>Medio (~2500 palabras)</option>
                            <option value="4000">Largo (~4000 palabras)</option>
                        </select>
                    </div>
                </div>
                
                <div style="margin-bottom: 16px;">
                    <label for="blog-instructions" style="display: block; font-size: 13px; font-weight: 500; color: var(--aicgp-text-primary); margin-bottom: 6px;">Instrucciones Adicionales</label>
                    <textarea id="blog-instructions" rows="3" placeholder="Tono, audiencia objetivo, puntos a cubrir..." style="width: 100%; padding: 10px 12px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px; resize: vertical;"></textarea>
                </div>
                
                <div style="margin-bottom: 16px;">
                    <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px; cursor: pointer;">
                        <input type="checkbox" id="blog-seo" checked style="width: 16px; height: 16px;">
                        <span style="font-size: 13px; color: var(--aicgp-text-primary);">Optimizacion SEO automatica</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px; cursor: pointer;">
                        <input type="checkbox" id="blog-images" checked style="width: 16px; height: 16px;">
                        <span style="font-size: 13px; color: var(--aicgp-text-primary);">Sugerir imagenes</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" id="blog-links" checked style="width: 16px; height: 16px;">
                        <span style="font-size: 13px; color: var(--aicgp-text-primary);">Enlaces internos automaticos</span>
                    </label>
                </div>
                
                <button onclick="generateBlog()" class="aicgp-btn aicgp-btn-primary" style="width: 100%; padding: 12px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <span class="dashicons dashicons-admin-customizer"></span>
                    Generar Articulo Completo
                </button>
                
                <div id="blog-progress" style="display: none; margin-top: 16px;">
                    <div style="height: 6px; background: var(--aicgp-bg-tertiary); border-radius: 3px; overflow: hidden;">
                        <div id="blog-progress-bar" style="height: 100%; background: linear-gradient(90deg, var(--aicgp-neon-blue), var(--aicgp-neon-purple)); width: 0%; transition: width 0.3s ease;"></div>
                    </div>
                    <p id="blog-status" style="font-size: 12px; color: var(--aicgp-text-muted); margin-top: 8px; text-align: center;">Iniciando...</p>
                </div>
            </div>
        </div>

        <!-- Articulos Recientes -->
        <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden;">
            <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(147, 83, 211, 0.05), rgba(0, 255, 136, 0.05));">
                <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                    <span class="dashicons dashicons-book-alt" style="color: var(--aicgp-neon-purple);"></span>
                    Articulos Generados
                </h3>
            </div>
            <div style="padding: 20px; max-height: 500px; overflow-y: auto;">
                <?php if (empty($generated_posts)) : ?>
                    <div style="text-align: center; padding: 40px 20px;">
                        <span class="dashicons dashicons-edit-large" style="font-size: 48px; width: 48px; height: 48px; color: var(--aicgp-text-muted);"></span>
                        <h4 style="margin: 16px 0 8px; color: var(--aicgp-text-primary);">No hay articulos generados</h4>
                        <p style="color: var(--aicgp-text-muted); margin: 0;">Crea tu primer articulo con IA</p>
                    </div>
                <?php else : ?>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <?php foreach ($generated_posts as $post) : ?>
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 12px;">
                            <div style="flex: 1;">
                                <div style="font-weight: 500; font-size: 14px; color: var(--aicgp-text-primary);"><?php echo esc_html(wp_trim_words($post->post_title, 8)); ?></div>
                                <div style="display: flex; align-items: center; gap: 8px; margin-top: 4px;">
                                    <span class="aicgp-badge aicgp-badge-<?php echo $post->post_status === 'publish' ? 'success' : 'warning'; ?>" style="padding: 2px 8px; font-size: 11px;">
                                        <?php echo $post->post_status === 'publish' ? 'Publicado' : 'Borrador'; ?>
                                    </span>
                                    <span style="font-size: 11px; color: var(--aicgp-text-muted);">
                                        <?php echo get_the_date('d M Y', $post->ID); ?>
                                    </span>
                                </div>
                            </div>
                            <div style="display: flex; gap: 5px;">
                                <a href="<?php echo get_edit_post_link($post->ID); ?>" class="aicgp-btn aicgp-btn-secondary" style="padding: 8px 10px; display: flex; align-items: center;">
                                    <span class="dashicons dashicons-edit" style="font-size: 16px;"></span>
                                </a>
                                <a href="<?php echo get_permalink($post->ID); ?>" target="_blank" class="aicgp-btn aicgp-btn-secondary" style="padding: 8px 10px; display: flex; align-items: center;">
                                    <span class="dashicons dashicons-visibility" style="font-size: 16px;"></span>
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
    <div class="aicgp-card" style="background: var(--aicgp-bg-card); border: 1px solid var(--aicgp-border-color); border-radius: 16px; overflow: hidden; margin-top: 24px;">
        <div style="padding: 20px; border-bottom: 1px solid var(--aicgp-border-color); background: linear-gradient(135deg, rgba(255, 214, 0, 0.05), rgba(243, 18, 96, 0.05));">
            <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--aicgp-text-primary); display: flex; align-items: center; gap: 10px;">
                <span class="dashicons dashicons-lightbulb" style="color: var(--aicgp-neon-yellow);"></span>
                Generador de Ideas de Articulos
            </h3>
        </div>
        <div style="padding: 20px;">
            <div style="display: grid; grid-template-columns: 1fr auto; gap: 15px; margin-bottom: 15px;">
                <input type="text" id="ideas-keyword" placeholder="Ingresa un tema para generar ideas de articulos..." style="padding: 12px 16px; background: var(--aicgp-bg-tertiary); border: 1px solid var(--aicgp-border-color); border-radius: 8px; color: var(--aicgp-text-primary); font-size: 14px;">
                <button onclick="generateIdeas()" class="aicgp-btn aicgp-btn-primary" style="padding: 12px 24px; display: flex; align-items: center; gap: 8px;">
                    <span class="dashicons dashicons-admin-customizer"></span>
                    Generar Ideas
                </button>
            </div>
            <div id="ideas-result" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 10px;">
                <!-- Ideas apareceran aqui -->
            </div>
        </div>
    </div>
</main>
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
