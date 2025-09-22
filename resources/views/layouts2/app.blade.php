<!DOCTYPE html>
<html lang="en" data-bs-theme="dark" data-pwa="true">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover">
    <title>@yield('title', 'BisDos - Digital Business Card in Sri Lanka | NFC + QR Code Enabled')</title>
    <meta name="description" content="@yield('meta_description', 'Create your professional one time digital business card with BisDos...')">
    <meta name="keywords"
        content="digital business card, create digital business card, NFC business card Sri Lanka, QR code business card, online business card, best digital business card 2024, Sri Lankan entrepreneurs, affordable business card, BisDos Colombo, free delivery digital card, business profile card">
    {{-- <link rel="canonical" href="{{ url()->current() }}"> --}}
    <link rel="canonical" href="https://site.bisdos.com{{ request()->getPathInfo() }}">
    <meta name="author" content="BisDos">

    <!-- Open Graph Meta -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="BisDos - The Best Digital Business Card in Sri Lanka">
    <meta property="og:description"
        content="Modern, contactless digital business cards with NFC & QR code. Tailored for Sri Lankan professionals. Includes free delivery & personal portfolio.">
    <meta property="og:image" content="{{ asset('assets/img/sm-header.webp') }}">
    <meta property="og:url" content="https://www.bisdos.com">
    <meta property="og:site_name" content="BisDos">

    <!-- Twitter Meta -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="BisDos - Best Digital Business Card in Sri Lanka">
    <meta name="twitter:description"
        content="Get your digital business card with NFC & QR code. Designed for Sri Lankan entrepreneurs. Free delivery and premium features.">
    <meta name="twitter:image" content="{{ asset('assets/img/sm-header.webp') }}">

    <!-- App Icons -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/png" href="assets/app-icons/icon-32x32.png" sizes="32x32">
    <link rel="apple-touch-icon" href="assets/app-icons/icon-180x180.png">
    <link rel="icon" type="image/png" href="assets/app-icons/icon-32x32.png" sizes="32x32">

    <link rel="preload" href="assets/fonts/inter-variable-latin.woff2" as="font" type="font/woff2" crossorigin="">

    <!-- Scripts -->
    <script src="{{ asset('assets/js/theme-switcher.js') }}"></script>

    {{-- <!-- Font icons --> --}}
    <link rel="preload" href="assets/icons/cartzilla-icons.woff2" as="font" type="font/woff2" crossorigin="">
    <link rel="stylesheet" href="assets/icons/cartzilla-icons.min.css">

    {{-- <!-- Vendor styles --> --}}
    {{-- <link rel="stylesheet" href="assets/vendor/swiper/swiper-bundle.min.css"> --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" integrity="sha384-..."
        crossorigin="anonymous" />

    {{-- <link rel="stylesheet" href="assets/vendor/glightbox/glightbox.min.css"> --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />


    {{-- <!-- Bootstrap + Theme styles --> --}}
    <link rel="preload" href="assets/css/theme.min.css" as="style">
    {{-- <link rel="preload" href="assets/css/theme.rtl.min.css" as="style"> --}}
    <link rel="stylesheet" href="assets/css/theme.min.css" id="theme-styles">
    <link rel="stylesheet" href="assets/css/custom.css">

    {{-- <!-- Custom styles --> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- <!-- Customizer --> --}}
    <script src="assets/js/customizer.min.js"></script>

</head>


<body>
    <div id="preloader" class="preloader-custom">
        <div class="preloader-item">
            <div class="spinner-border preloader-spinner"></div>
            <img src="{{ asset('assets/imgBisDos/logo/bisdos-white.webp') }}" alt="BisDos Digital Business Card Logo"
                class="preloader-logo">
        </div>
    </div>

    <style>
        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.1);
                opacity: 0.8;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        #preloader {
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }
    </style>
    <header class="navbar-sticky sticky-top z-fixed container mt-3 px-2" data-sticky-element="">
        <div class="navbar navbar-expand-lg bg-body rounded-pill mx-1 flex-nowrap ps-0 shadow">
            <div class="position-absolute w-100 h-100 bg-dark rounded-pill d-none d-block-dark start-0 top-0 z-0">
            </div>
            <button type="button" class="navbar-toggler ms-3" data-bs-toggle="offcanvas" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a class="navbar-brand position-relative z-1 ms-sm-5 ms-lg-4 me-sm-0 me-lg-3 me-2 ms-4"
                href="/">BisDos</a>
            <nav class="offcanvas offcanvas-start" id="navbarNav" tabindex="-1" aria-labelledby="navbarNavLabel">
                <div class="offcanvas-header py-3">
                    <h5 class="offcanvas-title" id="navbarNavLabel">Browse BisDos</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body py-lg-0 mx-lg-auto pb-4 pt-3">
                    <ul class="navbar-nav position-relative">
                        <li class="nav-item me-lg-n2 me-xl-0">
                            <a class="nav-link fs-sm" href="/">Home</a>
                        </li>
                        <li class="nav-item me-lg-n2 me-xl-0">
                            <a class="nav-link fs-sm" href="/teams">Team Cards</a>
                        </li>
                        <li class="nav-item me-lg-n2 me-xl-0">
                            <a class="nav-link fs-sm" href="/faqs">FAQ</a>
                        </li>
                        <li class="nav-item me-lg-n2 me-xl-0">
                            <a class="nav-link fs-sm" href="/about">About</a>
                        </li>
                        <li class="nav-item me-lg-n2 me-xl-0">
                            <a class="nav-link fs-sm" href="/contact">Contact</a>
                        </li>
                    </ul>
                </div>
            </nav>
            <div class="d-flex gap-sm-1 position-relative z-1">
                <div class="dropdown style-switcher me-1">
                    <button type="button"
                        class="theme-switcher btn btn-icon btn-outline-secondary fs-lg rounded-circle animate-scale border-0"
                        data-bs-toggle="dropdown" data-bs-display="dynamic" aria-expanded="false"
                        aria-label="Toggle theme (light)">
                        <span class="theme-icon-active d-flex animate-target">
                            <i class="ci-sun"></i>
                        </span>
                    </button>
                    <ul class="dropdown-menu start-50 translate-middle-x hs-theme-switcher-ul">
                        <li>
                            <button type="button" class="dropdown-item active" data-bs-theme-value="light"
                                aria-pressed="false">
                                <span class="theme-icon d-flex fs-base me-2">
                                    <i class="ci-sun"></i>
                                </span>
                                <span class="theme-label">Light</span>
                                <i class="item-active-indicator ci-check ms-auto"></i>
                            </button>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item" data-bs-theme-value="dark"
                                aria-pressed="true">
                                <span class="theme-icon d-flex fs-base me-2">
                                    <i class="ci-moon"></i>
                                </span>
                                <span class="theme-label">Dark</span>
                                <i class="item-active-indicator ci-check ms-auto"></i>
                            </button>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item" data-bs-theme-value="auto"
                                aria-pressed="false">
                                <span class="theme-icon d-flex fs-base me-2">
                                    <i class="ci-auto"></i>
                                </span>
                                <span class="theme-label">Auto</span>
                                <i class="item-active-indicator ci-check ms-auto"></i>
                            </button>
                        </li>
                    </ul>
                </div>

                <style>
                    .fs-lg {
                        font-size: 1.5rem !important;
                    }
                </style>
                <div class="dropdown hs-custom-btn-1 me-1">
                    <button type="button"
                        class="theme-switcher btn btn-icon btn-outline-secondary fs-lg rounded-circle animate-scale border-0"
                        data-bs-toggle="dropdown" data-bs-display="dynamic" aria-expanded="false"
                        aria-label="Toggle theme (light)">
                        <span class="theme-icon-active d-flex animate-target">
                            <i class="fa fa-user-circle" aria-hidden="true"></i>
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </header>
    <main class="content-wrapper">
        @yield('content')
    </main>
    <footer class="footer pb-4">
        <div class="pb-sm-2 pb-md-3 container">
            <div class="position-relative pe-lg-3 pe-xxl-0 px-4 py-3">
                <div class="row align-items-center position-relative z-1">
                    <div class="col-lg-4 col-xxl-5 order-lg-2 mb-lg-0 mx-auto mb-2">
                        <p class="fs-xs mb-0 text-start">
                            © All rights reserved. Made by <span class="animate-underline"><a
                                    class="animate-target text-dark-emphasis text-decoration-none"
                                    href="https://www.bisdos.com" target="_blank" rel="noreferrer">BisDos</a></span>
                        </p>
                    </div>
                    <div class="col-lg-4 col-xxl-5 order-lg-2 mb-lg-0 mb-2">
                        <div class="nav justify-content-center justify-content-lg-start">
                            <a class="nav-link animate-underline fs-xs px-3" href="/refund-policy">
                                <span class="animate-target">Refund Policy</span>
                            </a>
                            <a class="nav-link animate-underline fs-xs px-3" href="/privacy-policy">
                                <span class="animate-target">
                                    Privacy Policy
                                </span>
                            </a>
                            <a class="nav-link animate-underline fs-xs px-3" href="/termsandconditions">
                                <span class="animate-target">
                                    Terms of use
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="position-absolute w-100 h-100 d-lg-none start-0 top-0">
                    <span
                        class="position-absolute w-100 h-100 rounded-5 d-none-dark start-0 top-0 bg-white shadow"></span>
                    <span
                        class="position-absolute w-100 h-100 bg-body-tertiary rounded-5 d-none d-block-dark start-0 top-0"></span>
                </div>
                <div class="position-absolute w-100 h-100 d-none d-lg-block start-0 top-0">
                    <span
                        class="position-absolute w-100 h-100 rounded-pill d-none-dark start-0 top-0 bg-white shadow"></span>
                    <span
                        class="position-absolute w-100 h-100 bg-body-tertiary rounded-pill d-none d-block-dark start-0 top-0"></span>
                </div>
            </div>
        </div>
    </footer>
    <div class="floating-buttons position-fixed top-50 z-sticky me-xl-4 end-0 me-3 pb-4">
        <a class="btn-scroll-top btn btn-sm bg-body rounded-pill animate-slide-end border-0 shadow" href="#top">
            Top
            <i class="ci-arrow-right fs-base me-n1 animate-target ms-1"></i>
            <span class="position-absolute w-100 h-100 rounded-pill start-0 top-0 z-0 border"></span>
            <svg class="position-absolute w-100 h-100 z-1 start-0 top-0" viewBox="0 0 62 32" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <rect x=".75" y=".75" width="60.5" height="30.5" rx="15.25" stroke="currentColor"
                    stroke-width="1.5" stroke-miterlimit="10"></rect>
            </svg>
        </a>
    </div>
    {{-- <script src="assets/vendor/swiper/swiper-bundle.min.js"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

    {{-- <script src="assets/vendor/glightbox/glightbox.min.js"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

    <script src="assets/js/theme.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>

    <script>
        window.addEventListener('load', () => {
            const preloader = document.getElementById('preloader');
            preloader.style.opacity = '0';
            preloader.style.transition = 'opacity 0.5s ease';
            setTimeout(() => preloader.style.display = 'none', 500);
        });
    </script>
</body>

</html>
