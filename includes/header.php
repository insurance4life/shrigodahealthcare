<?php require_once __DIR__ . '/../company.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" type="image/png" href="assets/favicon-96x96.png" sizes="96x96" />
  <link rel="icon" type="image/png" href="assets/favicon-32x32.png" sizes="32x32" />
  <link rel="shortcut icon" href="assets/favicon.ico" />
  <link rel="apple-touch-icon" sizes="180x180" href="assets/apple-touch-icon.png" />
  <meta name="apple-mobile-web-app-title" content="Shrigoda Healthcare" />
  <link rel="manifest" href="assets/site.webmanifest" />
  <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Shrigoda Healthcare'; ?></title>
  <?php if (isset($page_description)): ?>
  <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>" />
  <?php endif; ?>
  <?php if (isset($og_title)): ?>
  <meta property="og:title" content="<?php echo htmlspecialchars($og_title); ?>" />
  <?php endif; ?>
  <?php if (isset($og_description)): ?>
  <meta property="og:description" content="<?php echo htmlspecialchars($og_description); ?>" />
  <?php endif; ?>
  <?php if (isset($og_type)): ?>
  <meta property="og:type" content="<?php echo htmlspecialchars($og_type); ?>" />
  <?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Lora:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>

<!-- NAV -->
<nav class="navbar">
  <div class="container nav-container">
    <a href="index.php" class="nav-logo">
      <figure class="nav-logo-fig">
        <img src="assets/healthcare_icon.png" alt="Shrigoda Healthcare">
      </figure>
    </a>

    <ul class="nav-links mb-0" id="navLinks">
      <li><a href="index.php" <?php echo ($active_page === 'home') ? 'class="active"' : ''; ?>>Home</a></li>
      <li><a href="services.php" <?php echo ($active_page === 'services') ? 'class="active"' : ''; ?>>Services</a></li>
      <li><a href="membership.php" <?php echo ($active_page === 'membership') ? 'class="active"' : ''; ?>>Membership Plans</a></li>
      <li><a href="about.php" <?php echo ($active_page === 'about') ? 'class="active"' : ''; ?>>About Us</a></li>
      <li><a href="partner.php" <?php echo ($active_page === 'partner') ? 'class="active"' : ''; ?>>Partner With Us</a></li>
      <li><a href="contact.php" <?php echo ($active_page === 'contact') ? 'class="active"' : ''; ?>>Contact</a></li>
    </ul>

    <div class="nav-ctas">
      <a href="partner.php" class="btn btn-outline d-none d-lg-inline-flex">Partner With Us</a>
      <a href="membership.php" class="btn btn-primary">Get Started</a>
      <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">☰</button>
    </div>
  </div>
</nav>
