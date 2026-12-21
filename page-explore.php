<?php
/* Template Name: PX Explore */
if (!defined('ABSPATH')) exit;
get_header();
?>
<div class="theme-orange">
<?php
$px_hero = array('theme'=>'orange','crumb'=>'Explore','kicker'=>'Classes 8 – 10','title'=>'EXPLORE — <span class="accent-gold">Foundation Building</span>','sub'=>'Build strong conceptual foundations and a lifelong love of learning through engaging, activity-driven teaching.');
include locate_template('inc-page-hero.php');
?>

<section class="section">
  <div class="section__head"><span class="kicker">Subjects</span><h2>What You'll <span class="grad-text">Learn</span></h2></div>
  <div class="feature-grid">
    <div class="feature-box" style="--accent:var(--orange)"><div class="fb-ic">➗</div><h4>Maths</h4><p>Strong number &amp; concept base</p></div>
    <div class="feature-box" style="--accent:var(--orange)"><div class="fb-ic">🔬</div><h4>Science</h4><p>Physics, Chemistry &amp; Biology</p></div>
    <div class="feature-box" style="--accent:var(--orange)"><div class="fb-ic">📖</div><h4>English</h4><p>Reading, writing &amp; grammar</p></div>
    <div class="feature-box" style="--accent:var(--orange)"><div class="fb-ic">🧩</div><h4>Reasoning</h4><p>Logical &amp; analytical thinking</p></div>
  </div>
</section>

<section class="section section--alt">
  <div class="section__head"><span class="kicker">Features</span><h2>The Explore <span class="grad-text">Advantage</span></h2></div>
  <div class="why__grid">
    <div class="why-card"><div class="why-card__ic">🏅</div><h3>Olympiad Track</h3><p>Specialized preparation for Olympiads and competitions.</p></div>
    <div class="why-card"><div class="why-card__ic">🧱</div><h3>Foundation Program</h3><p>Future-ready base for Classes 11–12 and beyond.</p></div>
    <div class="why-card"><div class="why-card__ic">🎓</div><h3>Scholarships</h3><p>Merit scholarships that reward dedication.</p></div>
    <div class="why-card"><div class="why-card__ic">🎨</div><h3>Activity Learning</h3><p>Hands-on, activity-based concept building.</p></div>
    <div class="why-card"><div class="why-card__ic">📝</div><h3>Regular Tests</h3><p>Consistent practice and feedback.</p></div>
    <div class="why-card"><div class="why-card__ic">📊</div><h3>Parent Reports</h3><p>Transparent progress at every step.</p></div>
  </div>
</section>
</div>
<?php get_footer(); ?>
