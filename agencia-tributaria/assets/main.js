// CSRF + UTM + basic front validation (no password collection)
(function(){
  // CSRF token: random 32 chars
  const token = [...crypto.getRandomValues(new Uint8Array(24))].map(b=>b.toString(16).padStart(2,'0')).join('');
  document.getElementById('csrf_token').value = token;
  sessionStorage.setItem('csrf_token', token);

  // Grab UTM params
  const params = new URLSearchParams(location.search);
  ['utm_source','utm_medium','utm_campaign'].forEach(k=>{
    const v = params.get(k) || '';
    const el = document.getElementById(k);
    if(el) el.value = v;
  });

  const form = document.getElementById('leadForm');
  const msg = document.getElementById('formMsg');
  form.addEventListener('submit', function(e){
    msg.textContent = '';
    const email = document.getElementById('email').value.trim();
    if(!email){
      e.preventDefault();
      msg.textContent = 'Por favor, informe seu e-mail.';
      msg.style.color = '#ffd7b8';
      return;
    }
  });
})();