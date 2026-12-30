<?php

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$fichierBase = tempnam(sys_get_temp_dir(), 'pret-modeles-');

if ($fichierBase === false) {
    fwrite(STDERR, "ÉCHEC - impossible de créer le fichier SQLite temporaire.\n");
    exit(1);
}

define('DB_FILE', $fichierBase);

require_once __DIR__ . '/../config/config.php';
require_once RACINE . '/vendor/autoload.php';

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;

    if ($condition) {
        echo "OK - $message\n";
        return;
    }

    echo "ÉCHEC - $message\n";
    $echecs++;
}

try {
    $schema = file_get_contents(SCHEMA_FILE);
    if ($schema === false) {
        throw new RuntimeException('Impossible de lire schema.sql.');
    }

    $pdo = Database::connexion();
    $pdo->exec($schema);

    $equipement = new Equipement($pdo);
    $pret = new Pret($pdo);

    $tous = $equipement->tous();
    verifier(count($tous) === 4, 'tous() retourne tous les équipements');
    verifier(
        count($equipement->tous('Vidéoprojecteur')) === 1,
        'tous() filtre les équipements avec une recherche'
    );

    $trouve = $equipement->trouver(1);
    verifier(
        $trouve !== false && $trouve['reference'] === 'VP-001',
        'trouver() retourne un équipement existant'
    );
    verifier($equipement->trouver(999) === false, 'trouver() retourne false pour un identifiant inconnu');

    $disponibles = $equipement->disponibles();
    verifier(
        count($disponibles) === 2
            && array_column($disponibles, 'reference') === ['RP-003', 'VP-001'],
        'disponibles() retourne uniquement les équipements disponibles'
    );

    $aujourdhui = new DateTimeImmutable('today');
    $pretEnRetardId = null;
    $pretDuJourId = null;
    $pretFuturId = null;
    $pretRetourneId = null;
    $stmtRetards = $pdo->prepare(
        'INSERT INTO prets
            (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective)
         VALUES
            (3, :emprunteur, :email, :date_sortie, :date_retour_prevue, :date_retour_effective)'
    );
    foreach ([
        ['retard', $aujourdhui->modify('-8 days'), $aujourdhui->modify('-1 day'), null],
        ['aujourdhui', $aujourdhui->modify('-7 days'), $aujourdhui, null],
        ['futur', $aujourdhui->modify('-6 days'), $aujourdhui->modify('+1 day'), null],
        ['retourne', $aujourdhui->modify('-8 days'), $aujourdhui->modify('-1 day'), $aujourdhui],
    ] as [$cas, $dateSortie, $dateRetourPrevue, $dateRetourEffective]) {
        $stmtRetards->execute([
            'emprunteur' => 'Test ' . $cas,
            'email' => 'test@example.com',
            'date_sortie' => $dateSortie->format('Y-m-d'),
            'date_retour_prevue' => $dateRetourPrevue->format('Y-m-d'),
            'date_retour_effective' => $dateRetourEffective?->format('Y-m-d'),
        ]);
        $id = (int) $pdo->lastInsertId();

        if ($cas === 'retard') {
            $pretEnRetardId = $id;
        } elseif ($cas === 'aujourdhui') {
            $pretDuJourId = $id;
        } elseif ($cas === 'futur') {
            $pretFuturId = $id;
        } else {
            $pretRetourneId = $id;
        }
    }
    $stmtRetards->closeCursor();
    unset($stmtRetards);
    $idsEnRetard = array_map('intval', array_column($pret->enRetard(), 'id'));
    verifier(
        in_array($pretEnRetardId, $idsEnRetard, true),
        'enRetard() inclut un prêt non rendu dont la date prévue est dépassée'
    );
    verifier(
        !in_array($pretDuJourId, $idsEnRetard, true)
            && !in_array($pretFuturId, $idsEnRetard, true)
            && !in_array($pretRetourneId, $idsEnRetard, true),
        'enRetard() exclut les prêts à rendre aujourd hui, futurs ou déjà rendus'
    );

    $valeurs = [
        'emprunteur' => 'Test utilisateur',
        'email' => 'test@example.com',
        'equipement' => 1,
        'remarques' => 'Test automatisé',
        'date_sortie' => '2026-12-28',
        'date_retour' => '2026-12-30',
    ];
    verifier($pret->valider($valeurs) === [], 'valider() accepte un prêt valide');
    $valeursEmailInvalide = $valeurs;
    $valeursEmailInvalide['email'] = 'adresse-invalide';
    verifier(
        in_array('Veuillez saisir une adresse e-mail valide.', $pret->valider($valeursEmailInvalide), true),
        'valider() rejette une adresse e-mail invalide'
    );

    $valeursEquipementPrete = $valeurs;
    $valeursEquipementPrete['equipement'] = 2;
    verifier(
        in_array("Cet équipement n'est plus disponible.", $pret->valider($valeursEquipementPrete), true),
        'valider() rejette un équipement déjà prêté'
    );

    $enregistrementReussi = false;
    try {
        $pret->enregistrer($valeurs);
        $enregistrementReussi = true;
    } catch (Throwable $exception) {
        error_log($exception->getMessage());
    }
    $etatApresEnregistrement = $equipement->trouver(1);
    verifier(
        $enregistrementReussi
            && $etatApresEnregistrement !== false
            && $etatApresEnregistrement['etat'] === 'Prêté',
        'enregistrer() crée le prêt et marque l équipement comme prêté'
    );

    $stmt = $pdo->prepare(
        'SELECT id FROM prets
         WHERE equipement_id = :equipement_id AND emprunteur = :emprunteur
         ORDER BY id DESC LIMIT 1'
    );
    $stmt->execute([
        'equipement_id' => $valeurs['equipement'],
        'emprunteur' => $valeurs['emprunteur'],
    ]);
    $idPret = (int) $stmt->fetchColumn();

    $retourReussi = false;
    if ($idPret > 0) {
        try {
            $idEquipementRetourne = $pret->rendre($idPret);
            $etatApresRetour = $equipement->trouver($idEquipementRetourne);
            $retourReussi = $etatApresRetour !== false
                && $etatApresRetour['etat'] === 'Disponible';
        } catch (Throwable $exception) {
            error_log($exception->getMessage());
        }
    }
    verifier($retourReussi, 'rendre() enregistre le retour et remet l’équipement à Disponible');
} catch (Throwable $exception) {
    echo 'ÉCHEC - préparation ou exécution des tests : ' . $exception->getMessage() . "\n";
    $echecs++;
} finally {
    if (isset($stmt) && $stmt instanceof PDOStatement) {
        $stmt->closeCursor();
    }

    unset($stmt, $equipement, $pret, $pdo);
    Database::fermer();

    if (is_file($fichierBase) && !unlink($fichierBase)) {
        echo "ÉCHEC - impossible de supprimer la base temporaire.\n";
        $echecs++;
    }
}

echo $echecs === 0
    ? "Tous les tests sont réussis.\n"
    : "$echecs test(s) en échec.\n";

exit($echecs === 0 ? 0 : 1);