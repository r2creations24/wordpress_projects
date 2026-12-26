<?php
/**
 * Plugin Name:       Custom User Login Reg
 * Description:       Custom plugin to build login and reg forms.
 * Version:           0.1.0
 * Requires at least: 6.8
 * Requires PHP:      7.4
 * Author:            The WordPress Contributors
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       user-login-reg
 *
 * @package CustomLoginReg
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/**
 * Registers the block(s) metadata from the `blocks-manifest.php` and registers the block type(s)
 * based on the registered block metadata. Behind the scenes, it registers also all assets so they can be enqueued
 * through the block editor in the corresponding context.
 *
 * @see https://make.wordpress.org/core/2025/03/13/more-efficient-block-type-registration-in-6-8/
 * @see https://make.wordpress.org/core/2024/10/17/new-block-type-registration-apis-to-improve-performance-in-wordpress-6-7/
 */

define( 'MY_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'MY_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );

//require_once("include/ajax_test.php");

/* define( 'MY_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'MY_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );

require_once MY_PLUGIN_PATH . "include/ajax_test.php";
require_once MY_PLUGIN_PATH . "include/ajax_lp_test.php"; */

// 1. Frontend page load: load only the file for the block on the page
add_action( 'wp', 'load_block_specific_php' );
function load_block_specific_php() {
    if ( has_block( 'custom-login-reg/user-login-reg' ) ) {
        require_once MY_PLUGIN_PATH . 'include/ajax_test.php';
    } elseif ( has_block( 'custom-login-reg/custom-lost-pass' ) ) {
        require_once MY_PLUGIN_PATH . 'include/ajax_lp_test.php';
    } elseif ( has_block( 'custom-login-reg/custom-user-reg' ) ) {
        require_once MY_PLUGIN_PATH . 'include/ajax_user_reg.php';
    }
}

// 2. AJAX request: load only the file matching the incoming AJAX action
if ( wp_doing_ajax() && isset( $_REQUEST['action'] ) ) {
    $action = sanitize_key( $_REQUEST['action'] );

    if ( $action === 'custom_ajax_test' ) {
        require_once MY_PLUGIN_PATH . 'include/ajax_test.php';
    } elseif ( $action === 'custom_ajax_lp_test' || $action === 'custom_ajax_lp_reset_test' ) { 
        require_once MY_PLUGIN_PATH . 'include/ajax_lp_test.php';
    } elseif ( $action === 'custom_ajax_user_reg' || $action === 'custom_ajax_user_reg_verif') { 
        require_once MY_PLUGIN_PATH . 'include/ajax_user_reg.php';
    }
}

