@php
    $gtmId = trim((string) ($tagManagerId ?? \App\Models\SiteSetting::get('tag_manager_id', '')));
    $extra = \App\Models\SiteSetting::current()->extra_settings ?? [];
    $stapeUrl = rtrim(trim((string) ($extra['stape_server_url'] ?? '')), '/');
    $stapeId = trim((string) ($extra['stape_container_id'] ?? ''));
    $cookieKeeper = (bool) ($extra['stape_cookie_keeper'] ?? false);
@endphp

@if($gtmId !== '')
    @if($stapeUrl !== '' && $stapeId !== '')
        @php
            $encodedQuery = 'p=' . urlencode(base64_encode('id=' . $gtmId)) . '&tl=dr';
        @endphp
        <script>
            (function () {
                'use strict';
                var w = window, d = document, l = 'dataLayer';
                w[l] = w[l] || [];
                w[l].push({ 'gtm.start': Date.now(), event: 'gtm.js' });
                var url = @json($stapeUrl), id = @json($stapeId), q = @json($encodedQuery), ck = @json($cookieKeeper), bi = '';
                if (ck) {
                    try {
                        var m = /Version\/([0-9._]+)(.*Mobile)?.*Safari.*/.exec(navigator.userAgent);
                        if (m && parseFloat(m[1]) >= 16.4) {
                            var sbp = (d.cookie.match(/(?:^|;\s*)_sbp=([^;]+)/) || [])[1];
                            if (sbp) {
                                id = id.length > 8 ? id.replace(/([a-z]{8})$/, 'kp$1') : 'kp' + id;
                                bi = '&bi=' + encodeURIComponent(sbp);
                            }
                        }
                    } catch (e) {}
                }
                var s = d.createElement('script');
                s.async = true;
                s.src = url + '/' + id + '.js?' + q + bi;
                d.head.appendChild(s);
            })();
        </script>
    @else
        @php
            $baseHost = $stapeUrl !== '' ? $stapeUrl : 'https://www.googletagmanager.com';
        @endphp
        <script>
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push({
                'gtm.start': Date.now(),
                event: 'gtm.js',
            });
        </script>
        <script async src="{{ $baseHost }}/gtm.js?id={{ urlencode($gtmId) }}"></script>
    @endif
@endif
