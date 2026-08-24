/* ===================================================================
   SLB TechVerse - Main JavaScript
   =================================================================== */

document.addEventListener('DOMContentLoaded', function () {

  /* ---------- Public Navbar mobile toggle ---------- */
  const menuToggle = document.querySelector('.menu-toggle');
  const navLinks = document.querySelector('.nav-links');
  const navCta = document.querySelector('.nav-cta');
  if (menuToggle) {
    menuToggle.addEventListener('click', function () {
      navLinks.classList.toggle('mobile-active');
      navCta.classList.toggle('mobile-active');
      navLinks.style.display = navLinks.classList.contains('mobile-active') ? 'flex' : 'none';
      navCta.style.display = navCta.classList.contains('mobile-active') ? 'flex' : 'none';
    });
  }

  /* ---------- Dashboard sidebar toggle (mobile) ---------- */
  const dashToggle = document.querySelector('.menu-toggle-dash');
  const sidebar = document.querySelector('.sidebar');
  if (dashToggle && sidebar) {
    dashToggle.addEventListener('click', function () {
      sidebar.classList.toggle('active');
    });
    document.addEventListener('click', function (e) {
      if (window.innerWidth <= 768 && sidebar.classList.contains('active')) {
        if (!sidebar.contains(e.target) && !dashToggle.contains(e.target)) {
          sidebar.classList.remove('active');
        }
      }
    });
  }

  /* ---------- Reveal-on-scroll animation ---------- */
  const revealEls = document.querySelectorAll('.card, .section-title, .cta-section');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });

  revealEls.forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(24px)';
    el.style.transition = 'all 0.6s cubic-bezier(0.4,0,0.2,1)';
    observer.observe(el);
  });

  /* ---------- Animated counters (hero stats / dashboard stats) ---------- */
  const counters = document.querySelectorAll('[data-counter]');
  counters.forEach(counter => {
    const target = parseInt(counter.getAttribute('data-counter'), 10);
    let current = 0;
    const step = Math.max(target / 60, 1);
    const update = () => {
      current += step;
      if (current < target) {
        counter.textContent = Math.floor(current);
        requestAnimationFrame(update);
      } else {
        counter.textContent = target;
      }
    };
    update();
  });

  /* ---------- Password show/hide toggle ---------- */
  document.querySelectorAll('.toggle-password').forEach(icon => {
    icon.addEventListener('click', function () {
      const input = document.querySelector(this.getAttribute('data-target'));
      if (input.type === 'password') {
        input.type = 'text';
        this.classList.replace('fa-eye', 'fa-eye-slash');
      } else {
        input.type = 'password';
        this.classList.replace('fa-eye-slash', 'fa-eye');
      }
    });
  });

  /* ---------- Simple modal open/close handler ---------- */
  document.querySelectorAll('[data-modal-target]').forEach(btn => {
    btn.addEventListener('click', function () {
      document.querySelector(this.getAttribute('data-modal-target')).classList.add('active');
    });
  });
  document.querySelectorAll('[data-modal-close]').forEach(btn => {
    btn.addEventListener('click', function () {
      this.closest('.modal-overlay').classList.remove('active');
    });
  });

  /* ---------- Client-side form validation feedback ---------- */
  document.querySelectorAll('form.needs-validation').forEach(form => {
    form.addEventListener('submit', function (e) {
      let valid = true;
      form.querySelectorAll('[required]').forEach(field => {
        if (!field.value.trim()) {
          valid = false;
          field.style.borderColor = '#E17055';
        } else {
          field.style.borderColor = '#e4e6f5';
        }
      });
      if (!valid) e.preventDefault();
    });
  });

  /* ---------- Auto-hide alert messages ---------- */
  document.querySelectorAll('.alert').forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.5s ease';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 500);
    }, 5000);
  });

});
