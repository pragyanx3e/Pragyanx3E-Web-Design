<?php
/* Template Name: PX Blog */
if (!defined('ABSPATH')) exit;
get_header();
$px_hero = array('crumb'=>'Blog','kicker'=>'Knowledge Hub','title'=>'Explore. Evolve. <span class="accent-gold">Excel.</span>','sub'=>'Program insights and official announcements, managed from the WordPress dashboard.');
include locate_template('inc-page-hero.php');

$streams = array(
  'explore'=>array('title'=>'Explore','label'=>'Classes 8-10','class'=>'explore'),
  'evolve'=>array('title'=>'Evolve','label'=>'Classes 11-12','class'=>'evolve'),
  'excel'=>array('title'=>'Excel','label'=>'Engineering & Professional','class'=>'excel'),
);
?>
<section class="section blog-hub">
  <?php if (function_exists('current_user_can') && current_user_can('manage_options')): ?>
    <div class="admin-actions">
      <a href="<?php echo esc_url(admin_url('post-new.php?post_type=px_article')); ?>">+ New Article</a>
      <a href="<?php echo esc_url(admin_url('edit.php?post_type=px_article')); ?>">Manage Articles</a>
      <a href="<?php echo esc_url(admin_url('post-new.php?post_type=px_notice')); ?>">+ New Notice</a>
      <a href="<?php echo esc_url(admin_url('edit.php?post_type=px_notice')); ?>">Manage Notices</a>
    </div>
  <?php endif; ?>

  <div class="stream-grid">
    <?php foreach ($streams as $slug=>$stream):
      $items = function_exists('get_posts') ? get_posts(array('post_type'=>'px_article','posts_per_page'=>3,'tax_query'=>array(array('taxonomy'=>'px_stream','field'=>'slug','terms'=>$slug)))) : array();
    ?>
      <section class="stream-card stream-card--<?php echo esc_attr($stream['class']); ?>">
        <header><span><?php echo esc_html($stream['label']); ?></span><h2><?php echo esc_html($stream['title']); ?></h2></header>
        <div class="stream-card__posts">
          <?php if ($items): foreach ($items as $item): ?>
            <article><small><?php echo esc_html(get_the_date('', $item)); ?></small><h3><a href="<?php echo esc_url(get_permalink($item)); ?>"><?php echo esc_html(get_the_title($item)); ?></a></h3><p><?php echo esc_html(wp_trim_words(get_the_excerpt($item), 14)); ?></p></article>
          <?php endforeach; else: ?>
            <article><small>Latest</small><h3><?php echo esc_html($stream['title']); ?> Learning Update</h3><p>Admin-managed articles for this learning stream will appear here.</p></article>
          <?php endif; ?>
        </div>
      </section>
    <?php endforeach; ?>
  </div>

  <section class="notice-board">
    <header><div><span>Official Updates</span><h2>Notice Board</h2></div><b>&#128226;</b></header>
    <div class="notice-board__grid">
      <?php $notices = function_exists('get_posts') ? get_posts(array('post_type'=>'px_notice','posts_per_page'=>6)) : array(); ?>
      <?php if ($notices): foreach ($notices as $notice): ?>
        <article><small><?php echo esc_html(get_the_date('', $notice)); ?></small><h3><a href="<?php echo esc_url(get_permalink($notice)); ?>"><?php echo esc_html(get_the_title($notice)); ?></a></h3><p><?php echo esc_html(wp_trim_words(get_the_excerpt($notice), 20)); ?></p></article>
      <?php endforeach; else: ?>
        <article><small>Notice</small><h3>Organization updates</h3><p>News, announcements and advertisements published by the administrator appear here.</p></article>
      <?php endif; ?>
    </div>
  </section>
</section>
<?php get_footer(); ?>
