<?php
/* Generic page fallback */
if (!defined('ABSPATH')) exit;
get_header();
$px_hero = array('crumb'=>get_the_title(),'title'=>get_the_title());
include locate_template('inc-page-hero.php');
?>
<section class="section" style="max-width:860px">
  <div style="background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:2.4rem;box-shadow:var(--shadow-sm);line-height:1.8;color:var(--ink)">
    <?php if (have_posts()): while (have_posts()): the_post(); the_content(); endwhile; endif; ?>
  </div>
</section>
<?php get_footer(); ?>
