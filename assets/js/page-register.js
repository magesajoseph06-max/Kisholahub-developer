document.addEventListener('DOMContentLoaded', () => {
  if (auth.isAuthenticated()) { window.location.href = 'dashboard.php'; return; }
  document.getElementById('registerForm').addEventListener('submit', (event) => {
    event.preventDefault();
    doRegister();
  });
});

async function doRegister() {
  const errBox = document.getElementById('regError');
  errBox.classList.add('d-none');

  const fullName = document.getElementById('regFullName').value.trim();
  const username = document.getElementById('regUsername').value.trim();
  const email = document.getElementById('regEmail').value.trim();
  const phone = document.getElementById('regPhone').value.trim();
  const password = document.getElementById('regPassword').value;
  const confirm = document.getElementById('regConfirm').value;

  if (!document.getElementById('registerForm').checkValidity()) return showErr('Jaza taarifa zote kwa usahihi, kisha jaribu tena.');
  if (!fullName || !username || !email || !phone || !password || !confirm) return showErr('Jaza sehemu zote zinazohitajika.');
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return showErr('Barua pepe si sahihi.');
  if (username.length < 3) return showErr('Jina la mtumiaji liwe na angalau herufi 3.');
  if (password.length < 8) return showErr('Nenosiri liwe na angalau herufi 8.');
  if (password !== confirm) return showErr('Manenosiri hayafanani.');

  const btn = document.getElementById('regBtn');
  btn.disabled = true;
  try {
    const res = await auth.register({ full_name: fullName, username, email, phone, password });
    showRecoveryCodeModal(res.recovery_code, () => { window.location.href = 'dashboard.php'; });
  } catch (e) {
    showErr(e.message || 'Imeshindikana kusajili. Hakikisha server na database vinafanya kazi.');
  } finally {
    btn.disabled = false;
  }

  function showErr(msg) { errBox.textContent = msg; errBox.classList.remove('d-none'); }
}
