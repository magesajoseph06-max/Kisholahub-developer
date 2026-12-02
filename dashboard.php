<?php require_once __DIR__ . '/partials/auth-guard.php'; require_page_auth(); $activePage = 'dashboard'; $pageScript = 'page-dashboard.js'; ?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashibodi — Kishola Developer Hub</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<style>body{font-family:'Inter',sans-serif}h1,h2,h3,h4,.navbar-brand b{font-family:'Sora',sans-serif}</style>
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<section class="container py-4" id="studentDashboard">
  <div class="page-intro">
    <div><h2 class="h4" id="dashGreeting" data-i18n="dashboard">Dashibodi</h2><p>Control center ya miradi na deployment zako.</p></div>
    <a class="btn btn-primary" href="upload-project.php" data-i18n="upload_project">Pakia Mradi</a>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="card p-3 text-center"><b class="fs-4" id="statMineProjects">0</b><div class="small text-muted" data-i18n="my_projects">Miradi Yangu</div></div></div>
    <div class="col-6 col-md-3"><div class="card p-3 text-center"><b class="fs-4" id="statApproved">0</b><div class="small text-muted" data-i18n="status_approved">Imeidhinishwa</div></div></div>
    <div class="col-6 col-md-3"><div class="card p-3 text-center"><b class="fs-4" id="statMineDeploys">0</b><div class="small text-muted" data-i18n="my_deployments">Deployment Zangu</div></div></div>
    <div class="col-6 col-md-3"><div class="card p-3 text-center"><b class="fs-4" id="statDeployed">0</b><div class="small text-muted" data-i18n="status_deployed">Imesambazwa</div></div></div>
  </div>

  <div class="row g-3">
    <div class="col-lg-6">
      <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
          <b data-i18n="my_projects">Miradi Yangu</b>
        </div>
        <div class="table-responsive">
          <table class="table mb-0">
            <thead><tr><th data-i18n="project_name">Jina</th><th data-i18n="technology">Teknolojia</th><th>Status</th><th></th></tr></thead>
            <tbody id="myProjectsBody"><tr><td colspan="4" class="text-center text-muted">…</td></tr></tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
          <b data-i18n="my_deployments">Deployment Zangu</b>
          <a class="small" href="deploy.php" data-i18n="request_deployment">Omba Deployment</a>
        </div>
        <div class="table-responsive">
          <table class="table mb-0">
            <thead><tr><th data-i18n="project_name">Mradi</th><th>Status</th><th data-i18n="live_url">Live URL</th></tr></thead>
            <tbody id="myDeploysBody"><tr><td colspan="3" class="text-center text-muted">…</td></tr></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="admin-dashboard d-none" id="adminDashboard">
  <div class="admin-shell">
    <aside class="admin-sidebar">
      <div class="admin-sidebar-brand"><span class="brand-mark">KD</span><span><b>KISHOLA</b><small>CONTROL PANEL</small></span></div>
      <nav class="admin-sidebar-nav" aria-label="Admin navigation">
        <a class="active" href="dashboard.php"><span>⌂</span> <span data-i18n="admin_summary">Muhtasari</span></a>
        <a href="admin-subjects.php"><span>▦</span> <span data-i18n="manage_subjects">Masomo</span></a>
        <a href="admin-materials.php"><span>▣</span> <span data-i18n="admin_library">Maktaba</span></a>
        <a href="admin-deployments.php"><span>↗</span> <span data-i18n="admin_requests">Maombi</span></a>
        <a href="admin-settings.php"><span>⚙</span> <span data-i18n="admin_system">Mfumo</span></a>
      </nav>
    </aside>
    <div class="admin-main">
      <div class="admin-page-heading"><div><span class="eyebrow" data-i18n="admin_area">ENEO LA ADMIN</span><h1 data-i18n="admin_overview">Muhtasari wa mfumo</h1><p data-i18n="admin_overview_hint">Angalia shughuli muhimu na hali ya huduma kwa haraka.</p></div><a class="btn btn-primary" href="admin-deployments.php" data-i18n="admin_open_requests">Fungua maombi</a></div>
      <div class="admin-stat-grid">
        <div class="admin-stat-card accent-blue"><span data-i18n="admin_users">Watumiaji</span><b id="adminUsersCount">0</b><small data-i18n="admin_registered_students">wanafunzi waliosajiliwa</small></div>
        <div class="admin-stat-card accent-green"><span data-i18n="admin_projects">Miradi</span><b id="adminProjectsCount">0</b><small data-i18n="admin_submitted_projects">iliyowasilishwa</small></div>
        <div class="admin-stat-card accent-orange"><span data-i18n="admin_requests">Maombi</span><b id="adminDeploymentsCount">0</b><small data-i18n="admin_deployment_requests">ya uchapishaji</small></div>
        <div class="admin-stat-card accent-pink"><span data-i18n="admin_resources">Rasilimali</span><b id="adminMaterialsCount">0</b><small data-i18n="admin_library_items">zilizo kwenye maktaba</small></div>
      </div>
      <div class="admin-content-grid">
        <div class="card admin-panel"><div class="card-header"><b data-i18n="admin_recent_projects">Miradi ya karibuni</b><a href="admin-deployments.php" data-i18n="admin_view_all">Tazama yote</a></div><div class="table-responsive"><table class="table mb-0"><thead><tr><th data-i18n="admin_project">Mradi</th><th data-i18n="admin_owner">Mmiliki</th><th data-i18n="admin_status">Hali</th></tr></thead><tbody id="adminProjectsBody"><tr><td colspan="3" class="text-center text-muted" data-i18n="admin_loading">Inapakia...</td></tr></tbody></table></div></div>
        <div class="card admin-panel"><div class="card-header"><b data-i18n="admin_activity">Shughuli za mfumo</b></div><div class="admin-activity"><div><span class="activity-dot blue"></span><p><b id="adminActivityUsers">0</b> <span data-i18n="admin_students_in_system">wanafunzi wako kwenye mfumo</span></p></div><div><span class="activity-dot green"></span><p><b id="adminActivityProjects">0</b> <span data-i18n="admin_projects_submitted">miradi imewasilishwa</span></p></div><div><span class="activity-dot orange"></span><p><b id="adminActivityDeployments">0</b> <span data-i18n="admin_requests_pending">maombi yanasubiri ufuatiliaji</span></p></div></div></div>
      </div>
    </div>
  </div>
</section>

<?php include 'partials/footer.php'; ?>
</body>
</html>
