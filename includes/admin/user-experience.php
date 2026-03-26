<?php
// includes/admin/user-experience.php

function sfcr_user_experience_page() {
    ?>
    <div class="wrap">
        <h1>User and Admin Experience</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('sfcr_user_experience_options');
            do_settings_sections('sfcr-user-experience');
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

add_action('admin_init', 'sfcr_user_experience_settings_init');
function sfcr_user_experience_settings_init() {
    register_setting('sfcr_user_experience_options', 'sfcr_user_experience_options', 'sfcr_user_experience_options_sanitize');

    add_settings_section('sfcr_user_experience_section', 'User Experience Settings', null, 'sfcr-user-experience');

    add_settings_field('hide_updates', 'Hide Update Notifications for non-admins', 'sfcr_user_experience_hide_updates_callback', 'sfcr-user-experience', 'sfcr_user_experience_section');
    add_settings_field('admin_footer_text', 'Admin Footer Text', 'sfcr_user_experience_admin_footer_text_callback', 'sfcr-user-experience', 'sfcr_user_experience_section');
    add_settings_field('remove_wp_logo', 'Remove WP Logo from Admin Bar', 'sfcr_user_experience_remove_wp_logo_callback', 'sfcr-user-experience', 'sfcr_user_experience_section');
    add_settings_field('custom_dashboard_widget', 'Enable Custom Dashboard Widget', 'sfcr_user_experience_custom_dashboard_widget_callback', 'sfcr-user-experience', 'sfcr_user_experience_section');
    add_settings_field('dashboard_widget_title', 'Dashboard Widget Title', 'sfcr_user_experience_dashboard_widget_title_callback', 'sfcr-user-experience', 'sfcr_user_experience_section');
    add_settings_field('dashboard_widget_content', 'Dashboard Widget Content', 'sfcr_user_experience_dashboard_widget_content_callback', 'sfcr-user-experience', 'sfcr_user_experience_section');
}

function sfcr_user_experience_hide_updates_callback() {
    $options = get_option('sfcr_user_experience_options');
    $checked = isset($options['hide_updates']) ? 'checked' : '';
    echo '<input type="checkbox" name="sfcr_user_experience_options[hide_updates]" value="1" ' . $checked . '>';
}

function sfcr_user_experience_admin_footer_text_callback() {
    $options = get_option('sfcr_user_experience_options');
    $text = isset($options['admin_footer_text']) ? $options['admin_footer_text'] : '<span>Thank you for using <a href="https://southforestcostarica.com" target="_blank">SFCR Multitool</a>.</span>';
    echo '<input type="text" name="sfcr_user_experience_options[admin_footer_text]" value="' . esc_attr($text) . '" class="regular-text">';
}

function sfcr_user_experience_remove_wp_logo_callback() {
    $options = get_option('sfcr_user_experience_options');
    $checked = isset($options['remove_wp_logo']) ? 'checked' : '';
    echo '<input type="checkbox" name="sfcr_user_experience_options[remove_wp_logo]" value="1" ' . $checked . '>';
}

function sfcr_user_experience_custom_dashboard_widget_callback() {
    $options = get_option('sfcr_user_experience_options');
    $checked = isset($options['custom_dashboard_widget']) ? 'checked' : '';
    echo '<input type="checkbox" name="sfcr_user_experience_options[custom_dashboard_widget]" value="1" ' . $checked . '>';
}

function sfcr_user_experience_dashboard_widget_title_callback() {
    $options = get_option('sfcr_user_experience_options');
    $title = isset($options['dashboard_widget_title']) ? $options['dashboard_widget_title'] : '';
    echo '<input type="text" name="sfcr_user_experience_options[dashboard_widget_title]" value="' . esc_attr($title) . '" class="regular-text">';
}

function sfcr_user_experience_dashboard_widget_content_callback() {
    $options = get_option('sfcr_user_experience_options');
    $content = isset($options['dashboard_widget_content']) ? $options['dashboard_widget_content'] : '';
    wp_editor($content, 'dashboard_widget_content', ['textarea_name' => 'sfcr_user_experience_options[dashboard_widget_content]']);
}

function sfcr_user_experience_options_sanitize($input) {
    $sanitized_input = [];
    $checkboxes = ['hide_updates', 'remove_wp_logo', 'custom_dashboard_widget'];
    foreach ($checkboxes as $key) {
        if (!empty($input[$key])) {
            $sanitized_input[$key] = 1;
        }
    }
    if (isset($input['admin_footer_text'])) {
        $sanitized_input['admin_footer_text'] = wp_kses_post($input['admin_footer_text']);
    }
    if (isset($input['dashboard_widget_title'])) {
        $sanitized_input['dashboard_widget_title'] = sanitize_text_field($input['dashboard_widget_title']);
    }
    if (isset($input['dashboard_widget_content'])) {
        $sanitized_input['dashboard_widget_content'] = wp_kses_post($input['dashboard_widget_content']);
    }
    return $sanitized_input;
}

// --- Feature Implementation ---

$ux_options = get_option('sfcr_user_experience_options');

if (!empty($ux_options['hide_updates'])) {
    add_action('admin_head', function() {
        if (!current_user_can('update_core')) {
            remove_action('admin_notices', 'update_nag', 3);
        }
    });
}

if (!empty($ux_options['admin_footer_text'])) {
    add_filter('admin_footer_text', function() use ($ux_options) {
        return $ux_options['admin_footer_text'];
    });
}

if (!empty($ux_options['remove_wp_logo'])) {
    add_action('admin_bar_menu', function($wp_admin_bar) {
        $wp_admin_bar->remove_node('wp-logo');
    }, 999);
}

if (!empty($ux_options['custom_dashboard_widget'])) {
    add_action('wp_dashboard_setup', function() use ($ux_options) {
        $title = !empty($ux_options['dashboard_widget_title']) ? $ux_options['dashboard_widget_title'] : 'Custom Widget';
        wp_add_dashboard_widget('sfcr_custom_dashboard_widget', $title, function() use ($ux_options) {
            echo !empty($ux_options['dashboard_widget_content']) ? $ux_options['dashboard_widget_content'] : '';
        });
    });
}