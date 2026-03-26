<?php
// includes/admin/login-page.php

function sfcr_login_page_page() {
    ?>
    <div class="wrap">
        <h1>Login Page Customization</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('sfcr_login_page_options');
            do_settings_sections('sfcr-login-page');
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

add_action('admin_init', 'sfcr_login_page_settings_init');
function sfcr_login_page_settings_init() {
    register_setting('sfcr_login_page_options', 'sfcr_login_page_options', 'sfcr_login_page_options_sanitize');

    add_settings_section('sfcr_login_page_section', 'Login Page Settings', null, 'sfcr-login-page');

    add_settings_field('login_logo', 'Login Logo', 'sfcr_login_page_logo_callback', 'sfcr-login-page', 'sfcr_login_page_section');
    add_settings_field('login_page_css', 'Custom CSS', 'sfcr_login_page_css_callback', 'sfcr-login-page', 'sfcr_login_page_section');
    add_settings_field('login_page_message', 'Custom Message', 'sfcr_login_page_message_callback', 'sfcr-login-page', 'sfcr_login_page_section');
}

function sfcr_login_page_logo_callback() {
    $options = get_option('sfcr_login_page_options');
    $logo_id = isset($options['login_logo']) ? $options['login_logo'] : '';
    $logo_url = $logo_id ? wp_get_attachment_image_url($logo_id, 'medium') : '';

    echo '<div class="login-logo-wrapper">';
    if ($logo_url) {
        echo '<img src="' . esc_url($logo_url) . '" style="max-width: 200px; height: auto;">';
    }
    echo '</div>';
    echo '<input type="hidden" name="sfcr_login_page_options[login_logo]" value="' . esc_attr($logo_id) . '" class="login-logo-id">';
    echo '<button type="button" class="button button-secondary upload-login-logo">Select Logo</button>';
    echo '<button type="button" class="button button-secondary remove-login-logo" style="' . ($logo_id ? '' : 'display:none;') . '">Remove Logo</button>';
}

function sfcr_login_page_css_callback() {
    $options = get_option('sfcr_login_page_options');
    $css = isset($options['login_page_css']) ? $options['login_page_css'] : '';
    echo '<textarea name="sfcr_login_page_options[login_page_css]" rows="10" class="large-text">' . esc_textarea($css) . '</textarea>';
}

function sfcr_login_page_message_callback() {
    $options = get_option('sfcr_login_page_options');
    $message = isset($options['login_page_message']) ? $options['login_page_message'] : '';
    echo '<textarea name="sfcr_login_page_options[login_page_message]" rows="5" class="large-text">' . esc_textarea($message) . '</textarea>';
}

function sfcr_login_page_options_sanitize($input) {
    $sanitized_input = [];
    if (isset($input['login_logo'])) {
        $sanitized_input['login_logo'] = absint($input['login_logo']);
    }
    if (isset($input['login_page_css'])) {
        $sanitized_input['login_page_css'] = sanitize_textarea_field($input['login_page_css']);
    }
    if (isset($input['login_page_message'])) {
        $sanitized_input['login_page_message'] = sanitize_textarea_field($input['login_page_message']);
    }
    return $sanitized_input;
}

// --- Feature Implementation ---

$login_options = get_option('sfcr_login_page_options');

if (!empty($login_options['login_logo'])) {
    add_action('login_head', function() use ($login_options) {
        $logo_id = $login_options['login_logo'];
        $logo_url = wp_get_attachment_image_url($logo_id, 'full');
        if ($logo_url) {
            echo '<style type="text/css">
                .login h1 a {
                    background-image: url(' . esc_url($logo_url) . ') !important;
                    background-size: contain !important;
                    width: 320px !important;
                    height: 80px !important;
                }
            </style>';
        }
    });
}

if (!empty($login_options['login_page_css'])) {
    add_action('login_head', function() use ($login_options) {
        echo '<style type="text/css">' . $login_options['login_page_css'] . '</style>';
    });
}

if (!empty($login_options['login_page_message'])) {
    add_filter('login_message', function($message) use ($login_options) {
        return '<div class="message">' . wpautop($login_options['login_page_message']) . '</div>';
    });
}

// Enqueue media uploader script
add_action('admin_enqueue_scripts', 'sfcr_login_page_enqueue_scripts');
function sfcr_login_page_enqueue_scripts($hook) {
    if ('sfcr-multitool_page_sfcr-login-page' !== $hook) {
        return;
    }
    wp_enqueue_media();
}