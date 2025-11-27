<?php
require_once 'config.php';

try {
    $pdo = getPDO();
    $pdo->beginTransaction();

    // Check if data already exists
    $doctorCount = $pdo->query("SELECT COUNT(*) FROM doctors")->fetchColumn();
    $specialtyCount = $pdo->query("SELECT COUNT(*) FROM specialties")->fetchColumn();
    $featureCount = $pdo->query("SELECT COUNT(*) FROM features")->fetchColumn();

    echo "Current counts:\n";
    echo "Doctors: $doctorCount\n";
    echo "Specialties: $specialtyCount\n";
    echo "Features: $featureCount\n\n";

    // Insert Specialties if empty
    if ($specialtyCount == 0) {
        echo "Inserting specialties...\n";
        $specialties = [
            ['Urology', 'urology', 'assets/img/specialities/specialities-01.png'],
            ['Neurology', 'neurology', 'assets/img/specialities/specialities-02.png'],
            ['Orthopedic', 'orthopedic', 'assets/img/specialities/specialities-03.png'],
            ['Cardiologist', 'cardiologist', 'assets/img/specialities/specialities-04.png'],
            ['Dentist', 'dentist', 'assets/img/specialities/specialities-05.png'],
            ['General Medicine', 'general-medicine', 'assets/img/specialities/specialities-01.png'],
            ['Pediatrics', 'pediatrics', 'assets/img/specialities/specialities-02.png'],
            ['Dermatology', 'dermatology', 'assets/img/specialities/specialities-03.png'],
        ];

        $stmt = $pdo->prepare("INSERT INTO specialties (name, slug, image) VALUES (?, ?, ?)");
        foreach ($specialties as $spec) {
            $stmt->execute($spec);
        }
        echo "Inserted " . count($specialties) . " specialties\n";
    }

    // Insert Sample Users and Doctors if empty
    if ($doctorCount == 0) {
        echo "Inserting sample doctors...\n";
        
        $doctors = [
            [
                'first_name' => 'Ruby',
                'last_name' => 'Perrin',
                'email' => 'ruby.perrin@doccure.com',
                'phone' => '+1-315-369-5943',
                'profile_image' => 'assets/img/doctors/doctor-thumb-01.jpg',
                'bio' => 'MDS - Periodontology and Oral Implantology, BDS',
                'qualifications' => 'MDS, BDS',
                'experience_years' => 8,
                'city' => 'Florida',
                'state' => 'FL',
                'fees_min' => 300,
                'fees_max' => 1000,
                'rating_avg' => 4.5,
                'rating_count' => 17,
                'specialty' => 'Dentist'
            ],
            [
                'first_name' => 'Darren',
                'last_name' => 'Elder',
                'email' => 'darren.elder@doccure.com',
                'phone' => '+1-315-369-5944',
                'profile_image' => 'assets/img/doctors/doctor-thumb-02.jpg',
                'bio' => 'BDS, MDS - Oral & Maxillofacial Surgery',
                'qualifications' => 'BDS, MDS',
                'experience_years' => 12,
                'city' => 'Newyork',
                'state' => 'NY',
                'fees_min' => 50,
                'fees_max' => 300,
                'rating_avg' => 4.8,
                'rating_count' => 35,
                'specialty' => 'Dentist'
            ],
            [
                'first_name' => 'Deborah',
                'last_name' => 'Angel',
                'email' => 'deborah.angel@doccure.com',
                'phone' => '+1-315-369-5945',
                'profile_image' => 'assets/img/doctors/doctor-thumb-03.jpg',
                'bio' => 'MBBS, MD - General Medicine, DNB - Cardiology',
                'qualifications' => 'MBBS, MD, DNB',
                'experience_years' => 15,
                'city' => 'Georgia',
                'state' => 'GA',
                'fees_min' => 100,
                'fees_max' => 400,
                'rating_avg' => 4.7,
                'rating_count' => 27,
                'specialty' => 'Cardiologist'
            ],
            [
                'first_name' => 'Sofia',
                'last_name' => 'Brient',
                'email' => 'sofia.brient@doccure.com',
                'phone' => '+1-315-369-5946',
                'profile_image' => 'assets/img/doctors/doctor-thumb-04.jpg',
                'bio' => 'MBBS, MS - General Surgery, MCh - Urology',
                'qualifications' => 'MBBS, MS, MCh',
                'experience_years' => 10,
                'city' => 'Louisiana',
                'state' => 'LA',
                'fees_min' => 150,
                'fees_max' => 250,
                'rating_avg' => 4.6,
                'rating_count' => 4,
                'specialty' => 'Urology'
            ],
            [
                'first_name' => 'Katharine',
                'last_name' => 'Berthold',
                'email' => 'katharine.berthold@doccure.com',
                'phone' => '+1-315-369-5947',
                'profile_image' => 'assets/img/doctors/doctor-thumb-06.jpg',
                'bio' => 'MS - Orthopaedics, MBBS, M.Ch - Orthopaedics',
                'qualifications' => 'MS, MBBS, M.Ch',
                'experience_years' => 20,
                'city' => 'Texas',
                'state' => 'TX',
                'fees_min' => 100,
                'fees_max' => 500,
                'rating_avg' => 5.0,
                'rating_count' => 52,
                'specialty' => 'Orthopedic'
            ],
            [
                'first_name' => 'Linda',
                'last_name' => 'Tobin',
                'email' => 'linda.tobin@doccure.com',
                'phone' => '+1-315-369-5948',
                'profile_image' => 'assets/img/doctors/doctor-thumb-07.jpg',
                'bio' => 'MBBS, MD - General Medicine, DM - Neurology',
                'qualifications' => 'MBBS, MD, DM',
                'experience_years' => 18,
                'city' => 'Kansas',
                'state' => 'KS',
                'fees_min' => 200,
                'fees_max' => 600,
                'rating_avg' => 4.9,
                'rating_count' => 43,
                'specialty' => 'Neurology'
            ],
            [
                'first_name' => 'Paul',
                'last_name' => 'Richard',
                'email' => 'paul.richard@doccure.com',
                'phone' => '+1-315-369-5949',
                'profile_image' => 'assets/img/doctors/doctor-thumb-08.jpg',
                'bio' => 'MBBS, MD - Dermatology, Venereology & Leprosy',
                'qualifications' => 'MBBS, MD',
                'experience_years' => 9,
                'city' => 'California',
                'state' => 'CA',
                'fees_min' => 80,
                'fees_max' => 350,
                'rating_avg' => 4.4,
                'rating_count' => 22,
                'specialty' => 'Dermatology'
            ],
            [
                'first_name' => 'John',
                'last_name' => 'Gibbs',
                'email' => 'john.gibbs@doccure.com',
                'phone' => '+1-315-369-5950',
                'profile_image' => 'assets/img/doctors/doctor-thumb-09.jpg',
                'bio' => 'MDS - Periodontology and Oral Implantology, BDS',
                'qualifications' => 'MDS, BDS',
                'experience_years' => 7,
                'city' => 'Oklahoma',
                'state' => 'OK',
                'fees_min' => 120,
                'fees_max' => 400,
                'rating_avg' => 4.3,
                'rating_count' => 18,
                'specialty' => 'Dentist'
            ]
        ];

        foreach ($doctors as $doctor) {
            // Create user
            $userStmt = $pdo->prepare("
                INSERT INTO users (first_name, last_name, email, phone, role, profile_image, password_hash, is_verified) 
                VALUES (?, ?, ?, ?, 'doctor', ?, ?, 1)
            ");
            $password = password_hash('doctor123', PASSWORD_BCRYPT);
            $userStmt->execute([
                $doctor['first_name'],
                $doctor['last_name'],
                $doctor['email'],
                $doctor['phone'],
                $doctor['profile_image'],
                $password
            ]);
            $userId = $pdo->lastInsertId();

            // Create doctor profile
            $doctorStmt = $pdo->prepare("
                INSERT INTO doctors (user_id, bio, qualifications, experience_years, city, state, country, fees_min, fees_max, rating_avg, rating_count, is_verified) 
                VALUES (?, ?, ?, ?, ?, ?, 'USA', ?, ?, ?, ?, 1)
            ");
            $doctorStmt->execute([
                $userId,
                $doctor['bio'],
                $doctor['qualifications'],
                $doctor['experience_years'],
                $doctor['city'],
                $doctor['state'],
                $doctor['fees_min'],
                $doctor['fees_max'],
                $doctor['rating_avg'],
                $doctor['rating_count']
            ]);
            $doctorId = $pdo->lastInsertId();

            // Link to specialty
            $specialtyId = $pdo->query("SELECT id FROM specialties WHERE name = '{$doctor['specialty']}' LIMIT 1")->fetchColumn();
            if ($specialtyId) {
                $pdo->prepare("INSERT INTO doctor_specialties (doctor_id, specialty_id) VALUES (?, ?)")
                    ->execute([$doctorId, $specialtyId]);
            }
        }
        echo "Inserted " . count($doctors) . " doctors\n";
    }

    // Insert Features if empty
    if ($featureCount == 0) {
        echo "Inserting features...\n";
        $features = [
            [
                'title' => 'Patient Ward',
                'slug' => 'patient-ward',
                'image' => 'assets/img/features/feature-01.jpg',
                'description' => 'Modern patient wards with 24/7 monitoring and care',
                'link' => '#',
                'is_active' => 1
            ],
            [
                'title' => 'Test Room',
                'slug' => 'test-room',
                'image' => 'assets/img/features/feature-02.jpg',
                'description' => 'State-of-the-art diagnostic and testing facilities',
                'link' => '#',
                'is_active' => 1
            ],
            [
                'title' => 'ICU',
                'slug' => 'icu',
                'image' => 'assets/img/features/feature-03.jpg',
                'description' => 'Intensive Care Unit with advanced life support systems',
                'link' => '#',
                'is_active' => 1
            ],
            [
                'title' => 'Laboratory',
                'slug' => 'laboratory',
                'image' => 'assets/img/features/feature-04.jpg',
                'description' => 'Fully equipped laboratory for comprehensive testing',
                'link' => '#',
                'is_active' => 1
            ],
            [
                'title' => 'Operation Theater',
                'slug' => 'operation-theater',
                'image' => 'assets/img/features/feature-05.jpg',
                'description' => 'Advanced surgical facilities with modern equipment',
                'link' => '#',
                'is_active' => 1
            ],
            [
                'title' => 'Medical Department',
                'slug' => 'medical-department',
                'image' => 'assets/img/features/feature-06.jpg',
                'description' => 'Comprehensive medical services across all specialties',
                'link' => '#',
                'is_active' => 1
            ]
        ];

        $stmt = $pdo->prepare("
            INSERT INTO features (title, slug, image, description, link, is_active) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        foreach ($features as $feature) {
            $stmt->execute([
                $feature['title'],
                $feature['slug'],
                $feature['image'],
                $feature['description'],
                $feature['link'],
                $feature['is_active']
            ]);
        }
        echo "Inserted " . count($features) . " features\n";
    }

    $pdo->commit();
    echo "\n✅ Database seeding completed successfully!\n";

} catch (Exception $e) {
    if (isset($pdo)) {
        $pdo->rollBack();
    }
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
