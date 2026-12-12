<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/layout.php';
$page = (string) ($_GET['page'] ?? 'home');
$method = $_SERVER['REQUEST_METHOD'];
require __DIR__ . '/actions.php';
headerPage(ucfirst($page));
$allowedPages = ['home', 'menus', 'new', 'history', 'detail', 'report', 'users'];
if (!in_array($page, $allowedPages, true)) {
    http_response_code(404);
    echo '<h1>Halaman tidak ditemukan</h1>';
} else {
    $pageFile = $page === 'new' ? 'page_new_transaction.php' : 'page_' . $page . '.php';
    require __DIR__ . '/' . $pageFile;
}
footerPage();