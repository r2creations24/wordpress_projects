<?php

/*
define( 'SMTP_HOST', 'mail.server.com' );
define( 'SMTP_AUTH', true );
define( 'SMTP_PORT', 587 ); // Use 587 for TLS or 465 for SSL
define( 'SMTP_SECURE', 'tls' ); // 'tls' or 'ssl'
define( 'SMTP_USERNAME', 'user@server.com' );
define( 'SMTP_PASSWORD', 'password' );
define( 'SMTP_FROM', 'user@server.com' );
define( 'SMTP_FROMNAME', 'Site Name' );
*/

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
define( 'MSP_RECAPTCHA_GROUP', 'msp_recaptcha_group' );
define( 'MSP_PAGE_SLUG', 'user-login-reg-settings' );
define( 'MSP_OPTION_NAME', 'msp_options' );

/**
 * 1. Add the page under Settings (or swap to add_menu_page for a top-level menu).
 */
add_action( 'admin_menu', 'msp_add_settings_page' );
function msp_add_settings_page() {
/*     $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 10 10"><path fill="black" d="M2,2 L8,2 L2,5 L8,5 L2,8 L8,8"/></svg>';
    $icon_uri = 'data:image/svg+xml;base64,' . base64_encode( $svg ); */

	add_menu_page(
		__( 'User Login Registration', 'user-login-reg' ),
		__( 'User Login Reg', 'user-login-reg' ),
		'manage_options',
		MSP_PAGE_SLUG,
		'msp_render_settings_page',
        'dashicons-admin-settings'//$icon_uri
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
                'alternate_email_enabled' => 0,
				'host' => '',                
				'from_name' => '',
				'from_email' => '',
                'email_pass' => '',
                'recaptchav3_enabled' => 0,
                'recaptchav3_site_key' => '',
                'recaptchav3_secret_key' => ''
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
		'msp_alternate_email_enabled',
		__( 'Enable Alternate Email', 'user-login-reg' ),
		'msp_render_alternate_email_enabled_field',
		MSP_PAGE_SLUG,
		'msp_general_section'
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

    add_settings_section(
		'msp_recaptcha_section',
		__( 'ReCaptcha v3 Settings', 'user-login-reg' ),
		'msp_render_recaptcha_description',
		MSP_PAGE_SLUG
	);

 	add_settings_field(
		'msp_recaptchav3_enabled',
		__( 'Enable Google ReCaptcha v3', 'user-login-reg' ),
		'msp_render_recaptchav3_enabled_field',
		MSP_PAGE_SLUG,
		'msp_recaptcha_section'
	);    

    add_settings_field(
		'msp_recaptchav3_site_key',
		__( 'Google ReCaptcha v3 Site Key', 'user-login-reg' ),
		'msp_render_recaptchav3_site_key_field',
		MSP_PAGE_SLUG,
		'msp_recaptcha_section'
	);

    add_settings_field(
		'msp_recaptchav3_secret_key',
		__( 'Google ReCaptcha v3 Secret Key', 'user-login-reg' ),
		'msp_render_recaptchav3_secret_key_field',
		MSP_PAGE_SLUG,
		'msp_recaptcha_section'
	);

    register_setting(
		MSP_RECAPTCHA_GROUP,
		MSP_OPTION_NAME,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'msp_sanitize_options',
			'default'           => array(
                'recaptchav3_enabled' => 0,
                'recaptchav3_site_key' => '',
                'recaptchav3_secret_key' => ''
			),
		)
	);

    add_settings_section(
		'msp_recaptcha_section',
		__( 'ReCaptcha v3 Settings', 'user-login-reg' ),
		'msp_render_recaptcha_description',
		MSP_PAGE_SLUG
	);

 	add_settings_field(
		'msp_recaptchav3_enabled',
		__( 'Enable Google ReCaptcha v3', 'user-login-reg' ),
		'msp_render_recaptchav3_enabled_field',
		MSP_PAGE_SLUG,
		'msp_recaptcha_section'
	);    

    add_settings_field(
		'msp_recaptchav3_site_key',
		__( 'Google ReCaptcha v3 Site Key', 'user-login-reg' ),
		'msp_render_recaptchav3_site_key_field',
		MSP_PAGE_SLUG,
		'msp_recaptcha_section'
	);

    add_settings_field(
		'msp_recaptchav3_secret_key',
		__( 'Google ReCaptcha v3 Secret Key', 'user-login-reg' ),
		'msp_render_recaptchav3_secret_key_field',
		MSP_PAGE_SLUG,
		'msp_recaptcha_section'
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
        'recaptchav3_enabled' => ! empty( $input['recaptchav3_enabled'] ) ? 1 : 0,
        'recaptchav3_site_key' => isset( $input['recaptchav3_site_key'] ) ? sanitize_text_field( $input['recaptchav3_site_key'] ) : '',
        'recaptchav3_secret_key' => isset( $input['recaptchav3_secret_key'] ) ? sanitize_text_field( $input['recaptchav3_secret_key'] ) : '',
	);
}

