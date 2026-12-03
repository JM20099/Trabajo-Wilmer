const alerta = Swal;

$(document).ready(function() {

    // Muestra una alerta de validación y enfoca el campo indicado
    function validar(mensaje, campo) {

        alerta.fire({
            title: mensaje,
            icon: "question",
            draggable: true
        });

        $(campo).focus();
    }

    $("#guardarBtnEjercicio").click(function() {

        var nombre       = $("#nombreEjercicio").val().trim();
        var descripcion  = $("#descripcionEjercicio").val().trim();
        var urlVideo     = $("#urlVideoEjercicio").val().trim();
        var series       = parseInt($("#seriesEjercicio").val(), 10);
        var repeticiones = parseInt($("#repeticionesEjercicio").val(), 10);

        // Validar campos
        if ($("#nombreEjercicio").val() === "0") {

            validar("Debe ingresar el nombre del ejercicio", "#nombreEjercicio");

        } else if ($("#descripcionEjercicio").val() === "0") {

            validar("Debe ingresar la descripción del ejercicio", "#descripcionEjercicio");

        } else if ($("#urlVideoEjercicio").val() === "0") {

            validar("Debe ingresar la URL del video del ejercicio", "#urlVideoEjercicio");

        } else if (!/^https?:\/\/\S+$/i.test(urlVideo)) {

            validar("La URL del video no es válida (debe iniciar con http:// o https://)", "#urlVideoEjercicio");

        } else if ($("#idMusculo").val() === "0") {

            validar("Debe seleccionar el músculo que se entrena", "#idMusculo");

        } else if ($("#idMaquina").val() === "0") {

            validar("Debe seleccionar la máquina del ejercicio", "#idMaquina");

        } else if (isNaN(series) || series <= 0) {

            validar("Debe ingresar un número de series válido", "#seriesEjercicio");

        } else if (isNaN(repeticiones) || repeticiones <= 0) {

            validar("Debe ingresar un número de repeticiones válido", "#repeticionesEjercicio");

        } else {

            // Enviar información al controlador PHP
            $.ajax({

                url: "../controlador/ejerciciosControl.php",
                type: "POST",

                data: {
                    opcion: "cargarEjercicios",
                    nombreEjercicio: nombre,
                    descripcionEjercicio: descripcion,
                    urlVideoEjercicio: urlVideo,
                    idMusculo: $("#idMusculo").val(),
                    idMaquina: $("#idMaquina").val(),
                    seriesEjercicio: series,
                    repeticionesEjercicio: repeticiones
                },

                success: function(response) {

                    var estado = String(response).trim();

                    // Ejercicio existente
                    if (estado === "1") {

                        alerta.fire({
                            title: "Este ejercicio ya existe",
                            icon: "error",
                            draggable: true
                        });

                    }

                    // Registro exitoso
                    else if (estado === "2") {

                        alerta.fire({
                            title: "Ejercicio registrado exitosamente",
                            icon: "success",
                            draggable: true
                        }).then(function() {

                            $("#nombreEjercicio").val("");
                            $("#descripcionEjercicio").val("");
                            $("#urlVideoEjercicio").val("");
                            $("#idMusculo").val("0");
                            $("#idMaquina").val("0");
                            $("#seriesEjercicio").val("");
                            $("#repeticionesEjercicio").val("");

                        });

                    }

                    // Error al registrar
                    else if (estado === "3") {

                        alerta.fire({
                            title: "Error al registrar el ejercicio",
                            icon: "error",
                            draggable: true
                        });

                    }

                    // Respuesta inesperada
                    else {

                        alerta.fire({
                            title: "Respuesta inesperada del servidor",
                            text: estado,
                            icon: "warning"
                        });

                    }

                },

                // Error en la petición AJAX
                error: function(xhr) {

                    alerta.fire({
                        title: "Error en la solicitud",
                        text: "Código: " + xhr.status + " - " + xhr.responseText,
                        icon: "error"
                    });

                }

            });

        }

    });

});
