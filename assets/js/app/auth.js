/* =====================================
All Authentication JavaScript fuctions Start
======================================*/
(function ($) {

    'use strict';

    //Process login form
    $('#WPSLoginForm').on('submit', function(event) {

        event.preventDefault();
        var form = jQuery(this);
        //ajax call
        jQuery.ajax({
            url: 'inc/actions/events/auth/login.php',
            data: form.serialize(),
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function() {
                $('#wps_login').attr('disabled', 'disabled');
                swal.fire({
                    title: 'Please wait We are letting you in',
                    allowEscapeKey: false,
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success:function(data){
                swal.fire(data.status, data.message, data.status);
                $('#wps_login').attr('disabled', false);

                if (data.status == "success" && data.message == "Login successful session established") {
                    let timerInterval
                    Swal.fire({
                      title: 'Login successful!',
                      html: 'Please wait creating session.',
                      timer: 2000,
                      timerProgressBar: true,
                      didOpen: () => {
                        Swal.showLoading()
                      },
                      willClose: () => {
                        clearInterval(timerInterval)
                      }
                    }).then((result) => {
                      /* Read more about handling dismissals below */
                      if (result.dismiss === Swal.DismissReason.timer) {
                        location.reload();
                      }
                    });

                }
            }
        }); //end ajax call


    }); //End Process login form


})(jQuery);