function msp_render_section_description() {
	echo '<p>' . esc_html__( 'Configure your plugin options below.', 'user-login-reg' ) . '</p>';
}

function msp_render_recaptcha_description() {
	echo '<p>' . esc_html__( 'Configure your Google ReCaptcha v3 options below.', 'user-login-reg' ) . '</p>';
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

function msp_render_host_field() {
	$options = get_option( MSP_OPTION_NAME, array() );
	$value   = isset( $options['host'] ) ? $options['host'] : '';
	printf(
		'<input type="text" id="msp_host" name="%s[host]" value="%s" class="regular-text" />',
		esc_attr( MSP_OPTION_NAME ),
		esc_attr( $value )
	);
}

function msp_render_from_name_field() {
	$options = get_option( MSP_OPTION_NAME, array() );
	$value   = isset( $options['from_name'] ) ? $options['from_name'] : '';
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

 function msp_render_recaptchav3_enabled_field() {
	$options = get_option( MSP_OPTION_NAME, array() );
	$checked = ! empty( $options['recaptchav3_enabled'] ) ? 1 : 0;
	printf(
		'<label><input type="checkbox" id="msp_recaptchav3_enabled" name="%s[recaptchav3_enabled]" value="1" %s /> %s</label>',
		esc_attr( MSP_OPTION_NAME ),
		checked( 1, $checked, false ),
		esc_html__( 'Turn on this feature', 'user-login-reg' )
	);
}

function msp_render_recaptchav3_site_key_field() {
	$options = get_option( MSP_OPTION_NAME, array() );
	$value   = isset( $options['recaptchav3_site_key'] ) ? $options['recaptchav3_site_key'] : '';
	printf(
		'<input type="text" id="msp_recaptchav3_site_key" name="%s[recaptchav3_site_key]" value="%s" class="regular-text" />',
		esc_attr( MSP_OPTION_NAME ),
		esc_attr( $value )
	);
}

function msp_render_recaptchav3_secret_key_field() {
	$options = get_option( MSP_OPTION_NAME, array() );
	$value   = isset( $options['recaptchav3_secret_key'] ) ? $options['recaptchav3_secret_key'] : '';
	printf(
		'<input type="text" id="msp_recaptchav3_secret_key" name="%s[recaptchav3_secret_key]" value="%s" class="regular-text" />',
		esc_attr( MSP_OPTION_NAME ),
		esc_attr( $value )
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
        'recaptchav3_enabled' => isset( $raw_options['recaptchav3_enabled'] ) ? 1 : 0,
        'recaptchav3_site_key'        => isset( $raw_options['recaptchav3_site_key'] ) ? sanitize_text_field( $raw_options['recaptchav3_site_key'] ) : '',
        'recaptchav3_secret_key'        => isset( $raw_options['recaptchav3_secret_key'] ) ? sanitize_text_field( $raw_options['recaptchav3_secret_key'] ) : '',
    );

    $new_options = get_option(MSP_OPTION_NAME);

    if($sanitized === $new_options || maybe_serialize($sanitized) === maybe_serialize($new_options)){
        wp_send_json_success( array( 'message' => 'No changes were made.') );
    }

    // Save to wp_options
    $action = update_option( MSP_OPTION_NAME, $sanitized );

/*  $subject = __( 'Testing Plugin Settings', 'user-login-reg' );

    $message = __( 'Testing new settings page options.', 'user-login-reg');

    wp_mail( "", $subject, $message );

  */
    if($action){
        wp_send_json_success( array( 'message' => 'Settings saved successfully.' ) );
    } else {
        wp_send_json_error( array( 'message' => 'Problem ocurred saving settings.' ) );
    }


}
//-------------------------------------------END SETTINGS PAGE   
?>