console.log("JS is working");
import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// =============================================
// STATE UNIVERSITY — MAIN JS (FIXED)
// =============================================

document.addEventListener('DOMContentLoaded', () => {

  // ── SAFE ELEMENTS ──────────────────────────
  const header = document.getElementById('mainHeader');
  const backToTop = document.getElementById('backToTop');

  // ── STICKY HEADER + BACK TO TOP ────────────
  window.addEventListener('scroll', () => {
    if (header) header.classList.toggle('scrolled', window.scrollY > 60);
    if (backToTop) backToTop.classList.toggle('visible', window.scrollY > 400);
  });

  // ── MOBILE NAV ─────────────────────────────
  const navToggle = document.getElementById('navToggle');
  const mainNav = document.getElementById('mainNav');

  if (navToggle && mainNav) {
    navToggle.addEventListener('click', () => {
      mainNav.classList.toggle('open');
    });

    document.querySelectorAll('.has-dropdown > a').forEach(link => {
      link.addEventListener('click', e => {
        if (window.innerWidth <= 768) {
          e.preventDefault();
          link.parentElement.classList.toggle('open');
        }
      });
    });

    document.addEventListener('click', e => {
      if (!mainNav.contains(e.target) && !navToggle.contains(e.target)) {
        mainNav.classList.remove('open');
      }
    });
  }

  // ── HERO SLIDER ────────────────────────────
  const slides = document.querySelectorAll('.hero-slide');
  const dots = document.querySelectorAll('.hero-dot');
  let current = 0;
  let autoSlide;

  function goTo(n) {
    if (!slides.length) return;

    slides[current].classList.remove('active');
    if (dots[current]) dots[current].classList.remove('active');

    current = (n + slides.length) % slides.length;

    slides[current].classList.add('active');
    if (dots[current]) dots[current].classList.add('active');
  }

  if (slides.length) {
    slides[0].classList.add('active');
    if (dots[0]) dots[0].classList.add('active');

    autoSlide = setInterval(() => goTo(current + 1), 5000);

    dots.forEach((d, i) => {
      d.addEventListener('click', () => {
        clearInterval(autoSlide);
        goTo(i);
        autoSlide = setInterval(() => goTo(current + 1), 5000);
      });
    });
  }

  // ── TESTIMONIAL SLIDER ─────────────────────
  const testimonials = document.querySelectorAll('.testimonial-item');
  const tDots = document.querySelectorAll('.testimonial-dot');
  let tCurrent = 0;

  function goToT(n) {
    if (!testimonials.length) return;

    testimonials[tCurrent]?.classList.remove('active');
    tDots[tCurrent]?.classList.remove('active');

    tCurrent = (n + testimonials.length) % testimonials.length;

    testimonials[tCurrent]?.classList.add('active');
    tDots[tCurrent]?.classList.add('active');
  }

  if (testimonials.length) {
    testimonials[0].classList.add('active');
    tDots[0]?.classList.add('active');

    setInterval(() => goToT(tCurrent + 1), 6000);
  }

  // ── COUNTER ANIMATION (FINAL FIX) ──────────
  const counters = document.querySelectorAll('[data-count]');

  if (counters.length) {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    counters.forEach(el => {
      el.textContent = "0";
      observer.observe(el);
    });
  }

  function animateCounter(el) {
    const target = parseInt(el.dataset.count);
    const suffix = el.dataset.suffix || "";
    const duration = 2000;

    let startTime = null;

    function update(timestamp) {
      if (!startTime) startTime = timestamp;
      const progress = Math.min((timestamp - startTime) / duration, 1);

      const value = Math.floor(progress * target);
      el.textContent = value.toLocaleString() + suffix;

      if (progress < 1) {
        requestAnimationFrame(update);
      } else {
        el.textContent = target.toLocaleString() + suffix;
      }
    }

    requestAnimationFrame(update);
  }

  // ── BACK TO TOP CLICK ──────────────────────
  if (backToTop) {
    backToTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

});