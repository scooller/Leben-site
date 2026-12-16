@php
    $resolvedTagManagerId = trim((string) \App\Models\SiteSetting::get('tag_manager_id', ''));
    $resolvedPaymentId = $payment ?? null;
@endphp

@include('partials.gtm-loader', ['tagManagerId' => $resolvedTagManagerId])

<script>
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
        event: @json($eventName),
        payment_id: @json($resolvedPaymentId),
        payment_status: @json($paymentStatus),
        page_type: 'payment_return',
        page_url: window.location.href,
    });
</script>
