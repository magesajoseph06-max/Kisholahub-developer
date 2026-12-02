document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('fgBtn').addEventListener('click', doReset);
});

async function doReset() {
  const errBox = document.getElementById('fgError');
  errBox.classList.add('d-none');

  const identifier = document.getElementById('fgIdentifier').value.trim();
  const code = document.getElementById('fgCode').value.trim().toUpperCase();
  const password = document.getElementById('fgPassword').value;
  const confirm = document.getElementById('fgConfirm').value;

  if (!identifier || !code || !password) return showErr('Jaza sehemu zote zinazohitajika.');
  if (password.length < 8) return showErr('Nenosiri liwe na angalau herufi 8.');
  if (password !== confirm) return showErr('Manenosiri hayafanani.');

  const btn = document.getElementById('fgBtn');
  btn.disabled = true;
  try {
    const res = await api.post('auth/reset-password', { identifier, recovery_code: code, new_password: password });
    showRecoveryCodeModal(res.recovery_code, () => { window.location.href = 'login.php'; });
  } catch (e) {
    showErr(e.message || 'Imeshindikana kubadilisha nenosiri.');
  } finally {
    btn.disabled = false;
  }

  function showErr(msg) { errBox.textContent = msg; errBox.classList.remove('d-none'); }
}
