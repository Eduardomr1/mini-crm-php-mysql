<?php
/**
 * Conexion a base de datos mediante PDO Singleton con soporte de inyeccion para pruebas.
 */
class Database
{
    private static ?self $instancia = null;
    private static ?PDO $conexionInyectada = null;
    private PDO $pdo;

    private function __construct()
    {
        $host = self::env('DB_HOST', '127.0.0.1');
        $port = self::env('DB_PORT', '3306');
        $db   = self::env('DB_NAME', 'mini_crm');
        $user = self::env('DB_USER', 'root');
        $pass = self::env('DB_PASS', '');
        $charset = 'utf8mb4';

        $dsn = "mysql:host={$host};port={$port};dbname={$db};charset={$charset}";
        $opciones = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->pdo = new PDO($dsn, $user, $pass, $opciones);
        } catch (PDOException $e) {
            error_log('Error en conexion a base de datos: ' . $e->getMessage());
            throw new RuntimeException('No se pudo establecer conexion con la base de datos.');
        }
    }

    private static function env(string $key, string $default): string
    {
        if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
            return (string) $_ENV[$key];
        }
        $value = getenv($key);
        if ($value !== false && $value !== '') {
            return (string) $value;
        }
        return $default;
    }

    public static function obtenerConexion(): PDO
    {
        if (self::$conexionInyectada !== null) {
            return self::$conexionInyectada;
        }

        if (self::$instancia === null) {
            self::$instancia = new self();
        }

        return self::$instancia->pdo;
    }

    public static function establecerConexion(?PDO $pdo): void
    {
        self::$conexionInyectada = $pdo;
        if ($pdo === null) {
            self::$instancia = null;
        }
    }
}
