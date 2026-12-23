<?php
$chemin = chemin_courant();
$accueilActif = $chemin === '/';
$equipementsActif = $chemin === '/equipements' || str_starts_with($chemin, '/equipements/');
$nouveauPretActif = $chemin === '/prets/nouveau';
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(url('/css/style.css')) ?>" rel="stylesheet">
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="<?= e(url('/')) ?>">Prêt de matériel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                    aria-controls="navbarMenu" aria-expanded="false" aria-label="Ouvrir le menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarMenu">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link <?= $accueilActif ? 'active' : '' ?>"
                                <?= $accueilActif ? 'aria-current="page"' : '' ?> href="<?= e(url('/')) ?>">
                                Accueil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $equipementsActif ? 'active' : '' ?>"
                                <?= $equipementsActif ? 'aria-current="page"' : '' ?>
                                href="<?= e(url('/equipements')) ?>">
                                Équipements
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $nouveauPretActif ? 'active' : '' ?>"
                                <?= $nouveauPretActif ? 'aria-current="page"' : '' ?>
                                href="<?= e(url('/prets/nouveau')) ?>">
                                Nouveau prêt
                            </a>
                        </li>
                    </ul>
                    <button id="themeToggle" class="btn btn-outline-light btn-sm ms-lg-3 mt-2 mt-lg-0">
                        Mode sombre
                    </button>
                </div>
            </div>
        </nav>
    </header>

    <main class="container mt-4">
        <?= $contenu ?>
    </main>

    <?php require __DIR__ . '/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const button = document.getElementById("themeToggle");
        button.addEventListener("click", () => {
            const html = document.documentElement;
            const isDark = html.getAttribute("data-bs-theme") === "dark";
            html.setAttribute("data-bs-theme", isDark ? "light" : "dark");
            button.textContent = isDark ? "Mode sombre" : "Mode clair";
        });
    </script>
</body>

</html>
