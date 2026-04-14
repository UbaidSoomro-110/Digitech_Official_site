@include('header')


<div class="wrapper mob-app-dev" style='overflow: visible;'>
    <!-- banner start -->
    <div class="container-fluid ban-back">
        <div class="row R-back mx-0">
            <p class="pro-H" style="font-size: calc(2rem + 1vw);">Mobile App Development</p>
            <p class="pro-crumb">
                <a class="heading-tags" href="{{ route('home') }}">Home </a>
                <i class="fa-solid fa-angles-right" style="color: #66CCFF;"></i>
                <a class="heading-tags" href="{{ route('service') }}"> Service </a>
                <i class="fa-solid fa-angles-right" style="color: #66CCFF;"></i>
                <a class="heading-tags" href="{{ route('mobile-app') }}"> Mobile App Development </a>
            </p>
        </div>
    </div>
    <!-- banner end -->


    <!-- <h1>ahmed</h1> -->

    <!-- CTA -->
    <section class="cta container-fluid py-2">
        <div class="container px-lg-5">
            <div class="row row-cols-lg-2 g-2 mb-3 mt-lg-5 px-lg-5 px-2 flex-wrap-reverse">
                <div class="cta-content d-flex flex-column align-items-center align-items-sm-start text-center">
                    <p class="text-primary text-center text-md-start mb-2">Get Top-notch, Extensively, Innovative Mobile
                        App Solution By Us.</p>
                    <h2 class="text-center text-md-start">Mobile App Development <span
                            class="c-primary text-primary-emphasis d-inline d-lg-block">Digitally</span></h2>
                    <p>As a leading mobile app development agency, we research your idea and convert it into a
                        profitable solution for you. At CodesOrbit, we are committed to bringing these ideas to life by
                        using technology to streamline processes and bring clarity to raw concepts.</p>
                    <p>Our mobile app developers can develop a lot of tricky applications like B2B, Online Shopping,
                        Classifieds, Location Tracking, Hotel / Order Or Services Booking System, Live Stream, Live
                        Chat, Taxi service, Business Applications and much more..</p>
                    <p>Our team with the best UI-UX designers, code writers, testers and strategists is there to build
                        an app for your business.</p>
                    <button class="cta-btn mb-4 py-3 px-2 border-0 btn-blue">Lets develop your app</button>
                </div>
                <div class="cta-img">
                    <img src="{{ asset('img/cta-img.png') }}" alt="" class="img-fluid" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="services-1 container-fluid py-lg-5 my-5">
        <div class="services-1-bg mb-lg-5"></div>
        <a href="#servicesSection1"
            class="move-to-services-btn out-of-view position-absolute start-50 p-3 rounded-circle btn-blue"
            role="button"><i class="fa-solid fa-chevron-down fs-3"></i></a>
        <div class="container px-lg-5 py-5">
            <div class="ps-lg-5 pt-5" id="servicesSection1">
                <div class="services-1-hero mx-auto mx-lg-5 py-5 w-75">
                    <p class="text-danger text-center text-md-start">Awesome Services</p>
                    <h2 class="text-center text-md-start">Partner with us to build <span
                            class="d-inline d-lg-block"><span class="c-primary text-primary-emphasis">Exceptional</span>
                            mobile apps</span></h2>
                </div>
                <div
                    class="row gy-4 gx-5 justify-content-center justify-content-lg-end services-1-cards-wrapper ps-lg-5 mx-4 mx-sm-0">
                    <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4">
                        <div class="card shadow-sm p-4 border-0 rounded-4">
                            <div class="card-body p-0 pb-5 overflow-hidden">
                                <img src="{{ asset('img/android-yellow.png')}}"
                                    class="img-fluid services-icon ms-1 mb-1" alt="" loading="lazy">
                                <h3 class="card-title ms-3 fs-5">Android App Development</h3>
                                <div class="card-text pt-3">We keep your apps and their features up to date, wrangle the messiest legacy code, bring it in line with standards, and keep it functional, fast, and secure.</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4">
                        <div class="card shadow-sm p-4 border-0 rounded-4">
                            <div class="card-body p-0 pb-5 overflow-hidden">
                                <img src="{{ asset('img/gear-tick-orange.png')}}"
                                    class="img-fluid services-icon ms-1 mb-1" alt="" loading="lazy">
                                <h3 class="card-title ms-3 fs-5">Extensions & maintenance</h3>
                                <div class="card-text pt-3">Our wide range of expertise integrates well with native operating system capabilities. We have successfully collaborated on 2D and 3D android & iOS apps, mobile games, and much more.</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4">
                        <div class="card shadow-sm p-4 border-0 rounded-4">
                            <div class="card-body p-0 pb-5 overflow-hidden">
                                <img src="{{ asset('img/apple-purple.png')}}" class="img-fluid services-icon ms-1 mb-1"
                                    alt="" loading="lazy">
                                <h3 class="card-title ms-3 fs-5">Specialist iOS developers</h3>
                                <div class="card-text pt-3">We house multidisciplinary iOS development teams to support all your technical requirements under one roof.</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>


    <!-- Showcase -->
    <section class="showcase-section container-fluid mt-4 my-lg-5">
        <div class="row py-4 py-lg-5 my-lg-5 mx-0 flex-column">
            <div class="showcase-hero d-flex flex-column align-items-center mb-lg-5 pb-3">
                <p class="text-primary">Reach Every Mobile User In The World</p>
                <h2 class="showcase-title">Some of Our Best <span class="c-primary text-primary-emphasis">Mobile</span>
                    Apps</h2>
            </div>

            <div id="showcaseCarousel" class="carousel slide px-0" data-bs-ride="carousel">
                <div class="carousel-indicators z-3">
                    <button type="button" data-bs-target="#showcaseCarousel" data-bs-slide-to="0"
                        class="btn-blue rounded-circle active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#showcaseCarousel" data-bs-slide-to="1"
                        class="btn-blue rounded-circle" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#showcaseCarousel" data-bs-slide-to="2"
                        class="btn-blue rounded-circle" aria-label="Slide 3"></button>
                    <!-- <button type="button" data-bs-target="#showcaseCarousel" data-bs-slide-to="3"
                        class="btn-blue rounded-circle" aria-label="Slide 4"></button> -->
                </div>
                <div class="carousel-inner h-100">
                    <div class="carousel-item active h-100">
                        <img src="{{ asset('img/car-1-bg.png')}}"
                            class="position-absolute d-block w-100 h-100 object-fit-cover" alt="..." loading="lazy">
                        <div class="carousel-caption container h-100 py-5 z-2">
                            <div class="row row-cols-lg-2 align-items-center flex-wrap h-100 py-5">
                                <div
                                    class="caption-content d-flex flex-column text-center align-items-center align-items-lg-start">
                                    <div class="caption-title d-flex align-items-center gap-2">
                                        <img src="{{ asset('img/car-1-ico.png')}}" alt=""
                                            style='background-color: black; border-radius: 0.25em; padding: 0.1em'>
                                        <h2 class="text-dark fw-bold mb-0">PhoneEatsFirst<h2>
                                                <h5 class="text-secondary fw-bold mb-0">(USA)</h5>
                                    </div>
                                    <p class="caption-text text-start pt-4 text-center text-lg-start">is a
                                        photo-inspired restaurant review platform that enhances the dining out
                                        experience for restaurant goers + restaurant owners alike. By merging the best
                                        features of social media and restaurant review apps, PhoneEatsFirst addresses
                                        many of the complex challenges faced by those in the restaurant industry and bar
                                        scene, saving them time + money while improving the overall customer experience.
                                    </p>
                                    <a href="/public/img/Digitech-Infra-profile-2025.pdf" download
                                        class="caption-btn btn-blue px-4 py-2 mt-5 text-decoration-none">See Case
                                        Study</a>
                                </div>
                                <div
                                    class="caption-img d-flex justify-content-center order-first order-lg-2 align-items-center">
                                    <img src="{{ asset('img/car-1.png')}}" class="img-fluid" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item h-100">
                        <img src="{{ asset('img/car-2-bg.png')}}"
                            class="position-absolute d-block w-100 h-100 object-fit-cover" alt="..." loading="lazy">
                        <div class="carousel-caption container h-100 py-5 z-2">
                            <div class="row row-cols-lg-2 align-items-center flex-wrap h-100 py-5">
                                <div
                                    class="caption-content d-flex flex-column text-center align-items-center align-items-lg-start">
                                    <div class="caption-title d-flex align-items-center gap-2">
                                        <img src="{{ asset('img/car-2-ico.png')}}" alt="">
                                        <span class="d-flex flex-column align-items-start">
                                            <h2 class="text-dark fw-bold mb-0">HealthSolutions</h2>
                                            <h5 class="text-secondary fw-medium mb-0">An App Hospital</h5>
                                        </span>
                                        <h5 class="text-secondary fw-bold mb-0">(Pakistan)</h5>
                                    </div>
                                    <p class="caption-text text-start pt-4 text-center text-lg-start">The first virtual
                                        hospital of the world delivering complete ABCD of health to the doorstep of the
                                        end users. It is actually a market place for the existing hospitals, labs,
                                        pharmacies and other such vendors related to health care to show case their
                                        products and increases their outreach across the borders.</p>
                                    <a href="/public/img/Digitech-Infra-profile-2025.pdf" download
                                        class="caption-btn btn-blue px-4 py-2 mt-5 text-decoration-none">See Case
                                        Study</a>
                                </div>
                                <div
                                    class="caption-img d-flex justify-content-center order-first order-lg-2 align-items-center">
                                    <img src="{{ asset('img/car-2.png')}}" class="img-fluid" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="carousel-item h-100">
                        <img src="{{ asset('img/car-1-bg.png')}}"
                            class="position-absolute d-block w-100 h-100 object-fit-cover" alt="..." loading="lazy">
                        <div class="carousel-caption container h-100 py-5 z-2">
                            <div class="row row-cols-lg-2 align-items-center flex-wrap h-100 py-5">
                                <div
                                    class="caption-content d-flex flex-column text-center align-items-center align-items-lg-start">
                                    <div class="caption-title d-flex align-items-center gap-2">
                                        <img src="{{ asset('img/car-1-ico.png')}}" alt=""
                                            style='background-color: black; border-radius: 0.25em; padding: 0.1em'>
                                        <h2 class="text-dark fw-bold mb-0">PhoneEatsFirst</h2>
                                        <h5 class="text-secondary fw-bold mb-0">(USA)</h5>
                                    </div>
                                    <p class="caption-text text-start pt-4 text-center text-lg-start">is a
                                        photo-inspired restaurant review platform that enhances the dining out
                                        experience for restaurant goers + restaurant owners alike. By merging the best
                                        features of social media and restaurant review apps, PhoneEatsFirst addresses
                                        many of the complex challenges faced by those in the restaurant industry and bar
                                        scene, saving them time + money while improving the overall customer experience.
                                    </p>
                                    <a href="{{ route('contact') }}"
                                        class="caption-btn btn-blue px-4 py-2 mt-5 text-decoration-none">See Case
                                        Study</a>
                                </div>
                                <div
                                    class="caption-img d-flex justify-content-center order-first order-lg-2 align-items-center">
                                    <img src="{{ asset('img/car-1.png')}}" class="img-fluid" alt="">
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <div class="carousel-item h-100">
                        <img src="{{ asset('img/car-2-bg.png')}}"
                            class="position-absolute d-block w-100 h-100 object-fit-cover" alt="..." loading="lazy">
                        <div class="carousel-caption container h-100 py-5 z-2">
                            <div class="row row-cols-lg-2 align-items-center flex-wrap h-100 py-5">
                                <div
                                    class="caption-content d-flex flex-column text-center align-items-center align-items-lg-start">
                                    <div class="caption-title d-flex align-items-center gap-2">
                                        <img src="{{ asset('img/car-2-ico.png')}}" alt="">
                                        <h2 class="text-dark fw-bold mb-0">Usit</h2>
                                        <h5 class="text-secondary fw-bold mb-0">(USA)</h5>
                                    </div>
                                    <p class="caption-text text-start pt-4 text-center text-lg-start">Usit connects
                                        households to college students, creating more opportunities for students and
                                        more possibilities for parents. Usit is currently available in Atlanta and
                                        provides babysitters from several educational institutions.</p>
                                    <a href="/public/img/Digitech-Infra-profile-2025.pdf" download
                                        class="caption-btn btn-blue px-4 py-2 mt-5 text-decoration-none">See Case
                                        Study</a>
                                </div>
                                <div
                                    class="caption-img d-flex justify-content-center order-first order-lg-2 align-items-center">
                                    <img src="{{ asset('img/car-3.png')}}" class="img-fluid" alt=""
                                        style="padding-bottom: 7px">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Process -->
    <section class="process container-fluid my-3"
        style="background: url({{ asset('img/applaunch-bg.png')}}) no-repeat top 70% left 70%;">
        <div class="container-md py-3">
            <div class="process-hero mb-3 text-center px-3 px-sm-5">
                <h2 class='mb-2'>Journey from App Idea Generation to <span class="d-inline d-lg-block"><span
                            class="c-primary text-primary-emphasis">App Launch</span> With Us</span></h2>
                <small>Every entrepreneur’s dream is to build a product that solves a real world problem. We have our
                    eye on it. <span class="d-inline d-lg-block">That’s why we’ve developed a handy process on how to
                        get from app idea to launch day.</span></small>
            </div>
            <div class="process-wrapper py-0 py-lg-5 pe-xxl-5">
                <div
                    class="row g-3 pe-xl-5 me-xl-3 me-xxl-5 mx-1 mx-md-4 mx-sm-0 justify-content-center justify-content-md-start">
                    <div class="col-12 col-sm-6 col-lg-4 my-3">
                        <div class="card shadow p-3 border-0 h-100 ">
                            <div class="card-body pb-3 overflow-hidden">
                                <img src="{{ asset('img/idea-ico.png')}}" class="img-fluid services-icon ms-1 mb-2"
                                    alt="" loading="lazy">
                                <h3 class="card-title ms-3 fs-5">Idea Incubation & Validation</h3>
                                <div class="card-text pt-3">Starting a new venture is a long journey, and you need all
                                    the inspiration and support that you can get. Ideas can spring from a variety of
                                    sources – a conversation might change the way you see the world. We help
                                    entrepreneurs and enterprises nurture ideas into apps.</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-4 my-3">
                        <div class="card shadow p-3 border-0 h-100">
                            <div class="card-body pb-3 overflow-hidden">
                                <img src="{{ asset('img/proto-ico.png')}}" class="img-fluid services-icon ms-1 mb-2"
                                    alt="" loading="lazy">
                                <h3 class="card-title ms-3 fs-5">Prototype Product Strategy</h3>
                                <div class="card-text pt-3">The way products are built is changing. Product designers
                                    are increasingly working with developers across different platforms to release
                                    better versions. We are a team of product thinkers, designers, developers, and
                                    growth hackers on a mission to chart a user friendly product strategy.</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-4 my-3">
                        <div class="card shadow p-3 border-0 h-100">
                            <div class="card-body pb-3 overflow-hidden">
                                <img src="{{ asset('img/ui-ux-ico.png')}}" class="img-fluid services-icon ms-1 mb-2"
                                    alt="" loading="lazy">
                                <h3 class="card-title ms-3 fs-5">Mobile UI/UX Design</h3>
                                <div class="card-text pt-3">Great Mobile UI-UX interfaces make our software the best out
                                    there. We’re passionate about creating usable, helpful tools that save you time and
                                    effort. Not only are they functional, our interfaces are easy to use. Our designs
                                    are simple and streamlined for ease of use.</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-4 my-3">
                        <div class="card shadow p-3 border-0 h-100">
                            <div class="card-body pb-3 overflow-hidden">
                                <img src="{{ asset('img/android-ico.png')}}" class="img-fluid services-icon ms-1 mb-2"
                                    alt="" loading="lazy">
                                <h3 class="card-title ms-3 fs-5">Android App Development</h3>
                                <div class="card-text pt-3">We are here to make deployment easy for you. We know how
                                    important it is to get your project deployed correctly, so that the work behind it
                                    shines accordingly. We help you get all of your projects on the road so you can
                                    start focusing on what matters most.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-4 my-3">
                        <div class="card shadow p-3 border-0 h-100">
                            <div class="card-body pb-3 overflow-hidden">
                                <img src="{{ asset('img/android-ico-2.png')}}" class="img-fluid services-icon ms-1 mb-2"
                                    alt="" loading="lazy">
                                <h3 class="card-title ms-3 fs-5">Optimize Application Growth</h3>
                                <div class="card-text pt-3">This is a crucial part of a successful app launch. Think of
                                    these as a sure shot way of improving your application conversions. Why? Because
                                    unless you track your activities, you’ll never truly know if your efforts are
                                    successful. We help prevent errors, bugs reach your target audience.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Services 2 -->
    <section class="services-2 container-fluid py-2 py-lg-5">
        <div class="container my-5 pb-4">
            <div class="services-2-hero pb-3 pb-lg-5 px-3 px-sm-5">
                <p class="text-uppercase text-center text-primary">Industry We Serve</p>
                <h2 class="text-center">Our <span class="c-primary text-primary-emphasis">Mobile Application
                        Development</span> <span class="d-inline d-lg-block"><span
                            class="c-primary text-primary-emphasis">Services</span> For Different Industries</span></h2>
            </div>
            <div
                class="row services-2-cards-wrapper row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 row-gap-4 pb-0 pb-lg-5">
                <div class="">
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow">
                        <img src="{{ asset('img/healthcare-ico.svg')}}" alt="" class="w-50">
                        <p class="mb-0 text-center">Healthcare</p>
                    </div>
                </div>
                <div class="">
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow">
                        <img src="{{ asset('img/ecommerce-ico.svg')}}" alt="" class="img-fluid services-2-icon w-50">
                        <p class="mb-0 text-center">eCommerce</p>
                    </div>
                </div>
                <div class="">
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow">
                        <img src="{{ asset('img/education-ico.svg')}}" alt="" class="w-50">
                        <p class="mb-0 text-center">Education</p>
                    </div>
                </div>
                <div class="">
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow">
                        <img src="{{ asset('img/banking-ico.svg')}}" alt="" class="w-50">
                        <p class="mb-0 text-center">Banking</p>
                    </div>
                </div>
                <div class="">
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow">
                        <img src="{{ asset('img/lifestyle-ico.svg')}}" alt="" class="w-50">
                        <p class="mb-0 text-center">Lifestyle</p>
                    </div>
                </div>
                <div class="">
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow">
                        <img src="{{ asset('img/sports-ico.svg')}}" alt="" class="w-50">
                        <p class="mb-0 text-center">Sports</p>
                    </div>
                </div>
                <div class="">
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow">
                        <img src="{{ asset('img/food-ico.svg')}}" alt="" class="w-50">
                        <p class="mb-0 text-center">Food & Restaurants</p>
                    </div>
                </div>
                <div class="">
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow">
                        <img src="{{ asset('img/travel-ico.svg')}}" alt="" class="w-50">
                        <p class="mb-0 text-center">Travel</p>
                    </div>
                </div>
                <div class="">
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow">
                        <img src="{{ asset('img/social-ico.svg')}}" alt="" class="w-50">
                        <p class="mb-0 text-center">Social</p>
                    </div>
                </div>
                <div class="">
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow">
                        <img src="{{ asset('img/entertainment-ico.svg')}}" alt="" class="w-50">
                        <p class="mb-0 text-center">Entertainment</p>
                    </div>
                </div>
                <div class="">
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow">
                        <img src="{{ asset('img/game-ico.svg')}}" alt="" class="w-50">
                        <p class="mb-0 text-center">Game</p>
                    </div>
                </div>
                <div class="">
                    <div
                        class="card h-100 mx-auto p-3 rounded-4 d-flex flex-column flex-shrink-1 align-items-center justify-content-evenly border-0 shadow">
                        <img src="{{ asset('img/transportation-ico.svg')}}" alt="" class="w-50">
                        <p class="mb-0 text-center">Transportation</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Third Party Integration Section Str  -->


    <style>
        /* Custom styles to match Figma */
        .integration-section h3 {
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 30px;
        }

        .splide__slide {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .api-label {
            margin-top: 15px;
            font-size: 14px;
            color: #333;
            font-weight: 500;
        }

        /* Logo container to keep heights consistent */
        .logo-wrapper {
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Reduce slide width and spacing on small screens */
        @media (max-width: 480px) {

            #splideBootstrap .splide__slide,
            #eco-app-int .splide__slide,
            #crm-int-api .splide__slide {
                width: auto !important;
                /* allow slide to shrink */
                flex: 0 0 auto;
                /* no forced width */
            }

            .logo-wrapper {
                height: 60px;
                /* optional: reduce logo container height */
            }

            .api-label {
                margin-top: 5px;
                /* optional: reduce label spacing */
                font-size: 12px;
            }
            .splide__pagination{
                bottom: -30px;
            }
        }
    </style>

    <section class="integration-section">
        <div class="container my-5 py-4">

            <div class="mb-5">
                <h3 class="text-start">Third Party Integrations</h3>
                <div id="splideBootstrap" class="splide">
                    <div class="splide__track">
                        <ul class="splide__list">
                            <li class="splide__slide">
                                <div class="logo-wrapper"><img
                                        src="https://www.digitechinfra.com/public//img/uber-api.avif"
                                        style="width: 70px;"></div>
                                <span class="api-label">Uber API</span>
                            </li>
                            <li class="splide__slide">
                                <div class="logo-wrapper"><img
                                        src="https://www.digitechinfra.com/public/img/map-api.png" style="width: 60px;">
                                </div>
                                <span class="api-label">Google Maps API</span>
                            </li>
                            <li class="splide__slide">
                                <div class="logo-wrapper"><img
                                        src="https://www.digitechinfra.com/public/img/facebook-api.png"
                                        style="width: 70px;"></div>
                                <span class="api-label">Facebook API</span>
                            </li>
                            <li class="splide__slide">
                                <div class="logo-wrapper"><img
                                        src="https://www.digitechinfra.com/public/img/skyscanner-api.png"
                                        style="width: 90px;"></div>
                                <span class="api-label">Skyscanner API</span>
                            </li>
                            <li class="splide__slide">
                                <div class="logo-wrapper"><img
                                        src="https://www.digitechinfra.com/public/img/booking-api.png"
                                        style="width: 70px;"></div>
                                <span class="api-label">Booking API</span>
                            </li>
                            <li class="splide__slide">
                                <div class="logo-wrapper"><img
                                        src="https://www.digitechinfra.com/public/img/spoonacular-api.avif"
                                        style="width: 70px;"></div>
                                <span class="api-label">Spoonacular API</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <hr class="my-5" style="opacity: 0.1;">

            <div class="mb-5">
                <h3 class="text-start">E-Commerce App Integrations</h3>
                <div id="eco-app-int" class="splide">
                    <div class="splide__track">
                        <ul class="splide__list">
                            <li class="splide__slide">
                                <div class="logo-wrapper"><img
                                        src="https://www.digitechinfra.com/public/img/shopify-api.webp"
                                        style="width: 70px;"></div>
                                <span class="api-label">Shopify API</span>
                            </li>
                            <li class="splide__slide">
                                <div class="logo-wrapper"><img
                                        src="https://www.digitechinfra.com/public/img/magento-api.png"
                                        style="width: 75px;"></div>
                                <span class="api-label">Magento API</span>
                            </li>
                            <li class="splide__slide">
                                <div class="logo-wrapper"><img
                                        src="https://www.digitechinfra.com/public/img/woocommerce-api.png"
                                        style="width: 90px;"></div>
                                <span class="api-label">WooCommerce API</span>
                            </li>
                            <li class="splide__slide">
                                <div class="logo-wrapper"><img
                                        src="https://www.digitechinfra.com/public/img/walmart-api.jpg"
                                        style="width: 90px;"></div>
                                <span class="api-label">Walmart API</span>
                            </li>
                            <li class="splide__slide">
                                <div class="logo-wrapper"><img
                                        src="https://www.digitechinfra.com/public/img/bigcommerce-api.png"
                                        style="width: 80px;"></div>
                                <span class="api-label">BigCommerce API</span>
                            </li>
                            <li class="splide__slide">
                                <div class="logo-wrapper"><img
                                        src="https://www.digitechinfra.com/public/img/Etsy_etsy.png"
                                        style="width: 70px;"></div>
                                <span class="api-label">Etsy API</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <hr class="my-5" style="opacity: 0.1;">

            <div class="mb-5">
                <h3 class="text-start">CRM Integrations For Mobile App</h3>
                <div id="crm-int-api" class="splide">
                    <div class="splide__track">
                        <ul class="splide__list">
                            <li class="splide__slide">
                                <div class="logo-wrapper"><img
                                        src="https://www.digitechinfra.com/public/img/sugar_can_icon.png"
                                        style="width: 60px;"></div>
                                <span class="api-label">SugarCRM API</span>
                            </li>
                            <li class="splide__slide">
                                <div class="logo-wrapper"><img
                                        src="https://www.digitechinfra.com/public/img/agile-crm-api.png"
                                        style="width: 60px;"></div>
                                <span class="api-label">AgileCRM API</span>
                            </li>
                            <li class="splide__slide">
                                <div class="logo-wrapper"><img
                                        src="https://www.digitechinfra.com/public/img/zendesk-crm-api.png"
                                        style="width: 70px;"></div>
                                <span class="api-label">Zendesk Sell API</span>
                            </li>
                            <li class="splide__slide">
                                <div class="logo-wrapper"><img
                                        src="https://www.digitechinfra.com/public/img/centrium-crm-api.png"
                                        style="width: 60px;"></div>
                                <span class="api-label">Centrium CRM API</span>
                            </li>
                            <li class="splide__slide">
                                <div class="logo-wrapper"><img
                                        src="https://www.digitechinfra.com/public/img/salesforce_crm_api.webp"
                                        style="width: 70px;"></div>
                                <span class="api-label">Salesforce CRM API</span>
                            </li>
                            <li class="splide__slide">
                                <div class="logo-wrapper"><img
                                        src="https://www.digitechinfra.com/public/img/zoho_crm_api.webp"
                                        style="width: 70px;"></div>
                                <span class="api-label">Zoho CRM API</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </section>


    <!-- Third Party Integration Section End  -->


    <!-- ADDRESS SECTION STR  -->
    <section>
        <div class="container bg-addr py-5 my-5">
            <div class="row mb-5">
                <div class="col-12 col-md-6 col-lg-6 m-auto my-3">
                    <div class="row m-auto align-items-center">
                        <div class="col-3 text-center">
                            <div>
                                <img src="https://www.digitechinfra.com/public/img/USA.png" alt="" class="img-fluid"
                                    style="height: 104px" />
                            </div>
                        </div>
                        <div class="col-9">
                            <div>
                                <h3 class="fw-bolder card-title" style="color: #2b3690">
                                    USA
                                </h3>
                                <p class="fw-semibold text-black py-2">
                                    8078 Potter Place Elkridge MD 21075 USA +1 443 7764789
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-6 m-auto my-3">
                    <div class="row m-auto align-items-center">
                        <div class="col-3 text-center">
                            <div>
                                <img src="https://www.digitechinfra.com/public/img/UK.png" alt="" class="img-fluid"
                                    style="height: 104px" />
                            </div>
                        </div>
                        <div class="col-9">
                            <div>
                                <h3 class="fw-bolder card-title" style="color: #2b3690">
                                    UK
                                </h3>
                                <p class="fw-semibold text-black py-2">
                                    Suite 1149 Unit 3A, 34-35 Hatton Garden, Holborn, London
                                    EC1N 8DX UK +44 7827 077120
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-6 m-auto my-3">
                    <div class="row m-auto align-items-center">
                        <div class="col-3 text-center">
                            <div>
                                <img src="https://www.digitechinfra.com/public/img/Türkiye.png" alt="" class="img-fluid"
                                    style="height: 104px" />
                            </div>
                        </div>
                        <div class="col-9">
                            <div>
                                <h3 class="fw-bolder card-title" style="color: #2b3690">
                                    Türkiye
                                </h3>
                                <p class="fw-semibold text-black py-2">
                                    Küçükcekmece - İstanbul, Türkiye +90 53 497 38331
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-6 m-auto my-3">
                    <div class="row m-auto align-items-center">
                        <div class="col-3 text-center">
                            <div>
                                <img src="https://www.digitechinfra.com/public/img/Pakistan.png" alt=""
                                    class="img-fluid" style="height: 104px" />
                            </div>
                        </div>
                        <div class="col-9">
                            <div>
                                <h3 class="fw-bolder card-title" style="color: #2b3690">
                                    Pakistan
                                </h3>
                                <p class="fw-semibold text-black py-2">
                                    ST-42, YDC, Abul Asar Hafeez Jalandhari Road, Gulistan e
                                    Johar Block 15 Karachi +92 (21) 38898330
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-6 my-3">
                    <div class="row m-auto align-items-center">
                        <div class="col-3 text-center">
                            <div>
                                <img src="https://www.digitechinfra.com/public/img/UAE.png" alt="" class="img-fluid"
                                    style="height: 104px" />
                            </div>
                        </div>
                        <div class="col-9">
                            <div>
                                <h3 class="fw-bolder card-title" style="color: #2b3690">
                                    UAE
                                </h3>
                                <p class="fw-semibold text-black py-2">
                                    Office# F-20 ALSUAIDI, Al Mararr, Dubai +971 52 577 5138
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ADDRESS SECTION END  -->



    <!-- Tell us about your project Section Str  -->
    @include('contact_form')
    <!-- Tell us about your project Section End  -->

</div>

<script>
    const button = document.querySelector('.move-to-services-btn');
    const targetSection = document.querySelector('.services-1');
    let isScrolling;
    window.addEventListener('scroll', () => {
        const buttonRect = button.getBoundingClientRect();
        const targetRect = targetSection.getBoundingClientRect();

        const buttonCenter = buttonRect.top + buttonRect.height / 2;
        // console.log(targetRect.top, window.innerHeight)
        if (Math.round(targetRect.top) >= Math.round(window.innerHeight - 25)) {
            button.classList.add('out-of-view');
        } else {
            button.classList.remove('out-of-view');
        }
    });
</script>


<!-- thirparty app design and crousel  Script here-->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const commonOptions = {
            type: 'loop',
            drag: 'free',
            focus: 'center',
            perPage: 6,
            gap: '20px',
            arrows: true, // Arrows rahenge
            pagination: false, // Isse DOTS khatam ho jayenge
            autoScroll: {
                pauseOnHover: true,
                pauseOnFocus: false,
                rewind: false,
                speed: 1
            },
            breakpoints: {
                1200: {
                    perPage: 5
                },
                992: {
                    perPage: 4
                },
                768: {
                    perPage: 3
                },
                480: {
                    perPage: 2
                },
            }
        };

        // Teeno carousels ko initialize karein
        new Splide('#splideBootstrap', commonOptions).mount(window.splide.Extensions);
        new Splide('#eco-app-int', commonOptions).mount(window.splide.Extensions);
        new Splide('#crm-int-api', commonOptions).mount(window.splide.Extensions);
    });
</script>

@include('footer_old')