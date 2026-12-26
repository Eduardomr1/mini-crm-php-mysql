<?php
/**
 * Validacion y sanitizacion de datos de clientes y filtros de estado.
 */
class ClienteValidator
{
    public const ESTADOS_VALIDOS = [
        'nuevo',
        'contactado',
        'en_negociacion',
        'ganado',
        'perdido',
    ];

    public static function esEstadoValido(?string $estado): bool
    {
        return is_string($estado) && in_array($estado, self::ESTADOS_VALIDOS, true);
    }

    public static function normalizarFiltroEstado(?string $estado): ?string
    {
        if ($estado === null || $estado === '') {
            return null;
        }

        return self::esEstadoValido($estado) ? $estado : null;
    }

    /**
     * Valida y normaliza los campos de un cliente antes de persistir.
     *
     * @param array<string, mixed> $input
     * @return array{datos: array<string, mixed>, errores: list<string>}
     */
    public static function validar(array $input): array
    {
        $errores = [];

        $nombre = trim((string) ($input['nombre'] ?? ''));
        $empresa = trim((string) ($input['empresa'] ?? ''));
        $telefono = trim((string) ($input['telefono'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));
        $estado = isset($input['estado']) && $input['estado'] !== ''
            ? trim((string) $input['estado'])
            : 'nuevo';
        $valorRaw = $input['valor'] ?? $input['valor_estimado'] ?? '0';

        if ($nombre === '') {
            $errores[] = 'El nombre completo es obligatorio.';
        } elseif (mb_strlen($nombre, 'UTF-8') > 120) {
            $errores[] = 'El nombre no puede exceder 120 caracteres.';
        }

        if ($empresa !== '' && mb_strlen($empresa, 'UTF-8') > 150) {
            $errores[] = 'La empresa no puede exceder 150 caracteres.';
        }

        if ($telefono !== '') {
            if (mb_strlen($telefono, 'UTF-8') > 30) {
                $errores[] = 'El telefono no puede exceder 30 caracteres.';
            } elseif (!preg_match('/^[0-9+\-\s().]+$/', $telefono)) {
                $errores[] = 'El telefono contiene caracteres no permitidos.';
            }
        }

        if ($email === '') {
            $errores[] = 'El correo electronico es obligatorio.';
        } elseif (mb_strlen($email, 'UTF-8') > 150 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errores[] = 'El correo electronico no tiene un formato valido.';
        }

        if (!self::esEstadoValido($estado)) {
            $errores[] = 'El estado seleccionado no es valido.';
        }

        $valor = 0.0;
        if ($valorRaw !== '' && $valorRaw !== null) {
            if (!is_numeric($valorRaw)) {
                $errores[] = 'El valor estimado debe ser un numero valido.';
            } else {
                $valor = round((float) $valorRaw, 2);
                if ($valor < 0 || $valor > 99999999.99) {
                    $errores[] = 'El valor estimado debe estar entre 0 y 99,999,999.99.';
                }
            }
        }

        return [
            'datos' => [
                'nombre'   => $nombre,
                'empresa'  => $empresa,
                'telefono' => $telefono,
                'email'    => $email,
                'estado'   => self::esEstadoValido($estado) ? $estado : 'nuevo',
                'valor'    => $valor,
            ],
            'errores' => $errores,
        ];
    }
}
