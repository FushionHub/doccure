<?php
// Search Page
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/queries.php';
require_once __DIR__ . '/includes/seo.php';

$page_title = "Search Doctors";
$seo_data = [
    'title' => 'Search Doctors - Doccure',
    'description' => 'Find the best doctors near you. Filter by specialty, location, and availability.',
    'keywords' => 'search doctors, find doctor, medical specialists'
];

$pdo = getPDO();

// Get search parameters
$location = $_GET['location'] ?? '';
$keyword = $_GET['keyword'] ?? '';
$gender = $_GET['gender_type'] ?? '';
$specialist = $_GET['select_specialist'] ?? '';

// Build query
$sql = "SELECT d.*, u.first_name, u.last_name, u.profile_image, u.role 
        FROM doctors d 
        JOIN users u ON d.user_id = u.id 
        WHERE 1=1";
$params = [];

if ($location) {
    $sql .= " AND (d.city LIKE ? OR d.address LIKE ?)";
    $params[] = "%$location%";
    $params[] = "%$location%";
}

if ($keyword) {
    $sql .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR d.bio LIKE ? OR d.specialties LIKE ?)";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}

if ($gender) {
    // Assuming gender is stored in users table or doctors table. 
    // For now, let's assume it's not implemented in DB schema yet or ignore.
    // If implemented: $sql .= " AND u.gender = ?"; $params[] = $gender;
}

// Execute query
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <?php generate_seo_meta($seo_data); ?>
    
    <!-- Favicons -->
    <link type="image/x-icon" href="<?= asset('assets/img/favicon.png') ?>" rel="icon">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= asset('assets/css/bootstrap.min.css') ?>">
    
    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="<?= asset('assets/plugins/fontawesome/css/fontawesome.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/plugins/fontawesome/css/all.min.css') ?>">
    
    <!-- Datetimepicker CSS -->
    <link rel="stylesheet" href="<?= asset('assets/css/bootstrap-datetimepicker.min.css') ?>">
    
    <!-- Select2 CSS -->
    <link rel="stylesheet" href="<?= asset('assets/plugins/select2/css/select2.min.css') ?>">
    
    <!-- Fancybox CSS -->
    <link rel="stylesheet" href="<?= asset('assets/plugins/fancybox/jquery.fancybox.min.css') ?>">
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
    
    <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
        <script src="<?= asset('assets/js/html5shiv.min.js') ?>"></script>
        <script src="<?= asset('assets/js/respond.min.js') ?>"></script>
    <![endif]-->
