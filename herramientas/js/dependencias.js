const alerta = Swal;

$(document).ready(function() {

    $("#guardarBtnDependencia").click(function() {

        // Validar que el campo no esté vacío
        if ($("#nombreDependencia").val().trim() === "") {

            alerta.fire({
                title: "Debe ingresar el nombre de la dependencia",
                icon: "question",
                draggable: true
            });

            $("#nombreDependencia").focus();

        } else if ($("#idCentro").val() === "0") {

            alerta.fire({
                title: "Debe seleccionar el centro",
                icon: "question",
                draggable: true
            });

            $("#idCentro").focus();

        } else {

            // Enviar información al controlador PHP
            $.ajax({

                url: "../controlador/dependenciasControl.php",
                type: "POST",

                data: {
                    opcion: "cargarDependencias",
                    nombreDependencia: $("#nombreDependencia").val().trim(),
                    idCentro: $("#idCentro").val()
                },

                success: function(response) {

                    var estado = String(response).trim();

                    // Dependencia existente
                    if (estado === "1") {

                        alerta.fire({
                            title: "Esta dependencia ya existe en ese centro",
                            icon: "error",
                            draggable: true
                        });

                    }

                    // Registro exitoso
                    else if (estado === "2") {

                        alerta.fire({
                            title: "Dependencia registrada exitosamente",
                            icon: "success",
                            draggable: true
                        }).then(function() {

                            $("#nombreDependencia").val("");
                            $("#idCentro").val("0");

                        });

                    }

                    // Error al registrar
                    else if (estado === "3") {

                        alerta.fire({
                            title: "Error al registrar la dependencia",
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
