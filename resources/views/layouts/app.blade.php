<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="base-url" content="http://localhost/cable_configurator/index.php">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!--Google fonts-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!--Additional Links-->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    @if (cache()->has('inline_css'))
        <style>
            {!! cache('inline_css') !!}
        </style>
    @endif

    @if (cache()->has('css_links'))
        @foreach (cache('css_links') as $link)
            {{-- <link rel="stylesheet" href="{{ $link }}"> --}}
        @endforeach
    @endif

</head>
<body>
	@if (cache()->has('header_content'))
		{!! cache('header_content') !!}
	@endif
    <div id="app">
        <main class="py-4">
            @yield('content')
        </main>
        @include('partials.footer')
        <!--Additional Script-->
        <script src="{{ asset('js/jquery.min.js') }}"></script>
        <script src="{{ asset('js/bootstrap.min.js') }}"></script>
        <script src="{{ asset('js/slick.min.js') }}"></script>
        <script src="{{ asset('js/custom.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        @yield('script')
    </div>
</body>

</html>
