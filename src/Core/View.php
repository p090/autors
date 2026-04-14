<?php
// src/Core/View.php
namespace Core;

use Config\Config;

class View
{
    private $layout = 'main';
    private $data = [];
    private $templateDir;
    
    public function __construct()
    {
        $this->templateDir = Config::get('templates_dir');
    }
    
    public function setLayout($layout)
    {
        $this->layout = $layout;
        return $this;
    }
    
    public function assign($key, $value)
    {
        $this->data[$key] = $value;
        return $this;
    }
    
    public function assignMultiple(array $data)
    {
        $this->data = array_merge($this->data, $data);
        return $this;
    }
    
    public function render($template, $useLayout = true)
    {
        // Извлекаем переменные для шаблона
        extract($this->data);
        
        // Буферизация контента
        ob_start();
        $templatePath = $this->templateDir . '/' . $template . '.php';
        if (file_exists($templatePath)) {
            include $templatePath;
        } else {
            throw new \Exception("Template {$templatePath} not found");
        }
        $content = ob_get_clean();
        
        if (!$useLayout) {
            return $content;
        }
        
        // Рендерим с лэйаутом
        $layoutPath = $this->templateDir . '/layout/' . $this->layout . '.php';
        if (file_exists($layoutPath)) {
            ob_start();
            include $layoutPath;
            return ob_get_clean();
        }
        
        return $content;
    }
    
    public function renderPartial($template, array $data = [])
    {
        extract(array_merge($this->data, $data));
        $templatePath = $this->templateDir . '/partials/' . $template . '.php';
        if (file_exists($templatePath)) {
            ob_start();
            include $templatePath;
            return ob_get_clean();
        }
        return '';
    }
    
    public function escape($string)
    {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
}
?>