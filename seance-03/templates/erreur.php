<main class="container my-4">
    <div class="alert alert-danger" role="alert">
        <h1 class="h4">Une erreur est survenue</h1>
        <p class="mb-0"><?= e($message) ?></p>
    </div>

    <a href="<?= e(url('/')) ?>" class="btn btn-primary">
        Retour à l'accueil
    </a>
</main>
