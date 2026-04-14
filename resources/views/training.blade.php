@include('header')


<style>
    .heading-haad {
        font-size: 55px;
        font-weight: 700;
    }

    .heading {
        font-size: 42px;
        font-weight: 700;
    }

    .sub-heading {
        font-size: 20px;
        font-weight: 600;
    }

    .para {
        font-size: 17px;
        font-weight: 400;
    }

    .card-head {
        font-size: 15px;
        font-weight: 700;
    }

    .card-text {
        font-size: 13px;
        font-weight: 400;
    }

    @media (min-width:320px) and (max-width:991px) {
        .alingment-div {
            text-align: center;
        }
    }

    @media (min-width:992px) and (max-width:1440px) {
        .alingment-div {
            text-align: start;
        }
    }

    .height-div {
        height: 75px;
    }

    .form-b {
        background-color: #2B3690;
        border-radius: 16.35px;
    }

    input::placeholder {
        color: white !important;
    }

    .top-div {
        border-radius: 16.3px;
    }

    .top-div-text {
        padding-top: 29px;
        font-family: "Fira Sans";
        font-weight: 600;
        line-height: 10.5px;
        letter-spacing: 0%;
    }

    .form-b input {
        margin-top: 27px;
        border: none;
        border-bottom: 1px solid #AFAFAF;
    }

    .form-b textarea {
        width: 490px;
        height: 116px;
        margin-top: 27px;
        margin-left: 40px;
        border: none;
        border-bottom: 1px solid #AFAFAF;
        background: none;
    }

    .input-placeholder {
        font-size: 17px;
        font-family: "Poppins";
        font-weight: 400;
        color: white;
        background: none;
        padding: 4px;
    }

    .mar-top {
        margin-top: -82px;
    }

    @media (min-width:320px) and (max-width:767px) {
        .order-prop1 {
            order: 1;
        }

        .order-prop2 {
            order: 2;
        }

        .order-prop4 {
            order: 2;
        }

        .order-prop3 {
            order: 1;
        }
    }

    .order-prop1 {
        order: 2;
    }

    .btnnn-color {
        color: #2B3690 !important;
        background-color: white;
        border: 2px solid white;
    }

    .btn:hover {
        color: white !important;
        border: 2px solid white;
        background-color: #2B3690;
    }

    .form-select {
        border: none;
        border-bottom: 1px solid #AFAFAF;
        color: white;
    }

    .text-div {
        color: #2B3690;
    }

    .img-back {
        background-image: url(../img/bg-img.jpg);
    }

    .apply-btn {
        background-color: #2B3690;
        border: 2px solid #2B3690;
        color: white;
        transition: all 0.3s ease;
    }

    .apply-btn:hover {
        background-color: white !important;
        border: 2px solid #2B3690 !important;
        color: #2B3690;
    }

    .testimoniyal-thumbnail {
        height: 190px;
    }

    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Firefox */
    input[type=number] {
        -moz-appearance: textfield;
    }

    :focus-visible {
        outline: none !important;
    }

    .whatsapp-float {
        position: fixed;
        width: 60px;
        height: 60px;
        bottom: 20px;
        left: 20px;
        background-color: #25d366;
        color: white;
        border-radius: 50px;
        text-align: center;
        font-size: 30px;
        z-index: 1000;
    }

    .whatsapp-icon {
        margin-top: 15px;
    }

    .form-select:focus {
        box-shadow: none !important;
    }
</style>

