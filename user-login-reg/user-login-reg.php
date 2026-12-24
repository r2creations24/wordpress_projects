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

        wp_add_inline_script( 'ajax_test', 'const ajaxLoginObject = ' . wp_json_encode(array( 
            'ajaxurl' => admin_url( 'admin-ajax.php' ),
            'nonce' => wp_create_nonce("ajax-login-nonce"),
            'loadingmessage' => __('Sending user info, please wait...')
        )), "before"); 

        //wp_enqueue_style( 'dashicons' );
    }

    if(has_block("custom-login-reg/custom-lost-pass")){
            wp_enqueue_script(
                'ajax_test',
                MY_PLUGIN_URL . 'js/ajax_lost_pass.js',
                array('jquery'), // Forces WordPress to load jQuery first
                '1.0.0',
                true // Loads in the footer
            );

            wp_add_inline_script( 'ajax_test', 'const ajaxLoginObject = ' . wp_json_encode(array( 
                'ajaxurl' => admin_url( 'admin-ajax.php' ),
                'requestnonce' => wp_create_nonce("ajax-lp-request-nonce"),
                'resetnonce' => wp_create_nonce("ajax-lp-reset-nonce"),
                'loadingmessage' => __('Loading, please wait...')
            )), "before"); 

            //wp_enqueue_style( 'dashicons' );
    }

     if(has_block("user-login-reg/custom-user-reg")){
        wp_enqueue_script(
            'ajax_test',
            MY_PLUGIN_URL . 'js/ajax_user_reg.js',
            array('jquery'), // Forces WordPress to load jQuery first
            '1.0.0',
            true // Loads in the footer
        );

        wp_add_inline_script( 'ajax_test', 'const ajaxLoginObject = ' . wp_json_encode(array( 
            'ajaxurl' => admin_url( 'admin-ajax.php' ),
            'regnonce' => wp_create_nonce("ajax-reg-nonce"),
            'verifynonce' => wp_create_nonce("ajax-verify-nonce"),
            'loadingmessage' => __('Sending user info, please wait...')
        )), "before"); 

        //wp_enqueue_style( 'dashicons' );
    }

}
add_action('wp_enqueue_scripts', 'my_custom_scripts');

define( 'SMTP_HOST', 'mail.server.com' );
define( 'SMTP_AUTH', true );
define( 'SMTP_PORT', 587 ); // Use 587 for TLS or 465 for SSL
define( 'SMTP_SECURE', 'tls' ); // 'tls' or 'ssl'
define( 'SMTP_USERNAME', 'user@server.com' );
define( 'SMTP_PASSWORD', 'password' );
define( 'SMTP_FROM', 'user@server.com' );
define( 'SMTP_FROMNAME', 'Site Name' );

add_action( 'phpmailer_init', 'my_plugin_configure_smtp');
function my_plugin_configure_smtp( $phpmailer ) {
    $options = get_option(MSP_OPTION_NAME);

    if(!$options['alternate_email_enabled']) return;

    $phpmailer->isSMTP();
    $phpmailer->Host       = sanitize_text_field($options['host']);//SMTP_HOST; // External mail server host
    $phpmailer->SMTPAuth   = SMTP_AUTH;
    $phpmailer->Port       = SMTP_PORT;                // 587 for TLS, 465 for SSL
    $phpmailer->Username   = sanitize_text_field($options['from_email']);//SMTP_USERNAME; // SMTP username
    $phpmailer->Password   = wp_unslash($options['email_pass']);//SMTP_PASSWORD;// SMTP password or API key
    $phpmailer->SMTPSecure = SMTP_SECURE;              // 'tls' or 'ssl'

    // Set a valid From address to avoid localhost/invalid address errors
    $phpmailer->setFrom( sanitize_text_field($options['from_email']), sanitize_text_field($options['from_name']) );//SMTP_FROM, SMTP_FROMNAME );
}

