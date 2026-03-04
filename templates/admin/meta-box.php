<?php
/**
 * Meta Box Template - AI Content Generator Pro v1.2.1
 */
if (!defined('ABSPATH')) exit;
?>
<div class="heroui-container" style="padding: 10px 0;">
    <div class="heroui-input-wrapper" style="margin-bottom: 15px;">
        <label class="heroui-input-label">Keyword</label>
        <div class="heroui-input-container heroui-input-bordered">
            <input type="text" name="aicgp_keyword" class="heroui-input" placeholder="Palabra clave principal">
        </div>
    </div>
    
    <div class="heroui-input-wrapper" style="margin-bottom: 15px;">
        <label class="heroui-input-label">Tipo de contenido</label>
        <div class="heroui-input-container heroui-input-bordered">
            <select name="aicgp_content_type" class="heroui-input">
                <option value="blog">Blog Post</option>
                <option value="product">Product Description</option>
                <option value="landing">Landing Page</option>
            </select>
        </div>
    </div>
    
    <button type="button" class="heroui-button heroui-button-solid heroui-button-primary heroui-button-sm" style="width: 100%;">
        Generar con IA
    </button>
</div>
