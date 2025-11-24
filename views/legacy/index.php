<?php include "includes/header.php"; ?>

<?php
// Load DB helpers and queries, fetch specialties and doctors for the front page
require_once __DIR__ . '/includes/queries.php';
try {
  $pdo = getPDO();
  $specialties = getSpecialties($pdo);
  $doctors = getDoctors($pdo, 8, 0);
} catch (Exception $e) {
  // on failure fallback to empty arrays to avoid breaking the page
  $specialties = [];
  $doctors = [];
}
?>

<body>
  <!-- Main Wrapper -->
  <div class="main-wrapper">

    <?php include "includes/nav.php"; ?>

    <!-- Home Banner -->
    <section class="section section-search">
      <div class="container-fluid">
        <div class="banner-wrapper">
          <div class="banner-header text-center">
            <h1>Search for Doctor or Hospitals, Book an Appointment</h1>
            <p>
              Discover the best doctors, clinic & hospital the city nearest to
              you.
            </p>
          </div>

          <!-- Search -->
          <div class="search-box">
            <form action="search" method="GET">
              <div class="form-group search-location">
                <input type="text" class="form-control" placeholder="Search Location" />
                <span class="form-text">Based on your Location</span>
              </div>
              <div class="form-group search-info">
                <input type="text" class="form-control"
                  placeholder="Search Doctors, Clinics, Hospitals, Diseases Etc" />
                <span class="form-text">Ex : Dental or Sugar Check up etc</span>
              </div>
              <button type="submit" class="btn btn-primary search-btn">
                <i class="fas fa-search"></i> <span>Search</span>
              </button>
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
          <p class="sub-title">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
            eiusmod tempor incididunt ut labore et dolore magna aliqua.
          </p>
        </div>

        <div class="row justify-content-center">
          <div class="col-md-9">

            <!-- Slider -->
            <div class="specialities-slider slider">

              <!-- Slider Item -->
              <?php if (!empty($specialties)): ?>
                <?php foreach ($specialties as $spec): ?>
                  <div class="speicality-item text-center">
                    <div class="speicality-img">
                      <img src="<?= htmlspecialchars($spec['image']) ?>" class="img-fluid"
                        alt="<?= htmlspecialchars($spec['name']) ?>" />
                      <span><i class="fa fa-circle" aria-hidden="true"></i></span>
                    </div>
                    <p><?= htmlspecialchars($spec['name']) ?></p>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <!-- /Slider Item -->
                <!-- fallback item -->
              <?php endif; ?>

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
            <div class="section-header">
              <h2>Book Our Doctor</h2>
              <p>Lorem Ipsum is simply dummy text</p>
            </div>
            <div class="about-content">
              <p>
                It is a long established fact that a reader will be distracted
                by the readable content of a page when looking at its layout.
                The point of using Lorem Ipsum.
              </p>
              <p>
                web page editors now use Lorem Ipsum as their default model
                text, and a search for 'lorem ipsum' will uncover many web
                sites still in their infancy. Various versions have evolved
                over the years, sometimes
              </p>
              <a href="javascript:;">Read More..</a>
            </div>
          </div>
          <div class="col-lg-8">
            <div class="doctor-slider slider">

              <!-- Doctor Widget -->
              <?php if (!empty($doctors)): ?>
                <?php foreach ($doctors as $doc): ?>
                  <div class="profile-widget">
                    <div class="doc-img">
                      <a href="doctor-profile?id=<?= (int) $doc['id'] ?>">
                        <img class="img-fluid" alt="User Image"
                          src="<?= htmlspecialchars($doc['profile_image'] ?: 'assets/img/doctors/doctor-01.jpg') ?>" />
                      </a>
                      <button href="javascript:void(0)" class="fav-btn">
                        <i class="far fa-bookmark"></i>
                      </button>
                    </div>
                    <div class="pro-content">
                      <h3 class="title">
                        <a href="doctor-profile?id=<?= (int) $doc['id'] ?>"><?= htmlspecialchars($doc['name']) ?></a>
                        <i class="fas fa-check-circle verified"></i>
                      </h3>
                      <p class="speciality">
                        <?= htmlspecialchars($doc['specialties'] ?: '') ?>
                      </p>
                      <div class="rating">
                        <?php
                        $avg = isset($doc['rating_avg']) ? (float) $doc['rating_avg'] : 0.0;
                        $count = isset($doc['rating_count']) ? (int) $doc['rating_count'] : 0;
                        $full = (int) floor($avg);
                        $empty = 5 - $full;
                        for ($i = 0; $i < $full; $i++): ?>
                          <i class="fas fa-star filled"></i>
                        <?php endfor; ?>
                        <?php for ($i = 0; $i < $empty; $i++): ?>
                          <i class="fas fa-star"></i>
                        <?php endfor; ?>
                        <span class="d-inline-block average-rating">(<?= $count ?>)</span>
                      </div>
                      <ul class="available-info">
                        <li>
                          <i class="fas fa-map-marker-alt"></i>
                          <?= htmlspecialchars(($doc['city'] ?? '') . ($doc['country'] ? ', ' . $doc['country'] : '')) ?>
                        </li>
                        <li>
                          <i class="far fa-clock"></i> Available on Fri, 22 Mar
                        </li>
                        <li>
                          <i class="far fa-money-bill-alt"></i>
                          <?= $doc['fees_min'] ? '$' . number_format($doc['fees_min'], 2) : '' ?>
                          <?= $doc['fees_max'] ? ' - $' . number_format($doc['fees_max'], 2) : '' ?>
                          <i class="fas fa-info-circle" data-toggle="tooltip"
                            title="<?= htmlspecialchars($doc['qualifications'] ?? '') ?>"></i>
                        </li>
                      </ul>
                      <div class="row row-sm">
                        <div class="col-6">
                          <a href="doctor-profile?id=<?= (int) $doc['id'] ?>" class="btn view-btn">View Profile</a>
                        </div>
                        <div class="col-6">
                          <a href="booking.php?doctor_id=<?= (int) $doc['id'] ?>" class="btn book-btn">Book Now</a>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- /Doctor Widget -->
                <?php endforeach; ?>
              <?php endif; ?>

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
            <img src="assets/img/features/feature.png" class="img-fluid" alt="Feature" />
          </div>

          <div class="col-md-7">
            <div class="section-header">
              <h2 class="mt-2">Availabe Features in Our Clinic</h2>
              <p>
                It is a long established fact that a reader will be distracted
                by the readable content of a page when looking at its layout.
              </p>
            </div>

            <div class="features-slider slider">

              <!-- Slider Item -->
              <?php if (!empty($features)): ?>
                <?php foreach ($features as $f): ?>
                  <div class="feature-item text-center">
                    <?php if (!empty($f['link'])): ?><a href="<?= htmlspecialchars($f['link']) ?>"><?php endif; ?>
                      <img src="<?= htmlspecialchars($f['image'] ?: 'assets/img/features/feature-01.jpg') ?>"
                        class="img-fluid" alt="<?= htmlspecialchars($f['title'] ?? 'Feature') ?>" />
                      <?php if (!empty($f['link'])): ?></a><?php endif; ?>
                    <p><?= htmlspecialchars($f['title'] ?? '') ?></p>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
              <!-- /Slider Item -->

            </div>

          </div>
        </div>
      </div>
    </section>
    <!-- Availabe Features -->

    <!-- Footer -->
    <?php include "includes/footer.php"; ?>
    <!-- /Footer -->

  </div>
  <!-- /Main Wrapper -->

  <!-- jQuery -->
  <script src="assets/js/jquery.min.js"></script>

  <!-- Bootstrap Core JS -->
  <script src="assets/js/popper.min.js"></script>
  <script src="assets/js/bootstrap.min.js"></script>

  <!-- Slick JS -->
  <script src="assets/js/slick.js"></script>

  <!-- Custom JS -->
  <script src="assets/js/script.js"></script>
</body>

<!-- doccure/  30 Nov 2019 04:11:53 GMT -->

</html>