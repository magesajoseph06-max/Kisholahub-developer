<?php require_once __DIR__ . '/partials/auth-guard.php'; require_page_auth(['admin', 'super_admin']); $activePage = 'admin-materials'; $pageScript = 'page-admin-materials.js'; ?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Simamia Materials — Kishola Developer Hub</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<style>body{font-family:'Inter',sans-serif}h1,h2,h3,h4,.navbar-brand b{font-family:'Sora',sans-serif}</style>
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<section class="container py-4">
  <div class="page-intro">
    <div><h2 class="h4" data-i18n="manage_materials">Simamia Materials</h2><p>Library ya notes, past papers na resources za code.</p></div>
    <a class="small" href="admin-subjects.php" data-i18n="manage_subjects">Ongeza masomo</a>
  </div>

  <div class="row g-3">
    <div class="col-lg-7">
      <div class="card">
        <div class="card-header bg-white"><b data-i18n="manage_materials">Materials</b></div>
        <div class="table-responsive">
          <table class="table mb-0">
            <thead><tr><th data-i18n="title">Kichwa</th><th data-i18n="subject">Somo</th><th>Aina</th><th></th></tr></thead>
            <tbody id="materialsBody"><tr><td colspan="4" class="text-center text-muted">…</td></tr></tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card p-4">
        <h5 data-i18n="upload_material">Pakia Material</h5>
        <div class="alert alert-danger d-none" id="amErr"></div>
        <div class="alert alert-success d-none" id="amOk"></div>
        <p class="small text-muted mb-3" data-i18n="upload_published_hint">After upload, the question file and any answer file are available immediately.</p>

        <div class="mb-2">
          <label class="form-label small" data-i18n="subject">Somo</label>
          <select class="form-select" id="amSubject"></select>
        </div>
        <div class="mb-2">
          <label class="form-label small">Aina</label>
          <select class="form-select" id="amType">
            <option value="past_paper" data-i18n="type_past_paper">Past Paper</option>
            <option value="notes" data-i18n="type_notes">Notes</option>
            <option value="material" data-i18n="type_material">Material</option>
            <option value="assignment" data-i18n="type_assignment">Assignment</option>
          </select>
        </div>
        <div class="mb-2">
          <label class="form-label small" data-i18n="title">Kichwa</label>
          <input type="text" class="form-control" id="amTitle" placeholder="Mfano: CP224 Mtihani 2024/2025">
        </div>
        <div class="mb-2" id="amYearWrap">
          <label class="form-label small" data-i18n="year">Mwaka (hiari)</label>
          <input type="text" class="form-control" id="amYear" placeholder="2024/2025">
        </div>
        <div class="mb-2">
          <label class="form-label small" id="amFileLabel" data-i18n="file">Faili</label>
          <input type="file" class="form-control" id="amFile" required>
        </div>
        <div class="mb-3" id="amAnswerWrap">
          <label class="form-label small" data-i18n="answer_file">Faili la majibu (hiari)</label>
          <input type="file" class="form-control" id="amAnswerFile">
        </div>
        <button class="btn btn-primary" id="amBtn" data-i18n="upload">Pakia</button>
      </div>
    </div>
  </div>
</section>

<?php include 'partials/footer.php'; ?>
</body>
</html>
