<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ============ NAV ============ -->
<header class="nav">
  <div class="container nav__inner">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="brand"><span class="brand-mark"></span>CloudLeapers</a>
    <nav>
      <?php if (has_nav_menu('primary')) : ?>
        <ul class="nav__links">
          <?php wp_nav_menu([
            'theme_location' => 'primary',
            'container'      => false,
            'items_wrap'     => '%3$s',
            'walker'         => new CloudLeapers_Nav_Walker(),
          ]); ?>
        </ul>
      <?php else : ?>
        <ul class="nav__links">
          <li><a href="<?php echo esc_url(home_url('/')); ?>"<?php if (is_front_page()) echo ' class="active"'; ?>>Home</a></li>
          <li><a href="<?php echo esc_url(home_url('/products/')); ?>"<?php if (is_page('products')) echo ' class="active"'; ?>>Products</a></li>
          <li><a href="<?php echo esc_url(home_url('/case-studies/')); ?>"<?php if (is_page('case-studies')) echo ' class="active"'; ?>>Case Studies</a></li>
          <li><a href="<?php echo esc_url(home_url('/resources/')); ?>"<?php if (is_page('resources')) echo ' class="active"'; ?>>Resource Planning</a></li>
          <li><a href="<?php echo esc_url(home_url('/about/')); ?>"<?php if (is_page('about')) echo ' class="active"'; ?>>About</a></li>
          <li><a href="<?php echo esc_url(home_url('/team/')); ?>"<?php if (is_page('team')) echo ' class="active"'; ?>>Team</a></li>
        </ul>
      <?php endif; ?>
    </nav>
    <div class="nav__cta">
      <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--ghost btn--sm">Talk to us</a>
      <a href="<?php echo esc_url(home_url('/contact/#demo')); ?>" class="btn btn--accent btn--sm">Book a Demo <span class="arr">→</span></a>
      <button class="nav__menu-toggle">Menu</button>
    </div>
  </div>
</header>
