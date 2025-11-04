<?php
namespace App\Core;

class Helpers
{
    public static function jsonResponse($data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function generateShortCode(int $length = 6): string
    {
        $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $max = strlen($chars) - 1;
        $bytes = random_bytes($length);
        $code = '';

        for ($i = 0; $i < $length; $i++) {
            $code .= $chars[ord($bytes[$i]) % ($max + 1)];
        }

        return $code;
    }

    public static function isValidUrl(string $url): bool
    {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }
}
