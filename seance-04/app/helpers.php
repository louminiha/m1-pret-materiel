<?php

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

    return rtrim((string) $chemin, '/') ?: '/';
}

function e(mixed $texte): string
{
    return htmlspecialchars((string) ($texte ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'text-bg-success',
        'Prêté' => 'text-bg-warning',
        'En panne' => 'text-bg-danger',
        default => 'text-bg-secondary',
    };
}

function url(string $chemin = ''): string
{
    if ($chemin === '' || $chemin === '/') {
        return '/';
    }

    return rtrim((string) $chemin, '/') ?: '/';
}

function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    extract($donnees, EXTR_SKIP);

    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();

    require RACINE . '/templates/layout.php';
}

function rediriger(string $adresse): void
{
    header('Location: ' . url($adresse), true, 303);
    exit;
}

function erreur(int $code, string $message): void
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    exit;
}
function definir_message(string $message): void
{
    $_SESSION['message_flash'] = $message;
}

function recuperer_message(): ?string
{
    $message = $_SESSION['message_flash'] ?? null;
    unset($_SESSION['message_flash']);

    return $message;
}