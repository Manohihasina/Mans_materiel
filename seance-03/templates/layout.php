<?php
$chemin = chemin_courant();

$pageAccueil = $chemin === '/';
$pageListe = $chemin === '/equipements'
    || preg_match('#^/equipements/\d+$#', $chemin);
$pageFormulaire = $chemin === '/prets/nouveau';
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="<?= e(url('/css/styles.css')) ?>" rel="stylesheet">

    <title><?= e($titre ?: NOM_APPLICATION) ?></title>
</head>

<body>

<nav class="navbar navbar-expand-md bg-body-tertiary">
    <div class="container">

        <a class="navbar-brand" href="<?= e(url('/')) ?>">
            Prêt de matériel
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasNavbar"
                aria-controls="offcanvasNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="offcanvas offcanvas-end bg-body-tertiary"
             tabindex="-1" id="offcanvasNavbar">

            <div class="offcanvas-header">
                <h5 class="offcanvas-title">Prêt de matériel</h5>
                <button type="button" class="btn-close"
                        data-bs-dismiss="offcanvas"></button>
            </div>

            <div class="offcanvas-body">
                <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">

                    <li class="nav-item">
                        <a class="nav-link <?= $pageAccueil ? 'active' : '' ?>"
                           href="<?= e(url('/')) ?>">
                            Accueil
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $pageListe ? 'active' : '' ?>"
                           href="<?= e(url('/equipements')) ?>">
                            Liste des éléments
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $pageFormulaire ? 'active' : '' ?>"
                           href="<?= e(url('/prets/nouveau')) ?>">
                            Nouveau prêt
                        </a>
                    </li>

                </ul>
            </div>
        </div>

        <div class="ms-auto">
            <button id="themeToggle" class="btn btn-secondary">
                🌙 Mode sombre
            </button>
        </div>

    </div>
</nav>

<?= $contenu ?>

<footer class="container mt-5 py-3 border-top text-center text-muted small">
    <p class="mb-0">© 2026 ITUniversity</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const btn = document.getElementById('themeToggle');

    btn.addEventListener('click', () => {
        const html = document.documentElement;
        const dark = html.getAttribute('data-bs-theme') === 'dark';

        html.setAttribute('data-bs-theme', dark ? 'light' : 'dark');
        btn.textContent = dark ? '🌙 Mode sombre' : '☀️ Mode clair';
    });
</script>

</body>
</html>
