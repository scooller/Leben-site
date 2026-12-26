import axios from 'axios';
import { APP_HTTP_ERROR_EVENT, normalizeHttpError } from '../utils/errorHandler';
import { getActivePreviewToken } from '../utils/previewToken';

const defaultAuthToken = import.meta.env.VITE_API_AUTH_TOKEN?.trim();
export const CACHE_VERSION_STORAGE_KEY = 'ileben_api_cache_version';
export const SITE_CONFIG_STORAGE_KEY = 'ileben_site_config_v1';

const resolvePreviewToken = () => getActivePreviewToken();

export const getStoredCacheVersion = () => {
  if (typeof window === 'undefined') return '';
  try {
    return window.localStorage.getItem(CACHE_VERSION_STORAGE_KEY) || '';
  } catch {
    return '';
  }
};

export const clearSaleApiCache = () => {
  if (typeof window === 'undefined') return;
  try {
    window.sessionStorage.removeItem(SITE_CONFIG_STORAGE_KEY);
    window.localStorage.removeItem(CACHE_VERSION_STORAGE_KEY);
  } catch {
    // ignore storage errors
  }
  window.dispatchEvent(new CustomEvent('ileben:cache-invalidated'));
};

export const applyIncomingCacheVersion = (nextVersion) => {
  if (!nextVersion || typeof window === 'undefined') return;
  const normalized = `${nextVersion}`.trim();
  if (!normalized) return;

  const previous = getStoredCacheVersion();
  if (previous === normalized) return;

  try {
    window.localStorage.setItem(CACHE_VERSION_STORAGE_KEY, normalized);
    if (previous) {
      window.sessionStorage.removeItem(SITE_CONFIG_STORAGE_KEY);
      window.dispatchEvent(new CustomEvent('ileben:cache-invalidated'));
    }
  } catch {
    // ignore storage errors
  }
};

if (typeof window !== 'undefined') {
  try {
    const currentUrl = new URL(window.location.href);
    if (currentUrl.searchParams.has('clear_cache') || currentUrl.searchParams.has('fresh')) {
      clearSaleApiCache();
      currentUrl.searchParams.delete('clear_cache');
      currentUrl.searchParams.delete('fresh');
      window.history.replaceState(window.history.state, '', currentUrl.toString());
    }
  } catch {
    // ignore URL errors
  }
  window.clearApiCache = clearSaleApiCache;
}

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL,
  headers: {
    'Accept': 'application/json',
  },
});

// Interceptor para agregar token de autenticación
api.interceptors.request.use((config) => {
  if (config.data instanceof FormData) {
    if (config.headers?.delete) {
      config.headers.delete('Content-Type');
    } else if (config.headers) {
      delete config.headers['Content-Type'];
      delete config.headers['content-type'];
    }
  } else if (config.headers && !config.headers['Content-Type'] && !config.headers['content-type']) {
    config.headers['Content-Type'] = 'application/json';
  }

  const previewToken = resolvePreviewToken();
  const userToken = localStorage.getItem('auth_token');
  const token = userToken || defaultAuthToken;

  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }

  const method = (config.method || 'get').toLowerCase();
  const url = `${config.url || ''}`;
  if (method === 'get' && (url.startsWith('/site-config') || url.startsWith('/proyectos'))) {
    const cacheVersion = getStoredCacheVersion();
    if (cacheVersion) {
      config.params = {
        ...(config.params || {}),
        _cv: config.params?._cv ?? cacheVersion,
      };
    }
  }

  if (previewToken) {
    config.headers['X-Preview-Token'] = previewToken;

    if (['get', 'delete', 'head', 'options'].includes(method)) {
      config.params = {
        ...(config.params || {}),
        preview_token: config.params?.preview_token ?? previewToken,
      };
    }
  }

  return config;
});

// Interceptor para manejar errores de autenticación sin forzar navegación.
api.interceptors.response.use(
  (response) => {
    const headerVer = response?.headers?.['x-api-cache-version'];
    const bodyVer = response?.data?.cache_version;
    if (headerVer || bodyVer) {
      applyIncomingCacheVersion(bodyVer || headerVer);
    }
    return response;
  },
  (error) => {
    if (error?.code === 'ERR_CANCELED') {
      return Promise.reject(error);
    }

    if (error.response?.status === 401) {
      // Limpiar credenciales locales y propagar el error para que la UI lo muestre.
      localStorage.removeItem('auth_token');
      localStorage.removeItem('user');
    }

    const appError = normalizeHttpError(error, 'api.interceptor');
    const shouldBroadcast = appError.type === 'network'
      || [401, 422, 500, 502, 503, 504].includes(appError.status);

    if (shouldBroadcast && typeof window !== 'undefined' && typeof window.dispatchEvent === 'function') {
      window.dispatchEvent(new CustomEvent(APP_HTTP_ERROR_EVENT, { detail: appError }));
    }

    return Promise.reject(appError);
  }
);

export default api;
