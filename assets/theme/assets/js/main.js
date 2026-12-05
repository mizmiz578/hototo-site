/**
 * hototo theme — main JS
 * v2.3.2 - Adds: scroll progress bar, table row reveal, image lazy reveal, smooth scroll
 */
(function () {
  'use strict';

  // ============================================================
  // 1. Reveal animations on scroll (.reveal elements)
  // ============================================================
  if ( 'IntersectionObserver' in window ) {
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry, i) {
        if ( entry.isIntersecting ) {
          setTimeout(function () {
            entry.target.classList.add('in');
          }, i * 60);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });

    document.querySelectorAll('.reveal').forEach(function (el) {
      observer.observe(el);
    });
  } else {
    // フォールバック: IntersectionObserver未対応のブラウザでは即時表示
    document.querySelectorAll('.reveal').forEach(function (el) {
      el.classList.add('in');
    });
  }

  // ============================================================
  // 2. Scroll progress bar (top of page)
  // ============================================================
  var progressBar = document.createElement('div');
  progressBar.className = 'scroll-progress';
  document.body.prepend(progressBar);

  function updateProgress() {
    var html = document.documentElement;
    var scrollTop = html.scrollTop || document.body.scrollTop;
    var scrollHeight = (html.scrollHeight || document.body.scrollHeight) - html.clientHeight;
    var pct = scrollHeight > 0 ? (scrollTop / scrollHeight) * 100 : 0;
    progressBar.style.width = pct + '%';
  }

  // requestAnimationFrameでスムーズに
  var ticking = false;
  window.addEventListener('scroll', function () {
    if ( !ticking ) {
      window.requestAnimationFrame(function () {
        updateProgress();
        ticking = false;
      });
      ticking = true;
    }
  }, { passive: true });
  updateProgress();

  // ============================================================
  // 3. Table row reveal animation (固定ページのテーブル)
  // ============================================================
  if ( 'IntersectionObserver' in window ) {
    var rowObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry, i) {
        if ( entry.isIntersecting ) {
          setTimeout(function () {
            entry.target.classList.add('row-in');
          }, i * 80);
          rowObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });

    document.querySelectorAll('.post-content table tr, .single-page table tr, .entry-content table tr').forEach(function (tr) {
      rowObserver.observe(tr);
    });
  } else {
    document.querySelectorAll('.post-content table tr, .single-page table tr, .entry-content table tr').forEach(function (tr) {
      tr.classList.add('row-in');
    });
  }

  // ============================================================
  // 4. Smooth scroll for anchor links
  // ============================================================
  document.querySelectorAll('a[href^="#"]').forEach(function (link) {
    link.addEventListener('click', function (e) {
      var href = this.getAttribute('href');
      if ( href === '#' || href.length < 2 ) return;
      var target = document.querySelector(href);
      if ( target ) {
        e.preventDefault();
        var offset = 80; // ヘッダー分
        var top = target.getBoundingClientRect().top + window.pageYOffset - offset;
        window.scrollTo({ top: top, behavior: 'smooth' });
      }
    });
  });

  // ============================================================
  // 5. Subtle nav background change on scroll
  // ============================================================
  var nav = document.querySelector('nav');
  if ( nav ) {
    function navOnScroll() {
      if ( window.pageYOffset > 30 ) {
        nav.classList.add('nav-scrolled');
      } else {
        nav.classList.remove('nav-scrolled');
      }
    }
    window.addEventListener('scroll', navOnScroll, { passive: true });
    navOnScroll();
  }

  // ============================================================
  // 6. Marquee pause on hover
  // ============================================================
  document.querySelectorAll('.marquee').forEach(function (marquee) {
    var track = marquee.querySelector('.marquee-track');
    if ( !track ) return;
    marquee.addEventListener('mouseenter', function () {
      track.style.animationPlayState = 'paused';
    });
    marquee.addEventListener('mouseleave', function () {
      track.style.animationPlayState = 'running';
    });
  });

})();

/* スマホのメニュー開閉・採用メニュー（2026-12） */
(function () {
  var btn = document.querySelector('.nav-burger');
  var sheet = document.getElementById('nav-sheet');
  if (btn && sheet) {
    btn.addEventListener('click', function () {
      var open = btn.getAttribute('aria-expanded') !== 'true';
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      btn.setAttribute('aria-label', open ? 'メニューを閉じる' : 'メニューを開く');
      sheet.hidden = !open;
      document.body.classList.toggle('nav-open', open);
    });
  }
  document.querySelectorAll('.m-drop > button').forEach(function (b) {
    b.addEventListener('click', function () { b.parentNode.classList.toggle('is-open'); });
  });
  document.addEventListener('click', function (e) {
    document.querySelectorAll('.m-drop.is-open').forEach(function (d) { if (!d.contains(e.target)) d.classList.remove('is-open'); });
  });
})();
