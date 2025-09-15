const deleteWhiteSpaces = (text = '') => {
    if (text.length > 0 && text[0] === ' ') text = text.trimStart();
    return text;
};

const showAlertMessage = (textAlert, message) => {
    textAlert.innerText = message;
    textAlert.classList.remove('hidden');
};


function valideKey(evt) {

    // code is the decimal ASCII representation of the pressed key.
    var code = (evt.which) ? evt.which : evt.keyCode;

    if (code == 8) { // backspace.
        return true;
    } else if (code >= 48 && code <= 57) { // is a number.
        return true;
    } else { // other keys.
        return false;
    }
}

function soloLetras(e) {
    var key = e.keyCode || e.which,
      tecla = String.fromCharCode(key).toLowerCase(),
      letras = " áéíóúabcdefghijklmnñopqrstuvwxyz",
      especiales = [8, 37, 39, 46],
      tecla_especial = false;

    for (var i in especiales) {
      if (key == especiales[i]) {
        tecla_especial = true;
        break;
      }
    }

    if (letras.indexOf(tecla) == -1 && !tecla_especial) {
      return false;
    }
  }

const hiddenMessage = (textAlert) => textAlert.classList.add('hidden');

const onlyLetters = /[^a-zA-ZáéíóúüñÁÉÍÓÚÜÑ ]/g;
const onlyNumbers = /[^0-9]/g;

if (!window.location.search) {
    const primerDigitoPermitido = ['2', '3', '4', '5', '6', '7'];

    // Persona natural
    const personaNombres = document.getElementById('nombresPersona');
    if (personaNombres) {
        personaNombres.addEventListener('input', (e) => e.target.value = deleteWhiteSpaces(e.target.value).replace(onlyLetters, ''));
    }

    const personaEmail = document.getElementById('emailPersona');
    if (personaEmail) {
        personaEmail.addEventListener('input', (e) => e.target.value = deleteWhiteSpaces(e.target.value));
    }

    const telefonoPersona = document.getElementById('telefonoPersona');
    if (telefonoPersona) {
        telefonoPersona.addEventListener('input', (e) => {
            e.target.value = deleteWhiteSpaces(e.target.value).replace(onlyNumbers, '');
            if (e.target.value.length > 0 && !primerDigitoPermitido.includes(e.target.value[0])) {
                telefonoPersona.classList.add('border-2', 'border-red-600', 'text-red-500');
                showAlertMessage(document.getElementById('alert_phone_persona'), 'Por favor, ingrese un número válido');
            } else {
                telefonoPersona.classList.remove('border-2', 'text-red-500');
                hiddenMessage(document.getElementById('alert_phone_persona'));
            }
        });
    }

    const celularPersona = document.getElementById('celularPersona');
    if (celularPersona) {
        celularPersona.addEventListener('input', (e) => {
            e.target.value = deleteWhiteSpaces(e.target.value).replace(onlyNumbers, '');
            if (e.target.value.length > 0 && e.target.value[0] !== '9') {
                celularPersona.classList.add('border-2', 'border-red-600', 'text-red-500');
                showAlertMessage(document.getElementById('alert_cel_persona'), 'El número debe empezar con 9');
            } else {
                celularPersona.classList.remove('border-2', 'text-red-500');
                hiddenMessage(document.getElementById('alert_cel_persona'));
            }
        });
    }

    // Empresa
    const empresa = document.getElementById('empresa');
    if (empresa) {
        empresa.addEventListener('input', (e) => e.target.value = deleteWhiteSpaces(e.target.value));
    }

    const ruc = document.getElementById('ruc');
    if (ruc) {
        ruc.addEventListener('input', (e) => {
            e.target.value = deleteWhiteSpaces(e.target.value).replace(onlyNumbers, '');
            if (e.target.value.length > 0 && e.target.value[0] !== '2') {
                ruc.classList.add('border-2', 'border-red-600', 'text-red-600');
                showAlertMessage(document.getElementById('alert_ruc'), 'Ingrese un RUC válido');
            } else {
                ruc.classList.remove('border-2', 'text-red-500');
                hiddenMessage(document.getElementById('alert_ruc'));
            }
        });
    }

    const cargo = document.getElementById('cargo');
    if (cargo) {
        cargo.addEventListener('input', (e) => e.target.value = deleteWhiteSpaces(e.target.value));
    }

    const emailEmpresa = document.getElementById('emailEmpresa');
    if (emailEmpresa) {
        emailEmpresa.addEventListener('input', (e) => e.target.value = deleteWhiteSpaces(e.target.value));
    }

    const telefonoEmpresa = document.getElementById('telefonoEmpresa');
    if (telefonoEmpresa) {
        telefonoEmpresa.addEventListener('input', (e) => {
            e.target.value = deleteWhiteSpaces(e.target.value).replace(onlyNumbers, '');
            if (e.target.value.length > 0 && !primerDigitoPermitido.includes(e.target.value[0])) {
                telefonoEmpresa.classList.add('border-2', 'border-red-600', 'text-red-500');
                showAlertMessage(document.getElementById('alert_phone_empresa'), 'Por favor, ingrese un número válido');
            } else {
                telefonoEmpresa.classList.remove('border-2', 'text-red-500');
                hiddenMessage(document.getElementById('alert_phone_empresa'));
            }
        });
    }

    const celularEmpresa = document.getElementById('celularEmpresa');
    if (celularEmpresa) {
        celularEmpresa.addEventListener('input', (e) => {
            e.target.value = deleteWhiteSpaces(e.target.value).replace(onlyNumbers, '');
            if (e.target.value.length > 0 && e.target.value[0] !== '9') {
                celularEmpresa.classList.add('border-2', 'border-red-600', 'text-red-500');
                showAlertMessage(document.getElementById('alert_cel_empresa'), 'El número debe empezar con 9');
            } else {
                celularEmpresa.classList.remove('border-2', 'text-red-500');
                hiddenMessage(document.getElementById('alert_cel_empresa'));
            }
        });
    }
}


