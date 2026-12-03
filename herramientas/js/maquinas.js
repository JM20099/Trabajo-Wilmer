const alerta = Swal;

$(document).ready(function() {

    $("#guardarBtnMaquina").click(function() {

        // Validar que el campo no esté vacío
        if ($("#nombreMaquina").val().trim() === "") {

            alerta.fire({
                title: "Debe ingresar el nombre de la máquina",
                icon: "question",
                draggable: true
            });

            $("#nombreMaquina").focus();

        } else if ($("#idEstado").val() === "0") {

            alerta.fire({
                title: "Debe seleccionar el estado de la máquina",
                icon: "question",
                draggable: true
            });

            $("#idEstado").focus();

        } else {

            // Enviar información al controlador PHP
            $.ajax({

                url: "../controlador/maquinasControl.php",
                type: "POST",

                data: {
                    opcion: "cargarMaquinas",
                    nombreMaquina: $("#nombreMaquina").val().trim(),
                    idEstado: $("#idEstado").val()
                },

                success: function(response) {

                    var estado = String(response).trim();

                    // Máquina existente
                    if (estado === "1") {

                        alerta.fire({
                            title: "Esta máquina ya existe",
                            icon: "error",
                            draggable: true
                        });

                    }

                    // Registro exitoso
                    else if (estado === "2") {

                        alerta.fire({
                            title: "Máquina registrada exitosamente",
                            icon: "success",
                            draggable: true
                        }).then(function() {

                            $("#nombreMaquina").val("");
                            $("#idEstado").val("0");

                        });

                    }

                    // Error al registrar
                    else if (estado === "3") {

                        alerta.fire({
                            title: "Error al registrar la máquina",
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
