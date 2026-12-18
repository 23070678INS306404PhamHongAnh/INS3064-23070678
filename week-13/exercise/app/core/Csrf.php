<?php
final class Csrf
{
    public static function token(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function validate(): void
    {
        $submitted = $_POST['csrf'] ?? null;
        if (!is_string($submitted) || !hash_equals(self::token(), $submitted)) {
            http_response_code(403);
            exit('403 Forbidden. Invalid or missing CSRF token. Reload the form and try again.');
        }
    }
}
