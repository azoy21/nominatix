<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Nominatix</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="it solutions" content="it solutions terpercaya di jakarta">
  <meta name="server terbaik dijakarta" content="it solutions terpercaya di jakarta">

  <meta content="" name="keywords">
  <meta content="" name="description">

  <!-- Favicons -->
  <link href="{{asset('user/images/icon.png')}}" rel="icon">
  <link href="{{asset('user/images/apple-touch-icon.png')}}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Poppins:300,400,500,700"
    rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Spartan:wght@100;200;300;400;500;600;700;800;900&display=swap"
    rel="stylesheet">
  <!-- Bootstrap CSS File -->
  <!--<link href="{{asset('user/lib/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">-->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <!-- Libraries CSS Files -->
  <link href="{{asset('user/lib/font-awesome/css/font-awesome.min.css')}}" rel="stylesheet">
  <link href="{{asset('user/lib/animate/animate.min.css')}}" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">


  <script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

  <!-- Main Stylesheet File -->
  <link href="{{asset('user/css/style.css')}}" rel="stylesheet">

  @yield('header')

  

</head>

<body class="font-similarCentury">

  @php
  $url = request()->segment(1);
  @endphp

  <!--========================== Header ============================-->
  <header id="header">
    <div class="container">

      <div id="logo" class="pull-left">
        <a href="#hero">
          <img src="{{asset('user/images/logo.png')}}" style="margin-right:5px" /></img>
          <!-- <h2 class="d-inline text-light">Nominatix</h2> -->
        </a>
      </div>

      <nav id="nav-menu-container">
        <ul class="nav-menu">
          <li class="{{$url == 'home' ? 'menu-active' : ''}}"><a href="{{url('')}}">Home</a></li>
          <li class="{{$url == 'service' ? 'menu-active' : ''}}"><a href="{{url('service')}}">Service</a></li>
          <li class="{{$url == 'contact' ? 'menu-active' : ''}}"><a href="{{url('contact')}}">About</a></li>
          <li class="{{$url == 'blog' ? 'menu-active' : ''}}"><a href="{{url('blog')}}">Articles </a></li>
        </ul>
      </nav><!-- #nav-menu-container -->
    </div>
  </header><!-- #header -->

  <!--========================== Hero Section ============================-->

  @if($url == '')
    <section id="hero">
    <video autoplay="autoplay" loop="loop" muted="muted"
      class="autovid object-cover">
      <source src="{{asset('user/images/nominatix-autoplay.mp4')}}" type="video/mp4">


    </video>
    <div class="hero-container">

      @yield('hero')
    </div>
    </section>
@endif


    <main id="main">

      @yield('content')

    </main>

    <!--==========================
    Footer
  ============================-->
    <footer id="footer">
      <div class="row text-center text-sm-left">
        <div class="col-12 col-sm-3 mb-4 mb-sm-0 footer-item footer-logo">
          <img src="{{asset('user/images/logo.png')}}" width="144" height="41" alt="Logo">
        </div>
        <div class="col-12 col-sm-3 mb-4 mb-sm-0 footer-item">
          <h5>Discover Nominatix</h5>
          <ul>
            <li><a href="{{url('')}}" class="">Home</a></li>
            <li><a href="{{url('service')}}" class="">Services</a></li>
            <li><a href="{{url('contact')}}" class="">About</a></li>
            <li><a href="{{url('blog')}}">Articles</a></li>
          </ul>
        </div>
        <div class="col-12 col-sm-3 mb-4 mb-sm-0 footer-item">
          <h5>Contact Us</h5>
          <ul>
            <li><a href="mailto:business@nominatix.com" class="">business@nominatix.com</a></li>
            <li><a href="tel:021-563-7017" class="">021-563-7017</a></li>
            <li><a>Ruko Sentra Bisnis Tanjung Duren Blok C No. 3B | RT.12 / RW.2 Tanjung Duren Utara | Kec. Grogol
                Petamburan | Jalan Tanjung Duren Raya - Jakarta Barat 11470</a></li>
          </ul>
        </div>
        <div class="col-12 col-sm-3 mb-4 mb-sm-0 footer-item">
          <h5>Operational Hours</h5>
          <ul>
            <li>Monday - Friday : 10am - 6pm</li>
            <li> Saturday - Sunday : Closed</li>
          </ul>
        </div>
       
  
</div>
 <div class="d-flex flex-row-reverse bd-highlight">
  <div class="p-2 bd-highlight small">&copy; 2024 Lukmanjw.com - All rights reserved.</div>
</div>
    </footer><!-- #footer -->

    <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

    <!-- JavaScript Libraries -->

    <script src="{{asset('user/lib/easing/easing.min.js')}}"></script>
    <script src="{{asset('user/lib/wow/wow.min.js')}}"></script>
    <script src="{{asset('user/lib/superfish/superfish.min.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Contact Form JavaScript File -->
    {{--
    <script src="{{asset('user/contactform/contactform.js')}}"></script> --}}

    <!-- Template Main Javascript File -->
    <script src="{{asset('user/js/main.js')}}"></script>




</body>

</html>