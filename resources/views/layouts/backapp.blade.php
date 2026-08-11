<!doctype html>
<html lang="fr">


<!-- Mirrored from themesbrand.com/minia/layouts/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 12 May 2022 10:56:41 GMT -->

<head>

    <meta charset="utf-8" />
    <title>Dashboard | Pilotageentreprise</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content=" Pilotageentreprise/" name="description" />
    <meta content="Themesbrand" name="author" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('backend/images/favicon.ico') }}">


    <!-- plugin css -->
    <link href="{{ asset('backend/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.css') }}"
        rel="stylesheet" type="text/css" />

    <!-- Responsive Table css -->
    <link href="{{ asset('backend/libs/admin-resources/rwd-table/rwd-table.min.css') }}" rel="stylesheet"
        type="text/css" />

    <!-- preloader css -->
    <link rel="stylesheet" href="{{ asset('backend/css/preloader.min.css') }}" type="text/css" />

    <!-- Bootstrap Css -->
    <link href="{{ asset('backend/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />

    <!-- Icons Css -->
    <link href="{{ asset('backend/css/icons.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- choices css -->
    <link href="{{ asset('backend/libs/choices.js/styles/choices.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Quill -->
    <link href="{{ asset('backend/libs/quill/2.0.3/quill.snow.css') }}" rel="stylesheet" type="text/css" /> 

    <!-- App Css-->
    <link href="{{ asset('backend/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />
</head>

