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

    {{-- <!-- Add google Adsense for site  -->
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8780491646847396"
        crossorigin="anonymous"></script> --}}

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- SEO Meta Tags -->

    <!-- MINIFIED -->
    {!! SEO::generate() !!}
    <meta name="author" content="Enock NOUDAMESSI">

<style>
    #loader-wrapper{position:fixed;top:0;left:0;width:100%;height:100%;z-index:999999;background:#fff;overflow:hidden}
    #loader{background:url({{ asset('frontend/headhome/images/1.gif') }});width:64px;height:40px;position:relative;top:50%;margin:-20px auto 0}
    .fa,.fab,.fad,.fal,.far,.fas{-moz-osx-font-smoothing:grayscale;-webkit-font-smoothing:antialiased;display:inline-block;font-style:normal;font-variant:normal;text-rendering:auto;line-height:1}
    .fa-2x{font-size:2em}
    .fa-facebook-f:before{content:"\f39e"}
    .fa-linkedin:before{content:"\f08c"}
    .fab{font-family:"Font Awesome 5 Brands"}
    .fab,.far{font-weight:400}
    .fa,.far,.fas{font-family:"Font Awesome 5 Free"}
    .fa,.fas{font-weight:900}
    .tran3s,h2 a,h3 a,h4 a,h5 a,h6 a,.header-one .theme-menu-wrapper .right-widget .social-icon li a,#mega-menu-holder ul.dropdown li a:before,.theme-button-one,#theme-main-banner .camera_pag .camera_pag_ul li>span,.top-feature .main-content,.service-style-one .single-service .text,.service-style-one .single-service,.owl-theme .owl-dots .owl-dot span,.our-team .team-member .overlay .hover-content ul li a,.our-team .team-member .overlay,.our-team .team-member .text,.theme-footer-two .top-footer .footer-list ul li a,.theme-footer-one .top-footer .footer-list ul li a,.theme-footer-one .bottom-footer ul li a,.header-two .top-header .social-icon li a,.our-case .single-case-block .hover-content,.our-case .single-case-block .hover-content .text .details,.accordion-one .panel-group .panel-heading a:before,.our-blog .single-blog .post-meta .read-more,.theme-footer-two .logo-widget .social-icon li a,.core-values .single-value-block .image-box .overlay,.theme-sidebar-one .service-categories ul li a,.theme-pagination ul li a,.project-details .project-details-sidebar .social-icon li a,.blog-sidebar .sidebar-categories ul li a,.blog-sidebar .sidebar-archives ul li a,.blog-sidebar .sidebar-tags ul li a,.blog-details .share-option li a,.shop-page .single-product .product-name .price,.shop-page .single-product .image-box,.shop-page .single-product .product-name .add-to-cart,.shop-page .single-product .product-name .add-to-cart a,.shop-details .product-review-tab .nav-tabs .nav-link{transition:all .3s ease-in-out}
    .enmenu{width:250px!important;color:#fff}
    .author{font-size:.86rem}
    .blank{height:145px;background-color:#1c262f}
    .pubsection{width:90vw;margin-left:auto;margin-right:auto}
    .recherche{width:20vw}
    .catcardpub{border:1px solid #02a2ea;margin-bottom:10px;height:40px;font-size:16px;font-weight:550;box-shadow:rgba(0,0,0,.24) 1px 3px 8px;border-radius:10px;background-color:#02a2ea;color:#fff}
    .colpub{width:65vw}
    .encontent{width:85vw}
    .image-wrapper{position:relative;height:350px;width:100%;overflow:hidden;border-radius:8px;display:flex;justify-content:center;align-items:center;padding:2px;box-sizing:border-box}
    .image-background{position:absolute;top:0;left:0;width:100%;height:100%;background-size:cover;background-position:center;filter:blur(20px);transform:scale(1.1);z-index:1}
    .navbar .nav-item .nav-link{color:#15435b!important}
    #navbar{background-color:#deebf7}
    .pubimage{position:relative;z-index:2;max-height:100%;max-width:100%;object-fit:cover;border-radius:8px;object-position:center;}
    .enleft{word-wrap:break-word;width:58vw;margin-top:10px;margin-left:calc((100% - 58vw)/2);text-align:left}
    .listpubcorps{line-height:1.75em;width:55vw;word-wrap:break-word;margin-left:calc((100% - 55vw)/2);height:6.875rem;overflow:hidden;font-size:1.19rem;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical}
    .indexcardpub{width:60vw;border-radius:10px;border:2px solid #02a2ea;box-shadow:rgba(0,0,0,.34) 1px 3px 8px}
    .showcardpub ul,.listpubcorps ul,.cardpub ul{margin-left:15px}
    .showcardpub li,.listpubcorps li,.cardpub li{list-style-type:unset;margin-left:5px}
    .footer{background-color:#1c262f;color:#fff}
    .footer a{color:#f5f5f5;color:#dcdcdc!important}
    .w-400{font-weight:400}
    [data-aos][data-aos][data-aos-duration="1000"],body[data-aos-duration="1000"] [data-aos]{transition-duration:1s}
    [data-aos]{pointer-events:none}
    [data-aos].aos-animate{pointer-events:auto}
    [data-aos][data-aos][data-aos-easing=ease],body[data-aos-easing=ease] [data-aos]{transition-timing-function:ease}
    @media screen{
    html:not(.no-js) [data-aos^=fade][data-aos^=fade]{opacity:0;transition-property:opacity,-webkit-transform;transition-property:opacity,transform;transition-property:opacity,transform,-webkit-transform}
    html:not(.no-js) [data-aos^=fade][data-aos^=fade].aos-animate{opacity:1;-webkit-transform:none;transform:none}
    html:not(.no-js) [data-aos=fade-right]{-webkit-transform:translate3d(-100px,0,0);transform:translate3d(-100px,0,0)}
    .ql-align-right{text-align:right}
    .ql-align-left{text-align:left}
    .ql-align-center{text-align:center}
    .ql-align-justify{text-align:justify}
    }
</style>


    <!-- Styles no asysnchone -->
    <link href="{{ asset('frontend/css/bootstrap.min.css') }}" rel="stylesheet">

    {{-- 🔧 Styles principaux --}}
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mystyle.css') }}">

    {{-- 🖋️ Quill Editor (uniquement si nécessaire sur la page) --}}
    <link rel="stylesheet" href="{{ asset('backend/libs/quill/2.0.3/quill.snow.css') }}" type="text/css" />

    {{-- ⚡️ FontAwesome - chargement asynchrone pour améliorer le First Paint --}}
    <link rel="preload" href="{{ asset('frontend/css/fontawesome-all.min.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="{{ asset('frontend/css/fontawesome-all.min.css') }}">
    </noscript>

    {{-- 🌐 Favicon --}}
    <link rel="icon" href="{{ asset('frontend/assets/images/pilotageLogo.png') }}" type="image/png">

</head>

<body>
    <!-- ===================================================
    Loading Transition
   ==================================================== -->
    <div id="loader-wrapper">
        <div id="loader"></div>
    </div>

    <x-navbarview />

    @yield('content')

    {{-- FooterView --}}
    <x-footerview />

     @stack('vuescripts')

    <!-- Scripts -->
     <script src="{{ asset('frontend/headhome/vendor/jquery.2.2.3.min.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}" defer></script>
    <script src="{{ asset('frontend/js/lazysizes.min.js') }}" defer></script>
    <script src="{{ asset('frontend/js/swiper.min.js') }}" defer></script>
    <script src="{{ asset('frontend/headhome/vendor/WOW-master/dist/wow.min.js') }}" defer></script>
    <script src="{{ asset('frontend/js/aos.js') }}" defer></script>
    <script src="{{ asset('frontend/js/script.js') }}" defer></script>
    <script src="{{ asset('frontend/headhome/js/enihh.js') }}" defer></script>
    <script src="{{ asset('frontend/izitoast/js/iziToast.min.js') }}" defer></script>
    @yield('scripts')
</body>

</html>
