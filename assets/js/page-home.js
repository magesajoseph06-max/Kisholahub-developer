document.addEventListener('DOMContentLoaded', async () => {
  loadAnnouncements();
  loadSubjectsDropdown();
  loadProjects();
  loadStats();

  // Ikiwa umefika na ?search=... kutoka header search, jaza na tafuta.
  const params = new URLSearchParams(window.location.search);
  const q = params.get('search');
  if (q !== null) document.getElementById('matSearchInput').value = q;
  searchMaterials();

  document.getElementById('matSearchBtn').addEventListener('click', searchMaterials);
  document.getElementById('matSearchInput').addEventListener('keydown', (e) => { if (e.key === 'Enter') searchMaterials(); });
  document.getElementById('matSubjectSelect').addEventListener('change', searchMaterials);
  document.getElementById('matTypeSelect').addEventListener('change', searchMaterials);
});

async function loadAnnouncements() {
  const section = document.getElementById('announcements');
  const list = document.getElementById('announcementList');
  try {
    const announcements = await api.get('announcements');
    if (!announcements.length) {
      section.classList.add('d-none');
      return;
    }
    list.innerHTML = announcements.map((announcement) => `
      <div class="col-12">
        <article class="announcement-card">
          <div class="announcement-icon" aria-hidden="true">📢</div>
          <div class="announcement-content">
            <h3 class="h5 mb-2">${escapeHtml(announcement.title)}</h3>
            <p class="announcement-body mb-3">${escapeHtml(announcement.body)}</p>
            <small class="announcement-date">${formatUploadDate(announcement.published_at)}</small>
          </div>
        </article>
      </div>`).join('');
  } catch (e) {
    list.innerHTML = `<div class="col-12"><p class="alert alert-danger mb-0">${escapeHtml(e.message || 'Matangazo hayapatikani kwa sasa.')}</p></div>`;
  }
}

async function loadSubjectsDropdown() {
  try {
    const subjects = await api.get('subjects');
    const select = document.getElementById('matSubjectSelect');
    const allOpt = `<option value="" data-i18n="all_subjects">${i18n.t('all_subjects')}</option>`;
    select.innerHTML = allOpt + subjects.map((s) => `<option value="${s.code}">${s.code} — ${escapeHtml(s.name)}</option>`).join('');
  } catch (e) {
    const select = document.getElementById('matSubjectSelect');
    select.innerHTML = `<option value="">${i18n.t('subjects_unavailable')}</option>`;
    select.disabled = true;
  }
}

async function loadProjects() {
  const grid = document.getElementById('projectGrid');
  try {
    const projects = await api.get('projects/showcase', { limit: 6 });
    if (!projects.length) { grid.innerHTML = `<p class="col-12 text-center text-muted">—</p>`; return; }
    grid.innerHTML = projects.map((p) => `
      <div class="col-12 col-md-6 col-xl-4">
        <div class="card project-glass-card h-100">
          <div class="project-cover${p.image_path ? ' has-project-image' : ''}">${p.image_path ? `<img src="${api.fileUrl('projects', p.image_path)}" alt="${escapeHtml(p.name)}" loading="lazy" decoding="async">` : `<span>${escapeHtml((p.name || '').slice(0, 2).toUpperCase())}</span>`}</div>
          <div class="card-body">
            <span class="badge text-bg-light mb-2">${escapeHtml(p.category || '—')}</span>
            <h3 class="h6">${escapeHtml(p.name)}</h3>
            <span class="tech-badge mb-2">${escapeHtml(p.technology || 'Code')}</span>
            <p class="project-owner small mb-2">${i18n.t('by')} ${escapeHtml(p.owner_name || '')}</p>
            <p class="project-description small">${escapeHtml(p.description || '')}</p>
            ${renderLiveUrl(p.live_url)}
          </div>
        </div>
      </div>`).join('');
  } catch (e) {
    grid.innerHTML = `<p class="col-12 text-center text-danger">${escapeHtml(e.message || i18n.t('projects_unavailable'))}</p>`;
  }
}

