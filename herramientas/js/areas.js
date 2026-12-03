
const alerta = Swal;

$(document).ready(function() {

    $("#guardarBtnArea").click(function() {

        // Validar que el campo no esté vacío
        if ($("#txtArea").val().trim() === "") {

            alerta.fire({
                title: "Debe ingresar el nombre del área",
                icon: "question",
                draggable: true
            });

            $("#txtArea").focus();

        } else if ($("#idCentro_FK").val() === "0") {

            alerta.fire({
                title: "Debe seleccionar el centro",
                icon: "question",
                draggable: true
            });

            $("#idCentro_FK").focus();

        } else {

            // Enviar información al controlador PHP
            $.ajax({

                url: "../controlador/areasControl.php",
                type: "POST",

                data: {
                    opcion: "cargarAreas",
                    txtArea: $("#txtArea").val().trim(),
                    idCentro_FK: $("#idCentro_FK").val()
                },

                success: function(response) {

                    var estado = String(response).trim();

                    // Área existente
                    if (estado === "1") {

                        alerta.fire({
                            title: "Esta área ya existe",
                            icon: "error",
                            draggable: true
                        });

                    }

                    // Registro exitoso
                    else if (estado === "2") {

                        alerta.fire({
                            title: "Área registrada exitosamente",
                            icon: "success",
                            draggable: true
                        }).then(function() {

                            $("#txtArea").val("");

                        });

                    }

                    // Error al registrar
                    else if (estado === "3") {

                        alerta.fire({
                            title: "Error al registrar el área",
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
