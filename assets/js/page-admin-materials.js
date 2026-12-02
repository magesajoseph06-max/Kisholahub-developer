document.addEventListener('DOMContentLoaded', () => {
  if (!auth.requireRole(['admin', 'super_admin'])) return;
  loadSubjects();
  loadMaterials();
  document.getElementById('amBtn').addEventListener('click', doUpload);
  document.getElementById('amType').addEventListener('change', toggleFieldsByType);
  toggleFieldsByType();
});

function toggleFieldsByType() {
  const isPastPaper = document.getElementById('amType').value === 'past_paper';
  document.getElementById('amYearWrap').style.display = isPastPaper ? 'block' : 'none';
  document.getElementById('amAnswerWrap').style.display = isPastPaper ? 'block' : 'none';
  document.getElementById('amFileLabel').textContent = i18n.t(isPastPaper ? 'question_file' : 'file');
}

async function loadSubjects() {
  try {
    const subjects = await api.get('subjects');
    document.getElementById('amSubject').innerHTML = subjects.map((s) => `<option value="${s.id}">${esc(s.code)} — ${esc(s.name)}</option>`).join('');
  } catch (e) {
    document.getElementById('amSubject').innerHTML = `<option value="">${esc(e.message || i18n.t('subjects_unavailable'))}</option>`;
    document.getElementById('amSubject').disabled = true;
    showUploadError(e.message || i18n.t('subjects_unavailable'));
  }
}

async function loadMaterials() {
  const body = document.getElementById('materialsBody');
  try {
    const materials = await api.get('materials/admin');
    if (!materials.length) { body.innerHTML = `<tr><td colspan="4" class="text-center text-muted">—</td></tr>`; return; }
    const typeLabel = { past_paper: 'type_past_paper', notes: 'type_notes', material: 'type_material', assignment: 'type_assignment' };
    body.innerHTML = materials.map((m) => `
      <tr>
        <td><b>${esc(m.title)}</b></td>
        <td>${esc(m.subject_code)}</td>
        <td>${i18n.t(typeLabel[m.type] || 'type_material')}</td>
        <td><button class="btn btn-sm btn-outline-danger" data-remove="${m.id}" data-i18n="remove">Ondoa</button></td>
      </tr>`).join('');
    body.querySelectorAll('[data-remove]').forEach((btn) => {
      btn.addEventListener('click', () => removeMaterial(btn.getAttribute('data-remove')));
    });
  } catch (e) {
    body.innerHTML = `<tr><td colspan="4" class="text-center text-danger">${esc(e.message || i18n.t('materials_unavailable'))}</td></tr>`;
  }
}

async function removeMaterial(id) {
  try { await api.del('materials/' + id); await loadMaterials(); } catch (e) {
    showUploadError(e.message || i18n.t('remove_failed'));
  }
}

async function doUpload() {
  const errBox = document.getElementById('amErr');
  const okBox = document.getElementById('amOk');
  errBox.classList.add('d-none'); okBox.classList.add('d-none');

  const subjectId = document.getElementById('amSubject').value;
  const title = document.getElementById('amTitle').value.trim();
  const file = document.getElementById('amFile').files[0];
  if (!subjectId || !title || !file) { errBox.textContent = i18n.t('material_fields_required'); errBox.classList.remove('d-none'); return; }

  const form = new FormData();
  form.append('subject_id', subjectId);
  form.append('type', document.getElementById('amType').value);
  form.append('title', title);
  form.append('year', document.getElementById('amYear').value.trim());
  form.append('file', file);
  const answerFile = document.getElementById('amAnswerFile').files[0];
  if (answerFile) form.append('answer_file', answerFile);

  const btn = document.getElementById('amBtn');
  btn.disabled = true;
  try {
    await api.postForm('materials', form);
    okBox.textContent = i18n.t('upload_published_now');
    okBox.classList.remove('d-none');
    document.getElementById('amTitle').value = '';
    document.getElementById('amYear').value = '';
    document.getElementById('amFile').value = '';
    document.getElementById('amAnswerFile').value = '';
    await loadMaterials();
  } catch (e) {
    errBox.textContent = e.message || 'Imeshindikana kupakia.';
    errBox.classList.remove('d-none');
  } finally {
    btn.disabled = false;
  }
}

function showUploadError(message) {
  const errBox = document.getElementById('amErr');
  errBox.textContent = message;
  errBox.classList.remove('d-none');
}

function esc(s) { return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }
