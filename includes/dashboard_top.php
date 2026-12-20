<?php
// Η σελίδα που κάνει require αυτό το αρχείο ορίζει πρώτα τα $basePath και $currentPage.
require_once __DIR__ . '/../app/menu.php';

$isLibrarian = is_librarian();
$role = $isLibrarian ? 'Librarian' : 'Member';
$username = htmlspecialchars($_SESSION['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$menuItems = dashboard_menu($isLibrarian);
[$pageTitle, $pageIcon] = $menuItems[$currentPage];
$isDashboardNavbar = true;
?>
<!doctype html>
<html class="dashboard-root" lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pageTitle ?> | Municipal Library</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <link rel="stylesheet" href="<?= $basePath ?>assets/css/library.css">
    <link rel="stylesheet" href="<?= $basePath ?>assets/css/dashboard.css">
    <script defer src="<?= $basePath ?>assets/js/library-nav.js"></script>
</head>
<body class="site-page dashboard-page">
    <?php require __DIR__ . '/navbar.php'; ?>

    <div class="dashboard-scrim" hidden aria-hidden="true"></div>
    <div class="columns is-0 dashboard-layout">
        <aside id="dashboard-sidebar" class="column is-one-quarter-desktop is-one-fifth-widescreen is-flex is-flex-direction-column dashboard-sidebar" aria-label="Library account">
            <div class="dashboard-profile">
                <p class="dashboard-name"><?= $username ?></p>
                <p class="dashboard-role"><?= $role ?></p>
            </div>

            <nav class="dashboard-menu" aria-label="Dashboard navigation">
                <ul>
                    <?php foreach ($menuItems as $itemPage => [$label, $icon, $href]): ?>
                        <li>
                            <a class="dashboard-action" href="<?= $basePath . $href ?>"
                                <?= $itemPage === $currentPage ? 'aria-current="page"' : '' ?>>
                                <i class="fa-solid <?= $icon ?>" aria-hidden="true"></i>
                                <?= $label ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <form class="dashboard-logout" action="<?= $basePath ?>logout.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                <button class="dashboard-action" type="submit">
                    <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>
                    Logout
                </button>
            </form>
        </aside>

        <main class="column dashboard-main">
            <h1><?= $pageTitle ?></h1>
