// ============================================================
// PragyanX-3E (WordPress) — interactions
// Nav, side-nav and footer are rendered by PHP templates.
// This file only handles behavior.
// ============================================================
(function () {
  'use strict';

  var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var audioCtx = null;

  function playUiClick(tone) {
    if (reducedMotion || !window.AudioContext && !window.webkitAudioContext) return;
    try {
      if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
      if (audioCtx.state === 'suspended') audioCtx.resume();
      var now = audioCtx.currentTime;
      var osc = audioCtx.createOscillator();
      var gain = audioCtx.createGain();
      osc.type = 'sine';
      osc.frequency.setValueAtTime(tone || 540, now);
      osc.frequency.exponentialRampToValueAtTime((tone || 540) * 1.16, now + 0.05);
      gain.gain.setValueAtTime(0.0001, now);
      gain.gain.exponentialRampToValueAtTime(0.018, now + 0.01);
      gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.09);
      osc.connect(gain);
      gain.connect(audioCtx.destination);
      osc.start(now);
      osc.stop(now + 0.1);
    } catch (e) {}
  }

  // ---------- Desktop side-nav expand / collapse ----------
  var sidenav = document.getElementById('sidenav');
  var expandBtn = document.getElementById('sidenavExpand');
  var pinBtn = document.getElementById('sidenavPin');
  if (sidenav && expandBtn && pinBtn) {
    function setSidenav(expanded) {
      sidenav.classList.toggle('expanded', expanded);
      document.body.classList.toggle('sidenav-expanded', expanded);
      expandBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
      try { localStorage.setItem('pxSidenavExpanded', expanded ? '1' : '0'); } catch (e) {}
    }
    var savedExpanded = false;
    try { savedExpanded = localStorage.getItem('pxSidenavExpanded') === '1'; } catch (e) {}
    setSidenav(savedExpanded);
    expandBtn.addEventListener('click', function () { setSidenav(true); });
    pinBtn.addEventListener('click', function () { setSidenav(false); });
  }

  // ---------- Year ----------
  var yearEl = document.getElementById('year');
  if (yearEl) yearEl.textContent = new Date().getFullYear();

  // ---------- Navbar scroll + mobile ----------
  var nav = document.getElementById('nav');
  if (nav) {
    window.addEventListener('scroll', function () {
      if (window.scrollY > 30) nav.classList.add('scrolled');
      else nav.classList.remove('scrolled');
    });
  }
  var toggle = document.getElementById('navToggle');
  var links = document.getElementById('navLinks');
  if (toggle && links) {
    function setMenu(open) {
      var wasOpen = links.classList.contains('open');
      links.classList.toggle('open', open);
      toggle.classList.toggle('open', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
      document.body.classList.toggle('menu-open', open);
      if (open) {
        var firstLink = links.querySelector('a');
        if (firstLink) requestAnimationFrame(function () {
          if (links.classList.contains('open')) firstLink.focus();
        });
      } else if (wasOpen && links.contains(document.activeElement)) {
        toggle.focus();
      }
    }
    toggle.addEventListener('click', function () { setMenu(!links.classList.contains('open')); });
    links.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () { setMenu(false); });
    });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') setMenu(false);
      if (event.key !== 'Tab' || !links.classList.contains('open')) return;
      var menuLinks = links.querySelectorAll('a');
      var firstLink = menuLinks[0];
      var lastLink = menuLinks[menuLinks.length - 1];
      if (event.shiftKey && document.activeElement === firstLink) {
        event.preventDefault();
        toggle.focus();
      } else if (!event.shiftKey && document.activeElement === toggle) {
        event.preventDefault();
        if (firstLink) firstLink.focus();
      } else if (event.shiftKey && document.activeElement === toggle) {
        event.preventDefault();
        if (lastLink) lastLink.focus();
      } else if (!event.shiftKey && document.activeElement === lastLink) {
        event.preventDefault();
        toggle.focus();
      }
    });
    document.addEventListener('click', function (event) {
      if (links.classList.contains('open') && !links.contains(event.target) && !toggle.contains(event.target)) setMenu(false);
    });
    if (window.matchMedia) {
      var drawerViewport = window.matchMedia('(max-width: 1399px)');
      function syncMenuViewport(event) { if (!event.matches) setMenu(false); }
      if (drawerViewport.addEventListener) drawerViewport.addEventListener('change', syncMenuViewport);
      else if (drawerViewport.addListener) drawerViewport.addListener(syncMenuViewport);
    }
  }

  // ---------- Soft UI click sound ----------
  document.addEventListener('pointerdown', function (event) {
    var target = event.target.closest('a, button, [role="tab"]');
    if (!target) return;
    var tone = target.classList.contains('brand-bot__toggle') ? 620 :
      target.classList.contains('fab-demo') ? 700 :
      target.classList.contains('fab-wa') ? 480 : 560;
    playUiClick(tone);
  }, { passive: true });

  // ---------- Hero particles ----------
  var p = document.getElementById('particles');
  if (p && !reducedMotion) {
    var colors = ['#52a8f0', '#FF7A00', '#FFC84A', '#0B5FFF'];
    for (var i = 0; i < 40; i++) {
      var s = document.createElement('span');
      var size = Math.random() * 6 + 2;
      s.style.width = s.style.height = size + 'px';
      s.style.left = Math.random() * 100 + '%';
      s.style.top = Math.random() * 100 + '%';
      s.style.background = colors[Math.floor(Math.random() * colors.length)];
      s.style.animationDuration = (Math.random() * 6 + 4) + 's';
      s.style.animationDelay = (Math.random() * 5) + 's';
      p.appendChild(s);
    }
  }

  // Decorative brand-color dots stay at the banner edges, clear of the artwork text.
  document.querySelectorAll('.hero-banner').forEach(function (banner) {
    var orbits = document.createElement('div');
    orbits.className = 'banner-orbits';
    orbits.setAttribute('aria-hidden', 'true');
    var dots = [
      ['6%', '9%', '#65baff'], ['24%', '17%', '#ffc955'], ['42%', '6%', '#ff943b'],
      ['62%', '14%', '#65baff'], ['81%', '7%', '#ffc955'], ['94%', '18%', '#ff943b'],
      ['3%', '37%', '#ffc955'], ['97%', '49%', '#65baff'], ['3%', '68%', '#ff943b'],
      ['97%', '75%', '#ffc955'], ['8%', '88%', '#65baff'], ['23%', '95%', '#ff943b'],
      ['38%', '86%', '#ffc955'], ['53%', '94%', '#65baff'], ['68%', '87%', '#ff943b'],
      ['82%', '95%', '#ffc955'], ['94%', '87%', '#65baff'], ['51%', '19%', '#ff943b'],
      ['17%', '6%', '#ffc955'], ['74%', '19%', '#65baff']
    ];
    dots.forEach(function (settings, index) {
      var dot = document.createElement('span');
      dot.style.setProperty('--dot-x', settings[0]);
      dot.style.setProperty('--dot-y', settings[1]);
      dot.style.setProperty('--dot-color', settings[2]);
      dot.style.setProperty('--dot-size', (2 + index % 3) + 'px');
      dot.style.setProperty('--dot-speed', (8 + index % 7 * 1.4) + 's');
      dot.style.setProperty('--dot-delay', (-index * 1.7) + 's');
      orbits.appendChild(dot);
    });
    banner.appendChild(orbits);
  });

  // ---------- Reveal on scroll ----------
  var revealEls = [];
  document.querySelectorAll('.section__head, .about__card, .program, .ailab, .portal__card, .story, .contact__info, .contact__form, .why-card, .lab-tile, .feature-box, .ai-tool, .post, .dash-card, .counters, .cta-strip, .forms-tree')
    .forEach(function (el) { el.classList.add('reveal'); revealEls.push(el); });
  if ('IntersectionObserver' in window && !reducedMotion) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
      });
    }, { threshold: 0.12 });
    revealEls.forEach(function (el) { io.observe(el); });
  } else { revealEls.forEach(function (el) { el.classList.add('in'); }); }

  // ---------- Animated counters ----------
  var counters = document.querySelectorAll('.counter__num[data-target]');
  if (counters.length && 'IntersectionObserver' in window && !reducedMotion) {
    var cio = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (!e.isIntersecting) return;
        var el = e.target, target = +el.getAttribute('data-target'),
            suffix = el.getAttribute('data-suffix') || '', start = 0,
            dur = 1600, t0 = null;
        function step(ts) {
          if (!t0) t0 = ts;
          var prog = Math.min((ts - t0) / dur, 1);
          el.textContent = Math.floor(start + (target - start) * prog).toLocaleString() + suffix;
          if (prog < 1) requestAnimationFrame(step);
          else el.textContent = target.toLocaleString() + suffix;
        }
        requestAnimationFrame(step);
        cio.unobserve(el);
      });
    }, { threshold: 0.4 });
    counters.forEach(function (el) { cio.observe(el); });
  }

  // ---------- Blog filters ----------
  var filters = document.querySelectorAll('.blog__filter');
  if (filters.length) {
    filters.forEach(function (btn) {
      btn.addEventListener('click', function () {
        filters.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        var cat = btn.getAttribute('data-cat');
        document.querySelectorAll('.post').forEach(function (post) {
          var show = cat === 'all' || post.getAttribute('data-cat') === cat;
          post.style.display = show ? '' : 'none';
        });
      });
    });
  }

  // ---------- Portal dashboard filters ----------
  var dashFilters = document.querySelectorAll('[data-dashboard-filter]');
  var dashPanels = document.querySelectorAll('[data-dashboard-panel]');
  if (dashFilters.length && dashPanels.length) {
    dashFilters.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var filter = btn.getAttribute('data-dashboard-filter');
        dashFilters.forEach(function (item) {
          var active = item === btn;
          item.classList.toggle('active', active);
          item.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
        dashPanels.forEach(function (panel) {
          panel.hidden = filter !== 'all' && panel.getAttribute('data-dashboard-panel') !== filter;
        });
      });
    });
    dashFilters.forEach(function (item, index) {
      item.setAttribute('aria-pressed', index === 0 ? 'true' : 'false');
    });
  }

  // ---------- Contact form submit state ----------
  var contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', function () {
      var submit = contactForm.querySelector('[type="submit"]');
      if (!submit || !contactForm.checkValidity()) return;
      submit.disabled = true;
      submit.textContent = 'Sending...';
    });
  }

  // ---------- Forms tabs ----------
  var formTabs = document.querySelectorAll('[data-form-tab]');
  var formPanels = document.querySelectorAll('[data-form-panel]');
  if (formTabs.length && formPanels.length) {
    formTabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var selected = tab.getAttribute('data-form-tab');
        formTabs.forEach(function (item) {
          var active = item === tab;
          item.classList.toggle('active', active);
          item.setAttribute('aria-selected', active ? 'true' : 'false');
          item.setAttribute('tabindex', active ? '0' : '-1');
        });
        formPanels.forEach(function (panel) {
          var active = panel.getAttribute('data-form-panel') === selected;
          panel.classList.toggle('active', active);
          panel.hidden = !active;
        });
      });
      tab.setAttribute('tabindex', tab.getAttribute('aria-selected') === 'true' ? '0' : '-1');
      tab.addEventListener('keydown', function (event) {
        var index = Array.prototype.indexOf.call(formTabs, tab);
        if (event.key === 'ArrowRight' || event.key === 'ArrowDown') index = (index + 1) % formTabs.length;
        else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') index = (index + formTabs.length - 1) % formTabs.length;
        else if (event.key === 'Home') index = 0;
        else if (event.key === 'End') index = formTabs.length - 1;
        else return;
        event.preventDefault();
        formTabs[index].click();
        formTabs[index].focus();
      });
    });
  }

  // ---------- Page-specific information tabs (scoped to each guide) ----------
  document.querySelectorAll('[data-info-tabs]').forEach(function (group) {
    var tabs = group.querySelectorAll('[data-info-tab]');
    var panels = group.querySelectorAll('[data-info-panel]');
    function selectInfoTab(index) {
      tabs.forEach(function (tab, tabIndex) {
        var active = tabIndex === index;
        tab.setAttribute('aria-selected', active ? 'true' : 'false');
        tab.setAttribute('tabindex', active ? '0' : '-1');
      });
      panels.forEach(function (panel, panelIndex) { panel.hidden = panelIndex !== index; });
    }
    tabs.forEach(function (tab, index) {
      tab.addEventListener('click', function () { selectInfoTab(index); });
      tab.addEventListener('keydown', function (event) {
        var next = index;
        if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
        else if (event.key === 'ArrowLeft') next = (index + tabs.length - 1) % tabs.length;
        else if (event.key === 'Home') next = 0;
        else if (event.key === 'End') next = tabs.length - 1;
        else return;
        event.preventDefault();
        selectInfoTab(next);
        tabs[next].focus();
      });
    });
  });

  // ---------- About tabs ----------
  var aboutTabs = document.querySelectorAll('[data-about-tab]');
  var aboutPanels = document.querySelectorAll('[data-about-panel]');
  if (aboutTabs.length && aboutPanels.length) {
    aboutTabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var selected = tab.getAttribute('data-about-tab');
        aboutTabs.forEach(function (item) {
          var active = item === tab;
          item.classList.toggle('active', active);
          item.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        aboutPanels.forEach(function (panel) {
          panel.hidden = panel.getAttribute('data-about-panel') !== selected;
        });
      });
    });
  }

  // ---------- Brand bot ----------
  var bot = document.getElementById('brandBot');
  var botToggle = document.getElementById('brandBotToggle');
  var botPanel = document.getElementById('brandBotPanel');
  var botClose = document.getElementById('brandBotClose');
  var botBody = document.getElementById('brandBotBody');
  var botReplies = {
    about: 'PragyanX-3E is a complete learning system built on three connected stages — Explore, Evolve, and Excel. We blend ancient learning values with modern teaching and future-ready AI to guide students from school foundations all the way to real careers. Our focus is clear concepts, personal mentoring, honest parent communication, and steady progress.',
    programs: 'Our 3E framework has three stages. EXPLORE (Classes 8-10) builds strong foundations in Maths, Science, English and Reasoning. EVOLVE (Classes 11-12) prepares students for Boards and competitive exams like JEE, NEET and KCET. EXCEL (Engineering & Professionals) develops coding, AI and career skills. The AI Lab supports all stages with 24x7 smart study tools.',
    explore: 'EXPLORE is our foundation stage for Classes 8-10. It builds concept clarity, curiosity, and disciplined study habits through activity-based learning, an Olympiad track, regular tests, and transparent parent reports — the strong base that makes everything later easier.',
    evolve: 'EVOLVE is for Classes 11-12. It focuses on academic excellence for Boards, JEE, NEET, and KCET with deep concept mastery, advanced problem solving, full-length test series, performance analytics, and mentoring from experienced subject teachers.',
    excel: 'EXCEL is our professional growth stage for engineering students and working professionals. It covers coding (Python, Java, automation), AI and prompt engineering, and career skills like resume building, interview prep, real projects, and internships.',
    demo: 'Booking a Free Demo is easy — use the Join Free Demo button or the Contact page. You will get a counselling call, details about the right stage for you, and a trial class so you can experience our teaching before deciding.',
    resources: 'The Resources section gives students access to class videos, notes, PPT slides, assignments, practice questions, and revision material, organised by stream so learning continues beyond the classroom.',
    forms: 'Forms includes separate Enquiry and Admission links. They open in a new tab and submit through a simple online form, making it easy for parents and students to reach out or enrol.',
    'ai-lab': 'The AI Learning Lab is your personal AI campus, available 24x7. It offers an AI tutor for instant doubts, a quiz generator, smart notes, a study planner, a coding assistant, and instant feedback — personalised to each learner.',
    blog: 'The Blog shares study tips, learning strategies, subject guides, and important updates and announcements to help students and parents stay informed all year.',
    contact: 'You can reach us through a direct call, WhatsApp, email, the Contact page, or the Free Demo form. We respond quickly to help with programs, fees, schedules, and admissions.'
  };
  if (bot && botToggle && botPanel && botBody) {
    function closeBot() {
      botToggle.setAttribute('aria-expanded', 'false');
      botPanel.hidden = true;
      if (botPanel.contains(document.activeElement)) botToggle.focus();
    }
    botToggle.addEventListener('click', function () {
      var expanded = botToggle.getAttribute('aria-expanded') === 'true';
      botToggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
      botPanel.hidden = expanded;
    });
    if (botClose) {
      botClose.addEventListener('click', closeBot);
    }
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !botPanel.hidden) {
        closeBot();
        botToggle.focus();
      }
    });
    bot.querySelectorAll('[data-bot-reply]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var key = btn.getAttribute('data-bot-reply');
        if (!botReplies[key]) return;
        var userMsg = document.createElement('div');
        userMsg.className = 'brand-bot__msg brand-bot__msg--user';
        userMsg.textContent = btn.textContent;
        botBody.appendChild(userMsg);

        var botMsg = document.createElement('div');
        botMsg.className = 'brand-bot__msg brand-bot__msg--bot';
        botMsg.textContent = botReplies[key];
        botBody.appendChild(botMsg);
        botBody.scrollTop = botBody.scrollHeight;
      });
    });
  }
  // Lift floating actions clear of the footer while keeping the assistant below the header.
  var floatingActions = document.querySelector('.fab-stack');
  var pageFooter = document.querySelector('.footer');
  if (floatingActions && pageFooter) {
    var floatingFrame = false;
    function syncFloatingActions() {
      floatingFrame = false;
      var viewportHeight = window.innerHeight;
      var footerOverlap = Math.max(0, viewportHeight - pageFooter.getBoundingClientRect().top);
      var requiredHeight = floatingActions.getBoundingClientRect().height;
      if (botPanel && !botPanel.hidden) requiredHeight = Math.max(requiredHeight, botPanel.getBoundingClientRect().height + 64);
      var headerHeight = nav ? nav.getBoundingClientRect().height : 0;
      var maxClearance = Math.max(16, viewportHeight - headerHeight - requiredHeight - 12);
      var clearance = Math.min(maxClearance, footerOverlap > 0 ? footerOverlap + 12 : 16);
      floatingActions.style.setProperty('--footer-clearance', Math.round(clearance) + 'px');
    }
    function queueFloatingActions() {
      if (floatingFrame) return;
      floatingFrame = true;
      requestAnimationFrame(syncFloatingActions);
    }
    window.addEventListener('scroll', queueFloatingActions, { passive: true });
    window.addEventListener('resize', queueFloatingActions);
    document.addEventListener('click', function (event) {
      if (bot && bot.contains(event.target)) queueFloatingActions();
    });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') queueFloatingActions();
    });
    if ('ResizeObserver' in window) {
      var footerResize = new ResizeObserver(queueFloatingActions);
      footerResize.observe(pageFooter);
    }
    queueFloatingActions();
  }
})();
