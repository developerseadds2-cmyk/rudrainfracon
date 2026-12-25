<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Projects | Rudra Infracon &amp; Designs — Amritsar</title>
  <meta name="description" content="Explore completed commercial, residential, and institutional construction projects by Rudra Infracon &amp; Designs in Amritsar and Punjab.">
  <link rel="icon" type="image/png" href="assets/images/Rudra Construction Logo with Swoosh.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css?v=17">
</head>
<body>
<?php include 'includes/header.php'; ?>

  <main id="main-content">
    <section class="page-banner">
      <div class="container">
        <span class="kicker-gold">Featured Portfolio</span>
        <h1 class="page-banner-title">Our Recent Work</h1>
        <p class="page-banner-sub">A showcase of commercial, residential, and institutional structures built across Amritsar, Jalandhar &amp; Ludhiana.</p>
      </div>
    </section>

    <section class="split-cards-section split-cards-alt">
      <div class="container work-gallery-grid">
        <div class="split-4col-grid">
          <div class="split-intro-col">
            <span class="kicker-teal">Completed Landmarks</span>
            <h2 class="section-heading">Built to Endure</h2>
            <p class="section-subtext">Every project reflects our commitment to structural integrity, timely delivery, and refined finishes.</p>
            <button type="button" class="btn btn-gold" data-open-enquiry>Discuss Your Build &rarr;</button>
          </div>
          <article class="project-card"><img src="assets/images/work/IMG_6296.JPG" alt="Rudra Infracon &amp; Designs project" loading="lazy"></article>
          <article class="project-card"><img src="assets/images/work/IMG_6301.JPG" alt="Rudra Infracon &amp; Designs project" loading="lazy"></article>
          <article class="project-card"><img src="assets/images/work/IMG_6544.JPG" alt="Rudra Infracon &amp; Designs project" loading="lazy"></article>
        </div>

        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 28px; margin-top: 28px;">
          <?php
          $firstRow = ['IMG_6296.JPG', 'IMG_6301.JPG', 'IMG_6544.JPG'];
          $workImages = glob('assets/images/work/*.{jpg,JPG,jpeg,JPEG}', GLOB_BRACE);
          if ($workImages) {
            foreach ($workImages as $imgPath) {
              if (in_array(basename($imgPath), $firstRow, true)) continue;
              $safePath = htmlspecialchars($imgPath, ENT_QUOTES, 'UTF-8');
              echo '<article class="project-card"><img src="' . $safePath . '" alt="Rudra Infracon &amp; Designs work" loading="lazy"></article>' . "\n";
            }
          }
          ?>
        </div>
      </div>
    </section>

    <section style="background: var(--navy-900); color: #ffffff; padding: 48px 0; border-top: 3px solid var(--gold-500);">
      <div class="container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); align-items: center; gap: 36px;">
        <div class="tilt-3d-card" style="background: var(--gold-500); color: #0a1924; padding: 36px 28px; border: 4px solid #ffffff; border-radius: 12px; transform: rotate(-2deg); text-align: center; box-shadow: 0 12px 28px rgba(0,0,0,0.22);">
          <h3 style="margin: 0; font-size: 1.5rem; font-weight: 800; line-height: 1.15; text-transform: uppercase;">Turnkey Construction Solutions</h3>
        </div>
        <div>
          <span style="display: block; font-size: 2.2rem; font-weight: 800; color: var(--gold-400); line-height: 1; margin-bottom: 10px;">01</span>
          <p style="margin: 0; font-size: 1rem; line-height: 1.65;">Turnkey construction solutions provide complete building services from design through final execution.</p>
        </div>
      </div>
    </section>

    <section style="background: var(--offwhite); color: var(--navy-900); padding: 48px 0; border-top: 3px solid var(--gold-500);">
      <div class="container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); align-items: center; gap: 36px;">
        <div>
          <span style="display: block; font-size: 2.2rem; font-weight: 800; color: var(--teal-800); line-height: 1; margin-bottom: 10px;">02</span>
          <p style="margin: 0; font-size: 1rem; line-height: 1.65;">Structural Planning provides detailed designs and layouts to ensure strong and safe building construction.</p>
        </div>
        <div class="tilt-3d-card" style="background: var(--gold-500); color: #0a1924; padding: 36px 28px; border: 4px solid #ffffff; border-radius: 12px; transform: rotate(2deg); text-align: center; box-shadow: 0 12px 28px rgba(0,0,0,0.35);">
          <h3 style="margin: 0; font-size: 1.5rem; font-weight: 800; line-height: 1.15; text-transform: uppercase;">Structural Planning</h3>
        </div>
      </div>
    </section>

    <section style="background: var(--navy-900); color: #ffffff; padding: 48px 0; border-top: 3px solid var(--gold-500);">
      <div class="container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); align-items: center; gap: 36px;">
        <div class="tilt-3d-card" style="background: var(--gold-500); color: #0a1924; padding: 36px 28px; border: 4px solid #ffffff; border-radius: 12px; transform: rotate(-2deg); text-align: center; box-shadow: 0 12px 28px rgba(0,0,0,0.22);">
          <h3 style="margin: 0; font-size: 1.5rem; font-weight: 800; line-height: 1.15; text-transform: uppercase;">Building Contractors</h3>
        </div>
        <div>
          <span style="display: block; font-size: 2.2rem; font-weight: 800; color: var(--gold-400); line-height: 1; margin-bottom: 10px;">03</span>
          <p style="margin: 0; font-size: 1rem; line-height: 1.65;">Building contractors provide expert construction services for residential, commercial, and industrial projects.</p>
        </div>
      </div>
    </section>

    <section style="background: var(--offwhite); color: var(--navy-900); padding: 48px 0; border-top: 3px solid var(--gold-500);">
      <div class="container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); align-items: center; gap: 36px;">
        <div>
          <span style="display: block; font-size: 2.2rem; font-weight: 800; color: var(--teal-800); line-height: 1; margin-bottom: 10px;">04</span>
          <p style="margin: 0; font-size: 1rem; line-height: 1.65;">Comprehensive construction services delivering tailored solutions for residential, commercial, and industrial projects.</p>
        </div>
        <div class="tilt-3d-card" style="background: var(--gold-500); color: #0a1924; padding: 36px 28px; border: 4px solid #ffffff; border-radius: 12px; transform: rotate(2deg); text-align: center; box-shadow: 0 12px 28px rgba(0,0,0,0.35);">
          <h3 style="margin: 0; font-size: 1.5rem; font-weight: 800; line-height: 1.15; text-transform: uppercase;">Construction Services</h3>
        </div>
      </div>
    </section>

    <section class="cta-band" aria-label="Start Your Project">
      <div class="container cta-band-inner">
        <div>
          <span class="kicker-gold">Let's Build Together</span>
          <h2 class="cta-band-heading">Have a Project in Mind?</h2>
          <p class="cta-band-sub">Get in touch with us for a consultation and free quote.</p>
        </div>
        <button type="button" class="btn btn-gold" data-open-enquiry>Get a Free Quote &rarr;</button>
        <div class="cta-band-contacts">
          <a href="tel:+917986865095"><i class="fa-solid fa-phone" aria-hidden="true"></i> 7986865095</a>
          <a href="tel:+919646186490"><i class="fa-solid fa-phone" aria-hidden="true"></i> 9646186490</a>
          <span><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Ranjit Avenue, Amritsar</span>
        </div>
      </div>
    </section>
  </main>

<?php include 'includes/footer.php'; ?>
