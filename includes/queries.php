<?php
// includes/queries.php
/**
 * Get all specialties
 */
function getSpecialties(PDO $pdo): array
{
    $sql = 'SELECT id, name, slug, image FROM specialties ORDER BY name';
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

/**
 * Get appointments optionally filtered by doctor id.
 * Returns array of appointments with patient info.
 *
 * @param PDO $pdo
 * @param int|null $doctorId
 * @param int $limit
 * @return array
 */
function getAppointments(PDO $pdo, ?int $doctorId = null, int $limit = 50): array
{
    $where = '';
    if ($doctorId !== null) {
        $where = 'WHERE a.doctor_id = :doctorId';
    }

    $sql = "SELECT a.id, a.scheduled_at, a.duration_minutes, a.status, a.fee, a.notes,
                   u.id AS patient_id, u.first_name AS patient_first, u.last_name AS patient_last, u.profile_image AS patient_image, u.email AS patient_email, u.phone AS patient_phone,
                   d.id AS doctor_id
                FROM appointments a
                JOIN users u ON u.id = a.patient_id
                LEFT JOIN doctors d ON d.id = a.doctor_id
                {$where}
                ORDER BY a.scheduled_at DESC
                LIMIT :limit";

    $stmt = $pdo->prepare($sql);
    if ($doctorId !== null) {
        $stmt->bindValue(':doctorId', $doctorId, PDO::PARAM_INT);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Get doctors with aggregated specialties (paginated)
 */
function getDoctors(PDO $pdo, int $limit = 10, int $offset = 0): array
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

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

/**
 * Get a single doctor's detail
 */
function getDoctorById(PDO $pdo, int $doctorId): ?array
{
    $sql = "
        SELECT
            d.id,
            d.user_id,
            CONCAT(u.first_name, ' ', u.last_name) AS name,
            u.email,
            u.phone,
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
        WHERE d.id = :doctorId
        GROUP BY d.id
        LIMIT 1
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':doctorId', $doctorId, PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Get recent reviews for a doctor
 */
function getReviewsForDoctor(PDO $pdo, int $doctorId, int $limit = 5): array
{
    $sql = "
        SELECT r.id, r.rating, r.comment, r.created_at,
               u.id AS patient_id, CONCAT(u.first_name, ' ', u.last_name) AS patient_name
        FROM reviews r
        JOIN users u ON u.id = r.patient_id
        WHERE r.doctor_id = :doctorId
        ORDER BY r.created_at DESC
        LIMIT :limit
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':doctorId', $doctorId, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Compute rating summary for a doctor from reviews table (not cached)
 * Returns ['count' => int, 'avg' => float]
 */
function getDoctorRatings(PDO $pdo, int $doctorId): array
{
    $sql = "SELECT COUNT(*) AS cnt, AVG(rating) AS avg_rating FROM reviews WHERE doctor_id = :doctorId";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':doctorId', $doctorId, PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch();
    return [
        'count' => (int) ($row['cnt'] ?? 0),
        'avg' => $row['avg_rating'] !== null ? (float) $row['avg_rating'] : 0.0,
    ];
}

/**
 * Recalculate average rating and count for a doctor and update the doctors table.
 * Returns the new summary.
 */
function recalcAndUpdateDoctorRating(PDO $pdo, int $doctorId): array
{
    $summary = getDoctorRatings($pdo, $doctorId);
    $sql = "UPDATE doctors SET rating_avg = :avg, rating_count = :cnt WHERE id = :doctorId";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':avg', $summary['avg']);
    $stmt->bindValue(':cnt', $summary['count'], PDO::PARAM_INT);
    $stmt->bindValue(':doctorId', $doctorId, PDO::PARAM_INT);
    $stmt->execute();
    return $summary;
}
/**
 * Get features (for front page). Returns empty array on error.
 */
$limit = 6;
try {
    $pdo = getPDO();
    $sql = "SELECT `id`, `title`, `slug`, `image`, `description`, `link`, `is_active`, `created_at`, `updated_at`
            FROM `features`
            WHERE `is_active` = 1
            ORDER BY `created_at` DESC
            LIMIT :limit";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $features = $stmt->fetchAll();
} catch (Exception $e) {
    // log $e in real app; use empty array to avoid breaking the page
    $features = [];
}

/**
 * Get appointment by id with patient and doctor contact info
 */
function getAppointmentById(PDO $pdo, int $appointmentId): ?array
{
    $sql = "
        SELECT a.*, 
               u.id AS patient_id, u.first_name AS patient_first, u.last_name AS patient_last, u.email AS patient_email, u.phone AS patient_phone, u.profile_image AS patient_image,
               du.id AS doctor_user_id, du.email AS doctor_email, du.first_name AS doctor_first, du.last_name AS doctor_last,
               d.id AS doctor_id, d.fees_min, d.fees_max
        FROM appointments a
        JOIN users u ON u.id = a.patient_id
        LEFT JOIN doctors d ON d.id = a.doctor_id
        LEFT JOIN users du ON du.id = d.user_id
        WHERE a.id = :id
        LIMIT 1
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $appointmentId, PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Update appointment status
 */
function updateAppointmentStatus(PDO $pdo, int $appointmentId, string $status): bool
{
    $allowed = ['pending', 'confirmed', 'cancelled', 'completed'];
    if (!in_array($status, $allowed, true)) {
        throw new InvalidArgumentException('Invalid status');
    }
    $sql = 'UPDATE appointments SET status = :status, updated_at = CURRENT_TIMESTAMP WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':status', $status, PDO::PARAM_STR);
    $stmt->bindValue(':id', $appointmentId, PDO::PARAM_INT);
    return $stmt->execute();
}
/**
 * Find a user by email
 */
function getUserByEmail(PDO $pdo, string $email): ?array
{
    $sql = 'SELECT * FROM users WHERE email = :email LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':email', $email);
    $stmt->execute();
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Create a patient user (minimal fields). Returns new user id.
 */
function createUserPatient(PDO $pdo, string $firstName, string $lastName, string $email, ?string $phone = null): int
{
    $sql = 'INSERT INTO users (role, first_name, last_name, email, password_hash, phone, is_verified, created_at, updated_at) VALUES ("patient", :first, :last, :email, :pw, :phone, 0, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)';
    $stmt = $pdo->prepare($sql);
    // placeholder random password hash - instruct user to convert/signup later
    $pw = password_hash(bin2hex(random_bytes(8)), PASSWORD_BCRYPT);
    $stmt->bindValue(':first', $firstName);
    $stmt->bindValue(':last', $lastName);
    $stmt->bindValue(':email', $email);
    $stmt->bindValue(':pw', $pw);
    $stmt->bindValue(':phone', $phone);
    $stmt->execute();
    return (int) $pdo->lastInsertId();
}

/**
 * Return existing patient user id or create one.
 */
function getOrCreatePatient(PDO $pdo, string $fullName, string $email, ?string $phone = null): int
{
    $existing = getUserByEmail($pdo, $email);
    if ($existing)
        return (int) $existing['id'];
    $names = preg_split('/\s+/', trim($fullName));
    $first = $names[0] ?? 'Patient';
    $last = count($names) > 1 ? implode(' ', array_slice($names, 1)) : '';
    return createUserPatient($pdo, $first, $last, $email, $phone);
}

/**
 * Create an appointment row and return its id.
 */
function createAppointment(PDO $pdo, int $patientId, int $doctorId, string $scheduledAt, int $durationMinutes = 30, ?float $fee = null, ?string $notes = null, string $status = 'pending'): int
{
    $sql = 'INSERT INTO appointments (patient_id, doctor_id, scheduled_at, duration_minutes, status, fee, notes, created_at, updated_at) VALUES (:patient_id, :doctor_id, :scheduled_at, :duration, :status, :fee, :notes, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':patient_id', $patientId, PDO::PARAM_INT);
    $stmt->bindValue(':doctor_id', $doctorId, PDO::PARAM_INT);
    $stmt->bindValue(':scheduled_at', $scheduledAt);
    $stmt->bindValue(':duration', $durationMinutes, PDO::PARAM_INT);
    $stmt->bindValue(':status', $status);
    $stmt->bindValue(':fee', $fee);
    $stmt->bindValue(':notes', $notes);
    $stmt->execute();
    return (int) $pdo->lastInsertId();
}

/**
 * Create an invoice for an appointment
 */
function createInvoice(PDO $pdo, int $appointmentId, float $amount, string $status = 'paid', ?string $paidAt = null): int
{
    $sql = 'INSERT INTO invoices (appointment_id, amount, status, issued_at, paid_at) VALUES (:appointment_id, :amount, :status, CURRENT_TIMESTAMP, :paid_at)';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':appointment_id', $appointmentId, PDO::PARAM_INT);
    $stmt->bindValue(':amount', $amount);
    $stmt->bindValue(':status', $status);
    $stmt->bindValue(':paid_at', $paidAt);
    $stmt->execute();
    return (int) $pdo->lastInsertId();
}

/**
 * Get invoices with appointment and doctor details
 */
function getInvoices(PDO $pdo, ?int $patientId = null, ?int $doctorId = null, int $limit = 50): array
{
    $where = '';
    if ($patientId !== null) {
        $where .= 'WHERE a.patient_id = :patientId ';
    }
    if ($doctorId !== null) {
        $where .= ($where ? 'AND' : 'WHERE') . ' a.doctor_id = :doctorId ';
    }

    $sql = "SELECT i.id, i.appointment_id, i.amount, i.status, i.issued_at, i.paid_at,
                   a.scheduled_at, a.duration_minutes,
                   u.first_name AS patient_first, u.last_name AS patient_last, u.email AS patient_email,
                   d.id AS doctor_id, du.first_name AS doctor_first, du.last_name AS doctor_last, du.email AS doctor_email
            FROM invoices i
            LEFT JOIN appointments a ON a.id = i.appointment_id
            LEFT JOIN users u ON u.id = a.patient_id
            LEFT JOIN doctors d ON d.id = a.doctor_id
            LEFT JOIN users du ON du.id = d.user_id
            {$where}
            ORDER BY i.issued_at DESC
            LIMIT :limit";

    $stmt = $pdo->prepare($sql);
    if ($patientId !== null) {
        $stmt->bindValue(':patientId', $patientId, PDO::PARAM_INT);
    }
    if ($doctorId !== null) {
        $stmt->bindValue(':doctorId', $doctorId, PDO::PARAM_INT);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Get a single invoice by id
 */
function getInvoiceById(PDO $pdo, int $invoiceId): ?array
{
    $sql = "SELECT i.id, i.appointment_id, i.amount, i.status, i.issued_at, i.paid_at,
                   a.scheduled_at, a.duration_minutes, a.fee,
                   u.first_name AS patient_first, u.last_name AS patient_last, u.email AS patient_email, u.phone AS patient_phone,
                   d.id AS doctor_id, du.first_name AS doctor_first, du.last_name AS doctor_last, du.email AS doctor_email
            FROM invoices i
            LEFT JOIN appointments a ON a.id = i.appointment_id
            LEFT JOIN users u ON u.id = a.patient_id
            LEFT JOIN doctors d ON d.id = a.doctor_id
            LEFT JOIN users du ON du.id = d.user_id
            WHERE i.id = :invoiceId
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':invoiceId', $invoiceId, PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch();
    return $row ?: null;
}