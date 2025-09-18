<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php wp_title(); ?></title>
  <?php wp_head(); ?>


</head>
<body <?php body_class(); ?>>
 


<header class="main-header">
  <div class="nav-container">

     <!-- Left: Logo -->
    <div class="logo">
      <a href="<?php echo home_url(); ?>">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/demo-logo.png" alt="Demo Logo">
      </a>
    </div>

    <!-- Hamburger Menu (Mobile) -->
    <div class="hamburger" id="hamburger">
      <span></span>
      <span></span>
      <span></span>
    </div>

    <!-- middle: Navigation Menu -->
    <nav class="nav-menu" id="main-navigation">
      <?php
        wp_nav_menu([
          'theme_location' => 'main-menu',
          'menu_class' => 'main-nav',
          'container' => false
        ]);
      ?>
    </nav>

    <!-- right: CTA Button -->
    <div class="contact-button">
      <a href="#contact" class="btn-contact">Contact</a>
    </div>

  </div>
</header>

