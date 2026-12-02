<footer class="site-footer text-light pt-5 pb-3 mt-5">
  <div class="container">
    <div class="row gy-4 pb-4">
      <div class="col-lg-4">
        <a class="navbar-brand d-flex align-items-center gap-2 text-white" href="index.php">
          <img class="site-logo-img d-none" alt="logo">
          <span class="brand-mark site-logo-fallback">KD</span>
          <span class="d-flex flex-column lh-1">
            <b class="site-name-text" style="font-size:.95rem">KISHOLA</b>
            <small style="font-size:.6rem;color:var(--cyan-400);letter-spacing:.08em">DEVELOPER HUB</small>
          </span>
        </a>
        <p class="small text-white-50 mt-2" data-i18n="footer_tagline">Jifunze Leo, Jenga Kesho.</p>
      </div>
      <div class="col-lg-2 col-6">
        <h6 class="text-white-50 small text-uppercase mb-3">Menu</h6>
        <ul class="list-unstyled small">
          <li class="mb-2"><a class="text-white-50 text-decoration-none" href="index.php" data-i18n="nav_home">Nyumbani</a></li>
          <li class="mb-2"><a class="text-white-50 text-decoration-none" href="index.php#projects" data-i18n="nav_projects">Miradi</a></li>
          <li class="mb-2"><a class="text-white-50 text-decoration-none" href="index.php#materials-search" data-i18n="nav_learn">Jifunze</a></li>
        </ul>
      </div>
      <div class="col-lg-3 col-6">
        <h6 class="text-white-50 small text-uppercase mb-3">Social</h6>
        <ul class="list-unstyled small">
          <li class="mb-2"><a class="text-white-50 text-decoration-none d-none" data-social="facebook" target="_blank" rel="noopener">Facebook</a></li>
          <li class="mb-2"><a class="text-white-50 text-decoration-none d-none" data-social="instagram" target="_blank" rel="noopener">Instagram</a></li>
          <li class="mb-2"><a class="text-white-50 text-decoration-none d-none" data-social="youtube" target="_blank" rel="noopener">YouTube</a></li>
          <li class="mb-2"><a class="text-white-50 text-decoration-none d-none" data-social="whatsapp" target="_blank" rel="noopener">WhatsApp</a></li>
        </ul>
      </div>
      <div class="col-lg-3 col-6">
        <h6 class="text-white-50 small text-uppercase mb-3">Contact</h6>
        <ul class="list-unstyled small text-white-50">
          <li class="mb-2" data-contact="email"></li>
          <li class="mb-2" data-contact="phone"></li>
          <li class="mb-2" data-contact="address"></li>
        </ul>
      </div>
    </div>
    <div class="border-top border-secondary pt-3 d-flex justify-content-between flex-wrap gap-2 small text-white-50">
      <span>© <?= date('Y') ?> <span class="site-name-text">Kishola Developer Hub</span>. <span data-i18n="footer_rights">Haki zote zimehifadhiwa.</span></span>
    </div>
  </div>
</footer>

<div id="rcModalMount"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/api.js?v=20261120-1"></script>
<script src="assets/js/auth.js?v=20261028-3"></script>
<script src="assets/js/i18n.js"></script>
<script src="assets/js/recovery-modal.js"></script>
<script src="assets/js/status.js"></script>
<script src="assets/js/layout.js"></script>
<script src="assets/js/loading.js"></script>
<?php if (!empty($pageScript)): ?>
<script src="assets/js/<?= htmlspecialchars($pageScript) ?>?v=20261120-1"></script>
<?php endif; ?>