add_filter( 'wp_mail_from', 'custom_wp_mail_from' );
function custom_wp_mail_from( $original_email_address ) {
    // Only replace if WordPress is trying to use the default wordpress@localhost
    if ( strpos( $original_email_address, 'wordpress@localhost' ) !== false ) {
        $options = get_option(MSP_OPTION_NAME);
        if(!$options['alternate_email_enabled']) return;
    
        return sanitize_text_field($options['from_email']);//SMTP_FROM; // Must match your SMTP account
    }
    return $original_email_address;
}

add_filter( 'wp_mail_from_name', 'custom_wp_mail_from_name' );
function custom_wp_mail_from_name( $original_email_from ) {
    if ( 'WordPress' === $original_email_from ) {
        $options = get_option(MSP_OPTION_NAME);
        if(!$options['alternate_email_enabled']) return;
    
        return sanitize_text_field($options['from_name']);//SMTP_FROMNAME;
    }
    return $original_email_from;
}

            //wp_enqueue_script('ajax_test');

    /*      wp_localize_script( 'ajax_test', 'ajaxLoginObject', array( 
            'ajaxurl' => admin_url( 'admin-ajax.php' ),
            'nonce' => wp_create_nonce("ajax-login-nonce"),
            'loadingmessage' => __('Sending user info, please wait...')
        )); */

            //wp_enqueue_script('ajax_test');

        /*      wp_localize_script( 'ajax_test', 'ajaxLoginObject', array( 
                'ajaxurl' => admin_url( 'admin-ajax.php' ),
                'nonce' => wp_create_nonce("ajax-login-nonce"),
                'loadingmessage' => __('Sending user info, please wait...')
            )); */

//-------------------------------------------START SETTINGS PAGE

define( 'MSP_OPTION_GROUP', 'msp_settings_group' );
define( 'MSP_PAGE_SLUG', 'msp-settings' );
define( 'MSP_OPTION_NAME', 'msp_options' );

/**
 * 1. Add the page under Settings (or swap to add_menu_page for a top-level menu).
 */
add_action( 'admin_menu', 'msp_add_settings_page' );
function msp_add_settings_page() {
	add_menu_page(
		__( 'My Plugin Settings', 'user-login-reg' ),
		__( 'My Plugin', 'user-login-reg' ),
		'manage_options',
		MSP_PAGE_SLUG,
		'msp_render_settings_page'
	);
}

/**
 * 2. Register settings, section, and fields.
 */
add_action( 'admin_init', 'msp_register_settings' );
function msp_register_settings() {
	register_setting(
		MSP_OPTION_GROUP,
		MSP_OPTION_NAME,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'msp_sanitize_options',
			'default'           => array(
				'host' => '',                
				'from_name' => '',
				'from_email' => '',
                'email_pass' => '',
                'alternate_email_enabled' => 0
			),
		)
	);

	add_settings_section(
		'msp_general_section',
		__( 'Email Settings', 'user-login-reg' ),
		'msp_render_section_description',
		MSP_PAGE_SLUG
	);

    add_settings_field(
		'msp_host',
		__( 'Mail Server', 'user-login-reg' ),
		'msp_render_host_field',
		MSP_PAGE_SLUG,
		'msp_general_section'
	);

    add_settings_field(
		'msp_from_name',
		__( 'From Name', 'user-login-reg' ),
		'msp_render_from_name_field',
		MSP_PAGE_SLUG,
		'msp_general_section'
	);

	add_settings_field(
		'msp_from_email',
		__( 'From Email', 'user-login-reg' ),
		'msp_render_from_email_field',
		MSP_PAGE_SLUG,
		'msp_general_section'
	);

    add_settings_field(
		'msp_email_pass',
		__( 'Email Password', 'user-login-reg' ),
		'msp_render_email_pass_field',
		MSP_PAGE_SLUG,
		'msp_general_section'
	);

 	add_settings_field(
		'msp_alternate_email_enabled',
		__( 'Enable Alternate Email', 'user-login-reg' ),
		'msp_render_alternate_email_enabled_field',
		MSP_PAGE_SLUG,
		'msp_general_section'
	);
}

