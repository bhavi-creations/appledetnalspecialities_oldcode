<?php
require_once __DIR__.'/includes/site.php';
require_once __DIR__.'/includes/content.php';
$page = $page ?? pageForScript();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php if ($page) { require __DIR__."/includes/seo-head.php"; } else { ?>
    <title>Apple Dental Specialities</title>
  <?php } ?>
  <link rel="icon" type="image/png" href="./images1/apple_logo.png">
  <link rel="stylesheet" href="css/bootstrap-5.3.3.min.css">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,500,600,700" rel="stylesheet">
  <link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
  <link rel="stylesheet" href="css/animate.css">
  <?php if (($page['kind'] ?? '') === 'home'): ?>
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
  <?php endif ?>
  <link rel="stylesheet" href="css/magnific-popup.css">
  <link rel="stylesheet" href="css/aos.css">
  <link rel="stylesheet" href="css/ionicons.min.css">
  <link rel="stylesheet" href="css/bootstrap-datepicker.css">
  <link rel="stylesheet" href="css/jquery.timepicker.css">
  <link rel="stylesheet" href="css/flaticon.css">
  <link rel="stylesheet" href="css/icomoon.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <?php if (in_array($page['kind'] ?? '', ['home','article'], true)): ?>
    <link rel="stylesheet" href="css/swiper-11.2.10-bundle.min.css">
    <script src="js/swiper-11.2.10-bundle.min.js"></script>
  <?php endif ?>
  <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__.'/css/style.css') ?>">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">
  <?php if (($page['kind'] ?? '') === 'home' || !$page): ?>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
  <?php endif ?>
  <script src="js/aos.js"></script>
  <script src="js/bootstrap-5.3.3.bundle.min.js"></script>
  <meta name="google-site-verification" content="QHmd8lU5Z5yG04JwRsb1LE-L58xUqclGX6c4rEio_ks">
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-4XRRB4TQ27"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag() {
      dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'G-4XRRB4TQ27');
  </script>
  <?php if (in_array($page['path'] ?? '', ['/appointment','/Contact'], true)): ?>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <?php endif ?>
</head>
<body>
<div class="marquee-section text-center py-2">
    <span class="d-none d-lg-inline">Apple Dental Specialities · </span>
    <a class="text-white" href="<?= esc(sitePath('/Ehs-Treatment-In-Vizianagaram')) ?>">EHS enquiries</a>
    <span class="d-lg-none"> · <a class="text-white" href="tel:<?= esc(clinicNumber()) ?>">Call</a>
        · <a class="text-white whatsapp-mobile" href="<?= esc(whatsappUrl()) ?>">WhatsApp</a>
    </span>
</div>
<section class="header-container d-none d-lg-block py-3">
    <div class="container">
      <div class="row header-row">
        <div class="col-6 col-md-6 col-lg-3 d-flex align-items-center ">
          <a class="navbar-brand" href="<?= esc(sitePath('/')) ?>">
            <img src="images1/apple-dental-vzm-logo.png" alt="Apple Dental Specialities home" class="logo img-fluid">
          </a>
        </div>
  <div class="col-12 col-md-6 col-lg-2 d-none d-lg-flex align-items-center">
          <div class="header-item">
            <img src="images1/icons/call.png" alt="" class="header_icons">
            <p class="header-text">Mobile No:<br><strong><?= phoneLink() ?></strong></p>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4 d-none d-lg-flex align-items-center">
          <div class="header-item">
            <img src="images1/icons/email.png" alt="" class="header_icons">
            <p class="header-text ">Email:<br> <strong>info@appledentalspecialities.com </strong></p>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3 d-none d-lg-flex align-items-center">
          <div class="header-item">
            <img src="images1/icons/time.png" alt="" class="header_icons">
            <p class="header-text"><?= str_replace('. ', '.<br>', esc(CLINIC_HOURS)) ?></p>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php require __DIR__."/includes/navigation.php"; ?>
