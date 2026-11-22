(() => {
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

  document.querySelectorAll('[data-hub]').forEach(card => card.addEventListener('click', () => {
    const hub = document.querySelector('#registration-form select[name="hub"]');
    if (hub) hub.value = card.dataset.hub;
  }));

  const form = document.querySelector('#registration-form');
  if (form) {
    const status = form.querySelector('.form-status');
    const submit = form.querySelector('button[type="submit"]');
    form.addEventListener('submit', async event => {
      event.preventDefault();
      status.textContent = 'Sending your registration…';
      status.classList.remove('error');
      submit.disabled = true;
      try {
        const response = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
        const result = await response.json();
        if (!response.ok || !result.ok) throw new Error(result.message || 'Please try again.');
        status.textContent = result.message;
        form.reset();
        const token = form.querySelector('[name="csrf_token"]');
        if (token && result.csrf_token) token.value = result.csrf_token;
      } catch (error) {
        status.textContent = error.message || 'Something went wrong. Please try again.';
        status.classList.add('error');
      } finally {
        submit.disabled = false;
      }
    });
  }
})();
