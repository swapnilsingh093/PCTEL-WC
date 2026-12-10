<head>
    <!--Meta Links-->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>dashboard</title>

    <!--Google fonts-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!--Additional Links-->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('css/responsive.css') }}"> --}}
    {{-- <link rel="stylesheet" href="{{ asset('css/slick.css') }}"> --}}
</head>

<div class="navbar-outer define_float">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="navbar-menu-logo">
                <a href="" class="navbar-brand">
                    <img src="{{ asset('public/images/pctel-logo.svg') }}" alt="logo">
                </a>
                <button type="button" class="navbar-toggler me-0" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
            <div class="header-search">
                <div>
                    <li class="nav-item">
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-primary">Logout</button>
                        </form>
                    </li>
                </div>
            </div>
        </nav>
    </div>
</div>