const alerta = Swal;

$(document).ready(function() {

    $("#guardarBtnJornada").click(function() {

        // Validar que el campo no esté vacío
        if ($("#nombreJornada").val().trim() === "") {

            alerta.fire({
                title: "Debe ingresar el nombre de la jornada",
                icon: "question",
                draggable: true
            });

            $("#nombreJornada").focus();

        } else {

            // Enviar información al controlador PHP
            $.ajax({

                url: "../controlador/jornadasControl.php",
                type: "POST",

                data: {
                    opcion: "cargarJornadas",
                    nombreJornada: $("#nombreJornada").val().trim()
                },

                success: function(response) {

                    var estado = String(response).trim();

                    // Jornada existente
                    if (estado === "1") {

                        alerta.fire({
                            title: "Esta jornada ya existe",
                            icon: "error",
                            draggable: true
                        });

                    }

                    // Registro exitoso
                    else if (estado === "2") {

                        alerta.fire({
                            title: "Jornada registrada exitosamente",
                            icon: "success",
                            draggable: true
                        }).then(function() {

                            $("#nombreJornada").val("");

                        });

                    }

                    // Error al registrar
                    else if (estado === "3") {

                        alerta.fire({
                            title: "Error al registrar la jornada",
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
