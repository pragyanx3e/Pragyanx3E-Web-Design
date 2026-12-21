<?php
/** Compact, page-specific guidance; informational content rather than new services. */
if (!defined('ABSPATH')) exit;
$px_guide_slug = is_front_page() ? 'home' : (is_home() ? 'blog' : (is_page() ? get_post_field('post_name', get_queried_object_id()) : ''));
$px_guides = array(
    'home' => array('Your learning pathway', array(
        array('Choose a stage', array(
            array('Explore · 8–10', 'Strengthen school concepts before moving to advanced subjects.'),
            array('Evolve · 11–12', 'Connect board preparation with your chosen entrance-exam goals.'),
            array('Excel · Careers', 'Choose coding, automation or AI skills that support your next project.'),
        )),
        array('Get started', array(
            array('Share your goals', 'Bring your current class, subjects and learning questions to an enquiry.'),
            array('Discuss the fit', 'Ask about the relevant stage, teaching approach and available demo options.'),
            array('Plan your next step', 'Use Forms for enquiry or admission, and Resources for study materials.'),
        )),
        array('Study rhythm', array(
            array('Understand', 'Explain a concept in your own words before attempting more questions.'),
            array('Practice', 'Mix familiar examples with a small number of challenging problems.'),
            array('Reflect', 'Record mistakes and revisit them during your next revision session.'),
        )),
    )),
    'about' => array('The thinking behind 3E', array(
        array('Our approach', array(
            array('Clarity first', 'Build understanding through explanation, examples and purposeful practice.'),
            array('Connected stages', 'Link school foundations, academic mastery and professional growth.'),
            array('Human guidance', 'Use mentoring and honest feedback to make the next step clearer.'),
        )),
        array('For families', array(
            array('Discuss goals', 'Share what the learner finds interesting and what currently feels difficult.'),
            array('Ask useful questions', 'Discuss learning methods, progress communication and suitable study habits.'),
            array('Review together', 'Talk about understanding and confidence alongside scores and completed work.'),
        )),
        array('Learning habits', array(
            array('Stay curious', 'Ask why an idea works and where it can be used.'),
            array('Build consistency', 'Use short, focused study sessions with a clear purpose.'),
            array('Make progress visible', 'Keep examples of improved work and questions that still need attention.'),
        )),
    )),
    'explore' => array('Build a stronger foundation', array(
        array('Subject focus', array(
            array('Maths & science', 'Connect formulas to examples, diagrams and everyday observations.'),
            array('English', 'Practice reading, vocabulary and clear written explanations.'),
            array('Reasoning', 'Look for patterns and explain each step of a solution.'),
        )),
        array('Practice plan', array(
            array('Start small', 'Choose one topic and identify the idea you need to understand.'),
            array('Try independently', 'Attempt a few questions before checking worked solutions.'),
            array('Review mistakes', 'Write down the reason for each error and try a similar example.'),
        )),
        array('Parent checklist', array(
            array('Before an enquiry', 'Note the current class, syllabus and subjects needing attention.'),
            array('During discussion', 'Ask about foundations, practice, feedback and progress communication.'),
            array('Between sessions', 'Encourage the learner to explain what they learned, without rushing.'),
        )),
    )),
    'evolve' => array('Turn preparation into a plan', array(
        array('Exam focus', array(
            array('Boards', 'Practice complete explanations, working steps and structured written answers.'),
            array('JEE & KCET', 'Connect concepts with problem selection, method and timed practice.'),
            array('NEET', 'Combine concept understanding, accurate recall and careful question reading.'),
        )),
        array('Revision cycle', array(
            array('Map your topics', 'Separate confident topics from those needing explanation or more practice.'),
            array('Mix practice', 'Revisit earlier topics while working on the current chapter.'),
            array('Keep an error log', 'Record conceptual, calculation and reading errors as separate items.'),
        )),
        array('Test review', array(
            array('Accuracy', 'Check why the correct method worked and where your approach changed.'),
            array('Time use', 'Identify questions that took too long and practice choosing an approach.'),
            array('Next action', 'Choose a small set of topics to revise before the next practice test.'),
        )),
    )),
    'excel' => array('Build skills through practical work', array(
        array('Skill pathways', array(
            array('Coding', 'Practice Python or Java through small, working programs.'),
            array('Automation', 'Break a repeatable task into steps before choosing tools.'),
            array('AI literacy', 'Write clear instructions and evaluate generated output against your goal.'),
        )),
        array('Project workflow', array(
            array('Define', 'Describe the user, the problem and the smallest useful outcome.'),
            array('Build & check', 'Create a working version and test normal and unexpected inputs.'),
            array('Explain', 'Document the approach, limitations and what you would improve next.'),
        )),
        array('Career preparation', array(
            array('Portfolio', 'Show working examples and explain your own contribution.'),
            array('Resume', 'Describe skills through concrete tasks and completed project work.'),
            array('Interview practice', 'Explain decisions, trade-offs and lessons learned from your projects.'),
        )),
    )),
    'ai-lab' => array('Use AI thoughtfully while learning', array(
        array('Prompt ideas', array(
            array('Understand', 'Try: Explain this concept simply, then ask me a checking question.'),
            array('Practice', 'Try: Give me three practice questions without showing the answers first.'),
            array('Review', 'Try: Help me find the mistake in my reasoning, with a hint first.'),
        )),
        array('Check the output', array(
            array('Compare sources', 'Check explanations against class notes and trusted course materials.'),
            array('Try it yourself', 'Solve the example independently before accepting an answer.'),
            array('Ask a teacher', 'Bring unclear or conflicting explanations back to a human mentor.'),
        )),
        array('Study responsibly', array(
            array('Protect details', 'Avoid sharing passwords, private records or another person’s information.'),
            array('Keep your own work', 'Use hints and feedback to improve understanding rather than copy answers.'),
            array('Choose your tool', 'These are study ideas; this page does not run an AI tutor or model.'),
        )),
    )),
    'resources' => array('Make the most of your study library', array(
        array('Find material', array(
            array('Choose your stream', 'Open the Explore, Evolve or Excel folder for your learning stage.'),
            array('Pick a purpose', 'Look for videos, notes, slides, assignments or practice questions.'),
            array('Keep track', 'Record which topic and material you want to revisit next.'),
        )),
        array('Study with it', array(
            array('Before practice', 'Read the concept notes and work through one example.'),
            array('During practice', 'Attempt questions before returning to the notes for help.'),
            array('After practice', 'Summarize the key idea and collect questions for your next discussion.'),
        )),
        array('Folder access', array(
            array('Check your account', 'Use the Google account approved for the shared folder, if required.'),
            array('Request access', 'Follow Google Drive’s access prompt or contact the team for guidance.'),
            array('Report a problem', 'Share the stream, material name and access message with the team.'),
        )),
    )),
    'forms' => array('Prepare before opening a form', array(
        array('Enquiry checklist', array(
            array('Learning stage', 'Have the learner’s current class or professional learning goal ready.'),
            array('Your questions', 'List the programs, subjects, demo or scheduling details you want to discuss.'),
            array('Contact details', 'Use accurate contact information in the fields requested by the form.'),
        )),
        array('Admission checklist', array(
            array('Confirm the fit', 'Discuss the intended program and any questions before starting admission.'),
            array('Read each field', 'Provide the details requested in the admission form and check them carefully.'),
            array('Review before submit', 'Confirm names and contact details before sending the form.'),
        )),
        array('After submission', array(
            array('Check confirmation', 'Read the confirmation message shown by Google Forms.'),
            array('Keep your notes', 'Save your program questions and any information you need to discuss.'),
            array('Need help?', 'Use Contact for a call, email or WhatsApp conversation with the team.'),
        )),
    )),
    'blog' => array('Navigate the knowledge hub', array(
        array('Read by stream', array(
            array('Explore', 'Look for foundation learning and school-level study guidance.'),
            array('Evolve', 'Look for academic preparation, revision and exam-focused learning ideas.'),
            array('Excel', 'Look for coding, AI, projects and professional learning topics.'),
        )),
        array('Use an article', array(
            array('Read with a goal', 'Choose a question you want the article to help you answer.'),
            array('Apply one idea', 'Turn a useful point into a small action in your next study session.'),
            array('Follow up', 'Bring remaining questions to your mentor or learning discussion.'),
        )),
        array('Notice board', array(
            array('Check the date', 'Read the publication date and the full notice before acting.'),
            array('Read the details', 'Look for the intended audience and any instructions in the notice.'),
            array('Clarify questions', 'Use Contact if an announcement needs further explanation.'),
        )),
    )),
    'contact' => array('Make your conversation more useful', array(
        array('What to discuss', array(
            array('Program fit', 'Share the learner’s stage, interests and areas needing support.'),
            array('Practical details', 'Ask the team about available timings, delivery format and current fees.'),
            array('Learning approach', 'Discuss practice, mentoring and how progress is communicated.'),
        )),
        array('Choose a channel', array(
            array('Call or WhatsApp', 'Use the contact links for a direct conversation with the team.'),
            array('Email', 'Include your learning stage and a clear list of questions.'),
            array('Enquiry form', 'Use the form to share the information requested for your enquiry.'),
        )),
        array('Demo preparation', array(
            array('Choose a topic', 'Bring a subject or concept you would like to understand better.'),
            array('Ask questions', 'Discuss how explanations, practice and feedback would support your goals.'),
            array('Reflect afterwards', 'Note what became clearer and what you still want to discuss.'),
        )),
    )),
);
if (!isset($px_guides[$px_guide_slug])) return;
$px_guide = $px_guides[$px_guide_slug];
$px_guide_prefix = 'px-guide-' . $px_guide_slug;
$px_encouragement = array(
    'home' => 'Learn with purpose. Grow with confidence.',
    'about' => 'Curiosity starts the journey. Consistency keeps it moving.',
    'explore' => 'Every question is a step forward. Keep exploring.',
    'evolve' => 'Progress grows with every focused practice session.',
    'excel' => 'Build something small. Learn something useful. Move forward.',
    'ai-lab' => 'Stay curious. Think critically. Make the learning your own.',
    'resources' => 'Turn one useful resource into one clear next step.',
    'forms' => 'Your next chapter starts with a conversation.',
    'blog' => 'A fresh idea can change the way you learn.',
    'contact' => 'Bring your questions. Let’s find your next step.',
);
?>
<p class="page-encouragement"><span aria-hidden="true">&#10022;</span><?php echo esc_html($px_encouragement[$px_guide_slug]); ?></p>
<div class="page-desk" data-info-tabs role="region" aria-label="<?php echo esc_attr($px_guide[0]); ?>">
  <div class="page-desk__heading"><span class="page-desk__dot" aria-hidden="true"></span><strong><?php echo esc_html($px_guide[0]); ?></strong></div>
  <div class="page-desk__tabs" role="tablist" aria-label="<?php echo esc_attr($px_guide[0]); ?>">
    <?php foreach ($px_guide[1] as $px_guide_index => $px_guide_tab): ?>
      <button type="button" role="tab" id="<?php echo esc_attr($px_guide_prefix . '-tab-' . $px_guide_index); ?>" aria-controls="<?php echo esc_attr($px_guide_prefix . '-panel-' . $px_guide_index); ?>" aria-selected="<?php echo $px_guide_index === 0 ? 'true' : 'false'; ?>" tabindex="<?php echo $px_guide_index === 0 ? '0' : '-1'; ?>" data-info-tab><?php echo esc_html($px_guide_tab[0]); ?></button>
    <?php endforeach; ?>
  </div>
  <?php foreach ($px_guide[1] as $px_guide_index => $px_guide_tab): ?>
    <div role="tabpanel" class="page-desk__panel" id="<?php echo esc_attr($px_guide_prefix . '-panel-' . $px_guide_index); ?>" aria-labelledby="<?php echo esc_attr($px_guide_prefix . '-tab-' . $px_guide_index); ?>" tabindex="0" data-info-panel<?php if ($px_guide_index !== 0) echo ' hidden'; ?>>
      <?php foreach ($px_guide_tab[1] as $px_guide_item): ?>
        <div class="page-desk__item"><strong><?php echo esc_html($px_guide_item[0]); ?></strong><p><?php echo esc_html($px_guide_item[1]); ?></p></div>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
</div>
