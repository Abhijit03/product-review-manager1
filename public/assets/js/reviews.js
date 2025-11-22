window.Reviews = (function(){
  async function submit(e, opts){
    e.preventDefault();
    const form = e.target;
    const feedback = document.getElementById('review-feedback') || document.querySelector('.review-feedback');
    if(feedback) feedback.textContent = 'Submitting...';
    const fd = new FormData(form);
    try {
      const resp = await fetch(opts.submitUrl || form.action, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': window.csrfToken},
        body: fd
      });
      const json = await resp.json();
      if(resp.ok){
        if(feedback) feedback.textContent = json.message || 'Submitted';
        // If review is approved immediately, we could append. For pending/spam, show message.
        setTimeout(()=> location.reload(), 900);
      } else {
        if(feedback) feedback.textContent = json.message || 'Submission failed';
      }
    } catch(err){
      if(feedback) feedback.textContent = 'Submission failed';
    }
  }

  function init(opts = {}){
    const form = document.querySelector(opts.formSelector || '#review-form');
    if(!form) return;
    form.addEventListener('submit', function(e){ submit(e, opts); });
  }

  return { init };
})();
