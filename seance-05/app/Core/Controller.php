<?php

namespace App\Core;

class Controller
{
    protected Request $requete;

    public function __construct(Request $requete)
    {
        $this->requete = $requete;
    }

    protected function vue(string $nom, array $donnees = [], string $titre = ''): void
    {
        \vue($nom, $donnees, $titre);
    }

    protected function rediriger(string $chemin): void
    {
        header('Location: ' . $chemin, true, 303);
        exit;
    }

    public function erreur(int $code, string $message): void
    {
        http_response_code($code);

        $this->vue('erreur', [
            'code' => $code,
            'message' => $message
        ], 'Erreur ' . $code);
    }
}