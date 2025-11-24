<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Feature extends Model
{
    public function getActive(int $limit = 6): array
    {
        $sql = "SELECT `id`, `title`, `slug`, `image`, `description`, `link`, `is_active`, `created_at`, `updated_at`
                FROM `features`
                WHERE `is_active` = 1
                ORDER BY `created_at` DESC
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
