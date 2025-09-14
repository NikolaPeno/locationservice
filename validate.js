// lib/validate.js
document.addEventListener('DOMContentLoaded', () => {
  const forms = document.querySelectorAll('form[data-validate="true"]');
  forms.forEach(form => {
    form.addEventListener('submit', (e) => {
      let valid = true;
      const required = form.querySelectorAll('[data-required="true"]');
      required.forEach(el => {
        if (!el.value || (el.type === 'number' && isNaN(parseFloat(el.value)))) {
          valid = false;
          el.classList.add('input-error');
        } else {
          el.classList.remove('input-error');
        }
      });
      const lat = form.querySelector('input[name="lat"]');
      const lng = form.querySelector('input[name="lng"]');
      if (lat && lng) {
        const latV = parseFloat(lat.value);
        const lngV = parseFloat(lng.value);
        if (latV < -90 || latV > 90 || lngV < -180 || lngV > 180) {
          valid = false;
          alert('Координате морају бити у исправном опсегу.');
        }
      }
      if (!valid) {
        e.preventDefault();
        const errorBox = form.querySelector('.error');
        if (errorBox) errorBox.textContent = 'Попуните сва обавезна поља исправним подацима.';
      }
    });
  });
});
