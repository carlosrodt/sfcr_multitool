jQuery(document).ready(function($) {
    // Media uploader for login logo
    var mediaUploader;

    $(document).on('click', '.upload-login-logo', function(e) {
        e.preventDefault();
        if (mediaUploader) {
            mediaUploader.open();
            return;
        }
        mediaUploader = wp.media.frames.file_frame = wp.media({
            title: 'Choose Logo',
            button: {
                text: 'Choose Logo'
            },
            multiple: false
        });

        mediaUploader.on('select', function() {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            $('.login-logo-id').val(attachment.id);
            $('.login-logo-wrapper').html('<img src="' + attachment.url + '" style="max-width: 200px; height: auto;">');
            $('.remove-login-logo').show();
        });

        mediaUploader.open();
    });

    $(document).on('click', '.remove-login-logo', function(e) {
        e.preventDefault();
        $('.login-logo-id').val('');
        $('.login-logo-wrapper').html('');
        $(this).hide();
    });
});