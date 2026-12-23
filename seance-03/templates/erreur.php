<div class="text-center">
    <h1>Erreur <?= (int) $code ?></h1>
    <p class="text-danger"><?= e($message) ?></p>
    <a href="<?= e(url('/')) ?>" class="btn btn-primary">Retour à l'accueil</a>
</div>