function custom_login_reg_block_init() {
	wp_register_block_types_from_metadata_collection( __DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php' );

}
add_action( 'init', 'custom_login_reg_block_init' );

// load Dashicons from Wordpress for password eye icons
add_action( 'enqueue_block_assets', function () {
    wp_enqueue_style( 'dashicons' );
} );

/* // 2. Keep failed login attempts on the custom block page with an error flag
function handle_failed_login( $username ) {
    $referrer = wp_get_referer();
    if ( $referrer && ! str_contains( $referrer, 'wp-login' ) && ! str_contains( $referrer, 'wp-admin' ) ) {
        $redirect_url = add_query_arg( 'login', 'failed', remove_query_arg( 'login', $referrer ) );
        wp_safe_redirect( $redirect_url );
        exit;
    }
}
add_action( 'wp_login_failed', 'handle_failed_login' );

// 3. Catch empty username or password submissions
function catch_empty_credentials( $user, $username, $password ) {
    if ( empty( $username ) || empty( $password ) ) {
        $referrer = wp_get_referer();
        if ( $referrer && ! str_contains( $referrer, 'wp-login' ) && ! str_contains( $referrer, 'wp-admin' ) ) {
            $redirect_url = add_query_arg( 'login', 'empty', remove_query_arg( 'login', $referrer ) );
            wp_safe_redirect( $redirect_url );
            exit;
        }
    }
    return $user;
}
add_filter( 'authenticate', 'catch_empty_credentials', 30, 3 ); */

function my_custom_scripts() {
    if(has_block("custom-login-reg/user-login-reg")){
        wp_enqueue_script(
            'ajax_test',
            MY_PLUGIN_URL . 'js/ajax_test.js',
            array('jquery'), // Forces WordPress to load jQuery first
            '1.0.0',
            true // Loads in the footer
        );

        //wp_enqueue_style( 'dashicons' );
        //$site_key = defined( 'RECAPTCHAv3_SITE_KEY' ) ? RECAPTCHAv3_SITE_KEY : '';
        //if ( $site_key ) {

        $options = get_option(MSP_OPTION_NAME);
        if(isset($options['recaptchav3_enabled']) && $options['recaptchav3_enabled']) {

            wp_enqueue_script(
                'google-recaptcha-v3',
                'https://www.google.com/recaptcha/api.js?render=' . esc_attr( $options['recaptchav3_site_key'] ),
                array(),
                null,
                true
            );
        }

        wp_add_inline_script( 'ajax_test', 'const ajaxLoginObject = ' . wp_json_encode(array( 
            'ajaxurl' => admin_url( 'admin-ajax.php' ),
            'nonce' => wp_create_nonce("ajax-login-nonce"),
            'recaptchav3' => isset($options['recaptchav3_enabled']) && $options['recaptchav3_enabled'] ? $options['recaptchav3_site_key'] : '',
            'loadingmessage' => __('Sending user info, please wait...')
        )), "before"); 

    }

    if(has_block("custom-login-reg/custom-lost-pass")){
            wp_enqueue_script(
                'ajax_test',
                MY_PLUGIN_URL . 'js/ajax_lost_pass.js',
                array('jquery'), // Forces WordPress to load jQuery first
                '1.0.0',
                true // Loads in the footer
            );

            //wp_enqueue_style( 'dashicons' );
            //$site_key = defined( 'RECAPTCHAv3_SITE_KEY' ) ? RECAPTCHAv3_SITE_KEY : '';
            //if ( $site_key ) {

            $options = get_option(MSP_OPTION_NAME);
            if(isset($options['recaptchav3_enabled']) && $options['recaptchav3_enabled']) {

                wp_enqueue_script(
                    'google-recaptcha-v3',
                    'https://www.google.com/recaptcha/api.js?render=' . esc_attr( $options['recaptchav3_site_key'] ),
                    array(),
                    null,
                    true
                );
            }

            wp_add_inline_script( 'ajax_test', 'const ajaxLoginObject = ' . wp_json_encode(array( 
                'ajaxurl' => admin_url( 'admin-ajax.php' ),
                'requestnonce' => wp_create_nonce("ajax-lp-request-nonce"),
                'resetnonce' => wp_create_nonce("ajax-lp-reset-nonce"),
                'recaptchav3' => isset($options['recaptchav3_enabled']) && $options['recaptchav3_enabled'] ? $options['recaptchav3_site_key'] : '',
                'loadingmessage' => __('Loading, please wait...')
            )), "before"); 

    }

     if(has_block("user-login-reg/custom-user-reg")){
        wp_enqueue_script(
            'ajax_test',
            MY_PLUGIN_URL . 'js/ajax_user_reg.js',
            array('jquery'), // Forces WordPress to load jQuery first
            '1.0.0',
            true // Loads in the footer
        );

        //wp_enqueue_style( 'dashicons' );
        //$site_key = defined( 'RECAPTCHAv3_SITE_KEY' ) ? RECAPTCHAv3_SITE_KEY : '';
        //if ( $site_key ) {

        $options = get_option(MSP_OPTION_NAME);
        if(isset($options['recaptchav3_enabled']) && $options['recaptchav3_enabled']) {

            wp_enqueue_script(
                'google-recaptcha-v3',
                'https://www.google.com/recaptcha/api.js?render=' . esc_attr( $options['recaptchav3_site_key'] ),
                array(),
                null,
                true
            );
        }

        wp_add_inline_script( 'ajax_test', 'const ajaxLoginObject = ' . wp_json_encode(array( 
            'ajaxurl' => admin_url( 'admin-ajax.php' ),
            'regnonce' => wp_create_nonce("ajax-reg-nonce"),
            'verifynonce' => wp_create_nonce("ajax-verify-nonce"),
            'recaptchav3' => isset($options['recaptchav3_enabled']) && $options['recaptchav3_enabled'] ? $options['recaptchav3_site_key'] : '',
            'loadingmessage' => __('Sending user info, please wait...')
        )), "before"); 

    }

}
add_action('wp_enqueue_scripts', 'my_custom_scripts');

require_once("include/settings_options.php");