<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    protected Equipement $equipement;
    protected Pret $pret;

    public function __construct()
    {
        $this->equipement = new Equipement();
        $this->pret = new Pret();
    }

    public function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));

        $equipements = $this->equipement->tous($recherche);

        \afficher('liste', [
            'equipements' => $equipements,
            'recherche' => $recherche
        ], 'Équipements');
    }

    public function detail(string $id): void
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            \erreur(404, 'Équipement introuvable.');
            return;
        }

        $equipement = $this->equipement->trouver($id);

        if (!$equipement) {
            \erreur(404, 'Équipement introuvable.');
            return;
        }

        \afficher('detail', [
            'equipement' => $equipement,
            'prets' => $this->pret->historiqueEquipement($id),
        ], 'Détail équipement');
    }

    public function apiListe(): void
    {
        $equipements = $this->equipement->tous();

        Flight::json([
            'code' => 200,
            'success' => true,
            'message' => 'Liste des équipements récupérée avec succès.',
            'data' => $equipements
        ], 200);
    }

    public function apiDetail(string $id): void
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            Flight::json([
                'code' => 404,
                'success' => false,
                'message' => 'Équipement introuvable.',
                'data' => null
            ], 404);
            return;
        }

        $equipement = $this->equipement->trouver($id);
        if ($equipement === false) {
            Flight::json([
                'code' => 404,
                'success' => false,
                'message' => 'Équipement introuvable.',
                'data' => null
            ], 404);
            return;
        }

        Flight::json([
            'code' => 200,
            'success' => true,
            'message' => 'Détail de l\'équipement récupéré avec succès.',
            'data' => $equipement
        ], 200);
    }
}
