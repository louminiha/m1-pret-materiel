<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $pdo = connecter();
    $rechercheSoumise = $_GET['search'] ?? '';
    $recherche = is_string($rechercheSoumise) ? trim($rechercheSoumise) : '';

    if ($recherche === '') {
        $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
    } else {
        $stmt = $pdo->prepare(
            'SELECT * FROM equipements
             WHERE reference LIKE :recherche OR designation LIKE :recherche
             ORDER BY reference'
        );
        $stmt->execute(['recherche' => '%' . $recherche . '%']);
        $equipements = $stmt->fetchAll();
    }

    vue('liste', [
        'equipements' => $equipements,
        'recherche' => $recherche,
    ], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $equipement = $stmt->fetch();

    if ($equipement === false) {
        erreur(404, 'Équipement introuvable.');
    }

    $stmt = $pdo->prepare(
        'SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC'
    );
    $stmt->execute(['id' => $id]);
    
    vue('detail', [
        'equipement' => $equipement,
        'prets' => $stmt->fetchAll(),
    ], 'Détail équipement');
}

function action_formulaire(): void
{
    $equipements = equipements_disponibles(connecter());
    $idSelectionne = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    $valeurs = [
        'emprunteur' => '',
        'email' => '',
        'equipement' => $idSelectionne ?: '',
        'date_sortie' => '',
        'date_retour' => '',
        'remarques' => '',
    ];

    vue('formulaire', [
        'equipements' => $equipements,
        'erreurs' => [],
        'valeurs' => $valeurs,
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $valeurs = [];
    foreach (['emprunteur', 'email', 'date_sortie', 'date_retour', 'remarques'] as $champ) {
        $valeur = $_POST[$champ] ?? '';
        $valeurs[$champ] = is_string($valeur) ? trim($valeur) : '';
    }
    $idEquipement = filter_var($_POST['equipement'] ?? null, FILTER_VALIDATE_INT);
    $valeurs['equipement'] = $idEquipement ?: 0;

    $erreurs = [];
    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = "Veuillez saisir le nom de l'emprunteur.";
    }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'Veuillez saisir une adresse e-mail valide.';
    }
    if ($valeurs['equipement'] <= 0) {
        $erreurs[] = 'Veuillez sélectionner un équipement.';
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
        && $valeurs['date_retour'] < $valeurs['date_sortie']
    ) {
        $erreurs[] = 'La date de retour ne peut pas être antérieure à la date de sortie.';
    }

    $pdo = connecter();
    if ($erreurs !== []) {
        afficher_formulaire($pdo, $valeurs, $erreurs);
        return;
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            "SELECT id FROM equipements WHERE id = :id AND etat = 'Disponible'"
        );
        $stmt->execute(['id' => $valeurs['equipement']]);
        if ($stmt->fetch() === false) {
            $pdo->rollBack();
            afficher_formulaire($pdo, $valeurs, ["Cet équipement n'est plus disponible."]);
            return;
        }

        $stmt = $pdo->prepare(
            'INSERT INTO prets
                (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
             VALUES
                (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour, :remarques)'
        );
        $stmt->execute([
            'equipement_id' => $valeurs['equipement'],
            'emprunteur' => $valeurs['emprunteur'],
            'email' => $valeurs['email'],
            'date_sortie' => $valeurs['date_sortie'],
            'date_retour' => $valeurs['date_retour'],
            'remarques' => $valeurs['remarques'],
        ]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id");
        $stmt->execute(['id' => $valeurs['equipement']]);
        $pdo->commit();
        
        definir_message('Le prêt a été enregistré avec succès.');
        rediriger('/equipements/' . $valeurs['equipement']);
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log($exception->getMessage());
        afficher_formulaire(
            $pdo,
            $valeurs,
            ["Une erreur est survenue lors de l'enregistrement du prêt."]
        );
    }
}

function action_retour(int $id): void
{
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $pret = $stmt->fetch();

    if ($pret === false) {
        erreur(404, 'Prêt introuvable.');
    }

    $idEquipement = (int) $pret['equipement_id'];
    if ($pret['date_retour_effective'] !== null && $pret['date_retour_effective'] !== '') {
        rediriger('/equipements/' . $idEquipement);
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            'UPDATE prets SET date_retour_effective = :date_retour WHERE id = :id'
        );
        $stmt->execute(['date_retour' => date('Y-m-d'), 'id' => $id]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id");
        $stmt->execute(['id' => $idEquipement]);
        $pdo->commit();
        definir_message('Le retour a été enregistré avec succès.');
        rediriger('/equipements/' . $idEquipement);
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log($exception->getMessage());
        erreur(500, "Une erreur est survenue lors de l'enregistrement du retour.");
    }
}

function equipements_disponibles(PDO $pdo): array
{
    return $pdo->query(
        "SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
    )->fetchAll();
}

function afficher_formulaire(PDO $pdo, array $valeurs, array $erreurs): void
{
    vue('formulaire', [
        'equipements' => equipements_disponibles($pdo),
        'erreurs' => $erreurs,
        'valeurs' => $valeurs,
    ], 'Nouveau prêt');
}
