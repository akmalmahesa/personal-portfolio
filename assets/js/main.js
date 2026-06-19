/* ═══════════════════════════════════════════
   Main JavaScript
   ═══════════════════════════════════════════ */

(function () {
  'use strict';

  var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // ── Navbar scroll effect ──
  var navbar = document.getElementById('navbar');
  if (navbar) {
    var onScroll = function () {
      navbar.classList.toggle('scrolled', window.scrollY > 40);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // ── Mobile menu toggle ──
  var navToggle = document.getElementById('navToggle');
  var navLinks = document.getElementById('navLinks');
  if (navToggle && navLinks) {
    navToggle.addEventListener('click', function () {
      var isOpen = navLinks.classList.toggle('open');
      navToggle.classList.toggle('active', isOpen);
      navToggle.setAttribute('aria-expanded', isOpen);
      document.body.style.overflow = isOpen ? 'hidden' : '';
    });

    navLinks.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        navLinks.classList.remove('open');
        navToggle.classList.remove('active');
        navToggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      });
    });
  }

  // ── Scroll reveal via IntersectionObserver ──
  if (!prefersReducedMotion && 'IntersectionObserver' in window) {
    var revealObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, {
      threshold: 0.1,
      rootMargin: '0px 0px -40px 0px'
    });

    document.querySelectorAll('.reveal').forEach(function (el) {
      revealObserver.observe(el);
    });
  } else {
    document.querySelectorAll('.reveal').forEach(function (el) {
      el.classList.add('visible');
    });
  }

  // ── Parallax on hero orb + aurora blobs ──
  if (!prefersReducedMotion) {
    var heroOrb = document.querySelector('.hero__orb-wrap');
    if (heroOrb) {
      window.addEventListener('mousemove', function (e) {
        var x = (e.clientX / window.innerWidth - 0.5) * 25;
        var y = (e.clientY / window.innerHeight - 0.5) * 25;
        heroOrb.style.transform = 'translate(calc(-50% + ' + x + 'px), calc(-50% + ' + y + 'px))';
      }, { passive: true });
    }

    var blobs = document.querySelectorAll('.bg-aurora__blob');
    if (blobs.length > 0) {
      var time = 0;
      var animateBlobs = function () {
        time += 0.002;
        blobs.forEach(function (blob, i) {
          var offsetX = Math.sin(time + i * 1.8) * 30;
          var offsetY = Math.cos(time + i * 1.3) * 25;
          blob.style.transform = 'translate(' + offsetX + 'px, ' + offsetY + 'px)';
        });
        requestAnimationFrame(animateBlobs);
      };
      animateBlobs();
    }
  }

  // ── Server status badge toggle ──
  var serverToggle = document.getElementById('serverBadgeToggle');
  var serverDetails = document.getElementById('serverDetails');
  if (serverToggle && serverDetails) {
    serverToggle.addEventListener('click', function () {
      var isExpanded = serverDetails.classList.toggle('expanded');
      serverToggle.setAttribute('aria-expanded', isExpanded);
    });
  }

  // ── Smooth scroll for anchor links ──
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      var targetId = this.getAttribute('href');
      if (targetId === '#') return;
      var target = document.querySelector(targetId);
      if (target) {
        e.preventDefault();
        var offset = 100;
        var top = target.getBoundingClientRect().top + window.pageYOffset - offset;
        window.scrollTo({ top: top, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
      }
    });
  });

})();
