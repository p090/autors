<?php
// src/Controllers/GalleryController.php
namespace Controllers;

use Core\View;
use Services\AuthorService;

class GalleryController
{
    private $view;
    private $authorService;
    
    public function __construct()
    {
        $this->view = new View();
        $this->authorService = new AuthorService();
    }
    
    /**
     * Динамическая версия (используется при прямом доступе)
     */
    public function index()
    {
        $searchTerm = $_GET['search'] ?? '';
        $authors = $this->authorService->searchAuthors($searchTerm);
        $stats = $this->authorService->getStats();
        
        return $this->view
            ->setLayout('gallery')
            ->assign('authors', $authors)
            ->assign('stats', $stats)
            ->assign('searchTerm', $searchTerm)
            ->assign('isStatic', false)
            ->assign('inlineData', null)
            ->render('gallery/index');
    }
    
    /**
     * Статическая версия (для генерации HTML)
     */
     public function renderStatic()
    {
        $authors = $this->authorService->getAllAuthors();
        $stats = $this->authorService->getStats();
        
        // Подготавливаем данные для внедрения
        $inlineData = $this->prepareInlineData($authors);
        
        return $this->view
            ->setLayout('gallery')
            ->assign('authors', $authors)
            ->assign('stats', $stats)
            ->assign('searchTerm', '')
            ->assign('isStatic', true)
            ->assign('inlineData', $inlineData)
            ->render('gallery/index');
    }
    
    /**
     * Подготавливает данные для внедрения в HTML
     */
    private function prepareInlineData($authors)
    {
        $data = [];
        
        foreach ($authors as $author) {
            $works = $author->getWorks();
            $worksData = [];
            
            foreach ($works as $work) {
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
        
        return $data;
    }

    /**
     * API для получения данных автора (для динамической версии)
     */
    public function getAuthorWorks()
    {
        header('Content-Type: application/json');
        
        $folder = $_GET['folder'] ?? '';
        $author = $this->authorService->getAuthor($folder);
        
        if (!$author) {
            echo json_encode(['error' => 'Author not found']);
            exit;
        }
        
        $works = $author->getWorksForGallery();
        echo json_encode([
            'name' => $author->getName(),
            'works' => $works,
            'total' => count($works)
        ]);
        exit;
    }
}
?>