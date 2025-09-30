<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include $_SERVER['DOCUMENT_ROOT'] . '/new_project/helper/search.php';
?>

<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">

<head>
    <meta charset="utf-8" />
    <title>Auto Future Block</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <link rel="shortcut icon" href="/new_project/public/assets/images/favicon.ico">


    <link href="/new_project/public/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="/new_project/public/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="/new_project/public/assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <link href="/new_project/public/assets/css/custom.min.css" rel="stylesheet" type="text/css" />


    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.4.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <style>
        .app-menu.mobile-open {
            transform: translateX(0);
        }


        #sidebar-toggle-btn {
            display: none;
            border: none;
            background: transparent;
            color: white;
            font-size: 16px;
            font-weight: 600;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 6px;
        }

        #sidebar-toggle-btn i {
            font-size: 20px;
        }

        @media (max-width: 768px) {
            #sidebar-toggle-btn {
                display: inline-flex;
                background: #1e1e2f;
            }

            .app-menu {
                position: fixed;
                top: 0;
                left: -260px;
                width: 260px;
                height: 100%;
                background: #1e1e2f;
                transition: 0.3s ease;
                z-index: 1200;
            }

            .app-menu.mobile-open {
                left: 0;
            }
        }


        body.dark-mode,
        body.dark-mode .app-menu,
        body.dark-mode #layout-wrapper,
        body.dark-mode .page-content,
        body.dark-mode .container-fluid,
        body.dark-mode .navbar-header,
        body.dark-mode .navbar-brand-box,
        body.dark-mode .btn,
        body.dark-mode input,
        body.dark-mode select,
        body.dark-mode textarea,
        body.dark-mode table,
        body.dark-mode th,
        body.dark-mode td,
        body.dark-mode .dropdown-menu,
        body.dark-mode .modal-content {
            background-color: #000 !important;
            color: #fff !important;
            border-color: #111 !important;
            box-shadow: none !important;
        }

        body.dark-mode a.nav-link,
        body.dark-mode .menu-title,
        body.dark-mode .navbar-brand-box .logo-text,
        body.dark-mode .navbar-brand-box .full-logo span {
            color: #fff !important;
        }

        body.dark-mode .btn,
        body.dark-mode input,
        body.dark-mode select,
        body.dark-mode textarea {
            background-color: #111 !important;
            color: #fff !important;
            border-color: #222 !important;
        }

        body.dark-mode .dropdown-menu {
            background-color: #111 !important;
            color: #fff !important;
            border-color: #222 !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5) !important;
            z-index: 1500 !important;
        }

        body.dark-mode .dropdown-menu h6.dropdown-header,
        body.dark-mode .dropdown-menu a.dropdown-item,
        body.dark-mode .dropdown-menu a.dropdown-item i {
            color: #fff !important;
        }

        body.dark-mode .dropdown-menu a.dropdown-item:hover {
            background-color: #222 !important;
            color: #fff !important;
        }


        body,
        body * {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }


        .navbar-brand-box a {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1px;
            padding-top: 8px;
            transition: all 0.3s ease;
        }

        .navbar-brand-box img {
            height: 70px;
            transition: all 0.3s ease;
        }

        .logo-text {
            font-weight: bold;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            text-align: center;
            color: #fff;
        }

        .full-logo {
            display: none;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 2px;
        }

        .full-logo span.title {
            font-size: 1rem;
            font-weight: 600;
            color: #fff;
            line-height: 1.2;
        }

        .full-logo span.slogan {
            font-size: 0.85rem;
            font-style: italic;
            color: #fff;
            line-height: 1.1;
        }
    </style>
</head>

