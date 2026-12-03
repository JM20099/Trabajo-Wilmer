const alerta = Swal;

$(document).ready(function() {

    $("#guardarBtnEspecialidad").click(function() {

        // Validar que el nombre no esté vacío (la descripción es opcional)
        if ($("#nombreEspecialidad").val().trim() === "") {

            alerta.fire({
                title: "Debe ingresar el nombre de la especialidad",
                icon: "question",
                draggable: true
            });

            $("#nombreEspecialidad").focus();

        } else {

            // Enviar información al controlador PHP
            $.ajax({

                url: "../controlador/especialidadesControl.php",
                type: "POST",

                data: {
                    opcion: "cargarEspecialidades",
                    nombreEspecialidad: $("#nombreEspecialidad").val().trim(),
                    descripcionEspecialidad: $("#descripcionEspecialidad").val().trim()
                },

                success: function(response) {

                    var estado = String(response).trim();

                    // Especialidad existente
                    if (estado === "1") {

                        alerta.fire({
                            title: "Esta especialidad ya existe",
                            icon: "error",
                            draggable: true
                        });

                    }

                    // Registro exitoso
                    else if (estado === "2") {

                        alerta.fire({
                            title: "Especialidad registrada exitosamente",
                            icon: "success",
                            draggable: true
                        }).then(function() {

                            $("#nombreEspecialidad").val("");
                            $("#descripcionEspecialidad").val("");

                        });

                    }

                    // Error al registrar
                    else if (estado === "3") {

                        alerta.fire({
                            title: "Error al registrar la especialidad",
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
