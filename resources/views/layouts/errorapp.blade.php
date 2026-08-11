<!DOCTYPE html>
<html lang="fr">

<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-LWJWTM6D6D"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-LWJWTM6D6D');
    </script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Webpage Title -->
    <title>404: page non trouvée</title>

    <!-- Styles -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="{{ asset('frontend/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/css/fontawesome-all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/css/aos.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/css/swiper.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/css/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/css/mystyle.css') }}">
    <link rel="stylesheet" href="{{ asset('errors/errorstyle.css') }}">

    <!-- Quill -->
    <link href="{{ asset('backend/libs/quill/quill.snow.css') }}" rel="stylesheet" type="text/css" />

    {{-- izitoast --}}
    <link rel="stylesheet" href="{{ asset('frontend/izitoast/css/iziToast.min.css') }}">
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('frontend/assets/images/pilotageLogo.png') }}">
</head>

<body>
    <!-- Navigation -->
    <nav id="navbar" class="navbar navbar-expand-lg fixed-top navbar-dark enav" aria-label="Main navigation">
        <div class="container">

            <!-- Image Logo -->
            <a class="navbar-brand logo-image" href="{{ route('index') }}"><img
                    src="{{ asset('frontend/assets/images/piloentretest.png') }}" alt="alternative"></a>

           
        </div> <!-- end of container -->
    </nav> <!-- end of navbar -->
    <!-- end of navigation -->

    @yield('content')

    <!-- Footer -->
    {{-- <section class="footer">
        <div class="container">
            <div class="row" data-aos="fade-right">
                <div class="col-lg-6 py-4 py-md-5 ">
                    <div class="d-flex align-items-center">
                        <h4 class="">Pilotagedentreprise</h4>
                    </div>
                    <p class="py-3 para-light">Plateforme francophone d'accompagnement au pilotage des
                        organisations.<br>
                        Notre vocation est de vous accompagner sur le chemin du succès</p>
                    <div class="d-flex">
                        <div class="me-3">
                            <a href="#your-link">
                                <i class="fab fa-facebook-f fa-2x py-2"></i>
                            </a>
                        </div>
                        <div class="me-3">
                            <a href="#your-link">
                                <i class="fab fa-twitter fa-2x py-2"></i>
                            </a>
                        </div>
                        <div class="me-3">
                            <a href="#your-link">
                                <i class="fab fa-instagram fa-2x py-2"></i>
                            </a>
                        </div>
                    </div>
                </div> <!-- end of col -->

                <div class="col-lg-3 py-4 py-md-5">
                    <div>
                        <h4 class="py-2">Liens rapides</h4>
                        <div class="d-flex align-items-center py-2">
                            <i class="fas fa-caret-right"></i>
                            <a href="{{ url('/#about') }}">
                                <p class="ms-3">Assistance</p>
                            </a>
                        </div>
                        <div class="d-flex align-items-center py-2">
                            <i class="fas fa-caret-right"></i>
                            <a href="{{ url('/#services') }}">
                                <p class="ms-3">Services</p>
                            </a>
                        </div>

                        <div class="d-flex align-items-center py-2">
                            <i class="fas fa-caret-right"></i>
                            <a href="{{ url('/#contact') }}">
                                <p class="ms-3">FAQ</p>
                            </a>
                        </div>
                    </div>
                </div> <!-- end of col -->

                <div class="col-lg-3 py-4 py-md-5">
                    <div>
                        <h4 class="py-2">Liens utiles</h4>

                        <div class="d-flex align-items-center py-2">
                            <i class="fas fa-caret-right"></i>
                            <a href="terms.html">
                                <p class="ms-3">RGPD</p>
                            </a>
                        </div>
                        <div class="d-flex align-items-center py-2">
                            <i class="fas fa-caret-right"></i>
                            <a href="#your-link">
                                <p class="ms-3">Terms and Conditions</p>
                            </a>
                        </div>
                        <div class="d-flex align-items-center py-2">
                            <i class="fas fa-caret-right"></i>
                            <a href="#your-link">
                                <p class="ms-3">Privacy Policies</p>
                            </a>
                        </div>
                    </div>
                </div> <!-- end of col -->

            </div> <!-- end of row -->
        </div> <!-- end of container -->
    </section> <!-- end of footer --> --}}


    {{-- <!-- Bottom -->
    <div class="bottom py-2" style="margin-bottom: 0px">
        <div class="container text-light d-flex justify-content-between">
            <div>
                <p>Copyright © 2022 Design by Enooud 😊</p><br>
            </div>
            {{-- <div>
                <i class="fab fa-cc-visa fa-lg p-1"></i>
                <i class="fab fa-cc-mastercard fa-lg p-1"></i>
                <i class="fab fa-cc-paypal fa-lg p-1"></i>
                <i class="fab fa-cc-amazon-pay fa-lg p-1"></i>
            </div> --}}
        </div> <!-- end of container -->
    </div> <!-- end of bottom --> 


    <!-- Back To Top Button -->
    <button onclick="topFunction()" id="myBtn">
        <img src="{{ asset('frontend/assets/images/up-arrow.png') }}" alt="alternative">
    </button>
    <!-- end of back to top button -->

    <!-- Scripts -->
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script><!-- Bootstrap framework -->
    <script src="{{ asset('frontend/js/purecounter.min.js') }}"></script> <!-- Purecounter counter for statistics numbers -->
    <script src="{{ asset('frontend/js/swiper.min.js') }}"></script><!-- Swiper for image and text sliders -->
    <script src="{{ asset('frontend/js/aos.js') }}"></script><!-- AOS on Animation Scroll -->
    <script src="{{ asset('frontend/js/script.js') }}"></script> <!-- Custom scripts -->
    <script src="{{ asset('backend/libs/jquery/jquery.min.js') }}"></script>
    <!-- quill js -->
    <script src="{{ asset('backend/libs/quill/quill.min.js') }}"></script>

    {{-- notify front  --}}
    <Script src="{{ asset('frontend/izitoast/js/iziToast.min.js') }}"></Script>

    @yield('scripts')
</body>
</html>
