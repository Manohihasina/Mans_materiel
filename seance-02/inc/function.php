<?php 
require __DIR__ . '/db.php';

function getEquipments(PDO $pdo): array
{
    return $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
}

function getEquipmentByetatDisponible(PDO $pdo): array
{
    return $pdo->query('SELECT * FROM equipements WHERE etat = "Disponible" ORDER BY reference')->fetchAll();
}

function verifierDisponibilite(PDO $pdo, int $equipement): bool
{
    $stmt = $pdo->prepare("
        SELECT id
        FROM equipements
        WHERE id = ? AND etat = 'Disponible'
    ");

    $stmt->execute([$equipement]);

    return (bool) $stmt->fetch();
}


function insererPret(PDO $pdo, array $data): bool
{
    $stmt = $pdo->prepare('
        INSERT INTO prets
        (equipement_id, emprunteur, email, date_sortie, date_retour_prevue , date_retour_effective ,remarques)
        VALUES (?,?,?,?,?,?,?)
    ');

    return $stmt->execute([
        $data['equipement_id'],
        $data['emprunteur'],
        $data['email'],
        $data['date_sortie'],
        $data['date_retour_prevue'],
        $data['date_retour_effective'] ?? null,
        $data['remarques']
    ]);
}

function rendreIndisponible(PDO $pdo, int $equipement): bool
{
    $stmt = $pdo->prepare("
        UPDATE equipements
        SET etat = 'Prêté'
        WHERE id = ?
    ");

    return $stmt->execute([$equipement]);
}



function enregistrerPret(PDO $pdo, array $data): void
{
    try {
        $pdo->beginTransaction();

        // 1. Vérifier et verrouiller l'équipement
        $stmt = $pdo->prepare("
            SELECT id
            FROM equipements
            WHERE id = ? AND etat = 'Disponible'
            
        ");

        $stmt->execute([$data['equipement_id']]);

        if (!$stmt->fetch()) {
            throw new Exception("Cet équipement n'est plus disponible.");
        }

        // // 2. Insérer le prêt
        insererPret($pdo, $data);

        // 3. Passer l'équipement à l'état Prêté
        rendreIndisponible($pdo, (int) $data['equipement_id']);

        // 4. Valider la transaction
        $pdo->commit();

    } catch (Throwable $e) {

        // Annuler toutes les opérations en cas d'erreur
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}

function echapper($valeur): string
{
    return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8');
}

function getEquipmentById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function getHistoryByEquipmentId(PDO $pdo, int $equipmentId): array
{
    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
    $stmt->execute([$equipmentId]);
    return $stmt->fetchAll();
}

function getPretenCoursByEquipmentId(PDO $pdo, int $equipmentId): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? AND date_retour_effective IS NULL ORDER BY date_sortie DESC LIMIT 1');
    $stmt->execute([$equipmentId]);
    return $stmt->fetch() ?: null;
}

function rendreDisponible(PDO $pdo, int $equipement): bool
{
    $stmt = $pdo->prepare("
        UPDATE equipements
        SET etat = 'Disponible'
        WHERE id = ?
    ");

    return $stmt->execute([$equipement]);
}

function getPretById(PDO $pdo, int $pretId): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
    $stmt->execute([$pretId]);
    return $stmt->fetch() ?: null;
}

function marquerPretCommeRetourne(PDO $pdo, int $pretId): bool
{
    $stmt = $pdo->prepare("
        UPDATE prets
        SET date_retour_effective = CURRENT_DATE
        WHERE id = ?
    ");

    $result = $stmt->execute([$pretId]);

    // Also make the equipment available again
    $pret = getPretById($pdo, $pretId);
    if ($pret) {
        rendreDisponible($pdo, (int) $pret['equipement_id']);
    }

    return $result;
}

?>