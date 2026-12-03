const alerta = Swal;

$(document).ready(function() {

    $("#guardarBtnMusculo").click(function() {

        // Validar que el campo no esté vacío
        if ($("#nombreMusculo").val().trim() === "") {

            alerta.fire({
                title: "Debe ingresar el nombre del músculo",
                icon: "question",
                draggable: true
            });

            $("#nombreMusculo").focus();

        } else if ($("#idPartedelCuerpo").val() === "0") {

            alerta.fire({
                title: "Debe seleccionar la parte del cuerpo",
                icon: "question",
                draggable: true
            });

            $("#idPartedelCuerpo").focus();

        } else {

            // Enviar información al controlador PHP
            $.ajax({

                url: "../controlador/musculosControl.php",
                type: "POST",

                data: {
                    opcion: "cargarMusculos",
                    nombreMusculo: $("#nombreMusculo").val().trim(),
                    idPartedelCuerpo: $("#idPartedelCuerpo").val()
                },

                success: function(response) {

                    var estado = String(response).trim();

                    // Músculo existente
                    if (estado === "1") {

                        alerta.fire({
                            title: "Este músculo ya existe",
                            icon: "error",
                            draggable: true
                        });

                    }

                    // Registro exitoso
                    else if (estado === "2") {

                        alerta.fire({
                            title: "Músculo registrado exitosamente",
                            icon: "success",
                            draggable: true
                        }).then(function() {

                            $("#nombreMusculo").val("");
                            $("#idPartedelCuerpo").val("0");

                        });

                    }

                    // Error al registrar
                    else if (estado === "3") {

                        alerta.fire({
                            title: "Error al registrar el músculo",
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
