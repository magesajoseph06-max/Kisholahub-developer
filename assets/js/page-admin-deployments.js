document.addEventListener('DOMContentLoaded', () => {
  if (!auth.requireRole(['admin', 'super_admin'])) return;
  loadAll();
});

async function loadAll() {
  const [projects, deploys] = await Promise.all([
    api.get('projects').catch(() => []),
    api.get('deployments').catch(() => []),
  ]);
  renderPendingProjects(projects);
  renderDeployAdminList(deploys);
}

function renderPendingProjects(projects) {
  const body = document.getElementById('pendingProjectsBody');
  if (!projects.length) { body.innerHTML = `<tr><td colspan="5" class="text-center text-muted">—</td></tr>`; return; }
  body.innerHTML = projects.map((p) => `
    <tr>
      <td><b>${esc(p.name)}</b><small class="d-block text-muted">#${esc(p.id)} · ${esc(p.created_at)}</small></td>
      <td>${esc(p.owner_name)}<small class="d-block text-muted">${esc(p.owner_email)}</small></td>
      <td class="small">
        <div><b>Kundi:</b> ${esc(p.category || '—')} · <b>Teknolojia:</b> ${esc(p.technology || '—')}</div>
        <div><b>Toleo:</b> ${esc(p.version || '—')} · <b>Database:</b> ${esc(p.db_type || '—')}</div>
        <div class="text-break"><b>Maelezo:</b> ${esc(p.description || '—')}</div>
        ${p.github_url ? `<div class="text-break"><b>GitHub:</b> ${esc(p.github_url)}</div>` : ''}
        <div class="mt-1">
          ${p.zip_path || p.sql_path || p.image_path
            ? `${projectFileButton(p, 'zip', p.zip_path, 'Pakua ZIP')}${projectFileButton(p, 'sql', p.sql_path, 'Pakua SQL')}${projectFileButton(p, 'image', p.image_path, 'Pakua picha')}`
            : '<span class="text-muted">Hakuna faili zilizopakiwa</span>'}
        </div>
      </td>
      <td>${statusBadgeHtml(p.status)}</td>
      <td>
        ${p.status === 'pending_review' ? `
          <button class="btn btn-sm btn-primary me-1" data-approve="${esc(p.id)}">✓ ${i18n.t('status_approved')}</button>
          <button class="btn btn-sm btn-outline-secondary" data-reject="${esc(p.id)}">✕ ${i18n.t('status_rejected')}</button>
        ` : ''}
      </td>
    </tr>`).join('');

  body.querySelectorAll('[data-download-file]').forEach((button) => {
    button.addEventListener('click', () => downloadProjectFile(button));
  });
  body.querySelectorAll('[data-approve]').forEach((b) => b.addEventListener('click', () => setProjectStatus(b.getAttribute('data-approve'), 'approved')));
  body.querySelectorAll('[data-reject]').forEach((b) => b.addEventListener('click', () => setProjectStatus(b.getAttribute('data-reject'), 'rejected')));
}

function projectFileButton(project, kind, path, label) {
  return path
    ? `<button type="button" class="btn btn-sm btn-outline-primary me-1 mb-1" data-download-file="${esc(project.id)}" data-file-type="${kind}" title="${esc(path)}">${label}</button>`
    : '';
}

async function downloadProjectFile(button) {
  button.disabled = true;
  try {
    await api.download(`projects/${button.dataset.downloadFile}/files/${button.dataset.fileType}`);
  } catch (e) {
    alert(e.message || 'Imeshindikana kupakua faili la mradi.');
  } finally {
    button.disabled = false;
  }
}

async function setProjectStatus(id, status) {
  try { await api.put(`projects/${id}/status`, { status }); loadAll(); } catch (e) { /* poa */ }
}

function renderDeployAdminList(deploys) {
  const wrap = document.getElementById('deployAdminList');
  if (!deploys.length) { wrap.innerHTML = `<div class="card p-4 text-center text-muted">—</div>`; return; }

  wrap.innerHTML = deploys.map((d) => `
    <div class="card p-3 mb-3" data-card="${d.id}">
      <div class="d-flex justify-content-between align-items-start mb-2">
        <div>
          <b>#${d.id} · ${esc(d.project_name)}</b>
          <div class="small text-muted">${esc(d.owner_name)} · ${esc(d.owner_email)} · ${esc(d.technology || '')}</div>
        </div>
        ${statusBadgeHtml(d.status)}
      </div>
      ${d.extra_notes ? `<p class="small mb-2"><b>Maelekezo:</b> ${esc(d.extra_notes)}</p>` : ''}
      <div class="row g-2">
        <div class="col-md-6">
          <label class="form-label small">Status</label>
          <select class="form-select form-select-sm" data-status="${d.id}">
            ${['pending','reviewing','processing','deployed','failed'].map((s) => `<option value="${s}" ${s === d.status ? 'selected' : ''}>${i18n.t('status_' + s)}</option>`).join('')}
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label small" data-i18n="live_url">Live URL</label>
          <input type="text" class="form-control form-control-sm" data-url="${d.id}" value="${esc(d.live_url || '')}">
        </div>
      </div>
      <div class="mb-2 mt-2">
        <label class="form-label small">Maoni ya admin</label>
        <textarea class="form-control form-control-sm" rows="2" data-notes="${d.id}">${esc(d.admin_notes || '')}</textarea>
      </div>
      <button class="btn btn-sm btn-primary" data-save="${d.id}" data-i18n="save_changes">Hifadhi mabadiliko</button>
    </div>`).join('');

  wrap.querySelectorAll('[data-save]').forEach((btn) => {
    btn.addEventListener('click', () => saveDeployment(btn.getAttribute('data-save')));
  });
}

async function saveDeployment(id) {
  const status = document.querySelector(`[data-status="${id}"]`).value;
  const live_url = document.querySelector(`[data-url="${id}"]`).value.trim();
  const admin_notes = document.querySelector(`[data-notes="${id}"]`).value.trim();
  try {
    await api.put('deployments/' + id, { status, live_url, admin_notes });
    loadAll();
  } catch (e) {
    alert(e.message || 'Imeshindikana kuhifadhi.');
  }
}

function esc(s) { return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }
