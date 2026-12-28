<?php

namespace App\Core;

class Router
{
    function repartir(string $methode, string $chemin, array $routes): void
    {
        $chemin_connu = false;

        foreach ($routes as [$methode_route, $motif, $action]) {
            // echo "Vérification de la route : méthode = $methode_route, motif = $motif, action = $action\n"; // Ligne de débogage
            $motif = preg_replace('/\{id\}/', '([0-9]+)', $motif);
            if (preg_match('#^' . $motif . '$#', $chemin, $trouve) !== 1) {
                continue;
            }
            $chemin_connu = true;

            if ($methode_route !== $methode) {
                continue;
            }

            array_shift($trouve);
            $action(...array_map('intval', $trouve));
            return;
        }

        if ($chemin_connu) {
            erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        erreur(404, 'Page introuvable.');
    }
}
