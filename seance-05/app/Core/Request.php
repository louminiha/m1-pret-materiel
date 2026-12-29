<?php

namespace App\Core;

class Request
{

    public static function methode(): string
    {
        return $_SERVER['REQUEST_METHOD'] ?? 'GET';
    }


    public static function chemin(): string
    {
        $chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

        return rtrim($chemin ?: '/', '/') ?: '/';
    }

    public static function get(string $cle): string
    {
        return trim((string) ($_GET[$cle] ?? ''));
    }

    public static function post(string $cle): string
    {
        return trim((string) ($_POST[$cle] ?? ''));
    }
}