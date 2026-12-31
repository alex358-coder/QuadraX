(function () {
  const BASE = '../';

  async function request(path, options = {}) {
    const opts = {
      method: options.method || 'GET',
      credentials: 'same-origin',
      headers: { 'Accept': 'application/json' },
    };
    if (options.body !== undefined) {
      opts.headers['Content-Type'] = 'application/json';
      opts.body = JSON.stringify(options.body);
    }

    let resp;
    try {
      resp = await fetch(BASE + path, opts);
    } catch (e) {
      throw new Error('Network error. Check your connection.');
    }

    if (resp.status === 401) {
      window.location.href = '../login.php';
      return null;
    }

    let json = null;
    try { json = await resp.json(); } catch (_) {}

    if (!resp.ok) {
      const msg = (json && json.message) ? json.message : ('Request failed (' + resp.status + ')');
      throw new Error(msg);
    }
    return json;
  }

  function toast(message, type) {
    let container = document.querySelector('.toast-container');
    if (!container) {
      container = document.createElement('div');
      container.className = 'toast-container';
      document.body.appendChild(container);
    }
    const t = document.createElement('div');
    t.className = 'toast' + (type === 'success' ? ' toast--success'
                     : type === 'error'   ? ' toast--error' : '');
    t.textContent = message;
    container.appendChild(t);
    setTimeout(() => { t.style.opacity = '0'; t.style.transition = 'opacity .3s'; }, 3200);
    setTimeout(() => t.remove(), 3600);
  }

  async function get(path)     { return request(path, { method: 'GET' }); }
  async function post(path, b) { return request(path, { method: 'POST', body: b }); }

  window.api = { get, post, toast };
})();