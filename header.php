<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header" id="top">
  <div class="shell site-header__inner">
    <div class="brand">
      <?php if (has_custom_logo()) { the_custom_logo(); } else { ?>
        <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="GTVAFRIK home">
        <span class="brand__word">GT<span>V</span>AFRIK</span>
        </a>
      <?php } ?>
      <span class="brand__suffix">/ MEDIA HOUSE</span>
    </div>
    <nav class="desktop-nav" aria-label="Primary navigation">
      <ul class="desktop-nav__list"><?php gtvafrik_primary_links(); ?></ul>
    </nav>
    <div class="site-header__actions">
      <a class="button button--ghost button--header desktop-only" href="<?php echo esc_url(home_url('/book-a-call/')); ?>">Book a Call <span aria-hidden="true">↗</span></a>
      <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu"><span></span><span></span><span></span></button>
    </div>
  </div>
  <div class="mobile-menu" id="mobile-menu" hidden>
    <ul class="mobile-menu__list"><?php gtvafrik_primary_links(); ?></ul>
    <div class="mobile-menu__actions">
      <a class="button" href="<?php echo esc_url(home_url('/book-a-call/')); ?>">Book a Call</a>
    </div>
  </div>
</header>

