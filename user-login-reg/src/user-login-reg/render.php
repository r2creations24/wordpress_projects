<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

 $fontColor = $attributes['fontColor'];
 $formColorOne = $attributes['formColorOne'];
 $formColorTwo = $attributes['formColorTwo'];
 $errorColor = $attributes['errorColor'];

 $style = "--font-color: ".$fontColor."; --form-color-one: ".$formColorOne."; --form-color-two: ".$formColorTwo."; --error-color-two: ".$errorColor.";";

?>
<?php

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'custom-login-reg-login-wrapper' ) );
//$redirect_url       = ! empty( $attributes['redirectUrl'] ) ? esc_url( $attributes['redirectUrl'] ) : home_url();//get_permalink();
$redirect_url       =  $attributes['redirectUrl'];
$lostpassUrl        =  ! empty( $attributes['lostpassUrl'] ) ? $attributes['lostpassUrl'] : "-1";
$button_label       = ! empty( $attributes['buttonLabel'] ) ? sanitize_text_field( $attributes['buttonLabel'] ) : __( 'Log In', 'custom-login-reg' );
?>

<div id="custom-login-reg-login-wrapper" <?php echo $wrapper_attributes; ?><?php echo get_block_wrapper_attributes(array("style" => $style)); ?>>
    <div>
        <?php if ( is_user_logged_in() && ! defined( 'REST_REQUEST' ) ) : ?>
            <?php $current_user = wp_get_current_user(); ?>
            <p>
                <?php printf( esc_html__( 'You are logged in as %s.', 'custom-login-reg' ), '<strong>' . esc_html( $current_user->display_name ) . '</strong>' ); ?>
                <a href="<?php echo esc_url( wp_logout_url( get_permalink() ) ); ?>"><?php esc_html_e( 'Log out', 'custom-login-reg' ); ?></a>
            </p>
            <?php else : ?>
                <div class="custom-login-reg-login-error"></div>
       
            <h2>
                <?php echo $attributes['title']?>
            </h2>
            <div class="title_spacer"></div>
            <?php
            wp_login_form( array(
                'echo'           => true,
                'redirect'       => $redirect_url,
                'label_username' => __( 'Username or Email Address', 'custom-login-reg' ),
                'label_password' => __( 'Password', 'custom-login-reg' ),
                'label_remember' => __( 'Remember Me', 'custom-login-reg' ),
                'label_log_in'   => $button_label,
                'remember'       => true,
            ) );
            ?>
            <p>
                <a href="<?php echo esc_url( get_permalink($lostpassUrl) ); ?>"><?php esc_html_e( 'Forgot Your Password?', 'custom-login-reg' ); ?></a>
            </p>
    </div>
        <script>

            var nameLabel = document.querySelector('#user_login');
            nameLabel.placeholder = 'Username or Email';

            var passLabel = document.querySelector('#user_pass');
            passLabel.placeholder = 'Password';

            var showButton = document.createElement('button');
            showButton.id = "togglePass";
            showButton.innerHTML = '<span class="dashicons dashicons-visibility" aria-hidden="true"></span>';
            document.querySelector('.login-password').append(showButton);

            //------------------- toggle password show/hide
            showButton.addEventListener('click', (e) => {
                e.preventDefault();
                togglePassword(e.currentTarget);
            });

            function togglePassword(element){
                var passConf = document.getElementById("user_pass");
                var isHidden = passConf.type === "password" ? true : false;
                passConf.type = isHidden ? "text" : "password";
                element.firstElementChild.classList.replace(isHidden ? "dashicons-visibility" : "dashicons-hidden", isHidden ? "dashicons-hidden" : "dashicons-visibility");
                //element.textContent = isHidden ? "Hide" : "Show";
            }

            var redirectElem = document.querySelector('input[name="redirect_to"]');
            redirectElem.value = '<?php echo $redirect_url;?>';

            var spinner = document.createElement("p");
            spinner.innerHTML = "<span class='spinner hidden'></span>";
            var submitBtn = document.querySelector('.login-submit');
            submitBtn.before(spinner);

        </script>
    <?php endif; ?>
</div>