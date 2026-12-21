<?php
/* Blog posts index */
if (!defined('ABSPATH')) exit;
get_header();
$px_hero = array('crumb'=>'Blog','kicker'=>'Blog & Insights','title'=>'Learn Beyond the <span class="accent-gold">Classroom</span>','sub'=>'Study tips, exam strategy, AI learning, and career guidance from the PragyanX-3E team.');
include locate_template('inc-page-hero.php');

$cats = get_categories(array('hide_empty'=>true));
?>
<section class="section">
  <div class="blog__filters">
    <button class="blog__filter active" data-cat="all">All</button>
    <?php foreach ($cats as $c): ?>
      <button class="blog__filter" data-cat="<?php echo esc_attr($c->slug); ?>"><?php echo esc_html($c->name); ?></button>
    <?php endforeach; ?>
  </div>
  <div class="blog__grid">
    <?php if (have_posts()): while (have_posts()): the_post();
      $pcats = get_the_category();
      $slug = $pcats ? $pcats[0]->slug : '';
      $cname = $pcats ? $pcats[0]->name : 'Article';
    ?>
      <article class="post" data-cat="<?php echo esc_attr($slug); ?>">
        <a href="<?php the_permalink(); ?>" class="post__img" style="text-decoration:none">
          <?php if (has_post_thumbnail()): the_post_thumbnail('medium'); else: echo '📘'; endif; ?>
        </a>
        <div class="post__body">
          <span class="post__cat"><?php echo esc_html($cname); ?></span>
          <h3><?php the_title(); ?></h3>
          <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?></p>
          <a class="post__more" href="<?php the_permalink(); ?>">Read more →</a>
        </div>
      </article>
    <?php endwhile; else: ?>
      <p>No posts yet. Add posts from the WordPress dashboard.</p>
    <?php endif; ?>
  </div>
  <div style="margin-top:2rem;text-align:center"><?php the_posts_pagination(); ?></div>
</section>
<?php get_footer(); ?>
