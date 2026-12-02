let loginInProgress = false;

document.addEventListener('DOMContentLoaded', () => {
  showFlashIfAny();
  document.getElementById('loginForm').addEventListener('submit', (event) => {
    event.preventDefault();
    doLogin();
  });
});

function showFlashIfAny() {
  const raw = sessionStorage.getItem('kishola_flash');
  if (!raw) return;
  sessionStorage.removeItem('kishola_flash');
  try {
    const flash = JSON.parse(raw);
    const box = document.getElementById(flash.type === 'ok' ? 'loginOk' : 'loginError');
    box.textContent = flash.msg;
    box.classList.remove('d-none');
  } catch (e) { /* poa */ }
}

async function doLogin() {
  if (loginInProgress) return;

  const errBox = document.getElementById('loginError');
  const okBox = document.getElementById('loginOk');
  errBox.classList.add('d-none'); okBox.classList.add('d-none');

  const identifier = document.getElementById('loginIdentifier').value.trim();
  const password = document.getElementById('loginPassword').value;
  if (!identifier || !password) { errBox.textContent = 'Weka barua pepe/jina la mtumiaji na nenosiri.'; errBox.classList.remove('d-none'); return; }

  const btn = document.getElementById('loginBtn');
  loginInProgress = true;
  btn.disabled = true;
  try {
    await auth.login(identifier, password);
    window.location.href = 'dashboard.php';
  } catch (e) {
    errBox.textContent = e.message || 'Taarifa za kuingia si sahihi.';
    errBox.classList.remove('d-none');
  } finally {
    loginInProgress = false;
    btn.disabled = false;
  }
}
