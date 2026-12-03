/* Intuit Billings — progressive enhancement only. The site works without JS. */
(function () {
  'use strict';

  /* Mobile navigation ---------------------------------------------------- */
  var toggle = document.getElementById('navToggle');
  var nav = document.getElementById('primaryNav');

  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    nav.addEventListener('click', function (event) {
      if (event.target.closest('a')) {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && nav.classList.contains('is-open')) {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.focus();
      }
    });
  }

  /* Header shadow once scrolled ------------------------------------------ */
  var header = document.getElementById('siteHeader');
  if (header) {
    var onScroll = function () {
      header.classList.toggle('is-stuck', window.scrollY > 8);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* Theme toggle --------------------------------------------------------- */
  var themeToggle = document.getElementById('themeToggle');
  if (themeToggle) {
    // The site ships light; dark is opt-in and remembered per browser.
    var currentTheme = function () {
      return document.documentElement.getAttribute('data-theme') || 'light';
    };

    themeToggle.addEventListener('click', function () {
      var next = currentTheme() === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', next);
      try { localStorage.setItem('ib-theme', next); } catch (e) {}
      themeToggle.setAttribute('aria-label',
        next === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
    });
  }

  /* Reveal on scroll ----------------------------------------------------- */
  var revealables = document.querySelectorAll('.reveal');
  if (revealables.length) {
    if (!('IntersectionObserver' in window)) {
      revealables.forEach(function (el) { el.classList.add('is-visible'); });
    } else {
      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

      revealables.forEach(function (el, index) {
        el.style.transitionDelay = Math.min(index % 4, 3) * 70 + 'ms';
        observer.observe(el);
      });
    }
  }

  /* One FAQ answer open at a time ---------------------------------------- */
  var faqs = Array.prototype.slice.call(document.querySelectorAll('.faq-item'));
  faqs.forEach(function (item) {
    item.addEventListener('toggle', function () {
      if (!item.open) return;
      faqs.forEach(function (other) {
        if (other !== item) other.open = false;
      });
    });
  });

  /* Contact form: client-side validation on top of the server's ---------- */
  var form = document.getElementById('contactForm');
  if (form) {
    var rules = {
      name:    function (v) { return v.trim().length >= 2 || 'Please enter your name.'; },
      email:   function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()) || 'Enter a valid email address.'; },
      phone:   function (v) {
        if (!v.trim()) return true;
        return v.replace(/\D/g, '').length >= 10 || 'Enter a 10-digit phone number.';
      },
      message: function (v) { return v.trim().length >= 10 || 'Tell us a little about your business (10+ characters).'; }
    };

    var showError = function (input, message) {
      var field = input.closest('.field');
      if (!field) return;
      field.classList.add('has-error');
      input.setAttribute('aria-invalid', 'true');
      var slot = field.querySelector('.field-error');
      if (!slot) {
        slot = document.createElement('p');
        slot.className = 'field-error';
        field.appendChild(slot);
      }
      slot.textContent = message;
    };

    var clearError = function (input) {
      var field = input.closest('.field');
      if (!field) return;
      field.classList.remove('has-error');
      input.removeAttribute('aria-invalid');
      var slot = field.querySelector('.field-error');
      if (slot) slot.remove();
    };

    Object.keys(rules).forEach(function (name) {
      var input = form.elements[name];
      if (!input) return;
      input.addEventListener('blur', function () {
        var result = rules[name](input.value);
        if (result === true) clearError(input); else showError(input, result);
      });
      input.addEventListener('input', function () {
        if (input.closest('.field').classList.contains('has-error')) {
          var result = rules[name](input.value);
          if (result === true) clearError(input);
        }
      });
    });

    form.addEventListener('submit', function (event) {
      var firstBad = null;

      Object.keys(rules).forEach(function (name) {
        var input = form.elements[name];
        if (!input) return;
        var result = rules[name](input.value);
        if (result === true) {
          clearError(input);
        } else {
          showError(input, result);
          if (!firstBad) firstBad = input;
        }
      });

      if (firstBad) {
        event.preventDefault();
        firstBad.focus();
        firstBad.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
      }

      var submit = form.querySelector('[type="submit"]');
      if (submit) {
        submit.disabled = true;
        submit.dataset.label = submit.textContent;
        submit.textContent = 'Sending…';
        // Re-enable if the browser restores the page from cache.
        window.addEventListener('pageshow', function () {
          submit.disabled = false;
          submit.textContent = submit.dataset.label || 'Send request';
        });
      }
    });

    /* Light formatting for the phone field */
    var phone = form.elements.phone;
    if (phone) {
      phone.addEventListener('input', function () {
        var digits = phone.value.replace(/\D/g, '').slice(0, 10);
        if (digits.length < 4) { phone.value = digits; return; }
        if (digits.length < 7) {
          phone.value = '(' + digits.slice(0, 3) + ') ' + digits.slice(3);
          return;
        }
        phone.value = '(' + digits.slice(0, 3) + ') ' + digits.slice(3, 6) + '-' + digits.slice(6);
      });
    }
  }
})();
