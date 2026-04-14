@include ('header')
<!-- banner start -->
<div class="wrapper">
    <div class="container-fluid ban-back">
        <div class="row R-back">
            <p class="pro-H">Digital Marketing</p>
            <p class="pro-crumb">
                <a class="heading-tags" href="{{ route('home') }}">Home </a>
                <i class="fa-solid fa-angles-right" style="color: #66CCFF;"></i>
                <a class="heading-tags" href="{{ route('digital-marketing') }}">Digital Marketing</a>
            </p>
        </div>
    </div>
    <!-- banner end -->

    <!-- Amplify Your Reach Section Start -->
    <section
        style="background-color: #ffffff; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; padding: 80px 0;">
        <!-- Container using Flexbox instead of Row/Col -->
        <div class="container d-flex flex-column flex-lg-row align-items-center justify-content-center"
            style="max-width: 1200px; padding: 0 40px; gap: 40px;">

            <!-- Left Content Section -->
            <div class="text-center text-lg-start" style="flex: 1; max-width: 550px; margin-top: 50px;">
                <!-- Main Heading: Exact Blue, Weight, and Line Height -->
                <h1 style="color: #2b3690; font-size: 30px; letter-spacing: 1px; font-weight: 800; line-height: 1.2; margin: 0 0 20px 0;">
                    Amplify Your Reach with <br class="d-none d-md-block"> Cutting-Edge Digital Marketing
                </h1>

                <!-- Sub Heading: Bold Black -->
                <h2 style="color: #000000; font-size: 16px; font-weight: 700; line-height: 1.4; margin: 0 0 15px 0;">
                    Stay ahead of trends, engage your audience, and <br class="d-none d-md-block"> drive measurable
                    growth.
                </h2>

                <!-- Paragraph Section -->
                <p class="mx-auto mx-lg-0"
                    style="color: #333333; font-size: 14px; line-height: 1.6; font-weight: 400; margin: 0; max-width: 480px;">
                    At Digitech Infra, we use the latest digital marketing
                    strategies and technologies to keep your business ahead. Our
                    cost-effective services put your brand in front of the right
                    audience and drive sales, ensuring your marketing is always
                    aligned with current trends and best practices.
                </p>
            </div>

            <!-- Right Image Section -->
            <div style="flex: 1; display: flex; justify-content: center;">
                <img src="https://www.digitechinfra.com//public/img/Amplify Your Reach with Cutting-Edge Digital Marketing.png"
                    alt="Digital Marketing Illustration"
                    style="width: 100%; max-width: 600px; height: auto; display: block;" />
            </div>

        </div>
    </section>
    <!-- Amplify Your Reach Section End --> 

    <!-- Stay Ahead with Smart Marketing Strategies Section Str  -->
    <section>
        <div class="container-fluid py-5" style="background-color: #eceefc">
            <div class="container mt-5">
                <div class="text-center">
                    <h2 class="m-auto lh-sm heading" style="color: #2b3690">
                        Stay Ahead with Smart Marketing Strategies
                    </h2>
                    <h2 class="m-auto lh-base fw-bold py-3 sub-heading">
                        Empowering Your Business with Proven Techniques for Success
                    </h2>
                    <p class="m-auto lh-sm para width_para">
                        Digital marketing is key to modern business growth. Our team
                        utilizes a blend of strategies to deliver impactful results,
                        including:
                    </p>
                </div>
                <div class="row py-5">
                    <div class="col-sm-12 col-md-6 col-lg-3 col-12">
                        <div class="rounded-4 bg-white px-3 py-2 my-3 alingment-div card-height">
                            <img src="https://www.digitechinfra.com//public//img/Targeted Content Writing.png"
                                alt="" class="img-fluid" />
                            <h2 class="m-auto lh-base fw-bold py-3 sub-heading">
                                Targeted Content Writing
                            </h2>
                            <p class="m-auto lh-sm para pb-lg-2 pb-md-0 pb-sm-0">
                                SEO-optimized content that resonates with your audience.
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-3 col-12">
                        <div class="rounded-4 bg-white px-3 py-2 my-3 alingment-div card-height">
                            <img src="https://www.digitechinfra.com//public//img/SEO Excellence.png" alt=""
                                class="img-fluid" />
                            <h2 class="m-auto lh-base fw-bold py-3 sub-heading">
                                SEO Excellence
                            </h2>
                            <p class="m-auto lh-sm para pb-lg-4 pb-md-0 pb-sm-0">
                                Keyword research and white-hat SEO to boost your visibility.
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-3 col-12">
                        <div class="rounded-4 bg-white px-3 py-2 my-3 alingment-div card-height">
                            <img src="https://www.digitechinfra.com//public//img/Social Media Marketing.png"
                                alt="" class="img-fluid" />
                            <h2 class="m-auto lh-base fw-bold py-3 sub-heading">
                                Social Media Marketing
                            </h2>
                            <p class="m-auto lh-sm para padding-text">
                                Engaging your audience across the right platforms.
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-3 col-12">
                        <div class="rounded-4 bg-white px-3 py-2 my-3 alingment-div card-height">
                            <img src="https://www.digitechinfra.com//public//img/PPC Campaigns & More.png"
                                alt="" class="img-fluid" />
                            <h2 class="m-auto lh-base fw-bold py-3 sub-heading">
                                PPC Campaigns & More
                            </h2>
                            <p class="m-auto lh-sm para">
                                Driving conversions through paid ads and email marketing.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Stay Ahead with Smart Marketing Strategies Section End  -->

    <!-- Our Commitment to Continuous Learning Section Start -->
    <!-- Stay Ahead with Smart Marketing Strategies Section End  -->

    <style>
        /* This rule handles the 100px padding for Desktop only */
        @media (min-width: 992px) {
            .custom-padding-desktop {
                padding: 0px 20px 0px 100px !important;
            }
        }

        /* This ensures mobile/tablet have normal padding */
        @media (max-width: 991px) {
            .custom-padding-desktop {
                padding: 40px 20px !important;
                /* Adding top/bottom padding for mobile spacing */
            }
        }
    </style>
    <section style="background-color: #ffffff; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">

        <!-- Added the 'custom-padding-desktop' class to handle responsive padding -->
        <div class="container d-flex flex-column flex-lg-row align-items-center justify-content-center custom-padding-desktop"
            style="max-width: 1200px; gap: 40px;">

            <!-- Left Section (Text Content) -->
            <div class="text-center text-lg-start" style="flex: 0 1 auto; max-width: 480px;">
                <!-- Main Heading -->
                <h1 style="color: #2b3690; font-size: 38px; font-weight: 800; line-height: 1.1; margin: 0 0 25px 0;">
                    Our Commitment to <br class="d-none d-md-block"> Continuous Learning
                </h1>

                <!-- Sub Heading -->
                <h2 style="color: #000000; font-size: 16px; font-weight: 700; line-height: 1.4; margin: 0 0 15px 0;">
                    Adapting to the Changing Digital <br class="d-none d-md-block"> Landscape for Your Success
                </h2>

                <!-- Paragraph -->
                <p class="mx-auto mx-lg-0"
                    style="color: #333333; font-size: 14px; line-height: 1.5; font-weight: 400; margin: 0; max-width: 440px;">
                    In the fast-paced digital world, staying up to date is essential.
                    At Digitech Infra, we explore the latest marketing trends,
                    ensuring your strategy keeps your brand relevant and engaging.
                </p>
            </div>

            <!-- Right Section (Image Illustration) -->
            <div style="flex: 0 1 auto;">
                <img src="{{ asset('img/Our Commitment to Continuous Learning.png') }}" alt="Illustration"
                    style="width: 100%; max-width: 550px; height: auto; display: block;" />
            </div>

        </div>
    </section>
    <!-- Our Commitment to Continuous Learning Section End -->
    <!-- Our Commitment to Continuous Learning Section End -->

    <!-- Our Digital Marketing Best Practices Section Str  -->
    <style>
        /* DESKTOP STYLES (100% Same as visual) */
        .tab-btn {
            background: transparent !important;
            border: none !important;
            border-bottom: 2px solid transparent !important;
            color: #000 !important;
            font-weight: 700 !important;
            font-size: 17px !important;
            text-transform: uppercase !important;
            margin-bottom: -2px !important;
            transition: all 0.3s ease !important;
            cursor: pointer;
            padding: 15px 0 10px 0 !important;
            display: block;
        }

        .tab-btn:hover,
        .tab-btn.active {
            border-bottom: 2px solid #2b3690 !important;
            color: #2b3690 !important;
        }

        /* RESPONSIVE STYLES (Tablet & Mobile) */
        @media (max-width: 991px) {
            .tab-flex-container {
                flex-direction: column !important;
                text-align: center !important;
            }

            .text-content-side {
                padding-left: 0 !important;
                margin-top: 30px;
            }

            .nav-scroll-wrapper {
                overflow-x: auto;
                white-space: nowrap;
                display: flex !important;
                justify-content: flex-start !important;
                -webkit-overflow-scrolling: touch;
            }

            .nav-segment {
                flex: 0 0 auto !important;
                min-width: 250px;
            }

            .tab-btn {
                text-align: center !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                width: 90% !important;
                /* Slightly wider on mobile for better touch target */
                margin: 0 auto !important;
            }
        }
    </style>

    <!-- Our Digital Marketing Best Practices Section -->
    <section
        style="background-color: #ffffff; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; padding: 60px 0;">
        <div class="container">

            <!-- Header Section -->
            <div style="text-align: center; margin-bottom: 40px;">
                <h2 style="color: #2b3690; font-size: 34px; font-weight: 800; margin: 0 0 10px 0; letter-spacing: 1px;">
                    Our Digital Marketing Best Practices
                </h2>
                <p style="color: #000000; font-size: 17px; font-weight: 500; margin: 20px 0px;">
                    How We Work
                </p>
            </div>

            <!-- Navigation Tabs Container -->
            <div class="nav-scroll-wrapper"
                style="display: flex; width: 100%; border-bottom: 2px solid #dee2e6; margin-bottom: 50px;">

                <!-- Segment 1: Width 85%, aligned left -->
                <div class="nav-segment" style="flex: 1; display: flex;">
                    <button class="nav-link active tab-btn" data-bs-toggle="pill" data-bs-target="#pills-strategy"
                        type="button" role="tab"
                        style="width: 85%; text-align: left; padding-left: 20px !important; margin-right: auto; border-bottom: 2px solid #2b3690 !important;">
                        DEVELOP A STRATEGY
                    </button>
                </div>

                <!-- Segment 2: Width 85%, aligned center -->
                <div class="nav-segment" style="flex: 1; display: flex; justify-content: center;">
                    <button class="nav-link tab-btn" data-bs-toggle="pill" data-bs-target="#pills-metrics"
                        type="button" role="tab" style="width: 85%; text-align: center; margin: 0 auto;">
                        FORGET VANITY METRICS
                    </button>
                </div>

                <!-- Segment 3: Width 85%, aligned right -->
                <div class="nav-segment" style="flex: 1; display: flex;">
                    <button class="nav-link tab-btn" data-bs-toggle="pill" data-bs-target="#pills-journey"
                        type="button" role="tab"
                        style="width: 85%; text-align: right; padding-right: 20px !important; margin-left: auto;">
                        CREATE A SEAMLESS JOURNEY
                    </button>
                </div>
            </div>

            <!-- Tab Content -->
            <div class="tab-content" id="pills-tabContent">
                <!-- Tab contents remain identical to maintain 100% design match -->
                <div class="tab-pane fade show active" id="pills-strategy" role="tabpanel">
                    <div class="tab-flex-container"
                        style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;">
                        <div style="flex: 1; min-width: 300px;">
                            <img src="{{ asset('img/pillsTab_img-1.png') }}" alt="Strategy"
                                style="width: 100%; height: auto; display: block;" />
                        </div>
                        <div class="text-content-side" style="flex: 1; min-width: 300px; padding-left: 50px;">
                            <h4 style="color: #000000; font-size: 16px; font-weight: 700; margin: 0 0 25px 0;">Utilize
                                Actionable Insights</h4>
                            <p style="color: #333333; font-size: 14.5px; line-height: 1.6;">Creating a successful
                                digital marketing campaign always begins with a detailed
                                strategy.</p>
                            <p style="color: #333333; font-size: 14.5px; line-height: 1.6;">At Digital Silk, a digital
                                strategist will partner with our in-house marketing
                                director to audit your existing online channels, as well as your competitors,
                                and learn about your industry, target market and user behavior.</p>
                            <p style="color: #333333; font-size: 14.5px; line-height: 1.6;">Armed with data-backed
                                insights, your strategist will then provide specific
                                recommendations for a marketing campaign that will drive results.</p>
                        </div>
                    </div>
                </div>

                <!-- Tab 2 and Tab 3 remain as previously provided -->
                <div class="tab-pane fade" id="pills-metrics" role="tabpanel">
                    <div class="tab-flex-container"
                        style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;">
                        <div style="flex: 1; min-width: 300px;">
                            <img src="https://www.digitechinfra.com//public//img/pillsTab_img-2.png" alt="Metrics"
                                style="width: 100%; height: auto; display: block;" />
                        </div>
                        <div class="text-content-side" style="flex: 1; min-width: 300px; padding-left: 50px;">
                            <h4 style="color: #000000; font-size: 16px; font-weight: 700; margin: 0 0 25px 0;">Monitor
                                & Adjust</h4>
                            <p style="color: #333333; font-size: 14.5px; line-height: 1.6;">Marketing campaigns are
                                living, breathing initiatives-you
                                can't just turn them on and pray they perform.</p>
                            <p style="color: #333333; font-size: 14.5px; line-height: 1.6;">Therefore, we manage each
                                digital marketing campaign on a
                                granular level to ensure it's driving valuable results.</p>
                            <p style="color: #333333; font-size: 14.5px; line-height: 1.6;">If the campaign is not
                                driving enough visitors to the
                                website, our team will continuously reoptimize the campaign.</p>
                        </div>
                    </div>
                </div>

                <!-- Tab 2 and Tab 3 remain as previously provided -->
                <div class="tab-pane fade" id="pills-journey" role="tabpanel">
                    <div class="tab-flex-container"
                        style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;">
                        <div style="flex: 1; min-width: 300px;">
                            <img src="https://www.digitechinfra.com//public//img/pillsTab_img-3.png" alt="Metrics"
                                style="width: 100%; height: auto; display: block;" />
                        </div>
                        <div class="text-content-side" style="flex: 1; min-width: 300px; padding-left: 50px;">
                            <h4 style="color: #000000; font-size: 16px; font-weight: 700; margin: 0 0 25px 0;">Optimize
                                All Touch Points</h4>
                            <p style="color: #333333; font-size: 14.5px; line-height: 1.6;"> Our Digitech Infra team
                                treats websites like a piece of
                                marketing collateral.</p>
                            <p style="color: #333333; font-size: 14.5px; line-height: 1.6;">We optimize each landing
                                page for strategic conversion
                                funnels, maximizing the number of conversions secured.</p>
                            <p style="color: #333333; font-size: 14.5px; line-height: 1.6;">This optimization includes
                                designing the proper user
                                journey, increasing site speed and loading time, and
                                integrating on-brand copywriting to guide customers to the
                                goal we need to achieve.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.querySelectorAll('.tab-btn').forEach(button => {
            button.addEventListener('click', function() {
                document.querySelectorAll('.tab-btn').forEach(btn => {
                    btn.style.borderBottom = '2px solid transparent';
                    btn.style.color = '#000';
                    btn.classList.remove('active');
                });
                this.style.borderBottom = '2px solid #2b3690';
                this.style.color = '#2b3690';
                this.classList.add('active');

                const targetId = this.getAttribute('data-bs-target');
                document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('show',
                    'active'));
                document.querySelector(targetId).classList.add('show', 'active');
            });
        });
    </script>
    <!-- Our Digital Marketing Best Practices Section End  -->

    <!-- Ready to Take Your Digital Marketing to the Next Level? Section Str  -->
    <section>
        <div class="container my-5 py-5">
            <div class="text-center py-5">
                <h2 class="m-auto lh-sm heading" style="color: #2b3690">
                    Ready to Take Your Digital Marketing to the Next Level?
                </h2>
                <h2 class="m-auto lh-base fw-bold py-3 px-5 sub-head">
                    Let’s Discuss How We Can Grow Your Business
                </h2>
                <a href="https://www.digitechinfra.com/contact">
                    <button type="button" class="btn rounded-0 text-white fw-semibold border"
                        style="background-color: #2b3690; font-size: 15px">
                        Get a Free Consultation
                    </button></a>
            </div>
        </div>
    </section>
    <!-- Ready to Take Your Digital Marketing to the Next Level? Section End  -->



    <!-- Why Choose Digitech Infra for Your Digital Marketing Needs? Section Str -->
    <!-- Why Choose Section -->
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
                            <h5>Targeted Campaigns</h5>
                            <p>Tailored strategies that align with your business goals.</p>
                        </div>
                    </div>

                    <div class="feature-item item-left mt-5">
                        <div class="icon-circle">
                            <img src="{{ asset('img/End-to-End Digital Solutions.png') }}" alt="End-to-End Development">
                        </div>
                        <div class="content-pill">
                            <h5>End-to-End Digital Solutions</h5>
                            <p>Comprehensive management of your online presence.</p>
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
                            <h5>Expert SEO & Content Strategies</h5>
                            <p>Boost your rankings and drive qualified traffic.</p>
                        </div>
                        <div class="icon-circle">
                            <img src="{{ asset('img/Expert SEO & Content Strategies.png') }}" alt="Innovative Technologies">
                        </div>
                    </div>

                    <div class="feature-item item-right mt-5">
                        <div class="content-pill">
                            <h5>Proven Results</h5>
                            <p>Delivering measurable growth and staying ahead of competitors.</p>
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
    <!-- Why Choose Digitech Infra for Your Digital Marketing Needs? Section End --> 

    <!-- Tell us about your project Section Str  -->
    @include('contact_form')
    <!-- Tell us about your project Section End  -->

    <!-- ================= Form Script Start ================= -->
    <script>
        const fullNameInput = document.getElementById("fullName");

        fullNameInput.addEventListener("input", function() {

            // Remove any numbers
            let value = fullNameInput.value.replace(/[0-9]/g, "");

            // Capitalize first letter of each word
            let words = value.split(" ");

            for (let i = 0; i < words.length; i++) {
                if (words[i].length > 0) {
                    words[i] =
                        words[i][0].toUpperCase() +
                        words[i].substring(1).toLowerCase();
                }
            }

            fullNameInput.value = words.join(" ");
        });
    </script>

    <script>
        const emailInput = document.getElementById("emailInput");

        // Prevent space while typing
        emailInput.addEventListener("keydown", function(e) {
            if (e.key === " ") {
                e.preventDefault();
            }
        });

        // Remove pasted spaces
        emailInput.addEventListener("input", function() {
            this.value = this.value.replace(/\s/g, "");
        });
    </script>
    <!-- ================= Form Script End ================= -->


    <!-- ================= Start of Tawk.to Script ================= -->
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
    <!-- ================= End of Tawk.to Script ================= -->


    <!-- ================= Lightbox Script Start ================= -->
    <script>
        // Open the Modal
        function openModal() {
            document.getElementById("myModal").style.display = "block";
        }

        // Close the Modal
        function closeModal() {
            document.getElementById("myModal").style.display = "none";
        }

        var slideIndex = 1;
        showSlides(slideIndex);

        // Next/previous controls
        function plusSlides(n) {
            showSlides(slideIndex += n);
        }

        // Thumbnail image controls
        function currentSlide(n) {
            showSlides(slideIndex = n);
        }

        function showSlides(n) {

            var i;
            var slides = document.getElementsByClassName("mySlides");
            var dots = document.getElementsByClassName("demo");
            var captionText = document.getElementById("caption");

            if (n > slides.length) {
                slideIndex = 1
            }
            if (n < 1) {
                slideIndex = slides.length
            }

            for (i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
            }

            for (i = 0; i < dots.length; i++) {
                dots[i].className =
                    dots[i].className.replace(" active", "");
            }

            slides[slideIndex - 1].style.display = "block";
            dots[slideIndex - 1].className += " active";
            captionText.innerHTML = dots[slideIndex - 1].alt;
        }
    </script>
    <!-- ================= Lightbox Script End ================= -->


    <script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
        integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
        data-cf-beacon='{"version":"2024.11.0","token":"6d8535fb69734b3e88c5489cda5522c1","r":1}' crossorigin="anonymous">
    </script>