function msp_sanitize_options( $input ) {
	$input = is_array( $input ) ? $input : array();

	return array(
        'host' => isset( $input['host'] ) ? sanitize_text_field( $input['host'] ) : '',
        'from_name' => isset( $input['from_name'] ) ? sanitize_text_field( $input['from_name'] ) : '',
		'from_email' => isset( $input['from_email'] ) ? sanitize_text_field( $input['from_email'] ) : '',
        'email_pass' => isset( $input['email_pass'] ) ? wp_unslash( $input['email_pass'] ) : '',
        'alternate_email_enabled' => ! empty( $input['alternate_email_enabled'] ) ? 1 : 0,
	);
}

function msp_render_section_description() {
	echo '<p>' . esc_html__( 'Configure your plugin options below.', 'user-login-reg' ) . '</p>';
}

function msp_render_host_field() {
	$options = get_option( MSP_OPTION_NAME, array() );
	$value   = isset( $options['host'] ) ? $options['host'] : '';
    //if(isset($options['alternate_email_enabled']) && $options['alternate_email_enabled'])
	printf(
		'<input type="text" id="msp_host" name="%s[host]" value="%s" class="regular-text" />',
		esc_attr( MSP_OPTION_NAME ),
		esc_attr( $value )
	);
}

function msp_render_from_name_field() {
	$options = get_option( MSP_OPTION_NAME, array() );
	$value   = isset( $options['from_name'] ) ? $options['from_name'] : '';
    //if(isset($options['alternate_email_enabled']) && $options['alternate_email_enabled'])
	printf(
		'<input type="text" id="msp_from_name" name="%s[from_name]" value="%s" class="regular-text" />',
		esc_attr( MSP_OPTION_NAME ),
		esc_attr( $value )
	);
}

function msp_render_from_email_field() {
	$options = get_option( MSP_OPTION_NAME, array() );
	$value   = isset( $options['from_email'] ) ? $options['from_email'] : '';
	printf(
		'<input type="text" id="msp_from_email" name="%s[from_email]" value="%s" class="regular-text" />',
		esc_attr( MSP_OPTION_NAME ),
		esc_attr( $value )
	);
}

function msp_render_email_pass_field() {
	$options = get_option( MSP_OPTION_NAME, array() );
	$value   = isset( $options['email_pass'] ) ? $options['email_pass'] : '';
	printf(
		'<input type="password" id="msp_email_pass" name="%s[email_pass]" value="%s" class="regular-text" />',
		esc_attr( MSP_OPTION_NAME ),
		esc_attr( $value )
	);
}

 function msp_render_alternate_email_enabled_field() {
	$options = get_option( MSP_OPTION_NAME, array() );
	$checked = ! empty( $options['alternate_email_enabled'] ) ? 1 : 0;
	printf(
		'<label><input type="checkbox" id="msp_alternate_email_enabled" name="%s[alternate_email_enabled]" value="1" %s /> %s</label>',
		esc_attr( MSP_OPTION_NAME ),
		checked( 1, $checked, false ),
		esc_html__( 'Turn on this feature', 'user-login-reg' )
	);
}

/**
 * 3. Render the admin page form.
 */
function msp_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
    $nonce = wp_create_nonce( 'my_plugin_save_settings_nonce' );
	?>
    <style>
        .title_spacer {
            border-top: 2px solid var(--wp-admin-theme-color);
            margin: 40px 50% 40px 0          
        }

        #my-plugin-ajax-notice {
            color:#ff8888;
            margin-bottom: 12px;
        }

    </style>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
        <div class="title_spacer"></div>
