<?php
// gallery.php - Публичная галерея
require_once 'autoload.php';

use Controllers\GalleryController;

// Обработка AJAX запросов
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
    $action = $_GET['action'] ?? '';
    $controller = new GalleryController();
    
    if ($action === 'getAuthorWorks') {
        $controller->getAuthorWorks();
    }
    exit;
}

// Показываем страницу галереи
$controller = new GalleryController();
echo $controller->index();
?>