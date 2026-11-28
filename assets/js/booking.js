(() => {
  const form = document.getElementById('booking');
  const button = form.querySelector('button[type="submit"]');
  const feedback = document.getElementById('ok');
  const message = document.getElementById('booking-status');
  const whatsapp = document.getElementById('booking-whatsapp');

  form.elements.date.min = new Intl.DateTimeFormat('sv-SE', { timeZone: 'Asia/Kolkata' }).format(new Date());

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (button.disabled) return;
    button.disabled = true;
    whatsapp.hidden = true;
    feedback.classList.remove('err');
    feedback.classList.add('show');
    message.textContent = 'Saving your request…';

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        headers: { Accept: 'application/json' },
        body: new URLSearchParams(new FormData(form)),
      });
      const result = await response.json();
      if (!response.ok) {
        message.textContent = result.message;
        feedback.classList.add('err');
        button.disabled = false;
        return;
      }

      message.textContent = 'Request saved. Send it on WhatsApp to confirm availability.';
      whatsapp.href = result.whatsapp;
      whatsapp.hidden = false;
    } catch {
      message.textContent = 'Could not submit your request. Please try again or contact us on WhatsApp.';
      feedback.classList.add('err');
      button.disabled = false;
    }
  });

  form.addEventListener('input', () => {
    if (whatsapp.hidden || !button.disabled) return;
    whatsapp.hidden = true;
    feedback.classList.remove('show');
    button.disabled = false;
  });
})();
