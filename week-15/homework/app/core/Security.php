<?php
final class Security
{
    public static function headers(): void
    {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header("Content-Security-Policy: default-src 'self'; style-src 'self'; script-src 'self' https://code.jquery.com; frame-ancestors 'none'; form-action 'self'; base-uri 'none'");
    }
}
