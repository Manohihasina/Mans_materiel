<main class="container my-5">
    <div class="p-4 p-md-5 bg-body-tertiary rounded-3">
        <h1 class="display-6">Bienvenue sur <?= e(NOM_APPLICATION) ?></h1>

        <p class="lead">
            Consultez les équipements disponibles et gérez les prêts de matériel.
        </p>

        <hr class="my-4">

        <a href="<?= e(url('/equipements')) ?>" class="btn btn-primary">
            Consulter les équipements
        </a>

        <a href="<?= e(url('/prets/nouveau')) ?>" class="btn btn-outline-primary">
            Enregistrer un prêt
        </a>
    </div>
</main>