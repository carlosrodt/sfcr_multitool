<?php
/**
 * Plugin Name: SFCR-multitool
 * Plugin URI: https://southforescostarica.com
 * Description: Herramienta multifuncional para WordPress con consola de prueba.
 * Version: 1.1.0
 * Author: Carlos Romero
 * Author URI: https://southforestcostarica.com/carlos-romero
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: sfcr-multitool
 * Domain Path: /languages
 */

// Evitar acceso directo
if (!defined('ABSPATH')) {
    exit;
}

// Definir constantes
define('SFCR_MULTITOOL_VERSION', '1.1.0');
define('SFCR_MULTITOOL_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SFCR_MULTITOOL_PLUGIN_URL', plugin_dir_url(__FILE__));

// Cargar archivos necesarios
require_once SFCR_MULTITOOL_PLUGIN_DIR . 'includes/admin/admin-functions.php';
require_once SFCR_MULTITool_PLUGIN_DIR . 'includes/admin/security-headers.php';
require_once SFCR_MULTITool_PLUGIN_DIR . 'includes/admin/login-page.php';
require_once SFCR_MULTITool_PLUGIN_DIR . 'includes/admin/user-experience.php';
require_once SFCR_MULTITool_PLUGIN_DIR . 'includes/admin/security-enhancements.php';
require_once SFCR_MULTITool_PLUGIN_DIR . 'includes/admin/performance.php';
require_once SFCR_MULTITOOL_PLUGIN_DIR . 'includes/frontend/frontend-functions.php';

// Activación y desactivación
register_activation_hook(__FILE__, 'sfcr_multitool_activate');
register_deactivation_hook(__FILE__, 'sfcr_multitool_deactivate');

function sfcr_multitool_activate() {
    // Código de activación
}

function sfcr_multitool_deactivate() {
    // Código de desactivación
}

// Cargar textdomain
add_action('plugins_loaded', 'sfcr_multitool_load_textdomain');
function sfcr_multitool_load_textdomain() {
    load_plugin_textdomain('sfcr-multitool', false, dirname(plugin_basename(__FILE__)) . '/languages');
}

// Añadir enlace de configuración en la página de plugins
function sfcr_multitool_add_settings_link($links) {
    $settings_link = '<a href="admin.php?page=sfcr-multitool">' . __('Settings') . '</a>';
    array_push($links, $settings_link);
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'sfcr_multitool_add_settings_link');

// Enqueue admin scripts and styles
function sfcr_multitool_enqueue_admin_assets() {
    wp_enqueue_style('sfcr-multitool-admin-styles', SFCR_MULTITOOL_PLUGIN_URL . 'assets/css/admin-styles.css', [], SFCR_MULTITOOL_VERSION);
    wp_enqueue_script('sfcr-multitool-admin-scripts', SFCR_MULTITOOL_PLUGIN_URL . 'assets/js/admin-scripts.js', ['jquery'], SFCR_MULTITOOL_VERSION, true);
}
add_action('admin_enqueue_scripts', 'sfcr_multitool_enqueue_admin_assets');