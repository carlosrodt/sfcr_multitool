<?php
// includes/admin/security-headers.php

function sfcr_security_headers_page() {
    ?>
    <div class="wrap">
        <h1>Security Headers</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('sfcr_security_headers_options');
            do_settings_sections('sfcr-security-headers');
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

add_action('admin_init', 'sfcr_security_headers_settings_init');
function sfcr_security_headers_settings_init() {
    register_setting('sfcr_security_headers_options', 'sfcr_security_headers_options', 'sfcr_security_headers_options_sanitize');

    add_settings_section('sfcr_security_headers_section', 'HTTP Security Headers', null, 'sfcr-security-headers');

    $headers = [
        'hsts' => 'Enable HTTP Strict Transport Security (HSTS)',
        'x_frame_options' => 'Enable X-Frame-Options',
        'x_xss_protection' => 'Enable X-XSS-Protection',
        'x_content_type_options' => 'Enable X-Content-Type-Options',
        'referrer_policy' => 'Enable Referrer-Policy',
        'content_security_policy' => 'Enable Content-Security-Policy (CSP)'
    ];

    foreach ($headers as $key => $label) {
        add_settings_field($key, $label, 'sfcr_security_headers_checkbox_callback', 'sfcr-security-headers', 'sfcr_security_headers_section', ['key' => $key, 'label' => $label]);
    }

    add_settings_field('csp_directives', 'CSP Directives', 'sfcr_security_headers_csp_directives_callback', 'sfcr-security-headers', 'sfcr_security_headers_section');
}

function sfcr_security_headers_checkbox_callback($args) {
    $options = get_option('sfcr_security_headers_options');
    $key = $args['key'];
    $checked = isset($options[$key]) ? 'checked' : '';
    echo '<input type="checkbox" name="sfcr_security_headers_options[' . $key . ']" value="1" ' . $checked . '>';
}

function sfcr_security_headers_csp_directives_callback() {
    $options = get_option('sfcr_security_headers_options');
    $directives = isset($options['csp_directives']) ? $options['csp_directives'] : "default-src 'self'; script-src 'self' 'unsafe-inline';";
    echo '<textarea name="sfcr_security_headers_options[csp_directives]" rows="5" class="large-text">' . esc_textarea($directives) . '</textarea>';
}

function sfcr_security_headers_options_sanitize($input) {
    $sanitized_input = [];
    $checkboxes = ['hsts', 'x_frame_options', 'x_xss_protection', 'x_content_type_options', 'referrer_policy', 'content_security_policy'];
    foreach ($checkboxes as $key) {
        if (!empty($input[$key])) {
            $sanitized_input[$key] = 1;
        }
    }
    if (isset($input['csp_directives'])) {
        $sanitized_input['csp_directives'] = sanitize_textarea_field($input['csp_directives']);
    }
    return $sanitized_input;
}

// --- Feature Implementation ---

add_action('send_headers', 'sfcr_add_security_headers');
function sfcr_add_security_headers() {
    if (is_admin()) {
        return;
    }

    $options = get_option('sfcr_security_headers_options');

    if (!empty($options['hsts'])) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
    }
    if (!empty($options['x_frame_options'])) {
        header('X-Frame-Options: SAMEORIGIN');
    }
    if (!empty($options['x_xss_protection'])) {
        header('X-XSS-Protection: 1; mode=block');
    }
    if (!empty($options['x_content_type_options'])) {
        header('X-Content-Type-Options: nosniff');
    }
    if (!empty($options['referrer_policy'])) {
        header('Referrer-Policy: no-referrer-when-downgrade');
    }
    if (!empty($options['content_security_policy']) && !empty($options['csp_directives'])) {
        header('Content-Security-Policy: ' . $options['csp_directives']);
    }
}