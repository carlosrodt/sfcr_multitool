<?php
// includes/admin/security-enhancements.php

function sfcr_security_enhancements_page() {
    ?>
    <div class="wrap">
        <h1>Security Enhancements</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('sfcr_security_enhancements_options');
            do_settings_sections('sfcr-security-enhancements');
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

add_action('admin_init', 'sfcr_security_enhancements_settings_init');
function sfcr_security_enhancements_settings_init() {
    register_setting('sfcr_security_enhancements_options', 'sfcr_security_enhancements_options', 'sfcr_security_enhancements_options_sanitize');

    add_settings_section('sfcr_security_enhancements_section', 'General Security Settings', null, 'sfcr-security-enhancements');

    $security_features = [
        'disable_xmlrpc' => 'Disable XML-RPC',
        'disable_rest_api' => 'Disable REST API for non-logged-in users',
        'disallow_file_edit' => 'Disallow File Editing'
    ];

    foreach ($security_features as $key => $label) {
        add_settings_field($key, $label, 'sfcr_security_enhancements_checkbox_callback', 'sfcr-security-enhancements', 'sfcr_security_enhancements_section', ['key' => $key, 'label' => $label]);
    }
}

function sfcr_security_enhancements_checkbox_callback($args) {
    $options = get_option('sfcr_security_enhancements_options');
    $key = $args['key'];
    $checked = isset($options[$key]) ? 'checked' : '';
    echo '<input type="checkbox" name="sfcr_security_enhancements_options[' . $key . ']" value="1" ' . $checked . '>';
}

function sfcr_security_enhancements_options_sanitize($input) {
    $sanitized_input = [];
    $checkboxes = [
        'disable_xmlrpc', 'disable_rest_api', 'disallow_file_edit'
    ];
    foreach ($checkboxes as $key) {
        if (!empty($input[$key])) {
            $sanitized_input[$key] = 1;
        }
    }
    return $sanitized_input;
}

// --- Feature Implementation ---

$options = get_option('sfcr_security_enhancements_options');

if (!empty($options['disable_xmlrpc'])) {
    add_filter('xmlrpc_enabled', '__return_false');
}
if (!empty($options['disable_rest_api'])) {
    add_filter('rest_authentication_errors', function($result) {
        if (!is_user_logged_in()) {
            return new WP_Error('rest_not_logged_in', 'You must be logged in to use the REST API.', ['status' => 401]);
        }
        return $result;
    });
}
if (!empty($options['disallow_file_edit'])) {
    if (!defined('DISALLOW_FILE_EDIT')) {
        define('DISALLOW_FILE_EDIT', true);
    }
}