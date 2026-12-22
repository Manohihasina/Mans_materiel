<?php 
include __DIR__ . '/inc/function.php';
$pdo = connecter();

if (isset($_GET['id'])) {
    $pret_id = $_GET['id'];
    marquerPretCommeRetourne($pdo, $pret_id);
    header('Location: liste.php');
}

?>