<?php require_once __DIR__ . '/partials/auth-guard.php'; require_page_auth(['admin', 'super_admin']); $activePage = 'admin-deployments'; $pageScript = 'page-admin-deployments.js'; ?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Maombi ya Deployment — Kishola Developer Hub</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<style>body{font-family:'Inter',sans-serif}h1,h2,h3,h4,.navbar-brand b{font-family:'Sora',sans-serif}</style>
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<section class="container py-4">
  <div class="page-intro"><div><h2 class="h4" data-i18n="manage_deployments">Maombi ya Deployment</h2><p>Review projects, status, live URL na maoni ya delivery.</p></div></div>

  <div class="card mb-4">
    <div class="card-header bg-white"><b>Miradi yote iliyopakiwa</b></div>
    <div class="table-responsive">
      <table class="table mb-0">
        <thead><tr><th data-i18n="project_name">Mradi</th><th>Owner</th><th>Maelezo na mafaili</th><th>Hali</th><th></th></tr></thead>
        <tbody id="pendingProjectsBody"><tr><td colspan="5" class="text-center text-muted">…</td></tr></tbody>
      </table>
    </div>
  </div>

  <div id="deployAdminList"><p class="text-muted">…</p></div>
</section>

<?php include 'partials/footer.php'; ?>
</body>
</html>
