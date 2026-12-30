<?php

function chemin_courant(): string
{
    $chemin = parse_url(Flight::request()->url, PHP_URL_PATH);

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

function afficher(string $gabarit, array $donnees = [], string $titre = ''): void
{
    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', [
        'titre' => $titre
    ]);
}

function rediriger(string $adresse): void
{
    Flight::redirect(url($adresse));
}

function erreur(int $code, string $message): void
{
    ob_start();
    afficher('erreur', [
        'code' => $code,
        'message' => $message
    ], 'Erreur ' . $code);
    $contenu = ob_get_clean();

    Flight::halt($code, $contenu);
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