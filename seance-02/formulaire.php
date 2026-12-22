<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$erreur = '';
$equipements = $pdo->query(
    "SELECT * FROM equipements
     WHERE etat = 'Disponible'
     ORDER BY reference"
)->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $equipementId = (int) ($_POST['equipement'] ?? 0);
    $dateSortie = $_POST['date_sortie'] ?? '';
    $dateRetour = $_POST['date_retour'] ?? '';
    $remarques = trim($_POST['remarques'] ?? '');
    if ($emprunteur === '') {
        $erreur = "Veuillez saisir le nom de l'emprunteur.";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Veuillez saisir une adresse e-mail valide.";
    } else if ($equipementId <= 0) {
        $erreur = "Veuillez sélectionner un équipement.";
    } else if ($remarques === "") {
        $erreur = "Veuillez saisir des remarques.";
    } else if ($dateSortie === "") {
        $erreur = "Veuillez saisir une date de sortie.";
    } else if ($dateRetour === "") {
        $erreur = "Veuillez saisir une date de retour.";
    } else if ($dateRetour < $dateSortie) {
        $erreur = "La date de retour ne peut pas être antérieure à la date de sortie.";
    } else {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare(
                "SELECT id FROM equipements
                 WHERE id = ? AND etat = 'Disponible'"
            );
            $stmt->execute([$equipementId]);
            if (!$stmt->fetch()) {
                throw new Exception("Cet équipement n'est plus disponible.");
            }
            $stmt = $pdo->prepare(
                "INSERT INTO prets
                (equipement_id, emprunteur, email, date_sortie,
                 date_retour_prevue, remarques)
                VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $equipementId,
                $emprunteur,
                $email,
                $dateSortie,
                $dateRetour,
                $remarques ?: null
            ]);

            $stmt = $pdo->prepare(
                "UPDATE equipements
                 SET etat = 'Prêté'
                 WHERE id = ?"
            );
            $stmt->execute([$equipementId]);

            $pdo->commit();
            header('Location: liste.php');
            exit;
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $erreur = $e->getMessage();
        }
    }
}
else if($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    //on met la value de l'id dans le formulaire pour pré-remplir le select
    $id = $_GET['id'];
    $_POST['equipement'] = $id;
}
?>

<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    Prêt de matériel
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                    aria-controls="navbarMenu" aria-expanded="false" aria-label="Ouvrir le menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarMenu">
                    <ul class="navbar-nav ms-auto">

                        <li class="nav-item">
                            <a class="nav-link" href="index.php">
                                Accueil
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="liste.php">
                                Équipements
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="formulaire.php">
                                Nouveau prêt
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <main class="container mt-4">
        <div class="card mb-4">
            <div class="card-body">
                <h2>Nouveau prêt</h2>
                <form action="" method="post" class="form-control">

                    <div class="mb-3">
                        <label for="emprunteur" class="form-label">
                            Nom de l'emprunteur
                        </label>
                        <input type="text" class="form-control" id="emprunteur" name="emprunteur"
                            value="<?= e($_POST['emprunteur'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="<?= e($_POST['email'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="equipement">Équipement</label>
                        <select id="equipement" name="equipement" class="form-select" required>
                            <?php foreach ($equipements as $eq): ?>
                                <option value="<?= (int) $eq['id'] ?>" <?= (int) ($_POST['equipement'] ?? 0) === (int) $eq['id'] ? 'selected' : '' ?>>
                                    <?= e($eq['reference']) ?> - <?= e($eq['designation']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label for="date_sortie" class="form-label">Date de sortie</label>
                            <input type="date" class="form-control" id="date_sortie" name="date_sortie"
                                value="<?= e($_POST['date_sortie'] ?? '') ?>" required>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label for="date_retour" class="form-label">Retour prévu</label>
                            <input type="date" class="form-control" id="date_retour" name="date_retour"
                                value="<?= e($_POST['date_retour'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="remarques" class="form-label">Remarques</label>
                        <textarea id="remarques" name="remarques" class="form-control"
                            rows="3"><?= e($_POST['remarques'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Enregistrer le prêt</button>
                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success">
                            Le prêt a été enregistré avec succès.
                        </div>
                    <?php endif; ?>

                    <?php if ($erreur != ''): ?>
                        <div class="alert alert-danger mt-3">
                            <?= e($erreur) ?>
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        <footer class="text-center text-muted mt-4 py-3">
            <p class="mb-0">© 2026 ITUniversity</p>
        </footer>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>