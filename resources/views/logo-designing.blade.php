@include ('header');

<!-- banner start -->
<div class="wrapper">
    <div class="container-fluid ban-back">
        <div class="row R-back">
            <p class="pro-H">Logo Designing</p>
            <p class="pro-crumb">
                <a class="heading-tags" href="{{ route('home') }}">Home </a>
                <i class="fa-solid fa-angles-right" style="color: #66CCFF;"></i>
                <!-- <a class="heading-tags" href="{{ route('service') }}"> Services</a>
                <i class="fa-solid fa-angles-right" style="color: #66CCFF;"></i> -->
                <a class="heading-tags" href="{{ route('logo-designing') }}">Logo Designing</a>
            </p>
        </div>
    </div>
    <!-- banner end -->


    <!-- Elevate Your Brand SECTION Start -->
    <!-- Style for Media Queries -->
    <style>
        /* Default for Mobile and Tablet (Equal Padding) */
        .brand-section-wrapper {
            padding: 40px 20px;
        }

        .text-content-box {
            padding: 15px;
            margin-top: 0px;
            /* Removed on mobile */
        }

        /* Desktop View (Web) */
        @media (min-width: 1024px) {
            .brand-section-wrapper {
                padding: 80px 0px 80px 7% !important; 
                /* 10% padding-left as requested */
            }

            .text-content-box {
                padding-left: 80px !important;
                /* Specific desktop padding */
                margin-top: 70px !important;
                /* Specific desktop margin */
            }
        }
    </style>

    <!-- Elevate Your Brand SECTION Start -->
    <section class="brand-section-wrapper"
        style="background-color: #ffffff; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; box-sizing: border-box; overflow: hidden; display: flex; justify-content: center;">

        <div style="display: flex; align-items: center; flex-wrap: wrap; width: 100%; max-width: 1400px; gap: 0;">

            <!-- Left Side: Text Content -->
            <div class="text-content-box text-center text-md-start" style="flex: 1 1 380px; max-width: 500px; box-sizing: border-box;">
                <!-- Main Heading -->
                <h1
                    style="color: #2B3690; font-weight: 800; font-size: 36px; line-height: 1.15; margin: 0 0 25px 0; letter-spacing: -0.5px;">
                    Elevate Your Brand with<br>Stunning Logo Designs
                </h1>

                <!-- Sub Heading -->
                <h2 style="color: #000000; font-weight: 700; font-size: 15px; margin: 0 0 12px 0; line-height: 1.4;">
                    Tailored Solutions for Your Unique Business Needs
                </h2>

                <!-- Paragraph -->
                <p style="color: #444444; font-size: 13.5px; line-height: 1.6; margin: 0; max-width: 440px;">
                    At Digitech Infra, we specialize in crafting dynamic and memorable logos that leave lasting
                    impressions.
                    Let us bring your vision to life with creativity, precision, and unmatched professionalism.
                </p>
            </div>

            <!-- Right Side: Image -->
            <div
                style="flex: 1.5 1 500px; display: flex; justify-content: center; align-items: center; box-sizing: border-box;">
                <img src="{{ asset('img/Elevate Your Brand with Stunning Logo Designs.png') }}"
                    alt="Logo Design Illustration"
                    style="width: 100%; height: auto; max-width: 780px; display: block; object-fit: contain;">
            </div>

        </div>
    </section>
    <!-- Elevate Your Brand SECTION End -->

    <!-- Where Vision Meets Identity SECTION Str -->
    <section>
    <div class="container py-lg-5">
        <!-- Flex container replaces 'row' -->
        <div class="d-flex flex-column flex-lg-row align-items-center justify-content-center min-vh-50">

            <!-- Illustration Wrapper (replaces col) -->
            <div class="w-100 w-lg-50 text-center mb-5 mb-lg-0 px-3">
                <!-- Using your image path -->
                <img src="{{ asset('img/Where Vision Meets Identity.png') }}"
                     alt="Identity Illustration"
                     class="img-fluid w-100 w-sm-75 w-md-50 mx-auto" style="margin-top: -20px">
            </div>

            <!-- Content Wrapper (replaces col) -->
            <div class="w-100 w-lg-50 ps-lg-5 px-3 text-center text-md-start">
                <!-- Main Headline -->
                <h1 class="fw-bold mb-4" style="color: #2b3690; font-size: calc(1rem + 1.2vw); letter-spacing: -0.5px;">
                    Where Vision Meets Identity
                </h1>

                <!-- Sub Headline -->
                <p class="fw-bold text-dark mb-3 lh-sm" style="font-size: 1rem; max-width: 500px;">
                    Crafting Logos That Speak Your Brand's Story and Leave an Unforgettable Impression.
                </p>

                <!-- Description Paragraph -->
                <p class="mb-0 lh-base" style="font-size: 1rem; color: #444; max-width: 480px;">
                    A logo is not just a design it's a powerful emblem that captures
                    your brand's essence, reflects its values, and speaks volumes
                    about your organization.
                </p>
            </div>

        </div>
    </div>
