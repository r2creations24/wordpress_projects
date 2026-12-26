<?php
// Enable the user with no privileges to run ajax_login() in AJAX
add_action( 'wp_ajax_nopriv_custom_ajax_test', 'handle_ajax_login' );


function handle_ajax_login(){

    check_ajax_referer( 'ajax-login-nonce', 'security' );
    
    processReCaptcha('login');

    $transient_key = custom_get_login_transient_key();

    validateLoginAttempts($transient_key);    

    $user = $_POST['user'];
    if(isset($_POST['user']) && str_contains($_POST['user'], "@")){
        //email
        $user = isset( $_POST['user'] ) ? sanitize_email( wp_unslash( $_POST['user'] ) ) : '';
    } else {
        //username
        $user = isset( $_POST['user'] ) ? sanitize_user( wp_unslash( $_POST['user'] ) ) : '';
    }

    $pwd = isset( $_POST['pwd'] ) ? wp_unslash( $_POST['pwd'] ) : '';

    $remember = isset( $_POST['remember'] ) ? $_POST['remember'] : false;

    $info = array(
        'user_login' => $user, 
        'user_password' => $pwd, 
        'remember' => $remember
        );

/*     $info = array();
    $info['user_login'] = $user;
    $info['user_password'] = $pwd;
    $info['remember'] = $remember; */

    //echo json_encode($info); 
    //exit;

    
    $user_signon = wp_signon( $info, is_ssl() );
    if ( !is_wp_error($user_signon) ){
        wp_set_current_user($user_signon->ID);
        wp_set_auth_cookie($user_signon->ID);

        //$transient_key = custom_get_login_transient_key();
        deleteTransientKey($transient_key);

        $redirectUrl = isset( $_POST['redirectUrl'] ) && $_POST['redirectUrl'] == 1 ? get_dashboard_url() : home_url();
        wp_send_json(array('success' => true, 'lockout'=>false, 'loggedin'=>true, 'message'=>__('Login successful, redirecting...'), 'redirectUrl'=> $redirectUrl));
    } else {
        //$transient_key = custom_get_login_transient_key();
        updateTransientAttempt($transient_key);

        wp_send_json(array('success' => false, 'lockout'=>false, 'loggedin'=>false, 'message'=>__('Login failed...'))); 
    }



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

function validateLoginAttempts($transient_key){
    $max_attempts = 5;
    $attempts     = (int) get_transient( $transient_key );
 
    if ( $attempts >= $max_attempts ) {
        $max_attempts = 5;
        $attempts     = (int) get_transient( $transient_key );

        if ( $attempts >= $max_attempts ) {
            wp_send_json(array('success' => false, 'lockout'=>true, 'loggedin'=>false, 'message'=>__('Lockout attempts reached...'))); 
    
        }
    }
}

function updateTransientAttempt($transient_key){
    $lockout_duration = 15 * MINUTE_IN_SECONDS;
    $attempts         = (int) get_transient( $transient_key );

    set_transient( $transient_key, $attempts + 1, $lockout_duration );
}

function deleteTransientKey($transient_key){
    if ( $transient_key ) delete_transient( $transient_key );
}

/**
 * Generate a safe, hashed transient key per IP address.
 */
function custom_get_login_transient_key() {
    $ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
    if ( ! filter_var( $ip, FILTER_VALIDATE_IP ) ) {
        return false;
    }
    return 'login_attempts_' . hash_hmac( 'sha256', $ip, wp_salt( 'auth' ) );
}

/* function ajax_login(){

   // check_ajax_referer( 'ajax-login-nonce', 'security' );

    echo json_encode("Testing from ajax php function!"); 
    exit;

} */
/*
     $response = [
    'success' => true,
    'message' => 'Action completed successfully!'
];

echo json_encode($response); 

exit;

*/

/*     // First check the nonce, if it fails the function will break
    check_ajax_referer( 'ajax-login-nonce', 'security' );

    // Nonce is checked, get the POST data and sign user on

    echo json_encode($_POST['user']); 

    exit;

    $info = array();
    $info['user'] = $_POST['user'];
    $info['pwd'] = $_POST['pwd'];
    $info['rememberme'] = $_POST['rememberme'];

    $user_signon = wp_signon( $info, false );
    if ( !is_wp_error($user_signon) ){
        wp_set_current_user($user_signon->ID);
        wp_set_auth_cookie($user_signon->ID);
        echo json_encode(array('loggedin'=>true, 'message'=>__('Login successful, redirecting...')));
    }

    die(); */

?>