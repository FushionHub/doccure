<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Services\AIService;

class AIBlogController extends Controller
{
    private $db;
    private $aiService;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
        $this->aiService = new AIService();
    }

    public function generate()
    {
        $topic = $_POST['topic'] ?? '';
        $keywords = $_POST['keywords'] ?? '';

        if (!$topic) {
            $this->json(['error' => 'Topic required']);
            return;
        }

        $keywordsArray = $keywords ? explode(',', $keywords) : [];

        // Generate blog content
        $blogData = $this->aiService->generateBlogPost($topic, $keywordsArray);
        
        // Generate image
        $imageData = $this->aiService->generateBlogImage($topic);

        // Queue for review
        $stmt = $this->db->prepare("
            INSERT INTO ai_blog_queue (topic, keywords, generated_content, generated_image_url, status, created_at) 
            VALUES (:topic, :keywords, :content, :img, 'generated', NOW())
        ");
        $stmt->execute([
            'topic' => $topic,
            'keywords' => $keywords,
            'content' => $blogData['content'],
            'img' => $imageData['url']
        ]);

        $queueId = $this->db->lastInsertId();

        $this->json([
            'status' => 'success',
            'queue_id' => $queueId,
            'blog' => $blogData,
            'image' => $imageData
        ]);
    }

    public function publish()
    {
        $queueId = $_POST['queue_id'] ?? null;

        if (!$queueId) {
            $this->json(['error' => 'Queue ID required']);
            return;
        }

        // Get queued blog
        $stmt = $this->db->prepare("SELECT * FROM ai_blog_queue WHERE id = :id");
        $stmt->execute(['id' => $queueId]);
        $queuedBlog = $stmt->fetch();

        if (!$queuedBlog) {
            $this->json(['error' => 'Blog not found']);
            return;
        }

        // Create slug
        $slug = strtolower(str_replace(' ', '-', $queuedBlog['topic'])) . '-' . time();

        // Publish to blog_posts
        $stmt = $this->db->prepare("
            INSERT INTO blog_posts (title, slug, content, author_id, status, created_at) 
            VALUES (:title, :slug, :content, 1, 'published', NOW())
        ");
        $stmt->execute([
            'title' => $queuedBlog['topic'],
            'slug' => $slug,
            'content' => $queuedBlog['generated_content']
        ]);

        $postId = $this->db->lastInsertId();

        // Update queue status
        $stmt = $this->db->prepare("UPDATE ai_blog_queue SET status = 'published', published_post_id = :pid, published_at = NOW() WHERE id = :id");
        $stmt->execute(['pid' => $postId, 'id' => $queueId]);

        $this->json(['status' => 'success', 'post_id' => $postId, 'slug' => $slug]);
    }

    public function autoPublish()
    {
        // Auto-publish AI-generated blogs (called by cron)
        $stmt = $this->db->query("SELECT * FROM ai_blog_queue WHERE status = 'generated' LIMIT 5");
        $blogs = $stmt->fetchAll();

        foreach ($blogs as $blog) {
            $this->publishBlog($blog);
        }
    }

    private function publishBlog($blog)
    {
        $slug = strtolower(str_replace(' ', '-', $blog['topic'])) . '-' . time();

        $stmt = $this->db->prepare("
            INSERT INTO blog_posts (title, slug, content, author_id, status, created_at) 
            VALUES (:title, :slug, :content, 1, 'published', NOW())
        ");
        $stmt->execute([
            'title' => $blog['topic'],
            'slug' => $slug,
            'content' => $blog['generated_content']
        ]);

        $postId = $this->db->lastInsertId();

        $stmt = $this->db->prepare("UPDATE ai_blog_queue SET status = 'published', published_post_id = :pid, published_at = NOW() WHERE id = :id");
        $stmt->execute(['pid' => $postId, 'id' => $blog['id']]);
    }
}
