(function () {
  'use strict';

  // ---- mobile menu ----
  var toggle = document.querySelector('.nav-toggle');
  var links = document.querySelector('.nav-links');
  if (toggle) toggle.addEventListener('click', function () {
    var open = links.classList.toggle('open');
    toggle.setAttribute('aria-expanded', open);
  });

  // ---- add to cart alert ----
  document.querySelectorAll('.add-to-cart').forEach(function (btn) {
    btn.addEventListener('click', function () {
      alert('The Product is added to cart along with price of the product\n\n' +
            btn.dataset.name + ' - LKR ' + btn.dataset.price);
    });
  });

  // ---- back to top ----
  var top = document.querySelector('.to-top');
  window.addEventListener('scroll', function () {
    top.classList.toggle('show', window.scrollY > 300);
  });

  // ---- validation helpers ----
  var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

  function setError(input, msg) {
    input.classList.toggle('invalid', !!msg);
    var err = input.nextElementSibling;
    if (err && err.classList.contains('err')) err.textContent = msg || '';
    return !msg;
  }

  function check(form, rules) {
    var ok = true;
    Object.keys(rules).forEach(function (name) {
      var input = form.elements[name];
      var msg = rules[name](input.value.trim(), input.value);
      if (!setError(input, msg)) ok = false;
    });
    return ok;
  }

  function live(form) {
    form.querySelectorAll('input').forEach(function (i) {
      i.addEventListener('input', function () { setError(i, ''); });
    });
  }

  var required = function (label) {
    return function (v) { return v ? '' : 'Please enter your ' + label + '.'; };
  };
  var email = function (v) {
    if (!v) return 'Please enter your email.';
    return emailRe.test(v) ? '' : 'Enter a valid email address.';
  };

  // ---- login form ----
  var login = document.getElementById('loginForm');
  if (login) {
    live(login);
    login.addEventListener('submit', function (e) {
      var ok = check(login, { email: email, password: required('password') });
      if (!ok) e.preventDefault();
    });
  }

  // ---- registration form ----
  var reg = document.getElementById('registerForm');
  if (reg) {
    live(reg);
    reg.addEventListener('submit', function (e) {
      var ok = check(reg, {
        name: function (v) {
          if (!v) return 'Please enter your name.';
          return v.length < 3 ? 'Name must be at least 3 characters.' : '';
        },
        email: email,
        password: function (v, raw) {
          if (!raw) return 'Please enter a password.';
          if (raw.length < 6) return 'Password must be at least 6 characters.';
          return /[0-9]/.test(raw) && /[A-Za-z]/.test(raw) ? '' : 'Use both letters and numbers.';
        },
        confirm: function (v, raw) {
          if (!raw) return 'Please confirm your password.';
          return raw === reg.elements.password.value ? '' : 'Passwords do not match.';
        }
      });
      if (!ok) e.preventDefault();
    });
  }

  // ---- switch links between forms ----
  document.querySelectorAll('[data-focus]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      e.preventDefault();
      var f = document.getElementById(a.dataset.focus);
      f.scrollIntoView({ block: 'center' });
      f.querySelector('input').focus();
    });
  });

  // ---- newsletter validation ----
  var news = document.querySelector('.newsletter-form');
  if (news) news.addEventListener('submit', function (e) {
    if (!emailRe.test(news.elements.email.value.trim())) {
      e.preventDefault();
      alert('Please enter a valid email address.');
    }
  });
})();
