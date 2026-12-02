<?php require_once __DIR__ . '/partials/auth-guard.php'; require_page_auth(['super_admin']); $activePage = 'admin-settings'; $pageScript = 'page-admin-settings.js'; ?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mipangilio — Kishola Developer Hub</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<style>body{font-family:'Inter',sans-serif}h1,h2,h3,h4,.navbar-brand b{font-family:'Sora',sans-serif}</style>
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<section class="container py-4">
  <div class="page-intro"><div><h2 class="h4" data-i18n="site_settings">Mipangilio ya Mfumo</h2><p>Brand, contact details na social presence ya Kishola.</p></div></div>

  <div class="row g-3">
    <div class="col-lg-6">
      <div class="card p-4">
        <h5>🖼️ <span data-i18n="branding">Muonekano wa Mfumo</span></h5>
        <div class="alert alert-danger d-none" id="brandErr"></div>
        <div class="alert alert-success d-none" id="brandOk"></div>

        <div class="mb-3">
          <label class="form-label small" data-i18n="logo">Logo</label>
          <div class="d-flex align-items-center gap-2">
            <img id="logoPreview" class="d-none" style="width:48px;height:48px;border-radius:10px;object-fit:cover;border:1px solid #ddd">
            <input type="file" class="form-control" id="logoFile" accept="image/*">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label small" data-i18n="background_image">Background Image</label>
          <div class="d-flex align-items-center gap-2">
            <img id="bgPreview" class="d-none" style="width:90px;height:48px;border-radius:8px;object-fit:cover;border:1px solid #ddd">
            <input type="file" class="form-control" id="bgFile" accept="image/*">
          </div>
        </div>
        <button class="btn btn-primary" id="brandBtn" data-i18n="upload">Pakia</button>

        <hr class="my-4">

        <div class="mb-2"><label class="form-label small">Site name</label><input type="text" class="form-control" id="siteName"></div>
        <div class="mb-2"><label class="form-label small">Hero headline</label><input type="text" class="form-control" id="heroHeadline"></div>
        <div class="mb-2"><label class="form-label small">Hero subheadline</label><textarea class="form-control" id="heroSub" rows="2"></textarea></div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card p-4">
        <h5>📞 <span data-i18n="contact_settings">Mawasiliano na Social Links</span></h5>
        <div class="alert alert-danger d-none" id="contactErr"></div>
        <div class="alert alert-success d-none" id="contactOk"></div>

        <div class="row g-2">
          <div class="col-6 mb-2"><label class="form-label small">Phone</label><input type="text" class="form-control" id="setPhone"></div>
          <div class="col-6 mb-2"><label class="form-label small" data-i18n="whatsapp">WhatsApp</label><input type="text" class="form-control" id="setWhatsapp" placeholder="255712345678"></div>
        </div>
        <div class="mb-2"><label class="form-label small" data-i18n="email">Barua pepe</label><input type="text" class="form-control" id="setEmail"></div>
        <div class="mb-2"><label class="form-label small" data-i18n="facebook">Facebook</label><input type="text" class="form-control" id="setFacebook"></div>
        <div class="mb-2"><label class="form-label small" data-i18n="instagram">Instagram</label><input type="text" class="form-control" id="setInstagram"></div>
        <div class="mb-2"><label class="form-label small" data-i18n="youtube">YouTube</label><input type="text" class="form-control" id="setYoutube"></div>
        <div class="mb-3"><label class="form-label small" data-i18n="address">Mahali</label><input type="text" class="form-control" id="setAddress"></div>

        <button class="btn btn-primary" id="contactBtn" data-i18n="save_changes">Hifadhi mabadiliko</button>
      </div>
    </div>
  </div>
</section>

<?php include 'partials/footer.php'; ?>
</body>
</html>
