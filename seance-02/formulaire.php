<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | Prêt de matériel</title>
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
        <h2>Nouveau prêt</h2>
        <form action="#" method="post" class="form-control">

            <div class="mb-3">
                <label for="emprunteur" class="form-label">
                    Nom de l'emprunteur
                </label>
                <input type="text" class="form-control" id="emprunteur" name="emprunteur">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="equipement">Équipement</label>
                <select id="equipement" name="equipement" class="form-control">
                    <option value="VP-001">Vidéoprojecteur</option>
                    <!-- compléter avec vos équipements -->
                    <option value="VP-002">Ordinateur portable</option>
                    <option value="VP-003">Tablette</option>
                </select>
            </div>
            <div class="row">
                <div class="col-12 col-md-6 mb-3">
                    <label for="date_sortie" class="form-label">Date de sortie</label>
                    <input type="date" class="form-control" id="date_sortie" name="date_sortie" required>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="date_retour" class="form-label">Retour prévu</label>
                    <input type="date" class="form-control" id="date_retour" name="date_retour" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="remarques" class="form-label">Remarques</label>
                <textarea id="remarques" name="remarques" class="form-control" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">Enregistrer le prêt</button>
        </form>
        <footer class="text-center text-muted mt-4 py-3">
            <p class="mb-0">© 2026 ITUniversity</p>
        </footer>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>