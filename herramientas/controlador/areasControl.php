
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

    $txtArea = trim(entrada($_POST, 'txtArea'));

    // Centro de formación al que pertenece el área (columna idCentro_FK)
    $idCentro = (int) entrada($_POST, 'idCentro_FK');

    // Validar opción
    if ($opcion === '') {
        redirigirInicio();
    }

    try {

        switch ($opcion) {

            case 'cargarAreas':

                // Verificar método POST
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

                    http_response_code(405);
                    echo '0';

                    break;
                }

                // Validar que el nombre del área no esté vacío
                if ($txtArea === '' || $idCentro <= 0) {

                    echo '3';

                    break;
                }

                // Consultar si el área ya existe
                $query = "SELECT nombreArea
                          FROM area
                          WHERE nombreArea = ?";

                $resultQuery = $conexion->prepare($query);

                $resultQuery->bind_param("s", $txtArea);

                $resultQuery->execute();

                $vector = $resultQuery->get_result();

                // Verificar si existe el área
                if ($vector->num_rows > 0) {

                    $estado = '1'; // El área ya existe

                } else {

                    // Registrar nueva área
                    $query = "INSERT INTO area (nombreArea, idCentro_FK)
                              VALUES (?, ?)";

                    $resultInsert = $conexion->prepare($query);

                    $resultInsert->bind_param("si", $txtArea, $idCentro);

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
        error_log('areasControl.php: ' . $e->getMessage());

        http_response_code(500);

        echo 'Error interno del servidor: ' . $e->getMessage(); // TEMPORAL: quitar después de depurar
    }

} else {

    redirigirInicio();
}

?>
