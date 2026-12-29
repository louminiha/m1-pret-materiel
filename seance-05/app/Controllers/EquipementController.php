<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    protected Equipement $equipement;
    protected Pret $pret;

    public function __construct(Request $requete)
    {
        parent::__construct($requete);
        $this->equipement = new Equipement();
        $this->pret = new Pret();
    }

    public function liste(): void
    {
        $recherche = $this->requete->get('search');

        $equipements = $this->equipement->tous($recherche);

        $this->vue('liste', [
            'equipements' => $equipements,
            'recherche' => $recherche
        ], 'Équipements');
    }

    public function detail(int $id): void
    {
        $equipement = $this->equipement->trouver($id);

        if (!$equipement) {
            $this->erreur(404, 'Équipement introuvable.');
            return;
        }

        $this->vue('detail', [
            'equipement' => $equipement,
            'prets' => $this->pret->historiqueEquipement($id),
        ], 'Détail équipement');
    }
}