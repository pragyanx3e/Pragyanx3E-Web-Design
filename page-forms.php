<?php
/* Template Name: PX Forms */
if (!defined('ABSPATH')) exit;
get_header();
$px_hero = array(
  'crumb'  => 'Forms',
  'kicker' => 'Enquiry & Admission',
  'title'  => 'Choose the Right <span class="accent-gold">Form</span>',
  'sub'    => 'Open the required Google Form in a new tab, submit your details, and return here whenever you are ready.'
);
include locate_template('inc-page-hero.php');
?>

<section class="section forms-section">
  <div class="forms-tree">
    <div class="forms-tree__root">
      <span class="forms-tree__mark">PX</span>
      <div><strong>PragyanX-3E Forms</strong><small>Enquiry and admission desk</small></div>
    </div>

    <div class="form-tabs" role="tablist" aria-label="PragyanX forms">
      <button class="form-tab active" id="enquiryTab" type="button" role="tab" aria-selected="true" aria-controls="enquiryPanel" data-form-tab="enquiry">
        <span class="form-tab__icon">?</span>
        <span><strong>Enquiry</strong><small>Programs, fees and demo classes</small></span>
      </button>
      <button class="form-tab" id="admissionTab" type="button" role="tab" aria-selected="false" aria-controls="admissionPanel" data-form-tab="admission">
        <span class="form-tab__icon">A</span>
        <span><strong>Admission</strong><small>Begin student enrollment</small></span>
      </button>
    </div>

    <div class="form-panels">
      <article class="form-panel active" id="enquiryPanel" role="tabpanel" aria-labelledby="enquiryTab" data-form-panel="enquiry">
        <span class="form-panel__eyebrow">General Enquiry</span>
        <h3>Connect with the PragyanX-3E Team</h3>
        <p>Use this form for course information, schedules, fees, counselling, or booking a demo class.</p>
        <a class="btn btn--primary" href="https://forms.gle/Fjg78p1fHWmMj3BV8" target="_blank" rel="noopener noreferrer">Open Enquiry Form</a>
        <small>The Google Form will open in a new tab.</small>
      </article>

      <article class="form-panel" id="admissionPanel" role="tabpanel" aria-labelledby="admissionTab" data-form-panel="admission" hidden>
        <span class="form-panel__eyebrow">Student Admission</span>
        <h3>Start Your Admission</h3>
        <p>Use this form when you are ready to provide student details and begin the PragyanX-3E admission process.</p>
        <a class="btn btn--primary" href="https://forms.gle/VL8pQEUdeoRzUJLX7" target="_blank" rel="noopener noreferrer">Open Admission Form</a>
        <small>The Google Form will open in a new tab.</small>
      </article>
    </div>
  </div>
</section>

<?php get_footer(); ?>
