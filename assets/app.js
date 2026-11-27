(() => {
  const awardsGrid = document.querySelector('.story-grid-awards');
  const rotationToggle = document.querySelector('.story-rotation-toggle');
  if (awardsGrid && rotationToggle) {
    const cards = [...awardsGrid.querySelectorAll('.story-card')];
    const photos = cards.map(card => ({
      src: card.querySelector('img').getAttribute('src'),
      alt: card.querySelector('img').alt,
      caption: card.querySelector('figcaption').textContent
    }));
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let paused = reducedMotion.matches;
    let hovering = false;
    let timer = null;
    let step = 0;

    const updateToggle = () => {
      rotationToggle.setAttribute('aria-pressed', String(paused));
      rotationToggle.setAttribute('aria-label', paused ? 'Play photo rotation' : 'Pause photo rotation');
      rotationToggle.querySelector('.rotation-icon').textContent = paused ? '▶' : 'Ⅱ';
      rotationToggle.querySelector('.rotation-label').textContent = paused ? 'Play photos' : 'Pause photos';
    };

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
      if (!paused && !hovering && !document.hidden) timer = window.setInterval(rotatePhotos, 4800);
    };

    rotationToggle.addEventListener('click', () => {
      paused = !paused;
      updateToggle();
      startRotation();
    });
    if (window.matchMedia('(hover: hover)').matches) {
      awardsGrid.addEventListener('pointerenter', () => { hovering = true; stopRotation(); });
      awardsGrid.addEventListener('pointerleave', () => { hovering = false; startRotation(); });
    }
    document.addEventListener('visibilitychange', startRotation);
    reducedMotion.addEventListener?.('change', event => {
      if (event.matches) {
        paused = true;
        updateToggle();
        stopRotation();
      }
    });
    updateToggle();
    awardsGrid.addEventListener('stories:visible', startRotation, { once: true });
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
        status.textContent = emailFailed
          ? `Thank you for your participation. Your registration was saved, but the welcome email could not be sent. ${result.email_error || 'Please contact the BLAZE team.'}`
          : 'Thank you for your participation. Complete registration by checking email.';
        status.classList.toggle('error', emailFailed);
        status.classList.add('success');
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
})();
