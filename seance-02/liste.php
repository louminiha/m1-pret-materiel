<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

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
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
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
                            <a class="nav-link active" aria-current="page" href="liste.php">
                                Équipements
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="formulaire.php">
                                Nouveau prêt
                            </a>
                        </li>
                        <li class="nav-item">
                            <button id="themeToggle" class="btn btn-outline-light btn-sm ms-lg-3 mt-2 mt-lg-0">
                                Mode sombre
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <main class="container mt-4">

        <div class="table-responsive">
            <table class="table table-striped table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>Référence</th>
                        <th>Désignation</th>
                        <th>État</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($equipements as $eq): ?>
                        <tr>
                            <td><?= e($eq['reference']) ?></td>
                            <td><?= e($eq['designation']) ?></td>
                            <td>
                                <?php if (e(strtolower($eq['etat'])) === 'disponible') { 
                                    ?>
                                    <span class="badge bg-success"><?= e($eq['etat']) ?></span>
                                    <?php } else if(e(strtolower($eq['etat'])) === 'en panne') { ?>
                                    <span class="badge bg-danger "><?= e($eq['etat']) ?></span>
                                    <?php } else { ?>
                                    <span class="badge bg-warning text-black"><?= e($eq['etat']) ?></span>
                                <?php } ?>
                            </td>
                            <td><a href="detail.php?id=<?= (int) e($eq['id']) ?>" class="btn btn-outline-primary btn-sm">
                                    Voir
                                </a></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (count($equipements) <= 0): ?>
                        <tr>
                            <td colspan="4" class="text-center">
                                Aucun équipement disponible.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <footer class="text-center text-muted mt-4 py-3">
            <p class="mb-0">© 2026 ITUniversity</p>
        </footer>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const button = document.getElementById("themeToggle");
        function modifiertheme() {
            const html = document.documentElement;
            const isDark = html.getAttribute("data-bs-theme") === "dark";

            html.setAttribute("data-bs-theme", isDark ? "light" : "dark");
            button.textContent = isDark ? " Mode sombre" : "Mode clair";
        }
        button.addEventListener("click", modifiertheme);
    </script>
</body>

</html>