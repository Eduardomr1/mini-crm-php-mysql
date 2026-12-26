<?php
class AuthController
{
    private Usuario $modeloUsuario;

    public function __construct(?Usuario $modeloUsuario = null)
    {
        $this->modeloUsuario = $modeloUsuario ?? new Usuario();
    }

    public function mostrarLogin(): void
    {
        if (isset($_SESSION['usuario_id'])) {
            header('Location: index.php?ruta=dashboard');
            exit;
        }
        require __DIR__ . '/../views/login.php';
    }

    public function iniciarSesion(): void
    {
        if (!Security::verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            $error = 'Token de seguridad invalido. Recargue la pagina e intente nuevamente.';
            require __DIR__ . '/../views/login.php';
            return;
        }

        $email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
        $password = (string) ($_POST['password'] ?? '');

        if ($email !== false && $password !== '') {
            $usuario = $this->modeloUsuario->buscarPorEmail($email);

            if ($usuario && password_verify($password, $usuario['password_hash'])) {
                Security::regenerateSession();
                $_SESSION['usuario_id'] = (int) $usuario['id'];
                $_SESSION['usuario_nombre'] = (string) $usuario['nombre'];
                $_SESSION['usuario_rol'] = (string) $usuario['rol'];
                header('Location: index.php?ruta=dashboard');
                exit;
            }
        }

        $error = 'Credenciales invalidas o cuenta inactiva';
        require __DIR__ . '/../views/login.php';
    }

    public function cerrarSesion(): void
    {
        if (!Security::verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo '403 - Token CSRF invalido';
            exit;
        }

        Security::destroySession();
        header('Location: index.php?ruta=login');
        exit;
    }
}
