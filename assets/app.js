(() => {
  const awardsGrid = document.querySelector('.story-grid-awards');
  if (awardsGrid) {
    const cards = [...awardsGrid.querySelectorAll('.story-card')];
    const photos = cards.map(card => ({
      src: card.querySelector('img').getAttribute('src'),
      alt: card.querySelector('img').alt,
      caption: card.querySelector('figcaption').textContent
    }));
    let timer = null;
    let step = 0;

    const rotatePhotos = () => {
      step = (step + 1) % photos.length;
      cards.forEach(card => card.classList.add('is-swapping'));
      window.setTimeout(() => {
        cards.forEach((card, index) => {
          const photo = photos[(index + step) % photos.length];
          const image = card.querySelector('img');
          image.src = photo.src;
          image.alt = photo.alt;
          card.querySelector('figcaption').textContent = photo.caption;
        });
        window.setTimeout(() => cards.forEach(card => card.classList.remove('is-swapping')), 40);
      }, 260);
    };

    const stopRotation = () => {
      if (timer) window.clearInterval(timer);
      timer = null;
    };
    const startRotation = () => {
      stopRotation();
      if (!document.hidden) timer = window.setInterval(rotatePhotos, 3800);
    };

    document.addEventListener('visibilitychange', startRotation);
    awardsGrid.addEventListener('stories:visible', startRotation, { once: true });
    startRotation();
  }

  const storyGrids = document.querySelectorAll('.story-grid');
  if ('IntersectionObserver' in window && storyGrids.length) {
    const storyObserver = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        if (entry.target === awardsGrid) entry.target.dispatchEvent(new Event('stories:visible'));
        storyObserver.unobserve(entry.target);
      });
    }, { threshold: 0.12 });
    storyGrids.forEach(grid => {
      grid.classList.add('has-motion');
      storyObserver.observe(grid);
    });
  }

  const menuButton = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.main-nav');
  if (menuButton && nav) {
    menuButton.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      menuButton.setAttribute('aria-expanded', String(open));
    });
    nav.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
      nav.classList.remove('open');
      menuButton.setAttribute('aria-expanded', 'false');
    }));
  }

  const form = document.querySelector('#registration-form');
  if (form) {
    const status = form.querySelector('.form-status');
    const submit = form.querySelector('button[type="submit"]');
    form.addEventListener('submit', async event => {
      event.preventDefault();
      status.textContent = 'Sending your registration…';
      status.classList.remove('error', 'success');
      submit.disabled = true;
      try {
        const response = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
        const body = await response.text();
        let result;
        try {
          result = JSON.parse(body);
        } catch {
          throw new Error('We could not confirm your registration. Please refresh the page and try again.');
        }
        if (!response.ok || !result.ok) throw new Error(result.message || 'Please try again.');
        const emailFailed = result.email_sent === false;
        const eligible = result.eligible !== false;
        status.textContent = '';
        showRegistrationPopup(emailFailed
          ? `Your registration was saved, but the ${eligible ? 'welcome' : 'thank-you'} email could not be sent. ${result.email_error || 'Please contact the BLAZE team.'}`
          : eligible ? 'Thank you for registering. Check your email for your next step.' : 'Thank you for your participation. We appreciate your interest in BLAZE.', emailFailed, eligible);
        form.reset();
        const token = form.querySelector('[name="csrf_token"]');
        if (token && result.csrf_token) token.value = result.csrf_token;
      } catch (error) {
        status.textContent = error.message || 'Something went wrong. Please try again.';
        status.classList.remove('success');
        status.classList.add('error');
      } finally {
        submit.disabled = false;
      }
    });
  }

  function showRegistrationPopup(message, isWarning, eligible = true) {
    const overlay = document.createElement('div');
    overlay.className = 'registration-popup';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-labelledby', 'registration-popup-title');
    overlay.innerHTML = '<div class="registration-popup-card"><button class="registration-popup-close" type="button" aria-label="Close message">×</button><span class="registration-popup-mark" aria-hidden="true">✦</span><p class="registration-popup-kicker">BLAZE COMMUNITY</p><h2 id="registration-popup-title"></h2><p class="registration-popup-message"></p><span class="registration-popup-progress" aria-hidden="true"></span></div>';
    overlay.classList.toggle('is-warning', isWarning);
    overlay.querySelector('h2').textContent = isWarning ? 'You’re registered.' : eligible ? 'You’re in.' : 'Thank you.';
    overlay.querySelector('.registration-popup-message').textContent = message;
    document.body.append(overlay);
    document.body.classList.add('popup-open');

    let dismissed = false;
    let keyHandler;
    const dismiss = () => {
      if (dismissed) return;
      dismissed = true;
      window.clearTimeout(timer);
      if (keyHandler) document.removeEventListener('keydown', keyHandler);
      overlay.classList.add('is-closing');
      window.setTimeout(() => {
        overlay.remove();
        document.body.classList.remove('popup-open');
      }, 220);
    };
    const timer = window.setTimeout(dismiss, 5200);
    overlay.querySelector('.registration-popup-close').addEventListener('click', dismiss);
    overlay.addEventListener('click', event => { if (event.target === overlay) dismiss(); });
    keyHandler = event => { if (event.key === 'Escape') dismiss(); };
    document.addEventListener('keydown', keyHandler);
    requestAnimationFrame(() => overlay.classList.add('is-open'));
  }
})();
