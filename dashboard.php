<?php
require_once __DIR__ . '/app/auth.php';

require_user();

$basePath = '';
$currentPage = 'dashboard';
require __DIR__ . '/includes/dashboard_top.php';
?>
            <p class="dashboard-greeting">Welcome, <?= $username ?>!</p>
            <p class="dashboard-session">You are logged in as <?= $role ?>.</p>
            <section class="dashboard-card" aria-labelledby="dashboard-welcome-title">
                <i class="fa-solid fa-book-open dashboard-card-icon" aria-hidden="true"></i>
                <h2 id="dashboard-welcome-title">Welcome to Municipal Library</h2>
                <p>Use the menu to navigate through the library system.</p>
            </section>
<?php require __DIR__ . '/includes/dashboard_bottom.php'; ?>
