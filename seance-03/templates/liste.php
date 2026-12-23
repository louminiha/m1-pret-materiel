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
$search = '';
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = $_GET['search'];
    $search = trim($search);
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE reference LIKE :search OR designation LIKE :search ORDER BY reference');
    $stmt->execute(['search' => "%$search%"]);
    $equipements = $stmt->fetchAll();
}
?>

<body>
    <?php include 'inc/header.php'; ?>
    <main class="container mt-4">
        <form method="GET" class="mb-3">
            <div class="input-group">
                <input type="search" name="search" id="searchInput" class="form-control" value="<?= $search ?>"
                    placeholder="Rechercher un équipement...">
                <button type="submit" class="btn btn-secondary">
                    Rechercher
                </button>
            </div>
        </form>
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
                                <?php } else if (e(strtolower($eq['etat'])) === 'en panne') { ?>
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
        <?php include 'inc/footer.php'; ?>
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