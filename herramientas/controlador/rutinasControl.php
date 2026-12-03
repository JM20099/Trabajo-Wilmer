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

    function cerrarSesion(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {

            $p = session_get_cookie_params();

            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $p['path'],
                'domain' => $p['domain'],
                'secure' => $p['secure'],
                'httponly' => $p['httponly'],
                'samesite' => $p['samesite'] ?: 'Lax',
            ]);
        }

        session_destroy();
    }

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

    $nombresRutina    = trim(entrada($_POST, 'nombresRutina'));
    $idEntrenador = (int) entrada($_POST, 'idEntrenador');
    $idNivel      = (int) entrada($_POST, 'idNivel');

    // Validar opción
    if ($opcion === '') {
        redirigirInicio();
    }

    try {

        switch ($opcion) {

            case 'cargarRutinas':

                // Verificar método POST
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

                    http_response_code(405);
                    echo '0';

                    break;
                }

                // Validar datos obligatorios (nombrerutina es varchar(100))
                if ($nombresRutina === '' || mb_strlen($nombresRutina) > 100 || $idEntrenador <= 0 || $idNivel <= 0) {

                    echo '3';

                    break;
                }

                // Consultar si la rutina ya existe para ese entrenador
                $query = "SELECT idrutina
                          FROM rutinas
                          WHERE nombrerutina = ?
                          AND identrenador = ?";

                $resultQuery = $conexion->prepare($query);

                $resultQuery->bind_param("si", $nombresRutina, $idEntrenador);

                $resultQuery->execute();

                $vector = $resultQuery->get_result();

                // Verificar si existe la rutina
                if ($vector->num_rows > 0) {

                    $estado = '1'; // La rutina ya existe

                } else {

                    // Registrar nueva rutina
                    $query = "INSERT INTO rutinas (nombrerutina, identrenador, idnivel)
                              VALUES (?, ?, ?)";

                    $resultInsert = $conexion->prepare($query);

                    $resultInsert->bind_param("sii", $nombresRutina, $idEntrenador, $idNivel);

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
        error_log('rutinasControl.php: ' . $e->getMessage());

        http_response_code(500);

        echo 'Error interno del servidor';
    }

} else {

    redirigirInicio();
}

?>