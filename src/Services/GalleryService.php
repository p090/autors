<?php
// src/Services/GalleryService.php
namespace Services;

use Config\Config;

class GalleryService
{
    private $authorService;
    
    public function __construct()
    {
        $this->authorService = new AuthorService();
    }
    
    /**
     * Генерирует статический HTML файл, используя существующий контроллер
     */
    public function generateStaticHTML()
    {
        // Получаем HTML через контроллер
        $controller = new \Controllers\GalleryController();
        $html = $controller->renderStatic();
        
        $outputFile = Config::get('public_dir') . '/../gallery.html';
        return file_put_contents($outputFile, $html) !== false;
    }
    
    /**
     * Генерирует JSON файл с данными всех авторов для статической версии
     */
    public function generateDataJSON()
    {
        $authors = $this->authorService->getAllAuthors();
        $data = [];
        
        foreach ($authors as $author) {
            $works = $author->getWorks();
            $worksData = [];
            
            foreach ($works as $work) {
                //$work_data = $work->toArray();
                $worksData[] = $work->toArray();
            }
            
            $data[] = [
                'id' => $author->getFolder(),
                'name' => $author->getName(),
                'bio' => $author->getBio(),
                'website' => $author->getWebsite(),
                'civitai_link' => $author->getCivitaiLink(),
                'works_count' => $author->getWorksCount(),
                'videos_count' => $author->getVideosCount(),
                'images_count' => $author->getImagesCount(),
                'works' => $worksData
            ];
        }
        
        $jsonFile = Config::get('public_dir') . '/data/authors.json';
        $jsonDir = dirname($jsonFile);
        
        if (!file_exists($jsonDir)) {
            mkdir($jsonDir, 0777, true);
        }
        
        return file_put_contents($jsonFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
    }
}
?>