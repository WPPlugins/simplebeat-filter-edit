jQuery(document).ready(function ($) {
    $(document).on('click', '.notice.is-dismissible .notice-dismiss', function () { 
        $.post(simpbeatfe_postajax.ajaxurl, {
            action: 'simpbeatfe_dismiss_notice',
            nonce: simpbeatfe_postajax.nonce
        });
    });
});
