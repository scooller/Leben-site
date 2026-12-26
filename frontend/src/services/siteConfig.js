import api, {
  SITE_CONFIG_STORAGE_KEY,
  applyIncomingCacheVersion,
  clearSaleApiCache,
  getStoredCacheVersion,
} from '../lib/api';
import { getActivePreviewToken } from '../utils/previewToken';

/**
 * Servicio para obtener la configuración del sitio
 */
class SiteConfigService {
  constructor() {
    this.config = null;
    this.loading = false;
  }

  readStoredConfig() {
    if (typeof window === 'undefined') return null;
    try {
      const raw = window.sessionStorage.getItem(SITE_CONFIG_STORAGE_KEY);
      if (!raw) return null;
      const parsed = JSON.parse(raw);
      const currentVersion = getStoredCacheVersion();
      if (!parsed?.data || (currentVersion && parsed.v !== currentVersion)) {
        window.sessionStorage.removeItem(SITE_CONFIG_STORAGE_KEY);
        return null;
      }
      return parsed.data;
    } catch {
      return null;
    }
  }

  writeStoredConfig(data) {
    if (typeof window === 'undefined' || !data) return;
    try {
      window.sessionStorage.setItem(SITE_CONFIG_STORAGE_KEY, JSON.stringify({
        v: data.cache_version || getStoredCacheVersion() || '',
        data,
      }));
    } catch {
      // ignore storage errors
    }
  }

  getBootstrappedConfig() {
    if (typeof window === 'undefined') {
      return null;
    }

    const candidate = window.__ilebenConfigCache;

    if (!candidate || typeof candidate !== 'object') {
      return null;
    }

    return candidate;
  }

  /**
   * Obtener la configuración del sitio desde la API
   * @param {boolean} forceRefresh - Si es true, ignora caché en memoria
   * @returns {Promise<Object>}
   */
  async getConfig(forceRefresh = false) {
    if (!forceRefresh && this.config) {
      return this.config;
    }

    const previewToken = this.getPreviewToken();

    if (!forceRefresh && !previewToken) {
      const cachedConfig = this.getBootstrappedConfig();

      if (cachedConfig) {
        this.config = cachedConfig;
        return this.config;
      }

      const storedConfig = this.readStoredConfig();
      if (storedConfig) {
        this.config = storedConfig;
        // Revalidate version silently in background so admin bumps take effect immediately
        api.get('/cache-version', {
          headers: { 'Cache-Control': 'no-cache' },
        }).then((verRes) => {
          const serverVer = verRes?.data?.cache_version || verRes?.headers?.['x-api-cache-version'];
          if (serverVer && serverVer !== getStoredCacheVersion()) {
            applyIncomingCacheVersion(serverVer);
            this.config = null;
          }
        }).catch(() => {});
        return this.config;
      }
    }

    this.loading = true;
    try {
      const params = forceRefresh ? { _t: Date.now() } : {};

      if (previewToken) {
        params.preview_token = previewToken;
      }

      const response = await api.get('/site-config', {
        params: Object.keys(params).length > 0 ? params : undefined,
        headers: forceRefresh
          ? {
            'Cache-Control': 'no-cache, no-store, must-revalidate',
            'Pragma': 'no-cache',
            'Expires': '0',
          }
          : undefined,
      });

      this.config = response.data;
      if (!previewToken) {
        this.writeStoredConfig(this.config);
      }

      return this.config;
    } catch (error) {
      console.error('[SiteConfigService] error al cargar /site-config', error);
      throw error;
    } finally {
      this.loading = false;
    }
  }

  /**
   * Limpiar caché de configuración
   */
  clearCache() {
    this.config = null;
    clearSaleApiCache();
  }

  /**
   * Inyectar CSS personalizado
   * @param {string} css - CSS personalizado
   */
  injectCustomCSS(css) {
    if (!css) return;

    const styleId = 'site-custom-css';
    let styleElement = document.getElementById(styleId);

    if (!styleElement) {
      styleElement = document.createElement('style');
      styleElement.id = styleId;
      document.head.appendChild(styleElement);
    }

    styleElement.textContent = css;
  }