<!-- 		<form method="post" action="options.php">
			<?php
			settings_fields( MSP_OPTION_GROUP );
			do_settings_sections( MSP_PAGE_SLUG );
			submit_button();
			?>
		</form> -->
            <!-- Container for AJAX success/error notices -->
            <div id="my-plugin-ajax-notice"></div>

            <!-- Form passes ajaxurl and nonce via data attributes -->
            <form id="my-plugin-settings-form" method="post" data-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" data-nonce="<?php echo esc_attr( $nonce ); ?>">
                <?php
                do_settings_sections( MSP_PAGE_SLUG );
                submit_button( 'Save Settings', 'primary', 'submit', true, array( 'id' => 'my-plugin-submit-btn' ) );
                ?>
                <span class="spinner" id="my-plugin-spinner" style="float: none; margin-top: 4px;"></span>
            </form>
	</div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('my-plugin-settings-form');
            const noticeBox = document.getElementById('my-plugin-ajax-notice');
            const submitBtn = document.getElementById('my-plugin-submit-btn');
            const spinner = document.getElementById('my-plugin-spinner');

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                showSpinner();

                const formData = new FormData(form);
                formData.append('action', 'my_plugin_save_settings');
                formData.append('security', form.dataset.nonce);

                fetch(form.dataset.ajaxUrl, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json().then(result => ({ response, result })))
                .then(({ response, result }) => {
                    const noticeType = result.success ? 'notice-success' : 'notice-error';
                    if(response.status === 200){
                        const message = result.data && result.data.message ? result.data.message : 'An error occurred.';
                        removeSpinner(noticeType, message);
                    }
                })
                .catch(() => {
                    removeSpinner("notice-error", "Network error while saving settings.");
                })
                .finally(() => {
                    /* submitBtn.disabled = false;
                    spinner.classList.remove('is-active'); */
                });
            });

            function showSpinner(){
                submitBtn.disabled = true;
                spinner.classList.add('is-active');
                noticeBox.innerHTML = '';
            }

            function removeSpinner(noticeType, str){
                submitBtn.disabled = false;
                spinner.classList.remove('is-active');
                if(str != null) noticeBox.innerHTML = `
                        <div class="notice ${noticeType} is-dismissible">
                                <p><strong>${str}</strong></p>
                            </div>
                    `;
            }
        });

    </script>        
	<?php
}

add_action( 'wp_ajax_my_plugin_save_settings', 'my_plugin_ajax_save_handler' );
function my_plugin_ajax_save_handler() {
    // Verify nonce
    check_ajax_referer( 'my_plugin_save_settings_nonce', 'security' );

    // Verify user capability
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( array( 'message' => 'Unauthorized access.' ), 403 );
    }

    // Grab submitted array (will be empty if all checkboxes were unchecked)
    $raw_options = isset( $_POST[MSP_OPTION_NAME] ) && is_array( $_POST[MSP_OPTION_NAME] )
        ? wp_unslash( $_POST[MSP_OPTION_NAME] )
        : array();

    // Sanitize inputs
    $sanitized = array(
        'host'        => isset( $raw_options['host'] ) ? sanitize_text_field( $raw_options['host'] ) : '',        
        'from_name'        => isset( $raw_options['from_name'] ) ? sanitize_text_field( $raw_options['from_name'] ) : '',
        'from_email'        => isset( $raw_options['from_email'] ) ? sanitize_text_field( $raw_options['from_email'] ) : '',
        'email_pass'        => isset( $raw_options['email_pass'] ) ? wp_unslash( $raw_options['email_pass'] ) : '',
        'alternate_email_enabled' => isset( $raw_options['alternate_email_enabled'] ) ? 1 : 0,
    );

    $new_options = get_option(MSP_OPTION_NAME);

    if($sanitized === $new_options || maybe_serialize($sanitized) === maybe_serialize($new_options)){
        wp_send_json_success( array( 'message' => 'No changes were made.') );
    }

    // Save to wp_options
    $action = update_option( MSP_OPTION_NAME, $sanitized );

    if($action){
        wp_send_json_success( array( 'message' => 'Settings saved successfully.' ) );
    } else {
        wp_send_json_error( array( 'message' => 'Problem ocurred saving settings.' ) );
    }


}
//-------------------------------------------END SETTINGS PAGE   