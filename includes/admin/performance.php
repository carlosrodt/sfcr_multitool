<?php
// includes/admin/performance.php

function sfcr_performance_page() {
    ?>
    <div class="wrap">
        <h1>Performance Optimizations</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('sfcr_performance_options');
            do_settings_sections('sfcr-performance');
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

add_action('admin_init', 'sfcr_performance_settings_init');
function sfcr_performance_settings_init() {
    register_setting('sfcr_performance_options', 'sfcr_performance_options', 'sfcr_performance_options_sanitize');

    add_settings_section('sfcr_performance_section', 'General Performance Settings', null, 'sfcr-performance');

    $performance_features = [
        'remove_wp_version' => 'Remove WordPress Version',
        'remove_query_strings' => 'Remove Query Strings from Static Resources',
        'disable_emojis' => 'Disable Emojis',
        'control_heartbeat' => 'Control Heartbeat API (60s interval)',
        'cleanup_head' => 'Cleanup WordPress Head',
        'disable_self_pingbacks' => 'Disable Self-Pingbacks',
        'obfuscate_plugins' => 'Obfuscate installed plugins'
    ];

    foreach ($performance_features as $key => $label) {
        add_settings_field($key, $label, 'sfcr_performance_checkbox_callback', 'sfcr-performance', 'sfcr_performance_section', ['key' => $key, 'label' => $label]);
    }
}

function sfcr_performance_checkbox_callback($args) {
    $options = get_option('sfcr_performance_options');
    $key = $args['key'];
    $checked = isset($options[$key]) ? 'checked' : '';
    echo '<input type="checkbox" name="sfcr_performance_options[' . $key . ']" value="1" ' . $checked . '>';
}

function sfcr_performance_options_sanitize($input) {
    $sanitized_input = [];
    $checkboxes = [
        'remove_wp_version', 'remove_query_strings', 'disable_emojis',
        'control_heartbeat', 'cleanup_head', 'disable_self_pingbacks', 'obfuscate_plugins'
    ];
    foreach ($checkboxes as $key) {
        if (!empty($input[$key])) {
            $sanitized_input[$key] = 1;
        }
    }
    return $sanitized_input;
}

// --- Feature Implementation ---

$options = get_option('sfcr_performance_options');

if (!empty($options['remove_wp_version'])) {
    add_filter('the_generator', function() { return ''; });
}
if (!empty($options['remove_query_strings'])) {
    function sfcr_multitool_remove_query_strings($src) {
        if (strpos($src, '?ver=')) {
            $src = remove_query_arg('ver', $src);
        }
        return $src;
    }
    add_filter('script_loader_src', 'sfcr_multitool_remove_query_strings', 15, 1);
    add_filter('style_loader_src', 'sfcr_multitool_remove_query_strings', 15, 1);
}
if (!empty($options['disable_emojis'])) {
    add_action('init', function() {
        remove_action('wp_head', 'print_emoji_detection_script', 7);
        remove_action('admin_print_scripts', 'print_emoji_detection_script');
        remove_action('wp_print_styles', 'print_emoji_styles');
        remove_action('admin_print_styles', 'print_emoji_styles');
        remove_filter('the_content_feed', 'wp_staticize_emoji');
        remove_filter('comment_text_rss', 'wp_staticize_emoji');
        remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
    });
}
if (!empty($options['control_heartbeat'])) {
    add_filter('heartbeat_settings', function($settings) {
        $settings['interval'] = 60;
        return $settings;
    });
}
if (!empty($options['cleanup_head'])) {
    add_action('init', function() {
        remove_action('wp_head', 'rsd_link');
        remove_action('wp_head', 'wlwmanifest_link');
        remove_action('wp_head', 'wp_shortlink_wp_head', 10, 0);
    });
}
if (!empty($options['disable_self_pingbacks'])) {
    add_action('pre_ping', function(&$links) {
        $home = get_option('home');
        foreach ($links as $l => $link) {
            if (0 === strpos($link, $home)) {
                unset($links[$l]);
            }
        }
    });
}
if (!empty($options['obfuscate_plugins'])) {
    add_filter('all_plugins', function($plugins) {
        foreach ($plugins as $key => &$value) {
            $value['Name'] = base64_encode($value['Name']);
            $value['Title'] = base64_encode($value['Title']);
            $value['Description'] = base64_encode($value['Description']);
            $value['Author'] = base64_encode($value['Author']);
            $value['AuthorURI'] = base64_encode($value['AuthorURI']);
            $value['PluginURI'] = base64_encode($value['PluginURI']);
        }
        return $plugins;
    });
}