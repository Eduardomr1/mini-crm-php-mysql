<?php
require_once __DIR__ . '/../app/core/Security.php';
require_once __DIR__ . '/../app/core/ClienteValidator.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/models/Usuario.php';
require_once __DIR__ . '/../app/models/Cliente.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/ClienteController.php';

Security::sendSecurityHeaders();
Security::startSecureSession();

$ruta = isset($_GET['ruta']) ? trim((string) $_GET['ruta'], '/') : 'dashboard';
$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    switch ($ruta) {
        case 'login':
            $auth = new AuthController();
            if ($metodo === 'POST') {
                $auth->iniciarSesion();
            } else {
                $auth->mostrarLogin();
            }
            break;

        case 'logout':
            if ($metodo !== 'POST') {
                http_response_code(405);
                header('Allow: POST');
                echo '405 - Metodo no permitido';
                break;
            }
            $auth = new AuthController();
            $auth->cerrarSesion();
            break;

        case 'clientes':
        case 'dashboard':
            $controller = new ClienteController();
            $controller->index();
            break;

        case 'clientes/crear':
            $controller = new ClienteController();
            if ($metodo === 'POST') {
                $controller->guardar();
            } else {
                $controller->formulario();
            }
            break;

        case 'clientes/editar':
            $controller = new ClienteController();
            $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
            if ($metodo === 'POST') {
                $controller->actualizar($id);
            } else {
                $controller->formulario($id);
            }
            break;

        case 'clientes/eliminar':
            if ($metodo !== 'POST') {
                http_response_code(405);
                header('Allow: POST');
                echo '405 - Metodo no permitido';
                break;
            }
            $controller = new ClienteController();
            $id = isset($_POST['id']) ? (int) $_POST['id'] : (isset($_GET['id']) ? (int) $_GET['id'] : 0);
            $controller->eliminar($id);
            break;

        default:
            http_response_code(404);
            echo '404 - Pagina no encontrada';
            break;
    }
} catch (RuntimeException $e) {
    error_log('Error de aplicacion: ' . $e->getMessage());
    http_response_code(500);
    echo '500 - Error interno del servidor';
}
