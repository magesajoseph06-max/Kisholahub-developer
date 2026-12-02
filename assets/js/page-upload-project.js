document.addEventListener('DOMContentLoaded', () => {
  if (!auth.requireAuth('register.php')) return;
  document.getElementById('upBtn').addEventListener('click', doUpload);
  document.getElementById('upImage').addEventListener('change', previewImage);
});

function previewImage() {
  const file = document.getElementById('upImage').files[0];
  const preview = document.getElementById('upImagePreview');
  if (!file) {
    preview.classList.add('d-none');
    preview.removeAttribute('src');
    return;
  }
  preview.src = URL.createObjectURL(file);
  preview.classList.remove('d-none');
}

async function doUpload() {
  const errBox = document.getElementById('upErr');
  errBox.classList.add('d-none');

  const name = document.getElementById('upName').value.trim();
  const description = document.getElementById('upDescription').value.trim();
  if (!name || !description) { errBox.textContent = 'Weka jina na maelezo ya mradi.'; errBox.classList.remove('d-none'); return; }

  const form = new FormData();
  form.append('name', name);
  form.append('category', document.getElementById('upCategory').value.trim());
  form.append('description', description);
  form.append('technology', document.getElementById('upTechnology').value.trim());
  form.append('version', document.getElementById('upVersion').value.trim() || '1.0.0');
  form.append('github_url', document.getElementById('upGithub').value.trim());
  const zip = document.getElementById('upZip').files[0];
  const sql = document.getElementById('upSql').files[0];
  const image = document.getElementById('upImage').files[0];
  if (zip) form.append('zip', zip);
  if (sql) form.append('sql', sql);
  if (image) form.append('image', image);

  const btn = document.getElementById('upBtn');
  btn.disabled = true;
  try {
    await api.postForm('projects', form);
    URL.revokeObjectURL(document.getElementById('upImagePreview').src);
    window.location.href = 'dashboard.php';
  } catch (e) {
    errBox.textContent = e.message || 'Imeshindikana kupakia mradi.';
    errBox.classList.remove('d-none');
  } finally {
    btn.disabled = false;
  }
}
