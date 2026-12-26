jQuery(document).ready(function($) {

    //$(".custom-login-reg-login-error").append("Invalid username or password. Please try again.");

    $('#loginform').on('submit', function(e){
        showSpinner();
        e.preventDefault();

        const isEmailForm = window.location.search.includes("action=rp") ? false : true;
        console.log(isEmailForm);
        if(isEmailForm){
            var user = $('form #user_login').val();
            if(user.length <= 0) {
                console.log("Parts of form are empty...");
                removeSpinner("Please fill out form below.");
                return;
            }

            var post_id = $('#loginform').data('post-id');
            var ajaxUrl = ajaxLoginObject.ajaxurl;
            if (typeof grecaptcha === 'undefined') { // check if recaptcha script is loaded
                submitRequestAjax(ajaxUrl, 'custom_ajax_lp_test', ajaxLoginObject.requestnonce, user, post_id, "");
            } else {
                grecaptcha.ready(() => {
                    grecaptcha.execute(ajaxLoginObject.recaptchav3, { action: 'lp_request' }).then((token) => { 

                        submitRequestAjax(ajaxUrl, 'custom_ajax_lp_test', ajaxLoginObject.requestnonce, user, post_id, token);

                    }).catch((err) => console.error('Login error:', err));
                });
            }
        } else {
            showSpinner();

            var pwd = $('form #user_pass').val();
            var pwdConf = $('form #user_pass_conf').val();

            var key = $('form #lp-key').val();
            var login = $('form #lp-login').val();

            if(pwd.length <= 0 || pwdConf.length <= 0) {   removeSpinner("Please fill out form below.");   return; }
            if(pwd != pwdConf){                     removeSpinner("Passwords do not match.");       return; }
            if(key === null) {                      removeSpinner("Problem with form data");        return; }
            if(login === null) {                    removeSpinner("Problem with form data");        return; }

            var post_id = $('#loginform').data('post-id');

            var ajaxUrl = ajaxLoginObject.ajaxurl;

            if (typeof grecaptcha === 'undefined') { // check if recaptcha script is loaded
                submitResetAjax(ajaxUrl, 'custom_ajax_lp_reset_test', ajaxLoginObject.resetnonce, key, login,pwd,pwdConf, post_id, "");
            } else {
                grecaptcha.ready(() => {
                    grecaptcha.execute(ajaxLoginObject.recaptchav3, { action: 'lp_reset' }).then((token) => { 
                        submitResetAjax(ajaxUrl, 'custom_ajax_lp_reset_test', ajaxLoginObject.resetnonce, key, login,pwd,pwdConf, post_id, token)
                    }).catch((err) => console.error('Login error:', err));
                });
            }
            return;
        }
    });

    function submitRequestAjax(ajaxUrl, action, nonce, user, post_id, token){
                        $.ajax({
                            type: 'POST',
                            dataType: 'JSON',
                            url: ajaxUrl,
                            data: {
                                'action': action, //calls wp_ajax_nopriv_custom_ajax_lp_test
                                'user': user,
                                'security': nonce,
                                'recaptcha_token': token,
                                'post_id': post_id
                            },
                            success: function(data){
                                if(data.success){
                                    $(".custom-login-reg-login-error").addClass("greenText");
                                }
                                removeSpinner(data.message);
                                console.log(data);
                            },
                            failure: function(data){
                                removeSpinner("Invalid username. Please try again.");
                                console.log("Failed...");
                            },
                            error: function(data){
                                removeSpinner("Invalid Form Data.");
                                console.log("Error...");
                            }
                        });
    }

    function submitResetAjax(ajaxUrl, action, nonce, key, login, pwd, pwdConf, post_id, token){
                        $.ajax({
                            type: 'POST',
                            dataType: 'JSON',
                            url: ajaxUrl,
                            data: {
                                'action': action, //calls wp_ajax_nopriv_custom_ajax_lp_reset_test
                                'key': key,
                                'security': nonce,
                                'recaptcha_token': token,
                                'login': login,
                                'pass1': pwd,
                                'pass2': pwdConf,
                                'post_id': post_id
                            },
                            success: function(data){
                                removeSpinner(data.message);
                                if (data.success && data.redirect && data.redirect.length > 0) {
                                    $(".custom-login-reg-login-error").addClass("greenText");
                                    window.location.href = data.redirect;
                                }
                            },
                            failure: function(data){
                                removeSpinner("Invalid user data. Please try again.");
                            },
                            error: function(data){
                                removeSpinner(data.message);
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

});

/*             const delay = (ms) => new Promise(resolve => setTimeout(resolve, ms));
            async function updateUI() {
                await delay(2000);
                removeSpinner();
            }
            updateUI(); */ 