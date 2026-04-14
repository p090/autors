<?php
// autoload.php
spl_autoload_register(function ($class) {
    // Префикс пространства имен
    $prefix = '';
    
    // Базовые директории для пространств имен
    $baseDirs = [
        '' => __DIR__ . '/src/',
        'Config\\' => __DIR__ . '/config/',
    ];
    
    // Проходим по базовым директориям
    foreach ($baseDirs as $prefix => $baseDir) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            continue;
        }
        
        $relativeClass = substr($class, $len);
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
        
        if (file_exists($file)) {
            require $file;
            return;
        }
    }
    
    // Если класс не найден в пространствах имен, ищем в src напрямую
    $file = __DIR__ . '/src/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require $file;
        return;
    }
    
    // Логируем ошибку если класс не найден
    error_log("Class {$class} not found");
});
?>