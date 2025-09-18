<?php
/**
 * Template Name: Front Page
 */

get_header();
?>

<main>
  <!-- Section 1: Hero women -->
  <section class="hero-women">
  <div class="hero-women-container">
    <div class="hero-women-content">
      <h1>Your Beauty, Your Power</h1>
      <p> Discover curated looks and personalized styling that bring out your confidence and unique beauty. 
        From wardrobe makeovers to event-ready outfits, we make fashion simple, chic, and totally you.</p>
      <a href="#shop" class="btn-cta">Book Your Free Style Consultation</a>
    </div>
  </div>
</section>

  <!-- Section 2: Elevate --> 
  <section class="elevate-style-section">
  <div class="elevate-style-container">
    
    <div class="elevate-style-content">
      <h1>Elevate Your Style</h1>
      <p>Where sophistication meets simplicity. <br> Elevate Your style, effortlessly and tailor your presence with confidence.</p>
      <a href="#contact" class="elevate-cta-btn">Book Us Today</a>
    </div>
  </div>
</section>


  <!-- Section 3: Testimonials -->
  <?php get_template_part('template-parts/testimonials'); ?>

  <!-- Section 4: Why Us / Overlay CTA -->
  <?php get_template_part('template-parts/cta-overlay'); ?>

  <!-- Section 5: Services Carousel -->
  <?php get_template_part('template-parts/services-carousel'); ?>

  <!-- Section 6: Contact Form -->
  <?php get_template_part('template-parts/contact-form'); ?>
</main>

<?php get_footer(); ?>