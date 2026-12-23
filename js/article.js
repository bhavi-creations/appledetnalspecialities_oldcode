(() => {
  const buttons = document.querySelectorAll('.lang-btn');
  buttons.forEach(button => button.addEventListener('click', () => {
    buttons.forEach(other => {
      const active = other === button;
      other.classList.toggle('active', active);
      other.setAttribute('aria-pressed', String(active));
      for (const id of other.getAttribute('aria-controls').split(' ')) {
        document.getElementById(id).hidden = !active;
      }
    });
  }));

  new Swiper('.blog-swiper', {
    slidesPerView: 1, spaceBetween: 20, keyboard: { enabled: true },
    pagination: { el: '.blog-swiper .swiper-pagination', clickable: true },
    breakpoints: { 768: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } }
  });

  const feedback = document.getElementById('article-feedback');
  if (!feedback) return;
  const blogId = feedback.dataset.blogId;
  const votes = feedback.querySelectorAll('button');
  const disable = state => votes.forEach(b => { b.disabled = state; });
  try { disable(Boolean(localStorage.getItem('voted_' + blogId))); } catch {}
  votes.forEach(button => button.addEventListener('click', async () => {
    disable(true);
    try {
      const response = await fetch('update_vote.php', {
        method: 'POST', body: new URLSearchParams({ blog_id: blogId, vote_type: button.dataset.vote })
      });
      const result = await response.json();
      if (!response.ok || !result.success) throw Error();
      votes.forEach(b => { b.querySelector('span').textContent = result['new_' + b.dataset.vote + 's']; });
      feedback.querySelector('p').textContent = 'Thank you for your feedback.';
      try { localStorage.setItem('voted_' + blogId, '1'); } catch {}
    } catch {
      feedback.querySelector('p').textContent = 'Unable to save feedback. Please try again.';
      disable(false);
    }
  }));
})();
