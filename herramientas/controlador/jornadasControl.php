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

    $nombreJornada = trim(entrada($_POST, 'nombreJornada'));

    // Validar opción
    if ($opcion === '') {
        redirigirInicio();
    }

    try {

        switch ($opcion) {

            case 'cargarJornadas':

                // Verificar método POST
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

                    http_response_code(405);
                    echo '0';

                    break;
                }

                // Validar datos obligatorios (nombrejornada es varchar(50))
                if ($nombreJornada === '' || mb_strlen($nombreJornada) > 50) {

                    echo '3';

                    break;
                }

                // Consultar si la jornada ya existe
                $query = "SELECT idjornada
                          FROM jornadas
                          WHERE nombrejornada = ?";

                $resultQuery = $conexion->prepare($query);

                $resultQuery->bind_param("s", $nombreJornada);

                $resultQuery->execute();

                $vector = $resultQuery->get_result();

                // Verificar si existe la jornada
                if ($vector->num_rows > 0) {

                    $estado = '1'; // La jornada ya existe

                } else {

                    // Registrar nueva jornada
                    $query = "INSERT INTO jornadas (nombrejornada)
                              VALUES (?)";

                    $resultInsert = $conexion->prepare($query);

                    $resultInsert->bind_param("s", $nombreJornada);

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
        error_log('jornadasControl.php: ' . $e->getMessage());

        http_response_code(500);

        echo 'Error interno del servidor';
    }

} else {

    redirigirInicio();
}

?>
