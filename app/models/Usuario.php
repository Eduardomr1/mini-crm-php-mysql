<?php
class Usuario
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::obtenerConexion();
    }

    public function buscarPorEmail(string $email)
    {
        $stmt = $this->db->prepare('SELECT * FROM usuarios WHERE email = :email AND activo = 1 LIMIT 1');
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    public function registrar(string $nombre, string $email, string $password, string $rol = 'agente'): bool
    {
        $rolValido = in_array($rol, ['admin', 'agente'], true) ? $rol : 'agente';
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare(
            'INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES (:nombre, :email, :hash, :rol)'
        );
        return $stmt->execute([
            ':nombre' => $nombre,
            ':email'  => $email,
            ':hash'   => $hash,
            ':rol'    => $rolValido,
        ]);
    }
}
