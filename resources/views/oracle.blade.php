@include('header')

<!-- BANNER START -->
<section>
    <div class="container-fluid banner-bg py-5 wrapper mob-app-dev" style="overflow: visible">
        <div class="py-5">
            <div class="row R-back mx-0 py-5">
                <div class="col-lg-1"></div>
                <div class="col-12 col-md-12 col-lg-9 text-white alingment-div">
                    <p class="pro-H lh-sm" style="font-size: clamp(2.5rem, 2.1484rem + 1.875vw, 4.375rem)">
                        Oracle Consulting Services
                    </p>
                    <p style="font-size: clamp(0.9375rem, 0.832rem + 0.5625vw, 1.5rem)">
                        Get the most out of your ERP investment with a Digitech Infra.
                        With decades of experience, our Oracle consultants deliver
                        business value with lower risk.
                    </p>
                    <a href="#schedule">
                        <button class="btn btn-light mb-4 py-2 px-4 rounded-3 fw-bold border-0 shadow-none"
                            style="color: #2b3690">
                            Talk to an expert
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- BANNER END -->

<!-- CTA SECTION STR -->
<section>
    <div class="container py-5 my-5">
        <div class="row m-auto">
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto order-prop2">
                <div class="alingment-div my-3">
                    <p class="text-primary mb-2">ORACLE Fusion Cloud</p>
                    <h2 class="m-auto lh-sm heading pb-3 text-black">
                        Supporting your
                        <span style="color: #2b3690"> Oracle </span> transition at every
                        stage
                    </h2>
                    <p class="m-auto lh-base para mb-4">
                        Our consultants combine proven methodology, cloud-focused
                        accelerators, and project management expertise to deliver a
                        predictable, outcome-driven transformation.
                    </p>
                    <p class="m-auto lh-base para mb-4">
                        Don’t leave your Oracle project to chance — work with Digitech
                        Infra who prioritize your success and get your Oracle Fusion
                        cloud implementation and upgrades right the first time.
                    </p>
                    <a href="#schedule">
                        <button class="cta-btn mb-4 py-2 px-4 rounded-3 border-0 btn-blue">
                            Get Started
                        </button>
                    </a>
                </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto order-prop1">
                <div class="text-center my-3">
                    <img src="{{ asset('img/ORACLE_fusion_cloud.png') }}" alt="Oracle Fusion Cloud"
                        class="img-fluid m-auto" />
                </div>
            </div>
        </div>
    </div>
</section>
<!-- CTA SECTION STR -->

<!-- Awesome Services Section Str -->
<section class="services-1 container-fluid py-lg-5 bg-ovel">
    <div class="services-1-bg mb-lg-5"></div>
    <a href="#servicesSection1"
        class="move-to-services-btn out-of-view position-absolute start-50 p-3 rounded-circle btn-blue" role="button">
        <i class="fa-solid fa-chevron-down fs-3"></i>
    </a>
    <div class="container px-lg-5 py-5">
        <div class="ps-lg-5 pt-5" id="servicesSection1">
            <div class="services-1-hero mx-auto mx-lg-5 py-5 w-75">
                <p class="text-center text-md-start" style="color: #e3471f">
                    Awesome Services
                </p>
                <h2 class="Industry-specific-width text-center text-white text-md-start">
                    Industry-specific consulting expertise
                </h2>
            </div>
            <div
                class="row gy-4 gx-5 justify-content-center justify-content-lg-end services-1-cards-wrapper ps-lg-5 mx-4 mx-sm-0">
                <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4">
                    <div class="card oracle-card shadow-sm p-3 my-card">
                        <div class="pb-3 overflow-hidden text-white text-start">
                            <img src="{{ asset('img/oracle.png') }}" class="img-fluid ms-1 my-4 mt-4" alt="Oracle"
                                loading="lazy" />
                            <p class="fst-italic m-0">Expertise in</p>
                            <h6>Oracle Database</h6>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4">
                    <div class="card oracle-card shadow-sm p-3 my-card">
                        <div class="pb-3 overflow-hidden text-white text-start">
                            <img src="{{ asset('img/oracle.png') }}" class="img-fluid ms-1 my-4 mt-4" alt="Oracle"
                                loading="lazy" />
                            <p class="fst-italic m-0">Expertise in</p>
                            <h6>Oracle Database Performance and Tuning</h6>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4">
                    <div class="card oracle-card shadow-sm p-3 my-card">
                        <div class="pb-3 overflow-hidden text-white text-start">
                            <img src="{{ asset('img/oracle.png') }}" class="img-fluid ms-1 my-4 mt-4" alt="Oracle"
                                loading="lazy" />
                            <p class="fst-italic m-0">Expertise in</p>
                            <h6>
                                CSPE: Oracle Cloud Platform - Oracle Cloud Platform Data
                                Management
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Awesome Services Section End -->

