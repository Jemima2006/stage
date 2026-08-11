<!-- Navigation -->
@if (Route::is('index'))
    <nav id="navbar" class="navbar navbar-expand-lg fixed-top" aria-label="Main navigation">
        <div class="container">

            <!-- Image Logo -->
            <a class="navbar-brand logo-image" href=""><img
                    src="{{ asset('frontend/assets/images/piloentretest3.webp') }}" alt="logo pilotage d'entreprise"
                    title="logo pilotage d'entreprise"></a>

            {{-- <!-- Text Logo - Use this if you don't have a graphic logo -->
            <a class="navbar-brand logo-text" href="index.html">Pilotageentreprise</a> --}}

            <button class="navbar-toggler p-0 border-0" type="button" id="navbarSideCollapse"
                aria-label="Toggle navigation">
                <i class="fas fa-bars menubar"></i>
            </button>

            <div class="navbar-collapse offcanvas-collapse" id="navbarsExampleDefault">

                <ul class="navbar-nav ms-auto navbar-nav-scroll">

                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Accueil</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#about') }}">A propos</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" id="dropdown03" data-bs-toggle="dropdown"
                            aria-expanded="false" href="#">Service</a>

                        <ul class="dropdown-menu" aria-labelledby="dropdown03">
                            <li><a class="dropdown-item"
                                    href="{{ route('prensentpage.showpage', $key = 'ocsb') }}">Etudes</a></li>
                            <li>
                                <div class="dropdown-divider"></div>
                            <li><a class="dropdown-item"
                                    href="{{ route('prensentpage.showpage', $key = 'formation') }}">Conseil</a>
                            </li>
                            <li>
                                <div class="dropdown-divider"></div>
                            </li>
                            <li><a class="dropdown-item"
                                    href="{{ route('prensentpage.showpage', $key = 'coursExo') }}">Formation</a></li>
                        </ul>

                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" id="dropdown02" data-bs-toggle="dropdown"
                            aria-expanded="false" href="#">Blog</a>

                        <ul class="dropdown-menu" aria-labelledby="dropdown04">
                            <li><a class="dropdown-item"
                                    href="{{ url()->current() == route('index') ? url('/#publication') : route('guest.publications') }}">Publications</a>
                            </li>
                            <li>
                                <div class="dropdown-divider"></div>
                            </li>
                            <li><a class="dropdown-item" href="{{ url('/#work') }}">Actualités</a></li>
                            <li>
                                <div class="dropdown-divider"></div>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('guest.indextopic') }}">Forum</a></li>
                        </ul>

                    </li>
                    @guest
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" id="dropdown05" data-bs-toggle="dropdown"
                                aria-expanded="false" href="#">Connexion</a>

                            <ul class="dropdown-menu" aria-labelledby="dropdown05">
                                <li><a class="dropdown-item" href="{{ route('login') }}">Connexion</a></li>
                                <li>
                                    <div class="dropdown-divider"></div>
                                </li>
                                <li><a class="dropdown-item" href="{{ route('register') }}">Enregistrer</a></li>

                            </ul>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" id="dropdown06" data-bs-toggle="dropdown"
                                aria-expanded="false" href="#">{{ Auth()->user()->name }}</a>

                            <ul class="dropdown-menu" aria-labelledby="dropdown06">
                                @can('access-admin')
                                    <li><a class="dropdown-item"
                                            href="{{ Auth::user()->acces == 0 ? route('espaceuser.index') : route('dashboard.index') }}">Tableau
                                            de bord</a></li>
                                @endcan
                                <li>
                                    <div class="dropdown-divider"></div>
                                </li>
                                <li><a class="dropdown-item" href="#">Profile</a></li>
                                <li>
                                    <div class="dropdown-divider"></div>
                                </li>
                                <li>
                                    <a class="dropdown-item" id="logout" href="javascript:void(0)">
                                        {{ __('Logout') }}
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endguest

                </ul>

            </div> <!-- end of navbar-collapse -->


        </div> <!-- end of container -->
    </nav> <!-- end of navbar -->
