// --- FUNCIONES AUXILIARES ---

// Funcion encargada de pintar de rojo y mensaje feedback
function marcarInvalido(input, mensaje) {
    // Console.log probado en clase
    // console.log("Estoy dentro de la funcion marcarInvalido()");
    input.classList.remove("is-valid");
    input.classList.add("is-invalid");

    // Buscamos si ya creamos el div de error antes
    let feedback = input.parentElement.querySelector(".invalid-feedback");

    // Si no existe, lo creamos dinámicamente (Excelente práctica de DOM)
    if (!feedback) {
        feedback = document.createElement("div");
        feedback.classList.add("invalid-feedback");
        // Lo insertamos justo debajo del input
        input.insertAdjacentElement("afterend", feedback);
    }
    // Le asignamos el mensaje correspondiente (recibido por parametros)
    feedback.textContent = mensaje;
}

// Funcion encargada de pintar de verde
function marcarValido(input) {
    input.classList.remove("is-invalid");
    input.classList.add("is-valid");
}

document.addEventListener("DOMContentLoaded", () => {
    // 1. Capturamos el formulario (id = 'datosPersonales')
    const formulario = document.getElementById("formEntrada");

    // 2. Escuchamos el evento 'submit' (cuando se aprieta el botón)
    formulario.addEventListener("submit", (evento) => {
        // Evitamos que el formulario viaje a PHP inmediatamente
        evento.preventDefault();

        let formularioValido = true;

        // --- VALIDACIONES ---

        // Validar si Es Estudiante
        const inputEstudiante = document.querySelector("input[name='estudiante']:checked");
        //console.log("Estoy dentro de la funcion marcarInvalido()".inputEstudiante.value.trim());
        
        if (!inputEstudiante) {
            marcarInvalido(
            document.querySelector("input[name='estudiante']"),
            "Debe seleccionar si es estudiante o no"
        );
        formularioValido = false;
        } else {
        marcarValido(inputEstudiante);
        }
        
        // Validar edad ....
        const inputEdad = document.getElementById("edad");
        if (inputEdad.value.trim() === "" || isNaN(inputEdad.value) || inputEdad.value < 0 || inputEdad.value > 120) {
            marcarInvalido(
                inputEdad,
                "La edad es obligatoria y solo debe contener números del 0 al 120.",
            );
            // IMPORTANTE
            // Si la validacion no es adecuada, entonces la variable correspondiente a verificar su validacion, debe modificar.
            formularioValido = false;
        } else {
            marcarValido(inputEdad);
        }
        
        // --- ENVÍO FINAL ---
        // Si todas las validaciones pasaron, enviamos el formulario de verdad
        if (formularioValido) {
            formulario.submit();
        }
    });
});