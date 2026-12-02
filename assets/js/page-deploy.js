document.addEventListener('DOMContentLoaded', () => {
  if (!auth.requireAuth()) return;
  loadDeployData();
  document.getElementById('deploySubmitBtn').addEventListener('click', submitDeployment);
});

async function loadDeployData() {
  const [projects, deploys] = await Promise.all([
    api.get('projects/mine').catch(() => []),
    api.get('deployments/mine').catch(() => []),
  ]);
  renderProjectSelect(projects);
  renderDeployList(deploys);
}

function renderProjectSelect(projects) {
  const approved = projects.filter((p) => p.status === 'approved');
  const select = document.getElementById('deployProjectSelect');
  const hint = document.getElementById('deployNoProjectsHint');
  if (!approved.length) {
    select.innerHTML = '<option value="">—</option>';
    select.disabled = true;
    hint.style.display = 'block';
    return;
  }
  select.disabled = false;
  hint.style.display = 'none';
  select.innerHTML = approved.map((p) => `<option value="${p.id}">${esc(p.name)}</option>`).join('');
}

function renderDeployList(deploys) {
  const wrap = document.getElementById('deployList');
  if (!deploys.length) { wrap.innerHTML = `<div class="card p-4 text-center text-muted">—</div>`; return; }

  wrap.innerHTML = deploys.map((d) => {
    if (d.status === 'failed') {
      return `<div class="card p-3 mb-3">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <div><b>${esc(d.project_name)}</b><div class="small text-muted">${esc(d.updated_at)}</div></div>
          ${statusBadgeHtml(d.status)}
        </div>
        <p class="small mb-0">Sababu: ${esc(d.admin_notes || 'Haijaelezwa na admin bado.')}</p>
      </div>`;
    }
    const urlLine = d.status === 'deployed' && d.live_url
      ? `<p class="small mb-1">🔗 <a href="${esc(d.live_url)}" target="_blank">${esc(d.live_url)}</a></p>` : '';
    const notesLine = d.admin_notes ? `<p class="small text-muted mb-0">${esc(d.admin_notes)}</p>` : '';
    return `<div class="card p-3 mb-3">
      <div class="d-flex justify-content-between align-items-start mb-2">
        <div><b>${esc(d.project_name)}</b><div class="small text-muted">${esc(d.technology || '')}</div></div>
        ${statusBadgeHtml(d.status)}
      </div>
      ${urlLine}${notesLine}
    </div>`;
  }).join('');
}

async function submitDeployment() {
  const errBox = document.getElementById('deployErr');
  errBox.classList.add('d-none');

  const projectId = document.getElementById('deployProjectSelect').value;
  if (!projectId) { errBox.textContent = 'Chagua mradi ulioidhinishwa.'; errBox.classList.remove('d-none'); return; }

  const btn = document.getElementById('deploySubmitBtn');
  btn.disabled = true;
  try {
    await api.post('deployments', {
      project_id: Number(projectId),
      hosting_type: document.getElementById('deployHosting').value,
      domain_preference: document.getElementById('deployDomain').value.trim(),
      extra_notes: document.getElementById('deployNotes').value.trim(),
    });
    document.getElementById('deployDomain').value = '';
    document.getElementById('deployNotes').value = '';
    loadDeployData();
  } catch (e) {
    errBox.textContent = e.message || 'Imeshindikana kutuma ombi.';
    errBox.classList.remove('d-none');
  } finally {
    btn.disabled = false;
  }
}

function esc(s) { return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }
