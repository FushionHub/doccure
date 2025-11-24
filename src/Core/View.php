<?php

namespace App\Core;

class View
{
    public static function render($view, $params = [])
    {
        // Extract parameters to variables
        extract($params);

        // Convert dot notation to path (e.g., 'auth.login' -> 'auth/login')
        $viewPath = str_replace('.', '/', $view);
        
        // Look in views directory
        $file = dirname(__DIR__, 2) . "/views/$viewPath.php";
        
        if (file_exists($file)) {
            ob_start();
            include $file;
            return ob_get_clean();
        } else {
            // Fallback to check if it's in the root (legacy support during migration)
            $legacyFile = dirname(__DIR__, 2) . "/$viewPath.php";
            if (file_exists($legacyFile)) {
                ob_start();
                include $legacyFile;
                return ob_get_clean();
            }
            
            throw new \Exception("View $view not found at $file");
        }
    }
}
