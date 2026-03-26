<?php
// Funciones del frontend para SFCR-multitool

/**
 * Shortcode to display a custom message.
 *
 * It uses the text configured in the admin panel as a default.
 * This can be overridden with the 'text' attribute.
 *
 * Usage: [sfcr_message]
 * Usage with attribute: [sfcr_message text="Override the default message."]
 */
function sfcr_multitool_custom_shortcode($atts) {
    $options = get_option('sfcr_multitool_options');
    $default_text = isset($options['shortcode_message']) && !empty($options['shortcode_message'])
        ? $options['shortcode_message']
        : 'This is a message from SFCR Multitool.';

    // Allow overriding the default message with an attribute
    $atts = shortcode_atts(
        array(
            'text' => $default_text,
        ),
        $atts,
        'sfcr_message'
    );

    return '<p class="sfcr-message">' . esc_html($atts['text']) . '</p>';
}
add_shortcode('sfcr_message', 'sfcr_multitool_custom_shortcode');

/**
 * Enqueue frontend assets.
 */
function sfcr_multitool_enqueue_frontend_assets() {
    // Example: Enqueue a CSS file
    // wp_enqueue_style(
    //     'sfcr-frontend-style',
    //     SFCR_MULTITOOL_PLUGIN_URL . 'assets/css/frontend-styles.css',
    //     array(),
    //     SFCR_MULTITOOL_VERSION
    // );
}
add_action('wp_enqueue_scripts', 'sfcr_multitool_enqueue_frontend_assets');
