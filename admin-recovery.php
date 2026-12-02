<?php require_once __DIR__ . '/partials/auth-guard.php'; require_page_auth(['admin', 'super_admin']); $activePage = 'admin-recovery'; $pageScript = 'page-admin-recovery.js'; ?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Account Recovery — Kishola Developer Hub</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<style>body{font-family:'Inter',sans-serif}h1,h2,h3,h4,.navbar-brand b{font-family:'Sora',sans-serif}</style>
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<section class="container py-4">
  <div class="page-intro"><div><h2 class="h4">Account Recovery</h2><p>Toa code ya muda kwa mtumiaji aliyesahau nenosiri.</p></div></div>
  <div class="alert alert-info">
    Code hudumu dakika 30, hutumika mara moja tu, na huhifadhiwa kama hash. Historia hapa inaonyesha nani aliomba na hali ya code; code halisi haiwezi kurejeshwa baada ya kutolewa.
  </div>
  <div class="alert alert-danger d-none" id="recoveryError" role="alert"></div>
  <div class="alert alert-success d-none" id="recoveryResult" role="status">
    <b>One-time recovery code — nakili na umfikishie mtumiaji sasa:</b>
    <div class="d-flex align-items-center gap-2 flex-wrap mt-2">
      <code class="fs-6" id="recoveryCode"></code>
      <button type="button" class="btn btn-sm btn-outline-success" id="copyRecoveryCode">Nakili code</button>
    </div>
    <small class="d-block mt-2">Code hii itaisha baada ya dakika 30, au itatumika mara tu nenosiri litakapobadilishwa. Haiwezi kuonekana tena.</small>
  </div>
  <div class="card">
    <div class="card-header bg-white"><b>Akaunti za watumiaji</b></div>
    <div class="table-responsive">
      <table class="table mb-0">
        <thead><tr><th>Jina</th><th>Email / Username</th><th>Role</th><th>Hali</th><th></th></tr></thead>
        <tbody id="recoveryUsersBody"><tr><td colspan="5" class="text-center text-muted">…</td></tr></tbody>
      </table>
    </div>
  </div>
  <div class="card mt-4">
    <div class="card-header bg-white"><b>Historia ya recovery codes</b></div>
    <div class="table-responsive">
      <table class="table mb-0">
        <thead><tr><th>Akaunti</th><th>Imetolewa na</th><th>Tarehe</th><th>Muda wa mwisho</th><th>Imetumika</th><th>Hali</th></tr></thead>
        <tbody id="recoveryHistoryBody"><tr><td colspan="6" class="text-center text-muted">…</td></tr></tbody>
      </table>
    </div>
  </div>
</section>

<?php include 'partials/footer.php'; ?>
</body>
</html>
