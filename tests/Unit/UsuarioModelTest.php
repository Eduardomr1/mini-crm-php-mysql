<?php
declare(strict_types=1);

namespace Tests\Unit;

use PDO;
use PDOStatement;
use PHPUnit\Framework\TestCase;
use Usuario;

final class UsuarioModelTest extends TestCase
{
    public function testBuscarPorEmailUsesPreparedStatement(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([':email' => 'admin@crm.local'])
            ->willReturn(true);
        $stmt->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'email' => 'admin@crm.local', 'rol' => 'admin']);

        $pdo = $this->createMock(PDO::class);
        $pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM usuarios WHERE email = :email AND activo = 1 LIMIT 1')
            ->willReturn($stmt);

        $usuario = new Usuario($pdo);
        $found = $usuario->buscarPorEmail('admin@crm.local');

        $this->assertSame(1, $found['id']);
    }

    public function testRegistrarHashesPasswordWithBcryptAndEnforcesValidRole(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->callback(static function (array $params): bool {
                return $params[':nombre'] === 'Nuevo Agente'
                    && $params[':email'] === 'agente@crm.local'
                    && $params[':rol'] === 'agente'
                    && $params[':hash'] !== 'Secreta123!'
                    && password_verify('Secreta123!', $params[':hash']);
            }))
            ->willReturn(true);

        $pdo = $this->createMock(PDO::class);
        $pdo->expects($this->once())
            ->method('prepare')
            ->with($this->stringContains('INSERT INTO usuarios'))
            ->willReturn($stmt);

        $usuario = new Usuario($pdo);
        $this->assertTrue($usuario->registrar('Nuevo Agente', 'agente@crm.local', 'Secreta123!', 'superadmin_invalido'));
    }
}
