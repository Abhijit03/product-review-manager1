// Simple star picker init
window.initStarPickers = function(){
  document.querySelectorAll('.star-picker').forEach(function(el){
    if (el.dataset._init) return;
    el.dataset._init = 1;
    const inputName = el.dataset.inputName || 'rating';
    for(let i=1;i<=5;i++){
      const s = document.createElement('span');
      s.className = 'star';
      s.dataset.value = i;
      s.textContent = '☆';
      s.style.cursor = 'pointer';
      s.style.fontSize = '20px';
      s.style.marginRight = '6px';
      s.addEventListener('click', function(){
        const stars = el.querySelectorAll('.star');
        stars.forEach(st=>st.textContent='☆');
        for(let j=0;j<i;j++) stars[j].textContent='★';
        const existing = el.parentElement.querySelector('input[name="'+inputName+'"]');
        if(existing) existing.value = i;
      });
      el.appendChild(s);
    }
    // default to 5
    const last = el.querySelectorAll('.star')[4];
    if(last) last.click();
  });
};

// small helper to show toast-ish messages
window.toast = function(msg, status='info'){
  const d = document.createElement('div');
  d.className = 'toast';
  d.textContent = msg;
  d.style.position='fixed'; d.style.right='18px'; d.style.bottom='18px';
  d.style.padding='12px 16px'; d.style.borderRadius='10px'; d.style.zIndex=9999;
  d.style.background = status==='error'? '#ef4444' : '#0f62fe'; d.style.color='#fff';
  document.body.appendChild(d);
  setTimeout(()=> d.remove(), 3000);
};
