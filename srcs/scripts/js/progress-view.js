jQuery(document).ready(function ($) {
    function checkStatus(retries = 0) {
        if (retries > 300) return;

        $.ajax({
            url: ajaxurl,
            method: 'POST',
            data: { action: 'simpbeatfe_check_status' },
            timeout: 5000,
            success: function(res) {
                if (!res || !res.status) return;

                var $progress = $('#simpbeat-progress');

                if (res.status === 'completed') {
                    $progress.removeClass('simpbeat-progress-loading').addClass('simpbeat-progress-completed');
                    $progress.html('✅ All products has been edited succesfully');
                    $('#edition-done').css('display', 'block');
                } else if (res.status === 'failed') {
                    $progress.removeClass('simpbeat-progress-loading').addClass('simpbeat-progress-failed');
                    $progress.html('❌ Error');
                } else {
                    // aún procesando
                    $progress.text('processing, please wait until end');
                    setTimeout(function() {
                        checkStatus(retries + 1);
                    }, 500);
                }
            },
            error: function() {
                setTimeout(function() {
                    checkStatus(retries + 1);
                }, 2000);
            }
        });
    }

    checkStatus();
});

