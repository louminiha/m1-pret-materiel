<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;
use PDOException;

class PretController
{
    protected Pret $pret;
    protected Equipement $equipement;

    public function __construct()
    {
        $this->pret = new Pret();
        $this->equipement = new Equipement();
    }

    public function formulaire(): void
    {
        $equipements = $this->equipement->disponibles();
        $idSelectionne = filter_var(Flight::request()->query->id, FILTER_VALIDATE_INT);

        \afficher('formulaire', [
            'equipements' => $equipements,
            'valeurs' => [
                'emprunteur' => '',
                'email' => '',
                'equipement' => $idSelectionne !== false ? $idSelectionne : '',
                'remarques' => '',
                'date_sortie' => '',
                'date_retour' => '',
            ],
            'erreurs' => []
        ], 'Nouveau prêt');
    }

    public function retards(): void
    {
        \afficher('retards', [
            'prets' => $this->pret->enRetard(),
        ], 'Prêts en retard');
    }

    public function enregistrer(): void
    {
        $donnees = Flight::request()->data;
        $valeurs = [
            'emprunteur' => trim((string) ($donnees->emprunteur ?? '')),
            'email' => trim((string) ($donnees->email ?? '')),
            'equipement' => (int) ($donnees->equipement ?? 0),
            'remarques' => trim((string) ($donnees->remarques ?? '')),
            'date_sortie' => trim((string) ($donnees->date_sortie ?? '')),
            'date_retour' => trim((string) ($donnees->date_retour ?? ''))
        ];

        $erreurs = $this->pret->valider($valeurs);
        if (!empty($erreurs)) {
            $this->afficherFormulaire($valeurs, $erreurs);
            return;
        }
        try {
            $this->pret->enregistrer($valeurs);
            definir_message('Le prêt a été enregistré avec succès.');

            \rediriger('/equipements/' . $valeurs['equipement']);
        } catch (PDOException $exception) {
            error_log($exception->getMessage());

            $erreurs[] = "Une erreur est survenue lors de l'enregistrement du prêt.";
            $this->afficherFormulaire($valeurs, $erreurs);
        }
    }

    public function retour(string $id): void
    {
        $idPret = filter_var($id, FILTER_VALIDATE_INT);
        if ($idPret === false || $idPret < 1) {
            \erreur(404, 'Prêt introuvable.');
            return;
        }

        try {
            $idEquipement = $this->pret->rendre($idPret);
            definir_message('Le retour a été enregistré avec succès.');
            \rediriger('/equipements/' . $idEquipement);
        } catch (PDOException $exception) {
            error_log($exception->getMessage());

            \erreur(500, "Une erreur est survenue lors de l'enregistrement du retour.");
        }
    }

    private function afficherFormulaire(array $valeurs, array $erreurs): void
    {
        $equipements = $this->equipement->disponibles();

        \afficher('formulaire', [
            'equipements' => $equipements,
            'valeurs' => $valeurs,
            'erreurs' => $erreurs
        ], 'Nouveau prêt');
    }
}
