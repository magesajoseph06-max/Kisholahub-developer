<?php require_once __DIR__ . '/partials/auth-guard.php'; require_page_auth(['admin', 'super_admin']); $activePage = 'admin-announcements'; $pageScript = 'page-admin-announcements.js'; ?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Matangazo — Kishola Developer Hub</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<style>body{font-family:'Inter',sans-serif}h1,h2,h3,h4,.navbar-brand b{font-family:'Sora',sans-serif}</style>
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<section class="container py-4">
  <div class="page-intro"><div><h2 class="h4">Matangazo</h2><p>Andika taarifa zitakazoonekana kwenye ukurasa wa nyumbani.</p></div></div>
  <div class="row g-3">
    <div class="col-lg-7">
      <div class="card">
        <div class="card-header bg-white"><b>Matangazo yaliyowekwa</b></div>
        <div class="table-responsive">
          <table class="table mb-0">
            <thead><tr><th>Kichwa na maelezo</th><th>Hali</th><th></th></tr></thead>
            <tbody id="announcementsBody"><tr><td colspan="3" class="text-center text-muted">…</td></tr></tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="card p-4">
        <h5>Ongeza tangazo</h5>
        <div class="alert alert-danger d-none" id="announcementErr" role="alert"></div>
        <div class="alert alert-success d-none" id="announcementOk" role="status"></div>
        <div class="mb-2">
          <label class="form-label small" for="announcementTitle">Kichwa</label>
          <input type="text" class="form-control" id="announcementTitle" maxlength="180" required>
        </div>
        <div class="mb-3">
          <label class="form-label small" for="announcementBody">Maelezo</label>
          <textarea class="form-control" id="announcementBody" rows="5" required></textarea>
        </div>
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" id="announcementPublished" checked>
          <label class="form-check-label" for="announcementPublished">Onyesha tangazo kwenye homepage sasa</label>
        </div>
        <button class="btn btn-primary" id="announcementBtn">Hifadhi tangazo</button>
      </div>
    </div>
  </div>
</section>

<?php include 'partials/footer.php'; ?>
</body>
</html>
