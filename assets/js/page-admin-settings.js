document.addEventListener('DOMContentLoaded', () => {
  if (!auth.requireRole(['super_admin'])) return;
  loadSettings();
  document.getElementById('brandBtn').addEventListener('click', saveBranding);
  document.getElementById('contactBtn').addEventListener('click', saveContact);
});

async function loadSettings() {
  try {
    const s = await api.get('settings');
    document.getElementById('siteName').value = s.site_name || '';
    document.getElementById('heroHeadline').value = s.hero_headline || '';
    document.getElementById('heroSub').value = s.hero_subheadline || '';
    document.getElementById('setPhone').value = s.phone || '';
    document.getElementById('setWhatsapp').value = s.whatsapp || '';
    document.getElementById('setEmail').value = s.email || '';
    document.getElementById('setFacebook').value = s.facebook_url || '';
    document.getElementById('setInstagram').value = s.instagram_url || '';
    document.getElementById('setYoutube').value = s.youtube_url || '';
    document.getElementById('setAddress').value = s.address || '';

    if (s.logo_path) { const el = document.getElementById('logoPreview'); el.src = api.fileUrl('branding', s.logo_path); el.classList.remove('d-none'); }
    if (s.background_path) { const el = document.getElementById('bgPreview'); el.src = api.fileUrl('branding', s.background_path); el.classList.remove('d-none'); }
  } catch (e) { /* poa */ }
}

async function saveBranding() {
  const errBox = document.getElementById('brandErr');
  const okBox = document.getElementById('brandOk');
  errBox.classList.add('d-none'); okBox.classList.add('d-none');

  const logo = document.getElementById('logoFile').files[0];
  const bg = document.getElementById('bgFile').files[0];
  if (!logo && !bg) { errBox.textContent = 'Chagua logo au background kwanza.'; errBox.classList.remove('d-none'); return; }

  const form = new FormData();
  if (logo) form.append('logo', logo);
  if (bg) form.append('background', bg);

  const btn = document.getElementById('brandBtn');
  btn.disabled = true;
  try {
    await api.postForm('settings/branding', form);
    okBox.textContent = 'Picha zimesasishwa.';
    okBox.classList.remove('d-none');
    document.getElementById('logoFile').value = '';
    document.getElementById('bgFile').value = '';
    loadSettings();
    loadSiteSettings(); // sasisha navbar/footer papo hapo
  } catch (e) {
    errBox.textContent = e.message || 'Imeshindikana.';
    errBox.classList.remove('d-none');
  } finally {
    btn.disabled = false;
  }
}

async function saveContact() {
  const errBox = document.getElementById('contactErr');
  const okBox = document.getElementById('contactOk');
  errBox.classList.add('d-none'); okBox.classList.add('d-none');

  const btn = document.getElementById('contactBtn');
  btn.disabled = true;
  try {
    await api.put('settings', {
      site_name: document.getElementById('siteName').value.trim(),
      hero_headline: document.getElementById('heroHeadline').value.trim(),
      hero_subheadline: document.getElementById('heroSub').value.trim(),
      phone: document.getElementById('setPhone').value.trim(),
      whatsapp: document.getElementById('setWhatsapp').value.trim(),
      email: document.getElementById('setEmail').value.trim(),
      facebook_url: document.getElementById('setFacebook').value.trim(),
      instagram_url: document.getElementById('setInstagram').value.trim(),
      youtube_url: document.getElementById('setYoutube').value.trim(),
      address: document.getElementById('setAddress').value.trim(),
    });
    okBox.textContent = 'Mipangilio imehifadhiwa.';
    okBox.classList.remove('d-none');
    loadSiteSettings();
  } catch (e) {
    errBox.textContent = e.message || 'Imeshindikana.';
    errBox.classList.remove('d-none');
  } finally {
    btn.disabled = false;
  }
}