<!-- FOOTER SEC STR -->
<footer>
    <div class="container-fluid footerback pt-md-5 pt-4">
        <div class="container widthset pt-md-5 pt-4">
            <div class="footer-body pt-md-5 pt-4">
                <div class="row mt-md-5 mt-4 gap-3 text-md-start text-center">
                    <div class="col-md-3 col-12 text-md-start text-center">
                        <img src=https://www.digitechinfra.com//public/img/digitech-infra-footer.png class="img-fluid"
                            width="200" alt="">
                        <p class="footer-para mt-md-3 mt-4">
                            Digitech Infra is a company which empowers the organizations
                            digitally while providing competitively priced digital solutions.
                        </p>
                        <a href="about" class="btn btn-orange" style="transition: background-color 0.3s"
                            onmouseover="this.style.backgroundColor='#181F44'"
                            onmouseout="this.style.backgroundColor='';">About us</a>
                    </div>
                    <div class="col-md-2 col-sm-6 col-xs-6 text-md-start text-center">
                        <h4 class="footerheading">Quick Links</h4>
                        <div class="linecolor text-md-start text-center"></div>

                        <ul class="ps-0 mt-md-3 mt-3">
                            <li><a class="footerlinks" href="/">Home</a></li>
                        </ul>
                        <ul class="ps-0">
                            <li>
                                <a class="footerlinks" href="https://www.digitechinfra.co/about">About</a>
                            </li>
                        </ul>
                        <ul class="ps-0">
                            <li>
                                <a class="footerlinks" href="https://www.digitechinfra.com/careers">Careers</a>
                            </li>
                        </ul>
                        <ul class="ps-0">
                            <li>
                                <a class="footerlinks" href="https://www.digitechinfra.com/contact">Contact</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-2 col-sm-6 col-xs-6 text-md-start text-center">
                        <h4 class="footerheading">Services</h4>
                        <div class="linecolor text-md-start text-center"></div>
                        <ul class="ps-0 mt-md-3 mt-3">
                            <li>
                                <a class="footerlinks" href="https://www.digitechinfra.com/app-development">App
                                    Development</a>
                            </li>
                        </ul>
                        <ul class="ps-0">
                            <li>
                                <a class="footerlinks" href="https://www.digitechinfra.com/web-development">Web
                                    Development</a>
                            </li>
                        </ul>
                        <ul class="ps-0">
                            <li>
                                <a class="footerlinks" href="https://www.digitechinfra.com/digital-marketing">Digital
                                    Marketing</a>
                            </li>
                        </ul>
                        <ul class="ps-0">
                            <li>
                                <a class="footerlinks" href="https://www.digitechinfra.com/cloud-service">Cloud
                                    Service</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-2 col-12 text-md-start text-center">
                        <h4 class="footerheading p-0">Other Services</h4>
                        <div class="linecolor text-md-start text-center"></div>

                        <ul class="ps-0 mt-md-3 mt-3">
                            <li>
                                <a class="footerlinks" href="https://www.digitechinfra.com/managed-hosting">Managed
                                    Hosting</a>
                            </li>
                        </ul>
                        <ul class="ps-0">
                            <li>
                                <a class="footerlinks" href="https://www.digitechinfra.com/devops">DevOps Services</a>
                            </li>
                        </ul>
                        <ul class="ps-0">
                            <li>
                                <a class="footerlinks" href="https://www.digitechinfra.com/client">Clients</a>
                            </li>
                        </ul>
                        <ul class="ps-0">
                            <li>
                                <a class="footerlinks" href="https://www.digitechinfra.com/training/it">Partner</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-2 col-12 d-block d-lg-block d-md-none">
                        <h4 class="footerheading">Gallery</h4>
                        <div class="linecolor"></div>

                        <!--lightbox start-->

                        <div class="row mt-3">
                            <div class="col-md-8 mb-2 px-1">
                                <img src="https://www.digitechinfra.com/public/img/big-video.png"
                                    onclick="openModal();currentSlide(1)" class="img-fluid hover-shadow" />
                            </div>
                            <div class="col-md-4 mb-2 px-1">
                                <img src="https://www.digitechinfra.com/public/img/short-video.png"
                                    onclick="openModal();currentSlide(2)" class="img-fluid hover-shadow" />
                            </div>
                            <div class="col-md-4 mb-2 px-1">
                                <img src="https://www.digitechinfra.com/public/img/F-img-1.png"
                                    onclick="openModal();currentSlide(3)" class="img-fluid hover-shadow"
                                    width="90" />
                            </div>
                            <div class="col-md-4 mb-2 px-1">
                                <img src="https://www.digitechinfra.com/public/img/F-img-2.png"
                                    onclick="openModal();currentSlide(4)" class="img-fluid hover-shadow"
                                    width="90" />
                            </div>
                            <div class="col-md-4 mb-2 px-1">
                                <img src="https://www.digitechinfra.com/public/img/F-img-3.png"
                                    onclick="openModal();currentSlide(5)" class="img-fluid hover-shadow" />
                            </div>
                        </div>

                        <!-- The Modal/Lightbox -->
                        <div id="myModal" class="modal">
                            <span class="close cursor" onclick="closeModal()">&times;</span>
                            <div class="modal-content bg-black">
                                <div class="mySlides m-auto">
                                    <!-- <div class="numbertext">1 / 5</div>-->
                                    <video autoplay muted controls
                                        src="https://www.digitechinfra.com/public/img/dia_video.mp4"
                                        style="height: 70vh;"></video>
                                </div>

                                <div class="mySlides m-auto">
                                    <!-- <div class="numbertext">2 / 5</div>-->
                                    <video autoplay muted controls
                                        src="https://www.digitechinfra.com/public/img/capstone.mp4"
                                        style="height: 70vh;"></video>
                                </div>

                                <div class="mySlides m-auto">
                                    <!-- <div class="numbertext">3 / 5</div>-->
                                    <img src="https://www.digitechinfra.com/public/img/1.jpg"
                                        style="height: 70vh;" />
                                </div>

                                <div class="mySlides m-auto">
                                    <!--<div class="numbertext">4 / 5</div>-->
                                    <img src="https://www.digitechinfra.com/public/img/2.jpg"
                                        style="height: 70vh;" />
                                </div>

                                <div class="mySlides m-auto">
                                    <!--<div class="numbertext">5 / 5</div>-->
                                    <img src="https://www.digitechinfra.com/public/img/3.jpg"
                                        style="height: 70vh;" />
                                </div>

                                <!-- Next/previous controls -->
                                <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
                                <a class="next" onclick="plusSlides(1)">&#10095;</a>

                                <!-- Caption text
            <div class="caption-container">
            <p id="caption"></p>
            </div>-->

                                <!-- Thumbnail image controls    <div class="column">
            <img class="demo" src=https://www.digitechinfra.com//public/img/F-img-1.png onclick="currentSlide(1)" alt="Nature">
            </div>

            <div class="column">
            <img class="demo" src=https://www.digitechinfra.com//public/img/F-img-2.png onclick="currentSlide(2)" alt="Snow">
            </div>

            <div class="column">
            <img class="demo" src=https://www.digitechinfra.com//public/img/F-img-3.png onclick="currentSlide(3)" alt="Mountains">
            </div>

            <div class="column">
            <img class="demo" src=https://www.digitechinfra.com//public/img/F-img-1.png onclick="currentSlide(4)" alt="Lights">
            </div> -->
                            </div>
                        </div>

                        <!--lightbox end -->
                    </div>
                    <div class="greyline mt-md-4 mb-mb-5"></div>
                    <p class="text-center end-text">
                        © 2026 All Rights Reserved |
                        <a class="text-decoration-none text-white" href="https://www.digitechinfra.com">
                            Digitech Infra Associates</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- WhatsApp Floating Button -->
    <a class="whatsapp-btn" style="position: fixed;bottom: 22px;left: 22px;cursor: pointer;z-index: 999;"
        href="https://wa.me/923363777743?text=Hi, please share a quote. Thanks!" target="_blank">
        <img style=" width: 90px;" src="https://www.digitechinfra.com/public/img/get_in_touch.webp">
    </a>
