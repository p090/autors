<?php
// src/Models/Author.php
namespace Models;

use Config\Config;

class Author
{
    private $folder;
    private $name;
    private $bio;
    private $website;
    private $worksCount = 0;
    private $videosCount = 0;
    private $imagesCount = 0;
    private $thumbnailsCount = 0;
    private $hasMeta = false;
    private $works = [];
    private $path;
    
    public function __construct($folder)
    {
        $this->folder = $folder;
        $this->path = Config::get('authors_dir') . '/' . $folder;
        $this->loadMetadata();
        $this->scanWorks();
    }
    
    private function loadMetadata()
    {
        $xmlFile = $this->path . '/meta/info.xml';
        
        $this->name = $this->folder;
        $this->bio = 'Информация об авторе не указана';
        $this->website = '';
        
        if (file_exists($xmlFile)) {
            $xml = simplexml_load_file($xmlFile);
            if ($xml) {
                $this->name = (string)$xml->name;
                $this->bio = (string)$xml->bio;
                $this->website = (string)$xml->website;
                $this->hasMeta = true;
            }
        }
    }
    
    private function scanWorks()
    {
        if (!is_dir($this->path)) {
            return;
        }
        
        $files = scandir($this->path);
        
         
        foreach ($files as $file) {
            if ($file === '.' || $file === '..' || $file === 'meta') continue;
            
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($ext, Config::get('allowed_extensions'))) {
                $this->worksCount++;
                
                if (in_array($ext, Config::get('allowed_videos'))) {
                    $this->videosCount++;
                } else {
                    $this->imagesCount++;
                }
                
                $this->works[] = new Work($this->path, $file);
            }
        }
        // Подсчет превью
        $metaFolder = $this->path . '/meta';
        if (is_dir($metaFolder)) {
            $thumbFiles = scandir($metaFolder);
            foreach ($thumbFiles as $file) {
                if (preg_match('/_thumb\.(jpg|jpeg|png)$/i', $file)) {
                    $this->thumbnailsCount++;
                }
            }
        }
    }
    
    public function save(array $data, $screenshot = null)
    {
        $this->name = $data['name'];
        $this->bio = $data['bio'];
        $this->website = $data['website'] ?? '';
        
        // Создаем папку если нужно
        if (empty($this->folder)) {
            $this->folder = $this->generateFolderName($this->name);
            $this->path = Config::get('authors_dir') . '/' . $this->folder;
            mkdir($this->path, 0777, true);
            mkdir($this->path . '/meta', 0777, true);
        }
        
        // Сохраняем XML
        $xmlFile = $this->path . '/meta/info.xml';
        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><author></author>');
        $xml->addChild('name', htmlspecialchars($this->name));
        $xml->addChild('bio', htmlspecialchars($this->bio));
        $xml->addChild('website', htmlspecialchars($this->website));
        $xml->asXML($xmlFile);
        
        // Сохраняем скриншот
        if ($screenshot && $screenshot['error'] === UPLOAD_ERR_OK) {
            $uploadFile = $this->path . '/meta/screenshot.png';
            move_uploaded_file($screenshot['tmp_name'], $uploadFile);
        }
        
        return true;
    }
    
    public function delete()
    {
        return $this->deleteDir($this->path);
    }
    
    private function deleteDir($dir)
    {
        if (!file_exists($dir)) return true;
        if (!is_dir($dir)) return unlink($dir);
        
        foreach (scandir($dir) as $item) {
            if ($item == '.' || $item == '..') continue;
            if (!$this->deleteDir($dir . DIRECTORY_SEPARATOR . $item)) return false;
        }
        
        return rmdir($dir);
    }
    
    private function generateFolderName($name)
    {
        $cyr = ['а','б','в','г','д','е','ё','ж','з','и','й','к','л','м','н','о','п','р','с','т','у','ф','х','ц','ч','ш','щ','ъ','ы','ь','э','ю','я',' ','-'];
        $lat = ['a','b','v','g','d','e','yo','zh','z','i','y','k','l','m','n','o','p','r','s','t','u','f','kh','ts','ch','sh','shch','','y','','e','yu','ya','_','_'];
        
        $folder = str_replace($cyr, $lat, mb_strtolower($name, 'UTF-8'));
        $folder = preg_replace('/[^a-z0-9_]/', '', $folder);
        $folder = preg_replace('/_+/', '_', $folder);
        $folder = trim($folder, '_');
        
        if (empty($folder)) {
            $folder = 'author_' . time();
        }
        
        return $folder;
    }
    
    public function getWorks($limit = null, $offset = 0)
    {
        $works = $this->works;
        if ($limit !== null) {
            $works = array_slice($works, $offset, $limit);
        }
        return $works;
    }
    
    public function getWorksForGallery()
    {
        $galleryWorks = [];
        $videos = array_filter($this->works, function($work) {
            return $work->isVideo();
        });
        
        $images = array_filter($this->works, function($work) {
            return !$work->isVideo();
        });
        
        // Добавляем все изображения
        foreach ($images as $image) {
            $galleryWorks[] = $image->toArray();
        }
        $filteredVideos = array_filter($videos, function($video) {
            return $video->getThumbnail() !== null; 
        });
        
        // Добавляем до 12 видео
        $videosToShow = array_slice($filteredVideos, 0, 12);
        foreach ($videosToShow as $video) {
            $galleryWorks[] = $video->toArray();
        }
        
        return $galleryWorks;
    }
     /**
     * Возвращает список видео работ
     */
    public function getVideos()
    {
        return array_filter($this->works, function($work) {
            return $work->isVideo();
        });
    }
    // Getters
    public function getFolder() { return $this->folder; }
    public function getName() { return $this->name; }
    public function getBio() { return $this->bio; }
    public function getWebsite() { return $this->website; }
    public function getWorksCount() { return $this->worksCount; }
    public function getVideosCount() { return $this->videosCount; }
    public function getImagesCount() { return $this->imagesCount; }
    public function getThumbnailsCount() { return $this->thumbnailsCount; }
    public function hasMeta() { return $this->hasMeta; }
    public function getPath() { return $this->path; }
    public function getCivitaiLink() 
    { 
        $username = str_replace(' ', '_', $this->name);
        $username = preg_replace('/[^a-zA-Z0-9_]/', '', $username);
        return "https://civitai.com/user/{$username}/videos";
    }
    
    public function toArray()
    {
        return [
            'folder' => $this->folder,
            'name' => $this->name,
            'bio' => $this->bio,
            'website' => $this->website,
            'works_count' => $this->worksCount,
            'videos_count' => $this->videosCount,
            'images_count' => $this->imagesCount,
            'thumbnails_count' => $this->thumbnailsCount,
            'has_meta' => $this->hasMeta,
            'civitai_link' => $this->getCivitaiLink(),
            'path' => $this->path
        ];
    }
}
?>