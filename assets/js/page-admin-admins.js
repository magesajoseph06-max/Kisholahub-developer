document.addEventListener('DOMContentLoaded', () => {
  if (!auth.requireRole(['super_admin'])) return;
  loadAdmins();
  document.getElementById('aaBtn').addEventListener('click', addAdmin);
});

async function loadAdmins() {
  const body = document.getElementById('adminsBody');
  try {
    const admins = await api.get('admins');
    if (!admins.length) { body.innerHTML = `<tr><td colspan="5" class="text-center text-muted">—</td></tr>`; return; }
    body.innerHTML = admins.map((a) => `
      <tr>
        <td><b>${esc(a.full_name)}</b></td>
        <td>${esc(a.email)}</td>
        <td><span class="badge ${a.role === 'super_admin' ? 'text-bg-primary' : 'text-bg-secondary'}">${esc(a.role)}</span></td>
        <td><span class="badge ${a.status === 'active' ? 'text-bg-success' : 'text-bg-danger'}">${esc(a.status)}</span></td>
        <td>
          ${a.role === 'super_admin' ? '<span class="text-muted small">—</span>' : `
            <button class="btn btn-sm btn-outline-secondary" data-toggle="${a.id}" data-current="${a.status}">
              ${a.status === 'active' ? i18n.t('suspend') : i18n.t('activate')}
            </button>
            <button class="btn btn-sm btn-outline-danger" data-remove="${a.id}">${i18n.t('remove')}</button>
          `}
        </td>
      </tr>`).join('');

    body.querySelectorAll('[data-toggle]').forEach((btn) => {
      btn.addEventListener('click', () => toggleStatus(btn.getAttribute('data-toggle'), btn.getAttribute('data-current')));
    });
    body.querySelectorAll('[data-remove]').forEach((btn) => {
      btn.addEventListener('click', () => removeAdmin(btn.getAttribute('data-remove')));
    });
  } catch (e) {
    body.innerHTML = `<tr><td colspan="5" class="text-center text-danger">${e.message}</td></tr>`;
  }
}

async function toggleStatus(id, current) {
  const next = current === 'active' ? 'suspended' : 'active';
  try { await api.put(`admins/${id}/status`, { status: next }); loadAdmins(); } catch (e) { /* poa */ }
}
async function removeAdmin(id) {
  try { await api.del('admins/' + id); loadAdmins(); } catch (e) { /* poa */ }
}

async function addAdmin() {
  const errBox = document.getElementById('aaErr');
  errBox.classList.add('d-none');

  const fullName = document.getElementById('aaFullName').value.trim();
  const username = document.getElementById('aaUsername').value.trim();
  const email = document.getElementById('aaEmail').value.trim();
  const phone = document.getElementById('aaPhone').value.trim();
  const password = document.getElementById('aaPassword').value;

  if (!fullName || !username || !email || !password) { errBox.textContent = 'Jaza sehemu zote zinazohitajika.'; errBox.classList.remove('d-none'); return; }
  if (password.length < 8) { errBox.textContent = 'Nenosiri liwe na angalau herufi 8.'; errBox.classList.remove('d-none'); return; }

  const btn = document.getElementById('aaBtn');
  btn.disabled = true;
  try {
    const res = await api.post('admins', { full_name: fullName, username, email, phone, password });
    ['aaFullName','aaUsername','aaEmail','aaPhone','aaPassword'].forEach((id) => (document.getElementById(id).value = ''));
    loadAdmins();
    showRecoveryCodeModal(res.recovery_code, () => {});
  } catch (e) {
    errBox.textContent = e.message || 'Imeshindikana.';
    errBox.classList.remove('d-none');
  } finally {
    btn.disabled = false;
  }
}

function esc(s) { return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }
