<?php

// Enable the user with no privileges to run handle_ajax_user_reg() in AJAX
add_action( 'wp_ajax_nopriv_custom_ajax_user_reg', 'handle_ajax_user_reg' );

// Enable the user with no privileges to run handle_ajax_user_reg() in AJAX
add_action( 'wp_ajax_nopriv_custom_ajax_user_reg_verif', 'handle_ajax_user_reg_verif' );

//handle user verification
function handle_ajax_user_reg_verif(){

    check_ajax_referer( 'ajax-verify-nonce', 'security' );

    processReCaptcha("verify_reg");

    $transient_key = custom_get_reg_transient_key();

    validateRegAttempts($transient_key); 

    if(empty($_POST['verify_reg'])){
         wp_send_json( array( 'success' => false, 'message' => __('Invalid Verify Key', 'custom-user-reg' ) ) );
    }

    $token        = sanitize_text_field( wp_unslash( $_POST['verify_reg'] ) );
    $pending_data = get_transient( 'pending_reg_' . $token );

    //expired or invalid
    if($pending_data === false){
        wp_send_json( array( 'success' => false, 'message' => __('No Data', 'custom-user-reg' ) ) );
    }

    if(username_exists($pending_data['username']) || email_exists($pending_data['email'])){
        wp_send_json( array( 'success' => false, 'message' => __('Invalid User Data', 'custom-user-reg' ) ) );
    }

    $temp_pass = wp_generate_password( 24 );

    $user_id = create_new_user($pending_data['username'], $pending_data['email'], $temp_pass);

    if(is_wp_error($user_id)){
        wp_send_json( array( 'success' => false, 'message' => __('Error creating account...', 'custom-user-reg' ) ) );
    }

    // Apply the pre-hashed password directly so we never stored plain text
    global $wpdb;
    $wpdb->update(
        $wpdb->users,
        array( 'user_pass' => $pending_data['password'] ),
        array( 'ID' => $user_id )
    );

    clean_user_cache( $user_id );

    delete_transient( 'pending_reg_' . $token );

    wp_set_current_user( $user_id );
    wp_set_auth_cookie( $user_id ); 
    
    updateTransientAttempt($transient_key);
    //deleteTransientKey($transient_key);

    wp_send_json( array( 'success' => true, 'loggedin' => true, 'redirect' => home_url(), 'message' => __('User creating. Logging in...', 'custom-user-reg' ) ) );
}

// initial user registration
function handle_ajax_user_reg(){

    // check nonce, this is what is created via user-login-reg.php in home folder under wp_add_inline_script
    check_ajax_referer( 'ajax-reg-nonce', 'security' );

    processReCaptcha("reg");

    $transient_key = custom_get_reg_transient_key();
    validateRegAttempts($transient_key); 

    $username = isset( $_POST['user'] ) ? sanitize_user( wp_unslash( $_POST['user'] ) ) : '';
    $email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';

    $pass1   = isset( $_POST['pass1'] ) ? wp_unslash( $_POST['pass1'] ) : '';
    $pass2 = isset( $_POST['pass2'] ) ? wp_unslash( $_POST['pass2'] ) : '';

    if ( empty( $pass1 ) || $pass1 !== $pass2 ) {
        wp_send_json( array( 'success' => false, 'message' => __( 'Passwords do not match.', 'custom-user-reg' ) ) );
    }

    if(username_exists($username) || email_exists($email)){
         wp_send_json( array( 'success' => false, 'message' => __( 'An account with that username or email already exists.', 'custom-user-reg' ) ) );
    }

     $post_id = isset($_POST['post_id']) ? absint($_POST['post_id']) : 0;

    if ( $post_id <= 0 ) {
        wp_send_json( array( 'success' => false, 'message' => __( 'Invalid form data.', 'custom-user-reg' ) ) );
	}

    $post = get_post($post_id);

    $slug_name = $post->post_name;

    createTokenSendVerificationEmail($slug_name, $username, $email, $pass1);
    
    //wp_send_json( array( 'success' => true, 'message' => __('Testing...', 'custom-user-reg' ) ) );
    
}

 function createTokenSendVerificationEmail($slug_name, $username, $email, $password){
        // Generate a secure random token
    $token = wp_generate_password( 32, false );

    // Hash the password now so plain-text passwords are never stored in the database
    $pending_data = array(
        'username' => $username,
        'email'    => $email,
        'password' => wp_hash_password( $password ),
    );

    // Store pending registration for 24 hours (DAY_IN_SECONDS)
    set_transient( 'pending_reg_' . $token, $pending_data, DAY_IN_SECONDS );

    // Build verification URL (points to your custom login/register page)
    $verify_url = add_query_arg(
        array(
            'verify_reg' => $token,
        ),
        home_url( '/' . $slug_name . '/' )
    );

    $subject = __( 'Verify your email address to complete registration', 'custom-user-reg' );

    $message = __( 'Click the link below to verify your email and create your account:') . "\r\n\r\n";
    $message .= esc_url_raw( $verify_url ) . "\r\n\r\n";
    $message .= __( "This link expires in 24 hours.", 'custom-user-reg' );

    $sent = wp_mail( $email, $subject, $message );

    if ( ! $sent ) {
        delete_transient( 'pending_reg_' . $token );
        wp_send_json( array(
            'success' => false,'message' => __( 'Failed to send verification email. Please try again.', 'custom-user-reg' ) ) );
    }

    wp_send_json( array(
        'success' => true,
        'message' => sprintf( __('Please check your email and click the confirmation link to finish creating your account.', 'custom-user-reg') ) ) );

/*     wp_send_json( array(
        'success' => true,
        'message' => sprintf( __('Please check your email and click the confirmation link to finish creating your account. %s', 'custom-user-reg'), esc_url_raw( $verify_url ) ),
    ) ); */
}

 function create_new_user($username, $email, $password){
    $user_id = wp_insert_user( array(
        'user_login' => $username,
        'user_email' => $email,
        'user_pass'  => $password,
        'role'       => 'subscriber',
    ) );
    return $user_id;
}

function validateRegAttempts($transient_key){
    $max_attempts = 1;
    $attempts     = (int) get_transient( $transient_key );
    if ( $attempts > $max_attempts ) {
        $max_attempts = 1;
        $attempts     = (int) get_transient( $transient_key );

        if ( $attempts >= $max_attempts ) {
            wp_send_json( array(
            'success' => false,'message' => __( 'Lockout attempts reached...', 'custom-user-reg' ) ) );
            //wp_json_encode(array('lockout'=>true, 'loggedin'=>false, 'message'=>__('Lockout attempts reached...'))); 
        }
    }
}

function updateTransientAttempt($transient_key){
    $lockout_duration = DAY_IN_SECONDS;
    $attempts         = (int) get_transient( $transient_key );

    set_transient( $transient_key, $attempts + 1, $lockout_duration );
}

function deleteTransientKey($transient_key){
    if ( $transient_key ) delete_transient( $transient_key );
}

/**
 * Generate a safe, hashed transient key per IP address.
 */
function custom_get_reg_transient_key() {
    $ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
    if ( ! filter_var( $ip, FILTER_VALIDATE_IP ) ) {
        return false;
    }
    return 'reg_attempts_' . hash_hmac( 'sha256', $ip, wp_salt( 'auth' ) );
}

function processReCaptcha($action){
    $options = get_option(MSP_OPTION_NAME);
    if(!isset($options['recaptchav3_enabled']) || !$options['recaptchav3_enabled']) return;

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