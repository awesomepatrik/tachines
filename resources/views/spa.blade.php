@php
    $config = [
        'appName' => config('app.name'),
        'locale' => $locale = app()->getLocale(),
        'locales' => config('app.locales'),
        'githubAuth' => config('services.github.client_id'),
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<script> window.prerenderReady = false; </script>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no, user-scalable=no">
    <meta http-equiv="Content-Security-Policy" content="block-all-mixed-content">

    <title>{{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ mix('dist/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    {{--<script>--}}
        {{--(function(h,o,t,j,a,r){--}}
            {{--h.hj=h.hj||function(){(h.hj.q=h.hj.q||[]).push(arguments)};--}}
            {{--h._hjSettings={hjid:2568445,hjsv:6};--}}
            {{--a=o.getElementsByTagName('head')[0];--}}
            {{--r=o.createElement('script');r.async=1;--}}
            {{--r.src=t+h._hjSettings.hjid+j+h._hjSettings.hjsv;--}}
            {{--a.appendChild(r);--}}
        {{--})(window,document,'https://static.hotjar.com/c/hotjar-','.js?sv=');--}}
    {{--</script>--}}
</head>
<body class="overflow-x-hidden font-body">
<div id="app">
</div>


{{-- Global configuration object --}}
<script>
    window.config = @json($config);
</script>
<!-- Font Awesome -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/js/all.min.js" integrity="sha256-KzZiKy0DWYsnwMF+X1DvQngQ2/FxF7MF3Ff72XcpuPs=" crossorigin="anonymous"></script>
{{-- Load the application scripts --}}
<script src="{{ mix('dist/js/app.js') }}"></script>
</body>
</html>
