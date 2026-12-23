<?php 

function action_accueil(): void
{
    vue('accueil', [], NOM_APPLICATION);
}

function action_liste(): void
{
    $pdo = connecter();


    $q = trim($_GET['q'] ?? '');


    $stmt = $pdo->prepare("
        SELECT *
        FROM equipements
        WHERE designation LIKE :recherche
        ORDER BY reference
    ");

    $stmt->execute([
        'recherche' => '%' . $q . '%'
    ]);

    $equipements = $stmt->fetchAll();

    vue('liste', [
        'equipements' => $equipements,
        'q' => $q
    ], 'Liste des équipements');
}


function action_detail(int $id): void
{
    $pdo = connecter();


    $stmt = $pdo->prepare(
        'SELECT * FROM equipements WHERE id = ?'
    );
    $stmt->execute([$id]);

    $equipement = $stmt->fetch();


    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
    }


    $stmt = $pdo->prepare(
        'SELECT * FROM prets
         WHERE equipement_id = ?
         ORDER BY date_sortie DESC'
    );
    $stmt->execute([$id]);

    $historiquePrets = $stmt->fetchAll();

    vue('detail', [
        'equipement' => $equipement,
        'historiquePrets' => $historiquePrets
    ], 'Détail de l’équipement');
}

function action_formulaire(): void
{
    $pdo = connecter();


    $equipements = $pdo->query(
        'SELECT * FROM equipements ORDER BY reference'
    )->fetchAll();


    $equipementsDisponibles = $pdo->query(
        "SELECT * FROM equipements
         WHERE etat = 'Disponible'
         ORDER BY reference"
    )->fetchAll();

    $valeurs = [
        'equipement_id' => $_GET['equipement'] ?? '',
        'emprunteur' => '',
        'email' => '',
        'date_sortie' => '',
        'date_retour_prevue' => '',
        'remarques' => ''
    ];

    vue('formulaire', [
        'equipements' => $equipements,
        'equipementsDisponibles' => $equipementsDisponibles,
        'valeurs' => $valeurs,
        'erreurs' => []
    ], 'Nouveau prêt');
}


function action_enregistrer(): void
{
    $pdo = connecter();


    $valeurs = [
        'equipement_id' => trim($_POST['equipement_id'] ?? ''),
        'emprunteur' => trim($_POST['emprunteur'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'date_sortie' => trim($_POST['date_sortie'] ?? ''),
        'date_retour_prevue' => trim($_POST['date_retour_prevue'] ?? ''),
        'remarques' => trim($_POST['remarques'] ?? '')
    ];

    $erreurs = [];


    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }


    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail est invalide.";
    }

    if (
        $valeurs['date_sortie'] === ''
        || $valeurs['date_retour_prevue'] === ''
    ) {
        $erreurs[] = "Les deux dates sont obligatoires.";
    } elseif ($valeurs['date_retour_prevue'] < $valeurs['date_sortie']) {
        $erreurs[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
    }


    $equipementId = filter_var(
        $valeurs['equipement_id'],
        FILTER_VALIDATE_INT
    );

    if ($equipementId === false || $equipementId <= 0) {
        $erreurs[] = "Veuillez sélectionner un équipement valide.";
    } else {
        $stmt = $pdo->prepare(
            "SELECT id FROM equipements
             WHERE id = ? AND etat = 'Disponible'"
        );
        $stmt->execute([$equipementId]);

        if (!$stmt->fetch()) {
            $erreurs[] = "L'équipement sélectionné n'est pas disponible.";
        }
    }


    if (!empty($erreurs)) {
        $equipements = $pdo->query(
            'SELECT * FROM equipements ORDER BY reference'
        )->fetchAll();

        $equipementsDisponibles = $pdo->query(
            "SELECT * FROM equipements
             WHERE etat = 'Disponible'
             ORDER BY reference"
        )->fetchAll();

        vue('formulaire', [
            'equipements' => $equipements,
            'equipementsDisponibles' => $equipementsDisponibles,
            'valeurs' => $valeurs,
            'erreurs' => $erreurs
        ], 'Nouveau prêt');

        return;
    }


    try {
        $pdo->beginTransaction();


        $stmt = $pdo->prepare(
            "UPDATE equipements
             SET etat = 'Prêté'
             WHERE id = ? AND etat = 'Disponible'"
        );

        $stmt->execute([$equipementId]);

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException(
                "Cet équipement n'est plus disponible."
            );
        }

        // Insérer le prêt
        $stmt = $pdo->prepare(
            "INSERT INTO prets (
                equipement_id,
                emprunteur,
                email,
                date_sortie,
                date_retour_prevue,
                remarques
            ) VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $equipementId,
            $valeurs['emprunteur'],
            $valeurs['email'],
            $valeurs['date_sortie'],
            $valeurs['date_retour_prevue'],
            $valeurs['remarques']
        ]);

        $pdo->commit();


        rediriger('/equipements/' . $equipementId);

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }


        $equipements = $pdo->query(
            'SELECT * FROM equipements ORDER BY reference'
        )->fetchAll();

        $equipementsDisponibles = $pdo->query(
            "SELECT * FROM equipements
             WHERE etat = 'Disponible'
             ORDER BY reference"
        )->fetchAll();

        $erreurs[] = $e instanceof RuntimeException
            ? $e->getMessage()
            : "Une erreur est survenue pendant l'enregistrement.";

        vue('formulaire', [
            'equipements' => $equipements,
            'equipementsDisponibles' => $equipementsDisponibles,
            'valeurs' => $valeurs,
            'erreurs' => $erreurs
        ], 'Nouveau prêt');
    }
}
function action_retour(int $id): void
{
    $pdo = connecter();

    try {
        $pdo->beginTransaction();

  
        $stmt = $pdo->prepare(
            'SELECT * FROM prets WHERE id = ?'
        );
        $stmt->execute([$id]);

        $pret = $stmt->fetch();

        if (!$pret) {
            $pdo->rollBack();
            erreur(404, 'Prêt introuvable.');
        }

        
        if ($pret['date_retour_effective'] !== null) {
            $pdo->rollBack();
            erreur(409, 'Ce prêt a déjà été retourné.');
        }

        $stmt = $pdo->prepare(
            'UPDATE prets
             SET date_retour_effective = CURRENT_DATE
             WHERE id = ? AND date_retour_effective IS NULL'
        );

        $stmt->execute([$id]);

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException(
                "Impossible d'enregistrer le retour."
            );
        }

    
        $stmt = $pdo->prepare(
            "UPDATE equipements
             SET etat = 'Disponible'
             WHERE id = ? AND etat = 'Prêté'"
        );

        $stmt->execute([$pret['equipement_id']]);

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException(
                "Impossible de mettre l'équipement à jour."
            );
        }

     
        $pdo->commit();

        
        rediriger('/equipements/' . (int) $pret['equipement_id']);

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        erreur(
            500,
            "Une erreur est survenue lors de l'enregistrement du retour."
        );
    }
}

?>