</footer>

<!-- FOOTER SEC END -->
</div>





<!-- jQuery (load only once – newest version) -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
</script>



<!-- MEGAMENU HOVER SCRIPT STR -->

<script>
    document.querySelectorAll(".mega-link").forEach((link) => {
        link.addEventListener("mouseenter", function() {
            // Apna nearest mega menu pakro
            const megaMenu = this.closest(".mega-menu");

            if (!megaMenu) return;

            const title = megaMenu.querySelector(".megaTitle");
            const desc = megaMenu.querySelector(".megaDesc");
            const img = megaMenu.querySelector(".megaImg");

            if (title && desc && img) {
                title.innerText = this.dataset.title;
                desc.innerText = this.dataset.desc;
                img.src = this.dataset.img;
            }
        });
    });
</script>

<script>
    document.querySelectorAll(".mega-menu").forEach((menu) => {
        const firstLink = menu.querySelector(".mega-link");
        if (firstLink) firstLink.dispatchEvent(new Event("mouseenter"));
    });
</script>

<!-- MEGAMENU HOVER SCRIPT END -->

<!-- HOME HERO SECTION
           STR  -->
<script>
    const slides = document.querySelectorAll(".bg-slide");
    const content = document.querySelector(".content");
    let current = 0;

    function showNextSlide() {
        // Fade out current slide
        slides[current].classList.remove("active");
        content.classList.remove("active");

        // Move to next slide
        current = (current + 1) % slides.length;

        // Fade in next slide
        slides[current].classList.add("active");

        // Slight delay for content animation
        setTimeout(() => {
            content.classList.add("active");
        }, 800);
    }

    // Initial setup
    slides[current].classList.add("active");
    content.classList.add("active");

    // Change every 5 seconds
    setInterval(showNextSlide, 5000);