<body class="twocolumn-panel vertical-sidebar-enable">


    <div class="app-menu navbar-menu" id="sidebar">
        <div class="navbar-brand-box">
            <a href="/new_project/views/general/home/list.php" class="logo collapsed-sidebar-logo">
                <img src="/new_project/uploads/cars/rental-car-logo-template-design-vector.jpg" alt="Logo">
                <span class="logo-text">AFB</span>
                <div class="full-logo">
                    <span class="title">Auto Future Block</span>
                    <span class="slogan">Rent Cars with Style!</span>
                </div>
            </a>
        </div>
        <div id="scrollbar">
            <div class="container-fluid">
                <div id="two-column-menu"></div>
                <ul class="navbar-nav mt-3">
                    <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                    <li class="nav-item"><a href="/new_project/views/general/home/list.php" class="nav-link fw-semibold"><i class="ri-home-4-line"></i> Home</a></li>
                    <li class="nav-item"><a href="/new_project/views/general/brands/list.php" class="nav-link fw-semibold"><i class="ri-price-tag-line"></i> Brand-et</a></li>
                    <li class="nav-item"><a class="nav-link menu-link" href="/new_project/views/general/categories/list.php"><i class="ri-layout-grid-fill"></i> Kategoritë</a></li>
                    <li class="nav-item"><a class="nav-link menu-link" href="/new_project/views/general/cars/list.php"><i class="ri-car-fill"></i> Makina</a></li>
                    <li class="nav-item"><a href="/new_project/views/general/client_management/list.php" class="nav-link fw-semibold"><i class="ri-user-add-fill"></i> Klientet</a></li>
                    <li class="nav-item"><a href="/new_project/views/general/reservations/list.php" class="nav-link fw-semibold"><i class="ri-calendar-2-line"></i> Rezervime</a></li>
                    <li class="nav-item"><a href="/new_project/views/general/order_status/list.php" class="nav-link fw-semibold"><i class="ri-compass-2-fill"></i> Gjendja e makines</a></li>
                </ul>
            </div>
        </div>
    </div>


    <div id="layout-wrapper">

        <header id="page-topbar">
            <div class="layout-width">
                <div class="navbar-header d-flex justify-content-between align-items-center">

                    <div class="d-flex align-items-center">
                        <button type="button" id="sidebar-toggle-btn"><i class="ri-arrow-right-line"></i> <span>Menu</span></button>
                        <form class="d-flex ms-2" id="searchForm" method="GET" action="/new_project/helper/search.php">
                            <input type="text" name="q" class="form-control me-2" placeholder="Search ..." aria-label="Search">
                        </form>
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="ms-1 header-item d-none d-sm-flex">
                            <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle" id="btn-fullscreen">
                                <i class='bx bx-fullscreen fs-22' id="fullscreen-icon"></i>
                            </button>
                        </div>
                        <div class="ms-1 header-item d-none d-sm-flex">
                            <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle light-dark-mode">
                                <i class='bx bx-moon fs-22'></i>
                            </button>
                        </div>

                        <div class="dropdown ms-sm-3 header-item topbar-user">
                            <button class="btn dropdown-toggle" type="button" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="d-flex align-items-center">
                                    <img class="rounded-circle header-profile-user" src="/new_project/public/assets/images/users/avatar-1.jpg" alt="Header Avatar">
                                    <span class="text-start ms-xl-2">
                                        <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">Emiljano Perhati</span>
                                        <span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text">Founder</span>
                                    </span>
                                </span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="page-header-user-dropdown">
                                <li>
                                    <h6 class="dropdown-header">Welcome Emiljano!</h6>
                                </li>
                                <li><a class="dropdown-item" href="/new_project/views/general/home/list.php"><i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> Profile</a></li>
                                <li><a class="dropdown-item" href="/new_project/views/general/home/list.php"><i class="mdi mdi-lock text-muted fs-16 align-middle me-1"></i> Lock screen</a></li>
                                <li><a class="dropdown-item" href="/new_project/controllers/logout.php"><i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </header>
    </div>


    <script src="/new_project/public/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('sidebar-toggle-btn');
            const toggleIcon = toggleBtn.querySelector('i');
            toggleBtn.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.toggle('mobile-open');
                    toggleIcon.classList.toggle('ri-arrow-right-line');
                    toggleIcon.classList.toggle('ri-arrow-left-line');
                }
            });
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 768 && sidebar.classList.contains('mobile-open')) {
                    if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                        sidebar.classList.remove('mobile-open');
                        toggleIcon.classList.add('ri-arrow-right-line');
                        toggleIcon.classList.remove('ri-arrow-left-line');
                    }
                }
            });


            const btnFullscreen = document.getElementById("btn-fullscreen");
            const fullscreenIcon = document.getElementById("fullscreen-icon");
            btnFullscreen.addEventListener("click", () => {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen();
                } else {
                    document.exitFullscreen();
                }
            });
            document.addEventListener("fullscreenchange", () => {
                fullscreenIcon.classList.toggle("bx-fullscreen");
                fullscreenIcon.classList.toggle("bx-exit-fullscreen");
            });


            const btnDarkMode = document.querySelector('.light-dark-mode');
            const darkModeIcon = btnDarkMode.querySelector('i');
            if (localStorage.getItem('dark-mode') === 'enabled') {
                document.body.classList.add('dark-mode');
                darkModeIcon.classList.replace('bx-moon', 'bx-sun');
            }
            btnDarkMode.addEventListener('click', () => {
                document.body.classList.add('transition-mode');
                document.body.classList.toggle('dark-mode');
                if (document.body.classList.contains('dark-mode')) {
                    localStorage.setItem('dark-mode', 'enabled');
                    darkModeIcon.classList.replace('bx-moon', 'bx-sun');
                } else {
                    localStorage.setItem('dark-mode', 'disabled');
                    darkModeIcon.classList.replace('bx-sun', 'bx-moon');
                }
                setTimeout(() => {
                    document.body.classList.remove('transition-mode');
                }, 500);
            });


            const logo = document.querySelector('.collapsed-sidebar-logo');
            const afbText = logo.querySelector('.logo-text');
            const fullLogo = logo.querySelector('.full-logo');
            logo.addEventListener('mouseenter', () => {
                afbText.style.display = 'none';
                fullLogo.style.display = 'flex';
            });
            logo.addEventListener('mouseleave', () => {
                afbText.style.display = 'inline';
                fullLogo.style.display = 'none';
            });
        });
    </script>
</body>

</html>