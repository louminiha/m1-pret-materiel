<?php

require_once __DIR__ . '/init.php';

use App\Models\Equipement;

$equipement = new Equipement();
$resultat = $equipement->tous();

echo '<pre>';
print_r($resultat);
echo '</pre>';