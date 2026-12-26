<?php
class Cliente
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::obtenerConexion();
    }

    public function listarTodos(?string $filtroEstado = null): array
    {
        $sql = 'SELECT c.*, u.nombre AS agente_nombre FROM clientes c JOIN usuarios u ON c.creado_por = u.id';
        $params = [];

        $estadoValido = ClienteValidator::normalizarFiltroEstado($filtroEstado);
        if ($estadoValido !== null) {
            $sql .= ' WHERE c.estado = :estado';
            $params[':estado'] = $estadoValido;
        }
        $sql .= ' ORDER BY c.actualizado_en DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id)
    {
        $stmt = $this->db->prepare('SELECT * FROM clientes WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function crear(array $datos): bool
    {
        $sql = 'INSERT INTO clientes (nombre, empresa, telefono, email, estado, valor_estimado, creado_por) '
            . 'VALUES (:nombre, :empresa, :telefono, :email, :estado, :valor, :creado_por)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre'     => $datos['nombre'],
            ':empresa'    => $datos['empresa'],
            ':telefono'   => $datos['telefono'],
            ':email'      => $datos['email'],
            ':estado'     => $datos['estado'],
            ':valor'      => $datos['valor'],
            ':creado_por' => (int) $datos['creado_por'],
        ]);
    }

    public function actualizar(int $id, array $datos): bool
    {
        $sql = 'UPDATE clientes SET nombre = :nombre, empresa = :empresa, telefono = :telefono, '
            . 'email = :email, estado = :estado, valor_estimado = :valor WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'       => $id,
            ':nombre'   => $datos['nombre'],
            ':empresa'  => $datos['empresa'],
            ':telefono' => $datos['telefono'],
            ':email'    => $datos['email'],
            ':estado'   => $datos['estado'],
            ':valor'    => $datos['valor'],
        ]);
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM clientes WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
