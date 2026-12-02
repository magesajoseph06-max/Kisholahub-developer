<?php
require_once __DIR__ . '/api/functions.php';
start_app_session();
$activePage = 'login';
$pageScript = 'page-login.js';
?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ingia — Kishola Developer Hub</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<style>body{font-family:'Inter',sans-serif}h1,h2,h3,h4,.navbar-brand b{font-family:'Sora',sans-serif}</style>
</head>
<body class="auth-page login-page">

<?php include 'partials/navbar.php'; ?>

<section class="auth-wrap">
  <div class="card shadow-sm auth-box p-4">
    <h2 class="h4" data-i18n="welcome_back">Karibu tena</h2>
    <p class="text-muted small" data-i18n="login_sub">Ingia kuendelea na miradi na masomo yako.</p>
    <div class="alert alert-danger d-none" id="loginError"></div>
    <div class="alert alert-success d-none" id="loginOk"></div>

    <form id="loginForm" novalidate>
    <div class="mb-3">
      <label class="form-label" data-i18n="identifier">Barua pepe au jina la mtumiaji</label>
      <input type="text" class="form-control" id="loginIdentifier" autocomplete="username" required>
    </div>
    <div class="mb-2">
      <label class="form-label" data-i18n="password">Nenosiri</label>
      <input type="password" class="form-control" id="loginPassword" autocomplete="current-password" required>
    </div>
    <p class="text-end small mb-3"><a href="forgot-password.php" data-i18n="forgot_password">Umesahau nenosiri?</a></p>
    <button class="btn btn-primary w-100" id="loginBtn" data-i18n="sign_in">Ingia</button>
    </form>
    <p class="text-center small text-muted mt-3">
      <span data-i18n="no_account">Huna akaunti?</span>
      <a href="register.php" data-i18n="create_account">Fungua akaunti</a>
    </p>
  </div>
</section>

<?php include 'partials/footer.php'; ?>
</body>
</html>
