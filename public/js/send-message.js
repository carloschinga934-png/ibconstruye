const alertMessage = (tipo = '') => {
    if (tipo === 'success') {
        Swal.fire({
            title: "Bien hecho!",
            text: 'Mensaje enviado con éxito!',
            icon: "success"
        });
    } 
};
// else {
//   Swal.fire({
//       title: 'Error!',
//       text: 'No se pudo enviar el correo ☹️',
//       icon: 'error',
//   });
// };

$(document).ready(function () {
    $("form.form_home").submit(function (e) {
      e.preventDefault();
      var $form = $(this);
      $form.find('[type="submit"]').prop("disabled", true);

      $.ajax({

        url: "enviar-form-home-contacto",
        type: "post",
        data: $form.serialize(),
        beforeSend: function () {
          $("#spinnerHome").show();
        },
      }).done(function (data) {
        $date = data;
        if ($date == "exito") {
          $("#spinnerHome").hide();
          swal.fire("Mensaje enviado", "", "success");
          $("form.form_home")[0].reset();
          $("#button_form_index").removeAttr("disabled");
        } else {
          $("#spinnerHome").hide();
          swal.fire("Error de Envio", "Vuelva intentarlo mas tarde", "error");
        }
        $("#button_form_index").removeAttr("disabled");
      });
    });
  });



/*PERSONA NATURAL*/
$(document).ready(function () {
    $("form.form_persona_natural").submit(function (e) {
      e.preventDefault();
      var $form = $(this);
      $form.find('[type="submit"]').prop("disabled", true);

      $.ajax({

        url: "enviar-form-persona-contacto",
        type: "post",
        data: $form.serialize(),
        beforeSend: function () {
          $("#spinnerPersona").show();
        },
      }).done(function (data) {      
        if (data.trim() == "exito") {
            $("#spinnerPersona").hide();
            Swal.fire("Mensaje enviado", "", "success");
            $("form.form_persona_natural")[0].reset();
            $("#button_persona").removeAttr("disabled");
        } else {
            $("#spinnerPersona").hide();
            Swal.fire("Error de Envío", "Vuelva a intentarlo más tarde", "error");
        }
        $("#button_persona").removeAttr("disabled");
    });
    });
  });

/*PERSONA CON EMPRESA*/
$(document).ready(function () {
    $("form.form_persona_empresa").submit(function (e) {
      e.preventDefault();
      var $form = $(this);
      $form.find('[type="submit"]').prop("disabled", true);

      $.ajax({

        url: "enviar-form-empresa-contacto",
        type: "post",
        data: $form.serialize(),
        beforeSend: function () {
          $("#spinnerEmpresa").show();
        },
      }).done(function (data) { 
        if (data.trim() == "exito") {
          $("#spinnerEmpresa").hide();
          Swal.fire("Mensaje enviado", "", "success");
          $("form.form_persona_empresa")[0].reset();
          $("#button_empresa").removeAttr("disabled");
      } else {
          $("#spinnerEmpresa").hide();
          Swal.fire("Error de Envío", "Vuelva a intentarlo más tarde", "error");
      }
      $("#button_empresa").removeAttr("disabled");
      });
    });
  });

/*
$(document).ready(function () {
    $('form.form_persona_natural').submit(function (e) {
        e.preventDefault();
        const $form = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: "src/controller/enviar-correo-index.php",
            data: $form,
            beforeSend: function () {
                $('#button_form_index').prop('disabled', true);
                $('#loading_index').removeClass('hidden');
                $('#text_button').text('Enviando...');
            },
            success: function (res) {
                $("#form_index")[0].reset();
                alertMessage('success');
                $('#button_form_index').removeAttr('disabled');
                $('#loading_index').addClass('hidden');
                $('#text_button').text('Enviar');
            },
            error: function (error) {
                alertMessage('error');
            }
        });
    });

    $('#form_contact_persona').submit(function (e) {
        e.preventDefault();
        const $form = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: "src/controller/enviar-correo-persona.php",
            data: $form,
            beforeSend: function () {
                $('#button_persona').prop('disabled', true);
                $('#loading_persona').removeClass('hidden');
                $('#text_persona').text('Enviando...');
            },
            success: function (res) {

                $("#form_contact_persona")[0].reset();
                alertMessage('success');
                $('#button_persona').removeAttr('disabled');
                $('#loading_persona').addClass('hidden');
                $('#text_persona').text('Enviar');
            },
            error: function (error) {
                alertMessage('error');
            }
        });
    });

    $('#form_contact_empresa').submit(function (e) {
        e.preventDefault();
        const $form = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: "src/controller/enviar-correo-empresa.php",
            data: $form,
            beforeSend: function () {
                $('#button_empresa').prop('disabled', true);
                $('#loading_empresa').removeClass('hidden');
                $('#text_empresa').text('Enviando...');
            },
            success: function (res) {
                $("#form_contact_empresa")[0].reset();
                alertMessage('success');
                $('#button_empresa').removeAttr('disabled');
                $('#loading_empresa').addClass('hidden');
                $('#text_empresa').text('Enviar');
            },
            error: function (error) {
                alertMessage('error');
            }
        });
    });
});
*/
