<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use PDO;

class BlogController extends Controller
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function index()
    {
        $stmt = $this->db->query("SELECT * FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC");
        $posts = $stmt->fetchAll();
        $this->render('blog/index', ['posts' => $posts]);
    }

    public function show($slug)
    {
        $stmt = $this->db->prepare("SELECT * FROM blog_posts WHERE slug = :slug AND status = 'published'");
        $stmt->execute(['slug' => $slug]);
        $post = $stmt->fetch();

        if (!$post) {
            http_response_code(404);
            echo "Post not found";
            return;
        }

        $this->render('blog/show', ['post' => $post]);
    }
}
