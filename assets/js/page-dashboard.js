document.addEventListener('DOMContentLoaded', async () => {
  if (!auth.requireAuth()) return;

  const user = auth.user();
  if (auth.isAdmin()) {
    document.getElementById('studentDashboard').classList.add('d-none');
    document.getElementById('adminDashboard').classList.remove('d-none');
    await loadAdminDashboard();
    return;
  }
  document.getElementById('dashGreeting').textContent = `${i18n.t('dashboard')} — ${user.full_name}`;

  const [projects, deploys] = await Promise.all([
    api.get('projects/mine').catch(() => []),
    api.get('deployments/mine').catch(() => []),
  ]);

  renderStats(projects, deploys);
  renderProjects(projects);
  renderDeploys(deploys);
});

async function loadAdminDashboard() {
  const [projects, deploys, materials, stats] = await Promise.all([
    api.get('projects').catch(() => []),
    api.get('deployments').catch(() => []),
    api.get('materials/admin').catch(() => []),
    api.get('stats').catch(() => ({})),
  ]);
  const users = Number(stats.registered_users || 0);
  setAdminText('adminUsersCount', users);
  setAdminText('adminProjectsCount', projects.length);
  setAdminText('adminDeploymentsCount', deploys.length);
  setAdminText('adminMaterialsCount', materials.length);
  setAdminText('adminActivityUsers', users);
  setAdminText('adminActivityProjects', projects.length);
  setAdminText('adminActivityDeployments', deploys.filter((item) => item.status === 'pending').length);

  const body = document.getElementById('adminProjectsBody');
  if (!projects.length) { body.innerHTML = `<tr><td colspan="3" class="text-center text-muted">${i18n.t('admin_no_projects')}</td></tr>`; return; }
  body.innerHTML = projects.slice(0, 6).map((project) => `<tr><td><b>${esc(project.name)}</b><small>${esc(project.technology || i18n.t('admin_technology_missing'))}</small></td><td>${esc(project.owner_name || '—')}</td><td>${statusBadgeHtml(project.status)}</td></tr>`).join('');
}

function setAdminText(id, value) { document.getElementById(id).textContent = value; }

function renderStats(projects, deploys) {
  document.getElementById('statMineProjects').textContent = projects.length;
  document.getElementById('statApproved').textContent = projects.filter((p) => p.status === 'approved').length;
  document.getElementById('statMineDeploys').textContent = deploys.length;
  document.getElementById('statDeployed').textContent = deploys.filter((d) => d.status === 'deployed').length;
}

function renderProjects(projects) {
  const body = document.getElementById('myProjectsBody');
  if (!projects.length) { body.innerHTML = `<tr><td colspan="4" class="text-center text-muted">—</td></tr>`; return; }
  body.innerHTML = projects.map((p) => `
    <tr>
      <td><b>${esc(p.name)}</b></td>
      <td>${esc(p.technology || '—')}</td>
      <td>${statusBadgeHtml(p.status)}</td>
      <td>${p.status === 'approved' ? `<a href="deploy.php" class="small">${i18n.t('request_deployment')}</a>` : ''}</td>
    </tr>`).join('');
}

function renderDeploys(deploys) {
  const body = document.getElementById('myDeploysBody');
  if (!deploys.length) { body.innerHTML = `<tr><td colspan="3" class="text-center text-muted">—</td></tr>`; return; }
  body.innerHTML = deploys.map((d) => `
    <tr>
      <td><b>${esc(d.project_name)}</b></td>
      <td>${statusBadgeHtml(d.status)}</td>
      <td>${d.live_url ? `<a href="${esc(d.live_url)}" target="_blank">${esc(d.live_url)}</a>` : '<span class="text-muted">—</span>'}</td>
    </tr>`).join('');
}

function esc(s) { return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }
