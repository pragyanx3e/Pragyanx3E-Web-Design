<?php
/* Template Name: PX Excel */
if (!defined('ABSPATH')) exit;
get_header();
?>
<div class="theme-gold">
<?php
$px_hero = array('theme'=>'gold','crumb'=>'Excel','kicker'=>'Engineering & Professionals','title'=>'EXCEL — <span class="accent-gold">Professional Growth</span>','sub'=>'Turn knowledge into a career — with coding, automation, cutting-edge AI and real industry projects.');
include locate_template('inc-page-hero.php');
?>

<section class="section">
  <div class="section__head"><span class="kicker">Curriculum</span><h2>Future-Ready <span class="grad-text">Skills</span></h2></div>
  <div class="lab__grid">
    <div class="lab-tile"><h3><span class="emoji">💻</span> Coding</h3><div class="chips"><span class="chip-tag">Python</span><span class="chip-tag">Java</span><span class="chip-tag">Selenium</span><span class="chip-tag">Automation</span></div></div>
    <div class="lab-tile"><h3><span class="emoji">🤖</span> AI</h3><div class="chips"><span class="chip-tag orange">Prompt Engineering</span><span class="chip-tag orange">Agentic AI</span><span class="chip-tag orange">GenAI</span><span class="chip-tag orange">LLMs</span></div></div>
    <div class="lab-tile"><h3><span class="emoji">🚀</span> Career Growth</h3><div class="chips"><span class="chip-tag gold">Resume</span><span class="chip-tag gold">Interview</span><span class="chip-tag gold">Projects</span><span class="chip-tag gold">Internships</span></div></div>
  </div>
</section>

<section class="section section--alt">
  <div class="section__head"><span class="kicker">Outcomes</span><h2>From Learner to <span class="grad-text">Professional</span></h2></div>
  <div class="feature-grid">
    <div class="feature-box" style="--accent:var(--gold)"><div class="fb-ic">📄</div><h4>Resume Building</h4><p>Stand-out professional profiles</p></div>
    <div class="feature-box" style="--accent:var(--gold)"><div class="fb-ic">🎤</div><h4>Interview Prep</h4><p>Mock interviews &amp; coaching</p></div>
    <div class="feature-box" style="--accent:var(--gold)"><div class="fb-ic">🛠️</div><h4>Real Projects</h4><p>Portfolio-ready builds</p></div>
    <div class="feature-box" style="--accent:var(--gold)"><div class="fb-ic">🏢</div><h4>Internships</h4><p>Industry exposure</p></div>
  </div>
</section>
</div>
<?php get_footer(); ?>
