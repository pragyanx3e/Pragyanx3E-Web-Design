<?php if (!defined('ABSPATH')) exit; ?>
  <footer class="footer">
    <div class="footer__glow footer__glow--orange"></div>
    <div class="footer__glow footer__glow--blue"></div>

    <div class="footer__grid">
      <section class="footer__panel footer__contact" aria-labelledby="footerContactTitle">
        <h2 class="footer__title" id="footerContactTitle">Contact Us</h2>
        <a class="footer__row" href="tel:+919845974310">
          <span class="footer__icon footer__icon--orange"><img src="<?php echo esc_url(pragyanx_asset('phone.png')); ?>" alt="" /></span>
          <span>+91 98459 74310</span>
        </a>
        <a class="footer__row" href="mailto:contactus@pragyanx3e.com">
          <span class="footer__icon footer__icon--orange"><img src="<?php echo esc_url(pragyanx_asset('mail.png')); ?>" alt="" /></span>
          <span>contactus@pragyanx3e.com</span>
        </a>
        <a class="footer__row" href="mailto:admin@pragyanx3e.com">
          <span class="footer__icon footer__icon--green"><img src="<?php echo esc_url(pragyanx_asset('mail.png')); ?>" alt="" /></span>
          <span>admin@pragyanx3e.com</span>
        </a>
      </section>

      <section class="footer__panel footer__social" aria-labelledby="footerSocialTitle">
        <h2 class="footer__title" id="footerSocialTitle">Follow Us</h2>
        <a class="footer__social-row" href="https://www.instagram.com/pragyanx3e/" target="_blank" rel="noopener">
          <img src="<?php echo esc_url(pragyanx_asset('ig.png')); ?>" alt="" /><span>Instagram</span><i></i><strong>@pragyanx3e</strong>
        </a>
        <a class="footer__social-row" href="https://www.facebook.com/PragyanX3E" target="_blank" rel="noopener">
          <img src="<?php echo esc_url(pragyanx_asset('fb.png')); ?>" alt="" /><span>Facebook</span><i></i><strong>PragyanX3E</strong>
        </a>
        <a class="footer__social-row" href="https://www.youtube.com/@pragyanx3e" target="_blank" rel="noopener">
          <img src="<?php echo esc_url(pragyanx_asset('yt.png')); ?>" alt="" /><span>YouTube</span><i></i><strong>@pragyanx3e</strong>
        </a>
      </section>

      <section class="footer__panel footer__connect" aria-labelledby="footerConnectTitle">
        <h2 class="footer__title" id="footerConnectTitle">Stay Connected</h2>
        <a class="footer__social-row" href="https://www.linkedin.com/company/pragyanx-3e/" target="_blank" rel="noopener">
          <span class="footer__social-icon footer__social-icon--linkedin">in</span><span>LinkedIn</span><i></i><strong>PragyanX-3E</strong>
        </a>
        <a class="footer__social-row" href="https://wa.me/919845974310" target="_blank" rel="noopener">
          <img src="<?php echo esc_url(pragyanx_asset('wa.png')); ?>" alt="" /><span>WhatsApp</span><i></i><strong>PragyanX-3E</strong>
        </a>
        <a class="footer__social-row" href="https://t.me/pragyanx3e" target="_blank" rel="noopener">
          <img src="<?php echo esc_url(pragyanx_asset('tg.png')); ?>" alt="" /><span>Telegram</span><i></i><strong>PragyanX-3E</strong>
        </a>
      </section>

      <section class="footer__panel footer__qr" aria-labelledby="footerVisitTitle">
        <h2 class="footer__title" id="footerVisitTitle">Visit &amp; Demo</h2>
        <a class="footer__row" href="https://pragyanx3e.com" target="_blank" rel="noopener">
          <span class="footer__icon footer__icon--blue"><img src="<?php echo esc_url(pragyanx_asset('web.png')); ?>" alt="" /></span>
          <span>www.pragyanx3e.com</span>
        </a>
        <div class="footer__qr-media">
        <div class="footer__qr-frame">
          <img src="<?php echo esc_url(pragyanx_asset('qr.png')); ?>" alt="QR code to connect with PragyanX-3E" />
        </div>
        <div class="footer__qr-copy">
        <h2 id="footerQrTitle">
          <span>Your Journey,</span>
          <strong>Our Engineering,</strong>
          <b>Your Success.</b>
        </h2>
        <a class="footer__demo" href="https://forms.gle/Fjg78p1fHWmMj3BV8" target="_blank" rel="noopener noreferrer">Book a Free Demo</a>
        </div>
        </div>
      </section>
    </div>

    <div class="footer__bottom">
      <span>&copy; <span id="year"></span> PragyanX-3E. All rights reserved.</span>
    </div>
  </footer>

  <div class="fab-stack">
    <a class="fab-demo" href="https://forms.gle/Fjg78p1fHWmMj3BV8" target="_blank" rel="noopener noreferrer" aria-label="Open Free Demo Form" title="Free Demo">
      <img class="floating-action-icon" src="<?php echo esc_url(pragyanx_asset('demo-launch.svg')); ?>" alt="" aria-hidden="true" width="32" height="32" />
      <span class="floating-glyph" aria-hidden="true">&#9733;</span>
    </a>
    <div class="brand-bot" id="brandBot">
      <button class="brand-bot__toggle" id="brandBotToggle" type="button" aria-expanded="false" aria-controls="brandBotPanel" aria-label="Open PX Bot" title="PX Bot">
        <img class="floating-action-icon" src="<?php echo esc_url(pragyanx_asset('px-assistant.svg')); ?>" alt="" aria-hidden="true" width="32" height="32" />
        <span class="floating-glyph" aria-hidden="true">&#128172;</span>
      </button>
      <div class="brand-bot__panel" id="brandBotPanel" hidden>
        <div class="brand-bot__head">
          <div class="brand-bot__head-content">
            <strong>PragyanX Assistant</strong>
            <span>Quick help for visitors, parents, and students</span>
          </div>
          <button class="brand-bot__close" id="brandBotClose" type="button" aria-label="Close bot panel" title="Close">
            <span aria-hidden="true">✕</span>
          </button>
        </div>
        <div class="brand-bot__body" id="brandBotBody">
          <div class="brand-bot__msg brand-bot__msg--bot">Hi! I'm the PragyanX-3E assistant. Ask me about our 3E learning system — Explore, Evolve, Excel — plus the AI Lab, resources, demo booking, and more.</div>
        </div>
        <div class="brand-bot__actions">
          <button type="button" data-bot-reply="about">About</button>
          <button type="button" data-bot-reply="programs">Programs</button>
          <button type="button" data-bot-reply="explore">Explore</button>
          <button type="button" data-bot-reply="evolve">Evolve</button>
          <button type="button" data-bot-reply="excel">Excel</button>
          <button type="button" data-bot-reply="demo">Free Demo</button>
          <button type="button" data-bot-reply="resources">Resources</button>
          <button type="button" data-bot-reply="forms">Forms</button>
          <button type="button" data-bot-reply="ai-lab">AI Lab</button>
          <button type="button" data-bot-reply="blog">Blog</button>
          <button type="button" data-bot-reply="contact">Contact</button>
        </div>
      </div>
    </div>
  </div>

  <?php wp_footer(); ?>
</body>
</html>