</script>
<!-- HOME HERO SECTION BACKGROUND SCRIPT END  -->



<!-- HEADER STICKY JAVASCRIPT STR  -->

<script>
    let lastScroll = 0;
    const header = document.querySelector(".smart-header");

    window.addEventListener("scroll", () => {
        let currentScroll = window.pageYOffset;

        if (currentScroll > lastScroll && currentScroll > 100) {
            // Scrolling down
            header.classList.add("hide");
        } else {
            // Scrolling up
            header.classList.remove("hide");
        }

        lastScroll = currentScroll;
    });
</script>

<!-- HEADER STICKY JAVASCRIPT END  -->


<!-- HEADER HOVER IMAGE CLASS PROPERTY APPLY STR  -->
<script>
    document.querySelectorAll('.mega-link').forEach(link => {
        link.addEventListener('mouseenter', function() {
            const imgSrc = this.dataset.img;

            const preview = document.querySelector('.mega-preview');

            preview.innerHTML = `
      <img src="${imgSrc}" class="mega-img" />
    `;
        });
    });
</script>
<!-- HEADER HOVER IMAGE CLASS PROPERTY APPLY END  -->





<!-- Lightbox2 JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"
    integrity="sha512-k2GFCTbp9rQU412BStrcD/rlwv1PYec9SNrkbQlo6RZCf75l6KcC3UwDY8H5n5hl4v77IDtIPwOk9Dqjs/mMBQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>


