window.AppData = {
  base: '/api/index.php',

  async req(resource, method = 'GET', { id, params = {}, body } = {}) {
    const qs = new URLSearchParams({ resource, ...params });
    if (id) qs.set('id', id);
    const url = `${this.base}?${qs}`;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const headers = {};
    if (body) headers['Content-Type'] = 'application/json';
    if (csrf && method !== 'GET') headers['X-CSRF-Token'] = csrf;

    const opts = {
      method,
      credentials: 'same-origin',
      cache: 'no-store',
      headers,
      body: body ? JSON.stringify(body) : undefined,
    };

    let res;
    try {
      res = await fetch(url, opts);
    } catch (err) {
      if (method === 'GET') {
        await new Promise(r => setTimeout(r, 350));
        try {
          res = await fetch(url, opts);
        } catch (retryErr) {
          throw new Error(`Could not reach ${url}. Check network or try refreshing.`);
        }
      } else {
        throw new Error(`Network error reaching ${url}.`);
      }
    }

    const data = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(data.error || `Request failed (${res.status})`);
    return data;
  },

  list: (r, params) => AppData.req(r, 'GET', { params }),
  get: (r, id) => AppData.req(r, 'GET', { id }),
  create: (r, body) => AppData.req(r, 'POST', { body }),
  update: (r, id, body) => AppData.req(r, 'PUT', { id, body }),
  remove: (r, id) => AppData.req(r, 'DELETE', { id }),

  toast(msg, type = 'success') {
    let el = document.getElementById('app-toast');
    if (!el) {
      el = document.createElement('div');
      el.id = 'app-toast';
      el.style.cssText = 'position:fixed;bottom:20px;right:20px;z-index:9999;padding:12px 18px;border-radius:10px;font-size:13px;font-weight:600;color:#fff;box-shadow:0 8px 24px rgba(0,0,0,.35);transition:opacity .25s';
      document.body.appendChild(el);
    }
    el.style.background = type === 'error' ? '#DC2626' : '#FF5722';
    el.style.opacity = '1';
    el.textContent = msg;
    clearTimeout(this._t);
    this._t = setTimeout(() => { el.style.opacity = '0'; }, 3000);
  }
};
