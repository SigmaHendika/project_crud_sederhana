<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Resume - Start Bootstrap Theme</title>
        <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Saira+Extra+Condensed:500,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Muli:400,400i,800,800i" rel="stylesheet" type="text/css" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="{{url('frontend/css/styles.css')}}" rel="stylesheet" />
    </head>
    <body id="page-top">
        <!-- Navigation-->

        <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top" id="sideNav">
            <a class="navbar-brand js-scroll-trigger" href="{{ url('about') }}">
                <span class="d-block d-lg-none">Kelompok 3</span>
                <span class="d-none d-lg-block"><img class="img-fluid img-profile rounded-circle mx-auto mb-2" src="{{ url ('frontend/assets/img/logotakjil.jpeg')}}" alt="..." /></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{url('dashboard')}}">Dasboard</a></li>
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{url('donatur/index')}}">Donatur</a></li>
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{url('makanan/index')}}">Makanan</a></li>
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{url('minuman/index') }}">Minuman</a></li>
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{url('dibagikan/index') }}">Dibagikan</a></li>
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="{{url('dibagikan/chart') }}">Grafik</a></li>
                    <form method="POST" action="{{ route('logout') }}" id="logout-form" class="nav-item">
                        @csrf
                        <a href="{{route('logout')}}" class="nav-link js-scroll-trigger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                    </form>
                </ul>
            </div>
        </nav>
        <!-- Page Content-->
     @yield('content')
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="{{url('frontend/js/scripts.js')}}"></script>
    </body>
</html>