  injectManagedScripts(scripts, { containerId, target = 'head' }) {
    if (typeof document === 'undefined') return;

    const normalizedScripts = `${scripts ?? ''}`.trim();
    const existingContainer = document.getElementById(containerId);

    if (normalizedScripts === '') {
      if (existingContainer) {
        existingContainer.remove();
      }

      return;
    }

    const targetElement = target === 'footer'
      ? (document.body || document.documentElement)
      : document.head;

    if (!targetElement) return;

    const container = existingContainer || document.createElement('div');
    container.id = containerId;
    container.setAttribute('data-managed-site-script', target);

    if (!existingContainer) {
      targetElement.appendChild(container);
    }

    container.replaceChildren();

    const hasMarkup = /<[^>]+>/.test(normalizedScripts);

    if (!hasMarkup) {
      const inlineScript = document.createElement('script');
      inlineScript.text = normalizedScripts;
      inlineScript.setAttribute('data-managed-injected', 'true');
      container.appendChild(inlineScript);

      return;
    }

    const template = document.createElement('template');
    template.innerHTML = normalizedScripts;

    const fragment = template.content.cloneNode(true);

    fragment.querySelectorAll('script').forEach((scriptNode) => {
      const executableScript = document.createElement('script');

      [...scriptNode.attributes].forEach(({ name, value }) => {
        executableScript.setAttribute(name, value);
      });

      executableScript.setAttribute('async', 'false');
      executableScript.setAttribute('data-managed-injected', 'true');
      executableScript.text = scriptNode.text;
      scriptNode.replaceWith(executableScript);
    });

    container.appendChild(fragment);
  }

  injectHeaderScripts(scripts) {
    this.injectManagedScripts(scripts, {
      containerId: 'site-header-scripts',
      target: 'head',
    });
  }

  injectFooterScripts(scripts) {
    this.injectManagedScripts(scripts, {
      containerId: 'site-footer-scripts',
      target: 'footer',
    });
  }

  /**
   * Establecer favicon
   * @param {string} faviconUrl - URL del favicon
   */
  setFavicon(faviconUrl) {
    if (!faviconUrl) return;

    let link = document.querySelector("link[rel~='icon']");
    if (!link) {
      link = document.createElement('link');
      link.rel = 'icon';
      document.head.appendChild(link);
    }
    link.href = faviconUrl;
  }

  /**
   * Establecer título del sitio
   * @param {string} title - Título del sitio
   */
  setTitle(title) {
    if (title) {
      document.title = title;
    }
  }

  setCanonical(canonicalUrl) {
    if (!canonicalUrl) return;

    let link = document.querySelector("link[rel='canonical']");
    if (!link) {
      link = document.createElement('link');
      link.setAttribute('rel', 'canonical');
      document.head.appendChild(link);
    }

    link.setAttribute('href', canonicalUrl);
  }

  setHreflang(url, locale = 'es-CL') {
    if (!url) return;

    this.setAlternateLink(url, locale);
    this.setAlternateLink(url, 'x-default');
  }

  setAlternateLink(href, hreflang) {
    if (!href || !hreflang) return;

    let link = document.querySelector(`link[rel='alternate'][hreflang='${hreflang}']`);
    if (!link) {
      link = document.createElement('link');
      link.setAttribute('rel', 'alternate');
      link.setAttribute('hreflang', hreflang);
      document.head.appendChild(link);
    }

    link.setAttribute('href', href);
  }

  /**
   * Establecer meta tags
   * @param {Object} seo - Objeto con información SEO
   */
  setMetaTags(seo) {
    if (!seo) return;

    // Meta description
    if (seo.site_description) {
      this.setMetaTag('description', seo.site_description);
    }

    // Meta keywords
    if (seo.meta_keywords) {
      this.setMetaTag('keywords', seo.meta_keywords);
    }

    // Meta author
    if (seo.meta_author) {
      this.setMetaTag('author', seo.meta_author);
    }

    // Open Graph image
    if (seo.og_image) {
      const normalizedOgImage = this.normalizeAbsoluteUrl(seo.og_image);
      if (normalizedOgImage) {
        this.setMetaTag('og:image', normalizedOgImage, 'property');
        this.setMetaTag('twitter:image', normalizedOgImage);
      }
    }
  }