<body data-sidebar="brand">

    <!-- <body data-layout="horizontal"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">


        <header id="page-topbar">
            <div class="navbar-header">
                <div class="d-flex">
                    <!-- LOGO -->
                    <div class="navbar-brand-box">
                        <a href="{{ route('index') }}" class="logo logo-dark">
                            <span class="logo-sm ">
                                <img class="enlogo" src="{{ asset('frontend/assets/images/pilotageLogo.png') }}"
                                    alt="" height="60">
                            </span>
                            <span class="logo-lg">
                                <img class="enlogo" src="{{ asset('frontend/assets/images/pilotageLogo.png') }}"
                                    alt="" height="60"> <span class="logo-txt">Pilotage</span>
                            </span>
                        </a>

                        <a href="{{ route('index') }}" class="logo logo-light">
                            <span class="logo-sm">
                                <img class="enlogo" src="{{ asset('frontend/assets/images/pilotageLogo.png') }}"
                                    alt="" height="60">
                            </span>
                            <span class="logo-lg">
                                <img class="enlogo" src="{{ asset('frontend/assets/images/pilotageLogo.png') }}"alt=""
                                    height="60"> <span class="logo-txt">Pilotage</span>
                            </span>
                        </a>
                    </div>

                    <button type="button" class="btn btn-sm px-3 font-size-16 header-item" id="vertical-menu-btn">
                        <i class="fa fa-fw fa-bars"></i>
                    </button>
                </div>

                <div class="d-flex">

                    <div class="dropdown d-none d-sm-inline-block">
                        <button type="button" class="btn header-item" id="mode-setting-btn">
                            <i data-feather="moon" class="icon-lg layout-mode-dark"></i>
                            <i data-feather="sun" class="icon-lg layout-mode-light"></i>
                        </button>
                    </div>

                    <div class="dropdown d-inline-block">
                        <button type="button" class="btn header-item bg-soft-light border-start border-end"
                            id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                            aria-expanded="false">
                            <img class="rounded-circle header-profile-user"
                                src="{{ asset('backend/images/users/user.png') }}" alt="Header Avatar">
                            <span class="d-none d-xl-inline-block ms-1 fw-medium">{{ Auth::user()->name }}</span>
                            <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <!-- item-->
                            <a class="dropdown-item" href="#"><i
                                    class="mdi mdi-account font-size-16 align-middle me-1"></i> Profile</a>
                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item" id="logout" href="javascript:void(0)">
                                {{ __('Logout') }}
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </header>

        <!-- ========== Left Sidebar Start ========== -->
        <div class="vertical-menu">

            <div data-simplebar class="h-100">

                <!--- Sidemenu -->
                <div id="sidebar-menu">
                    <!-- Left Menu Start -->
                    <ul class="metismenu list-unstyled" id="side-menu" style="background-color: #2d7fc1">
                        <li class="menu-title" data-key="t-menu">Menu</li>

                        @cannot('access-admin')
                            <li>
                                <a href="{{ route('espaceuser.index') }}">
                                    <i data-feather="home"></i>
                                    <span data-key="t-dashboard">Mon Espace</span>
                                </a>
                            </li>
                        @endcannot

                        @can('access-admin')
                            <li>
                                <a href="{{ route('dashboard.index') }}">
                                    <i data-feather="home"></i>
                                    <span data-key="t-dashboard">Dashboard</span>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('homepage.edit', 1) }}">
                                    <i data-feather="file-text"></i>
                                    <span data-key="t-rapport">Page D'accueil</span>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('actualite.index') }}">
                                    <i data-feather="rss"></i>
                                    <span data-key="t-actu">Actualités</span>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('catforum.index') }}">
                                    <i data-feather="message-circle"></i>
                                    <span data-key="t-publi">Forum</span>
                                </a>
                            </li>

                            <li>
                                <a href="javascript: void(0);" class="has-arrow">
                                    <i data-feather="book"></i>
                                    <span data-key="t-publi">Publications</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                            </li>
                            <li><a href="{{ route('categorie.index') }}" data-key="">Liste Categories</a></li>
                            <li><a href="{{ route('publication.index') }}" data-key="">Liste publications</a>
                            </li>
                        </ul>
                        </li>


                        <li>
                            <a href="javascript: void(0);" class="has-arrow">
                                <i data-feather="book-open"></i>
                                <span data-key="t-forma">Formations</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="{{ route('formation.index') }}" data-key="">Liste Formations</a></li>
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow" data-key="t-level-1-2">Page
                                        présentation</a>
                                    <ul class="sub-menu" aria-expanded="true">
                                        <li><a href="{{ route('presentpage.show', 4) }}" data-key="t-level-2-1">Page
                                                de presentation</a>
                                        </li>
                                        <li><a href="{{ route('presentpage.edit', 4) }}" data-key="t-level-2-2">Modifier
                                                Presentation</a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="javascript: void(0);" class="has-arrow">
                                <i data-feather="trending-up"></i>
                                <span data-key="t-accomp">Accompagn°</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="{{ route('partener.index') }}" data-key="">Liste Partenaire</a></li>
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow" data-key="t-level-1-2">Page
                                        présentation</a>
                                    <ul class="sub-menu" aria-expanded="true">
                                        <li><a href="{{ route('presentpage.show', 6) }}" data-key="t-level-2-1">Page
                                                de presentation</a>
                                        </li>
                                        <li><a href="{{ route('presentpage.edit', 6) }}" data-key="t-level-2-2">Modifier
                                                Presentation</a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>


                        <li>
                            <a href="{{ route('pilotagekit.index') }}">
                                <i data-feather="package"></i>
                                <span data-key="t-kits">Kits Pilotage</span>
                            </a>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow">
                                <i data-feather="codesandbox"></i>
                                <span data-key="t-demar">Kits Demarrage</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="{{ route('demarragekit.create') }}" data-key="">Nouvel Article</a></li>
                                <li><a href="{{ route('demarragekit.index') }}" data-key="">Liste Articles</a></li>
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow" data-key="t-level-1-2">Page
                                        présentation</a>
                                    <ul class="sub-menu" aria-expanded="true">
                                        <li><a href="{{ route('presentpage.show', 5) }}" data-key="t-level-2-1">Page
                                                de presentation</a>
                                        </li>
                                        <li><a href="{{ route('presentpage.edit', 5) }}" data-key="t-level-2-2">Modifier
                                                Presentation</a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>

                        {{-- etudiant menu  --}}
                        <li>
                            <a href="javascript: void(0);" class="has-arrow">
                                <i data-feather="briefcase"></i>
                                <span data-key="t-multi-level">Etudiants</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow" data-key="t-level-1-2">Cours/Etude
                                        de cas</a>
                                    <ul class="sub-menu" aria-expanded="true">
                                        <li><a href="{{ route('coursexoetu.create') }}" data-key="t-level-2-1">Ajouter
                                                Cours/Etude</a>
                                        </li>
                                        <li><a href="{{ route('coursexoetu.index') }}" data-key="t-level-2-2"> Liste
                                                cours</a>
                                        </li>
                                        <li><a href="{{ route('coursexoetu.listexo') }}" data-key="t-level-2-2">
                                                Liste exercices/etudes</a>
                                        </li>
                                    </ul>
                                </li>

                                <li>
                                    <a href="javascript: void(0);" class="has-arrow"
                                        data-key="t-level-1-2">Memoire/Rapport</a>
                                    <ul class="sub-menu" aria-expanded="true">
                                        <li><a href="{{ route('memoire.create') }}" data-key="t-level-2-1">Ajouter
                                                Memoire</a>
                                        </li>
                                        <li><a href="{{ route('memoire.index') }}" data-key="t-level-2-2">liste
                                                Memoire</a>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow" data-key="t-level-1-2">Page de
                                        présentation</a>
                                    <ul class="sub-menu" aria-expanded="true">
                                        <li><a href="{{ route('presentpage.show', 2) }}" data-key="t-level-2-1">Page
                                                de presentation</a>
                                        </li>
                                        <li><a href="{{ route('presentpage.edit', 2) }}" data-key="t-level-2-2">Modifier
                                                Presentation</a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>

                        <li>
                            <a href="{{ route('suscriber.index') }}">
                                <i class="fas fa-users"></i>
                                <span data-key="t-publi">Abonnées</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('like.likebypub') }}">
                                <i class="fas fa-thumbs-up"></i>
                                <span data-key="t-publi">Pub/Likers</span>
                            </a>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow">
                                <i data-feather="clipboard"></i>
                                <span data-key="t-rapport">Rapport OCSB/OCSI</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="{{ route('rapport.create') }}" data-key="">Ajouter un rapport</a>
                                </li>
                                <li><a href="{{ route('rapport.index') }}" data-key="">Liste rapports OCSB/OCSI</a>
                                </li>
                                <li><a href="{{ route('presentpage.show', 1) }}" data-key="">Page Présentation
                                        OCSB</a></li>
                                <li><a href="{{ route('presentpage.show', 3) }}" data-key="">Page Présentation
                                        OCSI</a></li>
                                <li><a href="{{ route('presentpage.edit', 1) }}" data-key="">Modif. Présentation
                                        OCSB</a></li>
                                <li><a href="{{ route('presentpage.edit', 3) }}" data-key="">Modif. Présentation
                                        OCSI</a></li>
                            </ul>
                        </li>

                        @can('access-superadmin')
                            <li style="background-color: rgba(255, 247, 0, 0.552)">
                                <a href="javascript: void(0);" class="has-arrow">
                                    <i data-feather="alert-triangle"></i>
                                    <span data-key="t-superadmin">SuperAdmin</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="{{ route('users.index') }}" data-key="">Liste Utilisateurs</a></li>
                                    <li><a href="{{ route('listadmin.adminindex') }}" data-key="">Liste Admins</a></li>
                                    <li><a href="#" data-key="">Utilisateurs Suspendus</a></li>
                                </ul>
                            </li>
                            <li style="background-color: rgba(255, 247, 0, 0.552)">
                                <a href="javascript: void(0);" class="has-arrow">
                                    <i data-feather="users"></i>
                                    <span data-key="t-collabo">Collaborations</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="{{ route('teams.create') }}" data-key="">Ajouter Membre</a></li>
                                    <li><a href="{{ route('teams.index') }}" data-key="">Liste Equipe</a></li>
                                    <li><a href="{{ route('partener.create') }}" data-key="">Ajouter Partenaire</a>
                                    </li>
                                    <li><a href="{{ route('partener.index') }}" data-key="">Liste Partenaires</a>
                                    </li>
                                </ul>
                            </li>

                            <li style="background-color: rgba(255, 247, 0, 0.552)">
                                <a href="javascript: void(0);" class="has-arrow">
                                    <i data-feather="tool"></i>
                                    <span data-key="t-config">Configuration</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="{{ route('apropos.edit', 1) }}" data-key="">A propos</a></li>
                                    <li><a href="{{ route('contactus.edit', 1) }}" data-key="">Contact</a></li>
                                    <li><a href="#" data-key="">RGPD</a></li>
                                    <li><a href="#" data-key="">Term & Conditions</a></li>
                                    <li><a href="#" data-key="">Privacy Policies</a></li>
                                </ul>
                            </li>
                        @endcan

                        @can('access-rootUser')
                            <li style="background-color: rgba(255, 0, 0, 0.39)">
                                <a href="javascript: void(0);" class="has-arrow">
                                    <i data-feather="hash"></i>
                                    <span data-key="t-Rootuser">Menu Rootuser</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="#" data-key="">Liste SuperAdmins</a></li>
                                    <li><a href="#" data-key="">Liste Utilisateurs</a></li>
                                </ul>
                            </li>
                        @endcan
                    @endcan

                    </ul>

                </div>
                <!-- Sidebar -->
            </div>
        </div>
        <!-- Left Sidebar End -->

        {{-- Content main for page  --}}

        <main class="py-4">
            @yield('content')
        </main>

        <!-- end main content-->

    </div>



    {{-- <!-- Right Sidebar --> --}}
    <div class="right-bar">
        <div data-simplebar class="h-100">
            <div class="rightbar-title d-flex align-items-center p-3">

                <h5 class="m-0 me-2">Theme Customizer</h5>

                <a href="javascript:void(0);" class="right-bar-toggle ms-auto">
                    <i class="mdi mdi-close noti-icon"></i>
                </a>
            </div>

            <!-- Settings -->
            <hr class="m-0" />

            <div class="p-4">
                <h6 class="mb-3">Layout</h6>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="layout" id="layout-vertical"
                        value="vertical">
                    <label class="form-check-label" for="layout-vertical">Vertical</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="layout" id="layout-horizontal"
                        value="horizontal">
                    <label class="form-check-label" for="layout-horizontal">Horizontal</label>
                </div>

                <h6 class="mt-4 mb-3 pt-2">Layout Mode</h6>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="layout-mode" id="layout-mode-light"
                        value="light">
                    <label class="form-check-label" for="layout-mode-light">Light</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="layout-mode" id="layout-mode-dark"
                        value="dark">
                    <label class="form-check-label" for="layout-mode-dark">Dark</label>
                </div>

                <h6 class="mt-4 mb-3 pt-2">Layout Width</h6>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="layout-width" id="layout-width-fuild"
                        value="fuild" onchange="document.body.setAttribute('data-layout-size', 'fluid')">
                    <label class="form-check-label" for="layout-width-fuild">Fluid</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="layout-width" id="layout-width-boxed"
                        value="boxed" onchange="document.body.setAttribute('data-layout-size', 'boxed')">
                    <label class="form-check-label" for="layout-width-boxed">Boxed</label>
                </div>

                <h6 class="mt-4 mb-3 pt-2">Layout Position</h6>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="layout-position" id="layout-position-fixed"
                        value="fixed" onchange="document.body.setAttribute('data-layout-scrollable', 'false')">
                    <label class="form-check-label" for="layout-position-fixed">Fixed</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="layout-position"
                        id="layout-position-scrollable" value="scrollable"
                        onchange="document.body.setAttribute('data-layout-scrollable', 'true')">
                    <label class="form-check-label" for="layout-position-scrollable">Scrollable</label>
                </div>

                <h6 class="mt-4 mb-3 pt-2">Topbar Color</h6>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="topbar-color" id="topbar-color-light"
                        value="light" onchange="document.body.setAttribute('data-topbar', 'light')">
                    <label class="form-check-label" for="topbar-color-light">Light</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="topbar-color" id="topbar-color-dark"
                        value="dark" onchange="document.body.setAttribute('data-topbar', 'dark')">
                    <label class="form-check-label" for="topbar-color-dark">Dark</label>
                </div>

                <h6 class="mt-4 mb-3 pt-2 sidebar-setting">Sidebar Size</h6>

                <div class="form-check sidebar-setting">
                    <input class="form-check-input" type="radio" name="sidebar-size" id="sidebar-size-default"
                        value="default" onchange="document.body.setAttribute('data-sidebar-size', 'lg')">
                    <label class="form-check-label" for="sidebar-size-default">Default</label>
                </div>
                <div class="form-check sidebar-setting">
                    <input class="form-check-input" type="radio" name="sidebar-size" id="sidebar-size-compact"
                        value="compact" onchange="document.body.setAttribute('data-sidebar-size', 'md')">
                    <label class="form-check-label" for="sidebar-size-compact">Compact</label>
                </div>
                <div class="form-check sidebar-setting">
                    <input class="form-check-input" type="radio" name="sidebar-size" id="sidebar-size-small"
                        value="small" onchange="document.body.setAttribute('data-sidebar-size', 'sm')">
                    <label class="form-check-label" for="sidebar-size-small">Small (Icon View)</label>
                </div>

                <h6 class="mt-4 mb-3 pt-2 sidebar-setting">Sidebar Color</h6>

                <div class="form-check sidebar-setting">
                    <input class="form-check-input" type="radio" name="sidebar-color" id="sidebar-color-light"
                        value="light" onchange="document.body.setAttribute('data-sidebar', 'light')">
                    <label class="form-check-label" for="sidebar-color-light">Light</label>
                </div>
                <div class="form-check sidebar-setting">
                    <input class="form-check-input" type="radio" name="sidebar-color" id="sidebar-color-dark"
                        value="dark" onchange="document.body.setAttribute('data-sidebar', 'dark')">
                    <label class="form-check-label" for="sidebar-color-dark">Dark</label>
                </div>
                <div class="form-check sidebar-setting">
                    <input class="form-check-input" type="radio" name="sidebar-color" id="sidebar-color-brand"
                        value="brand" onchange="document.body.setAttribute('data-sidebar', 'brand')">
                    <label class="form-check-label" for="sidebar-color-brand">Brand</label>
                </div>

                <h6 class="mt-4 mb-3 pt-2">Direction</h6>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="layout-direction" id="layout-direction-ltr"
                        value="ltr">
                    <label class="form-check-label" for="layout-direction-ltr">LTR</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="layout-direction" id="layout-direction-rtl"
                        value="rtl">
                    <label class="form-check-label" for="layout-direction-rtl">RTL</label>
                </div>

            </div>

        </div> <!-- end slimscroll-menu-->
    </div>
    <!-- /Right-bar -->

    <!-- Right bar overlay-->
    <div class="rightbar-overlay"></div>


    <!-- JAVASCRIPT -->
    <script src="{{ asset('backend/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('backend/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('backend/libs/metismenu/metisMenu.min.js') }}"></script>
    <script src="{{ asset('backend/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('backend/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('backend/libs/feather-icons/feather.min.js') }}"></script>
    <!-- pace js -->
    <script src="{{ asset('backend/libs/pace-js/pace.min.js') }}"></script>

    <!-- password addon init -->
    <script src="{{ asset('backend/js/pages/pass-addon.init.js') }}"></script>

    <!-- apexcharts -->
    <script src="{{ asset('backend/libs/apexcharts/apexcharts.min.js') }}"></script>

    <!-- Plugins js-->
    <script src="{{ asset('backend/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js') }}"></script>

    <script src="{{ asset('backend/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-world-mill-en.js') }}">
    </script>

    <!-- Responsive Table js -->
    <script src="{{ asset('backend/libs/admin-resources/rwd-table/rwd-table.min.js') }}"></script>

    <!-- Modal js -->
    <script src="{{ asset('backend/js/pages/modal.init.js') }}"></script>

    <!-- Init js -->
    <script src="{{ asset('backend/js/pages/table-responsive.init.js') }}"></script>

    <!-- dashboard init -->
    <script src="{{ asset('backend/js/pages/dashboard.init.js') }}"></script>

    <!-- choices js -->
    <script src="{{ asset('backend/libs/choices.js/scripts/choices.min.js') }}"></script>

    {{-- my costum js --}}
    <script src="{{ asset('backend/js/mycostumjs.js') }}"></script>

    <script src="{{ asset('backend/js/app.js') }}"></script>

    <!-- ckeditor -->
    <script src="{{ asset('backend/libs/@ckeditor/ckeditor5-build-classic/build/ckeditor.js') }}"></script>


    <!-- quill js -->
    <script src="{{ asset('backend/libs/quill/2.0.3/quill.js') }}"></script>

    <!-- quill image js -->
      <script src="{{ asset('backend/libs/quill/2.0.3/resize-image/quill-resize-image.min.js') }}"></script>
      <script src="{{ asset('backend/libs/quill/2.0.3/image-compressor/quill.imageCompressor.min.js')}}"></script> 
    <script src="{{ asset('backend/js/pages/form-advanced.init.js') }}"></script>

    @yield('scripts')
    <script>
        $(document).ready(function() {

            let token = $('meta[name="csrf-token"]').attr('content');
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
                        _token: '{{ csrf_token() }}'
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
                     }, 6000000); // Temps en millisecondes (2 minutes)  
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


<!-- Mirrored from themesbrand.com/minia/layouts/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 12 May 2022 10:57:43 GMT -->

</html>
