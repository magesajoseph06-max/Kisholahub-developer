<?php require_once __DIR__ . '/partials/auth-guard.php'; require_page_auth(); $activePage = 'deploy'; $pageScript = 'page-deploy.js'; ?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Deployment — Kishola Developer Hub</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<style>body{font-family:'Inter',sans-serif}h1,h2,h3,h4,.navbar-brand b{font-family:'Sora',sans-serif}</style>
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<section class="container py-4">
  <h2 class="h4 mb-4" data-i18n="request_deployment">Omba Deployment</h2>

  <div class="row g-3">
    <div class="col-lg-6" id="deployList"><p class="text-muted">…</p></div>

    <div class="col-lg-6">
      <div class="card p-4">
        <h5 data-i18n="request_deployment">Omba Deployment</h5>
        <div class="alert alert-danger d-none" id="deployErr"></div>
        <div class="mb-2">
          <label class="form-label small" data-i18n="project_name">Mradi (Imeidhinishwa)</label>
          <select class="form-select" id="deployProjectSelect"></select>
        </div>
        <div class="mb-2">
          <label class="form-label small">Hosting</label>
          <select class="form-select" id="deployHosting">
            <option>Subdomain ya Kishola</option>
            <option>Shared hosting (cPanel)</option>
            <option>VPS</option>
          </select>
        </div>
        <div class="mb-2">
          <label class="form-label small">Domain (hiari)</label>
          <input type="text" class="form-control" id="deployDomain">
        </div>
        <div class="mb-3">
          <label class="form-label small">Maelezo ya ziada</label>
          <textarea class="form-control" id="deployNotes" rows="3"></textarea>
        </div>
        <button class="btn btn-primary" id="deploySubmitBtn" data-i18n="submit">Tuma</button>
        <p class="small text-muted mt-2 mb-0" id="deployNoProjectsHint" style="display:none">
          Hakuna mradi ulioidhinishwa bado. Pakia mradi kisha subiri admin akague.
        </p>
      </div>
    </div>
  </div>
</section>

<?php include 'partials/footer.php'; ?>
</body>
</html>
