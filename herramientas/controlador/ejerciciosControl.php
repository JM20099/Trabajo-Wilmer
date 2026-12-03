<?php

if (realpath(__FILE__) === realpath($_SERVER["SCRIPT_FILENAME"])) {

    // Cabeceras de seguridad
    header('Content-Type: text/html; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: same-origin');
    header('Cache-Control: no-store, no-cache, must-revalidate');

    // Configuración de sesión
    $esHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $esHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    // Obtener datos de forma segura
    function entrada(array $origen, string $clave): string
    {
        $valor = $origen[$clave] ?? '';

        return is_string($valor) ? $valor : '';
    }

    function redirigirInicio(): void
    {
        header('Location: ../../index.php');
        exit;
    }

    // Conexión a la base de datos
    include('../include/conex.php');

    session_start();

    // Validar sesión del usuario
    if (empty($_SESSION['idUuarioSesion'])) {

        http_response_code(401);
        header('Content-Type: application/json');

        echo json_encode(['error' => 'No autenticado']);

        exit;
    }

    // Recibir datos del formulario
    $opcion = entrada($_POST, 'opcion');

    if ($opcion === '') {
        $opcion = entrada($_GET, 'opcion');
    }

    $nombreEjercicio      = trim(entrada($_POST, 'nombreEjercicio'));
    $descripcionEjercicio = trim(entrada($_POST, 'descripcionEjercicio'));
    $urlVideoEjercicio    = trim(entrada($_POST, 'urlVideoEjercicio'));
    $idMusculo            = (int) entrada($_POST, 'idMusculo');
    $idMaquina            = (int) entrada($_POST, 'idMaquina');
    $seriesEjercicio      = (int) entrada($_POST, 'seriesEjercicio');
    $repeticionesEjercicio = (int) entrada($_POST, 'repeticionesEjercicio');

    // Validar opción
    if ($opcion === '') {
        redirigirInicio();
    }

    try {

        switch ($opcion) {

            case 'cargarEjercicios':

                // Verificar método POST
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

                    http_response_code(405);
                    echo '0';

                    break;
                }

                // Validar datos obligatorios
                if (
                    $nombreEjercicio === '' || mb_strlen($nombreEjercicio) > 100 ||
                    $descripcionEjercicio === '' || mb_strlen($descripcionEjercicio) > 200 ||
                    $urlVideoEjercicio === '' || mb_strlen($urlVideoEjercicio) > 300 ||
                    !filter_var($urlVideoEjercicio, FILTER_VALIDATE_URL) ||
                    $idMusculo <= 0 || $idMaquina <= 0 ||
                    $seriesEjercicio <= 0 || $repeticionesEjercicio <= 0
                ) {

                    echo '3';

                    break;
                }

                // Consultar si el ejercicio ya existe
                $query = "SELECT idejercicio
                          FROM ejercicios
                          WHERE nombreejercicio = ?";

                $resultQuery = $conexion->prepare($query);

                $resultQuery->bind_param("s", $nombreEjercicio);

                $resultQuery->execute();

                $vector = $resultQuery->get_result();

                // Verificar si existe el ejercicio
                if ($vector->num_rows > 0) {

                    $estado = '1'; // El ejercicio ya existe

                } else {

                    // Registrar nuevo ejercicio
                    $query = "INSERT INTO ejercicios
                                (nombreejercicio, descripcionejercicio, urlejercicio, idmusculo, idmaquina, series, repeticiones)
                              VALUES (?, ?, ?, ?, ?, ?, ?)";

                    $resultInsert = $conexion->prepare($query);

                    $resultInsert->bind_param(
                        "sssiiii",
                        $nombreEjercicio,
                        $descripcionEjercicio,
                        $urlVideoEjercicio,
                        $idMusculo,
                        $idMaquina,
                        $seriesEjercicio,
                        $repeticionesEjercicio
                    );

                    if ($resultInsert->execute()) {

                        $estado = '2'; // Registro exitoso

                    } else {

                        $estado = '3'; // Error al registrar
                    }

                    $resultInsert->close();
                }

                // Enviar respuesta a JavaScript
                echo $estado;

                $resultQuery->close();

                break;

            default:

                http_response_code(400);
                echo 'Opción no válida';

                break;
        }

    } catch (Throwable $e) {

        // Guardar detalle del error en el registro del servidor
        error_log('ejerciciosControl.php: ' . $e->getMessage());

        http_response_code(500);

        echo 'Error interno del servidor';
    }

} else {

    redirigirInicio();
}

?>
