<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <header class="site-header" role="banner">
    <div class="header-top-band">
      <div class="container header-inner">
        <a href="./" class="brand-lockup" aria-label="Rudra Infracon &amp; Designs Home">
          <img src="assets/images/Rudra Infracon Monogram Logo.png" alt="Rudra Infracon &amp; Designs Logo" class="brand-logo">
          <div class="brand-text">
            <span class="brand-name">Rudra Infracon &amp; Designs</span>
            <span class="brand-tagline">WE BUILD RIGHT.</span>
          </div>
        </a>
        <div class="header-utilities">
          <div class="header-contact-group">
            <a href="tel:+917986865095" class="header-phone"><span class="utility-label">Direct Line</span><span class="utility-value">7986865095</span></a>
            <span class="utility-divider" aria-hidden="true"></span>
            <a href="tel:+919646186490" class="header-phone"><span class="utility-label">Office</span><span class="utility-value">9646186490</span></a>
          </div>
          <button type="button" class="btn btn-gold header-cta" data-open-enquiry>Enquire Now &rarr;</button>
          <button type="button" class="nav-toggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="primary-navigation">
            <span class="nav-toggle-bar"></span><span class="nav-toggle-bar"></span><span class="nav-toggle-bar"></span>
            <i class="fa-solid fa-xmark nav-close-icon" aria-hidden="true"></i>
          </button>
        </div>
      </div>
    </div>
    <nav class="site-nav" id="primary-navigation" aria-label="Primary Navigation">
      <div class="container nav-inner">
        <ul class="nav-list">
          <li><a href="./" class="nav-link<?php echo $currentPage === 'index.php' ? ' is-active' : ''; ?>"<?php echo $currentPage === 'index.php' ? ' aria-current="page"' : ''; ?>>Home</a></li>
          <li><a href="about.php" class="nav-link<?php echo $currentPage === 'about.php' ? ' is-active' : ''; ?>"<?php echo $currentPage === 'about.php' ? ' aria-current="page"' : ''; ?>>About Us</a></li>
          <li><a href="construction-service.php" class="nav-link<?php echo $currentPage === 'construction-service.php' ? ' is-active' : ''; ?>"<?php echo $currentPage === 'construction-service.php' ? ' aria-current="page"' : ''; ?>>Construction Service</a></li>
          <li><a href="projects.php" class="nav-link<?php echo $currentPage === 'projects.php' ? ' is-active' : ''; ?>"<?php echo $currentPage === 'projects.php' ? ' aria-current="page"' : ''; ?>>Projects</a></li>
          <li><a href="quality-approach.php" class="nav-link<?php echo $currentPage === 'quality-approach.php' ? ' is-active' : ''; ?>"<?php echo $currentPage === 'quality-approach.php' ? ' aria-current="page"' : ''; ?>>Quality &amp; Approach</a></li>
          <li><a href="contact.php" class="nav-link<?php echo $currentPage === 'contact.php' ? ' is-active' : ''; ?>"<?php echo $currentPage === 'contact.php' ? ' aria-current="page"' : ''; ?>>Contact Us</a></li>
        </ul>
        <div class="nav-location"><span>Amritsar &middot; Jalandhar &middot; Ludhiana</span></div>
      </div>
    </nav>
  </header>
