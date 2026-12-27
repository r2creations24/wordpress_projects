jQuery(document).ready(function($) {

        const isVerifyReg = window.location.search.includes("verify_reg=") ? true : false;

        if(isVerifyReg){
            showSpinner();
            var verifyReg = $('#verify_reg').val();
            var ajaxUrl = ajaxLoginObject.ajaxurl;
            if (typeof grecaptcha === 'undefined') { // check if recaptcha script is loaded
                    var formData = {
                                'action': 'custom_ajax_user_reg_verif', //calls wp_ajax_nopriv_custom_ajax_user_reg_verif
                                'security': ajaxLoginObject.verifynonce,
                                'recaptcha_token': "",
                                'verify_reg': verifyReg
                            };
                    submitAjax(ajaxUrl, formData);

            } else {
                grecaptcha.ready(() => {
                    grecaptcha.execute(ajaxLoginObject.recaptchav3, { action: 'verify_reg' }).then((token) => { 
                            var formData = {
                                'action': 'custom_ajax_user_reg_verif', //calls wp_ajax_nopriv_custom_ajax_user_reg_verif
                                'security': ajaxLoginObject.verifynonce,
                                'recaptcha_token': token,
                                'verify_reg': verifyReg
                            };
                            submitAjax(ajaxUrl, formData);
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
                var formData = {
                            'action': 'custom_ajax_user_reg', //calls wp_ajax_nopriv_custom_ajax_user_reg
                            'user': user,
                            'email': email,
                            'security': ajaxLoginObject.regnonce,
                            'recaptcha_token': "",
                            'pass1': pwd,
                            'pass2': pwdConf,
                            'post_id': post_id
                        };
                submitAjax(ajaxUrl, formData);
            } else {
                grecaptcha.ready(() => {
                    grecaptcha.execute(ajaxLoginObject.recaptchav3, { action: 'reg' }).then((token) => { 
                        var formData = {
                            'action': 'custom_ajax_user_reg', //calls wp_ajax_nopriv_custom_ajax_user_reg
                            'user': user,
                            'email': email,
                            'security': ajaxLoginObject.regnonce,
                            'recaptcha_token': token,
                            'pass1': pwd,
                            'pass2': pwdConf,
                            'post_id': post_id
                        };
                        submitAjax(ajaxUrl, formData);
                    }).catch((err) => console.error('Login error:', err));
                });
            }

    });

    function submitAjax(ajaxUrl, formData){
                    
                        $.ajax({
                            type: 'POST',
                            dataType: 'JSON',
                            url: ajaxUrl,
                            data: formData,
                            success: function(data){
                                if(data.success){
                                    $(".custom-login-reg-login-error").addClass("greenText");
                                }
                                if(data.loggedin){
                                    window.location.href = data.redirect;
                                }
                                if(formData.action === "custom_ajax_user_reg"){
                                    $('form #user_login').val("");
                                    $('form #user_email').val("");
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
                                removeSpinner(data.loggedin + "Form Data Invalid.");
                                console.log(data + "Error...");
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


            