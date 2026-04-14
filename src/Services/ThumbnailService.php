<?php
// src/Services/ThumbnailService.php
namespace Services;

use Config\Config;

class ThumbnailService
{
    private $hasFFmpeg;
    
    public function __construct()
    {
        $this->hasFFmpeg = $this->checkFFmpeg();
    }
    
    private function checkFFmpeg()
    {
        $output = [];
        $returnVar = 0;
        exec('ffmpeg -version 2>&1', $output, $returnVar);
        return $returnVar === 0;
    }
    
    public function hasFFmpeg()
    {
        return $this->hasFFmpeg;
    }
    
    public function generateThumbnail($videoPath, $thumbnailPath)
    {
        if (!$this->hasFFmpeg) {
            return false;
        }
        
        if (file_exists($thumbnailPath)) {
            return true;
        }
        
        $thumbnailDir = dirname($thumbnailPath);
        if (!file_exists($thumbnailDir)) {
            mkdir($thumbnailDir, 0777, true);
        }
        
        $width = Config::get('thumbnail_width');
        $height = Config::get('thumbnail_height');
        $quality = Config::get('thumbnail_quality');
        
        $command = sprintf(
            'ffmpeg -i "%s" -ss 00:00:01 -vframes 1 -vf "scale=%d:%d:force_original_aspect_ratio=decrease,pad=%d:%d:(ow-iw)/2:(oh-ih)/2" -q:v %d "%s" 2>&1',
            $videoPath,
            $width,
            $height,
            $width,
            $height,
            $quality,
            $thumbnailPath
        );
        
        exec($command, $output, $returnVar);
        
        if ($returnVar === 0 && file_exists($thumbnailPath)) {
            Config::log("Thumbnail generated: " . basename($videoPath));
            return true;
        }
        
        Config::log("Failed to generate thumbnail: " . basename($videoPath), 'error');
        return false;
    }
    
    public function generateAuthorThumbnails($author)
    {
        $authorPath = $author->getPath();
        $metaFolder = $authorPath . '/meta';
        $works = $author->getWorks();
        $videos = array_filter($works, function($work) {
            return $work->isVideo();
        });
        
        $generated = 0;
        foreach ($videos as $video) {
            $thumbnailName = pathinfo($video->getName(), PATHINFO_FILENAME) . '_thumb.jpg';
            $thumbnailPath = $metaFolder . '/' . $thumbnailName;
            
            if ($this->generateThumbnail($video->getPath(), $thumbnailPath)) {
                $generated++;
            }
        }
        
        return $generated;
    }

     /**
     * Проверяет, нужно ли генерировать превью для автора
     * Возвращает true если превью меньше 12 или не хватает для всех видео
     */
    public function needsThumbnails($author)
    {
        $thumbnailsCount = $author->getThumbnailsCount();
        $videosCount = $author->getVideosCount();
        
        // Нужно генерировать если:
        // 1. Нет превью совсем
        // 2. Превью меньше 12 и меньше общего количества видео
        // 3. Превью меньше общего количества видео
        return $thumbnailsCount < 12 && $thumbnailsCount < $videosCount;
    }
    
    /**
     * Генерирует превью для всех авторов, у которых их не хватает
     * @return array Результаты генерации по каждому автору
     */
    public function generateAllMissingThumbnails($authorService)
    {
        if (!$this->hasFFmpeg) {
            return [
                'success' => false,
                'error' => 'FFmpeg не найден. Превью не могут быть созданы.',
                'results' => []
            ];
        }
        
        $authors = $authorService->getAllAuthors();
        $totalGenerated = 0;
        $authorsProcessed = 0;
        
        foreach ($authors as $author) {
            if ($this->needsThumbnails($author)) {
                $totalGenerated += $this->generateAuthorThumbnails($author);
                $authorsProcessed++;
            }
        }
        
        return [
            'success' => true,
            'authors_processed' => $authorsProcessed,
            'total_generated' => $totalGenerated
        ];
    }
}
?>