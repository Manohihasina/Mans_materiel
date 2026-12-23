<main class="container my-4">

    <h1 class="h2 mb-4">Liste des équipements</h1>

    <form action="<?= e(url('/equipements')) ?>" method="GET" class="mb-3">
        <div class="input-group">
            <input
                type="text"
                name="q"
                class="form-control"
                placeholder="Rechercher par désignation..."
                value="<?= e($q) ?>"
            >

            <button type="submit" class="btn btn-primary">
                Rechercher
            </button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-hover">

            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Désignation</th>
                    <th>État</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($equipements)): ?>
                    <tr>
                        <td colspan="4" class="text-center">
                            Aucun équipement trouvé.
                        </td>
                    </tr>
                <?php else: ?>

                    <?php foreach ($equipements as $eq): ?>
                        <tr>
                            <td><?= e($eq['reference']) ?></td>

                            <td><?= e($eq['designation']) ?></td>

                            <td>
                                <span class="badge rounded-pill text-bg-<?= e(classe_etat($eq['etat'])) ?>">
                                    <?= e($eq['etat']) ?>
                                </span>
                            </td>

                            <td>
                                <a
                                    href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>"
                                    class="btn btn-outline-primary btn-sm"
                                >
                                    Voir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php endif; ?>
            </tbody>

        </table>
    </div>

</main>