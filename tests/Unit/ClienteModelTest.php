<?php
declare(strict_types=1);

namespace Tests\Unit;

use Cliente;
use PDO;
use PDOStatement;
use PHPUnit\Framework\TestCase;

final class ClienteModelTest extends TestCase
{
    public function testListarTodosUsesPreparedStatementWithValidEstado(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([':estado' => 'ganado'])
            ->willReturn(true);
        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([['id' => 1, 'nombre' => 'Roberto', 'estado' => 'ganado']]);

        $pdo = $this->createMock(PDO::class);
        $pdo->expects($this->once())
            ->method('prepare')
            ->with($this->stringContains('WHERE c.estado = :estado'))
            ->willReturn($stmt);

        $modelo = new Cliente($pdo);
        $rows = $modelo->listarTodos('ganado');

        $this->assertCount(1, $rows);
        $this->assertSame('Roberto', $rows[0]['nombre']);
    }

    public function testListarTodosIgnoresInvalidEstadoFilter(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([])
            ->willReturn(true);
        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([]);

        $pdo = $this->createMock(PDO::class);
        $pdo->expects($this->once())
            ->method('prepare')
            ->with($this->logicalNot($this->stringContains('WHERE')))
            ->willReturn($stmt);

        $modelo = new Cliente($pdo);
        $this->assertSame([], $modelo->listarTodos("nuevo' OR 1=1--"));
    }

    public function testCrearBindsAllParameters(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([
                ':nombre'     => 'Ana',
                ':empresa'    => 'Acme',
                ':telefono'   => '6621112222',
                ':email'      => 'ana@acme.test',
                ':estado'     => 'nuevo',
                ':valor'      => 1000.0,
                ':creado_por' => 2,
            ])
            ->willReturn(true);

        $pdo = $this->createMock(PDO::class);
        $pdo->expects($this->once())
            ->method('prepare')
            ->with($this->stringContains('INSERT INTO clientes'))
            ->willReturn($stmt);

        $modelo = new Cliente($pdo);
        $this->assertTrue($modelo->crear([
            'nombre'     => 'Ana',
            'empresa'    => 'Acme',
            'telefono'   => '6621112222',
            'email'      => 'ana@acme.test',
            'estado'     => 'nuevo',
            'valor'      => 1000.0,
            'creado_por' => 2,
        ]));
    }

    public function testEliminarUsesPreparedStatement(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([':id' => 42])
            ->willReturn(true);

        $pdo = $this->createMock(PDO::class);
        $pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM clientes WHERE id = :id')
            ->willReturn($stmt);

        $modelo = new Cliente($pdo);
        $this->assertTrue($modelo->eliminar(42));
    }
}