<!--====== Form Script Str ======-->
<script>
    const fullNameInput = document.getElementById("fullName");

    fullNameInput.addEventListener("input", function() {
        // Remove any numbers
        let value = fullNameInput.value.replace(/[0-9]/g, "");

        // Capitalize first letter of each word
        let words = value.split(" ");
        for (let i = 0; i < words.length; i++) {
            if (words[i].length > 0) {
                words[i] =
                    words[i][0].toUpperCase() + words[i].substring(1).toLowerCase();
            }
        }

        fullNameInput.value = words.join(" ");
    });
</script>

<script>
    const emailInput = document.getElementById("emailInput");

    // Prevent space while typing
    emailInput.addEventListener("keydown", function(e) {
        if (e.key === " ") {
            e.preventDefault();
        }
    });
    // Remove pasted spaces
    emailInput.addEventListener("input", function() {
        this.value = this.value.replace(/\s/g, "");
    });
</script>

<script>
    // Function to capitalize the first letter
    function capitalizeFirstLetter(field) {
        let value = field.value;
        if (value.length > 0) {
            field.value = value.charAt(0).toUpperCase() + value.slice(1);
        }
    }

    // Select the input and textarea
    const subjectInput = document.querySelector('input[placeholder="Subject *"]');
    const messageTextarea = document.querySelector(
        'textarea[placeholder="Message"]',
    );

    // Add event listeners
    subjectInput.addEventListener("input", () =>
        capitalizeFirstLetter(subjectInput),
    );
    messageTextarea.addEventListener("input", () =>
        capitalizeFirstLetter(messageTextarea),
    );
