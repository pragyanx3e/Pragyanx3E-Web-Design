<?php
/* Template Name: PX Resources */
if (!defined('ABSPATH')) exit;
get_header();
$px_hero = array(
  'crumb'=>'Resources',
  'kicker'=>'Learning Library',
  'title'=>'Everything You Need to <span class="accent-gold">Keep Learning</span>',
  'sub'=>'One access point for classroom resources, revision material, and guided practice across all three learning streams.'
);
include locate_template('inc-page-hero.php');

$resources = array(
  'explore'=>array('title'=>'Explore','grade'=>'Classes 8-10','icon'=>'&#128640;'),
  'evolve'=>array('title'=>'Evolve','grade'=>'Classes 11-12','icon'=>'&#128200;'),
  'excel'=>array('title'=>'Excel','grade'=>'Engineering and Professional','icon'=>'&#127942;'),
);
$items = array('Class Videos','Class Notes','PPT Slides','Assignments','Questions','Suggestions');
?>
<section class="section resource-hub">
  <div class="section__head">
    <span class="kicker">Resource Center</span>
    <h2>Organized Materials for Every <span class="grad-text">Learning Stage</span></h2>
    <p class="section__lead">Each card opens a Google Drive folder maintained by the admin team, making it simple for students to find the right material quickly.</p>
  </div>
  <div class="resource-grid">
    <?php foreach ($resources as $slug=>$resource): ?>
      <article class="resource-card resource-card--<?php echo esc_attr($slug); ?>">
        <header><span><?php echo $resource['icon']; ?></span><div><small><?php echo esc_html($resource['grade']); ?></small><h2><?php echo esc_html($resource['title']); ?></h2></div></header>
        <ul>
          <?php foreach ($items as $item): ?><li><span>&#10003;</span><?php echo esc_html($item); ?></li><?php endforeach; ?>
        </ul>
        <a href="<?php echo esc_url(pragyanx_resource_url($slug)); ?>" target="_blank" rel="noopener noreferrer">Open Google Drive <span>&#8599;</span></a>
      </article>
    <?php endforeach; ?>
  </div>
  <p class="resource-note">Resource folders are maintained by the PragyanX-3E administrator. Access may require an approved Google account.</p>
</section>
<?php get_footer(); ?>
