<h1>Prêts en retard</h1>

<?php if ($prets === []): ?>
    <p>Aucun prêt en retard.</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Équipement</th>
                    <th>Emprunteur</th>
                    <th>E-mail</th>
                    <th>Date de retour prévue</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($prets as $pret): ?>
                    <tr>
                        <td>
                            <a href="<?= e(url('/equipements/' . (int) $pret['equipement_id'])) ?>">
                                <?= e($pret['reference']) ?> - <?= e($pret['designation']) ?>
                            </a>
                        </td>
                        <td><?= e($pret['emprunteur']) ?></td>
                        <td><?= e($pret['email']) ?></td>
                        <td><?= e($pret['date_retour_prevue']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
