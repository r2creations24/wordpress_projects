jQuery(document).ready(function($) {

        const isVerifyReg = window.location.search.includes("verify_reg=") ? true : false;

        if(isVerifyReg){
            showSpinner();
            var verifyReg = $('#verify_reg').val();
            var ajaxUrl = ajaxLoginObject.ajaxurl;
            if (typeof grecaptcha === 'undefined') { // check if recaptcha script is loaded
                submitVerifyAjax(ajaxUrl, 'custom_ajax_user_reg_verif', ajaxLoginObject.verifynonce, verifyReg, "");
            } else {
                grecaptcha.ready(() => {
                    grecaptcha.execute(ajaxLoginObject.recaptchav3, { action: 'verify_reg' }).then((token) => { 
                        submitVerifyAjax(ajaxUrl, 'custom_ajax_user_reg_verif', ajaxLoginObject.verifynonce, verifyReg, token);
                    }).catch((err) => console.error('Login error:', err));
                });
            }
        } 
    //$(".custom-login-reg-login-error").append("Invalid username or password. Please try again.");

    $('#regform').on('submit', function(e){
        showSpinner();
        e.preventDefault();
        checkInput();

            var user = $('form #user_login').val();
            if(user.length <= 0) {
                console.log("Parts of form are empty...");
                removeSpinner("Please fill out form below.");
                return;
            }

            var email = $('form #user_email').val();
            if(email.length <= 0 || !email.includes("@")) {
                console.log("Invalid email...");
                removeSpinner("Invalid email...");
                return;
            }

            var pwd = $('form #user_pass').val();
            var pwdConf = $('form #user_pass_conf').val();

            if(pwd.length <= 0 || pwdConf.length <= 0) {   removeSpinner("Please fill out form below.");   return; }
            if(pwd != pwdConf){                     removeSpinner("Passwords do not match.");       return; }

            var post_id = "";

            post_id = $('#regform').data('post-id');
            
            if(post_id === "" || post_id <= 0){ removeSpinner("Invalid form data.");   return; }
            var ajaxUrl = ajaxLoginObject.ajaxurl;

            if (typeof grecaptcha === 'undefined') { // check if recaptcha script is loaded
                submitRegAjax(ajaxUrl, 'custom_ajax_user_reg', user, email, ajaxLoginObject.regnonce, pwd, pwdConf, post_id, "");
            } else {
                grecaptcha.ready(() => {
                    grecaptcha.execute(ajaxLoginObject.recaptchav3, { action: 'reg' }).then((token) => { 
                        submitRegAjax(ajaxUrl, 'custom_ajax_user_reg', user, email, ajaxLoginObject.regnonce, pwd, pwdConf, post_id, token);
                    
                    }).catch((err) => console.error('Login error:', err));
                });
            }

    });

    function submitRegAjax(ajaxUrl, action, user, email, nonce, pwd, pwdConf, post_id, token){
                    $.ajax({
                        type: 'POST',
                        dataType: 'JSON',
                        url: ajaxUrl,
                        data: {
                            'action': action, //calls wp_ajax_nopriv_custom_ajax_user_reg
                            'user': user,
                            'email': email,
                            'security': nonce,
                            'recaptcha_token': token,
                            'pass1': pwd,
                            'pass2': pwdConf,
                            'post_id': post_id
                        },
                        success: function(data){
                            if(data.success){
                                $(".custom-login-reg-login-error").addClass("greenText");
                                $('form #user_email').val("");
                                $('form #user_login').val("");
                                $('form #user_pass').val("");
                                $('form #user_pass_conf').val("");
                            }
                            removeSpinner(data.message);
                            console.log(data.message);
                        },
                        failure: function(data){
                            removeSpinner("Invalid username. Please try again.");
                            console.log("Failed...");
                        },
                        error: function(data){
                            removeSpinner("Form Data Invalid.");
                            console.log("Error...");
                        }
                    });
    }

    function submitVerifyAjax(ajaxUrl, action, nonce, verifyReg, token){
                    
                        $.ajax({
                            type: 'POST',
                            dataType: 'JSON',
                            url: ajaxUrl,
                            data: {
                                'action': action, //calls wp_ajax_nopriv_custom_ajax_user_reg_verif
                                'security': nonce,
                                'recaptcha_token': token,
                                'verify_reg': verifyReg
                            },
                            success: function(data){
                                if(data.success){
                                    $(".custom-login-reg-login-error").addClass("greenText");
                                }
                                if(data.loggedin){
                                    window.location.href = data.redirect;
                                }
                                removeSpinner(data.message);
                                console.log(data.message);

                            },
                            failure: function(data){
                                removeSpinner("Invalid username. Please try again.");
                                console.log("Failed...");
                            },
                            error: function(data){
                                removeSpinner("Form Data Invalid.");
                                console.log("Error...");
                            }
                        });
    }

    function showSpinner(){
        $(".custom-login-reg-login-error").empty();
        $(".custom-login-reg-login-error").removeClass("greenText");
        $("#wp-submit").prop("disabled", true);
        $(".spinner").removeClass("hidden");
        $("#wp-submit").addClass("hidden");
    }

    function removeSpinner(str){
        $(".spinner").addClass("hidden");
        $("#wp-submit").removeClass("hidden");
        $("#wp-submit").prop("disabled", false);
        if(str != null) $(".custom-login-reg-login-error").append(str);
    }

    const delay = (ms) => new Promise(resolve => setTimeout(resolve, ms));
    async function updateUI() {
        await delay(2000);
        removeSpinner();
    }

});


            