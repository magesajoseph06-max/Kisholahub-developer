<?php $activePage = 'home'; $pageScript = 'page-home.js'; ?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kishola Developer Hub</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css?v=20261109-4" rel="stylesheet">
<style>body{font-family:'Inter',sans-serif}h1,h2,h3,h4,.navbar-brand b{font-family:'Sora',sans-serif}</style>
</head>
<body class="home-page">

<?php include 'partials/navbar.php'; ?>

<section class="hero-kishola">
  <div class="container">
    <span class="hero-kicker mb-4">🚀 <span data-i18n="hero_kicker">Karibu Kishola Developer Hub</span></span>
    <h1 class="display-5 mt-3 mb-3">Learn . Build . Share. Deploy</h1>
    <p class="text-white-50 mb-4" style="max-width:60ch">
      A complete platform for developers and students to learn programming, share projects, get help, and request deployment support.
    </p>
    <div class="d-flex gap-2 flex-wrap mb-5">
      <a href="upload-project.php" class="btn btn-primary btn-lg"> <span data-i18n="hero_upload">Pakia Mradi Wako</span></a>
      <a href="#materials-search" class="btn btn-outline-light btn-lg">📖 <span data-i18n="hero_learn">Anza Kujifunza</span></a>
    </div>

    <div class="row g-3">
      <div class="col-6 col-md-4 col-lg-2-4">
        <div class="feature-pill d-flex align-items-center gap-2 h-100">
          <span class="pill-icon" style="background:var(--purple-500)">📖</span>
          <div><b class="d-block text-white small" data-i18n="feat_learn_t">Jifunze</b><small class="text-white-50" data-i18n="feat_learn_d">Notes na past papers</small></div>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2-4">
        <div class="feature-pill d-flex align-items-center gap-2 h-100">
          <span class="pill-icon" style="background:#22c55e">💻</span>
          <div><b class="d-block text-white small" data-i18n="feat_build_t">Jenga</b><small class="text-white-50" data-i18n="feat_build_d">Pakia miradi yako</small></div>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2-4">
        <div class="feature-pill d-flex align-items-center gap-2 h-100">
          <span class="pill-icon" style="background:#CBD1DF">🚀</span>
          <div><b class="d-block text-white small" data-i18n="feat_deploy_t">Sambaza</b><small class="text-white-50" data-i18n="feat_deploy_d">Omba deployment</small></div>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2-4">
        <div class="feature-pill d-flex align-items-center gap-2 h-100">
          <span class="pill-icon" style="background:#f97316">👥</span>
          <div><b class="d-block text-white small" data-i18n="feat_connect_t">Ungana</b><small class="text-white-50" data-i18n="feat_connect_d">Uliza na saidia</small></div>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2-4">
        <div class="feature-pill d-flex align-items-center gap-2 h-100">
          <span class="pill-icon" style="background:var(--pink-500)">⭐</span>
          <div><b class="d-block text-white small" data-i18n="feat_showcase_t">Onyesha</b><small class="text-white-50" data-i18n="feat_showcase_d">Miradi ya wengine</small></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="announcement-section my-4" id="announcements">
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
      <div>
        <span class="announcement-eyebrow">KISHOLA UPDATES</span>
        <h2 class="h3 mb-1 text-white">📢 Matangazo</h2>
        <p class="announcement-intro mb-0">Taarifa mpya kutoka kwa wasimamizi.</p>
      </div>
    </div>
    <div class="row g-3" id="announcementList">
      <div class="col-12 text-center text-white-50 py-3">…</div>
    </div>
  </div>
</section>

<section class="container py-5" id="projects">
  <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
    <div>
      <h2 class="h3">&lt;/&gt; <span data-i18n="featured_projects">Miradi Maarufu</span></h2>
      <p class="text-muted mb-0" data-i18n="feat_showcase_d">Angalia miradi ya developers wengine.</p>
    </div>
  </div>
  <div class="row g-3" id="projectGrid">
    <div class="col-12 text-center text-muted py-4">…</div>
  </div>
</section>

<section class="container py-5" id="materials-search">
  <div class="mb-4">
    <h2 class="h3">🔎 <span data-i18n="search_title">Tafuta materials za masomo</span></h2>
    <p class="text-muted" data-i18n="search_hint">Tafuta kwa somo, course code (mfano CP224) au kichwa — hauhitaji akaunti.</p>
  </div>

  <div class="card shadow-sm p-3 mb-3">
    <div class="row g-2">
      <div class="col-md-5"><input id="matSearchInput" class="form-control" type="text" data-i18n-ph="search_placeholder"></div>
      <div class="col-md-3"><select id="matSubjectSelect" class="form-select"></select></div>
      <div class="col-md-3">
        <select id="matTypeSelect" class="form-select">
          <option value="" data-i18n="all_types">Aina zote</option>
          <option value="past_paper" data-i18n="type_past_paper">Past Paper</option>
          <option value="notes" data-i18n="type_notes">Notes</option>
          <option value="material" data-i18n="type_material">Material</option>
          <option value="assignment" data-i18n="type_assignment">Assignment</option>
        </select>
      </div>
      <div class="col-md-1 d-grid"><button id="matSearchBtn" class="btn btn-primary">🔍</button></div>
    </div>
  </div>

  <div class="card material-library">
    <div class="list-group list-group-flush" id="materialList">
      <div class="list-group-item text-center text-muted py-4">…</div>
    </div>
  </div>
</section>

<section class="stats-bar-kishola">
  <div class="container d-flex align-items-center gap-4 flex-wrap">
    <p id="statsError" class="small text-warning d-none mb-0" role="status"></p>
    <div>
      <h5 class="mb-0">🤷‍♂️ <span data-i18n="stats_title">Jamii Yetu kwa Namba</span></h5>
    </div>
    <div class="stat-chip-kishola"><b id="statUsers">0</b><span data-i18n="stats_users">Watumiaji</span></div>
    <div class="stat-chip-kishola"><b id="statProjects">0</b><span data-i18n="stats_projects">Miradi</span></div>
    <div class="stat-chip-kishola"><b id="statDeployments">0</b><span data-i18n="stats_deploy">Deployment</span></div>
    <div class="stat-chip-kishola"><b id="statMaterials">0</b><span data-i18n="stats_materials">Materials</span></div>
  </div>
</section>

<?php include 'partials/footer.php'; ?>
</body>
</html>
