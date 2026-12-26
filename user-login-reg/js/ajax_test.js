jQuery(document).ready(function($) {

    //$(".custom-login-reg-login-error").append("Invalid username or password. Please try again.");
    
    $('form #rememberme').on('click', function(e){
        $(this).attr("checked", !$(this).attr("checked"));
    });

    $('#loginform').on('submit', function(e){
        e.preventDefault();

        showSpinner();
        var user = $('form #user_login').val();
        var pwd = $('form #user_pass').val();
        if(user.length <= 0 || pwd.length <= 0) {
            removeSpinner("Please fill out form below.");
            console.log("Parts of form are empty...");
            return;
        }

            var redirect = document.querySelector('input[name="redirect_to"]').value
            var remember = $('form #rememberme').attr("checked") == "checked" ? true : false;
            //var security = ajaxLoginObject.nonce;//$('form #security').val();
            var ajaxUrl = ajaxLoginObject.ajaxurl;
            //console.log("Testing submit event..." + redirect + " " + " - " + security + " - " + ajaxUrl);

        if (typeof grecaptcha === 'undefined') { // check if recaptcha script is loaded
                var formData = {
                    'action': 'custom_ajax_test', //calls wp_ajax_nopriv_custom_ajax_test
                    'user': user,
                    'pwd': pwd,
                    'redirectUrl': redirect,
                    'remember': remember,
                    'security': ajaxLoginObject.nonce,
                    'recaptcha_token': ""
                };
                submitAjax(ajaxUrl, formData);
        } else {

        grecaptcha.ready(() => {
            grecaptcha.execute(ajaxLoginObject.recaptchav3, { action: 'login' }).then((token) => { 
                    var formData = {
                        'action': 'custom_ajax_test', //calls wp_ajax_nopriv_custom_ajax_test
                        'user': user,
                        'pwd': pwd,
                        'redirectUrl': redirect,
                        'remember': remember,
                        'security': ajaxLoginObject.nonce,
                        'recaptcha_token': token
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
                            console.log(data.loggedin);
                            if(data.loggedin){
                                document.location.href = data.redirectUrl;
                            } else {
                                $('form #user_pass').val("");
                                removeSpinner(data.lockout ? "Too many attempts. Account locked. Please try again later." : "Invalid username or password. Please try again.");
                            }
                        },
                        failure: function(data){
                            //$(".custom-login-reg-login-error").empty();
                            $('form #user_pass').val("");
                            removeSpinner("Invalid username or password. Please try again.");
                            console.log("Failed...");
                        },
                        error: function(data){
                            //$(".custom-login-reg-login-error").empty();
                            $('form #user_pass').val("");
                            removeSpinner(data);// ? "Too many attempts. Account lockout. Please try again later." : "Connection Error. Please try again later.");
                            console.log("Error...");
                        }
                    });
    }

        function showSpinner(){
        $(".custom-login-reg-login-error").empty();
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