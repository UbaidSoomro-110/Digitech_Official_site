@include('header')



<!-- banner start -->
<div class="wrapper">

    <div class="container-fluid ban-back">
        <div class="row R-back">
            <p class="pro-H">Web Development</p>
            <p class="pro-crumb">
                <a class="heading-tags" href="{{ route('home') }}">Home </a>
                <i class="fa-solid fa-angles-right" style="color: #66CCFF;"></i>


                <a class="heading-tags" href="{{ route('web-development') }}"> Web Development</a>
            </p>
        </div>
    </div>
    <!-- banner end -->

    <!-- HERO SECTION START -->
    <!-- Load Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;800&display=swap" rel="stylesheet">

    <style>
        .exact-hero-section {
            background-color: #ffffff;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            padding: 80px 0;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .exact-container {
            display: flex;
            width: 100%;
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 70px;
            align-items: center;
            gap: 40px;
        }

        /* Left Side - Text Content */
        .exact-text-box {
            flex: 0 0 42%;
            /* Matches the image proportions */
            max-width: 520px;
        }

        .exact-heading {
            color: #2c3891;
            font-weight: 800;
            font-size: 30px !important;
            /* Large and impactful */
            line-height: 1.15;
            margin-bottom: 24px;
            letter-spacing: -0.5px;
        }

        .exact-subheading {
            color: #000000;
            font-weight: 700;
            font-size: 16px;
            line-height: 1.4;
            margin-bottom: 20px;
        }

        .exact-description {
            color: #333333;
            font-size: 14.5px;
            line-height: 1.65;
            text-align: left;
            margin: 0;
            opacity: 0.9;
        }

        /* Right Side - Illustration */
        .exact-image-box {
            flex: 0 0 58%;
            display: flex;
            justify-content: flex-end;
        }

        .exact-illustration {
            width: 110%;
            /* Slight overflow to match the 'fullness' of the image */
            height: auto;
            max-width: 850px;
            display: block;
        }

        /* Mobile Responsiveness */
        @media (max-width: 992px) {
            .exact-container {
                flex-direction: column;
                padding: 40px 20px;
                text-align: center;
            }

            .exact-text-box,
            .exact-image-box {
                flex: 0 0 100%;
                max-width: 100%;
            }

            .exact-heading {
                font-size: 32px;
            }

            .exact-description {
                text-align: center;
            }

            .exact-illustration {
                width: 100%;
                margin-top: 30px;
            }
        }
    </style>

    <section class="exact-hero-section">
        <div class="exact-container">

            <!-- TEXT SIDE -->
            <div class="exact-text-box">
                <h1 class="exact-heading">
                    Elevate Your Online Presence with Compelling Web Development
                </h1>

                <h2 class="exact-subheading">
                    Transforming your vision into a captivating online reality
                </h2>

                <p class="exact-description">
                    At Digitech Infra, we craft immersive digital experiences that captivate audiences and drive
                    business growth. In today’s competitive landscape, a compelling online presence isn’t just an
                    advantage—it’s essential. We go beyond ordinary websites to deliver strategic platforms tailored to
                    showcase your brand and achieve your goals.
                </p>
            </div>

            <!-- ILLUSTRATION SIDE -->
            <div class="exact-image-box">
                <img src="{{ asset('img/web_development.png') }}" alt="Web Development Illustration"
                    class="exact-illustration">
            </div>

        </div>
    </section>
    <!-- HERO SECTION END -->

    {{-- Beyond Section Style --}}
    <style>
        .perform-section {
            background-color: #EBF3FC !important;
            /* Exact light blue background from image */
            padding: 80px 0 !important;
            font-family: 'Inter', sans-serif !important;
            width: 100% !important;
        }

        .perform-container {
            max-width: 1150px !important;
            margin: 0 auto !important;
            padding: 0 20px !important;
        }

        /* Top Header Styling */
        .perform-header {
            text-align: center !important;
            margin-bottom: 50px !important;
        }

        .perform-main-title {
            color: #2c3891 !important;
            font-weight: 800 !important;
            font-size: 32px !important;
            margin-bottom: 12px !important;
            letter-spacing: -0.5px !important;
        }

        .perform-sub-title {
            color: #000000 !important;
            font-weight: 700 !important;
            font-size: 16px !important;
            margin-bottom: 8px !important;
        }

        .perform-intro-text {
            color: #333333 !important;
            font-size: 14px !important;
            margin: 0 !important;
        }

        /* Grid and Card Styling */
        .perform-grid {
            display: grid !important;
            grid-template-columns: repeat(4, 1fr) !important;
            gap: 20px !important;
        }

        .perform-card {
            background: #ffffff !important;
            border-radius: 18px !important;
            /* Matches rounded look */
            padding: 30px 25px !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04) !important;
            /* Subtle shadow */
            display: flex !important;
            flex-direction: column !important;
            height: auto !important;
            /* Decreased height as requested */
            transition: transform 0.3s ease !important;
        }

        /* Image container for perfect centering and uniform size */
        .perform-image-wrapper {
            width: 100% !important;
            height: 140px !important;
            /* Fixed height for all images */
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            margin-bottom: 20px !important;
        }

        .perform-image-wrapper img {
            max-width: 100% !important;
            max-height: 130% !important;
            object-fit: contain !important;
        }

        /* Left-aligned text inside cards */
        .perform-card-title {
            color: #000000 !important;
            font-weight: 700 !important;
            font-size: 18px !important;
            margin-bottom: 10px !important;
            text-align: left !important;
        }

        .perform-card-desc {
            color: #333333 !important;
            font-size: 13px !important;
            line-height: 1.5 !important;
            text-align: left !important;
            margin: 0 !important;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .perform-grid {
                grid-template-columns: repeat(2, 1fr) !important;
            }
        }

        @media (max-width: 600px) {
            .perform-grid {
                grid-template-columns: 1fr !important;
            }

            .perform-main-title {
                font-size: 26px !important;
            }
        }
    </style>
    <!-- Beyond Aesthetics: Building Websites That Perform Section str  -->
    <section class="perform-section">
        <div class="perform-container">

            <!-- Header Text Block -->
            <div class="perform-header">
                <h2 class="perform-main-title">Beyond Aesthetics: Building Websites That Perform</h2>
                <h3 class="perform-sub-title">Blending Design & Functionality for Exceptional Results</h3>
                <p class="perform-intro-text">A website must do more than look good—it should perform. Our designs focus
                    on:</p>
            </div>

            <!-- Four Card Grid -->
            <div class="perform-grid">

                <!-- Card 1 -->
                <div class="perform-card">
                    <div class="perform-image-wrapper">
                        <img src="{{ asset('img/Business-Oriented.png') }}" alt="Business Oriented">
                    </div>
                    <h4 class="perform-card-title">Business-Oriented</h4>
                    <p class="perform-card-desc">Tailored to your goals and target audience</p>
                </div>

                <!-- Card 2 -->
                <div class="perform-card">
                    <div class="perform-image-wrapper">
                        <img src="{{ asset('img/Customer-Centric.png') }}" alt="Customer Centric">
                    </div>
                    <h4 class="perform-card-title">Customer-Centric</h4>
                    <p class="perform-card-desc">Intuitive, user-friendly, and engaging</p>
                </div>

                <!-- Card 3 -->
                <div class="perform-card">
                    <div class="perform-image-wrapper">
                        <img src="{{ asset('img/technically-robust.webp') }}" alt="Technically Robust">
                    </div>
                    <h4 class="perform-card-title">Technically Robust</h4>
                    <p class="perform-card-desc">W3C-validated, fast, and cross-browser compatible</p>
                </div>

                <!-- Card 4 -->
                <div class="perform-card">
                    <div class="perform-image-wrapper">
                        <img src="{{ asset('img/Highly Usable.png') }}" alt="Highly Usable">
                    </div>
                    <h4 class="perform-card-title">Highly Usable</h4>
                    <p class="perform-card-desc">Clear navigation and accessible content for effortless interaction</p>
                </div>

            </div>
        </div>
    </section>
    <!-- Beyond Aesthetics: Building Websites That Perform Section end  -->

    <!-- The Power of Expertise Section str-->
    <section>
        <div class="container py-5 my-5">
            <div class="row d-flex align-items-center">
                <!-- Left Section (Text) -->
                <div class="col-lg-5 col-md-12  ">
                    <div class="alingment-div">
                        <h2 class="lh-sm heading" style="color: #2B3690;">
                            The Power of Expertise
                        </h2>
                        <h2 class="lh-base fw-bold py-2 sub-head">
                            Meet the Team that Makes It Happen
                        </h2>
                        <p class="lh-base para mb-4 pe-lg-4">
                            Our expert web designers and developers craft visually striking, technically sound websites
                            optimized for success. At Digitech Infra, we focus on exceeding expectations, building
                            lasting partnerships, and delivering results that truly make a difference.
                        </p>
                    </div>
                </div>
                <!-- Right Section (Image) -->
                <div class="col-lg-7 col-md-12 text-center">
                    <img src="{{ asset('img/the_power_of_experience.png') }}" alt="" class="img-fluid">
                </div>
            </div>
        </div>
    </section>
    <!-- The Power of Expertise Section end  -->

    <!-- Custom Web Development to Unlock Limitless Business Potential Section Str  -->
    <section>
        <div class="container-fluid py-5">
            <div class="container mt-5">
                <div class="text-center w-75 m-auto">
                    <h2 class="m-auto lh-sm heading " style="color: #2B3690;">
                        Custom Web Development to Unlock Limitless Business Potential
                    </h2>
                    <h2 class="m-auto lh-base fw-bold py-3 sub-head">
                        Unlock exceptional web development with Digitech Infra’s expert team, specializing in agile
                        project management and seamless delivery. Explore the top web solutions that businesses trust us
                        for.
                    </h2>
                </div>
                <div class="row py-5 ">
                    <div class="col-sm-12 col-md-6 col-lg-3 col-12">
                        <div class="rounded bg-white px-3 py-4 pb-5 my-3 aling-div icon-img shadow small-card my-card">
                            <img src="{{ asset('img/website.png') }}" alt="" class="img-fluid ">
                            <h2 class="m-auto lh-base fw-bold py-3 sub-head">
                                Website
                            </h2>
                            <p class="m-auto lh-sm para pb-lg-2 pb-md-0 pb-sm-0">
                                Create dynamic websites with responsive design and scalable architectures. Offer easy
                                navigation with zero latency and generate leads.
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-3 col-12">
                        <div class="rounded bg-white px-3 py-4 pb-5 my-3 aling-div icon-img shadow small-card my-card">
                            <img src="{{ asset('img/Content Management System.png') }}" alt=""
                                class="img-fluid icon-img shadow">
                            <h2 class="m-auto lh-base fw-bold py-3 sub-head">
                                Content Management System
                            </h2>
                            <p class="m-auto lh-sm para pb-lg-4 pb-md-0 pb-sm-0">
                                Custom, headless CMS for automated content staging and accelerated time-to-market using
                                intuitive workflows and personalized templates.
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-3 col-12">
                        <div
                            class="rounded bg-white px-3 py-4 pb-md-5 pb-lg-4 my-3 aling-div icon-img shadow small-card my-card">
                            <img src="{{ asset('img/E-Commerce.png') }}" alt="" class="img-fluid ">
                            <h2 class="m-auto lh-base fw-bold py-3 sub-head">
                                E-Commerce
                            </h2>
                            <p class="m-auto lh-sm para padding-text">
                                Build mobile-first, secure e-commerce platforms with user-focused features. Optimize for
                                SERPs, reach customers easily, and scale.
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-3 col-12">
                        <div class="rounded bg-white px-3 py-4 pb-5 my-3 icon-img shadow small-card my-card">
                            <img src="{{ asset('img/Web Applications.png') }}" alt="" class="img-fluid ">
                            <h2 class="m-auto lh-base fw-bold py-3 sub-head">
                                Web Applications
                            </h2>
                            <p class="m-auto lh-sm para">
                                Progressive web apps for mobile-like experiences. Compatible, interactive products that
                                keep dwell metrics above par across devices.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Custom Web Development to Unlock Limitless Business Potential Section End  -->

    <!-- CMS Platform Tailored For Client Needs Section Str  -->
    <section>
        <div class="container">
            <div class="text-center w-75 m-auto">
                <h2 class="m-auto lh-sm heading " style="color: #2B3690;">
                    CMS Platform Tailored For Client Needs
                </h2>
                <h2 class="m-auto lh-base fw-bold py-3 sub-head">
                    No matter which Content Management System (CMS) your website utilizes, our experts are here to help.
                    We tailor our services to meet your specific needs, ensuring your CMS is optimized for performance,
                    flexibility, and ease of use.
                </h2>
            </div>
            <div class="row py-3 lg-div">
                <div class="col-sm-12 col-md-6 col-lg-4 col-12">
                    <img src="{{ asset('img/card-bggg.png') }}" alt="" style="height: 353px;"
                        class="img-fluid">
                    <div class="p-3 border border-black rounded-3 bg-white mx-2"
                        style="
              margin-top: -288px;
              z-index: 18;
              position: relative;
              width: 293px;">
                        <h2 class="m-auto lh-base fw-bold pb-3 sub-heading">
                            WordPress
                        </h2>
                        <p class="m-auto lh-sm para pb-lg-2 pb-md-0 pb-sm-0 text-start" style="font-size: 14px;">
                            At Digitech, we deliver high-performance, fully customized WordPress websites that align with your brand and business goals. Our experts create seamless, user-friendly experiences designed to drive engagement and conversions. With robust security and ongoing support, we ensure your WordPress site remains optimized, secure, and scalable as your business grows.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-4 col-12 pt-5">
                    <img src="{{ asset('img/bgg-img-Shopify.png') }}" alt=""
                        style="height: 407px; margin-top: 50px;" class="img-fluid">
                    <div class="p-3 border border-black rounded-3 bg-white mx-2"
                        style="
              margin-top: -272px;
              z-index: 18;
              position: relative;
              width: 293px;">
                        <h2 class="m-auto lh-base fw-bold pb-3 sub-heading">
                            Shopify
                        </h2>
                        <p class="m-auto lh-sm para pb-lg-2 pb-md-0 pb-sm-0 text-start" style="font-size: 14px;">
                            Our web design company excels in planning, developing, and scaling Shopify websites to drive
                            growth. From concept to launch, our consultants guide you through every step, while our
                            expert developers and designers transform your vision into a thriving e-store. We turn your
                            ideas into a powerful online presence that fosters growth and success.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-4 col-12 mt-5">
                    <img src="{{ asset('img/bgg-img-Magento.png') }}" alt="" style="height: 353px;"
                        class="img-fluid">
                    <div class="p-3 border border-black rounded-3 bg-white mx-2"
                        style="
              margin-top: -270px;
              z-index: 18;
              position: relative;
              width: 293px;">
                        <h2 class="m-auto lh-base fw-bold pb-3 sub-heading">
                            Magento
                        </h2>
                        <p class="m-auto lh-sm para pb-lg-2 pb-md-0 pb-sm-0 text-start" style="font-size: 14px;">
                            As a top-rated Magento web development and design company, we create premium online stores
                            that attract organic traffic, deliver exceptional user experiences, and significantly boost
                            your revenue. Our expertise ensures your Magento site stands out and performs at its best,
                            driving growth and success for your business.
                        </p>
                    </div>
                </div>
            </div>
            <div class="row my-5 py-5 sm-div">
                <div class="col-sm-12 col-md-6 col-lg-4 col-12 my-5">
                    <img src="{{ asset('img/Group.png') }}" class="img-fluid">
                    <div class="p-3 border border-black rounded-3 bg-white mx-2"
                        style="
              margin-top: -262px;
              z-index: 18;
              position: relative;">
                        <div class="d-flex justify-content-between align-items-center">
                            <h2 class="lh-base fw-bold sub-heading">
                                Wordpress
                            </h2>
                            <img src="{{ asset('img/wordpress.png') }}" alt="" class="img-fluid w-25 mb-2 mb-md-0">
                        </div>

                        <p class="m-auto lh-sm para pb-lg-2 pb-md-0 pb-sm-0 text-start">
                            At Digitech, we deliver high-performance, fully customized WordPress websites that align
                            perfectly with your brand and business goals. Our experts create seamless, user-friendly
                            experiences designed to drive engagement and conversions. With robust security measures and
                            ongoing support, we ensure your WordPress site remains optimized, secure, and scalable as
                            your business grows.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-4 col-12 my-5">
                    <img src="{{ asset('img/Group.png') }}" class="img-fluid">
                    <div class="p-3 border border-black rounded-3 bg-white mx-2"
                        style="
              margin-top: -262px;
              z-index: 18;
              position: relative;">
                        <div class="d-flex justify-content-between align-items-center">
                            <h2 class="lh-base fw-bold sub-heading">
                                Shopify
                            </h2>
                            <img src="{{ asset('img/shopify.png') }}" alt="" class="img-fluid w-25 mb-2 mb-md-0">
                        </div>

                        <p class="m-auto lh-sm para pb-lg-2 pb-md-0 pb-sm-0 text-start">
                            Our web design company excels in planning, developing, and scaling Shopify websites to drive
                            growth. From concept to launch, our consultants guide you through every step, while our
                            expert developers and designers transform your vision into a thriving e-store. We turn your
                            ideas into a powerful online presence that fosters growth and success.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-4 col-12 my-5">
                    <img src="{{ asset('img/Group.png') }}" class="img-fluid">
                    <div class="p-3 border border-black rounded-3 bg-white mx-2"
                        style="
              margin-top: -262px;
              z-index: 18;
              position: relative;">
                        <div class="d-flex justify-content-between align-items-center">
                            <h2 class="lh-base fw-bold sub-heading">
                                Magento
                            </h2>
                            <img src="{{ asset('img/magento.png') }}" alt="" class="img-fluid w-25 mb-2 mb-md-0">
                        </div>

                        <p class="m-auto lh-sm para pb-lg-2 pb-md-0 pb-sm-0 text-start">
                            As a top-rated Magento web development and design company, we create premium online stores
                            that attract organic traffic, deliver exceptional user experiences, and significantly boost
                            your revenue. Our expertise ensures your Magento site stands out and performs at its best,
                            driving growth and success for your business.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CMS Platform Tailored For Client Needs Section End  -->

    <!-- Technologies We Use Section Str  -->
    <section>
        <div class="container py-5">
            <div class="text-center">
                <h2 class="m-auto lh-sm heading pb-5" style="color: #2B3690;">
                    Technologies We Use
                </h2>
            </div>

            <div
                class="row services-2-cards-wrapper row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 row-gap-4 pb-0 pb-lg-5 d-flex justify-content-center">
                <div>
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow my-card">
                        <img src="{{ asset('img/Javascript.png') }}" alt="" class="w-50">
                        <p class="mb-0 text-center">JavaScript</p>
                    </div>
                </div>
                <div>
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow my-card">
                        <img src="{{ asset('img/php...png') }}" alt=""
                            class="img-fluid services-2-icon w-50">
                        <p class="mb-0 text-center">PHP</p>
                    </div>
                </div>
                <div>
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow my-card">
                        <img src="{{ asset('img/box_module.png') }}" alt="" class="w-50">
                        <p class="mb-0 text-center">Laravel</p>
                    </div>
                </div>
                <div>
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow my-card">
                        <img src="{{ asset('img/laravel.png') }}" alt="" class="w-50">
                        <p class="mb-0 text-center">PostgreSQL</p>
                    </div>
                </div>
                <div>
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow my-card">
                        <img src="{{ asset('img/wordpress.png') }}" alt="" class="w-50">
                        <p class="mb-0 text-center">WordPress</p>
                    </div>
                </div>
                <div>
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow my-card">
                        <img src="{{ asset('img/shopify.png') }}" alt="" class="w-50">
                        <p class="mb-0 text-center">Shopify</p>
                    </div>
                </div>
                <div>
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow my-card">
                        <img src="{{ asset('img/triangle.png') }}" alt="" class="w-50">
                        <p class="mb-0 text-center">Three.js</p>
                    </div>
                </div>
                <div>
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow my-card">
                        <img src="{{ asset('img/V.png') }}" alt="" class="w-50">
                        <p class="mb-0 text-center">Vue.js</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Technologies We Use Section end  -->

    <!-- Our Web Development Process Section Str  -->
    <section>
        <div class="container-fluid py-5" style="background-color: #ECEEFC;">
            <div class="container mt-5">
                <div class="text-center">
                    <h2 class="m-auto lh-sm heading " style="color: #2B3690;">
                        Our Web Development Process
                    </h2>
                    <h2 class="m-auto lh-base fw-bold py-3 px-lg-5 sub-head">
                        With over a decade of experience, we follow a clear, efficient, and deadline-driven process.
                        From understanding your needs to delivering a flawless solution, we handle everything. Plus, we
                        ensure smooth operation even after deployment.
                    </h2>
                </div>
                <div class="row py-5 ">
                    <div class="col-sm-12 col-md-6 col-lg-3 col-12">
                        <div class="rounded bg-white px-3 my-4 text-center small-card m-auto">
                            <img src="{{ asset('img/discovery-phase.webp') }}" alt=""
                                class="img-fluid w-25 h-25 img-card mb-3">
                            <h2 class="m-auto lh-base fw-bold pb-3 sub-heading text-center">
                                Discovery Phase
                            </h2>
                            <p class="m-auto lh-sm para pb-lg-2 pb-md-0 pb-sm-0 text-start">
                                Our experts transform your ideas into detailed plans and prototypes. We assemble a
                                skilled team and craft an initial design, setting the foundation for a successful
                                project.
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-3 col-12">
                        <div class="rounded bg-white px-3 my-4 text-center small-card m-auto">
                            <img src="{{ asset('img/development_stage.webp') }}" alt=""
                                class="img-fluid w-25 h-25 img-card mb-3">
                            <h2 class="m-auto lh-base fw-bold pb-3 sub-heading text-center">
                                Development Stage
                            </h2>
                            <p class="m-auto lh-sm para pb-lg-2 pb-md-0 pb-sm-0 text-start">
                                We deliver regular updates using Scrum methodology, with reviews every two weeks. After
                                User Acceptance Testing (UAT), we deploy your solution.
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-3 col-12">
                        <div class="rounded bg-white px-3 my-4  text-center small-card m-auto">
                            <img src="{{ asset('img/support_stage.webp') }}" alt=""
                                class="img-fluid w-25 h-25 img-card mb-3">
                            <h2 class="m-auto lh-base fw-bold pb-3 sub-heading text-center">
                                Support Stage
                            </h2>
                            <p class="m-auto lh-sm para pb-lg-2 pb-md-0 pb-sm-0 text-start">
                                After release, we provide server monitoring, fix bugs, and offer customer support. Any
                                significant issues are swiftly addressed with our contingency plans.
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-3 col-12">
                        <div class="rounded bg-white px-3 my-4  text-center small-card m-auto">
                            <img src="{{ asset('img/next_steps.webp') }}" alt=""
                                class="img-fluid w-25 h-25 img-card mb-3">
                            <h2 class="m-auto lh-base fw-bold pb-3 sub-heading text-center">
                                Next Steps
                            </h2>
                            <p class="m-auto lh-sm para pb-lg-2 pb-md-0 pb-sm-0 text-start">
                                To keep up with evolving customer needs, web apps require regular feature updates. We
                                offer a cost-effective team to handle these updates, with ongoing cooperation discussed
                                post-deployment.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Our Web Development Process Section End  -->

    <!-- Showcase Your Success Section Str  -->
    <section>
        <div class="container-fluid mt-5 py-5">
            <div class="container mt-5">
                <div class="alinggg-div">
                    <h2 class="lh-sm heading" style="color: #2B3690;">
                        Showcase Your Success: Our Featured Web Projects
                    </h2>
                </div>
                <div class="row m-auto project-pic">
                    <div class="col-sm-12 col-md-6 col-lg-6 col-12 m-auto">
                        <img src="{{ asset('img/web_project1.png') }}" alt="" class="img-fluid">
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-6 col-12">
                        <div class="row d-flex flex-column">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-12">
                                <img src="{{ asset('img/web_project2.png') }}" alt="" class="img-fluid">
                            </div>
                            <div class="col-sm-12 col-md-12 col-lg-12 col-12">
                                <img src="{{ asset('img/web_project3.png') }}" alt="" class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Showcase Your Success Section End  -->


    <!-- Why Choose Digitech Infra for Your Digital Marketing Needs? Section Str  -->
    <section class="why-choose-section py-5">
        <div class="container py-lg-5">
            <!-- Header -->
            <div class="text-center mb-5">
                <h2 class="main-title">Why Choose Digitech Infra for Your Digital Marketing Needs?</h2>
                <p class="sub-title">Experience, Innovation, and Results</p>
            </div>

            <div class="row align-items-center justify-content-center g-4">
                <!-- Left Side Features -->
                <div class="col-lg-4 order-1 order-lg-1">
                    <div class="feature-item item-left">
                        <div class="icon-circle">
                            <img src="{{ asset('img/Tailored Solutions.png') }}" alt="Tailored Solutions">
                        </div>
                        <div class="content-pill">
                            <h5>Tailored Solutions</h5>
                            <p>Custom-built to reflect your unique brand and goals.</p>
                        </div>
                    </div>

                    <div class="feature-item item-left mt-5">
                        <div class="icon-circle">
                            <img src="{{ asset('img/End-to-End Support.png') }}" alt="End-to-End Development">
                        </div>
                        <div class="content-pill">
                            <h5>End-to-End Support</h5>
                            <p>From concept to launch and beyond.</p>
                        </div>
                    </div>
                </div>

                <!-- Center Logo -->
                <div class="col-lg-4 order-2 order-lg-2 text-center">
                    <img src="{{ asset('img/D.png') }}" alt="Digitech Logo" class="img-fluid center-logo">
                </div>

                <!-- Right Side Features -->
                <div class="col-lg-4 order-3 order-lg-3">
                    <div class="feature-item item-right">
                        <div class="content-pill">
                            <h5>Cutting-Edge Technology</h5>
                            <p>Leveraging the latest tools for maximum impact.</p>
                        </div>
                        <div class="icon-circle">
                            <img src="{{ asset('img/Cutting-Edge Technology.png') }}" alt="Innovative Technologies">
                        </div>
                    </div>

                    <div class="feature-item item-right mt-5">
                        <div class="content-pill">
                            <h5>Proven Results</h5>
                            <p>Web solutions designed to drive growth and conversions.</p>
                        </div>
                        <div class="icon-circle">
                            <img src="{{ asset('img/Proven Results.png') }}" alt="Proven Results">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        :root {
            --primary-navy: #2b3990;
            /* The specific navy blue from the image */
            --bg-light: #f0f7ff;
            /* The specific light blue background */
        }

        .why-choose-section {
            background-color: var(--bg-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 150px 0px;
        }

        /* Titles */
        .main-title {
            color: var(--primary-navy);
            font-weight: 800;
            font-size: 2rem;
            margin-bottom: 5px;
        }

        .sub-title {
            font-weight: 700;
            font-size: 1rem;
            color: #000;
        }

        /* Feature Item Container */
        .feature-item {
            display: flex;
            align-items: center;
            position: relative;
        }

        /* The Pill Shape */
        .content-pill {
            background-color: #fff;
            border: 2.5px solid var(--primary-navy);
            border-radius: 60px;
            /* High radius for pill shape */
            padding: 15px 30px;
            width: 100%;
            min-height: 100px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            z-index: 1;
        }

        .content-pill h5 {
            color: var(--primary-navy);
            font-weight: 500;
            font-size: 1.05rem;
            margin-bottom: 2px;
        }

        .content-pill p {
            font-size: 0.85rem;
            margin-bottom: 0;
            line-height: 1.3;
            color: #333;
        }

        /* The Icon Circle */
        .icon-circle {
            width: 115px;
            height: 115px;
            background-color: #fff;
            border: 2.5px solid var(--primary-navy);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            z-index: 2;
        }

        .icon-circle img {
            width: 60%;
            height: auto;
        }

        /* Left Side Adjustments (Circle on Left) */
        .item-left .icon-circle {
            margin-right: -57px;
            /* Pull the pill under the circle */
        }

        .item-left .content-pill {
            padding-left: 75px;
            /* Push text away from the overlapping circle */
        }

        /* Right Side Adjustments (Circle on Right) */
        .item-right .icon-circle {
            margin-left: -57px;
            /* Pull the pill under the circle */
        }

        .item-right .content-pill {
            padding-right: 75px;
            /* Push text away from the overlapping circle */
        }

        .center-logo {
            max-width: 220px;
            width: 100%;
            display: block;
            margin: 20px auto;
            /* reduced from 40px */
        }

        /* =========================
            DESKTOP WIDTH CONTROL
        ========================= */

        @media (min-width: 992px) {

            .col-lg-4.order-3 {
                margin-left: -60px;
                /* pulls right side toward logo */
            }

            .feature-item {
                width: 112%;
            }

            .col-lg-4:first-child .feature-item {
                margin-left: auto;
            }

            .col-lg-4:last-child .feature-item {
                margin-right: auto;
            }
        }

        /* =========================
            VERTICAL SPACING FIX
        ========================= */

        .feature-item {
            margin-bottom: 80px;
        }

        .feature-item:last-child {
            margin-bottom: 0;
        }
    </style>
    <!-- Why Choose Digitech Infra for Your Digital Marketing Needs? Section End  -->

    <!-- Tell us about your project Section Str  -->
    @include('contact_form')
    <!-- Tell us about your project Section End  -->

    <!-- Start of Tawk.to Script (Leave as is for external service) -->
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();
        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = "https://embed.tawk.to/641c7eca4247f20fefe79b8d/1gs7kuiep";
            s1.charset = "UTF-8";
            s1.setAttribute("crossorigin", "*");
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>

    <!-- Internal Scripts Remain Unchanged -->
    <script>
        const fullNameInput = document.getElementById("fullName");
        fullNameInput.addEventListener("input", function() {
            let value = fullNameInput.value.replace(/[0-9]/g, "");
            let words = value.split(" ");
            for (let i = 0; i < words.length; i++) {
                if (words[i].length > 0) {
                    words[i] = words[i][0].toUpperCase() + words[i].substring(1).toLowerCase();
                }
            }
            fullNameInput.value = words.join(" ");
        });

        const emailInput = document.getElementById("emailInput");
        emailInput.addEventListener("keydown", function(e) {
            if (e.key === " ") {
                e.preventDefault();
            }
        });
        emailInput.addEventListener("input", function() {
            this.value = this.value.replace(/\s/g, "");
        });

        function capitalizeFirstLetter(field) {
            let value = field.value;
            if (value.length > 0) {
                field.value = value.charAt(0).toUpperCase() + value.slice(1);
            }
        }
        const subjectInput = document.querySelector('input[placeholder="Subject *"]');
        const messageTextarea = document.querySelector('textarea[placeholder="Message"]');
        subjectInput.addEventListener("input", () => capitalizeFirstLetter(subjectInput));
        messageTextarea.addEventListener("input", () => capitalizeFirstLetter(messageTextarea));
    </script>


 @include('footer')