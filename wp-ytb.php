<?php
/**
 * Plugin Name: X414i Feed for YouTube
 * Plugin URI: https://github.com/x414i
 * Description: Display the latest YouTube videos from any channel using RSS feed without API key.
 * Version: 1.1.0
 * Author: Mohammed Belaid
 * Author URI: https://github.com/x414i
 * Text Domain: x414i-youtube-feed
 * Domain Path: /languages
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants.
define( 'X414IYF_VERSION', '1.1.0' );
define( 'X414IYF_DIR', plugin_dir_path( __FILE__ ) );
define( 'X414IYF_URL', plugin_dir_url( __FILE__ ) );
define( 'X414IYF_TEXT_DOMAIN', 'x414i-youtube-feed' );

require_once X414IYF_DIR . 'includes/class-wp-ytb-feed.php';
require_once X414IYF_DIR . 'includes/class-wp-ytb-shortcode.php';

if ( is_admin() ) {
    require_once X414IYF_DIR . 'includes/class-wp-ytb-settings.php';
}

register_activation_hook( __FILE__, 'x414iyf_activate' );
register_deactivation_hook( __FILE__, 'x414iyf_deactivate' );

/**
 * Activation callback.
 */
function x414iyf_activate() {
    x414iyf_migrate_legacy_options();
}

/**
 * Deactivation callback.
 */
function x414iyf_deactivate() {
    // No cleanup required on deactivation.
}

add_action( 'init', 'x414iyf_migrate_legacy_options' );
/**
 * Migrate legacy wp_ytb options to x414iyf options.
 */
function x414iyf_migrate_legacy_options() {
    $option_map = array(
        'wp_ytb_channel_input' => 'x414iyf_channel_input',
        'wp_ytb_default_limit' => 'x414iyf_default_limit',
        'wp_ytb_cache_hours'   => 'x414iyf_cache_hours',
        'wp_ytb_show_title'    => 'x414iyf_show_title',
        'wp_ytb_show_date'     => 'x414iyf_show_date',
        'wp_ytb_show_icon'     => 'x414iyf_show_icon',
        'wp_ytb_enable_hover'  => 'x414iyf_enable_hover',
        'wp_ytb_col_desktop'   => 'x414iyf_col_desktop',
        'wp_ytb_col_tablet'    => 'x414iyf_col_tablet',
        'wp_ytb_col_mobile'    => 'x414iyf_col_mobile',
        'wp_ytb_gap_desktop'   => 'x414iyf_gap_desktop',
        'wp_ytb_gap_tablet'    => 'x414iyf_gap_tablet',
        'wp_ytb_gap_mobile'    => 'x414iyf_gap_mobile',
        'wp_ytb_border_radius' => 'x414iyf_border_radius',
        'wp_ytb_padding'       => 'x414iyf_padding',
        'wp_ytb_margin'        => 'x414iyf_margin',
        'wp_ytb_max_width'     => 'x414iyf_max_width',
        'wp_ytb_title_size'    => 'x414iyf_title_size',
        'wp_ytb_text_color'    => 'x414iyf_text_color',
        'wp_ytb_title_weight'  => 'x414iyf_title_weight',
        'wp_ytb_font_family'   => 'x414iyf_font_family',
        'wp_ytb_template'      => 'x414iyf_template',
        'wp_ytb_card_bg'       => 'x414iyf_card_bg',
        'wp_ytb_content_bg'    => 'x414iyf_content_bg',
        'wp_ytb_title_color'   => 'x414iyf_title_color',
        'wp_ytb_date_color'    => 'x414iyf_date_color',
        'wp_ytb_icon_bg'       => 'x414iyf_icon_bg',
        'wp_ytb_icon_color'    => 'x414iyf_icon_color',
        'wp_ytb_custom_class'  => 'x414iyf_custom_class',
        'wp_ytb_custom_css'    => 'x414iyf_custom_css',
    );

    foreach ( $option_map as $legacy_option => $new_option ) {
        $legacy_value = get_option( $legacy_option );
        if ( false !== $legacy_value && false === get_option( $new_option ) ) {
            update_option( $new_option, $legacy_value );
        }
    }
}

/**
 * Get option value with legacy fallback.
 *
 * @param string $key     Option name.
 * @param mixed  $default Default value.
 * @return mixed
 */
function x414iyf_get_option( $key, $default = false ) {
    $value = get_option( $key, null );

    if ( null !== $value && false !== $value ) {
        return $value;
    }

    if ( 0 === strpos( $key, 'x414iyf_' ) ) {
        $legacy_key = 'wp_ytb_' . substr( $key, 8 );
        $legacy_value = get_option( $legacy_key, null );

        if ( null !== $legacy_value && false !== $legacy_value ) {
            return $legacy_value;
        }
    }

    return $default;
}
