
const alerta = Swal;

$(document).ready(function() {

    $("#guardarBtnRutina").click(function() {

        // Validar que el campo no esté vacío
        if ($("#nombresRutina").val().trim() === "") {

            alerta.fire({
                title: "Debe ingresar el nombre de la rutina",
                icon: "question",
                draggable: true
            });

            $("#nombresRutina").focus();

        } else if ($("#idEntrenador").val() === "0") {

            alerta.fire({
                title: "Debe seleccionar el entrenador",
                icon: "question",
                draggable: true
            });

            $("#idEntrenador").focus();

        } else if ($("#idNivel").val() === "0") {

            alerta.fire({
                title: "Debe seleccionar el nivel de la rutina",
                icon: "question",
                draggable: true
            });
        } else {

            // Enviar información al controlador PHP
            $.ajax({

                url: "../controlador/rutinasControl.php",
                type: "POST",

                data: {
                    opcion: "cargarRutinas",
                    nombresRutina: $("#nombresRutina").val().trim(),
                    idEntrenador: $("#idEntrenador").val(),
                    idNivel: $("#idNivel").val()
                },

                success: function(response) {

                    var estado = String(response).trim();

                    // Área existente
                    if (estado === "1") {

                        alerta.fire({
                            title: "Esta rutina ya existe",
                            icon: "error",
                            draggable: true
                        });

                    }

                    // Registro exitoso
                    else if (estado === "2") {

                        alerta.fire({
                            title: "Rutina registrada exitosamente",
                            icon: "success",
                            draggable: true
                        }).then(function() {

                            $("#nombresRutina").val("");

                        });

                    }

                    // Error al registrar
                    else if (estado === "3") {

                        alerta.fire({
                            title: "Error al registrar la rutina",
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