<!-- Our Oracle Service Portfolio Section Str -->
<section class="process container-fluid my-3"
    style="background: url({{ asset('img/applaunch-bg.png') }}) no-repeat top 70% left 70%;">
    <div class="container-md py-3">
        <div class="process-hero mb-3 text-center px-3 px-sm-5">
            <h2 class="m-auto lh-sm heading text-black">
                Our Oracle Service Portfolio
            </h2>
            <p class="m-auto lh-sm w_para para lh-lg py-3" style="color: #67687a">
                Delivering high-impact consulting, implementation, and managed
                services across Oracle E-Business Suite (EBS) and Oracle Fusion
                platforms
            </p>
        </div>
        <div class="process-wrapper py-0 py-lg-5 pe-xxl-5">
            <div
                class="row g-3 pe-xl-5 me-xl-3 me-xxl-5 mx-1 mx-md-4 mx-sm-0 justify-content-center justify-content-md-start">
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card shadow p-2 border-0 h-100 my-card">
                        <div class="card-body pb-3 overflow-hidden">
                            <img src="{{ asset('img/ebs_consulting.png') }}" class="img-fluid services-icon ms-1 mb-2"
                                alt="EBS Consulting" loading="lazy" />
                            <h3 class="card-title ms-3">
                                Oracle EBS Consulting (On-site / Offsite)
                            </h3>
                            <div class="card-text pt-3">
                                Strategic advisory and technical consulting tailored to
                                business needs.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card shadow p-2 border-0 h-100 my-card">
                        <div class="card-body pb-3 overflow-hidden">
                            <img src="{{ asset('img/ebs_upgrade.png') }}" class="img-fluid services-icon ms-1 mb-2"
                                alt="EBS Upgrade" loading="lazy" />
                            <h3 class="card-title ms-3">EBS Upgrade (11i to R12.x)</h3>
                            <div class="card-text pt-3">
                                Secure, efficient upgrades to the latest Oracle versions
                                with minimal disruption.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card shadow p-2 border-0 h-100 my-card">
                        <div class="card-body pb-3 overflow-hidden">
                            <img src="{{ asset('img/ebs_testing &_optimization.png') }}"
                                class="img-fluid services-icon ms-1 mb-2" alt="EBS Testing" loading="lazy" />
                            <h3 class="card-title ms-3">EBS Testing & Optimization</h3>
                            <div class="card-text pt-3">
                                Comprehensive validation, issue resolution, and performance
                                fine-tuning.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card shadow p-2 border-0 h-100 my-card">
                        <div class="card-body pb-3 overflow-hidden">
                            <img src="{{ asset('img/ebs_data_migration.png') }}"
                                class="img-fluid services-icon ms-1 mb-2" alt="EBS Data Migration" loading="lazy" />
                            <h3 class="card-title ms-3">EBS Data Migration</h3>
                            <div class="card-text pt-3">
                                End-to-end, secure data transfer ensuring integrity and
                                compliance.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card shadow p-2 border-0 h-100 my-card">
                        <div class="card-body pb-3 overflow-hidden">
                            <img src="{{ asset('img/ebs_integration.png') }}" class="img-fluid services-icon ms-1 mb-2"
                                alt="EBS Integration" loading="lazy" />
                            <h3 class="card-title ms-3">EBS Integration</h3>
                            <div class="card-text pt-3">
                                Connecting Oracle EBS with third-party platforms for
                                seamless interoperability.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card shadow p-2 border-0 h-100 my-card">
                        <div class="card-body pb-3 overflow-hidden">
                            <img src="{{ asset('img/custom_development.png') }}"
                                class="img-fluid services-icon ms-1 mb-2" alt="Custom Development" loading="lazy" />
                            <h3 class="card-title ms-3">Custom Development</h3>
                            <div class="card-text pt-3">
                                Bespoke Oracle enhancements designed to extend functionality
                                and meet unique requirements.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card shadow p-2 border-0 h-100 my-card">
                        <div class="card-body pb-3 overflow-hidden">
                            <img src="{{ asset('img/managed &_support_services.png') }}"
                                class="img-fluid services-icon ms-1 mb-2" alt="Managed Services" loading="lazy" />
                            <h3 class="card-title ms-3">
                                Managed & Support Services (DBA / Apps)
                            </h3>
                            <div class="card-text pt-3">
                                Proactive monitoring, maintenance, and optimization for
                                continuous reliability.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card shadow p-2 border-0 h-100 my-card">
                        <div class="card-body pb-3 overflow-hidden">
                            <img src="{{ asset('img/oracle_discoverer &_business_intelligence.png') }}"
                                class="img-fluid services-icon ms-1 mb-2" alt="BI" loading="lazy" />
                            <h3 class="card-title ms-3">
                                Oracle Discoverer & Business Intelligence
                            </h3>
                            <div class="card-text pt-3">
                                Advanced analytics and reporting for data-driven
                                decision-making.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card shadow p-2 border-0 h-100 my-card">
                        <div class="card-body pb-3 overflow-hidden">
                            <img src="{{ asset('img/oracle_fusion_application_services.png') }}"
                                class="img-fluid services-icon ms-1 mb-2" alt="Fusion Services" loading="lazy" />
                            <h3 class="card-title ms-3">
                                Oracle Fusion Application Services
                            </h3>
                            <div class="card-text pt-3">
                                Implementation, support, and optimization of Oracle’s
                                next-generation enterprise solutions.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Our Oracle Service Portfolio Section End -->

