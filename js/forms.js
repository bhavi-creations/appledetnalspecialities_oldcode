(() => {
  const form = document.querySelector('#appointmentForm, .php-email-form');
  const day = form.elements.appointment_date;
  const slot = form.elements.time_slot;
  const note = document.getElementById('slot-note');
  const send = form.querySelector('button[type="submit"]');
  const status = form.querySelector('.form-status');
  let generation = 0;
  let sending = false;
  let accepted = false;
  let loadedDate = '';

  function reset(message) {
    loadedDate = '';
    slot.replaceChildren(new Option('Select a time', ''));
    slot.disabled = send.disabled = true;
    note.textContent = message;
  }

  async function load() {
    if (sending || accepted) return;
    const n = ++generation;
    const date = day.value;
    if (!date || !day.validity.valid) return reset('Select a valid date');
    reset('Checking times…');
    try {
      const res = await fetch('get_slots.php?date=' + encodeURIComponent(date), { cache: 'no-store' });
      if (!res.ok) throw Error();
      const data = await res.json();
      if (n !== generation || date !== day.value) return;
      if (data.isHoliday && data.type === 'fullday') return reset('Clinic closed. Choose another date.');
      if (!Array.isArray(data.slots)) throw Error();
      const free = data.slots.filter(s => s && Number(s.available) > 0 && typeof s.time === 'string' && s.time.trim());
      if (!free.length) return reset('No times available. Choose another date.');
      slot.replaceChildren(new Option('Select a time', ''));
      for (const s of free) slot.add(new Option(s.time, s.time));
      note.textContent = data.isHoliday && data.reason ? String(data.reason) : 'Choose your preferred time.';
      loadedDate = date;
      slot.disabled = send.disabled = false;
    } catch {
      if (n === generation && date === day.value) reset('Unable to load times. Try another date.');
    }
  }

  if (day) {
    day.addEventListener('input', () => {
      generation++;
      reset('Select a valid date');
    });
    day.addEventListener('change', load);
    window.addEventListener('pageshow', load);
    if (document.readyState === 'complete') load();
  }

  form.addEventListener('submit', async event => {
    event.preventDefault();
    if (sending || accepted) return;
    if (day && (!slot.value || slot.disabled || loadedDate !== day.value)) return load();
    const body = new FormData(form);
    sending = send.disabled = true;
    for (const field of form.elements) {
      field.removeAttribute('aria-invalid');
      field.removeAttribute('aria-errormessage');
      field.disabled = true;
    }
    status.id = 'form-result';
    status.textContent = 'Sending…';
    let errorField = '';
    try {
      const res = await fetch(form.action, { method: 'POST', body, cache: 'no-store', headers: { Accept: 'application/json' } });
      const result = await res.json();
      accepted = res.ok && result.success === true;
      status.textContent = result.message;
      if (accepted) {
        if (day) document.dispatchEvent(new Event('appointment-accepted'));
        form.reset();
      } else {
        errorField = result.field;
      }
    } catch {
      status.textContent = 'Unable to check the response. Please contact reception before retrying.';
    } finally {
      sending = false;
      if (!accepted) {
        for (const field of form.elements) field.disabled = false;
        const field = form.elements.namedItem(errorField);
        if (field) {
          field.setAttribute('aria-invalid', 'true');
          field.setAttribute('aria-errormessage', status.id);
          field.focus();
        }
        if (field === slot || field === day) load();
      }
      status.tabIndex = -1;
      if (!errorField) status.focus();
    }
  });
})();
