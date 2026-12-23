<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* if ( ! empty( $attributes['isEditor'] )) {
    $showAsPassReset = $attributes['showAsPassReset'];
} else {
    if(is_user_logged_in() && !is_admin()){
        wp_safe_redirect( home_url() );
        exit;
    }
    $showAsPassReset = !empty($_GET);
} */
 //$showAsPassReset = $attributes['showAsPassReset'];


//------------------- redirect home if user logged in or if admin logged into editor
    if(is_user_logged_in() && !is_admin()){
        $is_editor = ( defined( 'REST_REQUEST' ) && REST_REQUEST );    
        if(empty($is_editor)) {
            wp_safe_redirect( home_url() );
            exit;
        }
    } else {
        $showAsPassReset = !empty($_GET);
    }
//------------------- 

 $fontColor = $attributes['fontColor'];
 $formColorOne = $attributes['formColorOne'];
 $formColorTwo = $attributes['formColorTwo'];
 $errorColor = $attributes['errorColor'];

 $style = "--font-color: ".$fontColor."; --form-color-one: ".$formColorOne."; --form-color-two: ".$formColorTwo."; --error-color-two: ".$errorColor.";";

?>
<?php

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'custom-login-reg-login-wrapper' ) );
$button_label       = ! empty( $attributes['buttonLabel'] ) ? sanitize_text_field( $attributes['buttonLabel'] ) : __( 'Log In', 'custom-login-reg' );
?>

<div id="custom-login-reg-login-wrapper" <?php echo $wrapper_attributes; ?><?php echo get_block_wrapper_attributes(array("style" => $style)); ?>>
<?php if(!$showAsPassReset) : //------------------- determine which form to display ?>
    <div>
            <div class="custom-login-reg-login-error"></div>
       
            <h2>
                <?php echo $attributes['emailTitle']; ?>
            </h2>
            <div class="title_spacer"></div>
                <form name="lostpassform" data-post-id="<?php echo get_the_ID(); ?>" id="loginform" method="post">
                    <p class="login-username">
                        <label for="user_login">Username or Email Address</label>
                        <input type="text" name="log" id="user_login" autocomplete="username" class="input" value="" size="20" placeholder="Username or Email">
                    </p>
                    <p>
                         <span class="spinner hidden"></span>
                    </p>
                    <p class="login-submit">
                        <input type="submit" name="wp-submit" id="wp-submit" class="button button-primary" value="<?php echo $button_label;?>">
                    </p>
                </form>
    </div>
    <?php else : ?>
         <?php 
            if(empty($_GET['action'])){ wp_redirect(home_url()); }
        ?>
    <div>
            <div class="custom-login-reg-login-error"></div>
            <h2>
                <?php echo $attributes['passTitle']; ?>
            </h2>
            <div class="title_spacer"></div>
                <div>
                    <span id="pass_length" class="status-text-error">Password length greater than 9 characters</span><br />
                    <span id="pass_match" class="status-text-error">Passwords Match</span><br />
                    <span id="pass_num" class="status-text-error">At least one number</span><br />
                    <span id="pass_spec" class="status-text-error">At least one special character</span><br />
                </div>
                <form name="lostpassform" data-post-id="<?php echo get_the_ID(); ?>" id="loginform" method="post">
                    <p class="login-password">
				        <label for="user_pass">Password</label>
				        <input type="password" oninput="checkInput();" name="pwd" id="user_pass" autocomplete="current-password" spellcheck="false" class="input" value="" size="20" placeholder="Password">
                        <button id="togglePass"><span class="dashicons dashicons-visibility" aria-hidden="true"></span></button>
                    </p>
                    <p class="login-password-conf">
				        <label for="user_pass">Password</label>
				        <input type="password" oninput="checkInput();" name="pwd_conf" id="user_pass_conf" autocomplete="current-password" spellcheck="false" class="input" value="" size="20" placeholder="Confirm Password">
			            <button id="togglePassConf"><span class="dashicons dashicons-visibility" aria-hidden="true"></button>
                    </p>
                    <p class="hidden">
                        <input type="hidden" id="lp-key" value="<?php echo isset($_GET['key']) ? $_GET['key'] : ""?>">
                        <input type="hideen" id="lp-login" value="<?php echo isset($_GET['login']) ? $_GET['login'] : ""?>">
                    </p>
                    <p>
                         <span class="spinner hidden"></span>
                    </p>
                    <p class="login-submit">
                        <input type="submit" name="wp-submit" id="wp-submit" class="button button-primary" disabled="true" value="<?php echo $button_label;?>">
                    </p>
                </form>
    </div>

    <script>
    //------------------- toggle password show/hide
    document.getElementById("togglePass").addEventListener('click', (e) => {
        e.preventDefault();
        togglePassword(e.currentTarget);
    });

    document.getElementById("togglePassConf").addEventListener('click', (e) => {
        e.preventDefault();
        togglePassword(e.currentTarget);
    });

    function togglePassword(element){
        if(element.id === "togglePass"){
            var passConf = document.getElementById("user_pass");
            var isHidden = passConf.type === "password" ? true : false;
            passConf.type = isHidden ? "text" : "password";
            element.firstElementChild.classList.replace(isHidden ? "dashicons-visibility" : "dashicons-hidden", isHidden ? "dashicons-hidden" : "dashicons-visibility");
            //element.textContent = isHidden ? "Hide" : "Show";
        }
        if(element.id === "togglePassConf"){
            var passConf = document.getElementById("user_pass_conf");
            var isHidden = passConf.type === "password" ? true : false;
            passConf.type = isHidden ? "text" : "password";
            element.firstElementChild.classList.replace(isHidden ? "dashicons-visibility" : "dashicons-hidden", isHidden ? "dashicons-hidden" : "dashicons-visibility");
            //element.textContent = isHidden ? "Hide" : "Show";
        }
    }
    
    //------------------- validate passwords in reset form
        function checkInput(){
            var submitBtn = document.querySelector("#wp-submit");

            var pwd = document.querySelector("#user_pass").value;
            var pwdConf = document.querySelector("#user_pass_conf").value;

            var passLength = document.querySelector("#pass_length");
            var passMatch = document.querySelector("#pass_match");
            var passNum = document.querySelector("#pass_num");
            var passSpec = document.querySelector("#pass_spec");

            var arr = [];
            if(pwd.length <= 8) {
                passLength.className = "status-text-error";
                arr.push(false);
            } else {
                passLength.className = "status-text";
                arr.push(true);
            }

            if(pwd != pwdConf) {
                passMatch.className = "status-text-error";
                arr.push(false);
            } else {
                passMatch.className = "status-text";
            }

            if(pwd.length > 0){

                const digits = /\d/;
                if( digits.test(pwd)){
                    passNum.className = "status-text";
                    if(pwdConf.length > 0 && !digits.test(pwdConf)){
                        arr.push(false);
                    }
                } else {
                    passNum.className = "status-text-error";
                    arr.push(false);
                }

                const specialChar = /[!@#$%^&*(),.?":{}|<>_\-\\[\]\/~`+=;]/;

                if( specialChar.test(pwd)){
                    passSpec.className = "status-text";
                    if(pwdConf.length > 0  && !specialChar.test(pwdConf)){
                        arr.push(false);
                    }
                } else {
                    passSpec.className = "status-text-error";
                    arr.push(false);
                }
            }
            if(arr.includes(false)){
                submitBtn.disabled =true;
            } else {
                submitBtn.disabled = false;
            }
        }
    </script>

    <?php endif; ?>
</div>