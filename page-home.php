<?php
/* Template Name: PX Home */
if (!defined('ABSPATH')) exit;
get_header();
$A = get_template_directory_uri() . '/assets';
?>

<section class="hero" id="home">
  <div class="hero__bg"></div>
  <div class="hero__particles" id="particles"></div>
  <div class="hero__content">
    <div class="hero-banner"><img src="<?php echo esc_url($A.'/banner_blend.png'); ?>" alt="PragyanX-3E" /></div>
    <div class="hero-copy">
    <h1 class="hero__title">Explore. <span class="accent-blue">Evolve.</span> <span class="accent-gold">Excel.</span></h1>
    <p class="hero__tagline">Knowledge Engineered. <span class="accent-gold">Success Delivered.</span></p>
    <p class="hero__sub">Purpose-built learning for school, college, careers, and AI readiness.</p>
    <div class="hero__actions">
      <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary">Join Free Demo</a>
      <a href="#programs" class="btn btn--ghost">Explore Programs</a>
    </div>
    <?php include locate_template('inc-page-guide.php'); ?>
    </div>
  </div>
  <div class="hero__scroll"><span></span></div>
</section>

<section class="section" id="objective">
  <div class="section__head">
    <span class="kicker">Our Objective</span>
    <h2>We Engineer <span class="grad-text">Confident Achievers</span></h2>
    <p class="section__lead">Our objective is bold and clear — turn every learner into a confident achiever. We build rock-solid concepts, sharpen real exam performance, and open doors to future careers in technology and AI. From the first classroom to the first job, we engineer success at every stage.</p>
  </div>
  <div class="home-values">
    <article>
      <span>Mission</span>
      <h3>Build Strong Foundations</h3>
      <p>Help every learner master concepts with clarity, confidence, and curiosity — the base for lifelong success.</p>
    </article>
    <article>
      <span>Vision</span>
      <h3>Bridge School to Career</h3>
      <p>Connect academic learning with future-ready skills in technology, AI, and professional growth.</p>
    </article>
    <article>
      <span>Promise</span>
      <h3>Guide Every Step</h3>
      <p>Honest mentoring, personal attention, and steady support for students and parents alike.</p>
    </article>
  </div>
</section>

<section class="section" id="programs">
  <div class="section__head">
    <span class="kicker">The 3E Framework</span>
    <h2>Explore &nbsp;•&nbsp; Evolve &nbsp;•&nbsp; Excel</h2>
    <p class="section__lead">A staged learning system from foundations to career acceleration — choose the stage that fits you.</p>
  </div>
  <div class="programs__grid">
    <article class="program program--explore">
      <div class="program__top"><span class="program__tag">EXPLORE</span><span class="program__grade">Classes 8–10</span></div>
      <h3>Foundation Building</h3>
      <p>Strong conceptual foundations in Maths, Science, English and Reasoning.</p>
      <ul><li>Concept clarity from the ground up</li><li>Olympiad &amp; foundation tracks</li><li>Activity-based learning</li></ul>
      <a href="<?php echo esc_url(home_url('/explore/')); ?>" class="btn btn--ghost" style="margin-top:1.2rem;border-color:var(--orange);color:var(--orange)">Explore More →</a>
    </article>
    <article class="program program--evolve">
      <div class="program__top"><span class="program__tag">EVOLVE</span><span class="program__grade">Classes 11–12</span></div>
      <h3>Academic Excellence</h3>
      <p>Master advanced concepts for Boards, JEE, NEET and KCET.</p>
      <ul><li>Concept mastery &amp; problem solving</li><li>Test series &amp; analytics</li><li>Performance analysis</li></ul>
      <a href="<?php echo esc_url(home_url('/evolve/')); ?>" class="btn btn--ghost" style="margin-top:1.2rem;border-color:var(--blue);color:var(--blue)">Evolve More →</a>
    </article>
    <article class="program program--excel">
      <div class="program__top"><span class="program__tag">EXCEL</span><span class="program__grade">Engg &amp; Professional</span></div>
      <h3>Professional Growth</h3>
      <p>Coding, AI, automation and career skills.</p>
      <ul><li>Python, Java &amp; Selenium</li><li>AI &amp; Prompt Engineering</li><li>Projects &amp; internships</li></ul>
      <a href="<?php echo esc_url(home_url('/excel/')); ?>" class="btn btn--ghost" style="margin-top:1.2rem;border-color:var(--gold);color:#9a7400">Excel More →</a>
    </article>
    <article class="program program--ailab">
      <div class="program__top"><span class="program__tag">AI LAB</span><span class="program__grade">All Learners</span></div>
      <h3>AI Learning Support</h3>
      <p>24×7 AI-powered tutoring, doubt solving and smart study tools.</p>
      <ul><li>AI tutor &amp; quiz generator</li><li>Smart notes &amp; study planner</li><li>Instant doubt solving</li></ul>
      <a href="<?php echo esc_url(home_url('/ai-lab/')); ?>" class="btn btn--ghost" style="margin-top:1.2rem;border-color:var(--blue);color:var(--blue)">Visit AI Lab →</a>
    </article>
  </div>
</section>

<section class="section section--alt" id="why">
  <div class="section__head">
    <span class="kicker">Why PragyanX-3E</span>
    <h2>Built for <span class="grad-text">Real Results</span></h2>
  </div>
  <div class="why__grid">
    <div class="why-card"><div class="why-card__ic">🎯</div><h3>Personalized Learning</h3><p>Learning paths tailored to each student's pace and goals.</p></div>
    <div class="why-card"><div class="why-card__ic">📝</div><h3>Weekly Tests</h3><p>Regular assessments that build exam confidence.</p></div>
    <div class="why-card"><div class="why-card__ic">📊</div><h3>Parent Reports</h3><p>Transparent progress reports at every step.</p></div>
    <div class="why-card"><div class="why-card__ic">💬</div><h3>Doubt Solving</h3><p>Fast, friendly doubt resolution.</p></div>
    <div class="why-card"><div class="why-card__ic">🧭</div><h3>Career Guidance</h3><p>Mentorship connecting study to careers.</p></div>
    <div class="why-card"><div class="why-card__ic">🤖</div><h3>AI Study Assistant</h3><p>24×7 AI support for explanations and quizzes.</p></div>
  </div>
</section>

<section class="section" id="innovation">
  <div class="section__head">
    <span class="kicker">Innovation Lab</span>
    <h2>Where Ideas Become <span class="grad-text">Engineering</span></h2>
  </div>
  <div class="lab__grid">
    <div class="lab-tile"><h3><span class="emoji">💻</span> Coding</h3><div class="chips"><span class="chip-tag">Python</span><span class="chip-tag">Java</span><span class="chip-tag">Automation</span></div></div>
    <div class="lab-tile"><h3><span class="emoji">🤖</span> AI</h3><div class="chips"><span class="chip-tag orange">ChatGPT</span><span class="chip-tag orange">Prompt Engineering</span><span class="chip-tag orange">Agents</span></div></div>
    <div class="lab-tile"><h3><span class="emoji">⚙️</span> Engineering</h3><div class="chips"><span class="chip-tag gold">Projects</span><span class="chip-tag gold">Internships</span><span class="chip-tag gold">Industry Skills</span></div></div>
  </div>
</section>

<?php get_footer(); ?>
