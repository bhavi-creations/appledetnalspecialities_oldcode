(() => {
  if (window.AOS) AOS.init({ duration: 650, once: true, disable: matchMedia('(prefers-reduced-motion: reduce)').matches });
  // The site's consent manager can opt in. No contact details or form values are sent.
  function track(event) {
    if (window.analyticsConsent === true && typeof window.gtag === 'function') {
      window.gtag('event', event);
    }
  }
  document.addEventListener('click', (event) => {
    if (event.target.closest('a[href^="tel:"]')) track('click_to_call');
    if (event.target.closest('a.whatsapp-link, a.whatsapp-mobile')) track('whatsapp_click');
  });
  document.addEventListener('appointment-accepted', () => track('appointment_request_success'), { once: true });
})();
