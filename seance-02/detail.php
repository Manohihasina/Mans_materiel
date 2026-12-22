<?php
include __DIR__ . '/inc/function.php';

$pdo = connecter();
$equipement_id = $_GET['id'] ?? '';

if($equipement_id === '' || $equipement_id <= 0) {
    http_response_code(404);
    exit('erreur 404 : équipement introuvable');
}

$equipementDetail = getEquipmentById($pdo, (int) $equipement_id);

if (!$equipementDetail) {
    http_response_code(404);
    exit('erreur 404 : équipement introuvable');
}

$historiquePrets = getHistoryByEquipmentId($pdo, (int) $equipement_id);
$titre = "Details de l'equipement";
$pageactive = 'liste';

//  echo "<pre>";
//  print_r($historiquePrets);
include __DIR__ . '/inc/header.php';
?>  


    <main class="container my-4">

        <ul class="pagination">
            <li class="page-item">
                <a class="page-link" href="liste.php" aria-label="Previous">
                    <span aria-hidden="true">&laquo Retour à la liste </span>
                </a>
            </li>
        </ul>

        <div class="card">
            <div class="position-relative">
                <div class="position-absolute top-0 end-0 mt-2 me-2">
                       <?php
                            $couleur = match ($equipementDetail['etat']) {
                                'Disponible' => 'success',
                                'Prêté'      => 'warning',
                                'En panne'   => 'danger',
                                default      => 'secondary'
                            };
                            ?>
                    <span class="badge text-bg-<?php echo $couleur; ?>"><?php echo echapper($equipementDetail['etat'] ?? ''); ?></span>
                </div>

            </div>

            <h5 class="card-header"> <?php echo echapper($equipementDetail['reference'] ?? ''); ?></h5>

            <div class="card-body">
                <h5 class="card-title"> <?php echo echapper($equipementDetail['designation'] ?? ''); ?></h5>
                <p class="card-text"> Acheté en 2023</p>
                <?php if ($equipementDetail['etat'] === 'Disponible'): ?>
                    <a href="formulaire.php?id=<?= (int) $equipementDetail['id'] ?>" class="btn btn-primary"> Emprunter</a>
                <?php endif; ?>
                <?php if ($equipementDetail['etat'] === 'Prêté'): ?>
                    <a href="#" class="btn btn-secondary disabled"> Emprunté</a>    
                <?php endif; ?>
            </div>
        </div>

        <h2 class="my-4">Historique des emprunts</h2>
        
      
        <ol class="list-group list-group-numbered">
           

            <?php 
            foreach ($historiquePrets as $pret): ?>
            <li class="list-group-item d-flex justify-content-between align-items-start">
                <div class="ms-2 me-auto">
                    <div class="fw-bold"> <?php echo echapper($pret['emprunteur'] ?? ''); ?> </div>
                    date de sortie: <?php echo echapper($pret['date_sortie'] ?? ''); ?> | date de retour prévue: <?php echo echapper($pret['date_retour_prevue'] ?? ''); ?>

                    <?php if ($pret['date_retour_effective']): ?>
                        | date de retour effective: <?php echo echapper($pret['date_retour_effective'] ?? ''); ?>
                    <?php else: ?>
                        | <a href="retour.php?id=<?= (int) $pret['id'] ?>" class="btn btn-secondary "> Enregistrer le retour </a>  
                    <?php endif; ?>
                    
                </div>

            </li>
            <?php endforeach; ?>
        </ol>



    </main>

    <?php include __DIR__ . '/inc/footer.php'; ?>
  