<!-- Cloud Consulting Section Str -->
<section>
    <div class="container-fluid py-5" style="background-color: #051641">
        <div class="container py-5">
            <div class="row m-auto">
                <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-lg-4 px-sm-2 px-md-3 m-auto order-prop2">
                    <div class="alingment-div text-white my-3">
                        <h2 class="m-auto lh-sm heading pb-3">
                            Cloud Consulting – Accelerate Innovation with the Power of
                            Cloud
                        </h2>
                        <p class="m-auto lh-base para mb-4">
                            At Digitech Infra, we help organizations unlock the full
                            potential of cloud computing — delivering speed, agility, and
                            scalability that drive innovation and reduce IT costs.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto order-prop1">
                    <div class="text-center my-3">
                        <img src="{{ asset('img/car.png') }}" alt="Cloud" class="img-fluid m-auto rounded-3" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Cloud Consulting Section End -->

<!-- Oracle Technology Consultancy Section Str -->
<section>
    <div class="container-fluid py-5 mb-5">
        <div class="container my-5">
            <div class="text-center w-75 m-auto">
                <h2 class="m-auto lh-sm heading" style="color: #2b3690">
                    Oracle Technology Consultancy – Ensuring Performance, Availability
                    & Scalability
                </h2>
                <h2 class="m-auto lh-base fw-bold py-3 sub-head">
                    As part of our cloud and enterprise services, Digitech Infra
                    offers specialized Oracle Technology Consulting designed to
                    enhance the performance, reliability, and scalability of
                    mission-critical systems.
                </h2>
                <h2 class="m-auto lh-base fw-bold py-3 sub-head">
                    Our Oracle-certified experts provide end-to-end consulting and
                    implementation services across:
                </h2>
            </div>
            <div class="row py-5">
                <div class="col-sm-12 col-md-6 col-lg-3 col-12">
                    <div class="rounded bg-white px-3 py-4 pb-5 my-3 aling-div icon-img shadow small-card my-card">
                        <img src="{{ asset('img/oracle_upgrades.webp') }}" alt="Upgrades" class="img-fluid" />
                        <h2 class="m-auto lh-base fw-bold py-3 sub-head">
                            Oracle Upgrades
                        </h2>
                        <p class="m-auto lh-sm para pb-lg-2 pb-md-0 pb-sm-0">
                            Seamless version upgrades with zero data loss and minimal
                            downtime.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-3 col-12">
                    <div class="rounded bg-white px-3 py-4 pb-5 my-3 aling-div icon-img shadow small-card my-card">
                        <img src="{{ asset('img/Content Management System.png') }}" alt="DB"
                            class="img-fluid icon-img shadow" />
                        <h2 class="m-auto lh-base fw-bold py-3 sub-head">
                            Database Cloning & Replication
                        </h2>
                        <p class="m-auto lh-sm para pb-lg-4 pb-md-0 pb-sm-0">
                            High-precision replication and cloning strategies for test,
                            development, and production environments.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-3 col-12">
                    <div
                        class="rounded bg-white px-3 py-4 pb-md-5 pb-lg-4 my-3 aling-div icon-img shadow small-card my-card">
                        <img src="{{ asset('img/E-Commerce_1.png') }}" alt="High Availability" class="img-fluid" />
                        <h2 class="m-auto lh-base fw-bold py-3 sub-head">
                            High Availability & Disaster Recovery
                        </h2>
                        <p class="m-auto lh-sm para padding-text">
                            Designing robust architectures to ensure continuous uptime and
                            business continuity.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-3 col-12">
                    <div class="rounded bg-white px-3 py-4 pb-5 my-3 icon-img shadow small-card my-card">
                        <img src="{{ asset('img/Web Applications.png') }}" alt="Cloud Migration" class="img-fluid" />
                        <h2 class="m-auto lh-base fw-bold py-3 sub-head">
                            Cloud Migration
                        </h2>
                        <p class="m-auto lh-sm para">
                            Secure, efficient migration of Oracle databases and
                            applications to private, public, or hybrid cloud environments.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Oracle Technology Consultancy Section end -->

