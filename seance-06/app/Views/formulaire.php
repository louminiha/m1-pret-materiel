<div class="card mb-4">
    <div class="card-body">
        <h1 class="h2">Nouveau prêt</h1>
        <?php if ($equipements === []): ?>
            <p>Aucun équipement n'est disponible pour un nouveau prêt.</p>
        <?php endif; ?>

        <form action="<?= e(url('/prets/nouveau')) ?>" method="POST">
            <div class="mb-3">
                <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
                <input type="text" class="form-control" id="emprunteur" name="emprunteur"
                    value="<?= e($valeurs['emprunteur']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= e($valeurs['email']) ?>"
                    required>
            </div>
            <div class="mb-3">
                <label for="equipement" class="form-label">Équipement</label>
                <select id="equipement" name="equipement" class="form-select" required>
                    <option value="">Sélectionnez un équipement</option>
                    <?php foreach ($equipements as $equipement): ?>
                        <option value="<?= (int) $equipement['id'] ?>" <?= (int) $valeurs['equipement'] === (int) $equipement['id'] ? 'selected' : '' ?>>
                            <?= e($equipement['reference']) ?> - <?= e($equipement['designation']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="row">
                <div class="col-12 col-md-6 mb-3">
                    <label for="date_sortie" class="form-label">Date de sortie</label>
                    <input type="date" class="form-control" id="date_sortie" name="date_sortie"
                        value="<?= e($valeurs['date_sortie']) ?>" required>
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <label for="date_retour" class="form-label">Retour prévu</label>
                    <input type="date" class="form-control" id="date_retour" name="date_retour"
                        value="<?= e($valeurs['date_retour']) ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="remarques" class="form-label">Remarques</label>
                <textarea id="remarques" name="remarques" class="form-control" rows="3"
                    required><?= e($valeurs['remarques']) ?></textarea>
            </div>
            <?php foreach ($erreurs as $message): ?>
                <div class="alert alert-danger" role="alert"><?= e($message) ?></div>
            <?php endforeach; ?>
            <button type="submit" class="btn btn-primary w-100">Enregistrer le prêt</button>
        </form>
    </div>
</div>