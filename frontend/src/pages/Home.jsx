import { Suspense, lazy, useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { useSiteConfig } from '../contexts/SiteConfigContext';
import PlantsService from '../services/plants';
import { proyectosService } from '../services/proyectos';
import CheckoutService from '../services/checkout';
import { authService } from '../services/auth';
import ErrorNotification from '../components/ErrorNotification';
import SeoHead from '../components/SeoHead';
import { isRetryableError } from '../utils/errorHandler';
import { getConfiguredEntregaAliases, getProjectSlugsByAlias, getStageKeysByAlias } from '../utils/stageAlias';
import { trackEvent, trackPageView } from '../utils/tagManager';
import { triggerPaymentConversion } from '../utils/conversionTracker';
import { resolveSeoPolicy } from '../utils/seoPolicy';
import { removeStructuredData, setStructuredData } from '../utils/structuredData';
import { appendPreviewTokenToUrl } from '../utils/previewToken';
import { appendSessionUtmsToExternalUrl } from '../utils/externalLinks';
import '../styles/home.scss' with { type: 'css' };

const PlantsGrid = lazy(() => import('../components/PlantsGrid'));
const PaymentGatewayDialog = lazy(() => import('../components/PaymentGatewayDialog'));

const PLANT_DETAIL_BASE_PATH = '/p';
const FILTER_BASE_PATH = '/f';
const PLANT_TYPE_FILTER_OPTIONS = ['DEPARTAMENTO', 'ESTACIONAMIENTO', 'BODEGA', 'LOCAL'];
const plantNameCollator = new Intl.Collator('es-CL', { numeric: true, sensitivity: 'base' });

const SORT_OPTIONS = {
  NAME_ASC: 'name-asc',
  NAME_DESC: 'name-desc',
  PRICE_ASC: 'price-asc',
  PRICE_DESC: 'price-desc',
  OFFER_ASC: 'offer-asc',
  OFFER_DESC: 'offer-desc',
};

const SORT_TO_API = {
  [SORT_OPTIONS.NAME_ASC]: { sortBy: 'name_project_plant', sortDirection: 'asc' },
  [SORT_OPTIONS.NAME_DESC]: { sortBy: 'name_project_plant', sortDirection: 'desc' },
  [SORT_OPTIONS.PRICE_ASC]: { sortBy: 'price_base', sortDirection: 'asc' },
  [SORT_OPTIONS.PRICE_DESC]: { sortBy: 'price_base', sortDirection: 'desc' },
  [SORT_OPTIONS.OFFER_ASC]: { sortBy: 'offer_discount', sortDirection: 'asc' },
  [SORT_OPTIONS.OFFER_DESC]: { sortBy: 'offer_discount', sortDirection: 'desc' },
};

const slugifySegment = (value) => (
  `${value ?? ''}`
    .trim()
    .toLowerCase()
    .normalize('NFD')
    .replace(/[^\w\s-]/g, '')
    .replace(/[\u0300-\u036f]/g, '')
    .replace(/\s+/g, '-')
    .replace(/-+/g, '-')
);

const parsePlantDetailPath = (pathname) => {
  const matcher = new RegExp(`^${PLANT_DETAIL_BASE_PATH}/([^/]+)/([^/]+)/?$`);
  const matches = pathname.match(matcher);

  if (!matches) {
    return null;
  }

  return {
    projectSlug: decodeURIComponent(matches[1]),
    unitName: decodeURIComponent(matches[2]),
  };
};

const parseFilterPath = (pathname) => {
  const normalizedPath = `${pathname || '/'}`.replace(/\/+$/, '') || '/';

  if (normalizedPath !== FILTER_BASE_PATH && !normalizedPath.startsWith(`${FILTER_BASE_PATH}/`)) {
    return null;
  }

  const segments = normalizedPath.slice(FILTER_BASE_PATH.length).split('/').filter(Boolean);
  const filters = {
    projectSlugs: [],
    comunaSlugs: [],
    plantTypeSlugs: [],
  };

  for (let index = 0; index < segments.length; index += 2) {
    const key = decodeURIComponent(segments[index] || '');
    const rawValues = decodeURIComponent(segments[index + 1] || '');

    if (!key || !rawValues) {
      continue;
    }

    const values = rawValues
      .split(',')
      .map((value) => slugifySegment(value))
      .filter(Boolean);

    if (key === 'proyectos') {
      filters.projectSlugs = values;
    }

    if (key === 'comunas') {
      filters.comunaSlugs = values;
    }

    if (key === 'tipos' || key === 'tipo') {
      filters.plantTypeSlugs = values;
    }
  }

  return filters;
};

const parseLegacyCatalogPath = (pathname) => {
  if (parsePlantDetailPath(pathname)) {
    return null;
  }

  const matcher = new RegExp(`^${PLANT_DETAIL_BASE_PATH}/([^/]+)/?$`);
  const matches = pathname.match(matcher);

  if (!matches) {
    return null;
  }

  return {
    slug: decodeURIComponent(matches[1]),
  };
};

const getCurrentBrowserUrl = () => `${window.location.pathname}${window.location.search}${window.location.hash}`;

const normalizeBrowserUrl = (url) => {
  try {
    const parsedUrl = new URL(url, window.location.origin);

    return `${parsedUrl.pathname}${parsedUrl.search}${parsedUrl.hash}`;
  } catch {
    return '/';
  }
};

const formatSeoPrice = (amount) => {
  const value = Number(amount || 0);

  if (!Number.isFinite(value) || value <= 0) {
    return '';
  }

  return new Intl.NumberFormat('es-CL', {
    style: 'currency',
    currency: 'CLP',
    maximumFractionDigits: 0,
  }).format(value);
};

/**
 * Página principal - Catálogo de plantas
 * Usa Web Awesome components de forma nativa con íconos integrados
 */
function Home({ onNavigate, currentPath }) {
  const { config, loading: configLoading } = useSiteConfig();
  const isSaleEventActive = Boolean(config?.evento_sale);
  const priceSource = (config?.price_source || config?.payment_gateways?.price_source) === 'base' ? 'base' : 'final';
  const pricePercentageSource = (config?.price_percentage_source || config?.payment_gateways?.price_percentage_source) === 'max_unit' ? 'max_unit' : 'web_discount';
  const showPlants = Boolean(config?.mostrar_plantas ?? false);
  // Optimistic: while config is loading assume catalog is visible so all data fetches
  // fire immediately in parallel with the site-config request instead of waiting for it.
  // If config loads and mostrar_plantas is explicitly false, the catalog is hidden then.
  const canRenderPlantsCatalog = configLoading ? true : showPlants;
  const catalogUnavailableTitle = config?.catalogo_no_disponible_titulo || 'Próximamente';
  const catalogUnavailableMessage = config?.catalogo_no_disponible_mensaje || '<p>El catálogo de plantas no está disponible por el momento.</p>';
  const routeFilters = useMemo(() => {
    const explicitFilters = parseFilterPath(currentPath || '/');

    if (explicitFilters) {
      return {
        ...explicitFilters,
        legacySlug: null,
      };
    }

    return {
      projectSlugs: [],
      comunaSlugs: [],
      plantTypeSlugs: [],
      legacySlug: parseLegacyCatalogPath(currentPath || '/')?.slug || null,
    };
  }, [currentPath]);
  const [plants, setPlants] = useState([]);
  const [proyectos, setProyectos] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const [checkoutError, setCheckoutError] = useState(null);
  const [page, setPage] = useState(1);
  const [totalPages, setTotalPages] = useState(1);
  const [totalPlants, setTotalPlants] = useState(0);
  const [gateways, setGateways] = useState([]);
  const [checkoutLoading, setCheckoutLoading] = useState(false);
  const [manualProofLoading, setManualProofLoading] = useState(false);
  const [manualPayment, setManualPayment] = useState(null);
  const [plantForCheckout, setPlantForCheckout] = useState(null);
  const [gatewayDialogOpen, setGatewayDialogOpen] = useState(false);
  const [selectedPlantDetail, setSelectedPlantDetail] = useState(null);
  const [routePlantLoading, setRoutePlantLoading] = useState(false);
  const [routePlantParams, setRoutePlantParams] = useState(() => parsePlantDetailPath(window.location.pathname));
  const isAuthenticated = authService.isAuthenticated();

  // Estados para filtros
  const [pisoOptions, setPisoOptions] = useState([]);
  const [orientacionOptions, setOrientacionOptions] = useState([]);
  const [entregaOptions, setEntregaOptions] = useState([]);
  const [regionOptions, setRegionOptions] = useState([]);
  const [comunaOptions, setComunaOptions] = useState([]);
  const [comunasByRegion, setComunasByRegion] = useState({});
  const [selectedProyecto, setSelectedProyecto] = useState([]);
  const [selectedDormitorios, setSelectedDormitorios] = useState([]);
  const [selectedBanos, setSelectedBanos] = useState([]);
  const [selectedPiso, setSelectedPiso] = useState('');
  const [selectedOrientacion, setSelectedOrientacion] = useState('');
  const [selectedTipoProducto, setSelectedTipoProducto] = useState('');
  const [selectedEntrega, setSelectedEntrega] = useState('');
  const [selectedComuna, setSelectedComuna] = useState([]);
  const [selectedRegion, setSelectedRegion] = useState('');
  const [selectedPrecioMin, setSelectedPrecioMin] = useState('');
  const [selectedPrecioMax, setSelectedPrecioMax] = useState('');
  const [selectedSort, setSelectedSort] = useState(null);

  // Estados temporales para filtros (antes de aplicar)
  const [tempProyecto, setTempProyecto] = useState([]);
  const [tempDormitorios, setTempDormitorios] = useState([]);
  const [tempBanos, setTempBanos] = useState([]);
  const [tempPiso, setTempPiso] = useState('');
  const [tempOrientacion, setTempOrientacion] = useState('');
  const [tempTipoProducto, setTempTipoProducto] = useState('');
  const [tempEntrega, setTempEntrega] = useState('');
  const [tempComuna, setTempComuna] = useState([]);
  const [tempRegion, setTempRegion] = useState('');
  const [tempPrecioMin, setTempPrecioMin] = useState('');
  const [tempPrecioMax, setTempPrecioMax] = useState('');

  const heroRef = useRef(null);
  const latestPlantsRequestRef = useRef(0);
  const [videoPlaying, setVideoPlaying] = useState(false);

  const handleMenuNavigation = useCallback(() => {
    const menuSection = document.getElementById('menu-section');

    if (!menuSection) {
      return;
    }

    menuSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }, []);

  useEffect(() => {
    if (currentPath !== '/plantas' && !currentPath.startsWith('/p/') && currentPath !== '/f' && !currentPath.startsWith('/f/')) {
      return;
    }

    const frame = window.requestAnimationFrame(() => {
      handleMenuNavigation();
    });

    return () => window.cancelAnimationFrame(frame);
  }, [currentPath, handleMenuNavigation]);

  const normalizeMultiValue = (value) => {
    if (Array.isArray(value)) {
      return value.filter((item) => item !== null && item !== undefined && `${item}`.trim() !== '');
    }

    if (value === null || value === undefined || `${value}`.trim() === '') {
      return [];
    }

    return [value];
  };

  const getMultiSelectValue = (event) => normalizeMultiValue(event?.target?.value);

  const getSingleSelectValue = (event) => {
    const value = event?.target?.value;

    if (Array.isArray(value)) {
      return value[0] || '';
    }

    if (value === null || value === undefined) {
      return '';
    }

    return `${value}`;
  };

  const handleSortClick = useCallback((option) => {
    setSelectedSort((current) => (current === option ? null : option));
    setPage(1);
  }, []);

  const sortedPlants = useMemo(() => {
    if (!selectedSort) {
      return plants;
    }

    const getPriceValue = (plant) => Number(plant.precioSeleccionado || plant.precioFinal || plant.precioBase || plant.precioLista || 0);
    const getOfferValue = (plant) => {
      const percentage = Number(plant.totalDiscountPercentage ?? plant.discountPercentage) || 0;
      const savings = Math.max(0, (Number(plant.precioLista) || 0) - getPriceValue(plant));

      return { percentage, savings };
    };

    const getOfferTier = (plant) => {
      const hasIva = Boolean(plant.hasIvaDiscount || Number(plant.descuentoIva || plant.descuento_iva) > 0);
      const hasBase = Number(plant.discountPercentage || plant.porcentajeAplicado || plant.descuentoDefectoCotizacionWeb || plant.descuentoMaximoUnidad) > 0;

      if (hasIva && hasBase) {
        return 1;
      }
      if (hasIva) {
        return 2;
      }
      if (hasBase) {
        return 3;
      }
      return 4;
    };

    const sorted = [...plants].sort((leftPlant, rightPlant) => {
      switch (selectedSort) {
        case SORT_OPTIONS.NAME_ASC:
          return plantNameCollator.compare(leftPlant.nombre || leftPlant.name || '', rightPlant.nombre || rightPlant.name || '');
        case SORT_OPTIONS.NAME_DESC:
          return plantNameCollator.compare(rightPlant.nombre || rightPlant.name || '', leftPlant.nombre || leftPlant.name || '');
        case SORT_OPTIONS.PRICE_ASC:
          return getPriceValue(leftPlant) - getPriceValue(rightPlant);
        case SORT_OPTIONS.PRICE_DESC:
          return getPriceValue(rightPlant) - getPriceValue(leftPlant);
        case SORT_OPTIONS.OFFER_ASC: {
          const leftTier = getOfferTier(leftPlant);
          const rightTier = getOfferTier(rightPlant);

          if (leftTier !== rightTier) {
            return rightTier - leftTier;
          }

          const leftOffer = getOfferValue(leftPlant);
          const rightOffer = getOfferValue(rightPlant);

          if (leftOffer.percentage !== rightOffer.percentage) {
            return leftOffer.percentage - rightOffer.percentage;
          }

          if (leftOffer.savings !== rightOffer.savings) {
            return leftOffer.savings - rightOffer.savings;
          }

          return getPriceValue(rightPlant) - getPriceValue(leftPlant);
        }
        case SORT_OPTIONS.OFFER_DESC: {
          const leftTier = getOfferTier(leftPlant);
          const rightTier = getOfferTier(rightPlant);

          if (leftTier !== rightTier) {
            return leftTier - rightTier;
          }

          const leftOffer = getOfferValue(leftPlant);
          const rightOffer = getOfferValue(rightPlant);

          if (leftOffer.percentage !== rightOffer.percentage) {
            return rightOffer.percentage - leftOffer.percentage;
          }

          if (leftOffer.savings !== rightOffer.savings) {
            return rightOffer.savings - leftOffer.savings;
          }

          return getPriceValue(leftPlant) - getPriceValue(rightPlant);
        }
        default:
          return 0;
      }
    });

    return sorted;
  }, [plants, selectedSort]);

  const filteredComunaOptions = useMemo(() => comunaOptions, [comunaOptions]);

  const routeProjectSlugs = useMemo(() => {
    if (routeFilters.projectSlugs.length > 0) {
      return routeFilters.projectSlugs;
    }

    if (!routeFilters.legacySlug) {
      return [];
    }

    const projectExists = proyectos.some((proyecto) => {
      const projectSlug = slugifySegment(proyecto.slug || proyecto.name || '');

      return projectSlug === routeFilters.legacySlug;
    });

    return projectExists ? [routeFilters.legacySlug] : [];
  }, [proyectos, routeFilters]);

  const routeProjectValues = useMemo(() => routeProjectSlugs
    .map((slug) => {
      const matchedProject = proyectos.find((proyecto) => slugifySegment(proyecto.slug || proyecto.name || '') === slug);

      return matchedProject?.salesforce_id ? `${matchedProject.salesforce_id}` : null;
    })
    .filter(Boolean), [proyectos, routeProjectSlugs]);

  const routeComunaSlugs = useMemo(() => {
    if (routeFilters.comunaSlugs.length > 0) {
      return routeFilters.comunaSlugs;
    }

    if (!routeFilters.legacySlug || routeProjectSlugs.length > 0) {
      return [];
    }

    return [routeFilters.legacySlug];
  }, [routeFilters, routeProjectSlugs]);

  const routeComunaValues = useMemo(() => routeComunaSlugs
    .map((slug) => filteredComunaOptions.find((comuna) => slugifySegment(comuna) === slug) || null)
    .filter(Boolean), [filteredComunaOptions, routeComunaSlugs]);

  const routeTipoProductoSlugs = useMemo(() => routeFilters.plantTypeSlugs || [], [routeFilters]);

  const routeTipoProductoValue = useMemo(() => {
    if (routeTipoProductoSlugs.length !== 1) {
      return '';
    }

    const routeSlug = routeTipoProductoSlugs[0];

    return PLANT_TYPE_FILTER_OPTIONS.find((value) => slugifySegment(value) === routeSlug) || '';
  }, [routeTipoProductoSlugs]);

  const preferredSiteUrl = useMemo(
    () => `${config?.site_url || 'https://sale.ileben.cl'}`.trim().replace(/\/+$/, ''),
    [config?.site_url]
  );

  const categoryProjectLinks = useMemo(() => proyectos
    .slice(0, 8)
    .map((proyecto) => ({
      label: proyecto.name,
      href: `${FILTER_BASE_PATH}/proyectos/${slugifySegment(proyecto.slug || proyecto.name || '')}`,
    }))
    .filter((link) => link.href !== `${FILTER_BASE_PATH}/proyectos/`), [proyectos]);

  const categoryComunaLinks = useMemo(() => filteredComunaOptions
    .slice(0, 8)
    .map((comuna) => ({
      label: comuna,
      href: `${FILTER_BASE_PATH}/comunas/${slugifySegment(comuna)}`,
    })), [filteredComunaOptions]);

  const breadcrumbItems = useMemo(() => {
    const baseItems = [{ label: 'Inicio', href: '/' }];

    if (currentPath.startsWith('/p/') && selectedPlantDetail) {
      const projectSlug = selectedPlantDetail.proyectoSlug || slugifySegment(selectedPlantDetail.proyectoNombre);
      const projectName = selectedPlantDetail.proyectoNombre || selectedPlantDetail.proyecto?.name || 'Proyecto';

      baseItems.push({ label: 'Plantas', href: '/plantas' });

      if (projectSlug) {
        baseItems.push({
          label: projectName,
          href: `${FILTER_BASE_PATH}/proyectos/${projectSlug}`,
        });
      }

      baseItems.push({
        label: `Unidad ${selectedPlantDetail.nombre || selectedPlantDetail.name || ''}`.trim(),
        href: null,
        current: true,
      });

      return baseItems;
    }

    if (currentPath === '/plantas' || currentPath === '/f' || currentPath.startsWith('/f/')) {
      baseItems.push({ label: 'Plantas', href: currentPath === '/plantas' ? null : '/plantas', current: currentPath === '/plantas' });

      if (currentPath.startsWith('/f/')) {
        baseItems.push({ label: 'Resultados filtrados', href: null, current: true });
      }
    }

    return baseItems;
  }, [currentPath, selectedPlantDetail]);

  const activeFilterCount = selectedProyecto.length
    + selectedDormitorios.length
    + selectedBanos.length
    + (selectedPiso ? 1 : 0)
    + (selectedOrientacion ? 1 : 0)
    + (selectedTipoProducto ? 1 : 0)
    + (selectedEntrega ? 1 : 0)
    + selectedComuna.length
    + (selectedRegion ? 1 : 0)
    + (selectedPrecioMin ? 1 : 0)
    + (selectedPrecioMax ? 1 : 0);

  const buildPlantDetailPath = useCallback((plant) => {
    const projectSlug = plant?.proyectoSlug || slugifySegment(plant?.proyectoNombre || plant?.proyecto?.name);
    const unitName = `${plant?.nombre || plant?.name || ''}`.trim();

    if (!projectSlug || !unitName) {
      return '/';
    }

    return `${PLANT_DETAIL_BASE_PATH}/${encodeURIComponent(projectSlug)}/${encodeURIComponent(unitName)}`;
  }, []);

  const seoProps = useMemo(() => {
    const seoConfig = config?.seo || {};
    const siteName = config?.site_name || 'iLeben';
    const siteDescription = config?.site_description || 'Descubre departamentos inmobiliarios disponibles para compra en Chile.';
    const siteUrl = preferredSiteUrl;
    const seoPolicy = resolveSeoPolicy({
      pathname: currentPath,
      search: typeof window !== 'undefined' ? (window.location.search || '') : '',
    });

    const isListingPage = currentPath === '/plantas' || currentPath === '/f' || currentPath.startsWith('/f/');
    const isDetailPage = currentPath.startsWith('/p/') && Boolean(selectedPlantDetail);

    let title = seoConfig.default_meta_title || `${siteName} | Inicio`;
    let description = siteDescription;
    let canonical = `${siteUrl || (typeof window !== 'undefined' ? window.location.origin : '')}/`;
    let ogType = 'website';

    if (isDetailPage) {
      const plantName = `${selectedPlantDetail?.nombre || selectedPlantDetail?.name || 'Planta'}`.trim();
      const projectName = `${selectedPlantDetail?.proyectoNombre || selectedPlantDetail?.proyecto?.name || ''}`.trim();
      const comunaName = `${selectedPlantDetail?.proyectoComuna || selectedPlantDetail?.proyecto?.comuna || ''}`.trim();
      const price = formatSeoPrice(selectedPlantDetail?.precioSeleccionado || selectedPlantDetail?.precioFinal || selectedPlantDetail?.precioBase);
      const detailPath = buildPlantDetailPath(selectedPlantDetail);

      title = `${siteName} | ${plantName}${comunaName ? ` en ${comunaName}` : ''}`;
      description = [
        'Conoce esta unidad inmobiliaria',
        projectName ? `del proyecto ${projectName}` : '',
        comunaName ? `en ${comunaName}` : '',
        price ? `con valor referencial ${price}` : '',
      ].filter(Boolean).join(' ').replace(/\s+/g, ' ').trim();
      canonical = `${siteUrl || (typeof window !== 'undefined' ? window.location.origin : '')}${detailPath}`;
      ogType = 'product';
    } else if (isListingPage) {
      const projectLabels = selectedProyecto
        .map((value) => proyectos.find((proyecto) => `${proyecto.salesforce_id}` === `${value}`)?.name)
        .filter(Boolean)
        .slice(0, 2);
      const comunaLabels = selectedComuna.slice(0, 2);
      const listingSuffix = [
        projectLabels.length > 0 ? `Proyectos: ${projectLabels.join(', ')}` : '',
        comunaLabels.length > 0 ? `Comunas: ${comunaLabels.join(', ')}` : '',
      ].filter(Boolean).join(' | ');

      title = listingSuffix
        ? `${siteName} | Departamentos - ${listingSuffix}`
        : `${siteName} | Departamentos en venta`;
      description = totalPlants > 0
        ? `Explora ${totalPlants} unidades disponibles en venta. Filtra por proyecto, comuna y características para encontrar tu próximo departamento.`
        : 'Explora departamentos en venta y filtra por proyecto, comuna y características.';
      canonical = `${siteUrl || (typeof window !== 'undefined' ? window.location.origin : '')}${currentPath === '/plantas' ? '/f' : currentPath}`;

      if (seoPolicy.isTemporaryFilterVariant) {
        canonical = `${siteUrl || (typeof window !== 'undefined' ? window.location.origin : '')}/f`;
      }
    }

    let ogImage = seoConfig.og_image;
    if (isDetailPage) {
      ogImage = selectedPlantDetail?.imageUrl || selectedPlantDetail?.coverImage || seoConfig.og_image;
    }

    return {
      title,
      description,
      keywords: seoConfig.meta_keywords,
      author: seoConfig.meta_author,
      canonical,
      robots: seoPolicy.robots || seoConfig.robots_default || 'index,follow',
      ogImage,
      ogType,
      twitterCard: 'summary_large_image',
      twitterSite: seoConfig.twitter_site,
    };
  }, [
    buildPlantDetailPath,
    config?.seo,
    config?.site_description,
    config?.site_name,
    currentPath,
    preferredSiteUrl,
    proyectos,
    selectedComuna,
    selectedPlantDetail,
    selectedProyecto,
    totalPlants,
  ]);

  useEffect(() => {
    if (!(currentPath.startsWith('/p/') && selectedPlantDetail)) {
      removeStructuredData('product');
      removeStructuredData('product-breadcrumb');
      return;
    }

    const detailPath = buildPlantDetailPath(selectedPlantDetail);
    const detailUrl = `${preferredSiteUrl}${detailPath}`;
    const projectSlug = selectedPlantDetail.proyectoSlug || slugifySegment(selectedPlantDetail.proyectoNombre || selectedPlantDetail.proyecto?.name);
    const projectName = selectedPlantDetail.proyectoNombre || selectedPlantDetail.proyecto?.name || 'Proyecto';
    const productName = `Planta ${selectedPlantDetail.nombre || selectedPlantDetail.name || ''} - ${projectName}`;
    const numericPrice = Number(selectedPlantDetail.precioSeleccionado || selectedPlantDetail.precioFinal || selectedPlantDetail.precioBase || selectedPlantDetail.precioLista || 0);
    const availability = selectedPlantDetail.isPaid || selectedPlantDetail.isReserved || selectedPlantDetail.isAvailable === false
      ? 'https://schema.org/SoldOut'
      : 'https://schema.org/InStock';

    const hasPostalAddress = Boolean(selectedPlantDetail.proyectoDireccion || selectedPlantDetail.proyectoComuna);
    const postalAddress = hasPostalAddress
      ? {
        '@type': 'PostalAddress',
        streetAddress: selectedPlantDetail.proyectoDireccion || undefined,
        addressLocality: selectedPlantDetail.proyectoComuna || undefined,
        addressRegion: selectedPlantDetail.proyectoRegion || undefined,
        addressCountry: 'CL',
      }
      : undefined;

    const floorSize = selectedPlantDetail.superficieUtil > 0
      ? {
        '@type': 'QuantitativeValue',
        value: selectedPlantDetail.superficieUtil,
        unitCode: 'MTK',
      }
      : undefined;

    const productSchema = {
      '@context': 'https://schema.org',
      '@type': ['Product', 'RealEstateListing'],
      name: productName,
      url: detailUrl,
      category: selectedPlantDetail.tipoProducto || 'Inmobiliario',
      sku: selectedPlantDetail.sku || `${projectSlug || 'proyecto'}-${slugifySegment(selectedPlantDetail.nombre || selectedPlantDetail.name || '')}`,
      image: selectedPlantDetail.imageUrl || selectedPlantDetail.coverImage || undefined,
      brand: {
        '@type': 'Brand',
        name: config?.site_name || 'iLeben',
      },
      description: selectedPlantDetail.proyectoDescripcion || `Unidad ${selectedPlantDetail.nombre || selectedPlantDetail.name || ''} en ${projectName}`,
      offers: {
        '@type': 'Offer',
        url: detailUrl,
        availability,
        priceCurrency: 'CLF',
        price: Number.isFinite(numericPrice) && numericPrice > 0 ? numericPrice : undefined,
        itemCondition: 'https://schema.org/NewCondition',
      },
      about: {
        '@type': selectedPlantDetail.tipoProducto === 'CASA' ? 'SingleFamilyResidence' : 'Apartment',
        name: productName,
        numberOfRooms: selectedPlantDetail.programa || undefined,
        floorSize,
        address: postalAddress,
      },
    };

    const breadcrumbSchema = {
      '@context': 'https://schema.org',
      '@type': 'BreadcrumbList',
      itemListElement: [
        {
          '@type': 'ListItem',
          position: 1,
          name: 'Inicio',
          item: `${preferredSiteUrl}/`,
        },
        {
          '@type': 'ListItem',
          position: 2,
          name: 'Plantas',
          item: `${preferredSiteUrl}/plantas`,
        },
        {
          '@type': 'ListItem',
          position: 3,
          name: projectName,
          item: `${preferredSiteUrl}${FILTER_BASE_PATH}/proyectos/${projectSlug}`,
        },
        {
          '@type': 'ListItem',
          position: 4,
          name: productName,
          item: detailUrl,
        },
      ],
    };

    setStructuredData('product', productSchema);
    setStructuredData('product-breadcrumb', breadcrumbSchema);

    return () => {
      removeStructuredData('product');
      removeStructuredData('product-breadcrumb');
    };
  }, [
    buildPlantDetailPath,
    config?.site_name,
    currentPath,
    preferredSiteUrl,
    selectedPlantDetail,
  ]);

  const handleInternalNavigationLink = useCallback((event, href) => {
    if (!href || !href.startsWith('/')) {
      return;
    }

    event.preventDefault();
    onNavigate?.(appendPreviewTokenToUrl(href));
  }, [onNavigate]);

  const mapPlant = useCallback((plant) => {
    const precioBase = Number(plant.precio_base) || 0;
    const precioLista = Number(plant.precio_lista) || 0;
    const descuentoMaximoUnidad = Number(plant.descuento_maximo_unidad ?? plant.proyecto?.descuento_maximo_unidad) || 0;
    const descuentoDefectoCotizacionWeb = Number(plant.descuento_defecto_cotizacion_web ?? plant.proyecto?.descuento_defecto_cotizacion_web) || 0;
    const descuentoIva = Number(plant.descuento_iva ?? plant.proyecto?.descuento_iva) || 0;
    const porcentajeAplicado = pricePercentageSource === 'max_unit'
      ? descuentoMaximoUnidad
      : descuentoDefectoCotizacionWeb;
    const unitDiscountPercentage = porcentajeAplicado > 0 ? porcentajeAplicado : 0;
    const discountPercentage = unitDiscountPercentage;
    const hasIvaDiscount = descuentoIva > 0;
    const totalDiscountPercentage = hasIvaDiscount
      ? Number((discountPercentage + descuentoIva).toFixed(2))
      : Number(discountPercentage.toFixed(2));

    const activeDiscount = totalDiscountPercentage > 0 ? totalDiscountPercentage : 0;
    const precioCalculadoPorPorcentaje = activeDiscount > 0 && precioLista > 0
      ? Math.max(0, precioLista - ((precioLista * activeDiscount) / 100))
      : 0;
    const precioFinalApi = Number(plant.precio_final) || 0;
    const precioFinal = precioCalculadoPorPorcentaje > 0
      ? precioCalculadoPorPorcentaje
      : (precioFinalApi > 0 ? precioFinalApi : precioBase);
    const precioSeleccionado = activeDiscount > 0
      ? precioFinal
      : (priceSource === 'base' ? precioBase : (precioFinal > 0 ? precioFinal : precioBase));
    const precioSeleccionadoEtiqueta = activeDiscount > 0 || (priceSource !== 'base' && precioFinal < precioLista)
      ? (isSaleEventActive ? 'Precio Sale: ' : 'Precio Final: ')
      : 'Precio Base: ';

    const advisorsSource = Array.isArray(plant.asesores) && plant.asesores.length > 0
      ? plant.asesores
      : (Array.isArray(plant.proyecto?.asesores) ? plant.proyecto.asesores : []);

    return {
      ...plant,
      nombre: plant.name,
      contactLink: `${plant.contact_link ?? ''}`.trim(),
      programa: plant.programa,
      coverImage: plant.cover_image_url || plant.cover_image_media?.url || '',
      interiorImage: plant.interior_image_url || plant.interior_image_media?.url || '',
      precioBase,
      precioLista,
      precioFinal,
      precioSeleccionado,
      precioSeleccionadoEtiqueta,
      porcentajeAplicado,
      descuentoMaximoUnidad,
      porcentajeMaximoUnidad: descuentoMaximoUnidad,
      descuentoDefectoCotizacionWeb,
      descuentoIva,
      descuento_iva: descuentoIva,
      hasIvaDiscount,
      discountPercentage,
      totalDiscountPercentage,
      unidadSale: Boolean(plant.unidad_sale),
      reservaExigidaPeso: Number(plant.proyecto?.valor_reserva_exigido_defecto_peso) || 0,
      proyectoNombre: plant.proyecto?.name,
      proyectoSlug: plant.proyecto?.slug || slugifySegment(plant.proyecto?.name),
      proyectoDescripcion: plant.proyecto?.descripcion,
      proyectoDireccion: plant.proyecto?.direccion,
      proyectoComuna: plant.proyecto?.comuna,
      proyectoRegion: plant.proyecto?.region,
      proyectoEntregaInmediata: Boolean(plant.proyecto?.entrega_inmediata ?? plant.entrega_inmediata),
      proyectoEtapa: Boolean(plant.proyecto?.entrega_inmediata ?? plant.entrega_inmediata)
        ? 'Entrega inmediata'
        : plant.proyecto?.etapa,
      superficieUtil: Number(plant.superficie_util) || 0,
      superficieTotal: Number(plant.superficie_total_principal) || 0,
      asesores: advisorsSource.map((asesor) => ({
        id: asesor.id,
        fullName: asesor.full_name,
        firstName: asesor.first_name,
        lastName: asesor.last_name,
        email: asesor.email,
        whatsapp: asesor.whatsapp_owner,
        whatsappRedirectUrl: `${asesor.whatsapp_redirect_url ?? ''}`.trim() || null,
        manualAvatarUrl: `${asesor.avatar_manual_url ?? asesor.avatar_image_media?.url ?? ''}`.trim() || null,
        avatarUrl: asesor.avatar_url,
      })),
      isPaid: !!plant.is_paid,
      isAvailable: !!plant.is_available,
      isReserved: !!plant.active_reservation,
      tipoProducto: `${plant.tipo_producto ?? ''}`.trim().toUpperCase(),
    };
  }, [isSaleEventActive, priceSource, pricePercentageSource]);

  useEffect(() => {
    if (!canRenderPlantsCatalog) {
      return;
    }

    const fetchLocationFilters = async () => {
      try {
        const data = await PlantsService.getLocationFilters();
        setOrientacionOptions(data.orientaciones || []);
        setEntregaOptions(getConfiguredEntregaAliases(data.entregas || []));
        setRegionOptions(data.regions || []);
        setComunaOptions(data.comunas || []);
        setComunasByRegion(data.comunas_by_region || {});
        setPisoOptions(data.pisos || []);
      } catch {
        return;
      }
    };

    fetchLocationFilters();
  }, [canRenderPlantsCatalog]);

  useEffect(() => {
    if (!canRenderPlantsCatalog) {
      return;
    }

    const fetchProjects = async () => {
      try {
        const data = await proyectosService.getProyectos({
          perPage: 100,
          fields: 'id,salesforce_id,name,slug,comuna',
        });

        setProyectos(data.data || []);
      } catch {
        setProyectos([]);
      }
    };

    fetchProjects();
  }, [canRenderPlantsCatalog]);

  useEffect(() => {
    const validComunas = tempComuna.filter((comuna) => filteredComunaOptions.includes(comuna));

    if (validComunas.length !== tempComuna.length) {
      setTempComuna(validComunas);
    }
  }, [tempComuna, filteredComunaOptions]);

  useEffect(() => {
    if (!routeFilters.legacySlug && routeProjectSlugs.length === 0 && routeComunaSlugs.length === 0 && routeTipoProductoSlugs.length === 0) {
      return;
    }

    setTempProyecto(routeProjectValues);
    setSelectedProyecto(routeProjectValues);
    setTempComuna(routeComunaValues);
    setSelectedComuna(routeComunaValues);
    if (routeTipoProductoValue) {
      setTempTipoProducto(routeTipoProductoValue);
      setSelectedTipoProducto(routeTipoProductoValue);
    }
    setPage(1);
  }, [routeComunaSlugs.length, routeComunaValues, routeFilters.legacySlug, routeProjectSlugs.length, routeProjectValues, routeTipoProductoSlugs.length, routeTipoProductoValue]);

  const loadPlants = useCallback(async () => {
    if (canRenderPlantsCatalog === false) {
      setPlants([]);
      setTotalPages(1);
      setTotalPlants(0);
      setError(null);
      setLoading(false);

      return;
    }

    const requestId = ++latestPlantsRequestRef.current;

    try {
      setLoading(true);
      setError(null);

      const filters = {
        page,
        // available: true,
      };

      if (selectedSort && SORT_TO_API[selectedSort]) {
        filters.sort_by = SORT_TO_API[selectedSort].sortBy;
        filters.sort_direction = SORT_TO_API[selectedSort].sortDirection;
      }

      if (routeFilters.legacySlug) {
        filters.catalog_slug = routeFilters.legacySlug;
      }

      if (routeProjectSlugs.length > 0) {
        filters.project_slug = routeProjectSlugs;
      } else if (selectedProyecto.length > 0) {
        filters.salesforce_proyecto_id = selectedProyecto;
      }

      if (selectedDormitorios.length > 0) {
        filters.programa = selectedDormitorios;
      }

      if (selectedBanos.length > 0) {
        filters.programa2 = selectedBanos;
      }

      if (selectedPiso) {
        filters.piso = selectedPiso;
      }

      if (selectedOrientacion) {
        filters.orientacion = selectedOrientacion;
      }

      if (routeTipoProductoSlugs.length > 0) {
        filters.tipo_producto_slug = routeTipoProductoSlugs;
      } else if (selectedTipoProducto) {
        filters.tipo_producto = selectedTipoProducto;
      }

      if (selectedEntrega) {
        const aliasProjectSlugs = getProjectSlugsByAlias(selectedEntrega);

        if (aliasProjectSlugs.length > 0) {
          if (Array.isArray(filters.project_slug) && filters.project_slug.length > 0) {
            const intersection = filters.project_slug.filter((slug) => aliasProjectSlugs.includes(slug));
            filters.project_slug = intersection;
          } else {
            filters.project_slug = aliasProjectSlugs;
          }
        } else {
          const groupedStageKeys = getStageKeysByAlias(selectedEntrega);
          filters.entrega = groupedStageKeys.length > 0 ? groupedStageKeys : selectedEntrega;
        }
      }

      if (routeComunaSlugs.length > 0) {
        filters.comuna_slug = routeComunaSlugs;
      }

      if (routeComunaValues.length > 0 || selectedComuna.length > 0) {
        filters.comuna = routeComunaValues.length > 0 ? routeComunaValues : selectedComuna;
      }

      if (selectedRegion) {
        filters.region = selectedRegion;
      }

      if (selectedPrecioMin) {
        filters.min_precio = selectedPrecioMin;
      }

      if (selectedPrecioMax) {
        filters.max_precio = selectedPrecioMax;
      }

      if (isSaleEventActive) {
        filters.evento_sale = 1;
      }

      const data = await PlantsService.getAll(filters);

      if (requestId !== latestPlantsRequestRef.current) {
        return;
      }

      const totalCount = data.total ?? data.data?.length ?? 0;

      const mappedPlants = (data.data || []).map((plant) => mapPlant(plant));
      const visiblePlants = isSaleEventActive
        ? mappedPlants.filter((plant) => Boolean(plant.unidadSale) || Number(plant.porcentajeMaximoUnidad || plant.discountPercentage || plant.porcentajeAplicado) > 0)
        : mappedPlants;

      setPlants(visiblePlants);
      setTotalPages(data.last_page || 1);
      setTotalPlants(isSaleEventActive ? (data.total ?? visiblePlants.length) : totalCount);
    } catch (err) {
      if (requestId !== latestPlantsRequestRef.current) {
        return;
      }

      const errorInfo = {
        type: err.type || 'unknown',
        message: err.message || 'Error al cargar las plantas',
        userMessage: err.userMessage || 'No se pudieron cargar las plantas. Por favor, intenta de nuevo.',
        title: 'Error al cargar plantas',
        canRetry: isRetryableError(err),
      };
      setError(errorInfo);
    } finally {
      if (requestId === latestPlantsRequestRef.current) {
        setLoading(false);
      }
    }
  }, [
    page,
    routeComunaSlugs,
    routeComunaValues,
    routeFilters,
    routeProjectSlugs,
    routeTipoProductoSlugs,
    selectedProyecto,
    selectedDormitorios,
    selectedBanos,
    selectedPiso,
    selectedOrientacion,
    selectedTipoProducto,
    selectedEntrega,
    selectedComuna,
    selectedRegion,
    selectedPrecioMin,
    selectedPrecioMax,
    selectedSort,
    isSaleEventActive,
    canRenderPlantsCatalog,
    mapPlant,
  ]);

  // Cargar plantas cuando cambian los filtros (espera config en cold load para evitar doble request con evento_sale)
  useEffect(() => {
    if (configLoading && !config) {
      return;
    }

    loadPlants();
  }, [loadPlants, configLoading, config]);

  const handleSelectPlantDetail = useCallback((plant) => {
    if (!plant) {
      return;
    }

    if (plant.isPaid || plant.isReserved || plant.isAvailable === false) {
      setCheckoutError({
        userMessage: 'Esta planta ya no esta disponible para abrir su detalle porque fue reservada o pagada.',
      });

      return;
    }

    trackEvent('plant_click', {
      plant_id: plant.id,
      plant_name: plant.nombre || plant.name || null,
      project_name: plant.proyectoNombre || plant.proyecto?.name || null,
      product_type: plant.tipoProducto || null,
      price: plant.precioSeleccionado || plant.precioFinal || plant.precioBase || null,
    });

    const currentUrl = getCurrentBrowserUrl();
    const nextPath = buildPlantDetailPath(plant);

    const openPlantDetail = () => {
      setSelectedPlantDetail(plant);

      if (currentUrl !== nextPath) {
        const previousUrl = parsePlantDetailPath(window.location.pathname)
          ? normalizeBrowserUrl(window.history.state?.previousUrl || '/')
          : currentUrl;

        const targetUrl = appendPreviewTokenToUrl(nextPath);
        window.history.pushState({ plantDetail: true, previousUrl }, '', targetUrl);

        trackPageView({
          path: targetUrl,
          title: `${config?.site_name || 'iLeben'} | Planta ${plant.nombre || plant.name || ''}`,
        });
      }
    };

    if (selectedPlantDetail?.id === plant.id) {
      setSelectedPlantDetail(null);
      queueMicrotask(openPlantDetail);

      return;
    }

    openPlantDetail();
  }, [buildPlantDetailPath, config?.site_name, selectedPlantDetail]);

  const handleClosePlantDetail = useCallback(() => {
    setSelectedPlantDetail(null);
    setRoutePlantLoading(false);

    const rawTargetUrl = parsePlantDetailPath(window.location.pathname)
      ? normalizeBrowserUrl(window.history.state?.previousUrl || '/plantas')
      : normalizeBrowserUrl(window.location.pathname || '/');
    const targetUrl = appendPreviewTokenToUrl(rawTargetUrl);

    window.history.replaceState({}, '', targetUrl);
    window.dispatchEvent(new PopStateEvent('popstate'));

    setRoutePlantParams(null);
  }, [currentPath]);

  useEffect(() => {
    const handlePopState = () => {
      const parsed = parsePlantDetailPath(window.location.pathname);
      setRoutePlantParams(parsed);

      if (!parsed) {
        setRoutePlantLoading(false);
        setSelectedPlantDetail(null);
      }
    };

    window.addEventListener('popstate', handlePopState);

    return () => {
      window.removeEventListener('popstate', handlePopState);
    };
  }, []);

  useEffect(() => {
    let isMounted = true;

    const loadPlantFromRoute = async () => {
      if (!canRenderPlantsCatalog) {
        setRoutePlantLoading(false);
        setSelectedPlantDetail(null);

        return;
      }

      if (!routePlantParams) {
        setRoutePlantLoading(false);
        return;
      }

      if (loading) {
        setRoutePlantLoading(true);

        return;
      }

      const normalizedRouteUnitName = routePlantParams.unitName.trim().toLowerCase();
      const normalizedRouteUnitSlug = slugifySegment(routePlantParams.unitName);

      const plantInList = plants.find((plant) => (
        (plant.proyectoSlug || slugifySegment(plant.proyectoNombre)) === routePlantParams.projectSlug
        && (
          `${plant.nombre}`.trim().toLowerCase() === normalizedRouteUnitName
          || slugifySegment(plant.nombre) === normalizedRouteUnitSlug
        )
      ));

      if (plantInList) {
        try {
          const latestPlant = await PlantsService.getById(plantInList.id);

          if (!isMounted) {
            return;
          }

          const mappedLatestPlant = mapPlant(latestPlant);

          if (mappedLatestPlant.isPaid || mappedLatestPlant.isReserved || mappedLatestPlant.isAvailable === false) {
            setCheckoutError({
              userMessage: 'Esta planta ya no esta disponible para abrir su detalle porque fue reservada o pagada.',
            });
            setSelectedPlantDetail(null);
            setRoutePlantLoading(false);

            return;
          }

          setRoutePlantLoading(false);
          setSelectedPlantDetail(mappedLatestPlant);

          return;
        } catch {
          if (!isMounted) {
            return;
          }

          setRoutePlantLoading(false);
          setSelectedPlantDetail(plantInList);

          return;
        }

      }

      setRoutePlantLoading(true);

      try {
        const plantFromApi = await PlantsService.getByProjectAndUnit(routePlantParams.projectSlug, routePlantParams.unitName);

        if (!isMounted) {
          return;
        }

        const mappedPlant = mapPlant(plantFromApi);

        if (mappedPlant.isPaid || mappedPlant.isReserved || mappedPlant.isAvailable === false) {
          setCheckoutError({
            userMessage: 'Esta planta ya no esta disponible para abrir su detalle porque fue reservada o pagada.',
          });
          setSelectedPlantDetail(null);

          return;
        }

        setSelectedPlantDetail(mappedPlant);
      } catch {
        if (!isMounted) {
          return;
        }

        setSelectedPlantDetail(null);
      } finally {
        if (isMounted) {
          setRoutePlantLoading(false);
        }
      }
    };

    loadPlantFromRoute();

    return () => {
      isMounted = false;
    };
  }, [routePlantParams, plants, loading, mapPlant, canRenderPlantsCatalog]);

  // Animaciones del Hero con GSAP
  useEffect(() => {
    if (configLoading || !heroRef.current) {
      return;
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isMobileViewport = window.matchMedia('(max-width: 768px)').matches;

    if (prefersReducedMotion || isMobileViewport) {
      return;
    }

    let isCancelled = false;
    let ctx = null;
    let idleHandle = null;
    let timeoutHandle = null;

    const runHeroAnimation = async () => {
      const { default: gsap } = await import('gsap');

      if (isCancelled || !heroRef.current) {
        return;
      }

      ctx = gsap.context(() => {
        const tl = gsap.timeline();

        const logo = heroRef.current.querySelector('.hero-logo');
        if (logo) {
          tl.fromTo(logo, {
            y: -90,
            opacity: 0,
          }, {
            y: 0,
            opacity: 1,
            duration: 1.8,
            ease: 'back.out(1.7)',
          }, 0);
        }

        const heroTextTargets = heroRef.current.querySelectorAll('.hero-section h1, .hero-section p');

        if (heroTextTargets.length > 0) {
          tl.fromTo(heroTextTargets, {
            y: -50,
            opacity: 0,
          }, {
            y: 0,
            opacity: 1,
            duration: 0.8,
            ease: 'power2.out',
            stagger: 0.1,
          }, 0.5);
        }

        const plantsHeader = heroRef.current.querySelector('.plants-header');

        if (plantsHeader) {
          tl.fromTo(plantsHeader, {
            opacity: 0,
          }, {
            opacity: 1,
            duration: 1,
            ease: 'power1.out',
          }, 0.7);
        }

        const filtersDetails = heroRef.current.querySelector('.filters-details');

        if (filtersDetails) {
          tl.fromTo(filtersDetails, {
            opacity: 0,
          }, {
            opacity: 1,
            duration: 1,
            ease: 'power1.out',
          }, 1);
        }
      }, heroRef);
    };

    if (typeof window.requestIdleCallback === 'function') {
      idleHandle = window.requestIdleCallback(() => {
        runHeroAnimation();
      }, { timeout: 1500 });
    } else {
      timeoutHandle = window.setTimeout(() => {
        runHeroAnimation();
      }, 350);
    }

    return () => {
      isCancelled = true;

      if (idleHandle !== null && typeof window.cancelIdleCallback === 'function') {
        window.cancelIdleCallback(idleHandle);
      }

      if (timeoutHandle !== null) {
        window.clearTimeout(timeoutHandle);
      }

      if (ctx) {
        ctx.revert();
      }
    };
  }, [configLoading]);

  const syncCatalogUrl = useCallback((projectValues, comunaValues, plantTypeValue) => {
    const projectSlugs = (Array.isArray(projectValues) ? projectValues : [projectValues])
      .map((value) => proyectos.find((proyecto) => `${proyecto.salesforce_id}` === `${value}`))
      .map((proyecto) => slugifySegment(proyecto?.slug || proyecto?.name || ''))
      .filter(Boolean);

    const comunaSlugs = (Array.isArray(comunaValues) ? comunaValues : [comunaValues])
      .map((value) => slugifySegment(value))
      .filter(Boolean);

    const plantTypeSlugs = (Array.isArray(plantTypeValue) ? plantTypeValue : [plantTypeValue])
      .map((value) => slugifySegment(value))
      .filter(Boolean);

    const segments = [];

    if (projectSlugs.length > 0) {
      segments.push('proyectos', projectSlugs.join(','));
    }

    if (plantTypeSlugs.length > 0) {
      segments.push('tipos', plantTypeSlugs.join(','));
    }

    if (comunaSlugs.length > 0) {
      segments.push('comunas', comunaSlugs.join(','));
    }

    if (segments.length === 0) {
      if (currentPath.startsWith('/p/') || currentPath === '/f' || currentPath.startsWith('/f/')) {
        onNavigate?.('/');
      }

      return;
    }

    onNavigate?.(`${FILTER_BASE_PATH}/${segments.join('/')}`);
  }, [currentPath, onNavigate, proyectos]);

  // Aplicar filtros
  const handleApplyFilters = () => {
    setSelectedProyecto(tempProyecto);
    setSelectedDormitorios(tempDormitorios);
    setSelectedBanos(tempBanos);
    setSelectedPiso(tempPiso);
    setSelectedOrientacion(tempOrientacion);
    setSelectedTipoProducto(tempTipoProducto);
    setSelectedEntrega(tempEntrega);
    setSelectedComuna(tempComuna);
    setSelectedRegion(tempRegion);
    setSelectedPrecioMin(tempPrecioMin);
    setSelectedPrecioMax(tempPrecioMax);
    setPage(1); // Volver a la primera página al aplicar filtros
    syncCatalogUrl(tempProyecto, tempComuna, tempTipoProducto);
  };

  // Limpiar filtros
  const handleClearFilters = () => {
    setTempProyecto([]);
    setTempDormitorios([]);
    setTempBanos([]);
    setTempPiso('');
    setTempOrientacion('');
    setTempTipoProducto('');
    setTempEntrega('');
    setTempComuna([]);
    setTempRegion('');
    setTempPrecioMin('');
    setTempPrecioMax('');
    setSelectedProyecto([]);
    setSelectedDormitorios([]);
    setSelectedBanos([]);
    setSelectedPiso('');
    setSelectedOrientacion('');
    setSelectedTipoProducto('');
    setSelectedEntrega('');
    setSelectedComuna([]);
    setSelectedRegion('');
    setSelectedPrecioMin('');
    setSelectedPrecioMax('');
    setPage(1);

    if (currentPath.startsWith('/p/') || currentPath === '/f' || currentPath.startsWith('/f/')) {
      onNavigate?.('/');
    }
  };

  // Manejar compra directo desde la tarjeta
  const handleQuickCheckout = async (plant) => {
    try {
      trackEvent('reserve_click', {
        plant_id: plant?.id || null,
        plant_name: plant?.nombre || plant?.name || null,
        project_name: plant?.proyectoNombre || plant?.proyecto?.name || null,
        product_type: plant?.tipoProducto || null,
      });

      setCheckoutLoading(true);
      setCheckoutError(null);
      setManualPayment(null);

      const availableGateways = await CheckoutService.getAvailableGateways(plant?.id);

      setGateways(availableGateways);
      setPlantForCheckout(plant);
      setGatewayDialogOpen(true);
    } catch (err) {
      setCheckoutError({
        type: err.type || 'gateway',
        message: err.message || 'Error al cargar pasarelas',
        userMessage: err.userMessage || 'No se pudieron cargar las pasarelas de pago para este proyecto.',
        title: 'Aviso',
      });
    } finally {
      setCheckoutLoading(false);
    }
  };

  // Confirmar checkout con pasarela seleccionada
  const handleConfirmCheckout = async ({ plantId, gateway, sessionToken, turnstileToken, userData }) => {
    try {
      setCheckoutLoading(true);
      setCheckoutError(null);
      const response = await CheckoutService.initiate(
        plantId,
        1,
        gateway,
        userData,
        sessionToken,
        turnstileToken,
      );

      const currentUser = authService.getCurrentUser();
      if (currentUser) {
        localStorage.setItem('user', JSON.stringify({
          ...currentUser,
          ...userData,
        }));
      }

      trackEvent('checkout_start', {
        plant_id: plantId,
        gateway,
        flow: response.flow === 'manual' ? 'manual' : 'redirect',
      });

      triggerPaymentConversion(config?.conversion_scripts, {
        payment_id: response?.payment?.id || response?.payment_id || response?.id || '',
        order_id: response?.order_id || response?.buy_order || response?.payment?.buy_order || '',
        amount: response?.amount || response?.payment?.amount || plantForCheckout?.precio_final || '',
        gateway,
        unit_id: plantId,
        project_id: plantForCheckout?.proyecto_id || plantForCheckout?.proyecto || '',
        customer_email: userData?.email || '',
        customer_name: userData?.name || '',
        customer_phone: userData?.phone || '',
        customer_rut: userData?.rut || '',
      });

      if (response.flow === 'manual') {
        setManualPayment(response);
        setCheckoutLoading(false);
        return;
      }

      // En flujo redireccionado no cerramos el dialogo manualmente.
      // Si se cierra dispara release() de la reserva justo antes de salir a Transbank.
      CheckoutService.redirect(response);
    } catch (err) {
      trackEvent('checkout_error', {
        plant_id: plantId,
        gateway,
        reason: err?.type || 'unknown',
        error_message: err?.userMessage || err?.message || 'Error al iniciar checkout',
      });

      setCheckoutError({
        type: err.type || 'unknown',
        message: err.message || 'Error en checkout',
        userMessage: err.userMessage || 'Error al iniciar el checkout. Por favor, intenta de nuevo.',
        title: 'Error en el pago',
        details: err.details,
      });
      setCheckoutLoading(false);
    }
  };

  const handleManualProofSubmission = async ({ paymentId, proofFile }) => {
    try {
      setManualProofLoading(true);
      const response = await CheckoutService.submitManualProof(paymentId, proofFile);

      triggerPaymentConversion(config?.conversion_scripts, {
        payment_id: paymentId,
        order_id: manualPayment?.order_id || manualPayment?.buy_order || '',
        amount: manualPayment?.amount || '',
        gateway: 'manual',
        unit_id: manualPayment?.unit_id || plantForCheckout?.id || '',
        project_id: plantForCheckout?.proyecto_id || plantForCheckout?.proyecto || '',
        customer_email: manualPayment?.customer_email || '',
        customer_name: manualPayment?.customer_name || '',
        customer_phone: manualPayment?.customer_phone || '',
        customer_rut: manualPayment?.customer_rut || '',
      });

      setManualPayment((current) => (current ? {
        ...current,
        proofSubmitted: true,
      } : current));

      return response;
    } finally {
      setManualProofLoading(false);
    }
  };

  if (configLoading) {
    return (
      <div className="home-container">
        <div className="loading-skeletons wa-stack wa-gap-l">
          <wa-card appearance="filled">
            <div className="wa-stack wa-gap-s" style={{ padding: '1.5rem' }}>
              <wa-skeleton effect="pulse" style={{ height: '28px', width: '35%', margin: '0 auto' }}></wa-skeleton>
              <wa-skeleton effect="pulse" style={{ height: '18px', width: '60%', margin: '0 auto' }}></wa-skeleton>
            </div>
          </wa-card>

          <div className="wa-stack wa-gap-xs">
            <wa-skeleton effect="pulse" style={{ height: '26px', width: '220px' }}></wa-skeleton>
            <wa-skeleton effect="pulse" style={{ height: '16px', width: '320px' }}></wa-skeleton>
          </div>

          <wa-card appearance="outlined">
            <div className="wa-stack wa-gap-m" style={{ padding: '1rem' }}>
              <wa-skeleton effect="pulse" style={{ height: '18px', width: '140px' }}></wa-skeleton>
              <div className="wa-cluster wa-gap-s">
                <wa-skeleton effect="pulse" style={{ height: '42px', width: '220px' }}></wa-skeleton>
                <wa-skeleton effect="pulse" style={{ height: '42px', width: '160px' }}></wa-skeleton>
                <wa-skeleton effect="pulse" style={{ height: '42px', width: '140px' }}></wa-skeleton>
                <wa-skeleton effect="pulse" style={{ height: '42px', width: '150px' }}></wa-skeleton>
                <wa-skeleton effect="pulse" style={{ height: '42px', width: '150px' }}></wa-skeleton>
              </div>
              <div className="wa-cluster wa-gap-s">
                <wa-skeleton effect="pulse" style={{ height: '34px', width: '150px' }}></wa-skeleton>
                <wa-skeleton effect="pulse" style={{ height: '34px', width: '150px' }}></wa-skeleton>
              </div>
            </div>
          </wa-card>

          <div className="plants-grid wa-grid">
            {[...Array(6)].map((_, i) => (
              <wa-card key={i} className="skeleton-card" appearance="filled">
                <wa-skeleton slot="media" effect="pulse" style={{ height: '220px' }}></wa-skeleton>

                <div slot="header" className="wa-stack wa-gap-xs" style={{ width: '100%' }}>
                  <wa-skeleton effect="pulse" style={{ height: '18px', width: '65%' }}></wa-skeleton>
                  <wa-skeleton effect="pulse" style={{ height: '18px', width: '45%' }}></wa-skeleton>
                </div>

                <div slot="header-actions">
                  <wa-skeleton effect="pulse" style={{ height: '24px', width: '70px' }}></wa-skeleton>
                </div>

                <div className="wa-split wa-align-items-center">
                  <wa-skeleton effect="pulse" style={{ height: '16px', width: '35%' }}></wa-skeleton>
                  <div className="wa-cluster wa-gap-xs">
                    <wa-skeleton effect="pulse" style={{ height: '24px', width: '65px' }}></wa-skeleton>
                    <wa-skeleton effect="pulse" style={{ height: '24px', width: '65px' }}></wa-skeleton>
                  </div>
                </div>

                <div slot="footer" className="wa-stack wa-gap-xs">
                  <wa-skeleton effect="pulse" style={{ height: '14px', width: '48%' }}></wa-skeleton>
                  <wa-skeleton effect="pulse" style={{ height: '28px', width: '38%' }}></wa-skeleton>
                </div>

                <div slot="footer-actions">
                  <wa-button-group label="Skeleton actions">
                    <wa-button size="s" disabled>
                      <wa-skeleton effect="pulse" style={{ height: '14px', width: '72px' }}></wa-skeleton>
                    </wa-button>
                    <wa-button size="s" variant="brand" disabled>
                      <wa-skeleton effect="pulse" style={{ height: '14px', width: '56px' }}></wa-skeleton>
                    </wa-button>
                  </wa-button-group>
                </div>
              </wa-card>
            ))}
          </div>
        </div>
      </div>
    );
  }

  if (error) {
    return (
      <div className="home-container">
        <wa-card>
          <div slot="header">
            <h2>{error.title || 'Error'}</h2>
          </div>
          <wa-callout variant="danger">
            <wa-icon slot="icon" name="circle-exclamation"></wa-icon>
            <strong>No se pudieron cargar las plantas</strong>
            <div style={{ marginTop: '8px' }}>
              {error.userMessage || error.message}
            </div>
          </wa-callout>
          <div style={{ marginTop: '16px', display: 'flex', gap: '8px' }}>
            <wa-button onClick={() => loadPlants()} variant="brand">
              <wa-icon slot="start" name="arrow-rotate-right" animation="spin"></wa-icon>
              Reintentar
            </wa-button>
            {error.canRetry && (
              <wa-button onClick={() => window.location.reload()}>
                Recargar página
              </wa-button>
            )}
          </div>
        </wa-card>
      </div>
    );
  }

  const homeHero = config?.hero?.home || config?.hero || {};
  const homeHeroDesktopImage = homeHero?.image_desktop || homeHero?.image || null;
  const homeHeroMobileImage = homeHero?.image_mobile || homeHeroDesktopImage;
  const homeHeroType = homeHero?.type === 'image' && homeHeroDesktopImage ? 'image' : 'video';
  const homeHeroDesktopVideo = homeHero?.video_desktop_url
    || homeHero?.video_url
    || homeHero?.video
    || 'https://viveelsur.ileben.cl/wp-content/uploads/2025/12/Banner-Hero-Desktop.mp4';
  const homeHeroMobileVideo = homeHero?.video_mobile_url || homeHeroDesktopVideo;
  const homeHeroPoster = homeHero?.video_poster_url
    || homeHero?.poster_url
    || homeHero?.video_poster
    || homeHero?.poster
    || homeHero?.hero_video_poster_url
    || homeHeroDesktopImage
    || homeHeroMobileImage
    || undefined;
  const homeHeroDisclaimer = config?.hero?.contact?.alt || '';
  const homeHeroLink = homeHero?.link || null;
  const homeHeroLinkNewTab = Boolean(homeHero?.link_new_tab);
  const trackedHomeHeroLink = homeHeroLink ? appendSessionUtmsToExternalUrl(homeHeroLink) : null;

  return (
    <>
      <SeoHead {...seoProps} />
      {/* Hero Section */}
      <div className={`video-home wa-position-relative wa-overflow-hidden wa-justify-content-center box-shadow-1${trackedHomeHeroLink ? ' has-link' : ''}${homeHeroType === 'image' ? ' is-image' : ''}`}>
        {trackedHomeHeroLink && (
          <a
            href={trackedHomeHeroLink}
            target={homeHeroLinkNewTab ? '_blank' : undefined}
            rel={homeHeroLinkNewTab ? 'noopener noreferrer' : undefined}
            className="hero-banner-link-overlay"
            aria-label={config?.site_name || 'Enlace del banner'}
          />
        )}
        {/* <div className="hero-section wa-position-absolute wa-z-index-1">
            <h1>{config?.site_name}</h1>
            <p>{config?.site_description}</p>
        </div> */}
        {homeHeroType === 'image' ? (
          <picture className="hero-picture">
            <source media="(max-width: 768px)" srcSet={homeHeroMobileImage || homeHeroDesktopImage} />
            <img src={homeHeroDesktopImage} alt={config?.site_name || 'Hero'} className="hero-image" decoding="async" fetchPriority="high" />
          </picture>
        ) : (
          <>
            {homeHeroPoster && !videoPlaying && (
              <img
                src={homeHeroPoster}
                alt=""
                aria-hidden="true"
                className="hero-video hero-video-poster"
                decoding="async"
                fetchPriority="high"
              />
            )}
            <video
              autoPlay
              muted
              loop
              playsInline
              preload="metadata"
              poster={homeHeroPoster}
              className="hero-video"
              onPlay={() => setVideoPlaying(true)}
              onCanPlay={() => setVideoPlaying(true)}
              onLoadedMetadata={() => setVideoPlaying(true)}
            >
              <source src={homeHeroMobileVideo} type="video/mp4" media="(max-width: 768px)" />
              <source src={homeHeroDesktopVideo} type="video/mp4" media="(min-width: 769px)" />
              Tu navegador no soporta el video.
            </video>
          </>
        )}
        {homeHeroDisclaimer ? (
          <wa-badge className="hero-disclaimer" appearance="filled" variant="neutral" pill><sup>*</sup>{homeHeroDisclaimer}</wa-badge>
        ) : null}
      </div>
      <div className="home-container" ref={heroRef} id="menu-section">
        {/* Header de Plantas */}
        <div className="plants-header">
          <div className="wa-cluster wa-gap-s wa-align-items-center plants-header-main">
            <h1 className="wa-heading-l" style={{ margin: 0 }}>
              {selectedProyecto.length === 1 && proyectos.find((p) => `${p.salesforce_id}` === `${selectedProyecto[0]}`)
                ? `Departamentos en Venta — ${proyectos.find((p) => `${p.salesforce_id}` === `${selectedProyecto[0]}`).name}`
                : (config?.site_name ? `${config.site_name} | Departamentos y Proyectos Inmobiliarios` : 'Departamentos y Proyectos Inmobiliarios')}
            </h1>
            {activeFilterCount > 0 && (
              <wa-badge variant="brand" pill>
                {activeFilterCount} {activeFilterCount === 1 ? 'filtro' : 'filtros'} activo{activeFilterCount === 1 ? '' : 's'}
              </wa-badge>
            )}
          </div>
          <p>{config?.site_description}</p>
        </div>

        <nav className="seo-breadcrumbs" aria-label="Breadcrumb">
          <ol>
            {breadcrumbItems.map((item, index) => (
              <li key={`${item.label}-${index}`}>
                {item.href && !item.current ? (
                  <a href={appendPreviewTokenToUrl(item.href)} onClick={(event) => handleInternalNavigationLink(event, item.href)}>{item.label}</a>
                ) : (
                  <span aria-current={item.current ? 'page' : undefined}>{item.label}</span>
                )}
              </li>
            ))}
          </ol>
        </nav>

        {/* Filtros */}
        {canRenderPlantsCatalog ? (
          <>
            <wa-details className="filters-details wa-mb-m">
              <span slot="summary">
                <wa-icon name="filter-circle-dollar"></wa-icon> Filtros
              </span>
              <wa-card
                appearance="plain"
                className="filters-card"
                style={{ '--spacing': 'var(--wa-space-xs)', backgroundColor: 'transparent' }}
              >
                <div className="wa-grid wa-gap-m filters-inputs" style={{ '--min-column-size': '14rem' }}>
                  <wa-select
                    placeholder="Todos los proyectos"
                    size="s"
                    value={tempProyecto}
                    onChange={(e) => {
                      const value = getMultiSelectValue(e);
                      setTempProyecto(value);
                    }}
                    multiple
                    with-clear
                  >
                    <span slot='label'><wa-icon name="building"></wa-icon> Proyecto</span>
                    {proyectos.map((proyecto) => (
                      <wa-option key={proyecto.id} value={proyecto.salesforce_id}>
                        <wa-icon name="building" slot="start"></wa-icon>{proyecto.name}
                      </wa-option>
                    ))}
                  </wa-select>

                  <wa-select
                    placeholder="Todos"
                    size="s"
                    value={tempDormitorios}
                    onChange={(e) => {
                      const value = getMultiSelectValue(e);
                      setTempDormitorios(value);
                    }}
                    with-clear
                    multiple
                  >
                    <span slot='label'><wa-icon name="bed"></wa-icon> Dormitorios</span>
                    <wa-option value="ST"><wa-icon name="bed" slot="start"></wa-icon>Studio</wa-option>
                    <wa-option value="1D"><wa-icon name="bed" slot="start"></wa-icon>1 Dormitorio</wa-option>
                    <wa-option value="2D"><wa-icon name="bed" slot="start"></wa-icon>2 Dormitorios</wa-option>
                    <wa-option value="3D"><wa-icon name="bed" slot="start"></wa-icon>3 Dormitorios</wa-option>
                    <wa-option value="4D"><wa-icon name="bed" slot="start"></wa-icon>4 Dormitorios</wa-option>
                  </wa-select>

                  {/* <wa-select
                            placeholder="Todos"
                            size="s"
                            value={tempBanos}
                            onChange={(e) => {
                            const value = getMultiSelectValue(e);
                            setTempBanos(value);
                            }}
                            with-clear
                            multiple
                        >
                            <span slot='label'><wa-icon name="bath"></wa-icon> Baños</span>
                            <wa-option value="1B"><wa-icon name="bath" slot="start"></wa-icon>1 Baño</wa-option>
                            <wa-option value="2B"><wa-icon name="bath" slot="start"></wa-icon>2 Baños</wa-option>
                            <wa-option value="3B"><wa-icon name="bath" slot="start"></wa-icon>3 Baños</wa-option>
                        </wa-select> */}

                  {/* <wa-select
                            with-clear
                            placeholder="Todos"
                            size="s"
                            value={tempPiso}
                            onChange={(e) => {
                            const value = getSingleSelectValue(e);
                            setTempPiso(value);
                            }}
                            multiple
                        >
                            <span slot='label'><wa-icon name="arrow-right-to-city"></wa-icon> Piso</span>
                            {pisoOptions.map((piso) => (
                            <wa-option key={piso} value={piso}>
                                <wa-icon name="arrow-right-to-city" slot="start"></wa-icon>Piso {piso}
                            </wa-option>
                            ))}
                        </wa-select> */}

                  <wa-select
                    with-clear
                    placeholder="Todos"
                    size="s"
                    value={tempTipoProducto}
                    onChange={(e) => {
                      const value = getSingleSelectValue(e);
                      setTempTipoProducto(value);
                    }}
                  >
                    <span slot='label'><wa-icon name="city"></wa-icon> Tipo de planta</span>
                    <wa-option value="DEPARTAMENTO"><wa-icon name="building" slot="start"></wa-icon>Departamento</wa-option>
                    <wa-option value="ESTACIONAMIENTO"><wa-icon name="square-parking" slot="start"></wa-icon>Estacionamiento</wa-option>
                    <wa-option value="BODEGA"><wa-icon name="box-archive" slot="start"></wa-icon>Bodega</wa-option>
                    <wa-option value="LOCAL"><wa-icon name="store" slot="start"></wa-icon>Local</wa-option>
                  </wa-select>

                  <wa-select
                    with-clear
                    placeholder="Todas"
                    size="s"
                    value={tempOrientacion}
                    onChange={(e) => {
                      const value = getSingleSelectValue(e);
                      setTempOrientacion(value);
                    }}
                  >
                    <span slot='label'><wa-icon name="compass"></wa-icon> Orientación</span>
                    {orientacionOptions.map((orientacion) => (
                      <wa-option key={orientacion} value={orientacion}>
                        <wa-icon name="compass" slot="start"></wa-icon>{orientacion}
                      </wa-option>
                    ))}
                  </wa-select>

                  <wa-select
                    with-clear
                    placeholder="Todas"
                    size="s"
                    value={tempEntrega}
                    onChange={(e) => {
                      const value = getSingleSelectValue(e);
                      setTempEntrega(value);
                    }}
                  >
                    <span slot='label'><wa-icon name="key"></wa-icon> Entrega</span>
                    {entregaOptions.map((entrega) => (
                      <wa-option key={entrega} value={entrega}>
                        <wa-icon name="key" slot="start"></wa-icon>{entrega}
                      </wa-option>
                    ))}
                  </wa-select>

                  <wa-select
                    with-clear
                    size="s"
                    placeholder="Todas"
                    value={tempComuna}
                    onChange={(e) => {
                      const value = getMultiSelectValue(e);
                      setTempComuna(value);
                    }}
                    multiple
                  >
                    <span slot='label'><wa-icon name="map-location"></wa-icon> Comuna</span>
                    {filteredComunaOptions.map((comuna) => (
                      <wa-option key={comuna} value={comuna}>
                        <wa-icon name="map-location" slot="start"></wa-icon>{comuna}
                      </wa-option>
                    ))}
                  </wa-select>

                  <wa-input
                    type="number"
                    placeholder="Desde UF"
                    value={tempPrecioMin}
                    max='9999'
                    size="s"
                    onChange={(e) => {
                      const value = e.target.value || '';
                      setTempPrecioMin(value);
                    }}
                  >
                    <span slot='label'><wa-icon name="dollar-sign"></wa-icon> Precio Mínimo</span>
                    <wa-icon slot="start" name="dollar-sign"></wa-icon>
                  </wa-input>

                  <wa-input
                    type="number"
                    placeholder="Hasta UF"
                    max='9999'
                    size="s"
                    value={tempPrecioMax}
                    onChange={(e) => {
                      const value = e.target.value || '';
                      setTempPrecioMax(value);
                    }}
                  >
                    <span slot='label'><wa-icon name="dollar-sign"></wa-icon> Precio Máximo</span>
                    <wa-icon slot="start" name="dollar-sign"></wa-icon>
                  </wa-input>
                </div>

                <div className="wa-cluster wa-gap-s filters-actions wa-mt-l">
                  <wa-button
                    variant="brand"
                    onClick={handleApplyFilters}
                  >
                    <wa-icon slot="start" name="filter"></wa-icon>
                    Aplicar Filtros
                  </wa-button>

                  {activeFilterCount > 0 && (
                    <wa-button
                      variant="neutral"
                      onClick={handleClearFilters}
                    >
                      <wa-icon slot="start" name="filter-circle-xmark"></wa-icon>
                      Limpiar Filtros
                    </wa-button>
                  )}
                </div>
              </wa-card>
            </wa-details>

            <div className="plants-toolbar">
              <div className="plants-toolbar-summary">
                <span className="plants-toolbar-summary-label">Plantas encontradas</span>
                <strong>{totalPlants == 0 ? '-' : (totalPlants || plants.length)}</strong>
              </div>

              <div className="plants-toolbar-sort">
                <span className="plants-toolbar-sort-label">Ordenar por</span>

                <div className="plants-toolbar-groups">
                  <div className="plants-sort-group">
                    <span className="plants-sort-group-title">Nombre</span>
                    <wa-button-group label="Ordenar por nombre">
                      <wa-button
                        size="s"
                        appearance={selectedSort === SORT_OPTIONS.NAME_ASC ? 'accent' : 'outlined'}
                        variant={selectedSort === SORT_OPTIONS.NAME_ASC ? 'brand' : 'neutral'}
                        onClick={() => handleSortClick(SORT_OPTIONS.NAME_ASC)}
                      >
                        ASC
                      </wa-button>
                      <wa-button
                        size="s"
                        appearance={selectedSort === SORT_OPTIONS.NAME_DESC ? 'accent' : 'outlined'}
                        variant={selectedSort === SORT_OPTIONS.NAME_DESC ? 'brand' : 'neutral'}
                        onClick={() => handleSortClick(SORT_OPTIONS.NAME_DESC)}
                      >
                        DESC
                      </wa-button>
                    </wa-button-group>
                  </div>

                  <div className="plants-sort-group">
                    <span className="plants-sort-group-title">Precio</span>
                    <wa-button-group label="Ordenar por precio">
                      <wa-button
                        size="s"
                        appearance={selectedSort === SORT_OPTIONS.PRICE_ASC ? 'accent' : 'outlined'}
                        variant={selectedSort === SORT_OPTIONS.PRICE_ASC ? 'brand' : 'neutral'}
                        onClick={() => handleSortClick(SORT_OPTIONS.PRICE_ASC)}
                      >
                        ASC
                      </wa-button>
                      <wa-button
                        size="s"
                        appearance={selectedSort === SORT_OPTIONS.PRICE_DESC ? 'accent' : 'outlined'}
                        variant={selectedSort === SORT_OPTIONS.PRICE_DESC ? 'brand' : 'neutral'}
                        onClick={() => handleSortClick(SORT_OPTIONS.PRICE_DESC)}
                      >
                        DESC
                      </wa-button>
                    </wa-button-group>
                  </div>

                  <div className="plants-sort-group">
                    <span className="plants-sort-group-title">Mejor oferta</span>
                    <wa-button-group label="Ordenar por mejor oferta">
                      <wa-button
                        size="s"
                        appearance={selectedSort === SORT_OPTIONS.OFFER_ASC ? 'accent' : 'outlined'}
                        variant={selectedSort === SORT_OPTIONS.OFFER_ASC ? 'brand' : 'neutral'}
                        onClick={() => handleSortClick(SORT_OPTIONS.OFFER_ASC)}
                      >
                        ASC
                      </wa-button>
                      <wa-button
                        size="s"
                        appearance={selectedSort === SORT_OPTIONS.OFFER_DESC ? 'accent' : 'outlined'}
                        variant={selectedSort === SORT_OPTIONS.OFFER_DESC ? 'brand' : 'neutral'}
                        onClick={() => handleSortClick(SORT_OPTIONS.OFFER_DESC)}
                      >
                        DESC
                      </wa-button>
                    </wa-button-group>
                  </div>
                </div>
              </div>
            </div>

            {/* Plantas Grid */}
            <Suspense fallback={null}>
              <PlantsGrid
                plants={sortedPlants}
                isSaleEventActive={isSaleEventActive}
                saleLogoUrl={config?.logo_sale || null}
                loading={loading}
                checkoutLoading={checkoutLoading}
                onQuickCheckout={handleQuickCheckout}
                onDetailBlocked={(message) => {
                  setCheckoutError({
                    type: 'validation',
                    title: 'Planta no disponible',
                    userMessage: message,
                  });
                }}
                selectedPlant={selectedPlantDetail}
                onSelectPlant={handleSelectPlantDetail}
                onClosePlantDetail={handleClosePlantDetail}
                totalPlants={totalPlants}
                page={page}
                totalPages={totalPages}
                onPageChange={setPage}
              />
            </Suspense>

            {/* Diálogo - Selección de Pasarela de Pago */}
            {gatewayDialogOpen ? (
              <Suspense fallback={null}>
                <PaymentGatewayDialog
                  open={gatewayDialogOpen}
                  onClose={() => {
                    const wasManualPaymentFlow = Boolean(manualPayment);

                    setGatewayDialogOpen(false);
                    setPlantForCheckout(null);
                    setManualPayment(null);

                    if (wasManualPaymentFlow) {
                      setSelectedPlantDetail(null);
                      onNavigate?.('/');
                    }
                  }}
                  plant={plantForCheckout}
                  gateways={gateways}
                  loading={checkoutLoading}
                  checkoutError={checkoutError}
                  manualPayment={manualPayment}
                  manualProofLoading={manualProofLoading}
                  isAuthenticated={isAuthenticated}
                  onConfirm={handleConfirmCheckout}
                  onSubmitManualProof={handleManualProofSubmission}
                />
              </Suspense>
            ) : null}

            {/* Notificación de errores de checkout */}
            <ErrorNotification
              error={checkoutError}
              onClose={() => setCheckoutError(null)}
              duration={6000}
            />
          </>
        ) : (
          <wa-card className="wa-mb-l">
            <wa-callout variant="brand">
              <wa-icon slot="icon" name="clock"></wa-icon>
              <strong>{catalogUnavailableTitle}</strong>
              <div
                style={{ marginTop: '8px' }}
                dangerouslySetInnerHTML={{ __html: catalogUnavailableMessage }}
              />
            </wa-callout>
          </wa-card>
        )}
      </div>

      {routePlantLoading && (
        <wa-dialog open className="route-plant-loading-dialog">
          <span slot="label">
            <wa-icon name="spinner" animation="spin"></wa-icon> Cargando planta...
          </span>
          <div className="wa-stack wa-gap-s route-plant-loading-content">
            <span>Estamos obteniendo la información de la unidad seleccionada.</span>
          </div>
        </wa-dialog>
      )}

    </>
  );
}

export default Home;