async function loadStats() {
  try {
    const s = await api.get('stats');
    document.getElementById('statUsers').textContent = s.registered_users;
    document.getElementById('statProjects').textContent = s.projects_uploaded;
    document.getElementById('statDeployments').textContent = s.deployment_requests;
    document.getElementById('statMaterials').textContent = s.learning_materials;
  } catch (e) {
    document.getElementById('statsError').textContent = e.message || i18n.t('stats_unavailable');
    document.getElementById('statsError').classList.remove('d-none');
  }
}

async function searchMaterials() {
  const list = document.getElementById('materialList');
  list.innerHTML = `<div class="list-group-item text-center text-muted py-4">…</div>`;
  try {
    const materials = await api.get('materials', {
      search: document.getElementById('matSearchInput').value.trim(),
      subject: document.getElementById('matSubjectSelect').value,
      type: document.getElementById('matTypeSelect').value,
    });
    if (!materials.length) {
      list.innerHTML = `<div class="list-group-item text-center text-muted py-4" data-i18n="no_results">${i18n.t('no_results')}</div>`;
      return;
    }
    const typeLabel = { past_paper: 'type_past_paper', notes: 'type_notes', material: 'type_material', assignment: 'type_assignment' };
    list.innerHTML = materials.map((m) => {
      const viewLabel = m.type === 'past_paper' ? 'question_file' : m.type === 'notes' ? 'view_notes' : 'view_file';
      return `
      <article class="list-group-item material-item">
        <div class="material-info">
          <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
            <span class="material-subject">${escapeHtml(m.subject_code)}</span>
            <span class="material-kind" data-i18n="${typeLabel[m.type] || 'type_material'}">${i18n.t(typeLabel[m.type] || 'type_material')}</span>
          </div>
          <b class="material-title">${escapeHtml(m.title)}</b>
          <small class="material-meta">${escapeHtml(m.subject_name)}${m.year ? ' · ' + escapeHtml(m.year) : ''}</small>
          <small class="material-uploaded"><span data-i18n="uploaded_on">${i18n.t('uploaded_on')}</span> ${formatUploadDate(m.created_at)}</small>
        </div>
        <div class="material-actions">
          <a class="btn btn-sm btn-material-question" data-i18n="${viewLabel}" href="${buildUrl(`materials/${m.id}/view`)}" target="_blank" rel="noopener">${i18n.t(viewLabel)}</a>
          ${m.has_answers ? `<a class="btn btn-sm btn-material-answer" data-i18n="view_answers" href="${buildUrl(`materials/${m.id}/answers/view`)}" target="_blank" rel="noopener">${i18n.t('view_answers')}</a>` : (m.type === 'past_paper' ? `<span class="material-no-answer" data-i18n="answer_not_uploaded">${i18n.t('answer_not_uploaded')}</span>` : '')}
        </div>
      </article>`;
    }).join('');
    i18n.apply(list);
  } catch (e) {
    list.innerHTML = `<div class="list-group-item text-center text-danger py-4">${escapeHtml(e.message || i18n.t('materials_unavailable'))}</div>`;
  }
}

function formatUploadDate(value) {
  const date = new Date(String(value || '').replace(' ', 'T'));
  if (Number.isNaN(date.getTime())) return '—';
  return new Intl.DateTimeFormat(i18n.lang() === 'sw' ? 'sw-TZ' : 'en', {
    dateStyle: 'medium',
    timeStyle: 'short',
  }).format(date);
}

function escapeHtml(s) {
  return String(s == null ? '' : s)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

function renderLiveUrl(value) {
  const liveUrl = String(value || '').trim();
  if (!liveUrl) return '';

  let link = escapeHtml(liveUrl);
  try {
    const hasProtocol = /^[a-z][a-z\d+.-]*:/i.test(liveUrl);
    const parsedUrl = new URL(hasProtocol ? liveUrl : `https://${liveUrl}`);
    if (parsedUrl.protocol === 'http:' || parsedUrl.protocol === 'https:') {
      link = `<a href="${escapeHtml(parsedUrl.href)}" target="_blank" rel="noopener noreferrer">${escapeHtml(liveUrl)}</a>`;
    }
  } catch (e) {
    // Keep an invalid legacy value visible, but do not render it as a link.
  }

  return `<p class="project-live-url small mb-0"><b>${i18n.t('live_url')}:</b> ${link}</p>`;
}
