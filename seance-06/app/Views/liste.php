<h1>Équipements</h1>

<form method="GET" action="<?= e(url('/equipements')) ?>" class="mb-3">
    <div class="input-group">
        <input type="search" name="search" class="form-control" value="<?= e($recherche) ?>"
            placeholder="Rechercher un équipement...">
        <button type="submit" class="btn btn-secondary">Rechercher</button>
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
            <?php foreach ($equipements as $equipement): ?>
                <tr>
                    <td><?= e($equipement['reference']) ?></td>
                    <td><?= e($equipement['designation']) ?></td>
                    <td>
                        <span class="badge <?= e(classe_etat($equipement['etat'])) ?>">
                            <?= e($equipement['etat']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="<?= e(url('/equipements/' . (int) $equipement['id'])) ?>"
                            class="btn btn-outline-primary btn-sm">Voir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ($equipements === []): ?>
                <tr>
                    <td colspan="4" class="text-center">Aucun équipement trouvé.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
