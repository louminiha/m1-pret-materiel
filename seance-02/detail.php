<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détail équipement | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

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
                            <a class="nav-link" href="index.php">Accueil</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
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
        <a href="liste.php" class="btn btn-outline-secondary btn-sm mb-3">
            &larr; Retour à la liste
        </a>
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h2 class="card-title mb-0">
                        VP-001 · Vidéoprojecteur
                    </h2>
                    <span class="badge bg-success">
                        Disponible
                    </span>
                </div>
                <p class="text-muted mt-2 mb-3">
                    Salle B12 · acheté en 2023
                </p>
                <a href="formulaire.php" class="btn btn-primary">
                    Emprunter
                </a>
            </div>
        </div>
        <section>
            <h3 class="mb-3">Historique des prêts</h3>
            <ul class="list-group">
                <li class="list-group-item">
                    Rakoto · 12/11 → 14/11
                </li>

                <li class="list-group-item">
                    Rasoa · 03/11 →  05/11
                </li>

            </ul>
        </section>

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