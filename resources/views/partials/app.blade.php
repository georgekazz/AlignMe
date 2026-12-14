{{-- Shared configuration, styles and helpers. Include inside <head> of every page, before the page's own stylesheet. --}}
<link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/common.css') }}">
<script>
    window.APP = {
        apiBaseUrl: @json(config('api.base_url')),
        baseUrl: @json(url('/')),
    };
</script>
<script src="{{ asset('js/alignme.js') }}"></script>
