
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">

    <title><?= htmlspecialchars($titre ?? 'Prêt de matériel') ?></title>
</head>

<body>

<nav class="navbar navbar-expand-md bg-light bg-body-tertiary">
    <div class="container">

        <h1 class="navbar-brand">Prêt de matériel</h1>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasNavbar">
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
                        <a class="nav-link <?= ($pageActive ?? '') === 'accueil' ? 'active' : '' ?>"
                           href="index.php">Accueil</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($pageActive ?? '') === 'liste' ? 'active' : '' ?>"
                           href="liste.php">Liste des éléments</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($pageActive ?? '') === 'formulaire' ? 'active' : '' ?>"
                           href="formulaire.php">Nouveau prêt</a>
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
