<?php

namespace App\Core;

class Router
{
    private Controller $controleur;

    public function __construct()
    {
        $this->controleur = new Controller(new Request());
    }
    public function repartir(string $methode, string $chemin, array $routes): void
    {
        $chemin_connu = false;

        foreach ($routes as [$methode_route, $motif, $action]) {

            $motif = preg_replace('/\{id\}/', '([0-9]+)', $motif);

            if (preg_match('#^' . $motif . '$#', $chemin, $trouve) !== 1) {
                continue;
            }

            $chemin_connu = true;

            if ($methode_route !== $methode) {
                continue;
            }

            array_shift($trouve);
            $parametres = array_map('intval', $trouve);
            [$nomControleur, $nomMethode] = $action;
            $controleur = new $nomControleur(new Request());
            $controleur->$nomMethode(...$parametres);
            return;
        }

        if ($chemin_connu) {
            $this->controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        $this->controleur->erreur(404, 'Page introuvable.');
    }
}
