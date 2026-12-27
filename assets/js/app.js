// BloodLink — small client-side helpers (no libraries needed)
document.addEventListener('DOMContentLoaded', () => {

  // 1. Mobile menu toggle
  const toggle = document.querySelector('[data-toggle-nav]');
  if (toggle) toggle.addEventListener('click', () => document.getElementById('nav').classList.toggle('open'));

  // 2. Ask before any delete / withdraw form is sent
  document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', ev => {
      if (!confirm(form.dataset.confirm)) ev.preventDefault();
    });
  });

  // 3. Show / hide password
  document.querySelectorAll('[data-pw]').forEach(btn => {
    btn.addEventListener('click', () => {
      const input = btn.previousElementSibling;
      input.type = input.type === 'password' ? 'text' : 'password';
      btn.textContent = input.type === 'password' ? '👁' : '🙈';
    });
  });

  // 4. Client-side validation before the server checks again
  document.querySelectorAll('form[data-validate]').forEach(form => {
    form.addEventListener('submit', ev => {
      let firstBad = null;
      form.querySelectorAll('input, select, textarea').forEach(el => {
        el.classList.remove('invalid');
        if (!el.checkValidity()) {
          el.classList.add('invalid');
          firstBad = firstBad || el;
        }
      });
      const pw = form.querySelector('[name=password]');
      const pw2 = form.querySelector('[name=password_confirm]');
      if (pw && pw2 && pw.value !== pw2.value) {
        pw2.classList.add('invalid');
        firstBad = firstBad || pw2;
        alert('Passwords do not match.');
      }
      if (firstBad) {
        ev.preventDefault();
        firstBad.focus();
      }
    });
  });

  // 5. Filters: submit as soon as a dropdown or checkbox changes
  document.querySelectorAll('form[data-autosubmit]').forEach(form => {
    form.querySelectorAll('select, input[type=checkbox]').forEach(el => el.addEventListener('change', () => form.submit()));
  });

  // 6. Character counter for text areas
  document.querySelectorAll('textarea[data-count]').forEach(area => {
    const counter = document.createElement('span');
    counter.className = 'char-count';
    area.after(counter);
    const update = () => counter.textContent = `${area.value.length} / ${area.maxLength}`;
    area.addEventListener('input', update);
    update();
  });

  // 7. Hide success messages after a few seconds
  document.querySelectorAll('[data-autohide]').forEach(box => {
    if (box.classList.contains('alert-success')) {
      setTimeout(() => { box.style.opacity = '0'; setTimeout(() => box.remove(), 400); }, 4000);
    }
  });
});
