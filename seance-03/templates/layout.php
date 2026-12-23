<?php
$page = basename($_SERVER['PHP_SELF']);
?>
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
                        <a class="nav-link <?= $page === 'index.php' ? 'active' : '' ?>" <?= $page === 'index.php' ? 'aria-current="page"' : '' ?> href="index.php">
                            Accueil
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $page === 'liste.php' || $page === 'detail.php' ? 'active' : '' ?>"
                            <?= in_array($page, ['liste.php', 'detail.php']) ? 'aria-current="page"' : '' ?>
                            href="liste.php">
                            Équipements
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $page === 'formulaire.php' ? 'active' : '' ?>"
                            <?= $page === 'formulaire.php' ? 'aria-current="page"' : '' ?> href="formulaire.php">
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