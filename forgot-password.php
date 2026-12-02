<?php $activePage = 'forgot'; $pageScript = 'page-forgot.js'; ?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Rejesha Nenosiri — Kishola Developer Hub</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<style>body{font-family:'Inter',sans-serif}h1,h2,h3,h4,.navbar-brand b{font-family:'Sora',sans-serif}</style>
</head>
<body class="auth-page forgot-page">

<?php include 'partials/navbar.php'; ?>

<section class="auth-wrap">
  <div class="card shadow-sm auth-box p-4">
    <h2 class="h4">Rejesha Nenosiri</h2>
    <p class="text-muted small">
      Hatutumii barua pepe kurejesha nenosiri. Weka <b>recovery code</b>
      uliyopewa ulipojisajili, pamoja na nenosiri jipya.
    </p>
    <div class="alert alert-danger d-none" id="fgError"></div>

    <div class="mb-2">
      <label class="form-label small" data-i18n="identifier">Barua pepe au jina la mtumiaji</label>
      <input type="text" class="form-control" id="fgIdentifier">
    </div>
    <div class="mb-3">
      <label class="form-label small">Recovery Code</label>
      <input type="text" class="form-control text-uppercase font-monospace" id="fgCode" placeholder="KSH-XXXX-XXXX">
    </div>
    <div class="row g-2">
      <div class="col-6 mb-3">
        <label class="form-label small">Nenosiri jipya</label>
        <input type="password" class="form-control" id="fgPassword">
      </div>
      <div class="col-6 mb-3">
        <label class="form-label small" data-i18n="confirm_password">Thibitisha nenosiri</label>
        <input type="password" class="form-control" id="fgConfirm">
      </div>
    </div>
    <button class="btn btn-primary w-100" id="fgBtn">Badilisha Nenosiri</button>
    <p class="text-center small text-muted mt-3">
      Umekumbuka nenosiri? <a href="login.php" data-i18n="sign_in">Ingia</a>
    </p>
  </div>
</section>

<?php include 'partials/footer.php'; ?>
</body>
</html>
