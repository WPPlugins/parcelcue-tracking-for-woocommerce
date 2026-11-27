(function($) {
    'use strict';

    function toggleSandboxFields() {
        $('.parcelcue-pts-sandbox-fields').toggle($('#parcelcue_pts_enable_sandbox').is(':checked'));
    }

    $(document).on('change', '#parcelcue_pts_enable_sandbox', toggleSandboxFields);
    $(document).ready(toggleSandboxFields);

    function toggleOtherCarrier() {
        var carrier = $('#parcelcue_pts_carrier').val();
        if ($('#parcelcue_pts_carrier').length) {
            $('.parcelcue-pts-other-carrier-field').toggle(carrier === 'OTHER');
        }
    }

    $(document).on('change', '#parcelcue_pts_carrier', toggleOtherCarrier);
    $(document).ready(toggleOtherCarrier);

    function saveTracking($button) {
        var $box = $button.closest('.parcelcue-pts-box');
        var originalText = $button.data('default-text') || $button.text();

        $box.find('.parcelcue-pts-save-button').prop('disabled', true);
        $button.text(ParcelCuePTS.savingText);
        $box.find('.parcelcue-pts-sync-status').removeClass('parcelcue-pts-result-error parcelcue-pts-result-success').text(ParcelCuePTS.savingText);

        var data = {
            action: 'parcelcue_pts_save_tracking',
            nonce: ParcelCuePTS.nonce,
            order_id: $box.data('order-id'),
            tracking_number: $('#parcelcue_pts_tracking_number').val(),
            carrier: $('#parcelcue_pts_carrier').val(),
            carrier_other: $('#parcelcue_pts_carrier_other').val(),
            shipped_date: $('#parcelcue_pts_shipped_date').val(),
            mark_completed: '1'
        };
        // Omit absent recovery fields so existing manual IDs remain intact.
        if ($('#parcelcue_pts_manual_paypal_order_id').length) {
            data.manual_paypal_order_id = $('#parcelcue_pts_manual_paypal_order_id').val();
            data.manual_paypal_id = data.manual_paypal_order_id;
        }
        if ($('#parcelcue_pts_manual_paypal_capture_id').length) {
            data.manual_paypal_capture_id = $('#parcelcue_pts_manual_paypal_capture_id').val();
        }
        $.ajax({
            url: ParcelCuePTS.ajaxUrl,
            type: 'POST',
            dataType: 'json',
            data: data
        }).done(function(response) {
            if (response && response.success) {
                $box.find('.parcelcue-pts-sync-status').html(response.data.status).addClass('parcelcue-pts-result-success');
                $box.find('.parcelcue-pts-paypal-recovery').prop('open', false).prop('hidden', true);
                if (response.data && response.data.reload) {
                    window.location.reload();
                    return;
                }
            } else {
                if (response && response.data && response.data.paypal_recovery) {
                    $box.find('.parcelcue-pts-paypal-recovery').prop('hidden', false).prop('open', true);
                }
                var message = response && response.data && response.data.message ? response.data.message : ParcelCuePTS.errorText;
                $box.find('.parcelcue-pts-sync-status').text(message).addClass('parcelcue-pts-result-error');
            }
        }).fail(function(xhr) {
            var message = ParcelCuePTS.errorText;
            var statusHtml = '';
            if (xhr.responseJSON && xhr.responseJSON.data) {
                if (xhr.responseJSON.data.paypal_recovery) {
                    $box.find('.parcelcue-pts-paypal-recovery').prop('hidden', false).prop('open', true);
                }
                if (xhr.responseJSON.data.message) {
                    message = xhr.responseJSON.data.message;
                }
                if (xhr.responseJSON.data.status) {
                    statusHtml = xhr.responseJSON.data.status;
                }
            }
            $box.find('.parcelcue-pts-sync-status').html(statusHtml || message).addClass('parcelcue-pts-result-error');
        }).always(function() {
            $box.find('.parcelcue-pts-save-button').prop('disabled', false);
            $button.text(originalText || ParcelCuePTS.syncButtonText);
        });
    }

    $(document).on('click', '.parcelcue-pts-save-button', function(e) {
        e.preventDefault();
        saveTracking($(this));
    });


    $(document).on('click', '.parcelcue-pts-test-connection', function(e) {
        e.preventDefault();

        var $button = $(this);
        var mode = $button.data('mode') === 'sandbox' ? 'sandbox' : 'live';
        var clientIdSelector = $button.data('client-id');
        var clientSecretSelector = $button.data('client-secret');
        var $result = $('.parcelcue-pts-test-result[data-mode="' + mode + '"]');
        var originalText = $button.text();

        $button.prop('disabled', true).text(ParcelCuePTS.testingText);
        $result.removeClass('parcelcue-pts-result-error parcelcue-pts-result-success').text('');

        $.ajax({
            url: ParcelCuePTS.ajaxUrl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'parcelcue_pts_test_connection',
                nonce: ParcelCuePTS.nonce,
                mode: mode,
                client_id: $(clientIdSelector).val(),
                client_secret: $(clientSecretSelector).val()
            }
        }).done(function(response) {
            if (response && response.success) {
                $result.text(response.data.message).addClass('parcelcue-pts-result-success');
            } else {
                var message = response && response.data && response.data.message ? response.data.message : ParcelCuePTS.errorText;
                $result.text(message).addClass('parcelcue-pts-result-error');
            }
        }).fail(function(xhr) {
            var message = ParcelCuePTS.errorText;
            if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
                message = xhr.responseJSON.data.message;
            }
            $result.text(message).addClass('parcelcue-pts-result-error');
        }).always(function() {
            $button.prop('disabled', false).text(originalText);
        });
    });
})(jQuery);
