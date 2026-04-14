<?php
// index.php - Точка входа
require_once 'autoload.php';

use Controllers\AdminController;

// Определяем действие
$action = $_POST['action'] ?? $_GET['action'] ?? 'index';

$controller = new AdminController();

// Обработка AJAX запросов
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
    $controller->handleAjax();
    exit;
}

// Обычный запрос - показываем страницу админки
echo $controller->index();
?>