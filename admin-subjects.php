<?php require_once __DIR__ . '/partials/auth-guard.php'; require_page_auth(['admin', 'super_admin']); $activePage = 'admin-subjects'; $pageScript = 'page-admin-subjects.js'; ?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masomo — Kishola Developer Hub</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<style>body{font-family:'Inter',sans-serif}h1,h2,h3,h4,.navbar-brand b{font-family:'Sora',sans-serif}</style>
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<section class="container py-4">
  <div class="page-intro"><div><h2 class="h4" data-i18n="manage_subjects">Masomo</h2><p>Organize course codes na materials zinazohusiana.</p></div></div>
  <div class="row g-3">
    <div class="col-lg-7">
      <div class="card">
        <div class="card-header bg-white"><b data-i18n="manage_subjects">Masomo</b></div>
        <div class="table-responsive">
          <table class="table mb-0">
            <thead><tr><th>Code</th><th data-i18n="subject">Somo</th><th>Materials</th></tr></thead>
            <tbody id="subjectsBody"><tr><td colspan="3" class="text-center text-muted">…</td></tr></tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="card p-4">
        <h5>Ongeza somo</h5>
        <div class="alert alert-danger d-none" id="asErr"></div>
        <div class="mb-2">
          <label class="form-label small">Course code (mfano CP224)</label>
          <input type="text" class="form-control" id="asCode">
        </div>
        <div class="mb-2">
          <label class="form-label small" data-i18n="subject">Somo (mfano Database Systems)</label>
          <input type="text" class="form-control" id="asName">
        </div>
        <div class="mb-3">
          <label class="form-label small" data-i18n="description">Maelezo</label>
          <textarea class="form-control" id="asDesc" rows="3"></textarea>
        </div>
        <button class="btn btn-primary" id="asBtn" data-i18n="submit">Tuma</button>
      </div>
    </div>
  </div>
</section>

<?php include 'partials/footer.php'; ?>
</body>
</html>
