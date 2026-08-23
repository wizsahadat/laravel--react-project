// In dev, Vite proxies /api to the Laravel server (see vite.config.js), so this
// can stay empty. For a production build served from a different origin than
// the Laravel app, set VITE_API_URL="https://your-laravel-domain" in .env.
const BASE = import.meta.env.VITE_API_URL || '';

async function request(path, options = {}) {
  const { headers, ...rest } = options;
  const res = await fetch(`${BASE}${path}`, {
    credentials: 'include',
    headers: { Accept: 'application/json', ...(headers || {}) },
    ...rest,
  });

  let data = null;
  try {
    data = await res.json();
  } catch (_) {
    // no body
  }

  if (!res.ok && !data) {
    throw new Error(`Request failed: ${res.status}`);
  }
  return data ?? {};
}

export const api = {
  get: (path) => request(path),
  post: (path, body) => {
    const isForm = body instanceof FormData;
    return request(path, {
      method: 'POST',
      headers: isForm ? {} : { 'Content-Type': 'application/json' },
      body: isForm ? body : JSON.stringify(body || {}),
    });
  },
};