<?php
/**
 * Reusable page hero with banner.
 * Set before include:
 *   $px_hero = array('theme'=>'orange|blue|gold|','kicker'=>'','title'=>'','sub'=>'','crumb'=>'')
 */
if (!defined('ABSPATH')) exit;
$h = isset($px_hero) ? $px_hero : array();
$theme = !empty($h['theme']) ? ' data-theme="'.esc_attr($h['theme']).'"' : '';
$A = get_template_directory_uri() . '/assets';
?>
<section class="page-hero"<?php echo $theme; ?>>
  <div class="page-hero__bg"></div>
  <div class="page-hero__content">
    <div class="hero-banner page-hero__banner">
      <img src="<?php echo esc_url($A . '/banner_blend.png'); ?>" alt="PragyanX-3E brand banner" />
    </div>
    <div class="hero-copy">
    <?php if (!empty($h['crumb'])): ?>
      <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span>/</span><?php echo esc_html($h['crumb']); ?></div>
    <?php endif; ?>
    <?php if (!empty($h['kicker'])): ?><span class="kicker"><?php echo esc_html($h['kicker']); ?></span><?php endif; ?>
    <h1><?php echo wp_kses_post($h['title']); ?></h1>
    <?php if (!empty($h['sub'])): ?><p><?php echo esc_html($h['sub']); ?></p><?php endif; ?>
    <?php include locate_template('inc-page-guide.php'); ?>
    </div>
  </div>
</section>
