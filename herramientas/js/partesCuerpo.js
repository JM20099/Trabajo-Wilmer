const alerta = Swal;

$(document).ready(function() {

    $("#guardarBtnParteCuerpo").click(function() {

        // Validar que el campo no esté vacío
        if ($("#nombreParteCuerpo").val().trim() === "") {

            alerta.fire({
                title: "Debe ingresar el nombre de la parte del cuerpo",
                icon: "question",
                draggable: true
            });

            $("#nombreParteCuerpo").focus();

        } else {

            // Enviar información al controlador PHP
            $.ajax({

                url: "../controlador/partesCuerpoControl.php",
                type: "POST",

                data: {
                    opcion: "cargarPartesCuerpo",
                    nombreParteCuerpo: $("#nombreParteCuerpo").val().trim()
                },

                success: function(response) {

                    var estado = String(response).trim();

                    // Parte del cuerpo existente
                    if (estado === "1") {

                        alerta.fire({
                            title: "Esta parte del cuerpo ya existe",
                            icon: "error",
                            draggable: true
                        });

                    }

                    // Registro exitoso
                    else if (estado === "2") {

                        alerta.fire({
                            title: "Parte del cuerpo registrada exitosamente",
                            icon: "success",
                            draggable: true
                        }).then(function() {

                            $("#nombreParteCuerpo").val("");

                        });

                    }

                    // Error al registrar
                    else if (estado === "3") {

                        alerta.fire({
                            title: "Error al registrar la parte del cuerpo",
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
