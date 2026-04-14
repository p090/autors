<?php
// config/config.php
namespace Config;
ini_set('max_execution_time', 300); // 300 seconds = 5 minutes
class Config
{
    private static $config = [];
    
    public static function init()
    {
        self::$config = [
            // Пути
            'authors_dir' => __DIR__ . '/../authors',
            'logs_dir' => __DIR__ . '/../logs',
            'public_dir' => __DIR__ . '/../public',
            'templates_dir' => __DIR__ . '/../templates',
            
            // Настройки медиа
            'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'mp4', 'webm', 'mov'],
            'allowed_images' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
            'allowed_videos' => ['mp4', 'webm', 'mov'],
            
            // Настройки превью
            'thumbnail_width' => 400,
            'thumbnail_height' => 400,
            'thumbnail_quality' => 85,
            
            // Пагинация
            'items_per_page' => 20,
            
            // Режим отладки
            'debug' => true,
        ];
        
        // Создаем необходимые директории вап 
        self::createDirectories();
    }
    
    public static function get($key, $default = null)
    {
        return self::$config[$key] ?? $default;
    }
    
    public static function set($key, $value)
    {
        self::$config[$key] = $value;
    }
    
    private static function createDirectories()
    {
        $dirs = [
            self::get('authors_dir'),
            self::get('logs_dir'),
            self::get('public_dir') . '/uploads'
        ];
        
        foreach ($dirs as $dir) {
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }
        }
    }
    
    public static function log($message, $type = 'info')
    {
        if (!self::get('debug')) {
            return;
        }
        
        $logFile = self::get('logs_dir') . '/debug.log';
        $timestamp = date('[Y-m-d H:i:s]');
        $logEntry = "{$timestamp} [{$type}] {$message}\n";
        file_put_contents($logFile, $logEntry, FILE_APPEND);
    }
}

// Инициализируем конфиг
Config::init();
?>