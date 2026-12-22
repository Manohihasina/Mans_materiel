<?php

include __DIR__ . '/inc/function.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

$equipementsDisponibles = getEquipmentByetatDisponible($pdo);
$equipement_id = $_GET['equipement'] ?? '';
$erreurs = [];

// echo "<pre>";
// print_r($equipementsDisponibles);
// echo "</pre>";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Récupération des données
    $equipement_id = trim($_POST['equipement_id'] ?? '');
    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');

    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour_prevue = $_POST['date_retour_prevue'] ?? '';
    $remarques = trim($_POST['remarques'] ?? '');


    if ($emprunteur === '') {
        $erreurs[] = "Erreur : le nom de l'emprunteur est obligatoire.";
    }


    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Erreur : adresse e-mail invalide.";
    }


    if ($date_sortie === '' || $date_retour_prevue === '') {
        $erreurs[] = "Erreur : les deux dates sont obligatoires.";
    }


    if ($date_retour_prevue < $date_sortie) {
        $erreurs[] = "Erreur : la date de retour ne peut pas être antérieure à la date de sortie.";
    }


    print_r($equipement_id);
    echo "<br>";
    print_r($emprunteur);
    echo "</br>";
    print_r($email);
    echo "</br>";
    print_r($date_sortie);
    echo "</br>";
    print_r($date_retour_prevue);


    if (empty($erreurs)) {
        enregistrerPret($pdo, [
            'equipement_id' => $equipement_id,
            'emprunteur' => $emprunteur,
            'email' => $email,
            'date_sortie' => $date_sortie,
            'date_retour_prevue' => $date_retour_prevue,
            'remarques' => $remarques
        ]);

        header('Location: liste.php');
        exit;
    }
}

$titre = "Nouveau prêt";
$pageactive = 'formulaire';
include __DIR__ . '/inc/header.php';

?>

    <main class="container my-4">
        <h2 class="mb-4">Equipements</h2>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Designation</th>
                        <th>Etat</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($equipements as $eq): ?>
                        <tr>
                            <td> <?= e($eq['reference']) ?> </td>
                            <td> <?= e($eq['designation']) ?> </td>
                            <?php
                            $couleur = match ($eq['etat']) {
                                'Disponible' => 'success',
                                'Prêté'      => 'warning',
                                'En panne'   => 'danger',
                                default      => 'secondary'
                            };
                            ?>
                            <td>
                                <span class="badge rounded-pill text-bg-<?= $couleur ?>">
                                    <?= e($eq['etat']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="detail.php?id=<?= (int) $eq['id'] ?>" class="btn btn-outline-primary btn-sm">Voir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>



        <h2 class="mb-4"> Nouveau prêt </h2>

        <?php if (!empty($erreurs)): ?>
            <div class="toast show bg-danger text-white border-0 mb-3"
                role="alert"
                aria-live="assertive"
                aria-atomic="true">

                <div class="d-flex justify-content-between">
                    <div class="toast-body">
                        <strong>Veuillez corriger les erreurs suivantes :</strong>

                        <ul class="mb-0 mt-2">
                            <?php foreach ($erreurs as $erreur): ?>
                                <li><?= htmlspecialchars($erreur) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <button type="button"
                        class="btn-close btn-close-white me-3 m-auto"
                        data-bs-dismiss="toast"
                        aria-label="Close">
                    </button>
                </div>
            </div>
        <?php endif; ?>

        <form action="formulaire.php" method="post" class="row g-2" novalidate>

            <div class="col-md-6">
                <label for="emprunteur" class="form-label"> Nom de l'emprunteur: </label>
                <input type="text" class="form-control" id="emprunteur"
                    name="emprunteur" required
                    value="<?= e($emprunteur ?? '') ?>">
            </div>

            <div class="col-md-6">
                <label for="email" class="form-label">Email:</label>
                <input type="email" class="form-control" id="email" name="email" required
                    value="<?= e($email ?? '') ?>">
            </div>


            <div class="col-md-12">
                <label for="equipement_id" class="form-label">Équipement:</label>


                <select class="form-control" id="equipement_id" name="equipement_id">
                    <?php foreach ($equipementsDisponibles as $eq): ?>
                        <option value="<?= (int) $eq['id'] ?>"
                            <?= $equipement_id  == $eq['id'] ? 'selected' : '' ?>>
                            <?= e($eq['designation']) ?></option>
                    <?php endforeach; ?>
                </select>

        
            </div>

            <div class="col-md-6">
                <label for="date_sortie" class="form-label">Date de sortie:</label>
                <input type="date" class="form-control" id="date_sortie" name="date_sortie" required
                    value="<?= e($date_sortie ?? '') ?>">
            </div>

            <div class="col-md-6">
                <label for="date_retour_prevue" class="form-label">Retour prévu:</label>
                <input type="date" class="form-control" id="date_retour_prevue" name="date_retour_prevue" required
                    value="<?= e($date_retour_prevue ?? '') ?>">
            </div>


            <div class="col-md-12">
                <label for="remarques" class="form-label">Remarque:</label>
                <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($remarques ?? '') ?></textarea>
            </div>


            <button type="submit" class="btn btn-primary">Enregistrer le Prêt</button>
        </form>


    </main>

  <?php include __DIR__ . '/inc/footer.php'; ?>
