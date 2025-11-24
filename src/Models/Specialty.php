<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Specialty extends Model
{
    public function getAll(): array
    {
        $sql = 'SELECT id, name, slug, image FROM specialties ORDER BY name';
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}
