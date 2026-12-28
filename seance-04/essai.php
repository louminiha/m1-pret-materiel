<?php

require_once __DIR__ . '/init.php';

use App\Models\Equipement;

$resultat = Equipement::tous();

echo '<pre>';
print_r($resultat);
echo '</pre>';