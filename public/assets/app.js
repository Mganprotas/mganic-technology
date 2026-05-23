// Minimal JS for dark mode + search suggestions + loading animations
(function(){
  const storageKey = 'mganic_theme';

  function setTheme(mode){
    const root = document.documentElement;
    if(mode === 'dark') root.setAttribute('data-theme','dark');
    if(mode === 'light') root.setAttribute('data-theme','light');
  }

  const saved = localStorage.getItem(storageKey);
  if(saved){ setTheme(saved); }

  const btn = document.getElementById('themeToggle');
  if(btn){
    btn.addEventListener('click', ()=>{
      const cur = document.documentElement.getAttribute('data-theme') || 'dark';
      const next = cur === 'dark' ? 'light' : 'dark';
      localStorage.setItem(storageKey, next);
      setTheme(next);
    });
  }

  // Loading spinner on full navigation (exclude AJAX widget actions)
  document.addEventListener('click', (e)=>{
    const actionEl = e.target.closest('[data-action]');
    if(actionEl) return;

    const link = e.target.closest('a');
    if(link && link.getAttribute('href') && !link.getAttribute('href').startsWith('#')){
      const loader = document.getElementById('pageLoader');
      if(loader){ loader.style.display='flex'; }
    }
  });

  // AJAX widgets (like + comment) for app-like interactivity
  const commentForm = document.getElementById('comment-form');
  if(commentForm){
    commentForm.addEventListener('submit', async (e)=>{
      e.preventDefault();

      const inlineErr = document.getElementById('comment-inline-error');
      if(inlineErr){ inlineErr.style.display = 'none'; inlineErr.textContent=''; }

      const submitBtn = document.getElementById('comment-submit');
      if(submitBtn){ submitBtn.disabled = true; submitBtn.style.opacity = '.75'; }

      const formData = new FormData(commentForm);
      const res = await fetch(commentForm.action, { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      const data = await res.json().catch(()=>null);

      if(!data || !data.ok){
        if(inlineErr){
          inlineErr.textContent = (data && data.error) ? data.error : 'Failed to post comment.';
          inlineErr.style.display = 'block';
        }
        if(submitBtn){ submitBtn.disabled = false; submitBtn.style.opacity = '1'; }
        return;
      }

      const commentsWidget = document.getElementById('comments-widget');
      if(commentsWidget){ commentsWidget.innerHTML = data.html; }
      if(commentForm.querySelector('textarea[name="message"]')){
        commentForm.querySelector('textarea[name="message"]').value = '';
      }

      if(submitBtn){ submitBtn.disabled = false; submitBtn.style.opacity = '1'; }
    });
  }

  const likeForm = document.getElementById('like-form');
  if(likeForm){
    likeForm.addEventListener('submit', async (e)=>{
      e.preventDefault();

      const likeBtn = document.getElementById('like-button');
      const likesCountEl = document.getElementById('likes-count');
      const submitBtn = likeBtn;
      if(submitBtn){ submitBtn.disabled = true; submitBtn.style.opacity = '.75'; }

      const formData = new FormData(likeForm);
      const res = await fetch(likeForm.action, { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      const data = await res.json().catch(()=>null);

      if(!data || !data.ok){
        // If auth required, go to login using your existing UI route.
        if(res && res.status === 401){
          window.location.href = '/blog/index.php?path=auth/login';
          return;
        }
        if(submitBtn){ submitBtn.disabled = false; submitBtn.style.opacity = '1'; }
        return;
      }

      if(likeBtn){
        likeBtn.className = 'btn ' + (data.liked ? 'btn-neon' : 'glass btn-outline-light');
        likeBtn.textContent = data.liked ? 'Liked ❤️' : 'Like ♡';
      }
      if(likesCountEl){ likesCountEl.textContent = String(data.likes); }

      if(submitBtn){ submitBtn.disabled = false; submitBtn.style.opacity = '1'; }
    });
  }


  window.addEventListener('pageshow', ()=>{
    const loader = document.getElementById('pageLoader');
    if(loader){ loader.style.display='none'; }
  });
})();

