@include ('header')



<!-- header Section Str -->
<section>
    <div class="container">
        <div class="row m-auto" id="register.id">
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto">
                <div class="alingment-div">
                    <h2 class="m-auto lh-sm  heading-haad pb-3" style="color: #2B3690;">
                        Training to increase learning skills
                    </h2>
                    <p class=" m-auto lh-sm para fs-4">
                        Real-World Professional Training: This is not your typical academic course or classroom
                        experience.
                    </p>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-12 mt-4">
                <div class="form px-4 py-2">
                    <div class="top-div">
                        <p class="top-div-text fs-2 text-center text-white">Course Registration</p>
                    </div>
                    @if (session('success'))
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                Swal.fire({
                                    icon: 'success',
                                    title: '{{ session('success') }}',
                                    showConfirmButton: false,
                                    timer: 3000,
                                    position: 'center'
                                });
                            });
                        </script>
                    @endif

                    @if (session('exists'))
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                Swal.fire({
                                    icon: 'warning',
                                    title: '{{ session('exists') }}',
                                    showConfirmButton: false,
                                    timer: 3000,
                                    position: 'center'
                                });
                            });
                        </script>
                    @endif
                    <form action="{{ route('application.submit') }}" method="POST" enctype="multipart/form-data"
                        onsubmit="return handleFormSubmit(this)">
                        @csrf

                        <input type="text" name="full_name" placeholder="Full Name *" id="fullName"
                            class="input-placeholder text-white w-100 {{ $errors->has('full_name') ? 'is-invalid' : '' }}"
                            value="{{ old('full_name') }}" style="background-color: transparent; color: white;"
                            onfocus="this.style.color='white'; this.style.backgroundColor='transparent';" />
                        @error('full_name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror


                        <input type="email" name="email" placeholder="Email *" id="emailInput"
                            class="input-placeholder w-100 {{ $errors->has('email') ? 'is-invalid' : '' }}"
                            value="{{ old('email') }}" style="background-color: transparent; color: white;"
                            onfocus="this.style.color='white'; this.style.backgroundColor='transparent';" />
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <input type="number" name="phone" placeholder="Phone Number *"
                            class="input-placeholder w-100 {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                            value="{{ old('phone') }}" style="background-color: transparent; color: white;"
                            onfocus="this.style.color='white'; this.style.backgroundColor='transparent';" />
                        @error('phone')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <div class="input-group mb-3">
                            <select
                                class="form-select rounded-0 bg-transparent mt-4 border-bottom {{ $errors->has('course') ? 'is-invalid' : '' }}"
                                name="course" id="inputGroupSelect01">
                                <option selected value="" class="text-div">Select Course *</option>
                                <option value="Web Development"
                                    {{ old('course') == 'Web Development' ? 'selected' : '' }} class="text-div">Web
                                    Development</option>
                                <option value="Flutter App Development Course"
                                    {{ old('course') == 'Flutter App Development Course' ? 'selected' : '' }}
                                    class="text-div">Flutter App Development Course</option>
                                <option value="Graphic Designing Advanced Course"
                                    {{ old('course') == 'Graphic Designing Advanced Course' ? 'selected' : '' }}
                                    class="text-div">Graphic Designing Advanced Course</option>
                                <option value="Digital Marketing & SEO Course"
                                    {{ old('course') == 'Digital Marketing & SEO Course' ? 'selected' : '' }}
                                    class="text-div">Digital Marketing & SEO Course</option>
                                <option value="Business Development Course"
                                    {{ old('course') == 'Business Development Course' ? 'selected' : '' }}
                                    class="text-div">Business Development Course</option>
                                <option value="Software Quality Assurance (SQA) Course"
                                    {{ old('course') == 'Software Quality Assurance (SQA) Course' ? 'selected' : '' }}
                                    class="text-div">Software Quality Assurance (SQA) Course</option>
                                <option value="Cyber Security Course"
                                    {{ old('course') == 'Cyber Security Course' ? 'selected' : '' }} class="text-div">
                                    Cyber Security Course
                                </option>
                            </select>
                        </div>
                        @error('course')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <p class="text-white mb-1">Upload your CV *</p>
                        <div class="mb-3" style="position: relative;">
                            <input type="file" name="cv" accept=".pdf,.doc,.docx"
                                class="form-control text-white border-0 rounded-1 {{ $errors->has('cv') ? 'is-invalid' : '' }}"
                                style="background-color: #2b3690; color: white; cursor: pointer;">
                            
                        </div>
                        @error('cv')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                        <div class="recaptcha-wrapper my-4 " data-size="compact">
                            <div class="g-recaptcha" data-sitekey="6Lf1S-0pAAAAAMHW2vPUab2-0xCq42q8thFEiFtW"></div>
                        </div>
                        @error('g-recaptcha-response')
                            <small class="text-danger d-block mt-1" style="text-align: center;">{{ $message }}</small>
                        @enderror
                        <div class="d-grid gap-2 col-12 mx-auto my-4">
                            <button class="btn fs-1 fw-bold btnnn-color" type="submit">Register</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>
<style>
    .recaptcha-wrapper {
        width: 100%;
        display: flex;
        justify-content: center;
    }

    .recaptcha-wrapper .g-recaptcha {
        transform-origin: center;
    }

    /* Small screens */
    @media (max-width: 400px) {
        .recaptcha-wrapper .g-recaptcha {
            transform: scale(0.85);
            transform-origin: center;


        }
    }

    @media (max-width: 360px) {
        .recaptcha-wrapper .g-recaptcha {
            transform: scale(0.75);
            transform-origin: center;

        }
    }
</style>
<!-- header Section End -->

<!-- Marketing Strategies Section str -->
<!-- IT Training Offering Section -->
<section class="it-training-section">
    <div class="container-fluid py-5" style="background-color: #F3F9FF;">
        <div class="container py-5">

            <!-- Header Text -->
            <div class="text-center mb-5">
                <h2 class="section-heading">IT Training Courses We Are Offering</h2>
                <p class="section-subtext">
                    Real-World Professional Training: This is not your typical academic course or classroom experience.
                    Our program is designed to equip you with hands-on, industry-ready skills that employers demand.
                </p>
            </div>

            <!-- Overlapping Banner Section -->
            <div class="banner-container">
                <!-- Overlapping Image Badge -->
                <div class="badge-overlay">
                    <img src="{{ asset('img/1st_time_in_pakistan.png') }}" alt="1st Time In Pakistan"
                        class="img-fluid">
                </div>

                <!-- Blue Banner Box -->
                <div class="blue-banner">
                    <div class="banner-top">
                        <h3>IT TRAININGS IN SOFTWARE HOUSE</h3>
                    </div>
                    <div class="banner-bottom">
                        <ul class="banner-items">
                            <li><img src="{{ asset('img/.png') }}" alt="" class="img-fluid"> Soft Skills
                            </li>
                            <li><img src="{{ asset('img/.png') }}" alt="" class="img-fluid"> Project
                                Management Tools</li>
                            <li><img src="{{ asset('img/.png') }}" alt="" class="img-fluid"> Customer
                                Projects</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Features List -->
            <div class="features-container">
                <ul class="it-features-list">
                    <li>90% Practical & 10% Theory with Skilled Industry Professionals</li>
                    <li>Hands-on training with real customer projects for practical, industry-ready skills.</li>
                    <li>Enhance communication, teamwork, and problem-solving skills for workplace success.</li>
                    <li>Master leading project management tools to plan, track, and deliver efficiently.</li>
                </ul>
            </div>

            <!-- Bottom Schedule Pill -->
            <div class="schedule-pill">
                <div class="pill-icons">
                    <img src="{{ asset('img/morning.png') }}" alt="Morning">
                    <img src="{{ asset('img/night.png') }}" alt="Evening">
                </div>
                <p>Flexible morning and evening batches to suit your schedule.</p>
            </div>

        </div>
    </div>
</section>

<!-- Marketing Strategies Section end -->
<!-- Web Development Course Section Start -->
<section class="py-5" style="overflow: hidden;">
    <div class="container">
        <div class="row align-items-center g-0">

            <!-- Text Content -->
            <div class="col-lg-5 col-md-6">
                <div class="text-content">
                    <h2 class="fw-bold mb-2" style="color: #2B3690; font-size: 38px; letter-spacing: -1px;">Web
                        Development Course</h2>
                    <h3 class="fw-bold mb-3" style="font-size: 16px; color: #000;">About Website Development Course
                    </h3>

                    <p class="mb-4" style="font-size: 13px; line-height: 1.6; color: #333; max-width: 480px;">
                        As digital growth accelerates, mobile app development is a key avenue for reaching a vast number
                        of consumers. Smartphone users access the Internet daily, fueling a rise in app downloads
                        to 300 billion and revenues to <strong>$83.5 billion</strong>. <br>
                        Digitech Infra software house in Pakistan offers advanced online and physical courses in
                        <strong>Java/Kotlin, React Native, and Flutter</strong> for aspiring mobile app developers.
                        Don't miss this chance to boost your skills—apply now!
                    </p>

                    <a href="#" class="btn text-white fw-semibold px-4 py-2"
                        style="background-color: #2B3690; border-radius: 4px; font-size: 14px;">
                        Apply Now
                    </a>
                </div>
            </div>

            <!-- Image Content -->
            <div class="col-lg-7 col-md-6 text-end">
                <img src="{{ asset('img/Web-development.png') }}" alt="Web Development" class="img-fluid"
                    style="width: 100%; max-height: 500px; object-fit: contain; margin-left: -20px;">
            </div>

        </div>
    </div>
</section>
<!-- Web Development Course Section End -->
<!-- Custom Style for Flutter Image Responsiveness -->
<style>
    /* Desktop is already "all good" according to user settings */

    /* Tablet and Mobile Fixes */
    @media (max-width: 991px) {
        .flutter-img-responsive {
            /* Fits the screen width */
            height: auto !important;
            /* Maintains proper proportions */
            margin-top: 20px !important;
            /* Removes the negative overlap */
            max-width: 500px;
            margin-left: 0px !important;
            /* Prevents it from getting too huge on tablets */
        }
    }
</style>

<!-- Flutter App Development Course Section Start -->
<section class="py-5"
    style="background-color: #F3F9FF; overflow: hidden; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <div class="container">
        <div class="row align-items-center g-2">

            <!-- Image Column (Left) -->
            <div class="col-12 col-lg-6 text-center text-lg-end">
                <!-- Added 'flutter-img-responsive' class to handle tablet/mobile -->
                <img src="{{ asset('img/flutter.png') }}" alt="Flutter Mascot" class="flutter-img-responsive"
                    style="width: 140%; height: 470px; display: inline-block; margin-top: -50px; margin-left: -50px;">
            </div>

            <!-- Text Content Column (Right) -->
            <div class="col-12 col-lg-6">
                <div class="text-content ps-lg-4 ps-md-4 mt-4 mt-lg-0 text-center text-lg-start">

                    <!-- Main Title -->
                    <h2 class="fw-bold mb-1"
                        style="color: #2B3690; font-size: 35px; letter-spacing: -1px; line-height: 1.1;">
                        Flutter App Development Course
                    </h2>

                    <!-- Subtitle -->
                    <h3 class="fw-bold mb-3" style="font-size: 16px; color: #000;">
                        About Flutter App Development Course
                    </h3>

                    <!-- Body Text -->
                    <div class="mx-auto mx-lg-0"
                        style="font-size: 13.5px; line-height: 1.6; color: #333; text-align: justify; max-width: 500px;">
                        <p class="mb-2">
                            As the world rapidly embraces digital transformation, mobile app development is key to
                            reaching a vast consumer base. Smartphone users access the Internet daily, fueling app
                            downloads projected to hit <strong>300 billion</strong>, with revenues soaring to
                            <strong>$83.5 billion</strong>. The surge in smartphone and tablet sales drives this
                            expansion.
                        </p>
                        <p class="mb-4">
                            Digitech Infra, a leading software house in Pakistan, offers advanced online and physical
                            courses in Java/Kotlin, React Native, and Flutter. These courses equip aspiring developers
                            with skills to create innovative mobile applications. Don't miss this opportunity—enhance
                            your expertise and launch your career as a professional app developer today!
                        </p>
                    </div>

                    <!-- Button -->
                    <a href="#register" class="btn text-white fw-bold px-4 py-2"
                        style="background-color: #233785; border-radius: 2px; font-size: 14px; min-width: 140px;">
                        Apply Now
                    </a>

                </div>
            </div>

        </div>
    </div>
</section>
<!-- Flutter App Development Course Section End -->

<!-- Graphic Designing Advance Course Section Start -->
<style>
    /* Responsive Fixes for Tablet and Mobile */
    @media (max-width: 1199px) {
        .graphic-custom-container {
            padding: 0 30px !important;
            /* Reduces the 120px side padding */
        }
    }

    @media (max-width: 991px) {
        .graphic-custom-flex {
            flex-wrap: wrap !important;
            /* Allows items to stack */
            flex-direction: column;
            /* Text on top, image on bottom */
            text-align: center;
        }

        .graphic-custom-text {
            flex: 0 0 100% !important;
            /* Takes full width on mobile/tablet */
            max-width: 100% !important;
            margin-bottom: 30px;
        }

        .graphic-custom-text p {
            text-align: center !important;
            /* Center-align text for better mobile UI */
            margin-left: auto !important;
            margin-right: auto !important;
        }

        .graphic-custom-image {
            flex: 0 0 100% !important;
            max-width: 100% !important;
            display: flex;
            justify-content: center;
        }

        .graphic-custom-image img {
            max-width: 450px !important;
            /* Prevents the image from becoming too huge on tablets */
            width: 100% !important;
        }
    }

    @media (max-width: 576px) {
        .graphic-custom-text h2 {
            font-size: 28px !important;
            /* Slightly smaller heading for mobile phones */
        }
    }
</style>

<section style="background-color: #ffffff; padding: 100px 0; overflow: hidden;">
    <!-- Added class 'graphic-custom-container' -->
    <div class="graphic-custom-container" style="max-width: 1400px; margin: 0 auto; padding: 0 120px;">

        <!-- Added class 'graphic-custom-flex' -->
        <div class="graphic-custom-flex"
            style="display: flex; align-items: center; justify-content: center; flex-wrap: nowrap;">

            <!-- Text Content (Left) - Added class 'graphic-custom-text' -->
            <div class="graphic-custom-text" style="flex: 0 0 530px; z-index: 2;">
                <h2
                    style="color: #2B3690; font-size: 33px; font-weight: 800; margin-bottom: 10px; letter-spacing: -1px; line-height: 1.1;">
                    Graphic Designing Advance Course
                </h2>
                <h3 style="font-size: 16px; font-weight: 800; color: #000; margin-bottom: 25px;">
                    About Graphic Desiging Course
                </h3>

                <p
                    style="font-size: 13px; line-height: 1.6; color: #333; margin-bottom: 40px; text-align: left; max-width: 480px;">
                    Graphic design is a powerful tool for communicating ideas through visual creativity. It plays a
                    crucial role in branding, marketing, and advertising. Learning <strong>advanced graphic
                        design</strong>
                    equips you to create flyers, posters, logos, brochures, banners, business cards, product packaging,
                    and more. With growing demand, graphic design offers <strong>promising career opportunities and
                        competitive salaries.</strong><br><br>
                    Digitech Infra & Designers, a leading software and design company in Pakistan, provides expert-led
                    courses in <strong>Adobe Photoshop, Illustrator, InDesign, and Figma.</strong> Whether for business
                    or
                    career growth, mastering design skills is essential. Start your journey today and become a
                    professional graphic designer!
                </p>

                <a href="#register.id"
                    style="background-color: #2B3690; color: white; padding: 12px 35px; text-decoration: none; font-weight: bold; font-size: 13px; display: inline-block;">
                    Apply Now
                </a>
            </div>

            <!-- Image Content (Right) - Added class 'graphic-custom-image' -->
            <div class="graphic-custom-image" style="flex: 0 1 600px;">
                <img src="{{ asset('img/graphics.png') }}" alt="Graphic Design Tools"
                    style="width: 100%; max-width: 580px; height: auto; display: block;">
            </div>

        </div>
    </div>
</section>
<!-- Graphic Designing Advance Course Section End -->

<!-- Digital Marketing & SEO Course Section Start -->
<style>
    /* Tablet and Mobile adjustments using custom classes only */
    @media (max-width: 1199px) {
        .seo-custom-container {
            padding: 0 40px !important;
        }
    }

    @media (max-width: 991px) {
        .seo-custom-flex {
            flex-wrap: wrap !important;
            flex-direction: column !important;
            text-align: center !important;
        }

        .seo-image-part {
            flex: 0 0 100% !important;
            margin-right: 0 !important;
            margin-bottom: 30px;
            text-align: center !important;
        }

        .seo-text-part {
            flex: 0 0 100% !important;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .seo-text-part p {
            text-align: center !important;
        }
    }

    @media (max-width: 576px) {
        .seo-main-title {
            font-size: 28px !important;
        }
    }
</style>

<section style="background-color: #F3F9FF; padding: 100px 0; overflow: hidden;">
    <!-- Container with max-width and side padding like the image -->
    <div class="seo-custom-container" style="max-width: 1400px; margin: 0 auto; padding: 0 120px;">

        <!-- Flex wrapper replaces Row -->
        <div class="seo-custom-flex"
            style="display: flex; align-items: center; justify-content: center; flex-wrap: nowrap;">

            <!-- Image Part (Left) - Takes more space to show big image -->
            <div class="seo-image-part" style="flex: 0 1 700px; text-align: right;">
                <img src="{{ asset('img/digital-markiting.png') }}" alt="SEO Analysis"
                    style="width: 100%; max-width: 680px; height: auto; display: inline-block;">
            </div>

            <!-- Text Part (Right) - Exactly matches typography in image -->
            <div class="seo-text-part" style="flex: 0 0 500px; z-index: 2;">

                <h2 class="seo-main-title"
                    style="color: #2B3690; font-size: 33px; font-weight: 800; margin-bottom: 10px; letter-spacing: -1px; line-height: 1.1;">
                    Digital Marketing & SEO Course
                </h2>

                <h3 style="font-size: 16px; font-weight: 800; color: #000; margin-bottom: 25px;">
                    About Advance SEO & Digital Marketing Course
                </h3>

                <p
                    style="font-size: 13px; line-height: 1.6; color: #333; margin-bottom: 20px; text-align: left; max-width: 480px;">
                    Digital marketing is a high-income, in-demand skill like programming, with a bright future and
                    strong career potential. It boosts business growth and opens doors to various job and
                    entrepreneurial opportunities. By learning digital marketing, you enhance your creativity,
                    communication, and professional value.
                </p>

                <p
                    style="font-size: 13px; line-height: 1.6; color: #333; margin-bottom: 40px; text-align: left; max-width: 480px;">
                    Digitech Infra software house offers top-quality online and physical digital marketing courses.
                    Don’t wait—start your journey to becoming a digital marketing expert today!
                </p>

                <!-- Sharp edged button like the image -->
                <a href="#register.id"
                    style="background-color: #2B3690; color: white; padding: 12px 35px; text-decoration: none; font-weight: bold; font-size: 13px; display: inline-block; border-radius: 0;">
                    Apply Now
                </a>

            </div>

        </div>
    </div>
</section>
<!-- Digital Marketing & SEO Course Section End -->

<!-- Business Development Course Section Start -->
<style>
    /* Responsive styling for Tablet and Mobile */
    @media (max-width: 1199px) {
        .biz-custom-container {
            padding: 0 40px !important;
        }
    }

    @media (max-width: 991px) {
        .biz-custom-flex {
            flex-wrap: wrap !important;
            flex-direction: column !important;
            /* Mobile par stack ho jayega */
            text-align: center !important;
        }

        .biz-text-part {
            flex: 0 0 100% !important;
            order: 2;
            /* Text niche ayega mobile par */
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .biz-image-part {
            flex: 0 0 100% !important;
            order: 1;
            /* Image upar ayegi mobile par */
            margin-bottom: 40px;
            text-align: center !important;
        }

        .biz-text-part p {
            text-align: center !important;
        }
    }

    @media (max-width: 576px) {
        .biz-main-title {
            font-size: 28px !important;
        }
    }
</style>

<section style="background-color: #ffffff; padding: 100px 0; overflow: hidden;">
    <!-- Container with large side padding to match the image layout -->
    <div class="biz-custom-container" style="max-width: 1400px; margin: 0 auto; padding: 0 120px;">

        <!-- Flexbox layout replaces Row/Col -->
        <div class="biz-custom-flex"
            style="display: flex; align-items: center; justify-content: center; flex-wrap: nowrap; gap: 40px;">

            <!-- Text Content (Left Side) -->
            <div class="biz-text-part" style="flex: 0 0 520px; z-index: 2;">

                <h2 class="biz-main-title"
                    style="color: #2B3690; font-size: 33px; font-weight: 800; margin-bottom: 10px; letter-spacing: -1px; line-height: 1.1;">
                    Business Development Course
                </h2>

                <h3 style="font-size: 16px; font-weight: 800; color: #000; margin-bottom: 25px;">
                    About Business Development Course
                </h3>

                <p style="font-size: 13px; line-height: 1.6; color: #333; margin-bottom: 40px; text-align: left;">
                    A Business Development Course equips professionals with skills to drive growth, build strategic
                    partnerships, and expand market reach. It covers <strong>sales strategies, customer relationship
                        management, market analysis, branding, negotiation, financial planning, and networking</strong>.
                    Participants learn to identify opportunities, craft business models, and implement scalable
                    solutions. The course blends <strong>theory with practical case studies</strong>, preparing learners
                    for
                    <strong>corporate, startup, or freelance</strong> success. Whether aspiring to enter new markets
                    or enhance existing operations, the program offers <strong>valuable insights into sustainable
                        business growth</strong>. With expert guidance and interactive sessions, this course empowers
                    individuals to develop and execute <strong>effective business strategies</strong> confidently.
                </p>

                <!-- Sharp edges button (No border radius) -->
                <a href="#register.id"
                    style="background-color: #2B3690; color: white; padding: 12px 35px; text-decoration: none; font-weight: bold; font-size: 13px; display: inline-block; border-radius: 0; transition: 0.3s;">
                    Apply Now
                </a>
            </div>

            <!-- Image Illustration (Right Side) -->
            <div class="biz-image-part" style="flex: 0 1 650px; text-align: right;">
                <img src="{{ asset('img/business-development.png') }}" alt="Business Development Illustration"
                    style="width: 100%; max-width: 600px; height: auto; display: inline-block;">
            </div>

        </div>
    </div>
</section>
<!-- Business Development Course Section End -->
<!-- Our Training Partners Section Str -->
<style>
    /* Uniform partner logo containers */
    .partner-logo-col {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100px;
        /* fixed height for all logos */
        padding: 5px;
    }

    /* Uniform logo images */
    .partner-logo-img {
        max-height: 100%;
        max-width: 100%;
        object-fit: contain;
        transition: 0.3s;
    }

    .partner-logo-img:hover {
        filter: grayscale(0%);
    }

    /* Mobile adjustments */
    @media (max-width: 767px) {
        .partner-logo-col {
            height: 80px;
            /* uniform height on mobile */
        }

        .partner-logo-img {
            max-height: 100%;
        }
    }
</style>

<section class="py-5 my-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="lh-sm heading" style="color: #2B3690; font-weight: 700;">Our Training Partners</h2>
        </div>

        <div class="row justify-content-center align-items-center g-4">

            <div class="col-6 col-md-4 col-lg-2 partner-logo-col">
                <img src="{{ asset('img/Tech_desti_Nation_Pakistan.png') }}" alt="Partner 1"
                    class="img-fluid partner-logo-img">
            </div>

            <div class="col-6 col-md-4 col-lg-2 partner-logo-col">
                <img src="{{ asset('img/government.png') }}" alt="Partner 2" class="img-fluid partner-logo-img">
            </div>

            <div class="col-6 col-md-4 col-lg-2 partner-logo-col">
                <img src="{{ asset('img/MOITT-DIGITAL-PAKISTAN.png') }}" alt="Partner 3"
                    class="img-fluid partner-logo-img">
            </div>

            <div class="col-6 col-md-4 col-lg-2 partner-logo-col">
                <img src="{{ asset('img/Software_Export_Board.png') }}" alt="Partner 4"
                    class="img-fluid partner-logo-img">
            </div>

            <div class="col-6 col-md-4 col-lg-2 partner-logo-col">
                <img src="{{ asset('img/Prime_Mininter__Youth_Programme.png') }}" alt="Partner 5"
                    class="img-fluid partner-logo-img">
            </div>

        </div>
    </div>
</section>
<!-- Our Training Partners Section End -->

<!-- ✅ GLightbox CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">

<!-- Testimonials Section -->
<section>
    <div class="container py-5 my-4">
        <div class="text-center">
            <h2 class="m-auto lh-sm heading" style="color: #2B3690;">
                Testimonials
            </h2>
            <div class="row center">

                <!-- Testimonial 1 -->
                <div class="mx-3 px-3">
                    <a href="{{ asset('img/testi-2.mp4') }}" class="glightbox" data-type="video">
                        <img src="{{ asset('img/thumb2.PNG') }}" class="w-100 mt-4 testimoniyal-thumbnail"
                            alt="Video Thumbnail">
                    </a>
                    <p class="text-start"><span class="fw-bold">Tanzeel</span> HR Manager</p>
                </div>

                <!-- Testimonial 2 -->
                <div class="mx-3 px-3">
                    <a href="{{ asset('img/Testimonial-video.mp4') }}" class="glightbox" data-type="video">
                        <img src="{{ asset('img/thumb1.PNG') }}" class="w-100 mt-4 testimoniyal-thumbnail"
                            alt="Video Thumbnail">
                    </a>
                    <p class="text-start"><span class="fw-bold">Hashir Ali</span> Software Quality Assurance Trainee
                    </p>
                </div>

                <!-- Testimonial 3 -->
                <div class="mx-3 px-3">
                    <a href="{{ asset('img/testi-3.mp4') }}" class="glightbox" data-type="video">
                        <img src="{{ asset('img/thumb3.PNG') }}" class="w-100 mt-4 testimoniyal-thumbnail"
                            alt="Video Thumbnail">
                    </a>
                    <p class="text-start"><span class="fw-bold">Muhammad Riyan Sadiq</span> Mern Developer Trainee</p>
                </div>

                <!-- Testimonial 4 -->
                <div class="mx-3 px-3">
                    <a href="{{ asset('img/test-5.mp4') }}" class="glightbox" data-type="video">
                        <img src="{{ asset('img/thumb5.PNG') }}" class="w-100 mt-4 testimoniyal-thumbnail"
                            alt="Video Thumbnail">
                    </a>
                    <p class="text-start"><span class="fw-bold">Akhtar Hameed</span> Frontend Developer Trainee</p>
                </div>

                <!-- Testimonial 5 -->
                <div class="mx-3 px-3">
                    <a href="{{ asset('img/testi-6.mp4') }}" class="glightbox" data-type="video">
                        <img src="{{ asset('img/thumb-6.PNG') }}" class="w-100 mt-4 testimoniyal-thumbnail"
                            alt="Video Thumbnail">
                    </a>
                    <p class="text-start"><span class="fw-bold">Mahnoor Asif</span> Web Developer Trainee</p>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- ✅ GLightbox JS (Load after CSS & content) -->
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const lightbox = GLightbox({
            selector: '.glightbox',
            closeButton: true,
            autoplayVideos: true,
        });
    });
</script>



<!-- Form Script Str -->
<script>
    const fullNameInput = document.getElementById("fullName");
    if (fullNameInput) {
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
    }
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

<!-- jquery cdn for slick slider  str -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>

<script>
    $('.responsive').slick({
        dots: true,
        infinite: true, // Enable infinite loop
        speed: 300,
        slidesToShow: 5,
        slidesToScroll: 1,
        autoplay: true, // Enable auto move
        autoplaySpeed: 2000, // Time between slide changes in ms
        responsive: [{
                breakpoint: 1024,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 2,
                    infinite: true,
                    dots: true,
                    autoplay: true,
                    autoplaySpeed: 2000
                }
            },
            {
                breakpoint: 600,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 2,
                    infinite: true,
                    autoplay: true,
                    autoplaySpeed: 2000
                }
            },
            {
                breakpoint: 480,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    infinite: true,
                    autoplay: true,
                    autoplaySpeed: 2000
                }
            }
        ]
    });
