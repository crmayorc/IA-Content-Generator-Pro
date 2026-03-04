/**
 * Admin JS - AI Content Generator Pro v1.2.1
 * @package AIContentGeneratorPro
 */

(function($) {
    'use strict';

    // AJAX helper
    const ajax = (action, data = {}) => {
        return $.post(aicgp_ajax.ajax_url, {
            action: action,
            nonce: aicgp_ajax.nonce,
            ...data
        });
    };

    // Document ready
    $(function() {
        // Auto-connect
        $('#auto-connect-btn').on('click', function() {
            const btn = $(this);
            btn.prop('disabled', true).html('<span class="heroui-spinner heroui-spinner-sm"></span> Conectando...');
            
            ajax('aicgp_auto_connect').done(res => {
                if (res.success) {
                    HeroUI.Toast.success(`${res.data.available}/${res.data.total} proveedores conectados`);
                    setTimeout(() => location.reload(), 1500);
                } else {
                    HeroUI.Toast.error(res.data?.message || 'Error de conexión');
                }
            }).always(() => {
                btn.prop('disabled', false).html(HeroUI.Icons.Refresh + '<span>Auto-conectar</span>');
            });
        });

        // Provider toggle
        $(document).on('click', '[data-provider]', function() {
            const btn = $(this);
            const id = btn.data('provider');
            btn.prop('disabled', true).html('<span class="heroui-spinner heroui-spinner-sm"></span>');
            
            ajax('aicgp_test_provider', { provider_id: id }).done(res => {
                if (res.success) {
                    HeroUI.Toast.success(res.data.connected ? 'Conectado' : 'Desconectado');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    HeroUI.Toast.error('Error');
                }
            }).always(() => btn.prop('disabled', false));
        });

        // Refresh suggestions
        $('#refresh-suggestions, #generate-more-suggestions').on('click', function() {
            const btn = $(this);
            btn.prop('disabled', true).html('<span class="heroui-spinner heroui-spinner-sm"></span>');
            
            ajax('aicgp_get_suggestions', { count: 4 }).done(res => {
                if (res.success) {
                    HeroUI.Toast.success('Sugerencias generadas');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    HeroUI.Toast.error('Error');
                }
            }).always(() => btn.prop('disabled', false));
        });

        console.log('AI Content Generator Pro v' + aicgp_ajax.version + ' loaded');
    });

})(jQuery);
