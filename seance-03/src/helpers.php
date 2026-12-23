<?php

require_once __DIR__ . '/config.php';


function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}


function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'success',
        'Prêté'      => 'warning',
        'En panne'   => 'danger',
        default      => 'secondary'
    };
}


function url(string $chemin): string
{
    return $chemin;
}


function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    $fichier = RACINE . '/templates/' . $gabarit . '.php';

    if (!is_file($fichier)) {
        erreur(500, 'Le template demandé est introuvable.');
    }

    extract($donnees, EXTR_SKIP);

    ob_start();
    require $fichier;
    $contenu = ob_get_clean();

    require RACINE . '/templates/layout.php';
}


function rediriger(string $chemin): void
{
    header('Location: ' . url($chemin));
    exit;
}


function erreur(int $code, string $message): void
{
    http_response_code($code);

    vue('erreur', [
        'message' => $message
    ], 'Erreur ' . $code);

    exit;
}


function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}