document.addEventListener('DOMContentLoaded', () => {
  if (!auth.requireRole(['admin', 'super_admin'])) return;
  loadRecoveryUsers();
  loadRecoveryHistory();
  document.getElementById('copyRecoveryCode').addEventListener('click', copyRecoveryCode);
});

async function loadRecoveryUsers() {
  const rows = document.getElementById('recoveryUsersBody');
  try {
    const users = await api.get('account-recovery/users');
    if (!users.length) {
      rows.innerHTML = `<tr><td colspan="5" class="text-center text-muted">Hakuna akaunti za kuonyesha.</td></tr>`;
      return;
    }
    rows.innerHTML = users.map((user) => `
      <tr>
        <td><b>${escapeRecoveryHtml(user.full_name)}</b></td>
        <td>${escapeRecoveryHtml(user.email)}<small class="d-block text-muted">${escapeRecoveryHtml(user.username)}</small></td>
        <td><span class="badge text-bg-secondary">${escapeRecoveryHtml(user.role)}</span></td>
        <td><span class="badge ${user.status === 'active' ? 'text-bg-success' : 'text-bg-danger'}">${escapeRecoveryHtml(user.status)}</span></td>
        <td><button type="button" class="btn btn-sm btn-outline-primary" data-issue="${user.id}" ${user.status !== 'active' ? 'disabled' : ''}>Toa reset code</button></td>
      </tr>`).join('');
    rows.querySelectorAll('[data-issue]').forEach((button) => {
      button.addEventListener('click', () => issueRecoveryCode(button));
    });
  } catch (e) {
    rows.innerHTML = `<tr><td colspan="5" class="text-center text-danger">${escapeRecoveryHtml(e.message || 'Imeshindikana kupakia akaunti.')}</td></tr>`;
  }
}

async function loadRecoveryHistory() {
  const rows = document.getElementById('recoveryHistoryBody');
  try {
    const history = await api.get('account-recovery/history');
    if (!history.length) {
      rows.innerHTML = `<tr><td colspan="6" class="text-center text-muted">Hakuna recovery code zilizotolewa.</td></tr>`;
      return;
    }
    rows.innerHTML = history.map((entry) => `
      <tr>
        <td>${escapeRecoveryHtml(entry.user_name)}<small class="d-block text-muted">${escapeRecoveryHtml(entry.user_email)}</small></td>
        <td>${escapeRecoveryHtml(entry.issued_by_name || 'Admin aliyeondolewa')}</td>
        <td>${escapeRecoveryHtml(entry.created_at)}</td>
        <td>${escapeRecoveryHtml(entry.expires_at)}</td>
        <td>${escapeRecoveryHtml(entry.used_at || '—')}</td>
        <td><span class="badge ${entry.status === 'active' ? 'text-bg-success' : 'text-bg-secondary'}">${escapeRecoveryHtml(entry.status)}</span></td>
      </tr>`).join('');
  } catch (e) {
    rows.innerHTML = `<tr><td colspan="6" class="text-center text-danger">${escapeRecoveryHtml(e.message || 'Imeshindikana kupakia historia.')}</td></tr>`;
  }
}

async function issueRecoveryCode(button) {
  const error = document.getElementById('recoveryError');
  const result = document.getElementById('recoveryResult');
  error.classList.add('d-none');
  result.classList.add('d-none');
  button.disabled = true;
  try {
    const response = await api.post(`account-recovery/${button.dataset.issue}`, {});
    document.getElementById('recoveryCode').textContent = response.recovery_code;
    result.classList.remove('d-none');
    await loadRecoveryHistory();
    result.scrollIntoView({ behavior: 'smooth', block: 'center' });
  } catch (e) {
    error.textContent = e.message || 'Imeshindikana kutoa recovery code.';
    error.classList.remove('d-none');
  } finally {
    button.disabled = false;
  }
}

async function copyRecoveryCode() {
  const code = document.getElementById('recoveryCode').textContent;
  const button = document.getElementById('copyRecoveryCode');
  try {
    await navigator.clipboard.writeText(code);
    button.textContent = 'Imenakiliwa';
    setTimeout(() => { button.textContent = 'Nakili code'; }, 2000);
  } catch (e) {
    document.getElementById('recoveryError').textContent = 'Imeshindikana kunakili. Tafadhali nakili code mwenyewe.';
    document.getElementById('recoveryError').classList.remove('d-none');
  }
}

function escapeRecoveryHtml(value) {
  return String(value == null ? '' : value)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}
