<?php
/**
 * Utilidades de seguridad: escape XSS, CSRF, sesiones seguras y cabeceras HTTP.
 */
class Security
{
    public static function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function isHttps(array $server = null): bool
    {
        $srv = $server ?? $_SERVER;

        if (!empty($srv['HTTPS']) && strtolower((string) $srv['HTTPS']) !== 'off') {
            return true;
        }
        if (isset($srv['SERVER_PORT']) && (int) $srv['SERVER_PORT'] === 443) {
            return true;
        }
        if (!empty($srv['HTTP_X_FORWARDED_PROTO']) && strtolower((string) $srv['HTTP_X_FORWARDED_PROTO']) === 'https') {
            return true;
        }

        return false;
    }

    public static function startSecureSession(?bool $forceSecure = null): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');

        $secure = $forceSecure ?? self::isHttps();

        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'domain'   => '',
            'secure'   => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_start();
    }

    public static function regenerateSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    public static function destroySession(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies') && session_status() === PHP_SESSION_ACTIVE) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                [
                    'expires'  => time() - 42000,
                    'path'     => $params['path'] ?: '/',
                    'domain'   => $params['domain'] ?: '',
                    'secure'   => (bool) $params['secure'],
                    'httponly' => (bool) $params['httponly'],
                    'samesite' => $params['samesite'] ?: 'Lax',
                ]
            );
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function csrfField(): string
    {
        $token = self::e(self::csrfToken());
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    public static function verifyCsrfToken(?string $token): bool
    {
        if (!is_string($token) || $token === '') {
            return false;
        }
        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function getSecurityHeaders(): array
    {
        return [
            'X-Frame-Options'        => 'DENY',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy'        => 'strict-origin-when-cross-origin',
            'Permissions-Policy'     => 'geolocation=(), microphone=(), camera=()',
            'Content-Security-Policy' => "default-src 'self'; "
                . "style-src 'self' 'unsafe-inline' https://stackpath.bootstrapcdn.com; "
                . "script-src 'self' https://code.jquery.com https://cdn.jsdelivr.net https://stackpath.bootstrapcdn.com; "
                . "img-src 'self' data:; "
                . "font-src 'self' https://stackpath.bootstrapcdn.com; "
                . "frame-ancestors 'none'; "
                . "base-uri 'self'; "
                . "form-action 'self'",
        ];
    }

    public static function sendSecurityHeaders(): void
    {
        if (headers_sent()) {
            return;
        }

        foreach (self::getSecurityHeaders() as $name => $value) {
            header("{$name}: {$value}");
        }
    }
}
