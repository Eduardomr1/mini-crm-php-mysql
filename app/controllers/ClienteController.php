<?php
class ClienteController
{
    private Cliente $modelo;

    public function __construct(?Cliente $modelo = null)
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?ruta=login');
            exit;
        }
        $this->modelo = $modelo ?? new Cliente();
    }

    public function index(): void
    {
        $estado = ClienteValidator::normalizarFiltroEstado(
            isset($_GET['estado']) ? (string) $_GET['estado'] : null
        );
        $clientes = $this->modelo->listarTodos($estado);
        require __DIR__ . '/../views/dashboard.php';
    }

    public function formulario(int $id = 0): void
    {
        $cliente = null;
        $errores = [];
        if ($id > 0) {
            $cliente = $this->modelo->obtenerPorId($id);
            if (!$cliente) {
                http_response_code(404);
                echo '404 - Cliente no encontrado';
                return;
            }
        }
        require __DIR__ . '/../views/formulario_cliente.php';
    }

    public function guardar(): void
    {
        if (!Security::verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo '403 - Token CSRF invalido';
            return;
        }

        $resultado = ClienteValidator::validar($_POST);
        if (!empty($resultado['errores'])) {
            http_response_code(422);
            $errores = $resultado['errores'];
            $cliente = array_merge($resultado['datos'], ['valor_estimado' => $resultado['datos']['valor']]);
            require __DIR__ . '/../views/formulario_cliente.php';
            return;
        }

        $datos = $resultado['datos'];
        $datos['creado_por'] = (int) $_SESSION['usuario_id'];
        $this->modelo->crear($datos);
        header('Location: index.php?ruta=dashboard');
        exit;
    }

    public function actualizar(int $id): void
    {
        if (!Security::verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo '403 - Token CSRF invalido';
            return;
        }

        if ($id <= 0) {
            http_response_code(400);
            echo '400 - Identificador de cliente invalido';
            return;
        }

        $resultado = ClienteValidator::validar($_POST);
        if (!empty($resultado['errores'])) {
            http_response_code(422);
            $errores = $resultado['errores'];
            $cliente = array_merge(
                $resultado['datos'],
                ['id' => $id, 'valor_estimado' => $resultado['datos']['valor']]
            );
            require __DIR__ . '/../views/formulario_cliente.php';
            return;
        }

        $this->modelo->actualizar($id, $resultado['datos']);
        header('Location: index.php?ruta=dashboard');
        exit;
    }

    public function eliminar(int $id): void
    {
        if (!Security::verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo '403 - Token CSRF invalido';
            return;
        }

        if ($id > 0) {
            $this->modelo->eliminar($id);
        }
        header('Location: index.php?ruta=dashboard');
        exit;
    }
}
