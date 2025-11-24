<?php

namespace App\Core;

class Controller
{
    public function render($view, $params = [])
    {
        echo View::render($view, $params);
    }
    
    public function json($data)
    {
        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
