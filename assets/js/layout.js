/**
 * Kila ukurasa una <nav id="siteNavbar">...</nav> na <footer id="siteFooter">...</footer>
 * yenye HTML tuli (Bootstrap). Script hii inajaza sehemu zinazobadilika tu:
 * logo, jina la mfumo, eneo la login/register au jina la mtumiaji, social links.
 */
window.kisholaSettings = null;

async function loadSiteSettings() {
  try {
    window.kisholaSettings = await api.get('settings');
  } catch (e) {
    window.kisholaSettings = {}; // backend haipatikani bado — endelea na maadili chaguo-msingi
  }
  paintBranding();
}

function paintBranding() {
  const s = window.kisholaSettings || {};
  document.querySelectorAll('.site-logo-img').forEach((el) => {
    if (s.logo_path) { el.src = api.fileUrl('branding', s.logo_path); el.classList.remove('d-none'); }
  });
  document.querySelectorAll('.site-logo-fallback').forEach((el) => {
    if (s.logo_path) el.classList.add('d-none');
  });
  document.querySelectorAll('.site-name-text').forEach((el) => { if (s.site_name) el.textContent = s.site_name; });

  const hero = document.querySelector('.hero-kishola');
  if (hero && s.background_path) {
    const url = api.fileUrl('branding', s.background_path);
    hero.style.backgroundImage = `linear-gradient(110deg, rgba(7,15,35,.68), rgba(20,36,81,.38)), url('${url}')`;
    hero.classList.add('has-background-image');
  }

  document.querySelectorAll('[data-social="facebook"]').forEach((el) => togglePresence(el, s.facebook_url));
  document.querySelectorAll('[data-social="instagram"]').forEach((el) => togglePresence(el, s.instagram_url));
  document.querySelectorAll('[data-social="youtube"]').forEach((el) => togglePresence(el, s.youtube_url));
  document.querySelectorAll('[data-social="whatsapp"]').forEach((el) => togglePresence(el, s.whatsapp, `https://wa.me/${s.whatsapp || ''}`));
  document.querySelectorAll('[data-contact="email"]').forEach((el) => { if (s.email) el.textContent = s.email; });
  document.querySelectorAll('[data-contact="phone"]').forEach((el) => { if (s.phone) el.textContent = s.phone; });
  document.querySelectorAll('[data-contact="address"]').forEach((el) => { if (s.address) el.textContent = s.address; });
}
function togglePresence(el, value, hrefOverride) {
  if (!value) { el.classList.add('d-none'); return; }
  el.classList.remove('d-none');
  el.href = hrefOverride || value;
}

function paintAuthArea() {
  const area = document.getElementById('authArea');
  if (!area) return;
  const user = auth.user();

  if (!user) {
    area.innerHTML = `
      <a class="btn btn-outline-light btn-sm me-2" href="login.php" data-i18n="login">Ingia</a>
      <a class="btn btn-primary btn-sm" href="register.php" data-i18n="register">Jisajili</a>`;
  } else {
    area.innerHTML = `
      <div class="dropdown user-menu">
        <button class="btn btn-sm btn-user-chip dropdown-toggle" data-bs-toggle="dropdown">
          <span class="avatar-sm">${(user.full_name || '?').charAt(0).toUpperCase()}</span>
          <span class="user-menu-name">${escapeHtml((user.full_name || '').split(' ')[0] || '')}</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li class="dropdown-heading">${escapeHtml(user.role === 'super_admin' ? 'Super Admin' : user.role === 'admin' ? 'Administrator' : 'Account')}</li>
          <li><a class="dropdown-item" href="dashboard.php"><span class="menu-icon">⌂</span><span data-i18n="dashboard">Dashibodi</span></a></li>
          <li><hr class="dropdown-divider"></li>
          <li><button class="dropdown-item dropdown-item-danger" id="logoutBtn"><span class="menu-icon">↪</span><span data-i18n="logout">Toka</span></button></li>
        </ul>
      </div>`;
    document.getElementById('logoutBtn')?.addEventListener('click', () => auth.logout());
  }

  // Menyu za role (admin/super_admin) — zilizowekwa hidden kwenye HTML kwa default
  document.querySelectorAll('.nav-authed').forEach((el) => el.classList.toggle('d-none', !user));
  document.querySelectorAll('.nav-admin-menu').forEach((el) => el.classList.toggle('d-none', !(user && (user.role === 'admin' || user.role === 'super_admin'))));
  document.querySelectorAll('.nav-super-admin').forEach((el) => el.classList.toggle('d-none', !(user && user.role === 'super_admin')));

  i18n.apply();
}

function escapeHtml(s) {
  return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
}

function wireLangToggle() {
  document.querySelectorAll('.lang-toggle').forEach((btn) => btn.addEventListener('click', () => i18n.toggle()));
}

document.addEventListener('DOMContentLoaded', () => {
  loadSiteSettings();
  paintAuthArea();
  wireLangToggle();
});