</head>
<body>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
    
        <!-- Header -->
        <?php include __DIR__ . '/includes/nav.php'; ?>
        <!-- /Header -->
        
        <!-- Breadcrumb -->
        <div class="breadcrumb-bar">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-8 col-12">
                        <nav aria-label="breadcrumb" class="page-breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Search</li>
                            </ol>
                        </nav>
                        <h2 class="breadcrumb-title"><?= count($doctors) ?> matches found for : <?= esc($keyword ?: 'All Doctors') ?></h2>
                    </div>
                    <div class="col-md-4 col-12 d-md-block d-none">
                        <div class="sort-by">
                            <span class="sort-title">Sort by</span>
                            <span class="sortby-fliter">
                                <select class="select">
                                    <option>Select</option>
                                    <option class="sorting">Rating</option>
                                    <option class="sorting">Popular</option>
                                    <option class="sorting">Latest</option>
                                    <option class="sorting">Free</option>
                                </select>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Breadcrumb -->
        
        <!-- Page Content -->
        <div class="content">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-md-12 col-lg-4 col-xl-3 theiaStickySidebar">
                    
                        <!-- Search Filter -->
                        <div class="card search-filter">
                            <div class="card-header">
                                <h4 class="card-title mb-0">Search Filter</h4>
                            </div>
                            <div class="card-body">
                            <form action="<?= APP_URL ?>/search.php" method="GET">
                                <input type="hidden" name="keyword" value="<?= esc($keyword) ?>">
                                <input type="hidden" name="location" value="<?= esc($location) ?>">
                                <div class="filter-widget">
                                    <div class="cal-icon">
                                        <input type="text" class="form-control datetimepicker" placeholder="Select Date">
                                    </div>          
                                </div>
                                <div class="filter-widget">
                                    <h4>Gender</h4>
                                    <div>
                                        <label class="custom_check">
                                            <input type="checkbox" name="gender_type" value="Male">
                                            <span class="checkmark"></span> Male Doctor
                                        </label>
                                    </div>
                                    <div>
                                        <label class="custom_check">
                                            <input type="checkbox" name="gender_type" value="Female">
                                            <span class="checkmark"></span> Female Doctor
                                        </label>
                                    </div>
                                </div>
                                <div class="filter-widget">
                                    <h4>Select Specialist</h4>
                                    <div>
                                        <label class="custom_check">
                                            <input type="checkbox" name="select_specialist" value="Urology">
                                            <span class="checkmark"></span> Urology
                                        </label>
                                    </div>
                                    <div>
                                        <label class="custom_check">
                                            <input type="checkbox" name="select_specialist" value="Neurology">
                                            <span class="checkmark"></span> Neurology
                                        </label>
                                    </div>
                                    <div>
                                        <label class="custom_check">
                                            <input type="checkbox" name="select_specialist" value="Dentist">
                                            <span class="checkmark"></span> Dentist
                                        </label>
                                    </div>
                                    <div>
                                        <label class="custom_check">
                                            <input type="checkbox" name="select_specialist" value="Orthopedic">
                                            <span class="checkmark"></span> Orthopedic
                                        </label>
                                    </div>
                                    <div>
                                        <label class="custom_check">
                                            <input type="checkbox" name="select_specialist" value="Cardiologist">
                                            <span class="checkmark"></span> Cardiologist
                                        </label>
                                    </div>
                                </div>
                                <div class="btn-search">
                                    <button type="submit" class="btn btn-block">Search</button>
                                </div>  
                            </form>
                            </div>
                        </div>
                        <!-- /Search Filter -->
                        
                    </div>
                    
                    <div class="col-md-12 col-lg-8 col-xl-9">

                        <?php if (empty($doctors)): ?>
                            <div class="card">
                                <div class="card-body">
                                    <p>No doctors found matching your criteria.</p>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($doctors as $doc): ?>
                            <!-- Doctor Widget -->
                            <div class="card">
                                <div class="card-body">
                                    <div class="doctor-widget">
                                        <div class="doc-info-left">
                                            <div class="doctor-img">
                                                <a href="<?= APP_URL ?>/doctor-profile.php?id=<?= $doc['id'] ?>">
                                                    <img src="<?= asset($doc['profile_image'] ?: 'assets/img/doctors/doctor-thumb-01.jpg') ?>" class="img-fluid" alt="User Image">
                                                </a>
                                            </div>
                                            <div class="doc-info-cont">
                                                <h4 class="doc-name"><a href="<?= APP_URL ?>/doctor-profile.php?id=<?= $doc['id'] ?>">Dr. <?= esc($doc['first_name'] . ' ' . $doc['last_name']) ?></a></h4>
                                                <p class="doc-speciality"><?= esc($doc['specialties'] ?? 'Specialist') ?></p>
                                                <h5 class="doc-department"><img src="<?= asset('assets/img/specialities/specialities-05.png') ?>" class="img-fluid" alt="Speciality"><?= esc($doc['specialties'] ?? 'General') ?></h5>
                                                <div class="rating">
                                                    <?php 
                                                    $rating = $doc['rating_avg'] ?? 0;
                                                    for($i=0; $i<5; $i++) {
                                                        echo '<i class="fas fa-star '.($i < $rating ? 'filled' : '').'"></i>';
                                                    }
                                                    ?>
                                                    <span class="d-inline-block average-rating">(<?= $doc['rating_count'] ?? 0 ?>)</span>
                                                </div>
                                                <div class="clinic-details">
                                                    <p class="doc-location"><i class="fas fa-map-marker-alt"></i> <?= esc($doc['city'] ?? 'Location') ?></p>
                                                    <ul class="clinic-gallery">
                                                        <li>
                                                            <a href="<?= asset('assets/img/features/feature-01.jpg') ?>" data-fancybox="gallery">
                                                                <img src="<?= asset('assets/img/features/feature-01.jpg') ?>" alt="Feature">
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="<?= asset('assets/img/features/feature-02.jpg') ?>" data-fancybox="gallery">
                                                                <img  src="<?= asset('assets/img/features/feature-02.jpg') ?>" alt="Feature">
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="<?= asset('assets/img/features/feature-03.jpg') ?>" data-fancybox="gallery">
                                                                <img src="<?= asset('assets/img/features/feature-03.jpg') ?>" alt="Feature">
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="<?= asset('assets/img/features/feature-04.jpg') ?>" data-fancybox="gallery">
                                                                <img src="<?= asset('assets/img/features/feature-04.jpg') ?>" alt="Feature">
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="clinic-services">
                                                    <span>Dental Fillings</span>
                                                    <span> Whitneing</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="doc-info-right">
                                            <div class="clini-infos">
                                                <ul>
                                                    <li><i class="far fa-thumbs-up"></i> 98%</li>
                                                    <li><i class="far fa-comment"></i> <?= $doc['rating_count'] ?? 0 ?> Feedback</li>
                                                    <li><i class="fas fa-map-marker-alt"></i> <?= esc($doc['city'] ?? 'Location') ?></li>
                                                    <li><i class="far fa-money-bill-alt"></i> $<?= number_format($doc['fees_min'] ?? 0) ?> - $<?= number_format($doc['fees_max'] ?? 0) ?> <i class="fas fa-info-circle" data-toggle="tooltip" title="Lorem Ipsum"></i> </li>
                                                </ul>
                                            </div>
                                            <div class="clinic-booking">
                                                <a class="view-pro-btn" href="<?= APP_URL ?>/doctor-profile.php?id=<?= $doc['id'] ?>">View Profile</a>
                                                <a class="apt-btn" href="<?= APP_URL ?>/booking.php?doctor_id=<?= $doc['id'] ?>">Book Appointment</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Doctor Widget -->
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <div class="load-more text-center">
                            <a class="btn btn-primary btn-sm" href="javascript:void(0);">Load More</a> 
                        </div>  
                    </div>
                </div>

            </div>

        </div>      
        <!-- /Page Content -->
   
        <!-- Footer -->
        <?php include __DIR__ . '/includes/footer.php'; ?>
        <!-- /Footer -->

    </div>
    <!-- /Main Wrapper -->
      
    <!-- jQuery -->
    <script src="<?= asset('assets/js/jquery.min.js') ?>"></script>
    
    <!-- Bootstrap Core JS -->
    <script src="<?= asset('assets/js/popper.min.js') ?>"></script>
    <script src="<?= asset('assets/js/bootstrap.min.js') ?>"></script>
    
    <!-- Sticky Sidebar JS -->
    <script src="<?= asset('assets/plugins/theia-sticky-sidebar/ResizeSensor.js') ?>"></script>
    <script src="<?= asset('assets/plugins/theia-sticky-sidebar/theia-sticky-sidebar.js') ?>"></script>
    
    <!-- Select2 JS -->
    <script src="<?= asset('assets/plugins/select2/js/select2.min.js') ?>"></script>
    
    <!-- Datetimepicker JS -->
    <script src="<?= asset('assets/js/moment.min.js') ?>"></script>
    <script src="<?= asset('assets/js/bootstrap-datetimepicker.min.js') ?>"></script>
    
    <!-- Fancybox JS -->
    <script src="<?= asset('assets/plugins/fancybox/jquery.fancybox.min.js') ?>"></script>
    
    <!-- Custom JS -->
    <script src="<?= asset('assets/js/script.js') ?>"></script>
    
</body>
</html>