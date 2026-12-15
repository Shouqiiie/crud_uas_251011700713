const form = document.getElementById('login-form');
const password = form.elements.password;
const toggle = document.getElementById('toggle-password');
const submit = form.querySelector('[type="submit"]');

toggle.hidden = false;
toggle.addEventListener('click', () => {
  const show = password.type === 'password';
  password.type = show ? 'text' : 'password';
  toggle.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
});

function setPending(pending) {
  submit.disabled = pending;
  submit.querySelector('span').textContent = pending ? 'Memeriksa akun…' : 'Masuk ke panel';
}

form.addEventListener('submit', () => {
  password.type = 'password';
  toggle.setAttribute('aria-label', 'Tampilkan password');
  setPending(true);
});
window.addEventListener('pageshow', () => setPending(false));
