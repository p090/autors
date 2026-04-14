<?php
// src/Services/AuthorService.php
namespace Services;

use Config\Config;
use Models\Author;

class AuthorService
{
    private $authorsDir;
    
    public function __construct()
    {
        $this->authorsDir = Config::get('authors_dir');
    }
    
    public function getAllAuthors()
    {
        $authors = [];
        
        if (!is_dir($this->authorsDir)) {
            return $authors;
        }
        
        $folders = scandir($this->authorsDir);
        
        foreach ($folders as $folder) {
            if ($folder === '.' || $folder === '..') continue;
            
            $authorPath = $this->authorsDir . '/' . $folder;
            if (is_dir($authorPath)) {
                try {
                    $authors[] = new Author($folder);
                } catch (\Exception $e) {
                    Config::log("Error loading author {$folder}: " . $e->getMessage(), 'error');
                }
            }
        }
        
        // Сортируем по имени
        usort($authors, function($a, $b) {
            return strcmp($a->getName(), $b->getName());
        });
        
        return $authors;
    }
    
    public function getAuthor($folder)
    {
        $authorPath = $this->authorsDir . '/' . $folder;
        if (!is_dir($authorPath)) {
            return null;
        }
        
        return new Author($folder);
    }
    
    public function createAuthor($data, $screenshot = null)
    {
        $author = new Author('');
        $author->save($data, $screenshot);
        return $author;
    }
    
    public function updateAuthor($folder, $data, $screenshot = null)
    {
        $author = $this->getAuthor($folder);
        if (!$author) {
            return null;
        }
        
        $author->save($data, $screenshot);
        return $author;
    }
    
    public function deleteAuthor($folder)
    {
        $author = $this->getAuthor($folder);
        if (!$author) {
            return false;
        }
        
        return $author->delete();
    }
    
    public function searchAuthors($searchTerm)
    {
        $authors = $this->getAllAuthors();
        
        if (empty($searchTerm)) {
            return $authors;
        }
        
        return array_filter($authors, function($author) use ($searchTerm) {
            return stripos($author->getBio(), $searchTerm) !== false || 
                   stripos($author->getName(), $searchTerm) !== false;
        });
    }
    
    public function getStats()
    {
        
        $authors = $this->getAllAuthors();
        $totalWorks = 0;
        $totalVideos = 0;
        $totalThumbnails = 0;
        
        foreach ($authors as $author) {
            $totalWorks += $author->getWorksCount();
            $totalVideos += $author->getVideosCount();
            $totalThumbnails += $author->getThumbnailsCount();
        }
        
        return [
            'total_authors' => count($authors),
            'total_works' => $totalWorks,
            'total_videos' => $totalVideos,
            'total_thumbnails' => $totalThumbnails
        ];
    }
    /**
     * Получает статистику по превью для всех авторов
     */
    public function getThumbnailsStats()
    {
        $authors = $this->getAllAuthors();
        $stats = [
            'total_authors' => count($authors),
            'authors_with_videos' => 0,
            'authors_needing_thumbnails' => 0,
            'total_videos' => 0,
            'total_thumbnails' => 0,
            'missing_thumbnails' => 0
        ];
        
        foreach ($authors as $author) {
            $videosCount = $author->getVideosCount();
            if ($videosCount > 0) {
                $stats['authors_with_videos']++;
                $stats['total_videos'] += $videosCount;
                $stats['total_thumbnails'] += $author->getThumbnailsCount();
                
                $neededThumbnails = min(12, $videosCount);
                $currentThumbnails = $author->getThumbnailsCount();
                if ($currentThumbnails < $neededThumbnails) {
                    $stats['authors_needing_thumbnails']++;
                    $stats['missing_thumbnails'] += $neededThumbnails - $currentThumbnails;
                }
            }
        }
        
        return $stats;
    }
}
?>