<?php
require_once __DIR__ . '/../app/auth.php';

require_role('Librarian', '../');

$basePath = '../';
$currentPage = 'manage-books';
require __DIR__ . '/../includes/placeholder_page.php';