@else
    <nav id="navbar" class="navbar navbar-expand-lg fixed-top navnohome" aria-label="Main navigation">
        <div class="container">

            <!-- Image Logo -->
            <a class="navbar-brand logo-image" href="#"><img
                    src="{{ asset('frontend/assets/images/piloentretest3.webp') }}" alt="logo pilotage d'entreprise"
                    title="logo pilotage d'entreprise"></a>

            {{-- <!-- Text Logo - Use this if you don't have a graphic logo -->
            <a class="navbar-brand logo-text" href="index.html">Pilotageentreprise</a> --}}

            <button class="navbar-toggler p-0 border-0" type="button" id="navbarSideCollapse"
                aria-label="Toggle navigation">
                <i class="fas fa-bars menubar"></i>
            </button>

            <div class="navbar-collapse offcanvas-collapse" id="navbarsExampleDefault">

                <ul class="navbar-nav ms-auto navbar-nav-scroll">

                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Accueil</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#about') }}">A propos</a>
                    </li>

                            <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" id="dropdown03" data-bs-toggle="dropdown"
                            aria-expanded="false" href="#">Service</a>

                        <ul class="dropdown-menu" aria-labelledby="dropdown03">
                            <li><a class="dropdown-item"
                                    href="{{ route('prensentpage.showpage', $key = 'ocsb') }}">Etudes</a></li>
                            <li>
                                <div class="dropdown-divider"></div>
                            <li><a class="dropdown-item"
                                    href="{{ route('prensentpage.showpage', $key = 'formation') }}">Conseil</a>
                            </li>
                            <li>
                                <div class="dropdown-divider"></div>
                            </li>
                            <li><a class="dropdown-item"
                                    href="{{ route('prensentpage.showpage', $key = 'coursExo') }}">Formation</a></li>
                        </ul>

                    </li>


                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" id="dropdown02" data-bs-toggle="dropdown"
                            aria-expanded="false" href="#">Blog</a>

                        <ul class="dropdown-menu" aria-labelledby="dropdown04">
                            <li><a class="dropdown-item"
                                    href="{{ url()->current() == route('index') ? url('/#publication') : route('guest.publications') }}">Publications</a>
                            </li>
                            <li>
                                <div class="dropdown-divider"></div>
                            </li>
                            <li><a class="dropdown-item" href="{{ url('/#work') }}">Actualités</a></li>
                            <li>
                                <div class="dropdown-divider"></div>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('guest.indextopic') }}">Forum</a></li>
                        </ul>

                        {{-- <ul class="dropdown-menu enmenu" aria-labelledby="dropdown01">

                            <div class="row d-flex-inline ligne">
                                <li><a class="dropdown-item" href="{{ url('/#work') }}">Actualités</a></li>
                                <li><a class="dropdown-item"
                                        href="{{ url()->current() == route('index') ? url('/#publication') : route('guest.publications') }}">Publications</a>
                                </li>
                            </div>

                            <li>
                                <div class="dropdown-divider"></div>
                            </li>

                            <div class="row d-flex-inline ligne">
                                <li><a class="dropdown-item"
                                        href="{{ route('prensentpage.showpage', $key = 'formation') }}">Formations</a>
                                </li>
                                <li><a class="dropdown-item" style="font-size: 12px"
                                        href="{{ route('prensentpage.showpage', $key = 'accompagnement') }}">Accompagnement</a>
                                </li>
                            </div>

                            <li>
                                <div class="dropdown-divider"></div>
                            </li>
                            <div class="row d-flex-inline ligne">
                                <li><a class="dropdown-item" href="{{ route('kitpilotage') }}">Kit pilotage
                                    </a></li>
                                <li><a class="dropdown-item"
                                        href="{{ route('prensentpage.showpage', $key = 'kitDemarrage') }}">Kit
                                        démarrage
                                    </a></li>
                            </div>

                        </ul> --}}
                    </li>

                    {{--
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" id="dropdown04" data-bs-toggle="dropdown"
                            aria-expanded="false" href="#">Rapports d'études</a>

                        <ul class="dropdown-menu" aria-labelledby="dropdown04">
                            <li><a class="dropdown-item"
                                    href="{{ route('prensentpage.showpage', $key = 'ocsb') }}">OCSB</a></li>
                            <li>
                                <div class="dropdown-divider"></div>
                            </li>
                            <li><a class="dropdown-item"
                                    href="{{ route('prensentpage.showpage', $key = 'ocsi') }}">OCSCI</a></li>
                        </ul>
                    </li> --}}

                    {{--
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('guest.indextopic') }}">Forum</a>
                    </li> --}}


                    @guest
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" id="dropdown05" data-bs-toggle="dropdown"
                                aria-expanded="false" href="#">Connexion</a>

                            <ul class="dropdown-menu" aria-labelledby="dropdown05">
                                <li><a class="dropdown-item" href="{{ route('login') }}">Connexion</a></li>
                                <li>
                                    <div class="dropdown-divider"></div>
                                </li>
                                <li><a class="dropdown-item" href="{{ route('register') }}">Enregistrer</a></li>

                            </ul>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" id="dropdown06" data-bs-toggle="dropdown"
                                aria-expanded="false" href="#">{{ Auth()->user()->name }}</a>

                            <ul class="dropdown-menu" aria-labelledby="dropdown06">
                                @can('access-admin')
                                    <li><a class="dropdown-item"
                                            href="{{ Auth::user()->acces == 0 ? route('espaceuser.index') : route('dashboard.index') }}">Tableau
                                            de bord</a></li>
                                @endcan
                                <li>
                                    <div class="dropdown-divider"></div>
                                </li>
                                <li><a class="dropdown-item" href="#">Profile</a></li>
                                <li>
                                    <div class="dropdown-divider"></div>
                                </li>
                                <li>
                                    {{-- <a class="dropdown-item" href="{{ route('logout') }}"
                                        onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                        class="d-none">
                                        @csrf
                                    </form> --}}

                                    <a class="dropdown-item" id="logout" href="javascript:void(0)">
                                        {{ __('Logout') }}
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endguest

                </ul>

            </div> <!-- end of navbar-collapse -->


        </div> <!-- end of container -->
    </nav> <!-- end of navbar -->
@endif
