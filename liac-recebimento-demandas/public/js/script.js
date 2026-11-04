const form = document.querySelector('form');

form?.addEventListener('submit', (event) => {
  const requiredFields = form.querySelectorAll('[required]');
  let firstInvalid = null;

  requiredFields.forEach((field) => {
    const isEmpty = !field.value.trim();
    const isInvalidEmail = field.type === 'email' && field.value && !field.validity.valid;
    const isInvalid = isEmpty || isInvalidEmail;

    field.setAttribute('aria-invalid', String(isInvalid));
    if (isInvalid && !firstInvalid) firstInvalid = field;
  });

  if (firstInvalid) {
    event.preventDefault();
    firstInvalid.focus();
  }
});

// Atualiza o estado visual sem substituir a validação no servidor.
form?.querySelectorAll('.input').forEach((field) => {
  field.addEventListener('input', () => {
    if (field.value.trim() && field.validity.valid) field.setAttribute('aria-invalid', 'false');
  });
});