<!-- Schedule a Consultation Section Str -->
<section>
    <div class="container-fluid bg-7 pb-5">
        <div class="container">
            <div class="row m-auto">
                <div class="col-md-6 col-lg-6 col-12">
                    <div class="form-sec-div pb-2">
                        <div class="top-div shadow" style="background-color: #2b3690;width: 80%;border-radius: 8px;">
                            <p id="schedule" class="text-white text-center fw-bold py-2 m-0 fs-4">
                                Schedule a Consultation
                            </p>
                        </div>

                        @if (session('success') && !request()->ajax())
                            <script>
                                Swal.fire({
                                    position: 'center',
                                    icon: 'success',
                                    title: '{{ session('success') }}',
                                    showConfirmButton: false,
                                    timer: 3000,
                                    customClass: {
                                        popup: 'swal-popup-custom'
                                    },
                                    backdrop: true
                                });
                            </script>
                        @endif

                        <form action="{{ route('consultation_submit') }}" method="POST" class="px-4"
                            id="consultationForm">
                            @csrf

                            {{-- Name --}}
                            <div class="mb-3">
                                <input type="text" id="fullName" name="name"
                                    oninput="this.value = this.value.replace(/[^A-Za-z\s]/g,'')"
                                    class="input-placeholder form-control" placeholder="Full Name *">
                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="mb-3">
                                <input type="email" id="emailInput" name="email" value="{{ old('email') }}"
                                    class="input-placeholder form-control @error('email') is-invalid @enderror"
                                    placeholder="Email *">
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <style>
                                input[type="email"] {
                                    color: #000 !important;
                                }

                                input:-webkit-autofill,
                                input:-webkit-autofill:focus,
                                input:-webkit-autofill:hover {
                                    -webkit-text-fill-color: #000 !important;
                                    transition: background-color 9999s ease-in-out 0s;
                                }
                            </style>



                            {{-- Phone --}}
                            <div class="mb-3">
                                <input type="text" name="phone"
                                    oninput="this.value = this.value.replace(/[^0-9]/g,'')"
                                    class="input-placeholder form-control" placeholder="Phone Number *">
                                @error('phone')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Interest --}}
                            <div class="mb-3">
                                <select name="interest"
                                    class="form-select input-placeholder-select @error('interest') is-invalid @enderror">
                                    <option value="">I am interested in</option>
                                    <option value="Oracle EBS"
                                        {{ old('interest') == 'Oracle EBS' ? 'selected' : '' }}>
                                        Oracle EBS</option>
                                    <option value="Fusion Cloud"
                                        {{ old('interest') == 'Fusion Cloud' ? 'selected' : '' }}>Fusion Cloud</option>
                                    <option value="Cloud Migration"
                                        {{ old('interest') == 'Cloud Migration' ? 'selected' : '' }}>Cloud Migration
                                    </option>
                                    <option value="Managed Services"
                                        {{ old('interest') == 'Managed Services' ? 'selected' : '' }}>Managed Services
                                    </option>
                                </select>
                                @error('interest')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Message --}}
                            <div class="mb-3">
                                <textarea name="message" rows="4" class="input-placeholder form-control @error('message') is-invalid @enderror"
                                    placeholder="How can we help?" style="line-height: 20px">{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- CAPTCHA --}}
                            <div class="mb-3">
                                <div class="g-recaptcha" data-sitekey="6Lf1S-0pAAAAAMHW2vPUab2-0xCq42q8thFEiFtW">
                                </div>
                                <div class="captcha-error text-danger small mt-1 text-center">
                                    @error('g-recaptcha-response')
                                        {{ $message }}
                                    @enderror
                                </div>

                            </div>

                            <style>
                                /* Default reCAPTCHA width */
                                .g-recaptcha {
                                    transform: scale(1);
                                    transform-origin: top left;
                                    width: 100%;
                                    max-width: 304px;
                                    margin: 0 auto;
                                }

                                /* Shrink CAPTCHA for screens <= 361px */
                                @media (max-width: 361px) {
                                    .g-recaptcha {
                                        transform: scale(0.7);
                                        transform-origin: top left;
                                        max-width: 200px;
                                    }
                                }

                                @media (max-width: 769px) {
                                    .g-recaptcha {
                                        transform: scale(0.7);
                                        transform-origin: top left;
                                        max-width: 200px;
                                    }
                                }

                                /* Full screen center modal style for small screens too */
                                .swal-popup-custom {
                                    max-width: 90%;
                                    width: auto;
                                    padding: 1.5rem 2rem;
                                    font-size: 1rem;
                                    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
                                    border-radius: 12px;
                                    text-align: center;
                                }

                                /* Optional: make backdrop slightly transparent */
                                .swal2-container {
                                    background-color: rgba(0, 0, 0, 0.4) !important;
                                }
                            </style>

                            <div class="gap-1 mx-auto my-4 text-center">
                                <button class="btn fs-5 w-100 btnnnn-color" type="submit">
                                    Submit
                                </button>
                            </div>
                        </form>


                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-12 m-auto">
                    <div class="first-div text-white d-flex my-5 gap-3 justify-content-center">
                        <div>
                            <img src="{{ asset('img/mail-img.png') }}" alt="Email" class="img-fluid" />
                        </div>
                        <div>
                            <span>Mail address</span>
                            <p>contact@digitechinfra.com</p>
                        </div>
                    </div>
                    <div class="first-div text-white ps-lg-5 d-flex my-5 gap-3 justify-content-center">
                        <div>
                            <img src="{{ asset('img/telephone.png') }}" alt="Phone" class="img-fluid" />
                        </div>
                        <div>
                            <span>Telephone number</span>
                            <p>+92 (21) 38898330</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<script>
    $(document).ready(function() {
        $('#consultationForm').on('submit', function(e) {
            e.preventDefault();

            let form = $(this);
            let url = form.attr('action');
            let formData = new FormData(this);

            // Disable submit button
            let submitBtn = form.find('button[type="submit"]');
            submitBtn.prop('disabled', true).text('Submitting...');

            // Clear previous errors
            form.find('.is-invalid').removeClass('is-invalid');
            form.find('.invalid-feedback').text('');
            form.find('.captcha-error').text('');

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: response.success,
                            showConfirmButton: false,
                            timer: 3000,
                            customClass: {
                                popup: 'swal-popup-custom'
                            },
                            backdrop: true
                        });

                        form[0].reset();
                        if (typeof grecaptcha !== 'undefined') grecaptcha.reset();
                    }
                },
                error: function(xhr) {

                    console.log(xhr.responseText);

                    if (xhr.status === 422) {

                        let errors = xhr.responseJSON.errors;

                        $.each(errors, function(key, value) {

                            if (key === 'g-recaptcha-response') {
                                form.find('.captcha-error').text(value[0]);

                            } else {

                                let input = form.find('[name="' + key + '"]');

                                input.addClass('is-invalid');
                                input.next('.invalid-feedback').text(value[0]);

                            }

                        });
                    }
                },

                complete: function() {
                    // Re-enable submit button after AJAX completes
                    submitBtn.prop('disabled', false).text('Submit');
                }
            });
        });
    });
