<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Doctor extends Model
{
    public function getFeatured(int $limit = 10, int $offset = 0): array
    {
        $sql = "
            SELECT
                d.id,
                d.user_id,
                CONCAT(u.first_name, ' ', u.last_name) AS name,
                u.profile_image,
                d.bio,
                d.qualifications,
                d.experience_years,
                d.city,
                d.state,
                d.country,
                d.fees_min,
                d.fees_max,
                COALESCE(d.rating_avg, 0) AS rating_avg,
                COALESCE(d.rating_count, 0) AS rating_count,
                GROUP_CONCAT(DISTINCT s.name ORDER BY s.name SEPARATOR ', ') AS specialties
            FROM doctors d
            JOIN users u ON u.id = d.user_id
            LEFT JOIN doctor_specialties ds ON ds.doctor_id = d.id
            LEFT JOIN specialties s ON s.id = ds.specialty_id
            GROUP BY d.id
            ORDER BY rating_avg DESC, rating_count DESC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
