<?php
if (!defined('ABSPATH')) exit;
get_header();
$px_hero = array('crumb'=>'Blog','kicker'=>'Article','title'=>get_the_title());
include locate_template('inc-page-hero.php');
?>
<section class="section" style="max-width:820px">
  <?php if (have_posts()): while (have_posts()): the_post(); ?>
    <article class="single-post" style="background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:2.4rem;box-shadow:var(--shadow-sm)">
      <?php if (has_post_thumbnail()): ?><div style="margin-bottom:1.4rem"><?php the_post_thumbnail('large', array('style'=>'border-radius:14px')); ?></div><?php endif; ?>
      <div class="post__cat" style="color:var(--orange);font-weight:700;text-transform:uppercase;letter-spacing:1px;font-size:.75rem;margin-bottom:.5rem"><?php $c=get_the_category(); echo $c?esc_html($c[0]->name):'Article'; ?></div>
      <div class="entry" style="color:var(--ink);line-height:1.8"><?php the_content(); ?></div>
    </article>
    <div style="margin-top:1.6rem"><a href="<?php echo esc_url(home_url('/blog/')); ?>" class="btn btn--ghost" style="border-color:var(--blue);color:var(--blue)">Back to Blog</a></div>
  <?php endwhile; endif; ?>
</section>
<?php get_footer(); ?>
