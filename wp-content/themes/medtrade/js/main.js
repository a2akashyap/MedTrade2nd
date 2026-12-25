/* ==========================================================================
   Medtrade — site behaviour (jQuery 3)
    1. Icons                 8. Contact form validation
    2. Header (state/hide)   9. Animated counters
    3. Mobile menu          10. Image fallback
    4. Split-word headings  11. Scroll progress + back to top
    5. Scroll reveal        12. Card spotlight + tilt
    6. Parallax             13. Solutions explorer
    7. Project filter       14. Page transitions, anchors, year
   ========================================================================== */
(function ($) {
  'use strict';

  var $win = $(window);
  var $body = $('body');
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var i18n = (window.medtradeData && window.medtradeData.i18n) || {};

  // .js class is set inline in each page's <head> to avoid a flash of hidden content

  /* 1. Icons — Lucide replaces <i data-lucide="name"> with inline SVG */
  if (window.lucide) { window.lucide.createIcons(); }

  /* Shared scroll loop — one rAF per frame for every scroll effect */
  var scrollHandlers = [];
  var ticking = false;
  function onScroll(fn) { scrollHandlers.push(fn); fn($win.scrollTop()); }
  $win.on('scroll', function () {
    if (ticking) { return; }
    ticking = true;
    requestAnimationFrame(function () {
      var y = $win.scrollTop();
      for (var i = 0; i < scrollHandlers.length; i++) { scrollHandlers[i](y); }
      ticking = false;
    });
  });

  /* 2. Header: transparent over hero → glass once scrolled; hides on scroll down */
  var $header = $('.site-header');
  var lastY = 0;
  onScroll(function (y) {
    $header.toggleClass('is-scrolled', y > 40);
    var goingDown = y > lastY && y > 400 && !$body.hasClass('menu-open');
    $header.toggleClass('is-hidden', goingDown);
    lastY = y;
  });
  $header.on('focusin', function () { $header.removeClass('is-hidden'); });

  /* 3. Mobile menu */
  var $toggle = $('.menu-toggle');
  function setMenu(open) {
    $body.toggleClass('menu-open', open);
    $toggle.attr({ 'aria-expanded': open, 'aria-label': open ? (i18n.closeMenu || 'Close menu') : (i18n.openMenu || 'Open menu') });
    $('#mobile-nav').attr('aria-hidden', !open).find('a').attr('tabindex', open ? null : -1);
  }
  setMenu(false);
  $toggle.on('click', function () { setMenu(!$body.hasClass('menu-open')); });
  $('#mobile-nav a').on('click', function () { setMenu(false); });
  $(document).on('keydown', function (e) { if (e.key === 'Escape' && $body.hasClass('menu-open')) { setMenu(false); $toggle.trigger('focus'); } });
  $win.on('resize', function () { if (window.innerWidth > 960 && $body.hasClass('menu-open')) { setMenu(false); } });

  /* 4. Split headings into words for a staggered rise (keeps inner tags like <em>) */
  $('.hero__title, .page-hero__title').each(function () {
    var i = 0;
    (function walk(node) {
      $(node).contents().each(function () {
        if (this.nodeType === 3) {
          var parts = this.textContent.split(/(\s+)/);
          var frag = document.createDocumentFragment();
          parts.forEach(function (p) {
            if (!p) { return; }
            if (/^\s+$/.test(p)) { frag.appendChild(document.createTextNode(p)); return; }
            var w = document.createElement('span'); w.className = 'w';
            var s = document.createElement('span'); s.textContent = p; s.style.setProperty('--i', i++);
            w.appendChild(s); frag.appendChild(w);
          });
          this.parentNode.replaceChild(frag, this);
        } else if (this.nodeType === 1) { walk(this); }
      });
    })(this);
    $(this).addClass('split-words').attr('aria-label', $(this).text().replace(/\s+/g, ' ').trim());
  });

  /* 5. Scroll reveal — .reveal (+ data-reveal="left|right|scale", data-delay="ms") */
  var $reveal = $('.reveal, .step');
  // After the entrance finishes, drop .reveal so hover transitions use their own timing
  function show($els) {
    $els.not('.is-visible').addClass('is-visible').each(function () {
      var el = this, d = parseInt($(el).data('delay'), 10) || 0;
      setTimeout(function () { $(el).removeClass('reveal'); }, d + 1600);
    });
  }
  $reveal.each(function () { var d = $(this).data('delay'); if (d) { this.style.setProperty('--delay', d + 'ms'); } });
  if (reduceMotion || !('IntersectionObserver' in window)) {
    $reveal.addClass('is-visible');
  } else {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) { show($(entry.target)); io.unobserve(entry.target); }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    var $inView = $reveal.filter(function () { return this.getBoundingClientRect().top < window.innerHeight; });
    // Two frames so the hidden state paints first and the entrance animates
    requestAnimationFrame(function () { requestAnimationFrame(function () { show($inView); }); });
    $reveal.not($inView).each(function () { io.observe(this); });
    setTimeout(function () { show($reveal.filter(function () { return this.getBoundingClientRect().top < window.innerHeight * 1.5; })); }, 1800);
  }

  /* 6. Parallax — data-parallax="0.25" */
  var $parallax = $('[data-parallax]');
  if ($parallax.length && !reduceMotion) {
    onScroll(function (y) {
      if (y > window.innerHeight * 1.4) { return; }
      $parallax.each(function () { this.style.transform = 'translate3d(0,' + (y * parseFloat($(this).data('parallax'))).toFixed(1) + 'px,0)'; });
    });
  }

  /* 7. Project filter (kept for future use) */
  $('.filters').on('click', '[data-filter]', function () {
    var f = $(this).data('filter');
    $(this).attr('aria-pressed', 'true').siblings().attr('aria-pressed', 'false');
    $('.project-list .project-card').each(function () { $(this).toggleClass('is-hidden', !(f === 'all' || $(this).data('category') === f)); });
  });

  /* 8. Contact form: validation, then AJAX submit to WordPress (falls back to a normal POST) */
  var mt = window.medtradeData || {};
  var t = mt.i18n || {};
  var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  function validateField($input) {
    var $field = $input.closest('.field');
    var val = $.trim($input.val());
    var ok = true;
    if ($input.prop('required')) { ok = $input.is(':checkbox') ? $input.is(':checked') : val !== ''; }
    if (ok && $input.attr('type') === 'email' && val) { ok = emailRe.test(val); }
    $field.toggleClass('has-error', !ok);
    $input.attr('aria-invalid', !ok);
    return ok;
  }
  $('.js-validate').each(function () {
    var $form = $(this);
    $form.on('blur change', 'input, select, textarea', function () { if ($(this).closest('.field').hasClass('has-error')) { validateField($(this)); } });
    var $alert = $form.find('.form-alert');
    var $label = $form.find('.js-submit-label');
    var labelText = $label.text();
    function showSent() {
      $form.closest('.form-card').addClass('is-sent').find('.form-success h2').attr('tabindex', -1).trigger('focus');
    }
    function showError(msg) {
      $alert.text(msg).prop('hidden', false);
      $alert[0].scrollIntoView({ block: 'center', behavior: reduceMotion ? 'auto' : 'smooth' });
    }
    $form.on('submit', function (e) {
      e.preventDefault();
      var valid = true;
      $form.find('[required]').each(function () { if (!validateField($(this))) { valid = false; } });
      if (!valid) { $form.find('.has-error').first().find('input, select, textarea').trigger('focus'); return; }
      if ($form.hasClass('is-sending')) { return; }

      // No AJAX endpoint (e.g. a static copy): submit the form normally.
      if (!mt.ajaxUrl) { this.submit(); return; }

      $alert.prop('hidden', true).text('');
      $form.addClass('is-sending');
      if (t.sending) { $label.text(t.sending); }
      $.ajax({ url: mt.ajaxUrl, type: 'POST', data: $form.serialize(), dataType: 'json' })
        .done(function (res) {
          if (res && res.success) { showSent(); return; }
          showError((res && res.data && res.data.message) || t.error);
        })
        .fail(function (xhr) {
          var data = xhr.responseJSON && xhr.responseJSON.data;
          if (data && data.fields) {
            $.each(data.fields, function (name) { $form.find('[name="' + name + '"]').closest('.field').addClass('has-error'); });
          }
          showError((data && data.message) || t.error);
        })
        .always(function () { $form.removeClass('is-sending'); $label.text(labelText); });
    });
  });
  $('.js-form-reset').on('click', function () {
    var $card = $(this).closest('.form-card');
    $card.removeClass('is-sent').find('form')[0].reset();
    $card.find('.form-alert').prop('hidden', true);
    // Drop ?enquiry=sent from the address after a no-JS submission
    if (window.history.replaceState && /[?&]enquiry=/.test(location.search)) {
      window.history.replaceState(null, '', location.pathname + location.hash);
    }
  });

  /* 9. Animated counters — only for verified figures: <span data-count="20000"> */
  var $counters = $('[data-count]');
  function runCounter(el) {
    var $el = $(el), end = parseInt($el.data('count'), 10);
    $({ n: 0 }).animate({ n: end }, { duration: 1800, easing: 'swing', step: function (now) { $el.text(Math.round(now).toLocaleString('en-US')); }, complete: function () { $el.text(end.toLocaleString('en-US')); } });
  }
  if ($counters.length && !reduceMotion && 'IntersectionObserver' in window) {
    var cio = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) { if (entry.isIntersecting) { runCounter(entry.target); cio.unobserve(entry.target); } });
    }, { threshold: 0.5 });
    $counters.each(function () { cio.observe(this); });
  }

  /* 10. Hide images that fail to load so the tinted frame shows instead */
  $('img').each(function () { if (this.complete && this.naturalWidth === 0) { $(this).addClass('is-broken'); } })
    .on('error', function () { $(this).addClass('is-broken'); });

  /* 11. Scroll progress bar + back-to-top button */
  var $progress = $('<div class="scroll-progress" aria-hidden="true"></div>').appendTo($body);
  var $toTop = $('<button class="to-top" type="button" aria-label="' + (i18n.backToTop || 'Back to top') + '"><i data-lucide="arrow-up" class="icon" aria-hidden="true"></i></button>').appendTo($body);
  if (window.lucide) { window.lucide.createIcons({ nodes: [$toTop[0]] }); }
  onScroll(function (y) {
    var max = document.documentElement.scrollHeight - window.innerHeight;
    $progress[0].style.transform = 'scaleX(' + (max > 0 ? y / max : 0).toFixed(4) + ')';
    $toTop.toggleClass('is-shown', y > window.innerHeight);
  });
  $toTop.on('click', function () { $('html, body').animate({ scrollTop: 0 }, reduceMotion ? 0 : 700); $('#main').attr('tabindex', -1); });

  /* 12. Card spotlight (cursor glow) + subtle 3D tilt — mouse/trackpad only */
  if (finePointer && !reduceMotion) {
    $('.service-card, .business, .partner-card, .cat-item, .vm-card').addClass('spotlight');
    $(document).on('mousemove', '.spotlight', function (e) {
      var r = this.getBoundingClientRect();
      this.style.setProperty('--mx', (e.clientX - r.left) + 'px');
      this.style.setProperty('--my', (e.clientY - r.top) + 'px');
    });
    $('.partner-card').on('mousemove', function (e) {
      var r = this.getBoundingClientRect();
      var rx = ((e.clientY - r.top) / r.height - 0.5) * -4;
      var ry = ((e.clientX - r.left) / r.width - 0.5) * 4;
      this.style.transform = 'perspective(900px) rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg) translateY(-4px)';
    }).on('mouseleave', function () { this.style.transform = ''; });
  }

  /* 13. Solutions explorer (home) — hover or click a tab to switch the panel */
  $('.explorer').each(function () {
    var $ex = $(this), $tabs = $ex.find('.explorer__tab'), hoverTimer;
    function activate(i) {
      $tabs.attr({ 'aria-selected': 'false', tabindex: -1 }).eq(i).attr({ 'aria-selected': 'true', tabindex: 0 });
      $ex.find('.explorer__img').removeClass('is-active').eq(i).addClass('is-active');
      $ex.find('.explorer__item').removeClass('is-active').attr('aria-hidden', 'true').eq(i).addClass('is-active').attr('aria-hidden', 'false');
      $ex.find('.explorer__item a').attr('tabindex', -1);
      $ex.find('.explorer__item').eq(i).find('a').removeAttr('tabindex');
    }
    $tabs.on('click', function () { activate($tabs.index(this)); });
    if (finePointer) {
      $tabs.on('mouseenter', function () { var t = this; clearTimeout(hoverTimer); hoverTimer = setTimeout(function () { activate($tabs.index(t)); }, 90); });
    }
    $tabs.on('keydown', function (e) {
      var i = $tabs.index(this), n = $tabs.length;
      if (e.key === 'ArrowDown' || e.key === 'ArrowRight') { i = (i + 1) % n; } else if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') { i = (i - 1 + n) % n; } else { return; }
      e.preventDefault(); activate(i); $tabs.eq(i).trigger('focus');
    });
    activate(0);
  });

  /* 14a. Smooth in-page anchors */
  $('a[href^="#"]').not('.skip-link').on('click', function (e) {
    var id = $(this).attr('href');
    if (id.length > 1 && $(id).length) {
      e.preventDefault();
      $('html, body').animate({ scrollTop: $(id).offset().top - $header.outerHeight() }, reduceMotion ? 0 : 700);
    }
  });

  /* 14b. Soft page transition for internal page links (not files, anchors, admin or downloads) */
  function isInternalPage(a) {
    if (!a.href || a.target === '_blank' || a.hasAttribute('download')) { return false; }
    if (a.protocol !== location.protocol || a.host !== location.host) { return false; }
    if (/\/wp-(admin|login|content|includes)\b|admin-ajax|\?|#|\.[a-z0-9]{2,5}$/i.test(a.pathname + a.search + (a.hash ? '#' : ''))) { return false; }
    return a.pathname !== location.pathname;
  }
  if (!reduceMotion) {
    $(document).on('click', 'a[href]', function (e) {
      var a = this;
      if (e.isDefaultPrevented() || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || !isInternalPage(a)) { return; }
      e.preventDefault();
      $body.addClass('is-leaving');
      setTimeout(function () { window.location.href = a.href; }, 200);
    });
    $win.on('pageshow', function () { $body.removeClass('is-leaving'); });
  }

  /* 15. Scrollspy — highlights the nav item for the section in view (one-page nav) */
  var $spyLinks = $('.nav__link[href^="#"], .mobile-nav__link[href^="#"]');
  if ($spyLinks.length && 'IntersectionObserver' in window) {
    var spy = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) { return; }
        var id = '#' + entry.target.id;
        $spyLinks.removeAttr('aria-current').filter('[href="' + id + '"]').attr('aria-current', 'true');
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    $spyLinks.each(function () { var t = document.getElementById($(this).attr('href').slice(1)); if (t) { spy.observe(t); } });
  }

  $('.js-year').text(new Date().getFullYear());
})(jQuery);