</script>
<!--====== Form Script End ======-->

<!-- Slick Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>

<!-- Splide JS (from second file) -->
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>

<!-- Tawk.to live chat (same in both) -->
<script type="text/javascript">
    var Tawk_API = Tawk_API || {},
        Tawk_LoadStart = new Date();
    (function() {
        var s1 = document.createElement("script"),
            s0 = document.getElementsByTagName("script")[0];
        s1.async = true;
        s1.src = 'https://embed.tawk.to/641c7eca4247f20fefe79b8d/1gs7kuiep';
        s1.charset = 'UTF-8';
        s1.setAttribute('crossorigin', '*');
        s0.parentNode.insertBefore(s1, s0);
    })();
</script>

<!-- Lightbox modal controls -->
<script>
    // Open/close modal
    function openModal() {
        const modal = document.getElementById("myModal");
        modal.style.display = "block";
        modal.style.zIndex = 1050; // ensures modal is above other content
    }

    function closeModal() {
        document.getElementById("myModal").style.display = "none";
    }

    // Slide controls
    var slideIndex = 1;
    showSlides(slideIndex);

    function plusSlides(n) {
        showSlides(slideIndex += n);
    }

    function currentSlide(n) {
        showSlides(slideIndex = n);
    }

    function showSlides(n) {
        var i;
        var slides = document.getElementsByClassName("mySlides");
        var dots = document.getElementsByClassName("demo");
        var captionText = document.getElementById("caption");

        if (n > slides.length) { slideIndex = 1; }
        if (n < 1) { slideIndex = slides.length; }

        for (i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }

        for (i = 0; i < dots.length; i++) {
            dots[i].className = dots[i].className.replace(" active", "");
        }

        slides[slideIndex - 1].style.display = "block";
        if (dots.length > 0) dots[slideIndex - 1].className += " active";
        if (captionText) captionText.innerHTML = dots[slideIndex - 1].alt || "";
    }
