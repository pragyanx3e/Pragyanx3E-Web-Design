<?php
/* Template Name: PX AI Lab */
if (!defined('ABSPATH')) exit;
get_header();
$px_hero = array('crumb'=>'AI Learning Lab','kicker'=>'AI Learning Lab','title'=>'Learn with <span class="accent-gold">AI-Powered</span> Tools','sub'=>'A unique, intelligent learning space — personalized guidance, instant doubt solving and smart study tools, available 24×7.');
include locate_template('inc-page-hero.php');
?>

<section class="section">
  <div class="section__head"><span class="kicker">AI Tools</span><h2>Your Personal <span class="grad-text">AI Campus</span></h2></div>
  <div class="ai-tools">
    <div class="ai-tool"><div class="ai-tool__ic">💬</div><h3>AI Tutor</h3><p>Ask doubts anytime and get clear, step-by-step explanations — 24×7.</p></div>
    <div class="ai-tool"><div class="ai-tool__ic">🧪</div><h3>AI Quiz Generator</h3><p>Auto-generated quizzes tuned to your topics and difficulty.</p></div>
    <div class="ai-tool"><div class="ai-tool__ic">🗒️</div><h3>AI Notes Generator</h3><p>Crisp, exam-ready notes created from any concept in seconds.</p></div>
    <div class="ai-tool"><div class="ai-tool__ic">🗓️</div><h3>AI Study Planner</h3><p>Smart, personalized study schedules that adapt to your pace.</p></div>
    <div class="ai-tool"><div class="ai-tool__ic">👨‍💻</div><h3>AI Coding Assistant</h3><p>Real-time help with code, debugging and project guidance.</p></div>
    <div class="ai-tool"><div class="ai-tool__ic">🎯</div><h3>Smart Feedback</h3><p>Instant feedback that pinpoints exactly what to improve.</p></div>
  </div>
</section>

<section class="section section--alt">
  <div class="ailab">
    <div class="ailab__text">
      <span class="kicker">How It Works</span>
      <h2>AI That <span class="grad-text">Adapts</span> to You</h2>
      <p>Every interaction personalizes your journey — understanding where you are, and guiding you to where you want to be.</p>
      <div class="ailab__features">
        <div class="feature"><span class="feature__dot"></span>AI-guided concept explanations</div>
        <div class="feature"><span class="feature__dot"></span>Smart practice &amp; instant feedback</div>
        <div class="feature"><span class="feature__dot"></span>Automation &amp; coding playground</div>
        <div class="feature"><span class="feature__dot"></span>Personalized learning paths</div>
      </div>
    </div>
    <div class="ailab__visual"><div class="ailab__orb"></div><div class="ailab__ring"></div></div>
  </div>
</section>

<?php get_footer(); ?>