</script>

<script>
    $('.center').slick({
        dots: true,
        centerMode: true,
        centerPadding: '120px',
        slidesToShow: 3,
        autoplay: true, // ✅ enable auto-rotation
        autoplaySpeed: 5000, // ✅ change slide every 5 seconds
        arrows: true, // optional: show navigation arrows
        responsive: [{
                breakpoint: 768,
                settings: {
                    arrows: false,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 3
                }
            },
            {
                breakpoint: 480,
                settings: {
                    arrows: false,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 1
                }
            }
        ]
    });
</script>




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
<script>
    function handleFormSubmit(form) {
        const btn = form.querySelector('button[type="submit"]');
        if (btn) {
            // Disable button
            btn.disabled = true;

            // Change text to Processing...
            btn.innerText = 'Processing...';

            // Optional: add some visual cue (dim the button slightly)
            btn.classList.add('opacity-75', 'cursor-not-allowed');

            // Prevent multiple clicks (if JS triggers again)
            form.addEventListener('submit', e => e.preventDefault(), {
                once: true
            });
        }

        return true; // allow the form to submit normally
    }
</script>
</div>
<script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
    integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
    data-cf-beacon='{"rayId":"94e07bd48c40aead","version":"2025.5.0","r":1,"token":"6d8535fb69734b3e88c5489cda5522c1","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}}}'
    crossorigin="anonymous"></script>


@include ('footer')
