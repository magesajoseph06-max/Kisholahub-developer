/**
 * Kishola Developer Hub — API client (vanilla JS, fetch-based).
 * Njia zote ni RELATIVE na zinatumia query string ?r=path kwa routing
 * (sio PATH_INFO wala .htaccess) — hii inafanya kazi kwenye PHP/Apache
 * yoyote bila usanidi wowote maalum (rahisi kwa XAMPP/Laragon/cPanel),
 * na inafanya kazi kwenye subfolder yoyote (mfano htdocs/kishola/).
 */
const API_BASE = 'api/index.php';
const UPLOADS_BASE = 'uploads';

localStorage.removeItem('kishola_token');
localStorage.removeItem('kishola_user');

function buildUrl(path, params) {
  const qs = new URLSearchParams();
  qs.set('r', path);
  if (params) {
    Object.entries(params).forEach(([k, v]) => {
      if (v !== undefined && v !== null && v !== '') qs.set(k, v);
    });
  }
  return `${API_BASE}?${qs.toString()}`;
}

function authHeaders(extra) {
  const token = sessionStorage.getItem('kishola_token');
  const headers = Object.assign({}, extra || {});
  if (token) headers['Authorization'] = 'Bearer ' + token;
  return headers;
}

async function handleResponse(res) {
  let body;
  try { body = await res.json(); } catch (e) { body = { success: false, message: 'Jibu batili kutoka server.' }; }
  if (!res.ok || !body.success) {
    const err = new Error(body.message || 'Hitilafu imetokea.');
    err.status = res.status;
    err.body = body;
    throw err;
  }
  return body.data;
}

const api = {
  get(path, params) {
    return fetch(buildUrl(path, params), { headers: authHeaders() }).then(handleResponse);
  },
  post(path, data) {
    return fetch(buildUrl(path), {
      method: 'POST',
      headers: authHeaders({ 'Content-Type': 'application/json' }),
      body: JSON.stringify(data || {}),
    }).then(handleResponse);
  },
  put(path, data) {
    return fetch(buildUrl(path), {
      method: 'PUT',
      headers: authHeaders({ 'Content-Type': 'application/json' }),
      body: JSON.stringify(data || {}),
    }).then(handleResponse);
  },
  del(path) {
    return fetch(buildUrl(path), { method: 'DELETE', headers: authHeaders() }).then(handleResponse);
  },
  postForm(path, formData) {
    return fetch(buildUrl(path), {
      method: 'POST',
      headers: authHeaders(), // USIWEKE Content-Type — browser inaweka boundary ya multipart yenyewe
      body: formData,
    }).then(handleResponse);
  },
  async download(path) {
    const res = await fetch(buildUrl(path), { headers: authHeaders() });
    if (!res.ok) {
      let body;
      try { body = await res.json(); } catch (e) { body = null; }
      throw new Error(body && body.message ? body.message : 'Imeshindikana kupakua faili.');
    }
    const disposition = res.headers.get('Content-Disposition') || '';
    const encodedFilename = disposition.match(/filename\*=UTF-8''([^;]+)/i);
    const regularFilename = disposition.match(/filename="([^"]*)"/i);
    let filename = encodedFilename ? encodedFilename[1] : regularFilename ? regularFilename[1] : 'download';
    try { filename = decodeURIComponent(filename); } catch (e) { /* tumia jina lisilobadilishwa */ }
    const url = URL.createObjectURL(await res.blob());
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    link.click();
    setTimeout(() => URL.revokeObjectURL(url), 1000);
  },
  fileUrl(kind, filename) {
    return filename ? `${UPLOADS_BASE}/${kind}/${filename}` : '';
  },
};
