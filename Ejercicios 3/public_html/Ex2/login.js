let inputUsuario;
let inputPassword;
let mensajeError;
let form;

// --------------------------
// Función que se ejecuta cuando carga el body
// --------------------------
function inicializar() {
    // Obtener referencias
    inputUsuario = document.getElementById("usuario");
    inputPassword = document.getElementById("password");
    mensajeError = document.getElementById("mensaje-error");
    form = document.getElementById("form-login");

    // Asignar eventos onchange a cada campo
    inputUsuario.onchange = function () {
        validarCampo(inputUsuario);
    };

    inputPassword.onchange = function () {
        validarCampo(inputPassword);
    };

    // Asignar validación del formulario
    form.onsubmit = function (event) {
        return validarFormulario(event);
    };
}

// --------------------------
//  Función de validación de texto vacío
// --------------------------
function campoVacio(texto) {
    return texto.trim() === "";
}

// --------------------------
//  Mostrar o borrar mensajes
// --------------------------
// Orito en paño
function setMensaje(texto) {
    while (mensajeError.firstChild) {
        mensajeError.removeChild(mensajeError.firstChild);
    }
    if (texto.length > 0) {
        const nodo = document.createTextNode(texto);
        mensajeError.appendChild(nodo);
    }
}

// --------------------------
// Validación individual
// --------------------------
function validarCampo(campo) {
    const valor = campo.value;

    setMensaje("");

    if (campoVacio(valor)) {
        setMensaje("El campo '" + campo.name + "' no puede estar vacío.");
        return false;
    }
    return true;
}

// --------------------------
// Validación completa del formulario
// --------------------------
function validarFormulario(event) {
    setMensaje("");

    let errorUsuario = false;
    let errorPassword = false;

    if (!validarCampo(inputUsuario)) errorUsuario = true;
    if (!validarCampo(inputPassword)) errorPassword = true;

    if (errorUsuario) {
        event.preventDefault();
        setMensaje("Debes rellenar usuario.");
        return false;
    }
    
    if (errorPassword) {
        event.preventDefault();
        setMensaje("Debes rellenar contraseña.");
        return false;
    }

    return true;
}
