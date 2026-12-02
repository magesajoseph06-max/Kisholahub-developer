<?php require_once __DIR__ . '/partials/auth-guard.php'; require_page_auth(['super_admin']); $activePage = 'admin-admins'; $pageScript = 'page-admin-admins.js'; ?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Simamia Admins — Kishola Developer Hub</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<style>body{font-family:'Inter',sans-serif}h1,h2,h3,h4,.navbar-brand b{font-family:'Sora',sans-serif}</style>
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<section class="container py-4">
  <div class="page-intro"><div><h2 class="h4" data-i18n="manage_admins">Simamia Admins</h2><p>Manage team access na account status kwa usalama.</p></div></div>

  <div class="row g-3">
    <div class="col-lg-7">
      <div class="card">
        <div class="card-header bg-white"><b data-i18n="manage_admins">Admins</b></div>
        <div class="table-responsive">
          <table class="table mb-0">
            <thead><tr><th data-i18n="full_name">Jina</th><th data-i18n="email">Barua pepe</th><th>Role</th><th>Status</th><th></th></tr></thead>
            <tbody id="adminsBody"><tr><td colspan="5" class="text-center text-muted">…</td></tr></tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card p-4">
        <h5 data-i18n="add_admin">Ongeza Admin</h5>
        <div class="alert alert-danger d-none" id="aaErr"></div>
        <div class="mb-2"><label class="form-label small" data-i18n="full_name">Jina kamili</label><input type="text" class="form-control" id="aaFullName"></div>
        <div class="mb-2"><label class="form-label small" data-i18n="username">Jina la mtumiaji</label><input type="text" class="form-control" id="aaUsername"></div>
        <div class="mb-2"><label class="form-label small" data-i18n="email">Barua pepe</label><input type="email" class="form-control" id="aaEmail"></div>
        <div class="mb-2"><label class="form-label small" data-i18n="phone">Namba ya simu</label><input type="text" class="form-control" id="aaPhone"></div>
        <div class="mb-3"><label class="form-label small" data-i18n="password">Nenosiri</label><input type="password" class="form-control" id="aaPassword"></div>
        <button class="btn btn-primary" id="aaBtn" data-i18n="add_admin">Ongeza Admin</button>
      </div>
    </div>
  </div>
</section>

<?php include 'partials/footer.php'; ?>
</body>
</html>
