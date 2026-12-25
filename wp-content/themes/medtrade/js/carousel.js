/* ==========================================================================
   Solutions carousel (jQuery)
   Markup: .sc[data-autoplay="ms"] > .sc__info (.sc__text × n, controls) + .sc__viewport > .sc__track > .sc__slide × n
   Autoplay pauses on hover, focus, when off-screen, when the tab is hidden, or via the pause button.
   ========================================================================== */
(function ($) {
  'use strict';
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var pad = function (n) { return (n < 10 ? '0' : '') + n; };

  $('.sc').each(function () {
    var $sc = $(this);
    var $viewport = $sc.find('.sc__viewport');
    var $track = $sc.find('.sc__track');
    var $slides = $track.children('.sc__slide');
    var $texts = $sc.find('.sc__text');
    var $dots = $sc.find('.sc__dot');
    var $current = $sc.find('.sc__current');
    var $bar = $sc.find('.sc__progress span');
    var $live = $sc.find('.sc__texts');
    var n = $slides.length;
    var index = 0;
    var duration = parseInt($sc.data('autoplay'), 10) || 6000;
    var stopped = reduceMotion;        // user pressed pause (or reduced motion)
    var hovered = false, focused = false, inView = false;
    var timer = null, startedAt = 0, remaining = duration;

    $sc[0].style.setProperty('--sc-dur', duration + 'ms');
    $sc.toggleClass('is-stopped', stopped);

    function offsetFor(i) { return -$slides[i].offsetLeft; }

    function render(user) {
      $track[0].style.transform = 'translate3d(' + offsetFor(index) + 'px,0,0)';
      $slides.removeClass('is-active').attr('aria-hidden', 'true').eq(index).addClass('is-active').attr('aria-hidden', 'false');
      $texts.removeClass('is-active').eq(index).addClass('is-active');
      $dots.removeAttr('aria-current').eq(index).attr('aria-current', 'true');
      $current.text(pad(index + 1)).removeClass('is-flip');
      void $current[0].offsetWidth;
      $current.addClass('is-flip');
      $live.attr('aria-live', user ? 'polite' : 'off');
    }

    function go(i, user) {
      index = (i + n) % n;
      render(user);
      resetTimer();
    }

    /* Autoplay with pause/resume that keeps the remaining time in sync with the progress bar */
    function shouldPlay() { return !stopped && !hovered && !focused && inView && !document.hidden; }
    function resetTimer() {
      clearTimeout(timer);
      remaining = duration;
      $bar.css('animation', 'none');
      void $bar[0].offsetWidth;
      $bar.css('animation', '');
      $sc.removeClass('is-playing is-paused');
      update();
    }
    function update() {
      if (shouldPlay()) {
        if (!$sc.hasClass('is-playing') || $sc.hasClass('is-paused')) {
          $sc.addClass('is-playing').removeClass('is-paused');
          startedAt = Date.now();
          clearTimeout(timer);
          timer = setTimeout(function () { go(index + 1, false); }, remaining);
        }
      } else if ($sc.hasClass('is-playing') && !$sc.hasClass('is-paused')) {
        clearTimeout(timer);
        remaining = Math.max(0, remaining - (Date.now() - startedAt));
        $sc.addClass('is-paused');
      }
    }

    /* Controls */
    $sc.find('.sc__btn--prev').on('click', function () { go(index - 1, true); });
    $sc.find('.sc__btn--next').on('click', function () { go(index + 1, true); });
    $dots.on('click', function () { go($dots.index(this), true); });
    $slides.on('click', function () { var i = $slides.index(this); if (i !== index && !dragMoved) { go(i, true); } });
    $sc.find('.sc__btn--toggle').on('click', function () {
      stopped = !stopped;
      $sc.toggleClass('is-stopped', stopped);
      $(this).attr('aria-label', stopped ? 'Play slideshow' : 'Pause slideshow');
      if (stopped) { clearTimeout(timer); $sc.removeClass('is-playing is-paused'); } else { resetTimer(); }
    });
    $sc.on('keydown', function (e) {
      if (e.key === 'ArrowRight') { e.preventDefault(); go(index + 1, true); }
      if (e.key === 'ArrowLeft') { e.preventDefault(); go(index - 1, true); }
    });

    /* Pause on hover / focus / off-screen / hidden tab */
    $sc.on('mouseenter', function () { hovered = true; update(); }).on('mouseleave', function () { hovered = false; update(); });
    $sc.on('focusin', function () { focused = true; update(); }).on('focusout', function (e) { if (!$sc[0].contains(e.relatedTarget)) { focused = false; update(); } });
    $(document).on('visibilitychange', update);
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) { inView = entries[0].isIntersecting; update(); }, { threshold: 0.35 }).observe($sc[0]);
    } else { inView = true; }

    /* Swipe / drag (pointer events) */
    var startX = 0, dx = 0, dragging = false, dragMoved = false;
    $viewport.on('pointerdown', function (e) {
      if (e.pointerType === 'mouse' && e.button !== 0) { return; }
      dragging = true; dragMoved = false; startX = e.clientX; dx = 0;
    });
    $(window).on('pointermove', function (e) {
      if (!dragging) { return; }
      dx = e.clientX - startX;
      if (Math.abs(dx) > 6) { dragMoved = true; $viewport.addClass('is-dragging'); }
      if (dragMoved) { $track[0].style.transform = 'translate3d(' + (offsetFor(index) + dx * 0.9) + 'px,0,0)'; }
    }).on('pointerup pointercancel', function () {
      if (!dragging) { return; }
      dragging = false;
      $viewport.removeClass('is-dragging');
      if (dx < -60) { go(index + 1, true); } else if (dx > 60) { go(index - 1, true); } else { render(false); }
      setTimeout(function () { dragMoved = false; }, 0);
    });

    /* Keep alignment on resize */
    var rt;
    $(window).on('resize', function () { clearTimeout(rt); rt = setTimeout(function () { $track[0].style.transform = 'translate3d(' + offsetFor(index) + 'px,0,0)'; }, 100); });

    render(false);
    resetTimer();
  });
})(jQuery);
