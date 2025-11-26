<?php
@define('APP_URL', 'http://localhost/doccure/');
if (file_exists(__DIR__ . '/../config.php')) {
    require_once __DIR__ . '/../config.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<!-- doccure/  30 Nov 2019 04:11:34 GMT -->

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0" />
  <title>Doccure</title>

  <!-- Favicons -->
  <link type="image/x-icon" href="<?= APP_URL ?>/assets/img/favicon.png" rel="icon" />

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/bootstrap.min.css" />

  <!-- Fontawesome CSS -->
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/plugins/fontawesome/css/fontawesome.min.css" />
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/plugins/fontawesome/css/all.min.css" />

  <!-- Main CSS -->
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css" />

  <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!--[if lt IE 9]>
      <script src="<?= APP_URL ?>/assets/js/html5shiv.min.js"></script>
      <script src="<?= APP_URL ?>/assets/js/respond.min.js"></script>
    <![endif]-->
</head>