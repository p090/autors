<?php
// src/Controllers/AdminController.php
namespace Controllers;

use Core\View;
use Services\AuthorService;
use Services\ThumbnailService;
use Services\GalleryService;

class AdminController
{
    private $view;
    private $authorService;
    private $thumbnailService;
    private $galleryService;
    
    public function __construct()
    {
        $this->view = new View();
        $this->authorService = new AuthorService();
        $this->thumbnailService = new ThumbnailService();
        $this->galleryService = new GalleryService();
    }
    
    public function index()
    {
        $stats = $this->authorService->getStats();
        
        // Подсчитываем сколько авторов нуждаются в превью
        $authors = $this->authorService->getAllAuthors();
        $authorsNeedingThumbnails = [];
        $totalMissingThumbnails = 0;
        
        foreach ($authors as $author) {
            if ($this->thumbnailService->needsThumbnails($author)) {
                //var_dump($author->getName()) ;
                $authorsNeedingThumbnails[] = $author->getName();
                $videosCount = $author->getVideosCount();
                $thumbnailsCount = $author->getThumbnailsCount();
                $totalMissingThumbnails += max(0, min(12, $videosCount) - $thumbnailsCount);
                //if ($totalMissingThumbnails < 0) $totalMissingThumbnails = 0;
            }
        }
        
        return $this->view
            ->setLayout('admin')
            ->assign('stats', $stats)
            ->assign('authors', $authors)
            ->assign('hasFFmpeg', $this->thumbnailService->hasFFmpeg())
            ->assign('authorsNeedingThumbnails', count($authorsNeedingThumbnails))
            ->assign('authorsNeedingThumbnailsNames', $authorsNeedingThumbnails)
            ->assign('totalMissingThumbnails', $totalMissingThumbnails)
            ->render('admin/index');
    }
    /**
     * Генерация превью для всех авторов
     */
    public function generateAllThumbnails()
    {
        header('Content-Type: application/json');
        
        if (!$this->thumbnailService->hasFFmpeg()) {
            echo json_encode([
                'success' => false,
                'error' => 'FFmpeg не найден. Установите FFmpeg для создания превью видео.'
            ]);
            exit;
        }
        
        $result = $this->thumbnailService->generateAllMissingThumbnails($this->authorService);
        
        if ($result['success']) {
            $message = "Создано {$result['total_generated']} превью для {$result['authors_processed']} авторов";
            if ($result['total_generated'] === 0) {
                $message = "Все превью уже созданы. Ничего не требовало обновления.";
            }
            
            echo json_encode([
                'success' => true,
                'message' => $message,
                'details' => $result
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'error' => $result['error']
            ]);
        }
        exit;
    }
    public function getAuthors()
    {
        header('Content-Type: application/json');
        $authors = $this->authorService->getAllAuthors();
        
        $authorsArray = array_map(function($author) {
            return $author->toArray();
        }, $authors);
        
        echo json_encode($authorsArray);
        exit;
    }
    
    public function getAuthor()
    {
        header('Content-Type: application/json');
        $folder = $_GET['folder'] ?? '';
        
        $author = $this->authorService->getAuthor($folder);
        if (!$author) {
            echo json_encode(['error' => 'Author not found']);
            exit;
        }
        
        echo json_encode([
            'name' => $author->getName(),
            'bio' => $author->getBio(),
            'website' => $author->getWebsite()
        ]);
        exit;
    }
    
    public function saveAuthor()
    {
        header('Content-Type: application/json');
        
        $folder = $_POST['folder'] ?? '';
        $data = [
            'name' => $_POST['name'] ?? '',
            'bio' => $_POST['bio'] ?? '',
            'website' => $_POST['website'] ?? ''
        ];
        
        if (empty($data['name']) || empty($data['bio'])) {
            echo json_encode(['error' => 'Name and bio are required']);
            exit;
        }
        
        $screenshot = $_FILES['screenshot'] ?? null;
        
        if (empty($folder)) {
            $author = $this->authorService->createAuthor($data, $screenshot);
            $folder = $author->getFolder();
        } else {
            $author = $this->authorService->updateAuthor($folder, $data, $screenshot);
        }
        
        if ($author) {
            echo json_encode(['success' => true, 'folder' => $folder]);
        } else {
            echo json_encode(['error' => 'Failed to save author']);
        }
        exit;
    }
    
    public function deleteAuthor()
    {
        header('Content-Type: application/json');
        
        $folder = $_POST['folder'] ?? '';
        
        if ($this->authorService->deleteAuthor($folder)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['error' => 'Failed to delete author']);
        }
        exit;
    }
    
    
    public function regenerateThumbnails()
    {
        header('Content-Type: application/json');
        
        $folder = $_POST['folder'] ?? '';
        $author = $this->authorService->getAuthor($folder);
        
        if (!$author) {
            echo json_encode(['error' => 'Author not found']);
            exit;
        }
        
        $generated = $this->thumbnailService->generateAuthorThumbnails($author);
        echo json_encode([
            'success' => true,
            'message' => "Создано {$generated} превью для видео"
        ]);
        exit;
    }
    public function generateGallery()
    {
        header('Content-Type: application/json');
        
        $htmlResult = $this->galleryService->generateStaticHTML();
        $jsonResult = $this->galleryService->generateDataJSON();
        
        if ($htmlResult && $jsonResult) {
            echo json_encode([
                'success' => true, 
                'message' => 'Галерея успешно сгенерирована!',
                'html_generated' => true,
                'json_generated' => true
            ]);
        } elseif ($htmlResult) {
            echo json_encode([
                'success' => true, 
                'message' => 'HTML сгенерирован, но JSON не создан',
                'warning' => true
            ]);
        } else {
            echo json_encode(['error' => 'Не удалось сгенерировать галерею']);
        }
        exit;
    }
    public function handleAjax()
    {
        $action = $_POST['action'] ?? $_GET['action'] ?? '';
        
        switch ($action) {
            case 'getAuthors':
                $this->getAuthors();
                break;
            case 'getAuthor':
                $this->getAuthor();
                break;
            case 'saveAuthor':
                $this->saveAuthor();
                break;
            case 'deleteAuthor':
                $this->deleteAuthor();
                break;
            case 'generate':
                $this->generateGallery();
                break;
            case 'regenerateThumbnails':
                $this->regenerateThumbnails();
                break;
            case 'generateAllThumbnails':
                $this->generateAllThumbnails();
                break;
            default:
                echo json_encode(['error' => 'Unknown action']);
        }
    }
}
?>