<section>
    <div class="container">
        <div class="row m-auto" id="register-id">
            <div class="col-sm-12 col-md-12 col-lg-7 col-12 px-4 m-auto">
                <div class="alingment-div">
                    <h2 class="m-auto lh-sm heading-haad pb-3" style="color: #2B3690;">
                        Training to increase learning skills
                    </h2>
                    <p class="m-auto lh-sm para fs-4">
                        Real-World Professional Training: This is not your typical academic course or classroom
                        experience.
                    </p>
                </div>
            </div>
            <div class="col-lg-5 col-md-12 col-12 mt-4">
                <div class="form-b px-4 py-2">
                    <div class="top-div">
                        <p class="top-div-text fs-2 text-center text-white">Course Registration</p>
                    </div>
                    @if (session('success'))
                        <div class="alert alert-success text-dark mt-1">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger text-dark mt-1">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('application.submit') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <input type="text" name="full_name" placeholder="Full Name *"
                            class="input-placeholder text-white w-100 {{ $errors->has('full_name') ? 'is-invalid' : '' }}"
                            required value="{{ old('full_name') }}" />
                        @error('full_name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror


                        <input type="email" name="email" placeholder="Email *"
                            class="input-placeholder w-100 {{ $errors->has('email') ? 'is-invalid' : '' }}" required
                            value="{{ old('email') }}" id="emailInput" />
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <input type="number" name="phone" placeholder="Phone Number *"
                            class="input-placeholder w-100 {{ $errors->has('phone') ? 'is-invalid' : '' }}" required
                            value="{{ old('phone') }}" />
                        @error('phone')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <div class="input-group mb-3">
                            <select
                                class="form-select rounded-0 bg-transparent mt-4 border-bottom {{ $errors->has('course') ? 'is-invalid' : '' }}"
                                name="course" id="inputGroupSelect01" required>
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
                            </select>
                        </div>
                        @error('course')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <p class="text-white pt-4">Upload your CV *</p>
                        <input type="file"
                            class="file mt-1 border-0 rounded-1 text-white {{ $errors->has('cv') ? 'is-invalid' : '' }}"
                            name="cv" accept=".pdf,.doc,.docx" required />
                        @error('cv')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
			<div class="g-recaptcha my-4 " data-sitekey="6Lf1S-0pAAAAAMHW2vPUab2-0xCq42q8thFEiFtW"></div>
                        <div class="d-grid gap-2 col-12 mx-auto my-4">
                            <button class="btn fs-2 fw-bold btnnn-color" type="submit">Register</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- header Section End -->
<!-- Marketing Strategies Section str -->
<section class="mar-top">
    <div class="container-fluid py-5 my-3" style="background-color: #F3F9FF;">
        <div class="container mt-5">
            <div class="text-center">
                <h2 class="m-auto lh-sm heading" style="color: #2B3690;">
                    IT Training Courses We Are Offering
                </h2>
                <p class="m-auto lh-sm w-75 para py-3">
                    Real-World Professional Training: This is not your typical academic course or classroom experience.
                    Our program is designed to equip you with hands-on, industry-ready skills that employers demand.
                </p>
            </div>

            <div class="row py-5 responsive">
                <!-- Mobile App Development -->
                <div class="col-sm-12 col-md-6 col-lg col-12">
                    <div class="rounded bg-white px-3 py-4 pb-4 my-3 mx-3 text-center" style="
    height: 285px;
    align-content: center;
">
                        <img src="https://digitechinfra.com/public/img/Mobile App Development.png" alt=""
                            class="img-fluid height-div m-auto">
                        <h2 class="m-auto lh-base fw-bold py-2 card-head">
                            Mobile App Development
                        </h2>
                        <p class="m-auto lh-sm pb-4 card-text">
                            Learn to build modern, responsive, and fully functional mobile applications using Flutter or
                            native technologies.
                        </p>
                    </div>
                </div>

                <!-- Website Development -->
                <div class="col-sm-12 col-md-6 col-lg col-12">
                    <div class="rounded bg-white px-3 py-4 pb-5 my-3 mx-3 text-center" style="
    height: 285px;
    align-content: center;
">
                        <img src="https://digitechinfra.com/public/img/Website Development.png" alt=""
                            class="img-fluid height-div m-auto">
                        <h2 class="m-auto lh-base fw-bold py-3 card-head">
                            Website Development
                        </h2>
                        <p class="m-auto lh-sm para pb-md-4 pb-lg-4 card-text">
                            Master full-stack web development from HTML to backend frameworks and create dynamic, secure
                            websites.
                        </p>
                    </div>
                </div>

                <!-- Content Marketing -->
                <div class="col-sm-12 col-md-6 col-lg col-12">
                    <div class="rounded bg-white px-3 py-4 pb-5 my-3 mx-3 text-center" style="
    height: 285px;
    align-content: center;
">
                        <img src="https://digitechinfra.com/public/img/Content Marketing.png" alt=""
                            class="img-fluid m-auto height-div">
                        <h2 class="m-auto lh-base fw-bold py-3 card-head">
                            Content Marketing
                        </h2>
                        <p class="m-auto lh-sm para pb-4 mb-2 card-text">
                            Learn how to create compelling, SEO-driven content that engages audiences and drives
                            conversions.
                        </p>
                    </div>
                </div>

                <!-- UI/UX Design -->
                <div class="col-sm-12 col-md-6 col-lg col-12">
                    <div class="rounded bg-white px-3 py-4 pb-5 my-3 mx-3 text-center" style="
    height: 285px;
    align-content: center;
">
                        <img src="https://digitechinfra.com/public/img/UIUX Design.png" alt=""
                            class="img-fluid height-div m-auto">
                        <h2 class="m-auto lh-base fw-bold py-3 card-head">
                            UI/UX Design
                        </h2>
                        <p class="m-auto lh-sm para pb-4 mb-2 card-text">
                            Learn the art of creating intuitive, engaging, and user-centric designs for web and mobile
                            platforms.
                        </p>
                    </div>
                </div>

                <!-- Search Engine Optimization -->
                <div class="col-sm-12 col-md-6 col-lg col-12">
                    <div class="rounded bg-white px-3 py-4 pb-4 my-3 mx-3 text-center" style="
    height: 285px;
    align-content: center;
">
                        <img src="https://digitechinfra.com/public/img/Search Engine Optimizattion.png" alt=""
                            class="img-fluid height-div m-auto">
                        <h2 class="m-auto lh-base fw-bold py-3 card-head">
                            Search Engine Optimization
                        </h2>
                        <p class="m-auto lh-sm para pb-3 card-text">
                            Gain in-depth knowledge of SEO tools, keyword research, on-page/off-page techniques, and
                            Google ranking strategies.
                        </p>
                    </div>
                </div>

                <!-- Social Media Management -->
                <div class="col-sm-12 col-md-6 col-lg col-12">
                    <div class="rounded bg-white px-3 py-4 pb-4 my-3 mx-3 text-center" style="
    height: 285px;
    align-content: center;
">
                        <img src="https://digitechinfra.com/public/img/Social Media Management.png" alt=""
                            class="img-fluid height-div m-auto">
                        <h2 class="m-auto lh-base fw-bold py-3 card-head">
                            Social Media Management
                        </h2>
                        <p class="m-auto lh-sm para card-text">
                            Learn how to strategize, plan, schedule, and manage social media campaigns for brands and
                            businesses.
                        </p>
                    </div>
                </div>

                <!-- Video Editing -->
                <div class="col-sm-12 col-md-6 col-lg col-12">
                    <div class="rounded bg-white px-3 py-4 pb-5 my-3 mx-3 text-center" style="
    height: 285px;
    align-content: center;
">
                        <img src="https://digitechinfra.com/public/img/Video Editing.png" alt=""
                            class="img-fluid height-div m-auto">
                        <h2 class="m-auto lh-base fw-bold py-3 card-head">
                            Video Editing
                        </h2>
                        <p class="m-auto lh-sm para card-text">
                            Master professional video editing techniques including cuts, transitions, color grading,
                            sound design, and storytelling.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Marketing Strategies Section end -->
<!-- Web Development Course Section Str -->
<section>
    <div class="container py-5 my-3">
        <div class="row m-auto">
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto">
                <div class="alingment-div">
                    <h2 class="m-auto lh-sm heading pb-3" style="color: #2B3690;">
                        Web Development Course
                    </h2>
                    <h2 class="m-auto lh-base fw-bold py-3 sub-heading">
                        About Website Development Course
                    </h2>
                    <p class="m-auto lh-base para">
                        In today’s digital-first world, a strong web presence is essential for businesses and
                        individuals alike. Our Website Development Course is designed to equip you with hands-on skills
                        in <span class="fw-bold">HTML, CSS, JavaScript, PHP/Laravel, and MySQL</span>. Whether you aim
                        to become a front-end designer or a full-stack developer, Digitech Infra’s professional
                        training—available both online and on-campus—will help you build dynamic, responsive, and secure
                        websites from scratch. Enroll now and become job-ready!
                    </p>
                    <div class="my-4">
                        <a href="#register-id" class="rounded-0 fs-6 fw-bold px-4 py-2 apply-btn text-decoration-none">Apply Now</a>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto">
                <div class="text-center">
                    <img src="https://digitechinfra.com/public/img/Web-development.png" alt=""
                        class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Web Development Course Section End -->
<!-- Flutter App Development Course Section Str -->
<section style="background-color: #F3F9FF;" class="py-4">
    <div class="container py-5 my-3">
        <div class="row m-auto">
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto order-prop2">
                <div class="text-center">
                    <img src="https://digitechinfra.com/public/img/flutter.png" alt=""
                        class="img-fluid w-100">
                </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto order-1">
                <div class="alingment-div">
                    <h2 class="m-auto lh-sm heading pb-3" style="color: #2B3690;">
                        Flutter App Development Course
                    </h2>
                    <h2 class="m-auto lh-base fw-bold py-3 sub-heading">
                        About Flutter App Development Course
                    </h2>
                    <p class="m-auto lh-base para">
                        As digital transformation accelerates globally, mobile app development has become a vital skill
                        to engage billions of smartphone users. With app downloads projected to reach <span
                            class="fw-bold">300 billion</span> and revenues expected to exceed <span
                            class="fw-bold">$83.5 billion</span>, the demand for skilled app developers is at an
                        all-time high.
                    </p>
                    <p class="m-auto lh-base para">
                        Digitech Infra, a top-tier software house in Pakistan, offers a comprehensive Flutter App
                        Development Course—available both online and on-campus. Learn to build high-performance,
                        cross-platform mobile applications using <span class="fw-bold">Dart and Flutter</span>, the
                        framework trusted by global tech companies. From UI design to backend integration, this course
                        prepares you for real-world app development. Kickstart your career and become a professional
                        Flutter developer today!
                    </p>
                    <div class="my-4">
                        <a href="#register-id" class="rounded-0 fs-6 fw-bold px-4 py-2 apply-btn text-decoration-none">Apply Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Flutter App Development Course Section End -->
<!-- Graphic Designing Advanced Course Section Str -->
<section>
    <div class="container py-5 my-3">
        <div class="row m-auto">
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto">
                <div class="alingment-div">
                    <h2 class="m-auto lh-sm heading pb-3" style="color: #2B3690;">
                        Graphic Designing Advanced Course
                    </h2>
                    <h2 class="m-auto lh-base fw-bold py-3 sub-heading">
                        About Graphic Designing Course
                    </h2>
                    <p class="m-auto lh-base para">
                        Graphic design is a powerful tool for communicating ideas through visual creativity. It plays a
                        crucial role in branding, marketing, and advertising. Learning <span class="fw-bold">advanced
                            graphic design</span> equips you to create flyers, posters, logos, brochures, banners,
                        business cards, product packaging, and more. With growing demand, graphic design offers <span
                            class="fw-bold">promising career opportunities and competitive salaries</span>.
                        Digitech Infra & Designers, a leading software and design company in Pakistan, provides
                        expert-led courses in <span class="fw-bold">Adobe Photoshop, Illustrator, InDesign, and
                            Figma</span>. Whether for business or career growth, mastering design skills is essential.
                        Start your journey today and become a professional graphic designer!
                    </p>
                    <div class="my-4">
                        <a href="#register-id" class="rounded-0 fs-6 fw-bold px-4 py-2 apply-btn text-decoration-none">Apply Now</a>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto">
                <div class="text-center">
                    <img src="https://digitechinfra.com/public/img/graphics.png" alt="" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Graphic Designing Advanced Course Section End -->
<!-- Digital Marketing & SEO Course Section Str -->
<section style="background-color: #F3F9FF;" class="py-4">
    <div class="container py-5 my-3">
        <div class="row m-auto">
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto order-prop4">
                <div class="text-center">
                    <img src="https://digitechinfra.com/public/img/digital-markiting.png" alt=""
                        class="img-fluid">
                </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto order-prop3">
                <div class="alingment-div">
                    <h2 class="m-auto lh-sm heading pb-3" style="color: #2B3690;">
                        Digital Marketing & SEO Course
                    </h2>
                    <h2 class="m-auto lh-base fw-bold py-3 sub-heading">
                        About Advance SEO & Digital Marketing Course
                    </h2>
                    <p class="m-auto lh-base para">
                        Digital marketing is a high-income, in-demand skill like programming, with a bright future and
                        strong career potential. It boosts business growth and opens doors to various job and
                        entrepreneurial opportunities. By learning digital marketing, you enhance your creativity,
                        communication, and professional value.
                    </p>
                    <p class="m-auto lh-base para">
                        Digitech Infra software house offers top-quality online and physical digital marketing courses.
                        Don’t wait—start your journey to becoming a digital marketing expert today!
                    </p>
                    <div class="my-4">
                        <a href="#register-id" class="rounded-0 fs-6 fw-bold px-4 py-2 apply-btn text-decoration-none">Apply Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Digital Marketing & SEO Course Section End -->
<!-- Business Development Course Section Str -->
<section>
    <div class="container py-5 my-3">
        <div class="row m-auto">
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto">
                <div class="alingment-div">
                    <h2 class="m-auto lh-sm heading pb-3" style="color: #2B3690;">
                        Business Development Course
                    </h2>
                    <h2 class="m-auto lh-base fw-bold py-3 sub-heading">
                        About Business Development Course
                    </h2>
                    <p class="m-auto lh-base para">
                        A Business Development Course equips professionals with skills
                        to drive growth, build strategic partnerships, and expand market
                        reach. It covers <span class="fw-bold">sales strategies, customer relationship management,
                            market analysis, branding, negotiation, financial planning, and
                            networking</span>. Participants learn to identify opportunities, craft
                        business models, and implement scalable solutions. The course blends
                        <span class="fw-bold">theory with practical case studies</span>, preparing learners for <span
                            class="fw-bold">corporate,
                            startup, or freelance</span> success. Whether aspiring to enter new markets
                        or enhance existing operations, the program offers <span class="fw-bold">valuable insights
                            into sustainable business growth</span>. With expert guidance and interactive
                        sessions, this course empowers individuals to develop and execute <span
                            class="fw-bold">effective
                            business strategies</span> confidently.
                    </p>
                    <div class="my-4">
                        <a href="#register-id" class="rounded-0 fs-6 fw-bold px-4 py-2 apply-btn text-decoration-none">Apply Now</a>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto">
                <div class="text-center">
                    <img src="https://digitechinfra.com/public/img/business-development.png" alt=""
                        class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Business Development Course Section End -->
<!-- Testimonial Section -->
<section style="background-color: #F3F9FF;" >
    <div  class="container py-5 my-4">
        <div class="text-center">
            <h2 class="m-auto lh-sm heading" style="color: #2B3690;">
                Testimonials
            </h2>
            <div class="row center">
                <div class="mx-3 px-3">
                    <a href="https://digitechinfra.com/public/img/tanzeel.mp4" class="glightbox" data-type="video">
                        <img src="https://digitechinfra.com/public/img/thumb-tanzeel.PNG" class="w-100 mt-4 testimoniyal-thumbnail" alt="Video Thumbnail">
                    </a>
                </div>
                <div class="mx-3 px-3">
                    <a href="https://digitechinfra.com/public/img/hashir.mp4" class="glightbox" data-type="video">
                        <img src="https://digitechinfra.com/public/img/thumb-hashir.PNG" class="w-100 mt-4 testimoniyal-thumbnail" alt="Video Thumbnail">
                    </a>
                </div>
                <div class="mx-3 px-3">
                    <a href="https://digitechinfra.com/public/img/riyan.mp4" class="glightbox" data-type="video">
                        <img src="https://digitechinfra.com/public/img/thumb-riyan.PNG" class="w-100 mt-4 testimoniyal-thumbnail" alt="Video Thumbnail">
                    </a>
                </div>
                <div class="mx-3 px-3">
                    <a href="https://digitechinfra.com/public/img/akhtar.mp4" class="glightbox" data-type="video">
                        <img src="https://digitechinfra.com/public/img/thumb-akhtar.PNG" class="w-100 mt-4 testimoniyal-thumbnail" alt="Video Thumbnail">
                    </a>
                </div>
                <div class="mx-3 px-3">
                    <a href="https://digitechinfra.com/public/img/mahnoor.mp4" class="glightbox" data-type="video">
                        <img src="https://digitechinfra.com/public/img/thumb-mahnoor.PNG" class="w-100 mt-4 testimoniyal-thumbnail" alt="Video Thumbnail">
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Testimonial Section End -->

<a href="https://wa.me/923342591363?text=Hello,%20I%20want%20to%20know%20more%20about%20this%20training%20program%3F"
    class="whatsapp-float" target="_blank">
    <i class="fab fa-whatsapp whatsapp-icon"></i>
</a>

<!-- jQuery and Slick Slider -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>
<!-- GLightbox JS -->
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

<script>
// Handle email input: convert to lowercase and prevent spaces
$(document).ready(function() {
    $('#emailInput').on('input', function() {
        let value = $(this).val();
        // Convert to lowercase
        value = value.toLowerCase();
        // Remove spaces
        value = value.replace(/\s/g, '');
        $(this).val(value);
    });
    
    // Prevent space key press
    $('#emailInput').on('keydown', function(e) {
        if (e.key === ' ') {
            e.preventDefault();
        }
    });
});

// Slick Slider for Courses
$('.responsive').slick({
    dots: true,
    infinite: true,
    speed: 300,
    slidesToShow: 5,
    slidesToScroll: 2,
    autoplay: true,
    autoplaySpeed: 2000,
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
    }]
});

// Slick Slider for Testimonials
$('.center').slick({
    dots: true,
    centerMode: true,
    centerPadding: '120px',
    slidesToShow: 3,
    responsive: [
        {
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

// Initialize GLightbox for testimonial videos
const lightbox = GLightbox({
    selector: '.glightbox',
    touchNavigation: true,
    loop: true,
    autoplayVideos: true,
    closeButton: true,
    zoomable: false
});
</script>
<script>
                        function onSubmit(token) {
                            document.getElementById("contact-form").submit();
                        }

                        grecaptcha.ready(function() {
                            grecaptcha.execute('6Lf1S-0pAAAAAMHW2vPUab2-0xCq42q8thFEiFtW', {
                                action: 'submit'
                            }).then(function(token) {
                                document.getElementById("g-recaptcha-response").value = token;
                            });
                        });
                    </script>


@include('footer')