</script>

<!-- Floating services arrow visibility (only in first file) -->
<script>
    const button = document.querySelector('.move-to-services-btn');
    const targetSection = document.querySelector('.services-1');
    window.addEventListener('scroll', () => {
        if (!button || !targetSection) return;
        const targetRect = targetSection.getBoundingClientRect();
        if (Math.round(targetRect.top) >= Math.round(window.innerHeight - 25)) {
            button.classList.add('out-of-view');
        } else {
            button.classList.remove('out-of-view');
        }
    });
</script>

<!-- Slick initializations (only in first file)
 <script>
     $(document).ready(function() {
         $('.center').slick({
             centerMode: true,
             centerPadding: '140px',
             slidesToShow: 3,
             autoplay: true,
             speed: 12000,
             responsive: [{
                     breakpoint: 768,
                     settings: {
                         arrows: false,
                         centerMode: false,
                         slidesToShow: 3
                     }
                 },
                 {
                     breakpoint: 480,
                     settings: {
                         arrows: false,
                         centerMode: false,
                         slidesToShow: 1
                     }
                 },
                 {
                     breakpoint: 1620,
                     settings: {
                         arrows: true,
                         centerMode: false,
                         slidesToShow: 3
                     }
                 }
             ]
         });

         $('.carousel-item').slick({
             centerMode: false,
             centerPadding: '100px',
             slidesToShow: 1,
             autoplay: true,
             speed: 17000,
             responsive: [{
                     breakpoint: 768,
                     settings: {
                         arrows: true,
                         centerPadding: '140px',
                         slidesToShow: 1
                     }
                 },
                 {
                     breakpoint: 480,
                     settings: {
                         arrows: false,
                         centerPadding: '140px',
                         slidesToShow: 1
                     }
                 }
             ]
         });
     });
 </script> -->

