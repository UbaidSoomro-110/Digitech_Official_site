<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Top AI Software & Custom Digital Products | USA & UAE</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Inter:ital,opsz,wght@0,14..32,100..900&display=swap"
        rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />


    <!-- SEO & Verification -->
    <!-- SEO & Dynamic Meta Tags (FIXED) --><!--
    {{-- This hook will catch everything inside @section('meta_tags') from the details page --}}
     @hasSection('meta_tags')
-->
    <!-- @yield('meta_tags')
@else
-->
    <meta name="description"
        content="Looking for the best AI software and custom digital products? DigitechInfra offers expert developers for rapid delivery, full ownership, and secure solutions in USA & UAE. Call +92 (21) 38898330 today.">
    <!--
@endif -->


    <meta name="google-site-verification" content="IaNZsDoIBElzIcHGwhOJal0un8KPIr8Vhh9WVWlT3FA" />
    <meta name="google-site-verification" content="jLqnDyNRMcnbG8CoCb6gC-k_m0GxciwSCQutzzkAZj4" />
    <meta name="google-site-verification" content="LySX7Cy3wpQaJNaK6tEViC-tEVZbpFFnnDao-v7OITM" />
    <meta name="google-site-verification" content="W-GALQa2AXkV5dZBi0UlSGlBHXN6thOz7hi16ouD_Yc" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}" />

    <!-- Preconnect for Performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">

    <!-- Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Fira+Sans:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap"
        rel="stylesheet">
    <link href="https://fonts.cdnfonts.com/css/gilroy-bold" rel="stylesheet" />
    <link href="https://fonts.cdnfonts.com/css/exo-4" rel="stylesheet" />

    <!-- CSS Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" />

    <!-- Main Style -->
    <link rel="stylesheet" href="https://www.digitechinfra.com//public/css/style.css">

    <!-- Critical JS (Head) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <style>
        /* HEADER STYLING   */
        .megaImg {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 10px;
            transition: 0.3s;
        }

        /* ===== DIGITECH BRAND TOKENS ===== */
        :root {
            --blue-primary: #1f63ac;
            --blue-dark: #181f44;
            --blue-card: #2b3690;
            --orange: #E96D28;
            --light-bg: #f3f9ff;
            --white: #ffffff;
            --border-color: #dde8f5;
            --text-dark: #181f44;
            --text-mid: #3a4a6b;
            --text-muted: #6b7a9a;
            --text-light: #9aa3bb;
            --sidebar-bg: #f0f6ff;
            --sidebar-active: #e2eeff;
            --item-hover-bg: #f0f6ff;
            --item-hover-border: #bdd4f0;
            --shadow: 0 8px 40px rgba(31, 99, 172, 0.12);
            --shadow-sm: 0 2px 12px rgba(31, 99, 172, 0.07);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        


        /* ===== NAVBAR SHELL ===== */
        .smart-header {
            background: var(--white);
            position: fixed;
            top: 0;
            z-index: 1050;
            /* border-bottom: 1px solid var(--border-color); */
            /* box-shadow: var(--shadow-sm); */
            transition: transform 0.3s ease;
        }

        .smart-header.hide {
            transform: translateY(-100%);
        }

        .navbar {
            padding: 0;
        }

        .navbar-brand img {
            width: 200px;
        }

        .navbar-toggler {
            border: 1px solid var(--border-color);
            padding: 6px 10px;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='%231f63ac' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* ===== NAV LINKS ===== */
        .nav-link-menu {
            font-family: 'Bricolage Grotesque', sans-serif !important;
            color: var(--text-dark) !important;
            font-size: 0.820rem;
            font-weight: 600;
            padding: 1.15rem 0.95rem !important;
            letter-spacing: 0;
            position: relative;
            transition: color 0.2s;
            white-space: nowrap;
        }

        .nav-link-menu::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 50%;
            right: 50%;
            height: 2px;
            background: var(--blue-primary);
            transition:
                left 0.25s,
                right 0.25s;
        }

        .nav-link-menu:hover {
            color: var(--blue-primary) !important;
        }

        .nav-link-menu:hover::after {
            left: 12px;
            right: 12px;
        }

        .service-icon {
            font-size: 0.68rem;
            margin-left: 3px;
            opacity: 0.5;
        }

        /* ===== MEGA MENU WRAPPER ===== */
        .mega-dropdown {
            position: static !important;
        }

        .mega-menu {
            position: fixed !important;
            left: 0 !important;
            right: 0 !important;
            top: 63px;
            width: 100vw !important;
            max-width: 100vw;
            background: var(--white);
            border: none;
            border-top: 2px solid var(--blue-primary);
            border-radius: 0;
            padding: 0 !important;
            display: none;
            box-shadow: var(--shadow);
            z-index: 1040;
        }

        .mega-menu.open {
            display: flex !important;
        }

        /* ===== LEFT PREVIEW PANEL ===== */
        .mm-preview {
            width: 240px;
            min-width: 240px;
            background: linear-gradient(160deg, #1a3f7a 0%, #0d1f44 100%);
            display: flex;
            flex-direction: column;
            padding: 0;
            overflow: hidden;
            position: relative;
        }

        /* decorative dots */
        .mm-preview::before {
            content: "";
            position: absolute;
            top: -40px;
            right: -40px;
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.04);
            pointer-events: none;
        }

        .mm-preview::after {
            content: "";
            position: absolute;
            bottom: -30px;
            left: -30px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(31, 99, 172, 0.3);
            pointer-events: none;
        }

        .mm-preview-inner {
            padding: 22px 20px 20px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            flex: 1;
            position: relative;
            z-index: 1;
        }

        /* Image box */
        .mm-preview-img-wrap {
            width: 100%;
            height: 148px;
            border-radius: 10px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            position: relative;
            flex-shrink: 0;
        }

        .mm-preview-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition:
                opacity 0.35s ease,
                transform 0.35s ease;
        }

        .mm-preview-img-wrap img.fading {
            opacity: 0;
            transform: scale(1.03);
        }

        /* Tag badge */
        .mm-preview-tag {
            position: absolute;
            top: 10px;
            left: 10px;
            background: var(--orange);
            color: #fff;
            font-size: 0.58rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 3px 8px;
            border-radius: 4px;
        }

        /* Title */
        .mm-preview-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.35;
            transition: opacity 0.3s ease;
            min-height: 40px;
        }

        /* Description */
        .mm-preview-desc {
            font-size: 0.72rem;
            color: rgba(255, 255, 255, 0.62);
            line-height: 1.55;
            transition: opacity 0.3s ease;
            min-height: 52px;
        }

        /* CTA link */
        .mm-preview-cta {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.72rem;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.25);
            padding-bottom: 2px;
            transition:
                border-color 0.2s,
                color 0.2s;
            width: fit-content;
        }

        .mm-preview-cta:hover {
            color: #7ec8ff;
            border-color: #7ec8ff;
        }

        .mm-preview-cta i {
            font-size: 0.65rem;
        }

        /* stats strip */
        .mm-preview-stats {
            display: flex;
            gap: 10px;
            padding-top: 14px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
        }

        .mm-stat {
            flex: 1;
            text-align: center;
        }

        .mm-stat-num {
            font-size: 1rem;
            font-weight: 800;
            color: #fff;
            display: block;
        }

        .mm-stat-label {
            font-size: 0.6rem;
            color: rgba(255, 255, 255, 0.45);
            display: block;
            margin-top: 1px;
        }

        /* ===== MIDDLE SIDEBAR (CATEGORIES) ===== */
        .mm-sidebar {
            width: 210px;
            min-width: 210px;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border-color);
            padding: 18px 0;
            overflow-y: auto;
            max-height: 530px;
        }

        .mm-sidebar-label {
            font-size: 0.6rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--text-light);
            padding: 0 16px 10px;
        }

        .mm-cat {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 16px;
            cursor: pointer;
            border-left: 3px solid transparent;
            color: var(--text-mid);
            font-size: 0.81rem;
            font-weight: 600;
            transition:
                background 0.16s,
                color 0.16s,
                border-color 0.16s;
            user-select: none;
        }

        .mm-cat:hover,
        .mm-cat.active {
            background: var(--sidebar-active);
            color: var(--blue-primary);
            border-left-color: var(--blue-primary);
        }

        .cat-icon {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            background: var(--white);
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            color: var(--blue-primary);
            flex-shrink: 0;
            box-shadow: var(--shadow-sm);
            transition:
                background 0.16s,
                color 0.16s;
        }

        .mm-cat:hover .cat-icon,
        .mm-cat.active .cat-icon {
            background: var(--blue-primary);
            color: #fff;
            border-color: var(--blue-primary);
        }

        .mm-cat-arrow {
            margin-left: auto;
            font-size: 0.6rem;
            opacity: 0;
            color: var(--blue-primary);
            transition: opacity 0.16s;
        }

        .mm-cat:hover .mm-cat-arrow,
        .mm-cat.active .mm-cat-arrow {
            opacity: 1;
        }

        /* ===== CONTENT PANEL (RIGHT) ===== */
        .mm-content {
            flex: 1;
            padding: 22px 28px;
            overflow-y: auto;
            max-height: 530px;
            background: var(--white);
        }

        .mm-panel {
            display: none;
        }

        .mm-panel.active {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 5px;
            align-content: start;
        }

        /* ===== ITEM CARD ===== */
        .mm-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 10px 12px;
            border-radius: 8px;
            text-decoration: none !important;
            transition:
                background 0.18s,
                box-shadow 0.18s,
                border-color 0.18s;
            border: 1px solid transparent;
            cursor: pointer;
        }

        .mm-item:hover {
            background: var(--item-hover-bg);
            border-color: var(--item-hover-border);
            box-shadow: var(--shadow-sm);
        }

        .mm-item-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--light-bg);
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background 0.18s;
        }

        .mm-item-icon img {
            width: 20px;
            height: 20px;
            object-fit: contain;
        }

        .mm-item:hover .mm-item-icon {
            background: #ddeeff;
            border-color: var(--blue-primary);
        }

        .mm-item-text {
            flex: 1;
            min-width: 0;
        }

        .mm-item-name {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--text-dark);
            display: block;
            line-height: 1.3;
            margin-bottom: 2px;
            transition: color 0.18s;
        }

        .mm-item-desc {
            font-size: 0.68rem;
            color: var(--text-muted);
            line-height: 1.45;
            display: block;
        }

        .mm-item:hover .mm-item-name {
            color: var(--blue-primary);
        }

        /* ===== SECTION HEADING ===== */
        .mm-section-title {
            grid-column: 1 / -1;
            font-size: 0.59rem;
            font-weight: 700;
            letter-spacing: 0.13em;
            text-transform: uppercase;
            color: var(--text-light);
            padding: 2px 0 9px;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 4px;
        }

        .mm-section-title:not(:first-child) {
            margin-top: 14px;
        }

        /* ===== FOOTER STRIP ===== */
        .mm-footer {
            grid-column: 1 / -1;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .mm-footer a {
            font-size: 0.74rem;
            color: var(--blue-primary);
            font-weight: 600;
            text-decoration: none;
        }

        .mm-footer a:hover {
            text-decoration: underline;
        }

        .mm-footer span {
            color: var(--text-muted);
            font-size: 0.71rem;
        }

        /* ===== REGULAR DROPDOWN ===== */
        .std-dropdown {
            position: absolute;
            top: 100%;
            background: var(--white);
            border: 1px solid var(--border-color);
            border-top: 2px solid var(--blue-primary);
            border-radius: 0 0 8px 8px;
            min-width: 200px;
            padding: 8px 0;
            box-shadow: var(--shadow);
            display: none;
            z-index: 1040;
        }

        .std-dropdown.open {
            display: block;
        }

        .std-dropdown a {
            display: block;
            padding: 9px 18px;
            font-size: 0.82rem;
            color: var(--text-mid);
            font-weight: 500;
            transition:
                background 0.14s,
                color 0.14s;
            text-decoration: none;
        }

        .std-dropdown a:hover {
            background: var(--light-bg);
            color: var(--blue-primary);
        }

        /* ===== BUTTONS ===== */
        .btn-orang-bg {
            font-family: 'Bricolage Grotesque', sans-serif !important;
            background: var(--orange);
            color: #fff !important;
            padding: 8px 30px;
            border-radius: 62px;
            font-size: 0.95rem;
            font-weight: 500;
            transition: background 0.22s;
            text-decoration: none !important;
            white-space: nowrap;
        }

        .btn-orang-bg:hover {
            background: var(--blue-primary);
        }

        .nav-login-btn {
            /* border: 1.5px solid var(--blue-primary) !important; */
            color: black !important;
            background: transparent;
            padding: 6px 18px;
            border-radius: 62px;
            font-size: 0.80rem;
            font-weight: 500;
            font-family: "Bricolage Grotesque", sans-serif;
            transition: all 0.22s;
            text-decoration: underline !important;
            white-space: nowrap;
        }

        .nav-login-btn:hover {
            background: var(--blue-primary);
            color: #fff !important;
        }

        /* ===== DEMO BODY ===== */
        .demo-body {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 60vh;
            text-align: center;
            gap: 8px;
        }

        .demo-body h2 {
            font-family: "Bricolage Grotesque", sans-serif;
            color: var(--blue-dark);
            font-size: 1.3rem;
        }

        .demo-body p {
            color: var(--text-muted);
            font-size: 0.88rem;
        }

        @media (max-width: 1600px) {
            .smart-header .container-fluid {
                padding: 10px 100px !important
            }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 991px) {
            .mm-preview {
                display: none;
            }

            .mega-menu {
                position: relative !important;
                top: auto;
                flex-direction: column;
                max-height: none;
                border-left: 3px solid var(--blue-primary);
            }

            .mm-sidebar {
                width: 100%;
                min-width: unset;
                max-height: none;
                border-right: none;
                border-bottom: 1px solid var(--border-color);
                display: flex;
                flex-wrap: wrap;
                gap: 4px;
                padding: 10px;
            }

            .mm-sidebar-label {
                display: none;
            }

            .mm-cat {
                border-left: none;
                border-radius: 6px;
                padding: 7px 10px;
                font-size: 0.75rem;
            }

            .mm-cat-arrow {
                display: none;
            }

            .mm-content {
                padding: 16px;
                max-height: none;
            }

            .mm-panel.active {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 576px) {
            .mm-panel.active {
                grid-template-columns: 1fr;
            }

            .smart-header .container-fluid {
                padding: 0px 10px !important;
            }
        }
    </style>


</head>

<body>

    <div class="smart-header">
        <div class="container-fluid">
            <nav class="navbar navbar-expand-lg">
                <a class="navbar-brand me-3" href="https://www.digitechinfra.com">
                    <img src="https://digitechinfra.com/public/img/digitech-infra.png" alt="Digitech Infra Logo" />
                </a>

                <button class="navbar-toggler" type="button" id="manualToggler">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav m-auto align-items-lg-center">
                        <li class="nav-item">
                            <a class="nav-link nav-link-menu" href="https://www.digitechinfra.com/about">About</a>
                        </li>

                        <!-- ============ SERVICES MEGA MENU ============ -->
                        <li class="nav-item mega-dropdown" id="servicesDrop">
                            <a class="nav-link nav-link-menu mega-trigger"
                                href="https://www.digitechinfra.com/services">
                                Services <i class="fa fa-angle-down service-icon"></i>
                            </a>

                            <div class="mega-menu" id="servicesMega">
                                <!-- LEFT: PREVIEW PANEL -->
                                <div class="mm-preview">
                                    <div class="mm-preview-inner">
                                        <div class="mm-preview-img-wrap">
                                            <img id="svc-preview-img"
                                                src="https://digitechinfra.com/public/img/service-megamenu-img.webp"
                                                onerror="
                            this.src =
                              'https://placehold.co/400x200/1f63ac/ffffff?text=Services'
                          "
                                                alt="Preview" />
                                            <span class="mm-preview-tag" id="svc-preview-tag">Services</span>
                                        </div>
                                        <div class="mm-preview-title" id="svc-preview-title">
                                            Explore Our Services
                                        </div>
                                        <div class="mm-preview-desc" id="svc-preview-desc">
                                            From cloud infrastructure to mobile apps — we build
                                            future-ready digital solutions tailored to your business
                                            goals.
                                        </div>
                                        <a class="mm-preview-cta" href="https://www.digitechinfra.com/services"
                                            id="svc-preview-cta">
                                            Explore all services <i class="fa fa-arrow-right"></i>
                                        </a>
                                        <!-- <div class="mm-preview-stats">
                        <div class="mm-stat">
                          <span class="mm-stat-num">20+</span>
                          <span class="mm-stat-label">Services</span>
                        </div>
                        <div class="mm-stat">
                          <span class="mm-stat-num">500+</span>
                          <span class="mm-stat-label">Clients</span>
                        </div>
                        <div class="mm-stat">
                          <span class="mm-stat-num">12+</span>
                          <span class="mm-stat-label">Countries</span>
                        </div>
                      </div> -->
                                    </div>
                                </div>

                                <!-- MIDDLE: CATEGORY SIDEBAR -->
                                <div class="mm-sidebar">
                                    <div class="mm-sidebar-label">Browse by Category</div>
                                    <div class="mm-cat active" data-panel="s-dev"
                                        data-img="https://digitechinfra.com/public/img/service-megamenu-img.webp"
                                        data-title="Development Services"
                                        data-desc="Custom mobile apps, web platforms, DevOps pipelines, and middleware integrations built to scale."
                                        data-tag="Development" data-cta="https://www.digitechinfra.com/services">
                                        <div class="cat-icon"><i class="fa fa-code"></i></div>
                                        Development
                                        <i class="fa fa-chevron-right mm-cat-arrow"></i>
                                    </div>
                                    <div class="mm-cat" data-panel="s-cloud"
                                        data-img="https://digitechinfra.com/public/img/cloud-solution.webp"
                                        data-title="Cloud & Infrastructure"
                                        data-desc="Scalable VPS, managed hosting, cloud solutions, and secure VPN networks for modern enterprises."
                                        data-tag="Cloud & Infra"
                                        data-cta="https://www.digitechinfra.com/cloud-service">
                                        <div class="cat-icon"><i class="fa fa-cloud"></i></div>
                                        Cloud & Infrastructure
                                        <i class="fa fa-chevron-right mm-cat-arrow"></i>
                                    </div>
                                    <div class="mm-cat" data-panel="s-marketing"
                                        data-img="https://digitechinfra.com/public/img/social-med-marke.webp"
                                        data-title="Marketing Services"
                                        data-desc="Grow your brand with digital marketing, SEO, social media campaigns, and targeted email outreach."
                                        data-tag="Marketing"
                                        data-cta="https://www.digitechinfra.com/digital-marketing">
                                        <div class="cat-icon"><i class="fa fa-bullhorn"></i></div>
                                        Marketing
                                        <i class="fa fa-chevron-right mm-cat-arrow"></i>
                                    </div>
                                    <div class="mm-cat" data-panel="s-security"
                                        data-img="https://digitechinfra.com/public/img/security-solution.webp"
                                        data-title="Security & Network"
                                        data-desc="Enterprise cybersecurity, VoIP solutions, and encrypted VPN protection for your business."
                                        data-tag="Security"
                                        data-cta="https://www.digitechinfra.com/Detail/security-solutions">
                                        <div class="cat-icon">
                                            <i class="fa fa-shield-halved"></i>
                                        </div>
                                        Security & Network
                                        <i class="fa fa-chevron-right mm-cat-arrow"></i>
                                    </div>
                                    <div class="mm-cat" data-panel="s-data"
                                        data-img="https://digitechinfra.com/public/img/business-intelIigence.webp"
                                        data-title="Data & Analytics"
                                        data-desc="Oracle databases, business intelligence dashboards, and professional data management solutions."
                                        data-tag="Data & Analytics"
                                        data-cta="https://www.digitechinfra.com/Detail/business-intelligence-and-data-management">
                                        <div class="cat-icon"><i class="fa fa-database"></i></div>
                                        Data & Analytics
                                        <i class="fa fa-chevron-right mm-cat-arrow"></i>
                                    </div>
                                    <div class="mm-cat" data-panel="s-design"
                                        data-img="https://digitechinfra.com/public/img/logo-design.webp"
                                        data-title="Design & Branding"
                                        data-desc="Create a lasting impression with professional logo design and visual brand identity services."
                                        data-tag="Design" data-cta="https://www.digitechinfra.com/logo-designing">
                                        <div class="cat-icon"><i class="fa fa-palette"></i></div>
                                        Design & Branding
                                        <i class="fa fa-chevron-right mm-cat-arrow"></i>
                                    </div>
                                    <div class="mm-cat" data-panel="s-consult"
                                        data-img="https://digitechinfra.com/public/img/business-advisory-&-consultancy-center.webp"
                                        data-title="Consulting & Advisory"
                                        data-desc="Strategic IT consultancy and business advisory services to accelerate digital transformation."
                                        data-tag="Consulting"
                                        data-cta="https://www.digitechinfra.com/Detail/business-advisory-and-consultancy">
                                        <div class="cat-icon">
                                            <i class="fa fa-briefcase"></i>
                                        </div>
                                        Consulting
                                        <i class="fa fa-chevron-right mm-cat-arrow"></i>
                                    </div>
                                </div>

                                <!-- RIGHT: ITEM PANELS -->
                                <div class="mm-content">
                                    <div class="mm-panel active" id="s-dev">
                                        <div class="mm-section-title">Development Services</div>
                                        <a class="mm-item" href="https://www.digitechinfra.com/mobile-app"
                                            data-preview-img="https://digitechinfra.com/public/img/mobile-app-development.webp"
                                            data-preview-title="Mobile App Development"
                                            data-preview-desc="Custom iOS & Android applications engineered for performance, scalability, and user experience.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/mobile_mega_icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Mobile App Development</span><span
                                                    class="mm-item-desc">Custom iOS &
                                                    Android apps built for
                                                    performance.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://www.digitechinfra.com/web-development"
                                            data-preview-img="https://digitechinfra.com/public/img/web-development.webp"
                                            data-preview-title="Web Development"
                                            data-preview-desc="Modern, SEO-optimized, and lightning-fast websites designed to convert visitors into customers.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/web-development-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Web Development</span><span
                                                    class="mm-item-desc">Modern,
                                                    SEO-optimized, fast-loading websites.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item"
                                            href="https://www.digitechinfra.com/custom-software-development"
                                            data-preview-img="https://digitechinfra.com/public/img/software-development.webp"
                                            data-preview-title="Software Development"
                                            data-preview-desc="End-to-end custom software solutions tailored precisely to your unique business workflows and goals.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/software-development-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Software Development</span><span
                                                    class="mm-item-desc">Custom software
                                                    tailored to your business
                                                    needs.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://www.digitechinfra.com/devops"
                                            data-preview-img="https://digitechinfra.com/public/img/devops-services.webp"
                                            data-preview-title="DevOps Services"
                                            data-preview-desc="Automated CI/CD pipelines, container orchestration, and cloud deployments for faster delivery.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/devops-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">DevOps Services</span><span
                                                    class="mm-item-desc">CI/CD pipelines,
                                                    automation, and cloud
                                                    deployments.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://www.digitechinfra.com/middleware"
                                            data-preview-img="https://digitechinfra.com/public/img/middleware.webp"
                                            data-preview-title="Middleware Integration"
                                            data-preview-desc="Seamlessly connect enterprise systems, APIs, and third-party platforms through robust middleware.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/middleware-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Middleware</span><span
                                                    class="mm-item-desc">System integration, APIs,
                                                    and enterprise
                                                    connectivity.</span>
                                            </div>
                                        </a>
                                        <div class="mm-footer">
                                            <a href="https://www.digitechinfra.com/services">View All Development
                                                Services →</a>
                                            <span>Custom project?
                                                <a href="https://www.digitechinfra.com/contact">Talk to Us</a></span>
                                        </div>
                                    </div>

                                    <div class="mm-panel" id="s-cloud">
                                        <div class="mm-section-title">Cloud & Infrastructure</div>
                                        <a class="mm-item" href="https://www.digitechinfra.com/cloud-service"
                                            data-preview-img="https://digitechinfra.com/public/img/cloud-solution.webp"
                                            data-preview-title="Cloud Solutions"
                                            data-preview-desc="Enterprise-grade scalable cloud infrastructure that grows with your business demands.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/cloud-solution-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Cloud Solutions</span><span
                                                    class="mm-item-desc">Scalable and
                                                    reliable cloud infrastructure.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item"
                                            href="https://www.digitechinfra.com/Detail/virtual-private-server"
                                            data-preview-img="https://digitechinfra.com/public/img/virtual-private-server.webp"
                                            data-preview-title="Virtual Private Server"
                                            data-preview-desc="High-performance VPS hosting with dedicated resources for demanding workloads.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/vps-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Virtual Private Server</span><span
                                                    class="mm-item-desc">High-performance VPS hosting for demanding
                                                    workloads.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://www.digitechinfra.com/managed-hosting"
                                            data-preview-img="https://digitechinfra.com/public/img/managed-hosting.webp"
                                            data-preview-title="Managed Hosting"
                                            data-preview-desc="Fully managed, 24/7 monitored, secure server hosting so you focus on your business.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/managed-hosting-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Managed Hosting</span><span
                                                    class="mm-item-desc">Fully managed,
                                                    secure, and monitored server
                                                    hosting.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item"
                                            href="https://www.digitechinfra.com/Detail/infrastructure-service"
                                            data-preview-img="https://digitechinfra.com/public/img/infrastructure-service.webp"
                                            data-preview-title="Infrastructure Service"
                                            data-preview-desc="Complete IT infrastructure management, networking, and hardware support for enterprises.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/infrastructure-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Infrastructure Service</span><span
                                                    class="mm-item-desc">End-to-end IT
                                                    infrastructure management.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item"
                                            href="https://www.digitechinfra.com/Detail/virtual-private-network"
                                            data-preview-img="https://digitechinfra.com/public/img/virtual-private-network.webp"
                                            data-preview-title="Virtual Private Network"
                                            data-preview-desc="Encrypted, secure private networks protecting your remote workforce and sensitive data.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/vpn-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Virtual Private Network</span><span
                                                    class="mm-item-desc">Secure,
                                                    encrypted private networks for your
                                                    business.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item"
                                            href="https://www.digitechinfra.com/Detail/virtual-phone-number"
                                            data-preview-img="https://digitechinfra.com/public/img/virtual-phone-number.webp"
                                            data-preview-title="Virtual Phone Number"
                                            data-preview-desc="Cloud-based virtual phone numbers for global business communication without borders.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/virtual-phone-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Virtual Phone Number</span><span
                                                    class="mm-item-desc">Cloud-based
                                                    business phone numbers worldwide.</span>
                                            </div>
                                        </a>
                                        <div class="mm-footer">
                                            <a href="https://www.digitechinfra.com/services">View All Cloud Services
                                                →</a>
                                        </div>
                                    </div>

                                    <div class="mm-panel" id="s-marketing">
                                        <div class="mm-section-title">Marketing Services</div>
                                        <a class="mm-item" href="https://www.digitechinfra.com/digital-marketing"
                                            data-preview-img="https://digitechinfra.com/public/img/software-dev.webp"
                                            data-preview-title="Digital Marketing"
                                            data-preview-desc="Full-scale online marketing strategies that drive traffic, generate leads, and grow your revenue.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/digital-marketing-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Digital Marketing</span><span
                                                    class="mm-item-desc">Full-scale online
                                                    marketing to grow your
                                                    brand.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://www.digitechinfra.com/social-media-marketing"
                                            data-preview-img="https://digitechinfra.com/public/img/social-med-marke.webp"
                                            data-preview-title="Social Media Marketing"
                                            data-preview-desc="Boost brand awareness and engagement across Facebook, Instagram, LinkedIn, and more.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/social-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Social Media Marketing</span><span
                                                    class="mm-item-desc">Boost brand
                                                    visibility across all social
                                                    platforms.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item"
                                            href="https://www.digitechinfra.com/Detail/search-engine-optimization"
                                            data-preview-img="https://digitechinfra.com/public/img/seo.webp"
                                            data-preview-title="Search Engine Optimization"
                                            data-preview-desc="Rank on page one with proven SEO strategies that drive organic, long-term traffic growth.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/seo-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Search Engine Optimization</span><span
                                                    class="mm-item-desc">Rank
                                                    higher on Google with proven SEO
                                                    strategies.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://www.digitechinfra.com/email-marketing"
                                            data-preview-img="https://digitechinfra.com/public/img/email-marketing.webp"
                                            data-preview-title="Email Marketing"
                                            data-preview-desc="Targeted, personalized email campaigns that nurture leads and convert subscribers into customers.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/email-marketing-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Email Marketing</span><span
                                                    class="mm-item-desc">Targeted lead
                                                    generation campaigns via email.</span>
                                            </div>
                                        </a>
                                        <div class="mm-footer">
                                            <a href="https://www.digitechinfra.com/services">View All Marketing
                                                Services →</a>
                                        </div>
                                    </div>

                                    <div class="mm-panel" id="s-security">
                                        <div class="mm-section-title">Security & Network</div>
                                        <a class="mm-item"
                                            href="https://www.digitechinfra.com/Detail/security-solutions"
                                            data-preview-img="https://digitechinfra.com/public/img/security-solution.webp"
                                            data-preview-title="Security Solutions"
                                            data-preview-desc="Comprehensive cyber security protection — threat detection, firewall management, and compliance.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/security-solution-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Security Solutions</span><span
                                                    class="mm-item-desc">Enterprise-grade
                                                    cybersecurity and threat
                                                    protection.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item"
                                            href="https://www.digitechinfra.com/Detail/voice-over-internet-protocol"
                                            data-preview-img="https://digitechinfra.com/public/img/voice-over-ip.webp"
                                            data-preview-title="Voice over IP (VoIP)"
                                            data-preview-desc="Crystal-clear internet calling solutions that reduce costs and improve business communication.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/voice-over-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Voice over IP (VoIP)</span><span
                                                    class="mm-item-desc">Crystal-clear
                                                    internet calling for
                                                    businesses.</span>
                                            </div>
                                        </a>
                                        <div class="mm-footer">
                                            <a href="https://www.digitechinfra.com/services">View All Security Services
                                                →</a>
                                        </div>
                                    </div>

                                    <div class="mm-panel" id="s-data">
                                        <div class="mm-section-title">Data & Analytics</div>
                                        <a class="mm-item" href="https://www.digitechinfra.com/oracle"
                                            data-preview-img="https://digitechinfra.com/public/img/oracle-database.webp"
                                            data-preview-title="Oracle Database"
                                            data-preview-desc="Enterprise Oracle database implementations, migrations, and performance tuning by certified experts.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/oracle-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Oracle Database</span><span
                                                    class="mm-item-desc">Enterprise-grade
                                                    Oracle database solutions.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item"
                                            href="https://www.digitechinfra.com/Detail/database-technology-services"
                                            data-preview-img="https://digitechinfra.com/public/img/database-technology.webp"
                                            data-preview-title="Database Technology Services"
                                            data-preview-desc="Professional database design, management, backup, and optimization for any tech stack.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/database-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Database Technology Services</span><span
                                                    class="mm-item-desc">Professional database design and
                                                    optimization.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item"
                                            href="https://www.digitechinfra.com/Detail/business-intelligence-and-data-management"
                                            data-preview-img="https://digitechinfra.com/public/img/business-intelIigence.webp"
                                            data-preview-title="Business Intelligence & Data"
                                            data-preview-desc="Transform raw data into actionable insights with BI dashboards, reports, and analytics platforms.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/bussiness-intellegence-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Business Intelligence & Data</span><span
                                                    class="mm-item-desc">Actionable insights through advanced data
                                                    analytics.</span>
                                            </div>
                                        </a>
                                        <div class="mm-footer">
                                            <a href="https://www.digitechinfra.com/services">View All Data Services
                                                →</a>
                                        </div>
                                    </div>

                                    <div class="mm-panel" id="s-design">
                                        <div class="mm-section-title">Design & Branding</div>
                                        <a class="mm-item" href="https://www.digitechinfra.com/logo-designing"
                                            data-preview-img="https://digitechinfra.com/public/img/logo-design.webp"
                                            data-preview-title="Logo Designing"
                                            data-preview-desc="Unique, memorable logo designs that capture your brand essence and stand out in the market.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/logo-designing-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Logo Designing</span><span
                                                    class="mm-item-desc">Professional,
                                                    memorable brand identity
                                                    design.</span>
                                            </div>
                                        </a>
                                        <div class="mm-footer">
                                            <a href="https://www.digitechinfra.com/services">View All Design Services
                                                →</a>
                                        </div>
                                    </div>

                                    <div class="mm-panel" id="s-consult">
                                        <div class="mm-section-title">Consulting & Advisory</div>
                                        <a class="mm-item"
                                            href="https://www.digitechinfra.com/Detail/business-advisory-and-consultancy"
                                            data-preview-img="https://digitechinfra.com/public/img/business-advisory-&-consultancy-center.webp"
                                            data-preview-title="Business Advisory"
                                            data-preview-desc="Expert IT consultancy and business strategy to streamline operations and accelerate digital growth.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/business-advisory-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Business Advisory</span><span
                                                    class="mm-item-desc">Professional IT
                                                    consultancy and business
                                                    strategy.</span>
                                            </div>
                                        </a>
                                        <div class="mm-footer">
                                            <a href="https://www.digitechinfra.com/services">View All Consulting
                                                Services →</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- /mm-content -->
                            </div>
                            <!-- /servicesMega -->
                        </li>

                        <!-- ============ PRODUCTS MEGA MENU ============ -->
                        <li class="nav-item mega-dropdown" id="productsDrop">
                            <a class="nav-link nav-link-menu mega-trigger"
                                href="https://www.digitechinfra.com/products">
                                Products <i class="fa fa-angle-down service-icon"></i>
                            </a>

                            <div class="mega-menu" id="productsMega">
                                <!-- LEFT: PREVIEW PANEL -->
                                <div class="mm-preview">
                                    <div class="mm-preview-inner">
                                        <div class="mm-preview-img-wrap">
                                            <img id="prd-preview-img"
                                                src="https://dipl.bhopalidelights.com/public/img/software-product-development.jpg"
                                                onerror="
                            this.src =
                              'https://placehold.co/400x200/1f63ac/ffffff?text=Products'
                          "
                                                alt="Preview" />
                                            <span class="mm-preview-tag" id="prd-preview-tag">Products</span>
                                        </div>
                                        <div class="mm-preview-title" id="prd-preview-title">
                                            Our Product Suite
                                        </div>
                                        <div class="mm-preview-desc" id="prd-preview-desc">
                                            From ERP to POS — everything your business needs in one
                                            smart, connected software ecosystem.
                                        </div>
                                        <a class="mm-preview-cta" href="https://www.digitechinfra.com/products"
                                            id="prd-preview-cta">
                                            Explore all products <i class="fa fa-arrow-right"></i>
                                        </a>
                                        <!-- <div class="mm-preview-stats">
                        <div class="mm-stat">
                          <span class="mm-stat-num">20+</span>
                          <span class="mm-stat-label">Products</span>
                        </div>
                        <div class="mm-stat">
                          <span class="mm-stat-num">SaaS</span>
                          <span class="mm-stat-label">Ready</span>
                        </div>
                        <div class="mm-stat">
                          <span class="mm-stat-num">24/7</span>
                          <span class="mm-stat-label">Support</span>
                        </div>
                      </div> -->
                                    </div>
                                </div>

                                <!-- MIDDLE: CATEGORY SIDEBAR -->
                                <div class="mm-sidebar">
                                    <div class="mm-sidebar-label">Browse by Category</div>
                                    <div class="mm-cat active" data-panel="p-mgmt"
                                        data-img="https://dipl.bhopalidelights.com/public/img/software-product-development.jpg"
                                        data-title="Management Systems"
                                        data-desc="Complete digital management solutions for hospitals, hotels, schools, HR, fleet, and more."
                                        data-tag="Management" data-cta="https://www.digitechinfra.com/products">
                                        <div class="cat-icon"><i class="fa fa-building"></i></div>
                                        Management Systems
                                        <i class="fa fa-chevron-right mm-cat-arrow"></i>
                                    </div>
                                    <div class="mm-cat" data-panel="p-comm"
                                        data-img="https://dipl.bhopalidelights.com/public/img/ai-based-chatboot.webp"
                                        data-title="Communication Products"
                                        data-desc="AI-powered WhatsApp chatbots, dynamic messaging platforms, and hosted exchange email solutions."
                                        data-tag="Communication"
                                        data-cta="https://aspire.cybersecure11.com/admin/login">
                                        <div class="cat-icon"><i class="fa fa-comments"></i></div>
                                        Communication
                                        <i class="fa fa-chevron-right mm-cat-arrow"></i>
                                    </div>
                                    <div class="mm-cat" data-panel="p-finance"
                                        data-img="https://dipl.bhopalidelights.com/public/img/fbr-digital-invoicing.webp"
                                        data-title="Finance & Billing"
                                        data-desc="FBR-compliant digital invoicing, billing systems, and full-scale ERP for business automation."
                                        data-tag="Finance" data-cta="https://fbr.cybersecure11.com/login">
                                        <div class="cat-icon">
                                            <i class="fa fa-file-invoice-dollar"></i>
                                        </div>
                                        Finance & Billing
                                        <i class="fa fa-chevron-right mm-cat-arrow"></i>
                                    </div>
                                    <div class="mm-cat" data-panel="p-ecom"
                                        data-img="https://dipl.bhopalidelights.com/public/img/e-commerce-system.webp"
                                        data-title="E-Commerce & Retail"
                                        data-desc="End-to-end e-commerce platforms and POS systems with inventory management and payment integration."
                                        data-tag="E-Commerce" data-cta="https://ecommerce.cybersecure11.com/">
                                        <div class="cat-icon">
                                            <i class="fa fa-cart-shopping"></i>
                                        </div>
                                        E-Commerce & Retail
                                        <i class="fa fa-chevron-right mm-cat-arrow"></i>
                                    </div>
                                    <div class="mm-cat" data-panel="p-other"
                                        data-img="https://dipl.bhopalidelights.com/public/img/qr-code-scanning.webp"
                                        data-title="Other Products"
                                        data-desc="QR code solutions for instant digital access, marketing campaigns, and contactless interactions."
                                        data-tag="Other" data-cta="https://www.digitechinfra.com/products">
                                        <div class="cat-icon">
                                            <i class="fa fa-layer-group"></i>
                                        </div>
                                        Other Products
                                        <i class="fa fa-chevron-right mm-cat-arrow"></i>
                                    </div>
                                </div>

                                <!-- RIGHT: ITEM PANELS -->
                                <div class="mm-content">
                                    <div class="mm-panel active" id="p-mgmt">
                                        <div class="mm-section-title">Management Systems</div>
                                        <a class="mm-item" href="https://hmis.digitechinfra.com/site/login"
                                            target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/hospital-managment-system.webp"
                                            data-preview-title="Hospital Management System"
                                            data-preview-desc="Streamline patient records, appointments, billing, and hospital operations in one smart platform.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/hospital-managment-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Hospital Management System</span><span
                                                    class="mm-item-desc">Streamline hospital operations and patient
                                                    care.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://hrms.digitechinfra.com/admin"
                                            target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/human-resource-managment-system.webp"
                                            data-preview-title="HR Management System"
                                            data-preview-desc="Centralized payroll, attendance tracking, and employee management for modern organizations.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/hr--managment-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">HR Management System</span><span
                                                    class="mm-item-desc">Payroll,
                                                    attendance, and employee management.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://lms.digitechinfra.com/admin/login"
                                            target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/learning-managment-system.webp"
                                            data-preview-title="Learning Management System"
                                            data-preview-desc="Smart digital LMS for managing courses, student progress, assignments, and certifications.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/learning-managment-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Learning Management System</span><span
                                                    class="mm-item-desc">Digital
                                                    platform for courses and student
                                                    management.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://rms.digitechinfra.com/admin/login"
                                            target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/restaurant-manag-system.webp"
                                            data-preview-title="Restaurant Management System"
                                            data-preview-desc="Complete restaurant solution for table management, order processing, and billing automation.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/restaurant-managment-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Restaurant Management System</span><span
                                                    class="mm-item-desc">Restaurant operations, orders, and
                                                    billing.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://hms.cybersecure11.com/" target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/hotel-manag-system.webp"
                                            data-preview-title="Hotel Management System"
                                            data-preview-desc="Smart hotel software for reservations, room management, guest check-in, and billing.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/hotel-managment-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Hotel Management System</span><span
                                                    class="mm-item-desc">Smart hotel
                                                    system for reservations and
                                                    billing.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://fms.cybersecure11.com/login" target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/fleet-manag-system.webp"
                                            data-preview-title="Fleet Management System"
                                            data-preview-desc="Real-time tracking and digital management for your entire vehicle fleet and driver operations.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/fleet-management-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Fleet Management System</span><span
                                                    class="mm-item-desc">Optimize
                                                    fleet performance for vehicles and
                                                    drivers.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://pms.cybersecure11.com/" target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/property-management-system.webp"
                                            data-preview-title="Property Management System"
                                            data-preview-desc="Simplify tenant management, lease tracking, and property operations with an all-in-one platform.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/property-managment-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Property Management System</span><span
                                                    class="mm-item-desc">Simplify
                                                    property operations and lease
                                                    management.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://ams.cybersecure11.com/" target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/asset-managment-system.webp"
                                            data-preview-title="Asset Management System"
                                            data-preview-desc="Track, manage, and maintain all your business assets digitally for maximum efficiency.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/assets-managment-maga-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Asset Management System</span><span
                                                    class="mm-item-desc">Track,
                                                    manage, and maintain business assets.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://sms.cybersecure11.com/site/login"
                                            target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/school-manag-system.webp"
                                            data-preview-title="School Management System"
                                            data-preview-desc="All-in-one school management covering students, teachers, exams, fees, and academic operations.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/learning-managment-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">School Management System</span><span
                                                    class="mm-item-desc">Manage
                                                    students, teachers, exams, and
                                                    academics.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://cms.cybersecure11.com/admin/login"
                                            target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/campus-manag-system.webp"
                                            data-preview-title="Campus Management System"
                                            data-preview-desc="Complete campus administration platform for managing faculty, students, and institutional operations.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/campus-managment-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Campus Management System</span><span
                                                    class="mm-item-desc">Manage
                                                    campus operations, faculty, and
                                                    administration.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://pm.cybersecure11.com/login" target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/project-managment-system.webp"
                                            data-preview-title="Project Management System"
                                            data-preview-desc="Plan, assign, track, and deliver projects on time with powerful cross-team collaboration tools.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/project-managment-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Project Management System</span><span
                                                    class="mm-item-desc">Plan,
                                                    track, and manage projects across
                                                    teams.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://lms.cybersecure11.com/login" target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/logistic-manag-system.webp"
                                            data-preview-title="Logistics Management System"
                                            data-preview-desc="End-to-end logistics platform for shipment tracking, route management, and warehouse operations.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/logistic-managment-maga-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Logistics Management System</span><span
                                                    class="mm-item-desc">Streamline logistics, shipments, and
                                                    tracking.</span>
                                            </div>
                                        </a>
                                        <div class="mm-footer">
                                            <a href="https://www.digitechinfra.com/products">View All Management
                                                Systems →</a>
                                        </div>
                                    </div>

                                    <div class="mm-panel" id="p-comm">
                                        <div class="mm-section-title">Communication Products</div>
                                        <a class="mm-item" href="https://aspire.cybersecure11.com/admin/login"
                                            target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/ai-based-chatboot.webp"
                                            data-preview-title="AI WhatsApp Chatbot (API)"
                                            data-preview-desc="Automate customer queries, lead capture, and support 24/7 via AI-powered WhatsApp integration.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/whatsapp-chatbot-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">AI WhatsApp Chatbot (API)</span><span
                                                    class="mm-item-desc">Automate
                                                    customer support via AI-powered
                                                    WhatsApp.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://jsbot.cybersecure11.com/" target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/dynamic-whats-app-chatbot.webp"
                                            data-preview-title="Dynamic WhatsApp Chatbot (Meta)"
                                            data-preview-desc="Engage customers in real-time with a Meta-integrated dynamic WhatsApp chatbot platform.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/dynamic-chatbot-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Dynamic WhatsApp Chatbot (Meta)</span><span
                                                    class="mm-item-desc">Interactive chatbot for real-time customer
                                                    engagement.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://www.cloudhostshop.com/dedicated_hosting"
                                            target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/hosted-exchange.webp"
                                            data-preview-title="Hosted Exchange"
                                            data-preview-desc="Enterprise-grade hosted exchange email solution for secure, reliable business communication.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/hosted-exchange.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Hosted Exchange</span><span
                                                    class="mm-item-desc">Smart cloud email
                                                    and communication for
                                                    business.</span>
                                            </div>
                                        </a>
                                        <div class="mm-footer">
                                            <a href="https://www.digitechinfra.com/products">View All Communication
                                                Products →</a>
                                        </div>
                                    </div>

                                    <div class="mm-panel" id="p-finance">
                                        <div class="mm-section-title">Finance & Billing</div>
                                        <a class="mm-item" href="https://fbr.cybersecure11.com/login" target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/fbr-digital-invoicing.webp"
                                            data-preview-title="FBR Digital Invoicing System"
                                            data-preview-desc="Simplified FBR-compliant tax invoicing system for Pakistani businesses, fully digital.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/digital-invoicing-managment-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">FBR Digital Invoicing System</span><span
                                                    class="mm-item-desc">Simplified tax invoicing and FBR
                                                    compliance.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://billing.cybersecure11.com/admin/staff/login"
                                            target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/invoicing-and-billing-system.webp"
                                            data-preview-title="Invoicing & Billing System"
                                            data-preview-desc="Generate professional invoices, manage recurring billing, and track all payments in one place.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/digital-invoicing-and-billing-system-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Invoicing & Billing System</span><span
                                                    class="mm-item-desc">Generate
                                                    invoices and track payments
                                                    efficiently.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://erp.cybersecure11.com/admin/authentication"
                                            target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/enterprise-resource-planning-erp.webp"
                                            data-preview-title="ERP System"
                                            data-preview-desc="Comprehensive enterprise resource planning solution to automate and integrate all business operations.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/erp-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">ERP</span><span
                                                    class="mm-item-desc">Complete enterprise resource
                                                    planning for business
                                                    automation.</span>
                                            </div>
                                        </a>
                                        <div class="mm-footer">
                                            <a href="https://www.digitechinfra.com/products">View All Finance Products
                                                →</a>
                                        </div>
                                    </div>

                                    <div class="mm-panel" id="p-ecom">
                                        <div class="mm-section-title">E-Commerce & Retail</div>
                                        <a class="mm-item" href="https://pos.cybersecure11.com/login" target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/inventory-managment.webp"
                                            data-preview-title="Inventory Management / POS"
                                            data-preview-desc="Efficiently manage retail sales, real-time inventory, staff, and billing in one POS system.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/inventory-managment-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">Inventory Management / POS</span><span
                                                    class="mm-item-desc">Manage
                                                    sales, stock, and billing for retail.</span>
                                            </div>
                                        </a>
                                        <a class="mm-item" href="https://ecommerce.cybersecure11.com/"
                                            target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/e-commerce-system.webp"
                                            data-preview-title="E-commerce System"
                                            data-preview-desc="Complete digital storefront with payment gateway integration, product management, and analytics.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/eccomerce-system-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">E-commerce System</span><span
                                                    class="mm-item-desc">Complete digital
                                                    selling platform with payment
                                                    integration.</span>
                                            </div>
                                        </a>
                                        <div class="mm-footer">
                                            <a href="https://www.digitechinfra.com/products">View All Retail Products
                                                →</a>
                                        </div>
                                    </div>

                                    <div class="mm-panel" id="p-other">
                                        <div class="mm-section-title">Other Products</div>
                                        <a class="mm-item" href="https://dipl.bhopalidelights.com/product/qr-code"
                                            target="_blank"
                                            data-preview-img="https://dipl.bhopalidelights.com/public/img/qr-code-scanning.webp"
                                            data-preview-title="QR Code Solutions"
                                            data-preview-desc="Generate smart QR codes for menus, marketing campaigns, product pages, and contactless access.">
                                            <div class="mm-item-icon">
                                                <img src="https://www.digitechinfra.com/public/img/qr-code-mega-icon.png"
                                                    alt="" />
                                            </div>
                                            <div class="mm-item-text">
                                                <span class="mm-item-name">QR Code</span><span
                                                    class="mm-item-desc">Easy QR codes for instant
                                                    access to your
                                                    services.</span>
                                            </div>
                                        </a>
                                        <div class="mm-footer">
                                            <a href="https://www.digitechinfra.com/products">View All Products →</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- /mm-content -->
                            </div>
                            <!-- /productsMega -->
                        </li>

                        <!-- Training -->
                        <li class="nav-item" style="position: relative" id="trainingDrop">
                            <a class="nav-link nav-link-menu" href="https://www.digitechinfra.com/training"
                                id="trainingToggle">
                                Training <i class="fa fa-angle-down service-icon"></i>
                            </a>
                            <div class="std-dropdown" id="trainingMenu">
                                <a href="https://www.digitechinfra.com/training/corporate"
                                    class="d-flex align-items-center gap-2">
                                    <div class="mm-item-icon">
                                        <img src="https://dipl.bhopalidelights.com/public/img/corporate-training.png"
                                            alt="" />
                                    </div>
                                    Corporate Training
                                </a>

                                <a href="https://www.digitechinfra.com/training/it"
                                    class="d-flex align-items-center gap-2">
                                    <div class="mm-item-icon">
                                        <img src="https://dipl.bhopalidelights.com/public/img/technical-training.png"
                                            alt="" />
                                    </div>
                                    Technical Training
                                </a>
                            </div>
                        </li>

                        {{-- <li class="nav-item">
                            <a class="nav-link nav-link-menu" href="https://www.digitechinfra.com/contact">Contact</a>
                        </li> --}}
                        <li class="nav-item">
                            <a class="nav-link nav-link-menu" href="https://www.digitechinfra.com/blog">Blogs</a>
                        </li>
                    </ul>

                    <div class="d-flex align-items-center gap-2 ms-3 mt-2 mt-lg-0">
                        <a class="nav-login-btn" href="https://billing.digitechinfra.com/login"
                            target="_blank">Login</a>
                        <a class="btn-orang-bg" href="https://www.digitechinfra.com/contact">Contact Us</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>





    <!-- OLDDDD SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            /* ─── helpers ─── */
            function closeMegaMenus() {
                document
                    .querySelectorAll(".mega-menu")
                    .forEach((m) => m.classList.remove("open"));
            }

            /* ─── mega open / close on hover (desktop) ─── */
            document.querySelectorAll(".mega-dropdown").forEach(function(li) {
                const menu = li.querySelector(".mega-menu");
                let t;
                li.addEventListener("mouseenter", function() {
                    clearTimeout(t);
                    closeMegaMenus();
                    menu.classList.add("open");
                });
                li.addEventListener("mouseleave", function() {
                    t = setTimeout(() => menu.classList.remove("open"), 150);
                });
                menu.addEventListener("mouseenter", () => clearTimeout(t));
                menu.addEventListener("mouseleave", function() {
                    t = setTimeout(() => menu.classList.remove("open"), 150);
                });
            });

            /* ─── mobile click ─── */
            document.querySelectorAll(".mega-trigger").forEach(function(a) {
                a.addEventListener("click", function(e) {
                    if (window.innerWidth < 992) {
                        e.preventDefault();
                        const menu =
                            this.closest(".mega-dropdown").querySelector(".mega-menu");
                        const open = menu.classList.contains("open");
                        closeMegaMenus();
                        if (!open) menu.classList.add("open");
                    }
                });
            });

            /* ─── training dropdown ─── */
            const tt = document.getElementById("trainingToggle");
            const tm = document.getElementById("trainingMenu");
            const td = document.getElementById("trainingDrop");
            if (tt && tm && td) {
                td.addEventListener("mouseenter", () => tm.classList.add("open"));
                td.addEventListener("mouseleave", () => tm.classList.remove("open"));
                tt.addEventListener("click", (e) => {
                    e.preventDefault();
                    tm.classList.toggle("open");
                });
            }

            /* ─── outside click ─── */
            document.addEventListener("click", function(e) {
                if (
                    !e.target.closest(".mega-dropdown") &&
                    !e.target.closest("#trainingDrop")
                ) {
                    closeMegaMenus();
                    if (tm) tm.classList.remove("open");
                }
            });

            /* ─── PREVIEW UPDATER ─── */
            function updatePreview(megaId, img, title, desc, tag, cta) {
                const mega = document.getElementById(megaId);
                if (!mega) return;

                const imgEl = mega.querySelector('[id$="-preview-img"]');
                const titleEl = mega.querySelector('[id$="-preview-title"]');
                const descEl = mega.querySelector('[id$="-preview-desc"]');
                const tagEl = mega.querySelector('[id$="-preview-tag"]');
                const ctaEl = mega.querySelector('[id$="-preview-cta"]');

                if (!imgEl) return;

                // fade out
                imgEl.classList.add("fading");
                titleEl.style.opacity = "0";
                descEl.style.opacity = "0";

                setTimeout(function() {
                    if (img) {
                        imgEl.src = img;
                    }
                    if (title) {
                        titleEl.textContent = title;
                    }
                    if (desc) {
                        descEl.textContent = desc;
                    }
                    if (tag) {
                        tagEl.textContent = tag;
                    }
                    if (cta) {
                        ctaEl.href = cta;
                    }

                    imgEl.classList.remove("fading");
                    titleEl.style.opacity = "1";
                    descEl.style.opacity = "1";
                }, 200);
            }

            /* ─── CATEGORY HOVER → update sidebar panel + preview ─── */
            document.querySelectorAll(".mm-cat").forEach(function(cat) {
                cat.addEventListener("mouseenter", function() {
                    const panelId = this.dataset.panel;
                    const mega = this.closest(".mega-menu");

                    // active category
                    mega
                        .querySelectorAll(".mm-cat")
                        .forEach((c) => c.classList.remove("active"));
                    this.classList.add("active");

                    // show panel
                    mega
                        .querySelectorAll(".mm-panel")
                        .forEach((p) => p.classList.remove("active"));
                    const panel = mega.querySelector("#" + panelId);
                    if (panel) panel.classList.add("active");

                    // update preview with category-level data
                    updatePreview(
                        mega.id,
                        this.dataset.img,
                        this.dataset.title,
                        this.dataset.desc,
                        this.dataset.tag,
                        this.dataset.cta,
                    );
                });
            });

            /* ─── ITEM HOVER → update preview with item-level data ─── */
            document.querySelectorAll(".mm-item").forEach(function(item) {
                item.addEventListener("mouseenter", function() {
                    const mega = this.closest(".mega-menu");
                    if (!mega) return;
                    updatePreview(
                        mega.id,
                        this.dataset.previewImg,
                        this.dataset.previewTitle,
                        this.dataset.previewDesc,
                        null, // keep tag
                        null, // keep cta
                    );
                });
            });

            /* ─── NAVBAR TOGGLER ─── */
            const toggler = document.getElementById("manualToggler");
            const collapse = document.getElementById("navbarSupportedContent");
            if (toggler && collapse) {
                const bs = new bootstrap.Collapse(collapse, {
                    toggle: false
                });
                toggler.addEventListener("click", () =>
                    collapse.classList.contains("show") ? bs.hide() : bs.show(),
                );
            }

            /* ─── SCROLL HIDE ─── */
            const header = document.querySelector(".smart-header");
            let last = 0;
            window.addEventListener(
                "scroll",
                function() {
                    const st = window.pageYOffset;
                    if (st > last && st > 80) header.classList.add("hide");
                    else header.classList.remove("hide");
                    last = st <= 0 ? 0 : st;
                }, {
                    passive: true
                },
            );
        });
    </script>
</body>

</html>


<!-- THREE COLUMN LAYOUTTTTTTTTTTTTT  -->