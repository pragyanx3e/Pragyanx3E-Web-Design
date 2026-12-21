<?php
/* Fallback index — also used for archives/categories */
if (!defined('ABSPATH')) exit;
get_header();
$title = is_category() ? single_cat_title('', false) : (is_archive() ? get_the_archive_title() : 'Blog');
$px_hero = array('crumb'=>'Blog','kicker'=>'Blog & Insights','title'=>esc_html($title));
include locate_template('inc-page-hero.php');
?>
<section class="section">
  <div class="blog__grid">
    <?php if (have_posts()): while (have_posts()): the_post();
      $pcats = get_the_category(); $cname = $pcats ? $pcats[0]->name : 'Article'; ?>
      <article class="post">
        <a href="<?php the_permalink(); ?>" class="post__img" style="text-decoration:none"><?php if (has_post_thumbnail()): the_post_thumbnail('medium'); else: echo '📘'; endif; ?></a>
        <div class="post__body">
          <span class="post__cat"><?php echo esc_html($cname); ?></span>
          <h3><?php the_title(); ?></h3>
          <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?></p>
          <a class="post__more" href="<?php the_permalink(); ?>">Read more →</a>
        </div>
      </article>
    <?php endwhile; else: ?><p>No posts found.</p><?php endif; ?>
  </div>
  <div style="margin-top:2rem;text-align:center"><?php the_posts_pagination(); ?></div>
</section>
<?php get_footer(); ?>
