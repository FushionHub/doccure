<?php
// Main Home Page
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/seo.php';

$page_title = "Home";
$seo_data = [
    'title' => 'Doccure - Find & Book the Best Doctors Near You',
    'description' => 'Book appointments with top doctors, consult online, order medicines, and get lab tests done. Your complete healthcare partner.',
    'keywords' => 'doctor booking, online consultation, pharmacy, lab tests, healthcare'
];

// Fetch featured doctors (simulated or from DB)
require_once __DIR__ . '/includes/queries.php';
$pdo = getPDO();

// Get 8 doctors for the "Book Our Doctor" section
$stmt = $pdo->query("SELECT d.*, u.first_name, u.last_name, u.profile_image, u.role 
                     FROM doctors d 
                     JOIN users u ON d.user_id = u.id 
                     WHERE d.is_verified = 1
                     ORDER BY d.rating_avg DESC
                     LIMIT 8");
$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get specialties from database
$stmt = $pdo->query("SELECT id, name, slug, image FROM specialties ORDER BY name LIMIT 10");
$specialties = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get features from database
$stmt = $pdo->query("SELECT id, title, slug, image, description FROM features WHERE is_active = 1 ORDER BY created_at DESC LIMIT 6");
$features = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
        
        <!-- Home Banner -->
        <section class="section section-search">
            <div class="container-fluid">
                <div class="banner-wrapper">
                    <div class="banner-header text-center">
                        <h1>Search Doctor, Make an Appointment</h1>
                        <p>Discover the best doctors, clinics & hospitals the city nearest to you.</p>
                    </div>
                    
                    <!-- Search -->
                    <div class="search-box">
                        <form action="<?= APP_URL ?>/search.php" method="GET">
                            <div class="form-group search-location">
                                <input type="text" class="form-control" name="location" placeholder="Search Location">
                                <span class="form-text">Based on your Location</span>
                            </div>
                            <div class="form-group search-info">
                                <input type="text" class="form-control" name="keyword" placeholder="Search Doctors, Clinics, Hospitals, Diseases Etc">
                                <span class="form-text">Ex : Dental or Sugar Check up etc</span>
                            </div>
                            <button type="submit" class="btn btn-primary search-btn"><i class="fas fa-search"></i> <span>Search</span></button>
                        </form>
                    </div>
                    <!-- /Search -->
                    
                </div>
            </div>
        </section>
        <!-- /Home Banner -->
          
        <!-- Clinic and Specialities -->
        <section class="section section-specialities">
            <div class="container-fluid">
                <div class="section-header text-center">
                    <h2>Clinic and Specialities</h2>
                    <p class="sub-title">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                </div>
                <div class="row justify-content-center">
                    <div class="col-md-9">
                        <!-- Slider -->
                        <div class="specialities-slider slider">
                            <?php foreach ($specialties as $spec): ?>
                            <!-- Slider Item -->
                            <div class="speicality-item text-center">
                                <div class="speicality-img">
                                    <img src="<?= asset($spec['image']) ?>" class="img-fluid" alt="Speciality">
                                    <span><i class="fa fa-circle" aria-hidden="true"></i></span>
                                </div>
                                <p><?= esc($spec['name']) ?></p>
                            </div>  
                            <!-- /Slider Item -->
                            <?php endforeach; ?>
                        </div>
                        <!-- /Slider -->
                        
                    </div>
                </div>
            </div>   
        </section>   
        <!-- Clinic and Specialities -->
          
        <!-- Popular Section -->
        <section class="section section-doctor">
            <div class="container-fluid">
               <div class="row">
                    <div class="col-lg-4">
                        <div class="section-header ">
                            <h2>Book Our Doctor</h2>
                            <p>Lorem Ipsum is simply dummy text </p>
                        </div>
                        <div class="about-content">
                            <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum.</p>
                            <p>web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes</p>                
                            <a href="<?= APP_URL ?>/search.php" class="read-more">Read More..</a>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="doctor-slider slider">
                        
                            <?php foreach ($doctors as $doc): ?>
                            <!-- Doctor Widget -->
                            <div class="profile-widget">
                                <div class="doc-img">
                                    <a href="<?= APP_URL ?>/doctor-profile.php?id=<?= $doc['id'] ?>">
                                        <img class="img-fluid" alt="User Image" src="<?= asset($doc['profile_image'] ?: 'assets/img/doctors/doctor-thumb-01.jpg') ?>">
                                    </a>
                                    <a href="javascript:void(0)" class="fav-btn">
                                        <i class="far fa-bookmark"></i>
                                    </a>
                                </div>
                                <div class="pro-content">
                                    <h3 class="title">
                                        <a href="<?= APP_URL ?>/doctor-profile.php?id=<?= $doc['id'] ?>">Dr. <?= esc($doc['first_name'] . ' ' . $doc['last_name']) ?></a> 
                                        <i class="fas fa-check-circle verified"></i>
                                    </h3>
                                    <p class="speciality"><?= esc($doc['bio'] ? substr($doc['bio'], 0, 30) . '...' : 'Specialist') ?></p>
                                    <div class="rating">
                                        <?php 
                                        $rating = $doc['rating_avg'] ?? 0;
                                        for($i=0; $i<5; $i++) {
                                            echo '<i class="fas fa-star '.($i < $rating ? 'filled' : '').'"></i>';
                                        }
                                        ?>
                                        <span class="d-inline-block average-rating">(<?= $doc['rating_count'] ?? 0 ?>)</span>
                                    </div>
                                    <ul class="available-info">
                                        <li>
                                            <i class="fas fa-map-marker-alt"></i> <?= esc($doc['city'] ?? 'Location') ?>
                                        </li>
                                        <li>
                                            <i class="far fa-clock"></i> Available on Fri, 22 Mar
                                        </li>
                                        <li>
                                            <i class="far fa-money-bill-alt"></i> $<?= number_format($doc['fees_min'] ?? 0, 0) ?> - $<?= number_format($doc['fees_max'] ?? 0, 0) ?> 
                                            <i class="fas fa-info-circle" data-toggle="tooltip" title="Lorem Ipsum"></i>
                                        </li>
                                    </ul>
                                    <div class="row row-sm">
                                        <div class="col-6">
                                            <a href="<?= APP_URL ?>/doctor-profile.php?id=<?= $doc['id'] ?>" class="btn view-btn">View Profile</a>
                                        </div>
                                        <div class="col-6">
                                            <a href="<?= APP_URL ?>/booking.php?doctor_id=<?= $doc['id'] ?>" class="btn book-btn">Book Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Doctor Widget -->
                            <?php endforeach; ?>
                            
                        </div>
                    </div>
               </div>
            </div>
        </section>
        <!-- /Popular Section -->
           
        <!-- Availabe Features -->
        <section class="section section-features">
            <div class="container-fluid">
               <div class="row">
                    <div class="col-md-5 features-img">
                        <img src="<?= asset('assets/img/features/feature.png') ?>" class="img-fluid" alt="Feature">
                    </div>
                    <div class="col-md-7">
                        <div class="section-header">    
                            <h2 class="mt-2">Available Features in Our Clinic</h2>
                            <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. </p>
                        </div>  
                        <div class="features-slider slider">
                            <?php foreach ($features as $feature): ?>
                            <!-- Slider Item -->
                            <div class="feature-item text-center">
                                <img src="<?= asset($feature['image']) ?>" class="img-fluid" alt="<?= esc($feature['title']) ?>">
                                <p><?= esc($feature['title']) ?></p>
                            </div>
                            <!-- /Slider Item -->
                            <?php endforeach; ?>
                        </div>
                    </div>
               </div>
            </div>
        </section>      
        <!-- /Availabe Features -->
        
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
    
    <!-- Slick JS -->
    <script src="<?= asset('assets/js/slick.js') ?>"></script>
    
    <!-- Custom JS -->
    <script src="<?= asset('assets/js/script.js') ?>"></script>
    
</body>
</html>