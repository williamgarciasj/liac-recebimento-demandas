document.querySelector('form')?.addEventListener('submit', (event) => {
  const requiredFields = event.currentTarget.querySelectorAll('[required]');
  let firstInvalid = null;

  requiredFields.forEach((field) => {
    if (!field.value.trim()) {
      field.setAttribute('aria-invalid', 'true');
      firstInvalid ??= field;
    } else {
      field.removeAttribute('aria-invalid');
    }
  });

  if (firstInvalid) {
    event.preventDefault();
    firstInvalid.focus();
  }
});
