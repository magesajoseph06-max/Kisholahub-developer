<?php require_once __DIR__ . '/partials/auth-guard.php'; require_page_auth([], 'register.php'); $activePage = 'upload-project'; $pageScript = 'page-upload-project.js'; ?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pakia Mradi — Kishola Developer Hub</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<style>body{font-family:'Inter',sans-serif}h1,h2,h3,h4,.navbar-brand b{font-family:'Sora',sans-serif}</style>
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<section class="container py-4" style="max-width:760px">
  <h2 class="h4 mb-4" data-i18n="upload_project">Pakia Mradi</h2>
  <div class="alert alert-danger d-none" id="upErr"></div>

  <div class="card p-4">
    <div class="row g-2">
      <div class="col-md-7 mb-2">
        <label class="form-label small" data-i18n="project_name">Jina la mradi</label>
        <input type="text" class="form-control" id="upName">
      </div>
      <div class="col-md-5 mb-2">
        <label class="form-label small" data-i18n="category">Kundi</label>
        <input type="text" class="form-control" id="upCategory" placeholder="Web, Mobile, E-commerce...">
      </div>
    </div>
    <div class="mb-2">
      <label class="form-label small" data-i18n="description">Maelezo</label>
      <textarea class="form-control" id="upDescription" rows="3"></textarea>
    </div>
    <div class="row g-2">
      <div class="col-md-7 mb-2">
        <label class="form-label small" data-i18n="technology">Teknolojia</label>
        <input type="text" class="form-control" id="upTechnology" placeholder="Laravel, PHP, Flutter...">
      </div>
      <div class="col-md-5 mb-2">
        <label class="form-label small" data-i18n="version">Toleo</label>
        <input type="text" class="form-control" id="upVersion" value="1.0.0">
      </div>
    </div>
    <div class="mb-2">
      <label class="form-label small" data-i18n="github_url">GitHub URL (hiari)</label>
      <input type="text" class="form-control" id="upGithub">
    </div>
    <div class="row g-2">
      <div class="col-md-6 mb-3">
        <label class="form-label small" data-i18n="zip_file">ZIP ya mradi</label>
        <input type="file" class="form-control" id="upZip" accept=".zip">
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label small" data-i18n="sql_file">Database SQL (hiari)</label>
        <input type="file" class="form-control" id="upSql" accept=".sql">
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label small" for="upImage">Picha ya mradi (hiari)</label>
      <input type="file" class="form-control" id="upImage" accept="image/png,image/jpeg,image/webp">
      <img id="upImagePreview" class="img-fluid rounded mt-2 d-none" alt="Muonekano wa picha ya mradi" style="max-height:220px">
    </div>
    <button class="btn btn-primary" id="upBtn" data-i18n="submit">Tuma</button>
  </div>
</section>

<?php include 'partials/footer.php'; ?>
</body>
</html>
