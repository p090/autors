<?php
// src/Models/Work.php
namespace Models;

use Config\Config;

class Work
{
    private $path;
    private $name;
    private $type;
    private $thumbnail;
    
    public function __construct($authorPath, $fileName)
    {
        $this->path = $authorPath . '/' . $fileName;
        $this->name = $fileName;
        
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $this->type = in_array($ext, Config::get('allowed_videos')) ? 'video' : 'image';
        
        // Проверяем наличие превью
        $thumbnailName = pathinfo($fileName, PATHINFO_FILENAME) . '_thumb.jpg';
        $thumbnailPath = $authorPath . '/meta/' . $thumbnailName;
        if (file_exists($thumbnailPath)) {
            $this->thumbnail = $thumbnailPath;
        }
    }
    
    public function isVideo()
    {
        return $this->type === 'video';
    }
    
    public function getPath()
    {
        return $this->path;
    }
    public function getName()
    {
        return $this->name;
    }
    
    
    public function getRelativePath($basePath = null)
    {
        if ($basePath === null) {
            $basePath = dirname(Config::get('templates_dir'));
        }
        
        $absolutePath = str_replace('\\', '/', realpath($this->path));
        $basePath = str_replace('\\', '/', realpath($basePath));
        
        return str_replace($basePath . '/', '', $absolutePath);
    }
    
    public function getThumbnail()
    {
        return $this->thumbnail;
    }
    
    public function getThumbnailRelativePath($basePath = null)
    {
        if (!$this->thumbnail) {
            return null;
        }
        
        if ($basePath === null) {
            $basePath = dirname(Config::get('templates_dir'));
        }
        
        $absolutePath = str_replace('\\', '/', realpath($this->thumbnail));
        $basePath = str_replace('\\', '/', realpath($basePath));
        
        return str_replace($basePath . '/', '', $absolutePath);
    }
    
    public function toArray()
    {
        $data = [
            'path' => $this->getRelativePath(),
            'name' => $this->name,
            'type' => $this->type
        ];
        
        if ($this->thumbnail) {
            $data['thumbnail'] = $this->getThumbnailRelativePath();
        }
        
        return $data;
    }
}
?>