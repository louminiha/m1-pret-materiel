<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Pret
{
    protected PDO $pdo;
    private int $nbJours = 14;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connexion();
    }
    public function deEquipement(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM prets
             WHERE equipement_id = :id
             AND date_retour_effective IS NULL'
        );

        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    public function historiqueEquipement(int $id): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM prets
             WHERE equipement_id = :id
             ORDER BY date_sortie DESC, id DESC'
        );
        $stmt->execute(['id' => $id]);

        return $stmt->fetchAll();
    }

    public function enRetard(): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT p.*, e.reference, e.designation
             FROM prets p
             JOIN equipements e ON e.id = p.equipement_id
             WHERE p.date_retour_effective IS NULL
               AND p.date_retour_prevue < :aujourdhui
             ORDER BY p.date_retour_prevue ASC, p.id ASC'
        );
        $stmt->execute(['aujourdhui' => date('Y-m-d')]);

        return $stmt->fetchAll();
    }

    public  function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = "Veuillez saisir le nom de l'emprunteur.";
        }

        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'Veuillez saisir une adresse e-mail valide.';
        }

        if ($valeurs['equipement'] <= 0) {
            $erreurs[] = 'Veuillez sélectionner un équipement.';
        } else {
            $stmt = $this->pdo->prepare(
                'SELECT etat FROM equipements WHERE id = :id'
            );
            $stmt->execute(['id' => $valeurs['equipement']]);
            $equipement = $stmt->fetch();

            if ($equipement === false || $equipement['etat'] !== 'Disponible') {
                $erreurs[] = "Cet équipement n'est plus disponible.";
            }
        }

        if ($valeurs['remarques'] === '') {
            $erreurs[] = 'Veuillez saisir des remarques.';
        }

        if ($valeurs['date_sortie'] === '') {
            $erreurs[] = 'Veuillez saisir une date de sortie.';
        }

        if ($valeurs['date_retour'] === '') {
            $erreurs[] = 'Veuillez saisir une date de retour.';
        }

        if (
            $valeurs['date_sortie'] !== ''
            && $valeurs['date_retour'] !== ''
        ) {
            if ($valeurs['date_retour'] < $valeurs['date_sortie']) {
                $erreurs[] = 'La date de retour ne peut pas être antérieure à la date de sortie.';
            } else {
                $dateSortie = new \DateTime($valeurs['date_sortie']);
                $dateRetour = new \DateTime($valeurs['date_retour']);

                $duree = $dateSortie->diff($dateRetour)->days;

                if ($duree > $this->nbJours) {
                    $erreurs[] = "La durée du prêt ne peut pas dépasser {$this->nbJours} jours.";
                }
            }
        }
        return $erreurs;
    }

    public function enregistrer(array $valeurs): void
    {
        $pdo = $this->pdo;
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                "SELECT id FROM equipements
                 WHERE id = :id AND etat = 'Disponible'"
            );

            $stmt->execute(['id' => $valeurs['equipement']]);

            if ($stmt->fetch() === false) {
                throw new \RuntimeException(
                    "Cet équipement n'est plus disponible."
                );
            }

            $stmt = $pdo->prepare(
                'INSERT INTO prets
                    (equipement_id, emprunteur, email, date_sortie,
                     date_retour_prevue, remarques)
                 VALUES
                    (:equipement_id, :emprunteur, :email, :date_sortie,
                     :date_retour, :remarques)'
            );

            $stmt->execute([
                'equipement_id' => $valeurs['equipement'],
                'emprunteur' => $valeurs['emprunteur'],
                'email' => $valeurs['email'],
                'date_sortie' => $valeurs['date_sortie'],
                'date_retour' => $valeurs['date_retour'],
                'remarques' => $valeurs['remarques'],
            ]);

            $stmt = $pdo->prepare(
                "UPDATE equipements SET etat = 'Prêté' WHERE id = :id"
            );

            $stmt->execute(['id' => $valeurs['equipement']]);

            $pdo->commit();
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $exception;
        }
    }


    public  function rendre(int $id): int
    {
        $pdo = $this->pdo;

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'SELECT * FROM prets WHERE id = :id'
            );

            $stmt->execute(['id' => $id]);

            $pret = $stmt->fetch();

            if ($pret === false) {
                throw new \RuntimeException('Prêt introuvable.');
            }

            if ($pret['date_retour_effective'] !== null) {
                $pdo->commit();
                return (int) $pret['equipement_id'];
            }

            $idEquipement = (int) $pret['equipement_id'];

            $stmt = $pdo->prepare(
                'UPDATE prets
                 SET date_retour_effective = :date_retour
                 WHERE id = :id'
            );

            $stmt->execute([
                'date_retour' => date('Y-m-d'),
                'id' => $id
            ]);

            $stmt = $pdo->prepare(
                "UPDATE equipements SET etat = 'Disponible' WHERE id = :id"
            );

            $stmt->execute(['id' => $idEquipement]);

            $pdo->commit();
            return (int) $pret['equipement_id'];
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $exception;
        }
    }
}
