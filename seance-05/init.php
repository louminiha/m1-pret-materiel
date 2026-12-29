<?php

require_once __DIR__ . '/config/config.php';
require __DIR__ . '/../vendor/autoload.php';


$repertoireDonnees = dirname(DB_FILE);

if (
    !is_dir($repertoireDonnees)
    && !mkdir($repertoireDonnees, 0777, true)
    && !is_dir($repertoireDonnees)
) {
    throw new RuntimeException('Impossible de créer le dossier de données.');
}

$schema = file_get_contents(SCHEMA_FILE);

if ($schema === false) {
    throw new RuntimeException('Impossible de lire schema.sql.');
}

$pdo = \App\Core\Database::connexion();
$pdo->exec($schema);

$nb = $pdo->query('SELECT COUNT(*) FROM equipements')->fetchColumn();

echo "Base créée : $nb équipements\n";