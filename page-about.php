<?php
/* Template Name: PX About */
if (!defined('ABSPATH')) exit;
get_header();
$px_hero = array('crumb'=>'About','kicker'=>'About Us','title'=>'From Exploration to <span class="accent-gold">Excellence</span>','sub'=>'Ancient Wisdom → Modern Engineering → Future AI. We guide every student along a clear, inspiring path to success.');
include locate_template('inc-page-hero.php');
?>

<section class="section">
  <div class="section__head">
    <span class="kicker">Our Vision</span>
    <h2>A Premium <span class="grad-text">Digital Campus</span></h2>
    <p class="section__lead">Inspired by Nalanda, Takshashila and the Pataliputra learning heritage — combined with modern innovation, AI and automation.</p>
  </div>
  <div class="about__grid">
    <div class="about__card"><div class="about__icon icon-blue">🎯</div><h3>Our Mission</h3><p>To guide students from exploration to excellence — explore foundations, evolve mastery, and excel in the real world.</p></div>
    <div class="about__card"><div class="about__icon icon-gold">🏛️</div><h3>Ancient Wisdom</h3><p>Grounded in the legacy of Nalanda, Takshashila and Pataliputra — timeless principles of holistic learning.</p></div>
    <div class="about__card"><div class="about__icon icon-orange">⚡</div><h3>Future AI</h3><p>AI-powered tools, automation and engineering excellence prepare students for tomorrow's careers.</p></div>
  </div>
</section>

<section class="section section--alt">
  <div class="section__head"><span class="kicker">Our Commitment</span><h2>A Promise We <span class="grad-text">Keep</span></h2></div>
  <div class="about__grid" style="grid-template-columns:1fr">
    <div class="about__card">
      <p>We are committed to every student's growth — not just their marks. That means teaching each concept clearly and patiently until it is truly understood, and pairing it with regular practice and honest feedback. We keep parents informed with steady progress updates, and stay available for doubts whenever they arise. As a growing institution, we never make false promises or inflate results — we simply work hard, stay accountable, and earn your trust one student at a time.</p>
    </div>
  </div>
</section>

<?php get_footer(); ?>
