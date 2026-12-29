<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Equipement
{
    protected PDO $pdo;
    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connexion();
    }
    public function trouver(int $id): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    public  function tous(string $recherche = '')
    {
        $equipements = [];
        if ($recherche === '') {
            $equipements = $this->pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
        } else {
            $stmt = $this->pdo->prepare(
                'SELECT * FROM equipements
             WHERE reference LIKE :recherche OR designation LIKE :recherche
             ORDER BY reference'
            );
            $stmt->execute(['recherche' => '%' . $recherche . '%']);
            $equipements = $stmt->fetchAll();
        }
        return $equipements;
    }
    public  function disponibles()
    {
        return $this->pdo->query('SELECT * FROM equipements WHERE etat = "Disponible" ORDER BY reference')->fetchAll();
    }
    public  function estDisponible(int $id)
    {
        $stmt = $this->pdo->prepare('SELECT etat FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $equipement = $stmt->fetch();
        return $equipement && $equipement['etat'] === 'Disponible';
    }
    public  function decompte()
    {
        $stmt = $this->pdo->query('SELECT COUNT(*) as total FROM equipements group by etat');
        $result = $stmt->fetch();
        return $result;
    }
}
