<?php
/**
 * Navbar inayoshirikiwa na kurasa zote. $activePage inaweza kuwekwa
 * kabla ya include hii ili kuonyesha link inayoendana kama "active".
 */
$activePage = $activePage ?? '';
?>
<div id="kisholaBoot"></div>

<nav class="navbar navbar-expand-lg navbar-dark navbar-kishola sticky-top">
  <div class="container-fluid px-3 px-lg-4">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
      <img class="site-logo-img d-none" alt="logo">
      <span class="brand-mark site-logo-fallback">KD</span>
      <span class="d-flex flex-column lh-1">
        <b class="site-name-text" style="font-size:.95rem">KISHOLA</b>
        <small style="font-size:.6rem;color:var(--cyan-400);letter-spacing:.08em">DEVELOPER HUB</small>
      </span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link <?= $activePage === 'home' ? 'active' : '' ?>" href="index.php" data-i18n="nav_home">Nyumbani</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#projects" data-i18n="nav_projects">Miradi</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#materials-search" data-i18n="nav_learn">Jifunze</a></li>
        <li class="nav-item nav-authed d-none"><a class="nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="dashboard.php" data-i18n="dashboard">Dashibodi</a></li>
        <li class="nav-item dropdown nav-admin-menu d-none">
          <a class="nav-link dropdown-toggle <?= str_starts_with($activePage, 'admin-') ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="admin-nav-dot"></span><span data-i18n="admin_console">Admin Console</span>
          </a>
          <ul class="dropdown-menu admin-dropdown-menu">
            <li class="dropdown-heading" data-i18n="admin_workspace">Workspace</li>
            <li><a class="dropdown-item <?= $activePage === 'admin-materials' ? 'active' : '' ?>" href="admin-materials.php"><span class="menu-icon">▦</span><span><b data-i18n="manage_materials">Materials</b><small data-i18n="admin_materials_hint">Manage learning files</small></span></a></li>
            <li><a class="dropdown-item <?= $activePage === 'admin-recovery' ? 'active' : '' ?>" href="admin-recovery.php"><span class="menu-icon">🔑</span><span><b>Account Recovery</b><small>Issue one-time reset codes</small></span></a></li>
            <li><a class="dropdown-item <?= $activePage === 'admin-announcements' ? 'active' : '' ?>" href="admin-announcements.php"><span class="menu-icon">📢</span><span><b>Matangazo</b><small>Chapisha taarifa homepage</small></span></a></li>
            <li><a class="dropdown-item <?= $activePage === 'admin-deployments' ? 'active' : '' ?>" href="admin-deployments.php"><span class="menu-icon">↗</span><span><b data-i18n="manage_deployments">Deployments</b><small data-i18n="admin_deployments_hint">Review delivery requests</small></span></a></li>
            <li class="nav-super-admin d-none"><hr class="dropdown-divider"></li>
            <li class="nav-super-admin d-none"><a class="dropdown-item <?= $activePage === 'admin-admins' ? 'active' : '' ?>" href="admin-admins.php"><span class="menu-icon">♙</span><span><b data-i18n="manage_admins">Admins</b><small data-i18n="admin_admins_hint">Manage team access</small></span></a></li>
            <li class="nav-super-admin d-none"><a class="dropdown-item <?= $activePage === 'admin-settings' ? 'active' : '' ?>" href="admin-settings.php"><span class="menu-icon">⚙</span><span><b data-i18n="site_settings">Settings</b><small data-i18n="admin_settings_hint">Brand and site controls</small></span></a></li>
          </ul>
        </li>
      </ul>

      <button type="button" class="btn btn-sm lang-toggle me-2">
        <span class="lang-toggle-label">EN</span>
      </button>

      <div id="authArea" class="d-flex align-items-center"></div>
    </div>
  </div>
</nav>
