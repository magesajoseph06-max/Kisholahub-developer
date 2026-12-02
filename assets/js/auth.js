/**
 * Token ya browser; PHP pia huthibitisha session ya server kwa kurasa zilizolindwa.
 */
const auth = {
  user() {
    try { return JSON.parse(sessionStorage.getItem('kishola_user') || 'null'); }
    catch (e) { return null; }
  },
  isAuthenticated() { return auth.user() !== null; },
  isAdmin() { const r = auth.user()?.role; return r === 'admin' || r === 'super_admin'; },
  isSuperAdmin() { return auth.user()?.role === 'super_admin'; },

  persist(token, user) {
    sessionStorage.setItem('kishola_token', token);
    sessionStorage.setItem('kishola_user', JSON.stringify(user));
  },
  clear() {
    sessionStorage.removeItem('kishola_token');
    sessionStorage.removeItem('kishola_user');
    localStorage.removeItem('kishola_token');
    localStorage.removeItem('kishola_user');
  },

  async login(identifier, password) {
    const res = await api.post('auth/login', { identifier, password });
    auth.persist(res.token, res.user);
    return res.user;
  },
  async register(payload) {
    const res = await api.post('auth/register', payload);
    auth.persist(res.token, res.user);
    return res; // .recovery_code inatumika na ukurasa wa register
  },
  async logout() {
    try { await api.post('auth/logout', {}); } catch (e) { /* endelea hata ikishindikana */ }
    auth.clear();
    window.location.href = 'index.php';
  },

  /** Ita mwanzoni mwa kurasa zinazohitaji login. */
  requireAuth(redirectTo = 'index.php') {
    if (!auth.isAuthenticated()) {
      window.location.href = redirectTo;
      return false;
    }
    return true;
  },
  /** Ita mwanzoni mwa kurasa za admin/super_admin. */
  requireRole(roles) {
    const user = auth.user();
    if (!user || !roles.includes(user.role)) {
      window.location.href = 'index.php';
      return false;
    }
    return true;
  },
};