<!-- Mouse follower balls (only in first file – decorative) -->
<script>
    var balls = document.getElementsByClassName("ball");
    document.onmousemove = function() {
        var x = event.clientX * 50 / window.innerWidth + "%";
        var y = event.clientY * 50 / window.innerHeight + "%";
        for (var i = 0; i < balls.length; i++) {
            balls[i].style.left = x;
            balls[i].style.top = y;
            balls[i].style.transform = "translate(-" + x + ",-" + y + ")";
        }
    }
</script>

<!-- Splide initializations (only in second file) -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        new Splide("#splideBootstrap", {
            type: "loop",
            perPage: 6,
            perMove: 1,
            gap: "1rem",
            autoplay: true,
            breakpoints: {
                1200: {
                    perPage: 3
                },
                992: {
                    perPage: 2
                },
                576: {
                    perPage: 1
                }
            }
        }).mount();

        new Splide("#eco-app-int", {
            type: "loop",
            perPage: 6,
            perMove: 1,
            gap: "1rem",
            autoplay: true,
            breakpoints: {
                1200: {
                    perPage: 3
                },
                992: {
                    perPage: 2
                },
                576: {
                    perPage: 1
                }
            }
        }).mount();

        new Splide("#crm-int-api", {
            type: "loop",
            perPage: 6,
            perMove: 1,
            gap: "1rem",
            autoplay: true,
            breakpoints: {
                1200: {
                    perPage: 3
                },
                992: {
                    perPage: 2
                },
                576: {
                    perPage: 1
                }
            }
        }).mount();
    });
</script>

<!-- Cloudflare Insights (same in both) -->
<script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
    integrity="sha512ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
    data-cf-beacon='{"version":"2024.11.0","token":"6d8535fb69734b3e88c5489cda5522c1","r":1,"server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}'
    crossorigin="anonymous"></script>




</body>

</html>

