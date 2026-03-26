<?php

// --- Admin Menu and Settings Page ---

function sfcr_multitool_register_menu() {
    add_menu_page(
        'SFCR Multitool',
        'SFCR Multitool',
        'manage_options',
        'sfcr-multitool',
        'sfcr_multitool_main_page',
        'dashicons-admin-tools',
        20
    );

    add_submenu_page(
        'sfcr-multitool',
        'Security Headers',
        'Security Headers',
        'manage_options',
        'sfcr-security-headers',
        'sfcr_security_headers_page'
    );

    add_submenu_page(
        'sfcr-multitool',
        'Login Page',
        'Login Page',
        'manage_options',
        'sfcr-login-page',
        'sfcr_login_page_page'
    );

    add_submenu_page(
        'sfcr-multitool',
        'User Experience',
        'User Experience',
        'manage_options',
        'sfcr-user-experience',
        'sfcr_user_experience_page'
    );

    add_submenu_page(
        'sfcr-multitool',
        'Security Enhancements',
        'Security Enhancements',
        'manage_options',
        'sfcr-security-enhancements',
        'sfcr_security_enhancements_page'
    );

    add_submenu_page(
        'sfcr-multitool',
        'Performance',
        'Performance',
        'manage_options',
        'sfcr-performance',
        'sfcr_performance_page'
    );

    remove_submenu_page('sfcr-multitool', 'sfcr-multitool');
}
add_action('admin_menu', 'sfcr_multitool_register_menu');

function sfcr_multitool_main_page() {
    ?>
    <div class="wrap">
        <h1>SFCR Multitool</h1>
        <p>Welcome to SFCR Multitool. Please select a section from the menu to configure the options.</p>
    </div>
    <?php
}