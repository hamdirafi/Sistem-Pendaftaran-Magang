(() => {
  // 1. Password visibility toggle buttons
  document.querySelectorAll('[data-toggle-password]').forEach((button) => {
    const targetId = button.getAttribute('aria-controls');
    const input = targetId ? document.getElementById(targetId) : null;
    if (!input) return;

    const iconShow = button.querySelector('[data-icon-show]');
    const iconHide = button.querySelector('[data-icon-hide]');

    button.addEventListener('click', () => {
      const showing = input.type === 'text';
      input.type = showing ? 'password' : 'text';
      button.setAttribute('aria-pressed', showing ? 'false' : 'true');
      button.setAttribute(
        'aria-label',
        showing ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi'
      );

      if (iconShow && iconHide) {
        iconShow.hidden = !showing;
        iconHide.hidden = showing;
      }
    });
  });

  // 2. Consistent ARIA & after-interaction validation (+ fallback for :user-invalid)
  const linkError = (el, shown) => {
    const errorId = el.dataset.error;
    if (!errorId) return;
    const ids = (el.getAttribute('aria-describedby') || '')
      .split(/\s+/)
      .filter((id) => id && id !== errorId);
    if (shown) ids.push(errorId);
    if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
    else el.removeAttribute('aria-describedby');
  };

  const announcer = document.createElement('div');
  announcer.setAttribute('aria-live', 'polite');
  announcer.className = 'visually-hidden';
  document.body.append(announcer);

  let announceTimer;
  let announcedField;

  const spokenText = (node) => {
    const copy = node.cloneNode(true);
    copy.querySelectorAll('[aria-hidden="true"]').forEach((n) => n.remove());
    copy
      .querySelectorAll('[role="img"][aria-label]')
      .forEach((n) => n.replaceWith(`${n.getAttribute('aria-label')}: `));
    return copy.textContent.replace(/\s+/g, ' ').trim();
  };

  const announceError = (el) => {
    const error = el.dataset.error ? document.getElementById(el.dataset.error) : null;
    if (!error) return;
    const label = el.labels?.[0] ? `${spokenText(el.labels[0])}: ` : '';
    clearTimeout(announceTimer);
    announcer.textContent = '';
    announcedField = el;
    announceTimer = setTimeout(() => {
      announcer.textContent = label + spokenText(error);
    }, 500);
  };

  const supportsUserInvalid = typeof CSS !== 'undefined' && CSS.supports?.('selector(:user-invalid)');
  const dirtyState = new WeakMap();
  const flagged = new WeakSet();
  const announced = new WeakSet();

  const isControlInvalid = (el) => {
    if (supportsUserInvalid) {
      return el.matches(':user-invalid') || el.classList.contains('is-server-invalid');
    }
    return el.classList.contains('user-invalid-fallback') || el.classList.contains('is-server-invalid');
  };

  const syncAria = (el, announce = false) => {
    if (!el.matches?.('input, select, textarea')) return;
    const invalid = isControlInvalid(el);

    if (invalid) {
      if (announce && !announced.has(el)) {
        announceError(el);
        announced.add(el);
      }
      el.setAttribute('aria-invalid', 'true');
      linkError(el, true);
      flagged.add(el);
    } else if (flagged.has(el) || el.getAttribute('aria-invalid') !== 'true') {
      el.setAttribute('aria-invalid', 'false');
      linkError(el, false);
      flagged.delete(el);
      announced.delete(el);
      if (announcedField === el) {
        clearTimeout(announceTimer);
        announcer.textContent = '';
      }
    }
  };

  document.querySelectorAll('input, select, textarea').forEach((el) => {
    if (!el.hasAttribute('aria-invalid')) {
      el.setAttribute('aria-invalid', el.classList.contains('is-server-invalid') ? 'true' : 'false');
    }
    syncAria(el);
  });

  document.addEventListener(
    'blur',
    (e) => {
      const el = e.target;
      if (!el.matches?.('input, select, textarea')) return;
      if (!supportsUserInvalid && el.checkValidity) {
        const state = dirtyState.get(el) || { hasInteracted: false, hasBlurred: false };
        state.hasBlurred = true;
        dirtyState.set(el, state);
        if (state.hasInteracted) {
          el.classList.toggle('user-invalid-fallback', !el.validity.valid);
          el.classList.toggle('user-valid-fallback', el.validity.valid);
        }
      }
      syncAria(el, true);
    },
    true
  );

  document.addEventListener('input', (e) => {
    const el = e.target;
    if (!el.matches?.('input, select, textarea')) return;
    el.classList.remove('is-server-invalid');

    if (!supportsUserInvalid && el.checkValidity) {
      const state = dirtyState.get(el) || { hasInteracted: false, hasBlurred: false };
      state.hasInteracted = true;
      dirtyState.set(el, state);
      if (state.hasBlurred) {
        el.classList.toggle('user-invalid-fallback', !el.validity.valid);
        el.classList.toggle('user-valid-fallback', el.validity.valid);
      }
    }

    if (el.hasAttribute('aria-invalid')) syncAria(el);
  });

  document.addEventListener(
    'change',
    (e) => {
      const el = e.target;
      if (!el.matches?.('input, select, textarea')) return;
      if (!supportsUserInvalid && el.checkValidity) {
        const state = dirtyState.get(el) || { hasInteracted: false, hasBlurred: false };
        state.hasInteracted = true;
        dirtyState.set(el, state);
        if (state.hasBlurred) {
          el.classList.toggle('user-invalid-fallback', !el.validity.valid);
          el.classList.toggle('user-valid-fallback', el.validity.valid);
        }
      }
      syncAria(el, true);
    },
    true
  );

  document.addEventListener(
    'invalid',
    (e) => {
      const el = e.target;
      if (!el.matches?.('input, select, textarea')) return;
      if (!supportsUserInvalid) {
        dirtyState.set(el, { hasInteracted: true, hasBlurred: true });
        el.classList.add('user-invalid-fallback');
        el.classList.remove('user-valid-fallback');
      }
      announced.add(el);
      syncAria(el);
    },
    true
  );

  // 3. Prevent double submission while keeping submit button enabled for validation
  document.querySelectorAll('form[data-prevent-double-submit]').forEach((form) => {
    form.addEventListener('submit', () => {
      if (!form.checkValidity()) return;
      const submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.dataset.originalText = submitBtn.textContent;
        submitBtn.textContent = 'Memproses...';
      }
    });
  });

  // 4. Optional demo credential fill buttons on login page
  document.querySelectorAll('[data-demo-fill]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const emailInput = document.getElementById('email');
      const passwordInput = document.getElementById('password');
      if (!emailInput || !passwordInput) return;

      emailInput.value = btn.dataset.demoEmail || '';
      passwordInput.value = btn.dataset.demoPassword || '';
      emailInput.dispatchEvent(new Event('input', { bubbles: true }));
      passwordInput.dispatchEvent(new Event('input', { bubbles: true }));
      emailInput.focus();
    });
  });

  // 5. Print trigger without inline onclick
  document.querySelectorAll('[data-print-page]').forEach((btn) => {
    btn.addEventListener('click', () => window.print());
  });

  // 6. Mobile navigation toggle
  const navToggle = document.querySelector('[data-nav-toggle]');
  const navPanel = navToggle
    ? document.getElementById(navToggle.getAttribute('aria-controls'))
    : null;

  if (navToggle && navPanel) {
    const setNavOpen = (open) => {
      navToggle.setAttribute('aria-expanded', String(open));
      navPanel.classList.toggle('is-open', open);
    };

    navToggle.addEventListener('click', () => {
      setNavOpen(navToggle.getAttribute('aria-expanded') !== 'true');
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && navToggle.getAttribute('aria-expanded') === 'true') {
        setNavOpen(false);
        navToggle.focus();
      }
    });

    // Reset state saat layar dilebarkan kembali ke desktop
    window.matchMedia('(min-width: 1080px)').addEventListener('change', (e) => {
      if (e.matches) setNavOpen(false);
    });
  }

  // 7. Konfirmasi sebelum aksi berbahaya (mis. hapus data)
  document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      if (!window.confirm(form.dataset.confirm)) e.preventDefault();
    });
  });
})();
