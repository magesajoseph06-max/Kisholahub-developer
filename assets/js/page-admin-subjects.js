document.addEventListener('DOMContentLoaded', () => {
  if (!auth.requireRole(['admin', 'super_admin'])) return;
  loadSubjects();
  document.getElementById('asBtn').addEventListener('click', addSubject);
});

async function loadSubjects() {
  const body = document.getElementById('subjectsBody');
  try {
    const subjects = await api.get('subjects');
    if (!subjects.length) { body.innerHTML = `<tr><td colspan="3" class="text-center text-muted">—</td></tr>`; return; }
    body.innerHTML = subjects.map((s) => `<tr><td><b>${esc(s.code)}</b></td><td>${esc(s.name)}</td><td>${s.material_count}</td></tr>`).join('');
  } catch (e) {
    body.innerHTML = `<tr><td colspan="3" class="text-center text-danger">${e.message}</td></tr>`;
  }
}

async function addSubject() {
  const errBox = document.getElementById('asErr');
  errBox.classList.add('d-none');
  const code = document.getElementById('asCode').value.trim();
  const name = document.getElementById('asName').value.trim();
  if (!code || !name) { errBox.textContent = 'Weka course code na jina la somo.'; errBox.classList.remove('d-none'); return; }

  const btn = document.getElementById('asBtn');
  btn.disabled = true;
  try {
    await api.post('subjects', { code, name, description: document.getElementById('asDesc').value.trim() });
    document.getElementById('asCode').value = '';
    document.getElementById('asName').value = '';
    document.getElementById('asDesc').value = '';
    loadSubjects();
  } catch (e) {
    errBox.textContent = e.message || 'Imeshindwa.';
    errBox.classList.remove('d-none');
  } finally {
    btn.disabled = false;
  }
}

function esc(s) { return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }
