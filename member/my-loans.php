<?php
require_once __DIR__ . '/../app/auth.php';

require_role('Member', '../');

$basePath = '../';
$currentPage = 'my-loans';
require __DIR__ . '/../includes/placeholder_page.php';
