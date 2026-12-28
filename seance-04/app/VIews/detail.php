<a href="<?= e(url('/equipements')) ?>" class="btn btn-outline-secondary btn-sm mb-3">
    &larr; Retour à la liste
</a>

<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h1 class="card-title mb-0"><?= e($equipement['designation']) ?></h1>
            <span class="badge <?= e(classe_etat($equipement['etat'])) ?>">
                <?= e($equipement['etat']) ?>
            </span>
        </div>
        <p class="text-muted mt-2 mb-3">Référence : <?= e($equipement['reference']) ?></p>
        <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a href="<?= e(url('/prets/nouveau?id=' . (int) $equipement['id'])) ?>" class="btn btn-primary">
                Emprunter
            </a>
        <?php endif; ?>
    </div>
</div>

<section>
    <h2 class="h3 mb-3">Historique des prêts</h2>
    <?php if ($prets === []): ?>
        <p>Aucun prêt enregistré pour cet équipement.</p>
    <?php else: ?>
        <ul class="list-group">
            <?php foreach ($prets as $pret): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span>
                        <?= e($pret['id']) ?> -
                        <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> →
                        <?= e($pret['date_retour_prevue']) ?>
                    
                        <?php if ($pret['date_retour_effective'] === null): ?>
                            <span class="badge text-bg-warning">Prêt en cours</span>
                        </span>
                        <form action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>" method="POST">
                            <button type="submit" class="btn btn-outline-success btn-sm">
                                Enregistrer le retour
                            </button>
                        </form>
                    <?php else: ?>
                        <span class="badge text-bg-success ms-2">
                            Retourné le <?= e($pret['date_retour_effective']) ?>
                        </span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>