<?php if (!defined('ABSPATH')) exit; ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" type="image/svg+xml" href="<?php echo esc_url(pragyanx_asset('px-mark.svg')); ?>" />
  <link rel="alternate icon" type="image/png" href="<?php echo esc_url(pragyanx_asset('logo.png')); ?>" />
  <?php wp_head(); ?>
</head>
<?php
  // determine current page slug for active states
  $px_slug = '';
  if (is_front_page() || is_home()) { $px_slug = is_home() && !is_front_page() ? 'blog' : 'home'; }
  elseif (is_page()) { $px_slug = get_post_field('post_name', get_queried_object_id()); }
  elseif (is_singular('post') || is_category() || is_archive()) { $px_slug = 'blog'; }

  $px_nav = array(
    array('home','Home','&#127968;', home_url('/')),
    array('about','About','&#8505;', home_url('/about/')),
    array('explore','Explore','&#128218;', home_url('/explore/')),
    array('evolve','Evolve','&#128200;', home_url('/evolve/')),
    array('excel','Excel','&#127942;', home_url('/excel/')),
    array('ai-lab','AI Lab','&#129302;', home_url('/ai-lab/')),
    array('resources','Resources','&#128194;', home_url('/resources/')),
    array('forms','Forms','&#128203;', home_url('/forms/')),
    array('blog','Blog','&#128221;', home_url('/blog/')),
    array('contact','Contact','&#128222;', home_url('/contact/')),
  );
?>
<body <?php body_class('has-sidenav'); ?> data-page="<?php echo esc_attr($px_slug); ?>">
<?php wp_body_open(); ?>

  <!-- ===== ICON SIDE-NAV ===== -->
  <aside class="sidenav" id="sidenav" aria-label="Primary navigation">
    <button class="sidenav__expand" id="sidenavExpand" type="button" aria-label="Expand menu" aria-controls="sidenavList" aria-expanded="false">
      <span class="ic" aria-hidden="true">&raquo;</span><span class="lbl">Expand menu</span>
    </button>
    <nav class="sidenav__list" id="sidenavList">
      <?php foreach ($px_nav as $n): $active = ($n[0] === $px_slug) ? ' active' : ''; ?>
        <a class="sidenav__item<?php echo $active; ?>" href="<?php echo esc_url($n[3]); ?>" title="<?php echo esc_attr($n[1]); ?>" aria-label="<?php echo esc_attr($n[1]); ?>"<?php if ($active) echo ' aria-current="page"'; ?>>
          <span class="ic"><?php echo $n[2]; ?></span><span class="lbl"><?php echo esc_html($n[1]); ?></span>
        </a>
      <?php endforeach; ?>
    </nav>
    <button class="sidenav__pin" id="sidenavPin" type="button" aria-label="Collapse menu" title="Collapse"><span class="ic" aria-hidden="true">&laquo;</span></button>
  </aside>

  <!-- ===== TOP NAV ===== -->
  <header class="nav" id="nav">
    <div class="nav__inner">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="nav__brand">
      <span class="nav__logo nav__logo--brand" aria-hidden="true"><img src="<?php echo esc_url(pragyanx_asset('logo.png')); ?>" alt="" /></span>
      <span class="nav__name">Pragyan<span class="accent-blue">X</span><span class="accent-gold">-3E</span></span>
    </a>
    <nav class="nav__links" id="navLinks" aria-label="Main menu">
      <?php foreach ($px_nav as $n): $active = ($n[0] === $px_slug) ? ' class="active"' : ''; ?>
        <a href="<?php echo esc_url($n[3]); ?>"<?php echo $active; ?><?php if ($active) echo ' aria-current="page"'; ?>><span class="nav__ic" aria-hidden="true"><?php echo $n[2]; ?></span><?php echo esc_html($n[1]); ?></a>
      <?php endforeach; ?>
      <a href="https://forms.gle/Fjg78p1fHWmMj3BV8" class="nav__demo" target="_blank" rel="noopener noreferrer">Free Demo</a>
    </nav>
    <button class="nav__toggle" id="navToggle" type="button" aria-label="Open menu" aria-controls="navLinks" aria-expanded="false"><span></span><span></span><span></span></button>
    </div>
  </header>
