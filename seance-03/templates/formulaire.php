<main class="container my-4">

    <h1 class="h2 mb-4">Nouveau prêt</h1>

    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger" role="alert">
            <strong>Veuillez corriger les erreurs suivantes :</strong>

            <ul class="mb-0 mt-2">
                <?php foreach ($erreurs as $message): ?>
                    <li><?= e($message) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form
        action="<?= e(url('/prets/nouveau')) ?>"
        method="POST"
        class="row g-3" novalidate
    >

        <div class="col-md-6">
            <label for="emprunteur" class="form-label">
                Nom de l'emprunteur
            </label>

            <input
                type="text"
                class="form-control"
                id="emprunteur"
                name="emprunteur"
                required
                value="<?= e($valeurs['emprunteur']) ?>"
            >
        </div>

        <div class="col-md-6">
            <label for="email" class="form-label">E-mail</label>

            <input
                type="email"
                class="form-control"
                id="email"
                name="email"
                required
                value="<?= e($valeurs['email']) ?>"
            >
        </div>

        <div class="col-12">
            <label for="equipement_id" class="form-label">
                Équipement disponible
            </label>

            <select
                class="form-select"
                id="equipement_id"
                name="equipement_id"
                required
            >
                <option value="">Sélectionner un équipement</option>

                <?php foreach ($equipementsDisponibles as $eq): ?>
                    <option
                        value="<?= (int) $eq['id'] ?>"
                        <?= (string) $valeurs['equipement_id'] === (string) $eq['id']
                            ? 'selected'
                            : '' ?>
                    >
                        <?= e($eq['reference']) ?> -
                        <?= e($eq['designation']) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <?php if (empty($equipementsDisponibles)): ?>
                <div class="form-text text-danger">
                    Aucun équipement n'est actuellement disponible.
                </div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="date_sortie" class="form-label">
                Date de sortie
            </label>

            <input
                type="date"
                class="form-control"
                id="date_sortie"
                name="date_sortie"
                required
                value="<?= e($valeurs['date_sortie']) ?>"
            >
        </div>

        <div class="col-md-6">
            <label for="date_retour_prevue" class="form-label">
                Retour prévu
            </label>

            <input
                type="date"
                class="form-control"
                id="date_retour_prevue"
                name="date_retour_prevue"
                required
                value="<?= e($valeurs['date_retour_prevue']) ?>"
            >
        </div>

        <div class="col-12">
            <label for="remarques" class="form-label">
                Remarques
            </label>

            <textarea
                class="form-control"
                id="remarques"
                name="remarques"
                rows="3"
            ><?= e($valeurs['remarques']) ?></textarea>
        </div>

        <div class="col-12">
            <button
                type="submit"
                class="btn btn-primary"
                <?= empty($equipementsDisponibles) ? 'disabled' : '' ?>
            >
                Enregistrer le prêt
            </button>

            <a
                href="<?= e(url('/equipements')) ?>"
                class="btn btn-outline-secondary"
            >
                Annuler
            </a>
        </div>

    </form>

    <hr class="my-5">

    <h2 class="h4 mb-3">Liste des équipements</h2>

    <div class="table-responsive">
        <table class="table table-striped table-hover">

            <thead>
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
                            <span class="badge text-bg-<?= e(classe_etat($eq['etat'])) ?>">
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
            </tbody>

        </table>
    </div>

</main>
