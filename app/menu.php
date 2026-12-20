<?php
function dashboard_menu(bool $isLibrarian): array
{
    $items = ['dashboard' => ['Dashboard', 'fa-table-cells-large', 'dashboard.php']];

    return $items + ($isLibrarian
        ? [
            'manage-books' => ['Manage Books', 'fa-book-open', 'librarian/manage-books.php'],
            'manage-reservations' => ['Manage Reservations', 'fa-calendar-check', 'librarian/manage-reservations.php'],
            'manage-loans' => ['Manage Loans', 'fa-book', 'librarian/manage-loans.php'],
        ]
        : [
            'catalogue' => ['Book Catalogue', 'fa-book-open', 'member/catalogue.php'],
            'my-reservations' => ['My Reservations', 'fa-calendar-check', 'member/my-reservations.php'],
            'my-loans' => ['My Loans', 'fa-book', 'member/my-loans.php'],
        ]);
}
