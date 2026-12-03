const alerta = Swal;

$(document).ready(function() {

    $("#guardarBtnTipoDocumento").click(function() {

        // Validar que el campo no esté vacío
        if ($("#nombreTipoDocumento").val().trim() === "") {

            alerta.fire({
                title: "Debe ingresar el nombre del tipo de documento",
                icon: "question",
                draggable: true
            });

            $("#nombreTipoDocumento").focus();

        } else {

            // Enviar información al controlador PHP
            $.ajax({

                url: "../controlador/tiposDocumentoControl.php",
                type: "POST",

                data: {
                    opcion: "cargarTiposDocumento",
                    nombreTipoDocumento: $("#nombreTipoDocumento").val().trim()
                },

                success: function(response) {

                    var estado = String(response).trim();

                    // Tipo de documento existente
                    if (estado === "1") {

                        alerta.fire({
                            title: "Este tipo de documento ya existe",
                            icon: "error",
                            draggable: true
                        });

                    }

                    // Registro exitoso
                    else if (estado === "2") {

                        alerta.fire({
                            title: "Tipo de documento registrado exitosamente",
                            icon: "success",
                            draggable: true
                        }).then(function() {

                            $("#nombreTipoDocumento").val("");

                        });

                    }

                    // Error al registrar
                    else if (estado === "3") {

                        alerta.fire({
                            title: "Error al registrar el tipo de documento",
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
