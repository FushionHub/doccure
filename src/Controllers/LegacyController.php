<?php

namespace App\Controllers;

use App\Core\Controller;

class LegacyController extends Controller
{
    public function handle($page)
    {
        // Sanitize page
        $page = preg_replace('/[^a-zA-Z0-9\-\_\/\.]/', '', $page);
        
        // Strip extensions
        $page = str_replace(['.html', '.php'], '', $page);
        
        // Check if file exists in legacy views
        $file = dirname(__DIR__, 2) . "/views/legacy/$page.php";
        
        if (file_exists($file)) {
            chdir(dirname($file)); 
            include $file;
        } else {
            // 404
            http_response_code(404);
            echo "Page not found: $page";
        }
    }

    public function handleAdmin($page)
    {
        // Allow dots for extension handling
        $page = preg_replace('/[^a-zA-Z0-9\-\_\/\.]/', '', $page);
        
        // Strip .html and .php if present
        $page = str_replace(['.html', '.php'], '', $page);
        
        // If empty (e.g. just /admin/), default to index
        if (empty($page) || $page === '/') {
            $page = 'index';
        }

        $file = dirname(__DIR__, 2) . "/views/legacy/admin/$page.php";
        
        if (file_exists($file)) {
            chdir(dirname($file));
            include $file;
        } else {
            // Try without extension if passed with one? No, we stripped it.
            // Maybe it was a directory?
            http_response_code(404);
            echo "Admin Page not found: $page";
        }
    }
}
