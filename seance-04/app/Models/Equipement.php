<?php

namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    public static function tous(string $recherche = '')
    {
        $equipements = [];
        // getter toutes les equipements avec les parametres de recheches like 
        if ($recherche === '') {
            $equipements = Database::connexion()->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
        } else {
            $stmt = Database::connexion()->prepare(
                'SELECT * FROM equipements
             WHERE reference LIKE :recherche OR designation LIKE :recherche
             ORDER BY reference'
            );
            $stmt->execute(['recherche' => '%' . $recherche . '%']);
            $equipements = $stmt->fetchAll();
        }
        return $equipements;
    }
    public static function disponibles()
    {
        return Database::connexion()->query('SELECT * FROM equipements WHERE etat = "Disponible" ORDER BY reference')->fetchAll();
    }
    public static function estDisponible(int $id)
    {
        $stmt = Database::connexion()->prepare('SELECT etat FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $equipement = $stmt->fetch();
        return $equipement && $equipement['etat'] === 'Disponible';
    }
    public static function decompte() {
        $stmt = Database::connexion()->query('SELECT COUNT(*) as total FROM equipements group by etat');
        $result = $stmt->fetch();
        return $result;
    }
}
