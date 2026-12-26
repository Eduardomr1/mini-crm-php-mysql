<?php
declare(strict_types=1);

namespace Tests\Unit;

use ClienteValidator;
use PHPUnit\Framework\TestCase;

final class ClienteValidatorTest extends TestCase
{
    public function testValidClientePassesValidation(): void
    {
        $result = ClienteValidator::validar([
            'nombre'   => '  Laura Mendoza  ',
            'empresa'  => 'Tech Norte SA',
            'telefono' => '+52 (662) 123-4567',
            'email'    => 'laura@technorte.mx',
            'estado'   => 'en_negociacion',
            'valor'    => '12500.556',
        ]);

        $this->assertSame([], $result['errores']);
        $this->assertSame('Laura Mendoza', $result['datos']['nombre']);
        $this->assertSame('Tech Norte SA', $result['datos']['empresa']);
        $this->assertSame('en_negociacion', $result['datos']['estado']);
        $this->assertSame(12500.56, $result['datos']['valor']);
    }

    public function testRejectsMissingRequiredFieldsAndInvalidEmail(): void
    {
        $result = ClienteValidator::validar([
            'nombre' => '   ',
            'email'  => 'correo-invalido',
            'estado' => 'nuevo',
        ]);

        $this->assertCount(2, $result['errores']);
    }

    public function testRejectsInvalidEstadoAndSuspiciousStrings(): void
    {
        $result = ClienteValidator::validar([
            'nombre' => 'Cliente Test',
            'email'  => 'test@example.com',
            'estado' => "nuevo' OR '1'='1",
        ]);

        $this->assertNotEmpty($result['errores']);
        $this->assertSame('nuevo', $result['datos']['estado']);
    }

    public function testRejectsNegativeOrNonNumericValor(): void
    {
        $negativo = ClienteValidator::validar([
            'nombre' => 'Cliente Test',
            'email'  => 'test@example.com',
            'valor'  => '-50',
        ]);
        $this->assertNotEmpty($negativo['errores']);

        $texto = ClienteValidator::validar([
            'nombre' => 'Cliente Test',
            'email'  => 'test@example.com',
            'valor'  => 'abc',
        ]);
        $this->assertNotEmpty($texto['errores']);
    }

    public function testRejectsInvalidTelefonoCharacters(): void
    {
        $result = ClienteValidator::validar([
            'nombre'   => 'Cliente Test',
            'email'    => 'test@example.com',
            'telefono' => '<script>123</script>',
        ]);

        $this->assertNotEmpty($result['errores']);
    }

    public function testNormalizarFiltroEstadoAllowlist(): void
    {
        $this->assertNull(ClienteValidator::normalizarFiltroEstado(null));
        $this->assertNull(ClienteValidator::normalizarFiltroEstado(''));
        $this->assertNull(ClienteValidator::normalizarFiltroEstado('invalido'));
        $this->assertNull(ClienteValidator::normalizarFiltroEstado("ganado; DROP TABLE clientes;"));
        $this->assertSame('ganado', ClienteValidator::normalizarFiltroEstado('ganado'));
        $this->assertSame('en_negociacion', ClienteValidator::normalizarFiltroEstado('en_negociacion'));
    }
}
