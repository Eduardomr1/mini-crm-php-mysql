<?php
declare(strict_types=1);

namespace Tests\Integration;

use Cliente;
use Database;
use PDO;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Usuario;

final class DatabaseIntegrationTest extends TestCase
{
    private ?PDO $pdo = null;

    protected function setUp(): void
    {
        if (getenv('RUN_DB_TESTS') !== '1') {
            $this->markTestSkipped('Integracion MySQL omitida (define RUN_DB_TESTS=1 para ejecutarla).');
        }

        try {
            Database::establecerConexion(null);
            $this->pdo = Database::obtenerConexion();
            $this->pdo->beginTransaction();
        } catch (RuntimeException $e) {
            $this->markTestSkipped('No hay instancia MySQL disponible: ' . $e->getMessage());
        }
    }

    protected function tearDown(): void
    {
        if ($this->pdo !== null && $this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
        Database::establecerConexion(null);
    }

    public function testUsuarioYClienteCrudCompletoEnMysql(): void
    {
        $usuarioModel = new Usuario($this->pdo);
        $clienteModel = new Cliente($this->pdo);

        $emailUsuario = 'test_' . bin2hex(random_bytes(4)) . '@crm.local';
        $this->assertTrue($usuarioModel->registrar('Agente CI', $emailUsuario, 'ClaveSegura2026!', 'agente'));

        $usuario = $usuarioModel->buscarPorEmail($emailUsuario);
        $this->assertIsArray($usuario);
        $this->assertTrue(password_verify('ClaveSegura2026!', $usuario['password_hash']));

        $this->assertTrue($clienteModel->crear([
            'nombre'     => 'Prospecto CI',
            'empresa'    => 'Empresa Demo',
            'telefono'   => '6620001111',
            'email'      => 'prospecto@demo.test',
            'estado'     => 'nuevo',
            'valor'      => 5500.00,
            'creado_por' => (int) $usuario['id'],
        ]));

        $nuevoId = (int) $this->pdo->lastInsertId();
        $obtenido = $clienteModel->obtenerPorId($nuevoId);
        $this->assertIsArray($obtenido);
        $this->assertSame('Prospecto CI', $obtenido['nombre']);

        $this->assertTrue($clienteModel->actualizar($nuevoId, [
            'nombre'   => 'Prospecto Actualizado',
            'empresa'  => 'Empresa Demo',
            'telefono' => '6620001111',
            'email'    => 'prospecto@demo.test',
            'estado'   => 'ganado',
            'valor'    => 9200.50,
        ]));

        $actualizado = $clienteModel->obtenerPorId($nuevoId);
        $this->assertSame('ganado', $actualizado['estado']);

        $ganados = $clienteModel->listarTodos('ganado');
        $idsGanados = array_map('intval', array_column($ganados, 'id'));
        $this->assertContains($nuevoId, $idsGanados);

        $this->assertTrue($clienteModel->eliminar($nuevoId));
        $this->assertFalse($clienteModel->obtenerPorId($nuevoId));
    }
}
