<main class="container my-4">

    <a href="<?= e(url('/equipements')) ?>"
       class="btn btn-outline-secondary btn-sm mb-3">
        &laquo; Retour à la liste
    </a>

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">
            <strong><?= e($equipement['reference'] ?? '') ?></strong>

            <span class="badge text-bg-<?= e(classe_etat($equipement['etat'])) ?>">
                <?= e($equipement['etat'] ?? '') ?>
            </span>
        </div>

        <div class="card-body">

            <h1 class="h4 card-title">
                <?= e($equipement['designation'] ?? '') ?>
            </h1>

            <?php if ($equipement['etat'] === 'Disponible'): ?>

                <a href="<?= e(url('/prets/nouveau?equipement=' . (int) $equipement['id'])) ?>"
                   class="btn btn-primary">
                    Emprunter
                </a>

            <?php elseif ($equipement['etat'] === 'Prêté'): ?>

                <span class="btn btn-secondary disabled">
                    Emprunté
                </span>

            <?php endif; ?>

        </div>
    </div>

    <h2 class="h4 my-4">Historique des emprunts</h2>

    <?php if (empty($historiquePrets)): ?>

        <p class="text-muted">Aucun emprunt enregistré pour cet équipement.</p>

    <?php else: ?>

        <ol class="list-group list-group-numbered">

            <?php foreach ($historiquePrets as $pret): ?>

                <li class="list-group-item">

                    <div class="ms-2 me-auto">

                        <div class="fw-bold">
                            <?= e($pret['emprunteur']) ?>
                        </div>

                        Date de sortie :
                        <?= e($pret['date_sortie']) ?>

                        <br>

                        Retour prévu :
                        <?= e($pret['date_retour_prevue']) ?>

                        <?php if ($pret['date_retour_effective']): ?>

                            <br>
                            Retour effectif :
                            <?= e($pret['date_retour_effective']) ?>

                        <?php else: ?>

                            <br>

                            <form
                                action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>"
                                method="POST"
                                class="mt-2"
                            >
                                <button type="submit" class="btn btn-secondary btn-sm">
                                    Enregistrer le retour
                                </button>
                            </form>

                        <?php endif; ?>

                    </div>

                </li>

            <?php endforeach; ?>

        </ol>

    <?php endif; ?>

</main>