</section>
    <!-- Where Vision Meets Identity SECTION End -->

    <!-- The Art of Expertise in Logo Design SECTION Str -->
    <section>
        <div class="container py-5 my-5">
            <div class="row m-auto">
                <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto order-prop2">
                    <div class="alingment-div">
                        <h2 class="m-auto lh-sm heading pb-3 mt-4 mt-md-0" style="color: #2B3690;">
                            The Art of Expertise in Logo Design
                        </h2>
                        <h2 class=" m-auto lh-base fw-bold py-3 sub-head">
                            Meet the Creatives Who Transform Your Vision into Iconic Logos
                        </h2>
                        <p class=" m-auto lh-base para mb-4 pe-0 pe-md-5">
                            Our skilled designers craft bespoke logos that are both impactful and timeless. At Digitech
                            Infra, we are dedicated to creating visual identities that resonate with your brand's
                            essence, building strong connections and delivering designs that leave a lasting impression.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto order-prop1">
                    <div class="text-center">
                        <!-- Added 'rounded-4' for a modern rounded corner design -->
                        <img src="{{ asset('img/The Art of Expertise in Logo Design.png') }}" alt=""
                            class="img-fluid div-length m-auto rounded-4">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- The Art of Expertise in Logo Design SECTION End -->

    <!-- Ready to Craft Your Unique Logo Design? Section Str  -->
    <section>
        <div class="container my-5 py-5">
            <div class="text-center">
                <h2 class="m-auto lh-sm heading " style="color: #2B3690;">
                    Ready to Craft Your Unique Logo Design?
                </h2>
                <h2 class="m-auto lh-base fw-bold py-3 px-5 sub-heading">
                    Let’s Discuss Your Needs
                </h2>
                <a href="https://www.digitechinfra.com/contact"><button type="button"
                        class="btn rounded-0 text-white fw-semibold border"
                        style="background-color: #2b3690; font-size: 15px">
                        Get a Free Consultation
                    </button></a>
            </div>
        </div>
    </section>
    <!-- Ready to Craft Your Unique Logo Design? Section End  -->

    <!-- Our Logo Designs Section Str  -->

    <section>
        <div class="container my-5 py-5">
            <div class="text-center">
                <h2 class="m-auto lh-sm heading" style="color: #2B3690;">
                    Our Logo Designs
                </h2>
            </div>
            <div class="row my-5 m-auto d-flex align-items-center">
                <div class="col-sm-12 col-md-4 col-lg-4 col-12">
                    <div class="img-width d-flex m-auto my-5">
                        <img src="{{ asset('img/bachat mart.png') }}" alt="" class="img-fluid m-auto">
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4 col-12">
                    <div class="img-width d-flex m-auto my-5">
                        <img src="{{ asset('img/cloud_green.png') }}" alt="" class="img-fluid m-auto">
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4 col-12">
                    <div class="img-width d-flex m-auto my-5">
                        <img src="{{ asset('img/cloud_blue.png') }}" alt="" class="img-fluid m-auto">
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4 col-12">
                    <div class="img-width d-flex m-auto my-5">
                        <img src="{{ asset('img/kassib.png') }}" alt="" class="img-fluid m-auto">
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4 col-12">
                    <div class="img-width d-flex m-auto my-5">
                        <img src="{{ asset('img/apnaconnection.png') }}" alt="" class="img-fluid m-auto w-75">
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4 col-12">
                    <div class="img-width d-flex m-auto my-5">
                        <img src="{{ asset('img/virtually_dial.png') }}" alt="" class="img-fluid m-auto w-75">
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4 col-12">
                    <div class="img-width d-flex m-auto my-4">
                        <img src="{{ asset('img/cybersecure.png') }}" alt="" class="img-fluid m-auto w-75">
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4 col-12">
                    <div class="img-width d-flex m-auto my-4">
                        <img src="{{ asset('img/paradigm.png') }}" alt="" class="img-fluid m-auto w-75">
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4 col-12">
                    <div class="img-width d-flex m-auto my-4">
                        <img src="{{ asset('img/the_legends_forum.png') }}" alt=""
                            class="img-fluid m-auto w-75">
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4 col-12">
                    <div class="img-width d-flex m-auto mt-4 mb-5">
                        <img src="{{ asset('img/health_solutions.png') }}" alt=""
                            class="img-fluid m-auto w-50">
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4 col-12">
                    <div class="img-width d-flex m-auto mt-4 mb-5">
                        <img src="{{ asset('img/devoops.png') }}" alt="" class="img-fluid m-auto w-50">
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4 col-12">
                    <div class="img-width d-flex m-auto mt-4 mb-5">
                        <img src="{{ asset('img/unlockVPN.png') }}" alt="" class="img-fluid m-auto">
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4 col-12">
                    <div class="img-width d-flex m-auto my-5">
                        <img src="{{ asset('img/zakir.png') }}" alt="" class="img-fluid m-auto w-50">
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4 col-12">
                    <div class="img-width d-flex m-auto my-5">
                        <img src="{{ asset('img/bhopali.png') }}" alt="" class="img-fluid m-auto w-50">
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4 col-12">
                    <div class="img-width d-flex m-auto my-5">
                        <img src="{{ asset('img/Emman_trading.png') }}" alt="" class="img-fluid m-auto">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Our Logo Designs Section End  -->

    <!-- Why Choose Digitech Infra for Your Digital Marketing Needs? Section Str  -->
    <section>
        <div class="container-fluid py-5" style="background-color: #ECEEFC;">
            <div class="container mt-5 pb-5 mb-5">
                <div class="text-center">
                    <h2 class="m-auto lh-sm heading " style="color: #2B3690;">
                        Why Choose Digitech Infra for Your Logo Designing Needs?
                    </h2>
                    <h2 class="m-auto lh-base fw-bold py-3 px-5 sub-head">
                        Experience, Innovation, and Results
                    </h2>
                </div>
                <div class="row align-items-center py-5 d-bgg">
                    <!-- Left Side (Text Boxes) -->
                    <div class="col-12 col-sm-12 col-md-6 col-lg  text-md-end">
                        <div class="cust-box mb-4 m-auto">
                            <div class="p-4 bg-white z-1 class-bord">
                                <img src="{{ asset('img/Tailored Solutions.png') }}" alt="Idea Icon"
                                    class="text-center m-auto" />
                            </div>
                            <div class=" border-class text-start">
                                <h5>Tailored Solutions</h5>
                                <p>Custom-built to reflect your unique brand and goals.</p>
                            </div>
                        </div>
                        <div class="cust-box mb-4 m-auto">
                            <div class="p-4 bg-white z-1 class-bord">
                                <img src="{{ asset('img/End-to-End Digital Solutions.png') }}" alt="Idea Icon"
                                    class="text-center m-auto" />
                            </div>
                            <div class=" border-class text-start">
                                <h5>End-to-End Support</h5>
                                <p>From concept to launch and beyond.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Center Logo -->
                    <div class="col-12 col-sm-12 col-md-0 col-lg text-center logo-container d-img my-4">
                        <img src="{{ asset('img/D.png') }}" alt="Logo" class="img-fluid" />
                    </div>

                    <!-- Right Side (Text Boxes) -->
                    <div class="col-12 col-sm-12 col-md-6 col-lg text-md-start">
                        <div class="cust-box mb-4 m-auto">
                            <div class=" bord-class text-start">
                                <h5>Expert SEO Strategies</h5>
                                <p>Boost your rankings and drive qualified traffic.</p>
                            </div>
                            <div class="p-4 bg-white z-1 class-bord">
                                <img src="{{ asset('img/Expert SEO & Content Strategies.png') }}" alt="Idea Icon"
                                    class="text-center m-auto" />
                            </div>
                        </div>
                        <div class="cust-box mb-4 m-auto">
                            <div class=" bord-class text-start">
                                <h5>Proven Results</h5>
                                <p>Web solutions designed to drive growth and conversions.</p>
                            </div>
                            <div class="p-4 bg-white z-1 class-bord">
                                <img src="{{ asset('img/Proven Results.png') }}" alt="Idea Icon"
                                    class="text-center m-auto" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Why Choose Digitech Infra for Your Digital Marketing Needs? Section End  -->



    <!-- Tell us about your project Section Str  -->
    @include('contact_form')
    <!-- Tell us about your project Section End  -->


    <!-- Form Script Str -->
    <script>
        const fullNameInput = document.getElementById("fullName");

        fullNameInput.addEventListener("input", function() {
            // Remove any numbers
            let value = fullNameInput.value.replace(/[0-9]/g, "");

            // Capitalize first letter of each word
            let words = value.split(" ");
            for (let i = 0; i < words.length; i++) {
                if (words[i].length > 0) {
                    words[i] = words[i][0].toUpperCase() + words[i].substring(1).toLowerCase();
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
    <!-- Form Script End -->

    <!--Start of Tawk.to Script-->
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



    <script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
        integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
        data-cf-beacon='{"version":"2024.11.0","token":"6d8535fb69734b3e88c5489cda5522c1","r":1,"server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}'
        crossorigin="anonymous"></script>


    @include ('footer_old')
