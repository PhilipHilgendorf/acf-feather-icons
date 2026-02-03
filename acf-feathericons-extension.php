<?php
/**
 * Plugin Name: ACF Custom Field Type - Feather Icons
 * Plugin URI:  https://philip-hilgendorf.com/
 * Description: Adds a custom field type "Feather Icons" to ACF.
 * Version:     1.0.0
 * Author:      Dein Name
 * Author URI:  https://philip-hilgendorf.com/
 * Text Domain: acf-feathericons
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


if(!defined('ACF_FEATHERICONS_PLUGIN_FILE')) {
    define('ACF_FEATHERICONS_PLUGIN_FILE', __FILE__);
}

if(!defined('ACF_FEATHERICONS_PLUGIN_DIR')) {
    define('ACF_FEATHERICONS_PLUGIN_DIR', plugin_dir_path(__FILE__));
}

if(!defined('ACF_FEATHERICONS_PLUGIN_URL')) {
    define('ACF_FEATHERICONS_PLUGIN_URL', plugin_dir_url(__FILE__));
}

add_action('init', function() {
    // Prüfe, ob ACF aktiv ist
    if ( ! class_exists( 'ACF' ) ) {
        add_action( 'admin_notices', function() {
            echo '<div class="notice notice-error"><p>' . __( 'The Plugin "ACF Custom Field Type - Feather Icons" requires Advanced Custom Fields.', 'acf-feathericons' ) . '</p></div>';
        });
        return;
    }


    require_once __DIR__ . '/includes/fields/class-acf-field-feathericons.php';

});
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('feathericons', ACF_FEATHERICONS_PLUGIN_URL . 'assets/css/feather.css', [], '4.29.0');
});