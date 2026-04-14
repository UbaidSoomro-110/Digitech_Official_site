<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- SEO & Verification -->
    <!-- SEO & Dynamic Meta Tags (FIXED) -->
    <title>@yield('title', 'Digitech Infra | Global IT Infrastructure')</title>

    {{-- This hook will catch everything inside @section('meta_tags') from the details page --}}
    @hasSection('meta_tags')
    @yield('meta_tags')
    @else
    <meta name="description" content="Digitech Infra is a global software, SaaS, cloud and IT infrastructure company.">
    @endif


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
    <link rel="stylesheet" href="https://digitechinfra.com/public/css/style.css">

    <!-- Critical JS (Head) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <style>
        .megaImg {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 10px;
            transition: 0.3s;
        }
    </style>
</head>

<body id="B-set">

    <div class="wrapper text-center text-md-start">
        <!-- ==================== MAIN NAVBAR ==================== -->
        <div class="smart-header">
            <div class="container pt-2 pb-2">
                <nav class="navbar navbar-expand-lg">
                    <div class="container-fluid">
                        <a href="{{ url('/') }}">
                            <img src="{{ asset('img/digitech-infra.png') }}" class="img-fluid" width="220"
                                alt="Digitech Infra Logo">
                        </a>

                        <button class="navbar-toggler" type="button" id="manualToggler">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav m-auto">
                                <li class="nav-item">
                                    <a class="nav-link nav-btn nav-link-menu" href="{{ url('about') }}">About</a>
                                </li>

                                <!-- Services Mega Menu -->
                                <li class="nav-item dropdown mega-dropdown">
                                    <a class="nav-link nav-btn nav-link-menu" href="https://www.digitechinfra.com/services"
                                        >
                                        Services <i class="fa fa-angle-down service-icon" data-bs-toggle="dropdown"></i>
                                    </a>
                                    <div class="dropdown-menu mega-menu p-4">
                                        <div class="row g-4">
                                            <div class="col-lg-3">
                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ route('mobile-app') }}"
                                                        data-title="Mobile App Development"
                                                        data-desc="Custom mobile applications for iOS and Android."
                                                        data-img="{{ asset('img/mobile-app-development.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/mobile_mega_icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 12%" />
                                                        Mobile App Development</a></div>
                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ route('oracle') }}" data-title="Oracle Database"
                                                        data-desc="Enterprise-grade database solutions."
                                                        data-img="{{ asset('img/oracle-database.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/oracle-mega-icon.png"
                                                            alt="" class="img-fluid text-white"
                                                            style="width: 12%" />Oracle Database</a></div>
                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ route('social-media-marketing') }}"
                                                        data-title="Media Marketing"
                                                        data-desc="Boost your brand presence on social platforms."
                                                        data-img="{{ asset('img/social-med-marke.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/social-mega-icon.png"
                                                            alt="" class="img-fluid text-white"
                                                            style="width: 12%" />Social Media Marketing</a></div>
                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ url('Detail/virtual-private-network') }}"
                                                        data-title="VPN Services"
                                                        data-desc="Secure private network and data protection."
                                                        data-img="{{ asset('img/virtual-private-network.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/vpn-mega-icon.png"
                                                            alt="" class="img-fluid text-white"
                                                            style="width: 12%" />Virtual Private Network</a></div>
                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ url('Detail/virtual-phone-number') }}"
                                                        data-title="Virtual Number"
                                                        data-desc="Cloud-based business phone numbers."
                                                        data-img="{{ asset('img/virtual-phone-number.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/virtual-phone-mega-icon.png"
                                                            alt="" class="img-fluid text-white"
                                                            style="width: 12%" />Virtual Phone Number</a></div>

                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ url('Detail/infrastructure-service') }}"
                                                        data-title="Infrastructure Service"
                                                        data-desc="IT infrastructure management and networking."
                                                        data-img="{{ asset('img/infrastructure-service.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/infrastructure-mega-icon.png"
                                                            alt="" class="img-fluid text-white"
                                                            style="width: 12%" /> Infrastructure Service</a></div>

                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ route('devops') }}" data-title="DevOps Services"
                                                        data-desc="Automation and cloud deployment solutions."
                                                        data-img="{{ asset('img/devops-services.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/devops-mega-icon.png"
                                                            alt="" class="img-fluid text-white"
                                                            style="width: 12%" /> DevOps Services</a></div>
                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="javascript:void(0)" data-title="Email Marketing"
                                                        data-desc="Targeted lead generation campaigns."
                                                        data-img="{{ asset('img/email-marketing.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/email-marketing-mega-icon.png"
                                                            alt="" class="img-fluid text-white"
                                                            style="width: 12%" /> Email Marketing</a></div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ route('web-development') }}"
                                                        data-title="Web Development"
                                                        data-desc="Modern and SEO optimized websites."
                                                        data-img="{{ asset('img/web-development.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/web-development-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 12%" /> Web
                                                        Development</a></div>

                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ route('custom-software-development') }}"
                                                        data-title="Software Development"
                                                        data-desc="Custom software tailored to your business."
                                                        data-img="{{ asset('img/software-development.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/software-development-mega-icon.png"
                                                            alt="" class="img-fluid text-white"
                                                            style="width: 12%" /> Software Development</a></div>
                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ url('Detail/database-technology-services') }}"
                                                        data-title="Database Services"
                                                        data-desc="Professional database management."
                                                        data-img="{{ asset('img/database-technology.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/database-mega-icon.png"
                                                            alt="" class="img-fluid text-white"
                                                            style="width: 12%" /> Database Technology Services</a></div>

                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ url('Detail/virtual-private-server') }}"
                                                        data-title="VPS Hosting"
                                                        data-desc="High performance virtual servers."
                                                        data-img="{{ asset('img/virtual-private-server.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/vps-mega-icon.png"
                                                            alt="" class="img-fluid text-white"
                                                            style="width: 12%" /> Virtual Private Server</a></div>

                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ url('Detail/search-engine-optimization') }}"
                                                        data-title="SEO Services"
                                                        data-desc="Rank higher on search engines."
                                                        data-img="{{ asset('img/seo.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/seo-mega-icon.png"
                                                            alt="" class="img-fluid text-white"
                                                            style="width: 12%" /> Search Engine Optimization</a></div>

                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ route('cloud-service') }}" data-title="Cloud Solutions"
                                                        data-desc="Scalable cloud infrastructure."
                                                        data-img="{{ asset('img/cloud-solution.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/cloud-solution-mega-icon.png"
                                                            alt="" class="img-fluid text-white"
                                                            style="width: 12%" /> Cloud Solutions</a></div>

                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ route('middleware') }}" data-title="Middleware"
                                                        data-desc="System integration and APIs."
                                                        data-img="{{ asset('img/middleware.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/middleware-mega-icon.png"
                                                            alt="" class="img-fluid text-white"
                                                            style="width: 12%" /> Middleware</a></div>

                                            </div>
                                            <div class="col-lg-3">
                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ route('digital-marketing') }}"
                                                        data-title="Digital Marketing"
                                                        data-desc="Full scale online marketing."
                                                        data-img="{{ asset('img/software-dev.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/digital-marketing-mega-icon.png"
                                                            alt="" class="img-fluid text-white"
                                                            style="width: 12%" /> Digital Marketing</a></div>

                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ route('logo-designing') }}" data-title="Logo Designing"
                                                        data-desc="Professional branding designs."
                                                        data-img="{{ asset('img/logo-design.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/logo-designing-mega-icon.png"
                                                            alt="" class="img-fluid text-white"
                                                            style="width: 12%" /> Logo Designing</a></div>

                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ url('Detail/business-intelligence-and-data-management') }}"
                                                        data-title="Business Intelligence"
                                                        data-desc="Data analytics and reporting."
                                                        data-img="{{ asset('img/business-intelIigence.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/bussiness-intellegence-mega-icon.png"
                                                            alt="" class="img-fluid text-white"
                                                            style="width: 12%" /> Business Intelligence & Data</a></div>

                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ url('Detail/voice-over-internet-protocol') }}"
                                                        data-title="VoIP Services"
                                                        data-desc="Internet calling solutions."
                                                        data-img="{{ asset('img/voice-over-ip.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/voice-over-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 12%" />
                                                        Voice over IP</a></div>

                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ url('Detail/business-advisory-and-consultancy') }}"
                                                        data-title="Business Consulting"
                                                        data-desc="Professional IT consultancy."
                                                        data-img="{{ asset('img/business-advisory-&-consultancy-center.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/business-advisory-mega-icon.png"
                                                            alt="" class="img-fluid text-white"
                                                            style="width: 12%" /> Business Advisory</a></div>

                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ route('managed-hosting') }}"
                                                        data-title="Managed Hosting"
                                                        data-desc="Secure managed server hosting."
                                                        data-img="{{ asset('img/managed-hosting.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/managed-hosting-mega-icon.png"
                                                            alt="" class="img-fluid text-white"
                                                            style="width: 12%" /> Managed Hosting</a></div>

                                                <div class="mega-item"><a class="nav-link nav-btn mega-link"
                                                        href="{{ url('Detail/security-solutions') }}"
                                                        data-title="Security Solutions"
                                                        data-desc="Cyber security protection."
                                                        data-img="{{ asset('img/security-solution.webp') }}">
                                                        <img src="https://www.digitechinfra.com/public/img/security-solution-mega-icon.png"
                                                            alt="" class="img-fluid text-white"
                                                            style="width: 12%" /> Security Solutions</a></div>

                                            </div>
                                            <div class="col-lg-3">
                                                <div class="mega-card p-3">
                                                    <h5 class="megaTitle">Driving Business Success</h5>
                                                    <p class="megaDesc">From cloud solutions to custom software – we
                                                        build future-ready systems.</p>
                                                    <img class="megaImg img-fluid rounded"
                                                        src="{{ asset('img/service-megamenu-img.webp') }}"
                                                        onerror="this.src='https://placehold.co/600x400?text=Services'"
                                                        alt="Services Preview">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>

                                <!-- Products Mega Menu -->
                                <li class="nav-item dropdown mega-dropdown">
                                    <a class="nav-link nav-btn nav-link-menu" href="{{ route('products') }}">
                                        Products
                                        <i class="fa fa-angle-down service-icon" data-bs-toggle="dropdown" style="cursor:pointer; padding: 4px 6px;"></i>
                                    </a>
                                    <!-- MEGAMENU STR  -->

                                    <!-- MEGAMENU START -->
                                    <div class="dropdown-menu mega-menu p-4">

                                        <div class="row g-4">

                                            <!-- COLUMN 1 -->
                                            <div class="col-lg-4">

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://pos.cybersecure11.com/login" target="_blank"
                                                        data-title="POS"
                                                        data-desc="Efficiently manage sales, stock, and billing for retail businesses."
                                                        data-img="https://dipl.bhopalidelights.com/public/img/restaurant-manag-system.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/inventory-managment-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;">
                                                        Inventory Management / POS
                                                    </a>
                                                </div>

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://hmis.digitechinfra.com/site/login" target="_blank"
                                                        data-title="HMS"
                                                        data-desc="Streamline hospital operations and patient care with smart software."
                                                        data-img="https://dipl.bhopalidelights.com/public/img/hospital-managment-system.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/hospital-managment-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;">
                                                        Hospital Management System
                                                    </a>
                                                </div>

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://lms.digitechinfra.com/admin/login" target="_blank"
                                                        data-title="LMS"
                                                        data-desc="Smart digital platform for managing courses, students, and learning."
                                                        data-img="https://dipl.bhopalidelights.com/public/img/learning-managment-system.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/learning-managment-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;">
                                                        Learning Management System
                                                    </a>
                                                </div>

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://hrms.digitechinfra.com/admin" target="_blank"
                                                        data-title="HRMS"
                                                        data-desc="Centralized HR system for payroll, attendance, and employee management."
                                                        data-img="https://dipl.bhopalidelights.com/public/img/human-resource-managment-system.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/hr--managment-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;">
                                                        Human Resource Management System

                                                    </a>
                                                </div>

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://rms.digitechinfra.com/admin/login" target="_blank"
                                                        data-title="RMS"
                                                        data-desc="Efficient restaurant operations control, orders, and billing system."
                                                        data-img="https://dipl.bhopalidelights.com/public/img/inventory-managment.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/restaurant-managment-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;">
                                                        Restaurant Management System
                                                    </a>
                                                </div>

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://fms.cybersecure11.com/login" target="_blank"
                                                        data-title="FMS"
                                                        data-desc="Optimize fleet performance digitally for vehicles and drivers."
                                                        data-img="https://dipl.bhopalidelights.com/public/img//fleet-manag-system.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/fleet-management-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;">
                                                        Fleet Management System
                                                    </a>
                                                </div>

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://pms.cybersecure11.com/" target="_blank"
                                                        data-title="PMS"
                                                        data-desc="Simplify property operations, tenants, and lease management easily."
                                                        data-img="https://dipl.bhopalidelights.com/public/img/property-management-system.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/property-managment-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;">
                                                        Property Management System
                                                    </a>
                                                </div>

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://ecommerce.cybersecure11.com/" target="_blank"
                                                        data-title="E-commerce System"
                                                        data-desc="Complete digital selling platform with payment integration and inventory."
                                                        data-img="https://dipl.bhopalidelights.com/public/img/hosted-exchange.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/eccomerce-system-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;">
                                                        E-commerce System
                                                    </a>
                                                </div>

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://sms.cybersecure11.com/site/login" target="_blank"
                                                        data-title="SMS"
                                                        data-desc="Manage students, teachers, exams, and academic operations effectively."
                                                        data-img="https://dipl.bhopalidelights.com/public/img/enterprise-resource-planning-erp.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/learning-managment-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;">
                                                        School Management System
                                                    </a>
                                                </div>

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://hms.cybersecure11.com/" target="_blank"
                                                        data-title="HMS"
                                                        data-desc="Smart hotel system for reservations, billing, and operations."
                                                        data-img="https://dipl.bhopalidelights.com/public/img/hotel-manag-system.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/hotel-managment-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;">
                                                        Hotel Management System
                                                    </a>
                                                </div>

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://www.cloudhostshop.com/dedicated_hosting"
                                                        target="_blank" data-title="Hosted Exchange"
                                                        data-desc="Hosted Exchange – smart cloud communication for business."
                                                        data-img="https://dipl.bhopalidelights.com/public/img//e-commerce-system.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/hosted-exchange.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;">
                                                        Hosted Exchange
                                                    </a>
                                                </div>


                                            </div>

                                            <!-- COLUMN 2 -->
                                            <div class="col-lg-4">

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://ams.cybersecure11.com/" target="_blank"
                                                        data-title="AMS"
                                                        data-desc="Track, manage, and maintain business assets efficiently."
                                                        data-img="https://dipl.bhopalidelights.com/public/img/asset-managment-system.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/assets-managment-maga-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;">
                                                        Asset Management System
                                                    </a>
                                                </div>

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://lms.cybersecure11.com/login" target="_blank"
                                                        data-title="LMS"
                                                        data-desc="Streamline logistics operations, shipments, and tracking digitally."
                                                        data-img="https://dipl.bhopalidelights.com/public/img/logistic-manag-system.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/logistic-managment-maga-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;">
                                                        Logistics Management System
                                                    </a>
                                                </div>

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://aspire.cybersecure11.com/admin/login"
                                                        target="_blank" data-title="Whats API"
                                                        data-desc="Automate customer support and communication via AI chatbot."
                                                        data-img="https://dipl.bhopalidelights.com/public/img/ai-based-chatboot.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/whatsapp-chatbot-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;">
                                                        AI-Based WhatsApp Chatbot (WhatsApp API)
                                                    </a>
                                                </div>

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://jsbot.cybersecure11.com/" target="_blank"
                                                        data-title="Dynamic Whats Chatbot"
                                                        data-desc="Interactive What's app chatbot platform for real-time customer engagement."
                                                        data-img="https://dipl.bhopalidelights.com/public/img/dynamic-whats-app-chatbot.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/dynamic-chatbot-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;">
                                                        Dynamic WhatsApp Chatbot (Meta)
                                                    </a>

                                                </div>

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://fbr.cybersecure11.com/login" target="_blank"
                                                        data-title="FBR Digital Invoicing System"
                                                        data-desc="Simplify tax invoicing and compliance digitally for businesses."
                                                        data-img="https://dipl.bhopalidelights.com/public/img/fbr-digital-invoicing.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/digital-invoicing-managment-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;"> FBR
                                                        Digital Invoicing System
                                                    </a>
                                                </div>

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://erp.cybersecure11.com/admin/authentication"
                                                        target="_blank" data-title="ERP"
                                                        data-desc="Complete enterprise resource planning solution for business automation."
                                                        data-img="https://dipl.bhopalidelights.com/public/img/school-manag-system.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/erp-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;"> ERP
                                                    </a>
                                                </div>

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://billing.cybersecure11.com/admin/staff/login"
                                                        target="_blank" data-title="Invoicing & Billing System"
                                                        data-desc="Generate invoices, manage billing, and track payments efficiently."
                                                        data-img="https://dipl.bhopalidelights.com/public/img/invoicing-and-billing-system.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/digital-invoicing-and-billing-system-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;">
                                                        Invoicing & Billing System
                                                    </a>
                                                </div>

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://cms.cybersecure11.com/admin/login" target="_blank"
                                                        data-title="CMS"
                                                        data-desc="Manage campus operations, students, faculty, and administration easily."
                                                        data-img="https://dipl.bhopalidelights.com/public/img/campus-manag-system.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/campus-managment-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;">
                                                        Campus Management System
                                                    </a>
                                                </div>
                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://pm.cybersecure11.com/login" target="_blank"
                                                        data-title="PMS"
                                                        data-desc="Plan, track, and manage projects efficiently across teams."
                                                        data-img="https://dipl.bhopalidelights.com/public/img/project-managment-system.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/project-managment-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;">
                                                        Project Management System
                                                    </a>
                                                </div>

                                                <div class="mega-item">
                                                    <a class="nav-link nav-btn mega-link"
                                                        href="https://dipl.bhopalidelights.com/product/qr-code"
                                                        target="_blank" data-title="QR Code"
                                                        data-desc="Easy QR Codes for instant access to your services and offers."
                                                        data-img="https://dipl.bhopalidelights.com/public/img/qr-code-scanning.webp">
                                                        <img src="https://www.digitechinfra.com/public/img/qr-code-mega-icon.png"
                                                            alt="" class="img-fluid text-white" style="width: 10%;"> QR
                                                        Code
                                                    </a>
                                                </div>
                                            </div>

                                            <!-- COLUMN 3 (PREVIEW CARD) -->
                                            <div class="col-lg-4">

                                                <div class="mega-card p-3">

                                                    <h5 class="megaTitle">
                                                        Integrated Software Solutions
                                                    </h5>

                                                    <p class="megaDesc">
                                                        From ERP to POS – everything your business needs in one smart
                                                        ecosystem.
                                                    </p>

                                                    <img class="megaImg"
                                                        src="https://dipl.bhopalidelights.com/public/img/software-product-development.jpg"
                                                        class="img-fluid rounded" alt="">

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </li>


                                <li class="nav-item dropdown">
                                    <a class="nav-link nav-btn nav-link-menu" href="{{ route('training') }}"
                                        data-bs-toggle="dropdown">
                                        Training <i class="fa fa-angle-down service-icon"></i>
                                    </a>
                                    <ul class="dropdown-menu border-0 shadow-sm">
                                        <li><a class="dropdown-item" href="{{ route('corporate_training') }}">Corporate
                                                Training</a></li>
                                        <li><a class="dropdown-item" href="{{ route('it_training') }}">Technical
                                                Training</a></li>
                                    </ul>
                                </li>

                                <li class="nav-item"><a class="nav-link nav-btn nav-link-menu"
                                        href="{{ url('contact') }}">Contact</a></li>
                                <li class="nav-item"><a class="nav-link nav-btn nav-link-menu"
                                        href="{{ url('blog') }}">Blogs</a></li>
                            </ul>

                            <div class="col-auto d-flex align-items-center gap-3 responsive-nav">
                                <a class="nav-link nav-btn text-decoration-underline"
                                    href="https://billing.digitechinfra.com/login" target="_blank">Login</a>
                                <a href="{{ route('contact') }}" class="btn-orang-bg text-decoration-none">Contact Us</a>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>

    <!-- SEO Structured Data -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@graph": [{
                "@type": "Organization",
                "@id": "https://www.digitechinfra.com/#organization",
                "name": "Digitech Infra",
                "url": "https://www.digitechinfra.com/",
                "logo": "https://www.digitechinfra.com/assets/images/logo.png",
                "description": "Digitech Infra is a global software, SaaS, cloud and IT infrastructure company delivering secure solutions worldwide.",
                "email": "info@digitechinfra.com",
                "contactPoint": [{
                        "@type": "ContactPoint",
                        "telephone": "+1-443-776-4789",
                        "contactType": "customer support",
                        "areaServed": ["US", "EU"]
                    },
                    {
                        "@type": "ContactPoint",
                        "telephone": "+92-317-6688855",
                        "contactType": "customer support",
                        "areaServed": "PK"
                    }
                ]
            }]
        }
    </script>

    <!-- Footer Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
    <script
        src="https://cdn.jsdelivr.net/npm/@splidejs/splide-extension-auto-scroll@0.5.3/dist/js/splide-extension-auto-scroll.min.js">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // --- MEGA MENU DYNAMIC UPDATE (FIXES UNDEFINED) ---
            const megaLinks = document.querySelectorAll('.mega-link');
            megaLinks.forEach(link => {
                link.addEventListener('mouseenter', function() {
                    const title = this.getAttribute('data-title');
                    const desc = this.getAttribute('data-desc');
                    const img = this.getAttribute('data-img');

                    const parentMenu = this.closest('.mega-menu');
                    const cardTitle = parentMenu.querySelector('.megaTitle');
                    const cardDesc = parentMenu.querySelector('.megaDesc');
                    const cardImg = parentMenu.querySelector('.megaImg');

                    if (title) cardTitle.innerText = title;
                    if (desc) cardDesc.innerText = desc;
                    if (img) cardImg.src = img;
                });
            });

            const header = document.querySelector('.smart-header');
            const navbarCollapseEl = document.getElementById('navbarSupportedContent');
            const togglerBtn = document.getElementById('manualToggler');
            const bsCollapse = new bootstrap.Collapse(navbarCollapseEl, {
                toggle: false
            });
            let lastScrollTop = 0;

            function closeMenu() {
                bsCollapse.hide();
                togglerBtn.classList.remove('active');
            }

            // Header Scroll Logic
            window.addEventListener('scroll', function() {
                let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                if (navbarCollapseEl.classList.contains('show')) {
                    header.classList.remove('hide');
                    return;
                }
                if (scrollTop > lastScrollTop && scrollTop > 100) {
                    header.classList.add('hide');
                } else {
                    header.classList.remove('hide');
                }
                lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
            }, {
                passive: true
            });

            // Toggler Logic
            togglerBtn.addEventListener('click', function(e) {
                e.preventDefault();
                if (navbarCollapseEl.classList.contains('show')) {
                    closeMenu();
                } else {
                    bsCollapse.show();
                    togglerBtn.classList.add('active');
                }
            });

            // Mobile Dropdown Logic
            const dropdownLinks = document.querySelectorAll('.nav-item.dropdown > a[data-bs-toggle="dropdown"]');
            dropdownLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (window.innerWidth < 992) {
                        e.preventDefault();
                        const menu = this.nextElementSibling;
                        const isOpened = menu.classList.contains('show');
                        document.querySelectorAll('.dropdown-menu.show').forEach(openMenu => {
                            if (openMenu !== menu) openMenu.classList.remove('show');
                        });
                        menu.classList.toggle('show', !isOpened);
                    }
                });
            });

            // Close on outside click
            document.addEventListener('click', function(e) {
                if (window.innerWidth < 992 && !header.contains(e.target) && navbarCollapseEl.classList
                    .contains('show')) {
                    closeMenu();
                }
            });
        });
    </script>
</body>

</html>