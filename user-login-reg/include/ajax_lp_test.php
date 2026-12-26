<?php

// Enable the user with no privileges to run handle_ajax_lp_request() in AJAX
add_action( 'wp_ajax_nopriv_custom_ajax_lp_test', 'handle_ajax_lp_request' );

// Enable the user with no privileges to run handle_ajax_lp_reset() in AJAX
add_action( 'wp_ajax_nopriv_custom_ajax_lp_reset_test', 'handle_ajax_lp_reset' );

// user password reset form -- password and password confirm form
function handle_ajax_lp_reset(){

    // check nonce, this is what is created via user-login-reg.php in home folder under wp_add_inline_script
    check_ajax_referer( 'ajax-lp-reset-nonce', 'security' );
    
    processReCaptcha('lp_reset');
    
    $key   = isset( $_POST['key'] ) ? sanitize_text_field( wp_unslash( $_POST['key'] ) ) : '';
    $login = isset( $_POST['login'] ) ? sanitize_text_field( wp_unslash( $_POST['login'] ) ) : '';

    $pass1   = isset( $_POST['pass1'] ) ? wp_unslash( $_POST['pass1'] ) : '';
    $pass2 = isset( $_POST['pass2'] ) ? wp_unslash( $_POST['pass2'] ) : '';

    if ( empty( $pass1 ) || $pass1 !== $pass2 ) {
        wp_send_json( array( 'success' => false, 'message' => __( 'Passwords do not match.', 'custom-lost-pass' ) ) );
    }

    if(empty($key) || empty($login)){
        wp_send_json( array( 'success' => false, 'message' => __( 'Invalid form data.', 'custom-lost-pass' ) ) );
    }

    $user = check_password_reset_key( $key, $login );

    if ( is_wp_error( $user ) ) {
        wp_send_json( array( 'success' => false, 'message' => __( 'Invalid or expired reset key.', 'custom-lost-pass' ) ) );
    }

    $post_id = isset($_POST['post_id']) ? absint($_POST['post_id']) : 0;

    if ( $post_id <= 0 ) {
        wp_send_json( array( 'success' => false, 'message' => __( 'Invalid form data.', 'custom-lost-pass' ) ) );
	}
    
    reset_password_send_confirmation_email($post_id, $user, $pass1);

    validate_reset($user, $pass1);

    die();

}

function validate_reset($user, $pass1){
    // Re-fetch the user to get the updated password hash from the database
    $updated_user = get_user_by( 'id', $user->ID );

    if ( $updated_user && wp_check_password( $pass1, $updated_user->user_pass, $user->ID ) ) {
        //used to get the proper link / slug the form is in ---------added so this can be dynamically used without user intervention
        $slug = get_page_slug_with_block( 'custom-login-reg/user-login-reg' );
        wp_send_json( array( 'success' => true, 'message' => __( 'Password updated.', 'custom-lost-pass' ), 'redirect' => home_url() . '/' . $slug . '/') );
    } else {
        wp_send_json( array( 'success' => false, 'message' => __( 'Password could not be updated.', 'custom-lost-pass' ) ) );
    }
}

function reset_password_send_confirmation_email($post_id, $user, $pass1){
    $post    = get_post($post_id);

    // Parse all blocks in the post content
    $blocks         = parse_blocks($post->post_content);
    $confirm_message = '';

    // retrieve attribute creating in block editor
    $confirmMessage = find_my_block_message($blocks, 'custom-login-reg/custom-lost-pass', 'confirmMessage');

    $custom_password_updated = function ( $user, $new_pass ) use ( $confirmMessage ) {
        $site_name = wp_specialchars_decode( get_option( 'blogname' ), ENT_QUOTES );
        $subject   = sprintf( '[%s] Password Changed', $site_name );
        $message   = sprintf(
            "Hi %s,\n\nYour password on %s was just changed.\n\r\n\r\n%s\r\n\r\n\n\nIf you didn't request this, please contact site administrator immediately.",
            $user->user_login,
            home_url(),
            $confirmMessage
        );

        wp_mail( $user->user_email, $subject, $message );
    };

    add_filter( 'after_password_reset', $custom_password_updated, 10, 2 );

    reset_password( $user, $pass1 );

    remove_filter( 'after_password_reset', $custom_password_updated, 10 ); 

}

function get_page_slug_with_block( $block_name ) {
    $query = new WP_Query( [
        'post_type'      => 'page',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        's'              => 'wp:' . $block_name, // Filters SQL LIKE '%wp:namespace/block%'
    ] );

    if ( $query->have_posts() ) {
        foreach ( $query->posts as $page ) {
            if ( has_block( $block_name, $page ) ) {
                return $page->post_name; // Returns the slug
            }
        }
    }

    return ''; // Not found
}

