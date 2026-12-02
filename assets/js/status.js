/** Inatumika na dashboard.php, deploy.php, admin-deployments.php n.k. */
const STATUS_KEY = {
  pending_review: 'status_pending_review', approved: 'status_approved', rejected: 'status_rejected',
  pending: 'status_pending', reviewing: 'status_reviewing', processing: 'status_processing',
  deployed: 'status_deployed', failed: 'status_failed',
};
function statusBadgeHtml(status) {
  const key = STATUS_KEY[status] || status;
  const label = i18n.t(key);
  const fallback = label === key ? String(status).replace(/_/g, ' ') : label;
  const cssStatus = String(status).replace(/_/g, '-');
  return `<span class="badge badge-status-${cssStatus}">${fallback}</span>`;
}
