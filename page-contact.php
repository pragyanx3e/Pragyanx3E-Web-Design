<?php
/* Template Name: PX Contact */
if (!defined('ABSPATH')) exit;
get_header();
$A = get_template_directory_uri() . '/assets';
$px_hero = array('crumb'=>'Contact','kicker'=>'Get In Touch','title'=>'Let\'s Talk About Your <span class="accent-gold">Learning Journey</span>','sub'=>'Have a question about our programs, fees, or demo classes? Our team is ready to help you take the first step.');
include locate_template('inc-page-hero.php');
?>

<section class="section">
  <div class="section__head">
    <h2>Reach Us Your Way</h2>
    <p class="section__lead">Pick whatever is easiest for you. We respond quickly and answer every question honestly.</p>
  </div>
  <div class="contact-compact__actions">
    <a href="tel:+919845974310"><img src="<?php echo esc_url($A.'/phone.png'); ?>" alt="" /><span><small>Call Us</small><strong>+91 98459 74310</strong></span></a>
    <a href="mailto:contactus@pragyanx3e.com"><img src="<?php echo esc_url($A.'/mail.png'); ?>" alt="" /><span><small>Email Us</small><strong>contactus@pragyanx3e.com</strong></span></a>
    <a href="https://wa.me/919845974310" target="_blank" rel="noopener"><img src="<?php echo esc_url($A.'/wa.png'); ?>" alt="" /><span><small>WhatsApp</small><strong>Chat with us</strong></span></a>
    <a href="https://forms.gle/Fjg78p1fHWmMj3BV8" target="_blank" rel="noopener noreferrer"><span class="contact-compact__form-icon">📝</span><span><small>Enquiry Form</small><strong>Send an enquiry</strong></span></a>
  </div>
</section>

<section class="section section--alt">
  <div class="section__head">
    <h2>Why Families Choose to Talk to Us</h2>
  </div>
  <div class="features__grid">
    <div class="feature__box">
      <div class="feature__icon">⚡</div>
      <h4>Quick Response</h4>
      <p>We reply to calls, messages, and enquiries on the same day</p>
    </div>
    <div class="feature__box">
      <div class="feature__icon">🎓</div>
      <h4>Free Counselling</h4>
      <p>Honest guidance on the right program for your child</p>
    </div>
    <div class="feature__box">
      <div class="feature__icon">📅</div>
      <h4>Free Demo Class</h4>
      <p>Experience our teaching before you decide anything</p>
    </div>
    <div class="feature__box">
      <div class="feature__icon">🤝</div>
      <h4>No Pressure</h4>
      <p>Clear answers on fees and programs — your choice, always</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2>Book Your Free Demo Today</h2>
    <p class="section__lead">See how the PragyanX-3E learning system helps students explore foundations, evolve mastery, and excel in real careers. No cost, no commitment.</p>
  </div>
  <div style="text-align:center;margin-bottom:1.6rem">
    <a href="https://forms.gle/Fjg78p1fHWmMj3BV8" target="_blank" rel="noopener noreferrer" class="btn btn--primary">📅 Book Free Demo</a>
  </div>
  <iframe class="map-embed" title="PragyanX-3E location" loading="lazy" allowfullscreen src="https://www.google.com/maps?q=Bengaluru%2C%20India&output=embed"></iframe>
</section>

<?php get_footer(); ?>