// user request form -- username / email form
function handle_ajax_lp_request(){

    // check nonce, this is what is created via user-login-reg.php in home folder under wp_add_inline_script
    check_ajax_referer( 'ajax-lp-request-nonce', 'security' );

    processReCaptcha('lp_request');

    if(is_user_logged_in()) die();

    if(!isset($_POST['user'])) die();

    $post_id = isset($_POST['post_id']) ? absint($_POST['post_id']) : 0;

    if ( $post_id <= 0 ) {
        wp_send_json( array( 'success' => false, 'message' => __( 'Invalid form data.', 'custom-lost-pass' ) ) );
	}

    $post    = get_post($post_id);

    // Parse all blocks in the post content
    $blocks         = parse_blocks($post->post_content);
    $email_message = '';

    // retrieve attribute creating in block editor
    $email_message = find_my_block_message($blocks, 'custom-login-reg/custom-lost-pass', 'emailMessage');

    $slug_name = $post->post_name;

    $result = create_custom_email_message_and_send($slug_name, $email_message);

	if ( is_wp_error( $result ) ) {
        wp_send_json( array( 'success' => false, 'message' => $result->get_error_message() ) );
	}

    wp_send_json( array( 'success' => true, 'message' => __( 'Check your email for the confirmation link.', 'custom-lost-pass' ) ) );

    die();
}

function create_custom_email_message_and_send($slug_name, $email_message){

    $custom_message_filter = function ( $message, $key, $user_login, $user_data ) use ( $slug_name, $email_message ) {
        $reset_url = add_query_arg(
            array(
                'action' => 'rp',
                'key'    => $key,
                'login'  => rawurlencode( $user_login ),
            ),
            home_url( '/' . $slug_name . '/' )
        );

        $site_name = wp_specialchars_decode( get_option( 'blogname' ), ENT_QUOTES );

        $message  = __( 'Someone has requested a password reset for the following account:' ) . "\r\n\r\n";
        $message .= sprintf( __( 'Site Name: %s' ), $site_name ) . "\r\n\r\n";
        $message .= sprintf( __( 'Username: %s' ), $user_login ) . "\r\n\r\n";

        if ($email_message !== '') {
            $message .= sprintf( __( '%s' ), $email_message ) . "\r\n\r\n";
        }
        $message .= __( 'If this was a mistake, ignore this email and nothing will happen.' ) . "\r\n\r\n";
        $message .= __( 'To reset your password, visit the following address:' ) . "\r\n\r\n";
        $message .= esc_url_raw( $reset_url ) . "\r\n";

        return $message;
    };

    $user = $_POST['user'];
    if(isset($_POST['user']) && str_contains($_POST['user'], "@")){
        //email
        $user = isset( $_POST['user'] ) ? sanitize_email( wp_unslash( $_POST['user'] ) ) : '';
    } else {
        //username
        $user = isset( $_POST['user'] ) ? sanitize_user( wp_unslash( $_POST['user'] ) ) : '';
    }

    // Hook the filter, trigger retrieve_password(), and unhook immediately after user found
    add_filter( 'retrieve_password_message', $custom_message_filter, 10, 4 );
    $result = retrieve_password( $user );
    remove_filter( 'retrieve_password_message', $custom_message_filter, 10 );

    return $result;
}

/**
 * Recursively searches blocks (including nested/inner blocks) for your block's attribute.
 */
function find_my_block_message($blocks, $target_block_name, $attributeName) {
    foreach ($blocks as $block) {
        if ($block['blockName'] === $target_block_name) {
            return $block['attrs'][ $attributeName] ?? '';
        }

        // Check inside Group, Columns, or other container blocks
        if (!empty($block['innerBlocks'])) {
            $found = find_my_block_message($block['innerBlocks'], $target_block_name,  $attributeName);
            if ($found !== '') {
                return $found;
            }
        }
    }
    return '';
}

function processReCaptcha($action){
    $options = get_option(MSP_OPTION_NAME);
    if(!isset($options['recaptchav3_enabled']) && !$options['recaptchav3_enabled']) wp_send_json( array( 'message' => 'reCAPTCHA not enabled.' ) );

    $token      = isset( $_POST['recaptcha_token'] ) ? sanitize_text_field( wp_unslash( $_POST['recaptcha_token'] ) ) : '';
    $secret_key = $options['recaptchav3_secret_key'];


    if ( empty( $token ) ) {
        wp_send_json( array( 'message' => 'reCAPTCHA token missing.' ) );
    }

    // Verify token with Google
    $verify = wp_remote_post( 'https://www.google.com/recaptcha/api/siteverify', array(
        'body' => array(
            'secret'   => $secret_key,
            'response' => $token,
            'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
        ),
    ) );

    if ( is_wp_error( $verify ) ) {
        wp_send_json( array( 'message' => 'Could not connect to reCAPTCHA server.' ) );
    }

    $result = json_decode( wp_remote_retrieve_body( $verify ), true );

    // Check success, action name, and bot score threshold
    if ( empty( $result['success'] ) || ( $result['action'] ?? '' ) !== $action || ( $result['score'] ?? 0 ) < 0.5 ) {
        wp_send_json( array( 'message' => 'Security check failed. Please try again.' ) );
    }
}

?>