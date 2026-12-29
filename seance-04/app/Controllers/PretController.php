<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Equipement;
use App\Models\Pret;
use PDOException;

class PretController extends Controller
{
    protected Pret $pret;
    protected Equipement $equipement;

    public function __construct(Request $requete)
    {
        parent::__construct($requete);
        $this->pret = new Pret();
        $this->equipement = new Equipement();
    }

    public function formulaire(): void
    {
        $equipements = $this->equipement->disponibles();
        $idSelectionne = filter_var($this->requete->get('id'), FILTER_VALIDATE_INT);

        $this->vue('formulaire', [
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
        $this->vue('retards', [
            'prets' => $this->pret->enRetard(),
        ], 'Prêts en retard');
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur' => $this->requete->post('emprunteur'),
            'email' => $this->requete->post('email'),
            'equipement' => (int) $this->requete->post('equipement'),
            'remarques' => $this->requete->post('remarques'),
            'date_sortie' => $this->requete->post('date_sortie'),
            'date_retour' => $this->requete->post('date_retour')
        ];

        $erreurs = $this->pret->valider($valeurs);
        if (!empty($erreurs)) {
            $this->afficherFormulaire($valeurs, $erreurs);
            return;
        }
        try {
            $this->pret->enregistrer($valeurs);
            definir_message('Le prêt a été enregistré avec succès.');

            $this->rediriger('/equipements/' . $valeurs['equipement']);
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
            $this->erreur(404, 'Prêt introuvable.');
            return;
        }

        try {
            $idEquipement =  $this->pret->rendre($idPret);
            definir_message('Le retour a été enregistré avec succès.');
            rediriger('/equipements/' . $idEquipement);
        } catch (PDOException $exception) {
            error_log($exception->getMessage());

            $this->erreur(500, "Une erreur est survenue lors de l'enregistrement du retour.");
        }
    }

    private function afficherFormulaire(array $valeurs, array $erreurs): void
    {
        $equipements = $this->equipement->disponibles();

        $this->vue('formulaire', [
            'equipements' => $equipements,
            'valeurs' => $valeurs,
            'erreurs' => $erreurs
        ], 'Nouveau prêt');
    }
}