</script>

<style>
    /* SweetAlert custom */
    .swal-popup-custom {
        max-width: 90%;
        width: auto;
        padding: 1.5rem 2rem;
        font-size: 1rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        border-radius: 12px;
        text-align: center;
    }

    .swal2-container {
        background-color: rgba(0, 0, 0, 0.4) !important;
    }

    /* reCAPTCHA responsive */
    .g-recaptcha {
        transform: scale(1);
        transform-origin: top left;
        width: 100%;
        max-width: 304px;
        margin: 0 auto;
    }

    @media (max-width: 769px) {
        .g-recaptcha {
            transform: scale(0.7);
            max-width: 200px;
        }
    }

    @media (max-width: 361px) {
        .g-recaptcha {
            transform: scale(0.7);
            max-width: 200px;
        }
    }
</style>
<!-- Schedule a Consultation Section End -->

<script>
    // Scroll Button Logic
    const button = document.querySelector(".move-to-services-btn");
    const targetSection = document.querySelector(".services-1");
    window.addEventListener("scroll", () => {
        const targetRect = targetSection.getBoundingClientRect();
        if (Math.round(targetRect.top) >= Math.round(window.innerHeight - 25)) {
            button.classList.add("out-of-view");
        } else {
            button.classList.remove("out-of-view");
        }
    });

    // Form Capitalization Logic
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
        if (e.key === " ") e.preventDefault();
    });
    emailInput.addEventListener("input", function() {
        this.value = this.value.replace(/\s/g, "");
    });
</script>

@include('footer')