  /**
   * Eliminar un meta tag si existe
   * @param {string} name - Nombre del meta tag
   * @param {string} attribute - Atributo (name o property)
   */
  removeMetaTag(name, attribute = 'name') {
    const meta = document.querySelector(`meta[${attribute}="${name}"]`);
    if (meta) {
      meta.remove();
    }
  }

  /**
   * Establecer un meta tag (o eliminarlo si content es nulo/vacío)
   * @param {string} name - Nombre del meta tag
   * @param {string} content - Contenido del meta tag
   * @param {string} attribute - Atributo (name o property)
   */
  setMetaTag(name, content, attribute = 'name') {
    if (!content) {
      this.removeMetaTag(name, attribute);
      return;
    }

    let meta = document.querySelector(`meta[${attribute}="${name}"]`);
    if (!meta) {
      meta = document.createElement('meta');
      meta.setAttribute(attribute, name);
      document.head.appendChild(meta);
    }
    meta.setAttribute('content', content);
  }

  normalizeAbsoluteUrl(value) {
    if (!value) {
      return null;
    }

    try {
      const isRelativeAsset = typeof value === 'string' && (value.startsWith('/curator/') || value.startsWith('/storage/'));
      let baseOrigin = window.location.origin;

      if (isRelativeAsset && import.meta.env?.VITE_API_URL) {
        try {
          baseOrigin = new URL(import.meta.env.VITE_API_URL).origin;
        } catch {
          baseOrigin = window.location.origin;
        }
      }

      const url = new URL(value, baseOrigin);

      return url.toString();
    } catch {
      return null;
    }
  }

  applySeo(payload = {}) {
    const seo = payload || {};

    if (seo.title) {
      this.setTitle(seo.title);
      this.setMetaTag('og:title', seo.title, 'property');
      this.setMetaTag('twitter:title', seo.title);
    }

    if (seo.description) {
      this.setMetaTag('description', seo.description);
      this.setMetaTag('og:description', seo.description, 'property');
      this.setMetaTag('twitter:description', seo.description);
    }

    if (seo.keywords) {
      this.setMetaTag('keywords', seo.keywords);
    }

    if (seo.author) {
      this.setMetaTag('author', seo.author);
    }

    if (seo.robots) {
      this.setMetaTag('robots', seo.robots);
    }

    const canonical = this.normalizeAbsoluteUrl(seo.canonical || seo.url || seo.ogUrl);

    if (canonical) {
      this.setCanonical(canonical);
      this.setHreflang(canonical, seo.ogLocale || 'es-CL');
      this.setMetaTag('og:url', canonical, 'property');
      this.setMetaTag('twitter:url', canonical);
    }

    const ogImage = this.normalizeAbsoluteUrl(seo.ogImage || seo.og_image || seo.image);
    this.setMetaTag('og:image', ogImage, 'property');
    this.setMetaTag('twitter:image', ogImage);

    const ogLogo = this.normalizeAbsoluteUrl(seo.ogLogo || seo.og_logo || seo.logo);
    this.setMetaTag('og:logo', ogLogo, 'property');

    this.setMetaTag('og:type', seo.ogType || 'website', 'property');

    if (seo.ogSiteName) {
      this.setMetaTag('og:site_name', seo.ogSiteName, 'property');
    }

    if (seo.ogLocale) {
      this.setMetaTag('og:locale', seo.ogLocale, 'property');
      document.documentElement.setAttribute('lang', seo.ogLocale);
    }

    this.setMetaTag('twitter:card', seo.twitterCard || 'summary_large_image');

    if (seo.twitterSite) {
      this.setMetaTag('twitter:site', seo.twitterSite);
    }
  }

  getPreviewToken() {
    return getActivePreviewToken();
  }
}

export const siteConfigService = new SiteConfigService();
export default siteConfigService;
