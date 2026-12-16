import { getStoredUtmParams } from './utmSession';

const GTM_SCRIPT_ID = 'ileben-gtm-script';
const GTM_NOSCRIPT_ID = 'ileben-gtm-noscript';
const FB_PIXEL_SCRIPT_ID = 'ileben-fb-pixel-script';

const FBQ_STANDARD_EVENTS = {
  page_view: 'PageView',
  plant_click: 'ViewContent',
  reserve_click: 'AddToCart',
  checkout_start: 'InitiateCheckout',
  form_submit: 'Lead',
  wa_link: 'Contact',
  reservation_success: 'Purchase',
  payment_success: 'Purchase',
  purchase: 'Purchase',
};

const resolveContainerId = (value) => `${value ?? ''}`.trim().toUpperCase();
const resolvePixelId = (value) => `${value ?? ''}`.trim();

const isValidContainerId = (value) => /^GTM-[A-Z0-9]+$/.test(value);
const isValidPixelId = (value) => /^[0-9]+$/.test(value);

const ensureDataLayer = () => {
  if (typeof window === 'undefined') {
    return [];
  }

  window.dataLayer = window.dataLayer || [];

  return window.dataLayer;
};

const ensureFacebookPixelQueue = () => {
  if (typeof window === 'undefined') {
    return null;
  }

  if (typeof window.fbq === 'function') {
    return window.fbq;
  }

  const fbq = (...args) => {
    if (typeof fbq.callMethod === 'function') {
      fbq.callMethod(...args);
      return;
    }

    fbq.queue.push(args);
  };

  fbq.push = fbq;
  fbq.loaded = false;
  fbq.version = '2.0';
  fbq.queue = [];

  window.fbq = fbq;
  window._fbq = fbq;

  return fbq;
};

const sendFacebookEvent = (eventName, payload = {}) => {
  const normalizedEventName = `${eventName ?? ''}`.trim();

  if (normalizedEventName === '') {
    return;
  }

  // TODO: Parche comentado temporalmente - Debounce de 3 segundos para eventos de Facebook
  // if (!window.__ilebenLastEventTime) {
  //   window.__ilebenLastEventTime = {};
  // }
  // const now = Date.now();
  // const lastTime = window.__ilebenLastEventTime[normalizedEventName];
  // if (lastTime && now - lastTime < 3000) {
  //   return;
  // }
  // window.__ilebenLastEventTime[normalizedEventName] = now;

  const fbq = ensureFacebookPixelQueue();

  if (!fbq) {
    return;
  }

  const standardEventName = FBQ_STANDARD_EVENTS[normalizedEventName];

  if (standardEventName) {
    fbq('track', standardEventName, payload);
    return;
  }

  fbq('trackCustom', normalizedEventName, payload);
};

export const initializeFacebookPixel = (pixelId) => {
  if (typeof window === 'undefined' || typeof document === 'undefined') {
    return null;
  }

  const normalizedId = resolvePixelId(pixelId);
  const fbq = ensureFacebookPixelQueue();

  if (!isValidPixelId(normalizedId) || !fbq) {
    return null;
  }

  // TODO: Parche comentado temporalmente - Script injection y multi-init guard
  // if (!document.getElementById(FB_PIXEL_SCRIPT_ID)) {
  //   const script = document.createElement('script');
  //   script.id = FB_PIXEL_SCRIPT_ID;
  //   script.async = true;
  //   script.src = 'https://connect.facebook.net/en_US/fbevents.js';
  //   document.head.appendChild(script);
  // }
  // if (window.__ilebenFacebookPixelInitializedFor !== normalizedId) {
  //   fbq('init', normalizedId);
  //   window.__ilebenFacebookPixelInitializedFor = normalizedId;
  // }

  fbq('init', normalizedId);

  return normalizedId;
};

