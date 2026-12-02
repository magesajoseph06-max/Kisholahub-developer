document.addEventListener('DOMContentLoaded', () => {
  if (!auth.requireRole(['admin', 'super_admin'])) return;
  loadAnnouncements();
  document.getElementById('announcementBtn').addEventListener('click', createAnnouncement);
});

async function loadAnnouncements() {
  const rows = document.getElementById('announcementsBody');
  try {
    const announcements = await api.get('announcements/admin');
    if (!announcements.length) {
      rows.innerHTML = `<tr><td colspan="3" class="text-center text-muted">Bado hakuna matangazo.</td></tr>`;
      return;
    }
    rows.innerHTML = announcements.map((announcement) => `
      <tr>
        <td><b>${escapeAnnouncementHtml(announcement.title)}</b><div class="small text-muted text-break">${escapeAnnouncementHtml(announcement.body)}</div></td>
        <td><span class="badge ${announcement.status === 'published' ? 'text-bg-success' : 'text-bg-secondary'}">${announcement.status === 'published' ? 'Linaonekana' : 'Rasimu'}</span></td>
        <td class="text-nowrap">
          <button type="button" class="btn btn-sm btn-outline-primary me-1" data-toggle="${announcement.id}" data-status="${announcement.status === 'published' ? 'draft' : 'published'}">${announcement.status === 'published' ? 'Ficha' : 'Chapisha'}</button>
          <button type="button" class="btn btn-sm btn-outline-danger" data-delete="${announcement.id}">Futa</button>
        </td>
      </tr>`).join('');
    rows.querySelectorAll('[data-toggle]').forEach((button) => {
      button.addEventListener('click', () => setAnnouncementStatus(button.dataset.toggle, button.dataset.status));
    });
    rows.querySelectorAll('[data-delete]').forEach((button) => {
      button.addEventListener('click', () => deleteAnnouncement(button.dataset.delete));
    });
  } catch (e) {
    rows.innerHTML = `<tr><td colspan="3" class="text-center text-danger">${escapeAnnouncementHtml(e.message || 'Imeshindikana kupakia matangazo.')}</td></tr>`;
  }
}

async function createAnnouncement() {
  const error = document.getElementById('announcementErr');
  const success = document.getElementById('announcementOk');
  error.classList.add('d-none');
  success.classList.add('d-none');
  const title = document.getElementById('announcementTitle').value.trim();
  const body = document.getElementById('announcementBody').value.trim();
  if (!title || !body) {
    error.textContent = 'Weka kichwa na maelezo ya tangazo.';
    error.classList.remove('d-none');
    return;
  }

  const button = document.getElementById('announcementBtn');
  button.disabled = true;
  try {
    await api.post('announcements', {
      title,
      body,
      status: document.getElementById('announcementPublished').checked ? 'published' : 'draft',
    });
    document.getElementById('announcementTitle').value = '';
    document.getElementById('announcementBody').value = '';
    success.textContent = 'Tangazo limehifadhiwa.';
    success.classList.remove('d-none');
    await loadAnnouncements();
  } catch (e) {
    error.textContent = e.message || 'Imeshindikana kuhifadhi tangazo.';
    error.classList.remove('d-none');
  } finally {
    button.disabled = false;
  }
}

async function setAnnouncementStatus(id, status) {
  try {
    await api.put(`announcements/${id}/status`, { status });
    await loadAnnouncements();
  } catch (e) {
    showAnnouncementError(e.message || 'Imeshindikana kubadilisha hali ya tangazo.');
  }
}

async function deleteAnnouncement(id) {
  if (!window.confirm('Una uhakika unataka kufuta tangazo hili?')) return;
  try {
    await api.del(`announcements/${id}`);
    await loadAnnouncements();
  } catch (e) {
    showAnnouncementError(e.message || 'Imeshindikana kufuta tangazo.');
  }
}

function showAnnouncementError(message) {
  const error = document.getElementById('announcementErr');
  error.textContent = message;
  error.classList.remove('d-none');
}

function escapeAnnouncementHtml(value) {
  return String(value == null ? '' : value)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}
