<?php

require_once __DIR__ . '/src/db.php';
require_once __DIR__ .'/src/config.php';
$repertoireDonnees = dirname(DB_FILE);
if (!is_dir($repertoireDonnees)
    && !mkdir($repertoireDonnees, 0777, true)
    && !is_dir($repertoireDonnees)
) {
    throw new RuntimeException('Impossible de créer le dossier de données.');
}

$schema = file_get_contents(SCHEMA_FILE);
if ($schema === false) {
    throw new RuntimeException('Impossible de lire schema.sql.');
}

$pdo = connecter();
$pdo->exec($schema);
$nb = $pdo->query('SELECT COUNT(*) FROM equipements')->fetchColumn();
echo "Base créée : $nb équipements\n";
