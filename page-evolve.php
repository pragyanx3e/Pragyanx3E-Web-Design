<?php
/* Template Name: PX Evolve */
if (!defined('ABSPATH')) exit;
get_header();
?>
<div class="theme-blue">
<?php
$px_hero = array('theme'=>'blue','crumb'=>'Evolve','kicker'=>'Classes 11 – 12','title'=>'EVOLVE — <span class="accent-gold">Academic Excellence</span>','sub'=>'Master advanced concepts and crack Boards and competitive exams with expert mentorship and analytics.');
include locate_template('inc-page-hero.php');
?>

<section class="section">
  <div class="section__head"><span class="kicker">Tracks</span><h2>Exams We <span class="grad-text">Prepare You For</span></h2></div>
  <div class="feature-grid">
    <div class="feature-box" style="--accent:var(--blue)"><div class="fb-ic">🎓</div><h4>Boards</h4><p>11th &amp; 12th board mastery</p></div>
    <div class="feature-box" style="--accent:var(--blue)"><div class="fb-ic">⚙️</div><h4>JEE</h4><p>Engineering entrance</p></div>
    <div class="feature-box" style="--accent:var(--blue)"><div class="fb-ic">🩺</div><h4>NEET</h4><p>Medical entrance</p></div>
    <div class="feature-box" style="--accent:var(--blue)"><div class="fb-ic">🏛️</div><h4>KCET</h4><p>State-level entrance</p></div>
  </div>
</section>

<section class="section section--alt">
  <div class="section__head"><span class="kicker">Features</span><h2>The Evolve <span class="grad-text">Method</span></h2></div>
  <div class="why__grid">
    <div class="why-card"><div class="why-card__ic">🧠</div><h3>Concept Mastery</h3><p>Deep, exam-grade understanding of every topic.</p></div>
    <div class="why-card"><div class="why-card__ic">🧮</div><h3>Problem Solving</h3><p>Advanced techniques for speed and accuracy.</p></div>
    <div class="why-card"><div class="why-card__ic">📝</div><h3>Test Series</h3><p>Full-length, exam-pattern mock tests.</p></div>
    <div class="why-card"><div class="why-card__ic">📈</div><h3>Performance Analysis</h3><p>Data-driven insights on strengths and gaps.</p></div>
    <div class="why-card"><div class="why-card__ic">👨‍🏫</div><h3>Expert Mentors</h3><p>Guidance from experienced subject mentors.</p></div>
    <div class="why-card"><div class="why-card__ic">🤖</div><h3>AI Study Assistant</h3><p>24×7 doubt solving and revision support.</p></div>
  </div>
</section>
</div>
<?php get_footer(); ?>
