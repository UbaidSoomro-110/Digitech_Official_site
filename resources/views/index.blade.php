@include('header')

<!-- ===== HERO SECTION STR ===== -->

@include('partials.hero')

{{-- <section class="mx-3">
    <div class="container text-white p-5 banner-bgg-img">
        <!-- Background slides -->
        <div class="container bg-slide d-flex align-items-end py-4"
            style="background-image: url(https://www.digitechinfra.com//public/img/home-hero-bg1.webp)">
            <div class="row d-flex justify-content-center align-items-end justify-content-center">
                <div class="col-lg-8 m-auto text-center">
                    <h1 class="banner-h1">
                        Powering Scalable SaaS, FinTech & Enterprise Innovation
                    </h1>
                    <p class="px-md-4 mx-md-4">
                        Helping SaaS and FinTech leaders scale faster and securely.
                    </p>
                    <div class="butn-responsive">
                        <a href="{{ route('contact') }}">
                            <div class="btn btn-white-bg bricolage">Book a Free Strategy Call</div>
                        </a>
                        <a href="{{ route('it_training') }}">
                            <div class="btn btn-orang-bg bricolage">View Case Studies</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-slide d-flex align-items-end py-4"
            style="background-image: url(https://www.digitechinfra.com//public/img/home-hero-bg2.webp)">
            <div class="row d-flex justify-content-center align-items-end">
                <div class="col-lg-8 text-center">
                    <h1 class="banner-h1">
                        Building Cloud-Native Systems for US & EU Enterprises
                    </h1>
                    <p class="px-md-4 mx-md-4">
                        Building secure, compliant cloud platforms for global enterprises.
                    </p>
                    <div class="butn-responsive">
                        <a href="{{ route('contact') }}">
                            <div class="btn btn-white-bg bricolage">Book a Free Strategy Call</div>
                        </a>
                        <a href="{{ route('it_training') }}">
                            <div class="btn btn-orang-bg bricolage">View Case Studies</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-slide d-flex align-items-end py-4"
            style="background-image: url(https://www.digitechinfra.com/public/img/home-hero-bg8.png)">
            <div class="row d-flex justify-content-center align-items-end">
                <div class="col-lg-8 text-center d-flex justify-content-center flex-column">
                    <h1 class="banner-h1 text-center">
                        World’s First Innovative Virtual Healthcare Hospital
                    </h1>
                    <p class="px-md-4 mx-md-4 text-center">

                        The Future of Digital Healthcare Innovation
                    </p>
                    <div class="butn-responsive">
                        <a href="{{ route('contact') }}">
                            <div class="btn btn-white-bg bricolage">Book a Free Strategy Call</div>
                        </a>
                        <a href="{{ route('it_training') }}">
                            <div class="btn btn-orang-bg bricolage">View Case Studies</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-slide d-flex align-items-end py-4"
            style="background-image: url(https://www.digitechinfra.com/public/img/home-hero-bg-9.png)">
            <div class="row d-flex justify-content-center align-items-end">
                <div class="col-lg-8 text-center d-flex justify-content-center flex-column">
                    <h1 class="banner-h1 text-center">
                        Digitech Infra - Digital Business Solutions of the Year!
                    </h1>
                    <p class="px-md-4 mx-md-4 text-center">

                        2024/25 winner
                    </p>
                    <div class="butn-responsive">
                        <a href="{{ route('contact') }}">
                            <div class="btn btn-white-bg bricolage">Book a Free Strategy Call</div>
                        </a>
                        <a href="{{ route('it_training') }}">
                            <div class="btn btn-orang-bg bricolage">View Case Studies</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-slide d-flex align-items-end py-4"
            style="background-image: url(https://www.digitechinfra.com/public/img/home-hero-bg3.webp)">
            <div class="row d-flex justify-content-center align-items-end">
                <div class="col-lg-8 text-center">
                    <h1 class="banner-h1">
                        Driving Digital Transformation for Enterprises Worldwide
                    </h1>
                    <p class="px-md-4 mx-md-4">
                        Modernizing systems with secure, cloud-first solutions.
                    </p>
                    <div class="butn-responsive">
                        <a href="{{ route('contact') }}">
                            <div class="btn btn-white-bg bricolage">Book a Free Strategy Call</div>
                        </a>
                        <a href="{{ route('it_training') }}">
                            <div class="btn btn-orang-bg bricolage">View Case Studies</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-slide d-flex align-items-end py-4"
            style="background-image: url(https://www.digitechinfra.com//public/img/home-hero-bg4.webp)">
            <div class="row d-flex justify-content-center align-items-end">
                <div class="col-lg-8 text-center">
                    <h1 class="banner-h1">
                        Reliable IT & DevOps Solutions for High-Growth Businesses
                    </h1>
                    <p class="px-md-4 mx-md-4">

                        Powering scalable infrastructure and resilient automated workflows.
                    </p>
                    <div class="butn-responsive">
                        <a href="{{ route('contact') }}">
                            <div class="btn btn-white-bg bricolage">Book a Free Strategy Call</div>
                        </a>
                        <a href="{{ route('it_training') }}">
                            <div class="btn btn-orang-bg bricolage">View Case Studies</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-slide d-flex align-items-end py-4"
            style="background-image: url(https://www.digitechinfra.com//public/img/home-hero-bg5.webp)">
            <div class="row d-flex justify-content-center align-items-end">
                <div class="col-lg-8 text-center">
                    <h1 class="banner-h1">
                        Scalable & Secure Software Solutions Worldwide
                    </h1>
                    <p class="px-md-4 mx-md-4">
                        Trusted by global enterprises for secure, high-performance cloud systems.
                    </p>
                    <div class="butn-responsive">
                        <a href="{{ route('contact') }}">
                            <div class="btn btn-white-bg bricolage">Book a Free Strategy Call</div>
                        </a>
                        <a href="{{ route('it_training') }}">
                            <div class="btn btn-orang-bg bricolage">View Case Studies</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section> --}}

