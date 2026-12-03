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

    $nombreEspecialidad      = trim(entrada($_POST, 'nombreEspecialidad'));
    $descripcionEspecialidad = trim(entrada($_POST, 'descripcionEspecialidad'));

    // Validar opción
    if ($opcion === '') {
        redirigirInicio();
    }

    try {

        switch ($opcion) {

            case 'cargarEspecialidades':

                // Verificar método POST
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

                    http_response_code(405);
                    echo '0';

                    break;
                }

                // Validar datos (nombre_especialidad es varchar(100), descripcion_especialidad es varchar(255) y puede ser NULL)
                if (
                    $nombreEspecialidad === '' || mb_strlen($nombreEspecialidad) > 100 ||
                    mb_strlen($descripcionEspecialidad) > 255
                ) {

                    echo '3';

                    break;
                }

                // Si la descripción viene vacía se guarda como NULL
                $descripcionGuardar = ($descripcionEspecialidad === '') ? null : $descripcionEspecialidad;

                // Consultar si la especialidad ya existe
                $query = "SELECT id_especialidad
                          FROM especialidades
                          WHERE nombre_especialidad = ?";

                $resultQuery = $conexion->prepare($query);

                $resultQuery->bind_param("s", $nombreEspecialidad);

                $resultQuery->execute();

                $vector = $resultQuery->get_result();

                // Verificar si existe la especialidad
                if ($vector->num_rows > 0) {

                    $estado = '1'; // La especialidad ya existe

                } else {

                    // Registrar nueva especialidad
                    $query = "INSERT INTO especialidades (nombre_especialidad, descripcion_especialidad)
                              VALUES (?, ?)";

                    $resultInsert = $conexion->prepare($query);

                    $resultInsert->bind_param("ss", $nombreEspecialidad, $descripcionGuardar);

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
        error_log('especialidadesControl.php: ' . $e->getMessage());

        http_response_code(500);

        echo 'Error interno del servidor';
    }

} else {

    redirigirInicio();
}

?>
