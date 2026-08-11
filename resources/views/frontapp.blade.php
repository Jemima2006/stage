<!DOCTYPE html>
<html lang="fr">

<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Merriweather:ital,opsz,wght@0,18..144,300..900;1,18..144,300..900&display=swap"
        rel="stylesheet">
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

    <!-- SEO Meta Tags -->
    <!-- MINIFIED -->
   {{-- {!! SEO::generate() !!} 
    {!! JsonLd::generate() !!} --}}
    <meta name="author" content="Enock NOUDAMESSI">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @include('layouts.themes.themeCss')


</head>

<body>
    <!-- ===================================================
    Loading Transition
   ==================================================== -->
    <div id="loader-wrapper">
        <div id="loader"></div>
    </div>

    {{-- NavBar Component --}}
     {{--<x-navbarview /> --}}

    @yield('content')


    {{-- footer --}}
    <x-footerview />

    <!-- Scripts -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    @stack('vuescripts')

    <!-- iportation theme js and utils-->
    @include('layouts.themes.themeJs')

    @yield('scripts')

    <script>
        $(document).ready(function() {

            let token = '{{ csrf_token() }}';
            let timeout;

            $.ajaxSetup({
                headers: {
                    'X-CSRF-Token': token
                }
            });

            function jslogout() {
                $.ajax({
                    url: "{{ url('logout') }}",
                    type: "post",
                    data: {
                        _token: token
                    },
                    success: function(response) {
                        localStorage.clear();
                    },
                    error: function(response) {
                        console.log(response);
                        // Supprimer un élément spécifique
                        localStorage.clear();
                    }
                });
            }

            $('#logout').on('click', function(e) {
                e.preventDefault();
                jslogout(e);
                window.location.href = '/';
            });


            function resetTimer() {
                let Authtoken = localStorage.getItem('Authtoken');
                let id = localStorage.getItem('id');
                if (Authtoken != null && id != null) {
                    clearTimeout(timeout);
                    timeout = setTimeout(function() {
                        jslogout();
                    }, 6000000); // Temps en millisecondes (60 minutes)
                }
            }

            // Écouter les événements de l'utilisateur pour réinitialiser le timer
            window.onload = resetTimer;
            document.onmousemove = resetTimer;
            document.onkeypress = resetTimer;
            document.onclick = resetTimer;
            document.onscroll = resetTimer;
        });
    </script>
</body>

</html>