<!-- ===== HERO SECTION END ===== -->

<!-- animation -->
<section>
    <div class="container-fluid con">
        <!-- TAGLINE STR  -->
        <Section>
            <div class="container my-5 py-4" style="background-color: #F3F5FA8C; border-radius: 50px;">
                <div class="text-center m-auto py-3">
                    <h1 class="card-heading bricolage m-0">Trusted by startups & enterprises worldwide | Agile delivery
                        | 99.9% uptime focused</h1>
                </div>
            </div>
        </Section>

        <!-- TAGLINE END  -->

        <!-- OUR CORE EXPERTISE SECTION STARTED  -->

        <section>
            <div class="container-fluid pt-5 mb-5">
                <div class="container">
                    <h2 class="main-heading text-center">Our Core Expertise</h2>


                    <div class="row mt-md-3">

                        <div class="col-md-6 col-lg-3 col-12 mb-md-0 mb-3 p-2 p-md-3 z-2" style="position: relative;">
                            <div class="card c33 pt-3 pl-3 pr-3 pb-0 h-100 hov-card border-0">
                                <div class="row align-items-center p-3">
                                    <h4 class=" mt-2 mt-md-0 mb-2 Chead bricolage">Product & Application Engineering
                                    </h4>
                                    <p class="card-para mt-md-2 mt-1 mb-4 inter">Build high-performance web and mobile
                                        platforms from prototype to enterprise-scale solutions, tailored for your
                                        business needs.</p>
                                    <hr class="hr-sets2">

                                    <a class="read blue-back d-flex align-items-center"
                                        style="padding-left:32px; display:inline-block;"
                                        href="{{ route('web-development') }}">Explore More <i
                                            class="fa-solid fa-arrow-right-long fs-5 ps-2"></i></a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3 col-12 mb-md-0 mb-3 p-2 p-md-3 z-2" style="position: relative;">
                            <div class="card c33 pt-3 pl-3 pr-3 pb-0 h-100 hov-card border-0">
                                <div class="row align-items-center p-3">
                                    <h4 class=" mt-2 mt-md-0 mb-2 Chead bricolage">Cloud, DevOps & Infrastructure</h4>
                                    <p class="card-para mt-md-2 mt-1 mb-4 inter">Accelerate deployment with automated
                                        CI/CD pipelines, scalable cloud architecture, and efficient infrastructure
                                        management.
                                    </p>
                                    <hr class="hr-sets2">

                                    <a class="read blue-back d-flex align-items-center"
                                        style="padding-left:32px; display:inline-block;"
                                        href="{{ route('devops') }}">Explore More <i
                                            class="fa-solid fa-arrow-right-long fs-5 ps-2"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-12 mb-md-0 mb-3 p-2 p-md-3 z-2" style="position: relative;">
                            <div class="card c33 pt-3 pl-3 pr-3 pb-0 h-100 hov-card border-0">
                                <div class="row align-items-center p-3">
                                    <h4 class=" mt-2 mt-md-0 mb-2 Chead bricolage">Cybersecurity & Compliance</h4>
                                    <p class="card-para mt-md-2 mt-1 mb-4 inter">Implement security-first architecture
                                        with continuous monitoring, compliance readiness, and enterprise-grade data
                                        protection.
                                    </p>
                                    <hr class="hr-sets2">

                                    <a class="read blue-back d-flex align-items-center"
                                        style="padding-left:32px; display:inline-block;"
                                        href="{{ route('middleware') }}">Explore More <i
                                            class="fa-solid fa-arrow-right-long fs-5 ps-2"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-12 mb-md-0 mb-3 p-2 p-md-3 z-2" style="position: relative;">
                            <div class="card c33 pt-3 pl-3 pr-3 pb-0 h-100 hov-card border-0">
                                <div class="row align-items-center p-3">
                                    <h4 class=" mt-2 mt-md-0 mb-2 Chead bricolage">Data, BI & Intelligent Systems</h4>
                                    <p class="card-para mt-md-2 mt-1 mb-4 inter">Turn data into actionable business
                                        insights using interactive dashboards, AI-driven analytics, and automation
                                        tools.</p>
                                    <hr class="hr-sets2">

                                    <a class="read blue-back d-flex align-items-center"
                                        style="padding-left:32px; display:inline-block;"
                                        href="{{ route('custom-software-development') }}">Explore More <i
                                            class="fa-solid fa-arrow-right-long fs-5 ps-2"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- OUR CORE EXPERTISE SECTION END  -->

        <!-- Industries We Serve Section Start -->
        <div class="container m-auto pic-33 industries-section">
            <div class="clients text-center" style="margin-top: -15px;">
                <h2 class="main-heading bricolage mb-1 fs-2">Industries We Serve</h2>

                <div class="logo-container">
                    <div class="logo-track">

                        <!-- Original Logos -->
                        <div class="client-item"><img src="{{ asset('img/clients/srvic.png') }}"
                                class="img-fluid client-logo"></div>
                        <div class="client-item"><img src="{{ asset('img/clients/psx.png') }}"
                                class="img-fluid client-logo"></div>
                                
                                <div class="client-item"><img src="{{ asset('img/clients/portqasimlogo.webp') }}"
                                class="img-fluid client-logo"></div>
                          
                        <div class="client-item"><img src="{{ asset('img/clients/pak-cables.png') }}"
                                class="img-fluid client-logo"></div>
                        <div class="client-item"><img src="{{ asset('img/clients/maxims.png') }}"
                                class="img-fluid client-logo"></div>
                        <div class="client-item"><img src="{{ asset('img/clients/herdem.png') }}"
                                class="img-fluid client-logo"></div>
                        <div class="client-item"><img src="{{ asset('img/clients/dpworld.png') }}"
                                class="img-fluid client-logo"></div>

                        <!-- Duplicate for infinite scroll -->
                        <div class="client-item"><img src="{{ asset('img/clients/srvic.png') }}"
                                class="img-fluid client-logo"></div>
                        <div class="client-item"><img src="{{ asset('img/clients/psx.png') }}"
                                class="img-fluid client-logo"></div>
                        <div class="client-item"><img src="{{ asset('img/clients/portqasimlogo.webp') }}"
                                class="img-fluid client-logo"></div>
                        <div class="client-item"><img src="{{ asset('img/clients/pak-cables.png') }}"
                                class="img-fluid client-logo"></div>
                        <div class="client-item"><img src="{{ asset('img/clients/maxims.png') }}"
                                class="img-fluid client-logo"></div>
                        <div class="client-item"><img src="{{ asset('img/clients/herdem.png') }}"
                                class="img-fluid client-logo"></div>
                        <div class="client-item"><img src="{{ asset('img/clients/dpworld.png') }}"
                                class="img-fluid client-logo"></div>

                    </div>
                </div>

            </div>
        </div>

        <style>
            /* Container */
            .industries-section {
                background-color: rgba(243, 245, 250, 0.55) !important;
                /* same color but stable */
                border-radius: 50px;
                padding: 20px;
                margin: 0px 50px;
                position: relative;
                z-index: 2;
            }

            .industries-section::before {
                content: "";
                position: absolute;
                inset: 0;
                background: #F3F5FA;
                border-radius: 50px;
                z-index: -1;
            }

            .logo-container {
                overflow: hidden;
                width: 100%;
                position: relative;
                cursor: grab;
            }

            .logo-container:active {
                cursor: grabbing;
            }

            /* Track */
            .logo-track {
                display: flex;
                align-items: center;
                gap: 50px;
                width: max-content;
                animation: scrollLogos 25s linear infinite;
                will-change: transform;
                transform: translate3d(0, 0, 0);
            }

            .logo-track:hover {
                animation-play-state: paused;
            }

            /* Client logos */
            .client-logo {
                height: 80px;
                object-fit: contain;
                transition: transform 0.3s ease;
            }

            .client-logo:hover {
                filter: grayscale(0%);
                transform: scale(1.05);
            }

            /* Infinite scroll animation */
            @keyframes scrollLogos {
                0% {
                    transform: translateX(0);
                }

                100% {
                    transform: translateX(-50%);
                }
            }

            /* Responsive: maintain one row */
            @media (min-width:1400px) {
                .logo-track .client-item {
                    flex: 0 0 auto;
                }
            }
        </style>
        <!-- Industries We Serve Section End -->


        <!-- Growing Business -->
        <section>
            <div class="container-fluid py-4">
                <div class="container">
                    <h1 class="main-heading text-center fs-2">Proven Results for Growing Business</h1>
                    <p class="prove-content" style="font-size: 14px; margin-top: -15px;">
                        Tailored digital engineering solutions for high-growth and regulated
                        industries.
                    </p>
                </div>

                <div class="card_container container py-4">
                    <div class="row g-4">
                        <!-- CARD -->
                        <div class="col-12 col-md-6 col-lg d-flex">
                            <div class="card h-100 w-100 shadow-sm border-0 rounded-4">
                                <img src="https://digitechinfra.com/public/img/SAAS.png" class="card-img-top"
                                    alt="" />

                                <div class="card-body d-flex flex-column">
                                    <h6 class="pt-2 inter">
                                        We help SaaS founders build secure, scalable, investor-ready.
                                    </h6>

                                    <p class="card-text small inter">
                                        ✓ Multi-tenant architecture for growth <br>
                                        ✓ Automated CI/CD pipelines <br>
                                        ✓ 99.9% uptime and reliability
                                    </p>

                                    <div class="mt-auto text-center">
                                        <button class="butn"
                                            onclick="window.location.href='https://erp.cybersecure11.com/admin/authentication'">Explore
                                            Solutions →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg d-flex">
                            <div class="card h-100 w-100 shadow-sm border-0 rounded-4">
                                <img src="https://digitechinfra.com/public/img/FinTech.png" class="card-img-top"
                                    alt="" />

                                <div class="card-body d-flex flex-column">
                                    <h6 class="pt-2 inter">
                                        Secure, compliant, and high-performance financial and payment.
                                    </h6>

                                    <p class="card-texte small inter">
                                        ✓ End-to-end encryption <br>
                                        ✓ PCI-ready infrastructure <br>
                                        ✓ Fraud detection and monitoring

                                    </p>

                                    <div class="mt-auto text-center">
                                        <button class="butn"
                                            onclick="window.location.href='https://fbr.cybersecure11.com/login'">Explore
                                            Solutions →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg d-flex">
                            <div class="card h-100 w-100 shadow-sm border-0 rounded-4">
                                <img src="https://digitechinfra.com/public/img/HealthCare.png" class="card-img-top"
                                    alt="" />

                                <div class="card-body d-flex flex-column">
                                    <h6 class="pt-2 inter">
                                        Privacy-first cloud-based healthcare solutions for patient safety and
                                        operational efficiency.
                                    </h6>

                                    <p class="card-texte small inter">
                                        ✓ Secure patient data management <br>
                                        ✓ Interactive health dashboards <br>
                                        ✓ Reliable Telehealth systems
                                    </p>

                                    <div class="mt-auto text-center">
                                        <button class="butn"
                                            onclick="window.location.href='https://hmis.digitechinfra.com/site/login'">Explore
                                            Solutions →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg d-flex">
                            <div class="card h-100 w-100 shadow-sm border-0 rounded-4">
                                <img src="https://digitechinfra.com/public/img/Logistics.png" class="card-img-top"
                                    alt="" />

                                <div class="card-body d-flex flex-column">
                                    <h6 class="pt-2 inter">
                                        Systems designed for operational visibility and efficiency in real-time.
                                    </h6>

                                    <p class="card-texte small inter">
                                        ✓ Live tracking dashboards <br>
                                        ✓ Route and resource optimization <br>
                                        ✓ Data-driven inventory insights
                                    </p>

                                    <div class="mt-auto text-center">
                                        <button class="butn"
                                            onclick="window.location.href='https://lms.cybersecure11.com/login'">Explore
                                            Solutions →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg d-flex ">
                            <div class="card h-100 w-100 shadow-sm border-0 rounded-4 ">
                                <img src="https://digitechinfra.com/public/img/E-Commerceee.png" class="card-img-top"
                                    alt="" />

                                <div class="card-body d-flex flex-column">
                                    <h6 class="pt-2 inter">
                                        High-performance commerce platforms built for maximum conversion and
                                        scalability.
                                    </h6>

                                    <p class="card-texte small inter">
                                        ✓ Optimized checkout flows <br>
                                        ✓ Secure payment integration <br>
                                        ✓ Peak-traffic ready architecture

                                    </p>

                                    <div class="mt-auto text-center">
                                        <button class="butn"
                                            onclick="window.location.href='https://ecommerce.cybersecure11.com/'">Explore
                                            Solutions →</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- Why DigiTech Infra Section Str -->
        <section>
            <div class="container-fluid my-4">
                <div class="container digi py-4" style="background-color: #f2f4fa; border-radius: 50px;">
                    <div class="why">
                        <h2>Why Digitech Infra?</h2>
                    </div>
                    <div class="row">
                        <div class="col-12 col-md-6 col-lg-6 imaged">
                            <img src="https://www.digitechinfra.com/public/img/why.png" class="img-fluid"
                                alt="icon" />
                        </div>
                        <div class="col-12 col-md-6 col-lg-6 list m-auto">
                            <ul class="d-flex flex-column justify-content-center m-auto list-unstyled">
                                <li class="m-2" style="color: #030b31;">
                                    <img src="https://www.digitechinfra.com/public/img/circle-check.png"
                                        class="img-fluid pe-1 list-img-width" alt="icon" />
                                    Enterprise-grade security practices
                                </li>
                                <li class="m-2" style="color: #030b31;">
                                    <img src="https://www.digitechinfra.com/public/img/circle-check.png"
                                        class="img-fluid pe-1 list-img-width" alt="icon" />
                                    Dedicated offshore teams
                                </li>
                                <li class="m-2" style="color: #030b31;">
                                    <img src="https://www.digitechinfra.com/public/img/circle-check.png"
                                        class="img-fluid pe-1 list-img-width" alt="icon" />
                                    Transparent reporting
                                </li>
                                <li class="m-2" style="color: #030b31;">
                                    <img src="https://www.digitechinfra.com/public/img/circle-check.png"
                                        class="img-fluid pe-1 list-img-width" alt="icon" />
                                    Scalable cloud architecture
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Why DigiTech Infra Section End -->





        <!-- Certifications, Awards, Recognitions & Affiliations Section Start -->
        @include('partials.award');

        <!-- Certifications, Awards, Recognitions & Affiliations Section End -->

        <!-- Testimonial Section start here-->
        @include('partials.testimonial-section', ['hideForm' => true])
        <!-- Testimonial Section End here-->

        <!-- FAQs Section start here-->
        @include('faq')
        <!-- FAQs Section End here-->

        <!-- Ready to Scale Securely  Section Str-->
        <section>
            <div class="container-fluid py-4 my-5">
                <div class="container scale py-5 ">
                    <h1 class="main-heading text-white bricolage text-center">Ready to Scale Securely</h1>
                    <p class="scale-content inter">
                        Achieve high-performance results with AI-powered, custom-built solutions
                    </p>
                    <a href="{{ route('contact') }}" class="strategy-btn inter">
                        Book a Free Strategy Call
                    </a>
                </div>
            </div>
        </section>
        <!-- Ready to Scale Securely  Section End-->


        <!-- FOOTER SEC STR -->
        <footer>
            <div class="container-fluid footerback">
                <div class="container widthset">
                    <div class="footer-body pt-md-5 pt-4">
                        <div class="row mt-md-5 mt-4 gap-3 text-md-start text-center">
                            <div class="col-md-3 col-12 text-md-start text-center">
                                <img src=https://www.digitechinfra.com//public/img/digitech-infra-footer.png
                                    class="img-fluid" width="200" alt="">
                                <p class="footer-para mt-md-3 mt-4">
                                    hi-tech company which empowers the organizations digitally while providing
                                    competitively priced digital solutions.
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
                                        <a class="footerlinks" href="https://www.digitechinfra.com/about">About</a>
                                    </li>
                                </ul>
                                <ul class="ps-0">
                                    <li>
                                        <a class="footerlinks"
                                            href="https://www.digitechinfra.com/careers">Careers</a>
                                    </li>
                                </ul>
                                <ul class="ps-0">
                                    <li>
                                        <a class="footerlinks"
                                            href="https://www.digitechinfra.com/contact">Contact</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-2 col-sm-6 col-xs-6 text-md-start text-center">
                                <h4 class="footerheading">Services</h4>
                                <div class="linecolor text-md-start text-center"></div>
                                <ul class="ps-0 mt-md-3 mt-3">
                                    <li>
                                        <a class="footerlinks" href="https://www.digitechinfra.com/mobile-app">App
                                            Development</a>
                                    </li>
                                </ul>
                                <ul class="ps-0">
                                    <li>
                                        <a class="footerlinks"
                                            href="https://www.digitechinfra.com/web-development">Web
                                            Development</a>
                                    </li>
                                </ul>
                                <ul class="ps-0">
                                    <li>
                                        <a class="footerlinks"
                                            href="https://www.digitechinfra.com/digital-marketing">Digital
                                            Marketing</a>
                                    </li>
                                </ul>
                                <ul class="ps-0">
                                    <li>
                                        <a class="footerlinks"
                                            href="https://www.digitechinfra.com/cloud-service">Cloud
                                            Service</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-2 col-12 text-md-start text-center">
                                <h4 class="footerheading p-0">Other Services</h4>
                                <div class="linecolor text-md-start text-center"></div>

                                <ul class="ps-0 mt-md-3 mt-3">
                                    <li>
                                        <a class="footerlinks"
                                            href="https://www.digitechinfra.com/managed-hosting">Managed Hosting</a>
                                    </li>
                                </ul>
                                <ul class="ps-0">
                                    <li>
                                        <a class="footerlinks" href="https://www.digitechinfra.com/devops">DevOps
                                            Service</a>
                                    </li>
                                </ul>
                                <ul class="ps-0">
                                    <li>
                                        <a class="footerlinks" href="https://www.digitechinfra.com/client">Clients</a>
                                    </li>
                                </ul>
                                <ul class="ps-0">
                                    <li>
                                        <a class="footerlinks"
                                            href="https://www.digitechinfra.com/training/it">Partners</a>
                                    </li>
                                </ul>
                            </div>


                            <div class="col-md-2 col-12 text-md-start text-center ps-0">
                                <h4 class="footerheading p-0">Contact & Social</h4>
                                <div class="linecolor"></div>

                                <ul class="ps-0 mt-3 list-unstyled footer-contact">
                                    <li>
                                        <img src="https://www.digitechinfra.com/public/img/envelope.png"
                                            alt="email icon">

                                        <a href="mailto:info@digitechinfra.com"
                                            class="footerlinks text-decoration-none">
                                            info@digitechinfra.com
                                        </a>
                                    </li>

                                    <li class="mt-3">
                                        <img src="https://www.digitechinfra.com/public/img/phone.png"
                                            alt="phone icon">

                                        <a href="tel:+923176688855" class="footerlinks text-decoration-none">
                                            +92 317 6688855
                                        </a>
                                    </li>

                                    <li class="mt-3 footer-location">
                                        <img src="https://www.digitechinfra.com/public/img/location-dot.png"
                                            alt="icon">

                                        <p class="footerlinks mb-0">
                                            B-9, Commissioner Society Abul Hasan Isphahani Rd, Karachi, 75300
                                        </p>
                                    </li>
                                </ul>
                                <style>
                                    .footer-contact li {
                                        display: flex;
                                        align-items: flex-start;
                                        gap: 10px;
                                    }

                                    .footer-contact img {
                                        width: 18px;
                                        height: 18px;
                                        object-fit: contain;
                                        margin-top: 3px;
                                        /* 🔥 THIS fixes vertical alignment */
                                    }

                                    @media (max-width: 767px) {
                                        .footer-contact li {
                                            justify-content: center;
                                        }

                                        .footer-contact .footer-location {
                                            padding: 0px 75px !important;
                                        }

                                        .social-icons {
                                            justify-content: center;
                                        }
                                    }
                                </style>

                                <!-- ✅ Social Icons -->
                                <div class="d-flex gap-3 mt-3 social-icons">
                                    <a href="https://www.facebook.com/DigitechInfra" target="_blank"
                                        class="social-link">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>

                                    <a href="https://www.linkedin.com/company/digitechinfra" target="_blank"
                                        class="social-link">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>

                                    <a href="https://www.instagram.com/digitechinfra" target="_blank"
                                        class="social-link">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                </div>
                                <style>
                                    .social-icons {
                                        align-items: center;
                                    }

                                    .social-link i {
                                        font-size: 26px;
                                        /* same size for all */
                                        color: #fff;
                                        /* white icons */
                                        transition: transform 0.3s ease, opacity 0.3s ease;
                                    }

                                    .social-link i:hover {
                                        transform: scale(1.2);
                                        opacity: 0.8;
                                    }
                                </style>
                            </div>
                            <div class="greyline mt-md-4 mb-mb-5"></div>
                            <p class="text-center end-text">
                                © 2026 All Rights Reserved |
                                <a class="text-decoration-none text-white" href="https://www.digitechinfra.com">
                                    Digitech Infra</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- WhatsApp Floating Button -->
            <a class="whatsapp-btn" style="position: fixed;bottom: 22px; right: 22px;cursor: pointer;z-index: 999;"
                href="https://wa.me/923363777743?text=Hi, please share a quote. Thanks!" target="_blank">
                <img style=" width: 90px;" src="https://www.digitechinfra.com/public/img/get_in_touch.webp">
            </a>
        </footer>
        <!-- FOOTER SEC END -->
    </div>

    <!-- Bootstrap -->
    <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <!-- Lightbox -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"
        integrity="sha512-k2GFCTbp9rQU412BStrcD/rlwv1PYec9SNrkbQlo6RZCf75l6KcC3UwDY8H5n5hl4v77IDtIPwOk9Dqjs/mMBQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- HOME HERO SECTION BACKGROUND SCRIPT STR  -->
    <!-- HOME HERO SECTION BACKGROUND SCRIPT STR  -->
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

    <!--Start of Tawk.to Script-->
    <!--<script type="text/javascript">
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
    </script>-->
    <!--End of Tawk.to Script-->

    <!--lightbox script start-->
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
                dots[i].className = dots[i].className.replace(" active", "");
            }
            slides[slideIndex - 1].style.display = "block";
            dots[slideIndex - 1].className += " active";
            captionText.innerHTML = dots[slideIndex - 1].alt;
        }
    </script>
    <!--lightbox script end-->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- CAROUSEL  -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#award-carousel').slick({
                centerMode: true,
                centerPadding: '60px',
                slidesToShow: 3,
                infinite: true,
                speed: 600,
                autoplay: false,
                autoplaySpeed: 3000,
                arrows: true,
                dots: false,

                responsive: [

                    {
                        breakpoint: 1200,
                        settings: {
                            slidesToShow: 3,
                            centerPadding: '40px'
                        }
                    },

                    {
                        breakpoint: 992,
                        settings: {
                            slidesToShow: 1,
                            centerPadding: '30px',
                            centerMode: true
                        }
                    },

                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 1,
                            centerMode: true,
                            centerPadding: '60px',
                            arrows: true
                        }
                    },

                    {
                        breakpoint: 576,
                        settings: {
                            slidesToShow: 1,
                            centerMode: true,
                            arrows: true
                        }
                    }

                ]
            });
        });
    </script>
    <script>
        var balls = document.getElementsByClassName("ball");
        document.onmousemove = function() {
            var x = event.clientX * 50 / window.innerWidth + "%";
            var y = event.clientY * 50 / window.innerHeight + "%";
            //event.clientX => get the horizontal coordinate of the mouse
            //event.clientY => get the Vertical coordinate of the mouse
            //window.innerWidth => get the browser width
            //window.innerHeight => get the browser height

            for (var i = 0; i < 2; i++) {
                balls[i].style.left = x;
                balls[i].style.top = y;
                balls[i].style.transform = "translate(-" + x + ",-" + y + ")";
            }
        }
    </script>

    <!-- slick arrows -->
    <style>
        .slick-prev:before {
            content: "";
            font-family: 'FontAwesome';
            color: #181F44;
            font-size: 30px;
            margin-left: -40px;
        }

        .slick-next:before {
            content: "";
            font-family: 'FontAwesome';
            color: #181F44;
            font-size: 30px;
            margin-left: -80px;
        }
    </style>
    <!-- end -->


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

    </body>

    </html>