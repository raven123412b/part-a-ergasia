<?php
// Οι μεταβλητές ορίζονται από τη σελίδα που κάνει require το navbar.
$basePath = $basePath ?? '';
$showAuthButtons = !($isDashboardNavbar ?? false);
$showSectionLinks = $showAuthButtons && ($showSectionLinks ?? false);
?>
<nav class="navbar library-nav" aria-label="Main navigation">
    <div class="navbar-brand">
        <?php if (!$showAuthButtons): ?>
            <button type="button" class="navbar-burger library-burger dashboard-menu-toggle"
                aria-label="Dashboard menu" aria-controls="dashboard-sidebar" aria-expanded="false" data-dashboard-toggle>
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
            </button>
        <?php endif; ?>
        <a class="navbar-item library-brand" href="<?= $basePath ?>index.php">
            <span class="library-mark" aria-hidden="true"></span>
            Municipal Library
        </a>
        <?php if ($showAuthButtons): ?>
            <button type="button" class="navbar-burger library-burger"
                aria-label="Main menu" aria-controls="library-navbar-menu" aria-expanded="false" data-library-menu-toggle>
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
            </button>
        <?php else: ?>
            <span class="library-account-icon fa-regular fa-circle-user is-hidden-desktop" aria-hidden="true"></span>
        <?php endif; ?>
    </div>

    <?php if ($showAuthButtons): ?>
        <div class="navbar-menu" id="library-navbar-menu">
            <?php if ($showSectionLinks): ?>
                <div class="navbar-start library-section-links">
                    <a class="navbar-item" href="#overview">At the Library</a>
                    <a class="navbar-item" href="#about">About Us</a>
                    <a class="navbar-item" href="#contact">Contact</a>
                </div>
            <?php endif; ?>
            <div class="navbar-end">
                <div class="navbar-item">
                    <div class="buttons">
                        <button type="button" class="button is-small library-login" data-auth-form="signIn">Login</button>
                        <button type="button" class="button is-small library-register" data-auth-form="signUp">Register</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</nav>
