<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

$q = $_GET['q'] ?? '';

$stmt = $pdo->prepare("
    SELECT * FROM equipements
    WHERE designation LIKE ?
    ORDER BY reference
");

$stmt->execute(["%$q%"]);

$equipements = $stmt->fetchAll();

$titre = "Liste des équipements";
$pageactive = 'liste';
include __DIR__ . '/inc/header.php';


?>



    <main class="container my-4">
            <form action="liste.php" method="GET" class="mb-3">
    <div class="input-group">
        <input
            type="text"
            name="q"
            class="form-control"
            placeholder="Rechercher par désignation..."
            value="<?= e($_GET['q'] ?? '') ?>"
        >

        <button type="submit" class="btn btn-primary">
            Rechercher
        </button>
    </div>
</form>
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
    </main>
<?php include __DIR__ . '/inc/footer.php'; ?>












