<?php $activePage = 'register'; $pageScript = 'page-register.js'; ?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Jisajili — Kishola Developer Hub</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<style>body{font-family:'Inter',sans-serif}h1,h2,h3,h4,.navbar-brand b{font-family:'Sora',sans-serif}</style>
</head>
<body class="auth-page register-page">

<?php include 'partials/navbar.php'; ?>

<section class="auth-wrap">
  <div class="card shadow-sm auth-box p-4">
    <h2 class="h4" data-i18n="create_account">Fungua akaunti</h2>
    <p class="text-muted small" data-i18n="register_free">Ni bure kwa wanafunzi na developers.</p>
    <div class="alert alert-danger d-none" id="regError"></div>

    <form id="registerForm" novalidate>
    <div class="row g-2">
      <div class="col-12 col-sm-6 mb-2">
        <label class="form-label small" data-i18n="full_name">Jina kamili</label>
        <input type="text" class="form-control" id="regFullName" autocomplete="name" required>
      </div>
      <div class="col-12 col-sm-6 mb-2">
        <label class="form-label small" data-i18n="username">Jina la mtumiaji</label>
        <input type="text" class="form-control" id="regUsername" autocomplete="username" required>
      </div>
    </div>
    <div class="mb-2">
      <label class="form-label small" data-i18n="email">Barua pepe</label>
      <input type="email" class="form-control" id="regEmail" autocomplete="email" required>
    </div>
    <div class="mb-2">
      <label class="form-label small" data-i18n="phone">Namba ya simu</label>
      <input type="tel" class="form-control" id="regPhone" autocomplete="tel" required>
    </div>
    <div class="row g-2">
      <div class="col-12 col-sm-6 mb-3">
        <label class="form-label small" data-i18n="password">Nenosiri</label>
        <input type="password" class="form-control" id="regPassword" autocomplete="new-password" minlength="8" required>
      </div>
      <div class="col-12 col-sm-6 mb-3">
        <label class="form-label small" data-i18n="confirm_password">Thibitisha nenosiri</label>
        <input type="password" class="form-control" id="regConfirm" autocomplete="new-password" minlength="8" required>
      </div>
    </div>
    <button class="btn btn-primary w-100" id="regBtn" data-i18n="create_account">Fungua akaunti</button>
    </form>
    <p class="text-center small text-muted mt-3">
      <span data-i18n="have_account">Tayari una akaunti?</span>
      <a href="login.php" data-i18n="sign_in">Ingia</a>
    </p>
  </div>
</section>

<?php include 'partials/footer.php'; ?>
</body>
</html>
