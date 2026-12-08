<?php $header_logo = gtvafrik_media_url('GTVAFRIK-LOGO.png') ?: gtvafrik_media_url('GTVAFRIK LOGO.png'); ?>
<header class="site-header site-header--homepage" id="top">
  <div class="shell site-header__inner">
    <a class="home-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="GTVAFRIK home"><?php if ($header_logo) : ?><span class="home-brand__logo"><img src="<?php echo esc_url($header_logo); ?>" alt="GTVAFRIK"></span><?php else : ?><span class="home-brand__fallback">GT<span>V</span>AFRIK</span><?php endif; ?></a>
    <nav class="desktop-nav" aria-label="Homepage navigation"><ul class="desktop-nav__list">
      <?php gtvafrik_primary_links(); ?>
    </ul></nav>
    <div class="site-header__actions"><a class="button button--ghost button--header desktop-only" href="<?php echo esc_url(home_url('/book-a-call/')); ?>">Book a Call <span aria-hidden="true">↗</span></a><button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu"><span></span><span></span><span></span></button></div>
  </div>
  <div class="mobile-menu" id="mobile-menu" hidden><ul class="mobile-menu__list"><?php gtvafrik_primary_links(); ?></ul><div class="mobile-menu__actions"><a class="button button--pill" href="<?php echo esc_url(home_url('/book-a-call/')); ?>">Book a Call <span aria-hidden="true">↗</span></a></div></div>
</header>