const buildGtmUrls = (normalizedId, stape = {}) => {
  const serverUrl = `${stape?.stape_server_url ?? ''}`.trim().replace(/\/+$/, '');
  const containerId = `${stape?.stape_container_id ?? ''}`.trim();
  const cookieKeeper = Boolean(stape?.stape_cookie_keeper);
  const host = serverUrl || 'https://www.googletagmanager.com';

  if (serverUrl && containerId) {
    let loaderId = containerId;
    let bi = '';
    if (cookieKeeper) {
      try {
        const m = /Version\/([0-9._]+)(.*Mobile)?.*Safari.*/.exec(navigator.userAgent);
        if (m && parseFloat(m[1]) >= 16.4) {
          let sbp = (document.cookie.match(/(?:^|;\s*)_sbp=([^;]+)/) || [])[1];
          if (!sbp) {
            sbp = `${Date.now().toString(36)}${Math.random().toString(36).slice(2, 12)}`;
            document.cookie = `_sbp=${sbp}; max-age=63072000; path=/; SameSite=Lax${window.location.protocol === 'https:' ? '; Secure' : ''}`;
          }
          loaderId = loaderId.length > 8 ? loaderId.replace(/([a-z]{8})$/, 'kp$1') : `kp${loaderId}`;
          bi = `&bi=${encodeURIComponent(sbp)}`;
        }
      } catch {
        // Ignore cookie access errors in restricted contexts
      }
    }
    const encoded = encodeURIComponent(window.btoa(`id=${normalizedId}`));
    return {
      scriptUrl: `${serverUrl}/${loaderId}.js?p=${encoded}&tl=dr${bi}`,
      noscriptUrl: `${serverUrl}/ns.html?id=${encodeURIComponent(normalizedId)}`,
    };
  }

  return {
    scriptUrl: `${host}/gtm.js?id=${encodeURIComponent(normalizedId)}`,
    noscriptUrl: `${host}/ns.html?id=${encodeURIComponent(normalizedId)}`,
  };
};

export const initializeTagManager = (containerId, stapeConfig = {}) => {
  if (typeof window === 'undefined' || typeof document === 'undefined') {
    return null;
  }

  ensureFacebookPixelQueue();

  const normalizedId = resolveContainerId(containerId);

  if (!isValidContainerId(normalizedId)) {
    return null;
  }

  const dataLayer = ensureDataLayer();

  if (window.__ilebenGtmInitializedFor !== normalizedId) {
    dataLayer.push({
      'gtm.start': Date.now(),
      event: 'gtm.js',
    });

    window.__ilebenGtmInitializedFor = normalizedId;
  }

  const { scriptUrl, noscriptUrl } = buildGtmUrls(normalizedId, stapeConfig);

  if (!document.getElementById(GTM_SCRIPT_ID)) {
    const script = document.createElement('script');
    script.id = GTM_SCRIPT_ID;
    script.async = true;
    script.src = scriptUrl;
    document.head.appendChild(script);
  }

  if (document.body && !document.getElementById(GTM_NOSCRIPT_ID)) {
    const noScript = document.createElement('noscript');
    noScript.id = GTM_NOSCRIPT_ID;
    noScript.innerHTML = `<iframe src="${noscriptUrl}" height="0" width="0" style="display:none;visibility:hidden"></iframe>`;
    document.body.prepend(noScript);
  }

  return normalizedId;
};

export const trackEvent = (eventName, payload = {}) => {
  if (typeof window === 'undefined') {
    return;
  }

  const normalizedEventName = `${eventName ?? ''}`.trim();

  if (normalizedEventName === '') {
    return;
  }

  const eventPayload = {
    event: normalizedEventName,
    event_time: new Date().toISOString(),
    ...getStoredUtmParams(),
    ...payload,
  };

  const dataLayer = ensureDataLayer();

  dataLayer.push(eventPayload);
  sendFacebookEvent(normalizedEventName, eventPayload);
};

export const trackPageView = ({ path, title } = {}) => {
  if (typeof window === 'undefined') {
    return;
  }

  const pagePath = `${path || window.location.pathname || '/'}`.trim() || '/';
  const pageTitle = `${title || document.title || ''}`.trim();
  const fingerprint = `${pagePath}|${pageTitle}`;

  if (window.__ilebenLastPageView === fingerprint) {
    return;
  }

  window.__ilebenLastPageView = fingerprint;

  trackEvent('page_view', {
    page_path: pagePath,
    page_title: pageTitle,
    page_url: window.location.href,
    page_referrer: document.referrer || null,
  });
};
