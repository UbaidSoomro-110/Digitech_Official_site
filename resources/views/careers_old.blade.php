@include('header')

<style>
    :root {
        --primary-navy: #181F44;
        --electric-blue: #66CCFF;
        --deep-slate: #2D3748;
        --soft-silver: #F8FAFC;
        --glass-white: rgba(255, 255, 255, 0.9);
        --transition-smooth: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    body {
        background-color: #fff;
        overflow-x: hidden;
    }

    /* -----------------------------------------
       Core Values: Staggered Glass Design
    ----------------------------------------- */
    .core-section {
        padding: 100px 0;
        background: radial-gradient(circle at 10% 20%, rgba(102, 204, 255, 0.05) 0%, rgba(255, 255, 255, 1) 90%);
    }

    .value-card {
        border: 1px solid #eef2f6;
        border-radius: 30px;
        background: #fff;
        padding: 45px 35px;
        transition: var(--transition-smooth);
        height: 100%;
        position: relative;
    }

    .value-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 30px 60px rgba(24, 31, 68, 0.08);
        border-color: var(--electric-blue);
    }

    .icon-wrapper {
        width: 80px;
        height: 80px;
        background: var(--soft-silver);
        border-radius: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 30px;
        transition: var(--transition-smooth);
    }

    .value-card:hover .icon-wrapper {
        background: var(--primary-navy);
        transform: rotate(-8deg);
    }

    .value-card:hover .icon-wrapper img {
        filter: brightness(0) invert(1);
    }

    /* -----------------------------------------
       Vacancies: Integrated Sidebar & Content
    ----------------------------------------- */
    .careers-main-container {
        padding: 80px 0;
    }

    /* Sidebar - Scrollable on Mobile */
    .vacancy-sidebar {
        position: sticky;
        top: 100px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .nav-pill-custom {
        padding: 20px 25px;
        border-radius: 18px;
        cursor: pointer;
        font-weight: 700;
        color: var(--deep-slate);
        transition: var(--transition-smooth);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--soft-silver);
        border: 1px solid transparent;
    }

    .nav-pill-custom:hover {
        background: #fff;
        border-color: var(--electric-blue);
        color: var(--primary-navy);
    }

    .nav-pill-custom.active {
        background: var(--primary-navy);
        color: #fff;
        box-shadow: 0 15px 30px rgba(24, 31, 68, 0.2);
    }

    /* Job Card Styling */
    .job-listing-card {
        background: #fff;
        border-radius: 25px;
        padding: 40px;
        margin-bottom: 30px;
        border: 1px solid #f0f4f8;
        transition: var(--transition-smooth);
        position: relative;
        overflow: hidden;
    }

    .job-listing-card:hover {
        border-color: var(--electric-blue);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.04);
    }

    .job-status-tag {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-weight: 800;
        background: rgba(102, 204, 255, 0.15);
        color: var(--primary-navy);
        padding: 6px 16px;
        border-radius: 50px;
        display: inline-block;
        margin-bottom: 15px;
    }

    .btn-apply-now {
        background: var(--primary-navy);
        color: white;
        padding: 14px 35px;
        border-radius: 14px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        transition: var(--transition-smooth);
    }

    .btn-apply-now:hover {
        background: var(--electric-blue);
        color: var(--primary-navy);
        transform: translateX(5px);
    }

    /* CV Bank Gradient Form */
    .cv-bank-card {
        background: linear-gradient(135deg, var(--primary-navy) 0%, #0a0e24 100%);
        border-radius: 30px;
        padding: 50px;
        color: white;
        text-align: center;
    }

    .form-input-custom {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        padding: 18px;
        border-radius: 15px;
        margin-bottom: 20px;
    }

    .form-input-custom:focus {
        background: rgba(255, 255, 255, 0.15);
        border-color: var(--electric-blue);
        box-shadow: none;
        color: #fff;
    }

    .more-content {
        display: none;
    }

    .more-content.active {
        display: block;
        animation: fadeIn 0.4s ease;
    }

    .see-more-btn {
        background: none;
        border: none;
        color: var(--electric-blue);
        font-weight: 700;
        cursor: pointer;
        margin-bottom: 15px;
        padding: 0;
    }

    .see-more-btn:hover {
        text-decoration: underline;
    }

    /* -----------------------------------------
       Animations & Responsiveness
    ----------------------------------------- */
    .tab-content-pane {
        display: none;
    }

    .tab-content-pane.active {
        display: block;
        animation: slideInUp 0.6s cubic-bezier(0.23, 1, 0.32, 1);
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Tablet/Mobile Adjustments */
    @media (max-width: 991px) {
        .vacancy-sidebar {
            flex-direction: row;
            overflow-x: auto;
            position: relative;
            top: 0;
            padding-bottom: 15px;
            margin-bottom: 30px;
            border-right: none;
            scrollbar-width: none;
            /* Hide scrollbar Firefox */
        }

        .vacancy-sidebar::-webkit-scrollbar {
            display: none;
        }

        /* Hide scrollbar Chrome */

        .nav-pill-custom {
            white-space: nowrap;
            padding: 12px 20px;
        }

        .nav-pill-custom i:last-child {
            display: none;
        }
    }

    @media (max-width: 576px) {
        .job-listing-card {
            padding: 25px;
        }

        .core_h2 {
            font-size: 1.8rem;
        }

        .job-listing-card .d-flex {
            flex-direction: column;
            gap: 12px;
        }

        .job-listing-card .btn-apply-now {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="wrapper">

    <!-- Breadcrumbs (KEPT ORIGINAL AS REQUESTED) -->
    <div class="container-fluid ban-back">
        <div class="row R-back text-center">
            <p class="pro-H">Careers</p>
            <p class="pro-crumb">
                <a class="heading-tags" href="/">Home </a>
                <i class="fa-solid fa-angles-right" style="color: #66CCFF;"></i>
                <a class="heading-tags" href="">Careers</a>
            </p>
        </div>
    </div>

    <!-- Core Values Section -->
    <section class="core-section">
        <div class="container text-center">
            <h2 class="core_h2 mb-3 fw-bolder">Core Values</h2>
            <p class="text-muted mb-5 mx-auto" style="max-width: 800px;">Every day, we greet a world of opportunities,
                disruptive ideas, and technologies with renewed excitement.
                Six core values guide every decision we make as individuals and as teams.</p>

            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="value-card shadow-sm">
                        <div class="icon-wrapper">
                            <img src="{{ asset('img/pro.png') }}" style="height: 38px;">
                        </div>
                        <h4 class="fw-bold mb-3">Be Proactive</h4>
                        <p class="text-muted small mb-0">Anticipate challenges before they arise. We empower our team to
                            take ownership and lead from day one.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="value-card shadow-sm">
                        <div class="icon-wrapper">
                            <img src="{{ asset('img/res.png') }}" style="height: 38px;">
                        </div>
                        <h4 class="fw-bold mb-3">Respect For All</h4>
                        <p class="text-muted small mb-0">Diversity is our strength. We maintain an inclusive environment
                            where every unique voice is heard and valued.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="value-card shadow-sm">
                        <div class="icon-wrapper">
                            <img src="{{ asset('img/open.png') }}" style="height: 38px;">
                        </div>
                        <h4 class="fw-bold mb-3">Openness</h4>
                        <p class="text-muted small mb-0">Transparency drives trust. We encourage sharing bold ideas,
                            even if they challenge the status quo.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vacancies Section -->
    <section class="careers-main-container">
        <div class="container">
            <div class="row gx-lg-5">
                <!-- Sidebar (Responsive Navigation) -->
                <div class="col-lg-4">
                    <div class="vacancy-sidebar">
                        <div class="nav-pill-custom active" onclick="switchTab(this, 'dev-content')">
                            <span><i class="fas fa-terminal me-2"></i> Development</span>
                            <i class="fas fa-chevron-right small"></i>
                        </div>
                        <div class="nav-pill-custom" onclick="switchTab(this, 'design-content')">
                            <span><i class="fas fa-palette me-2"></i> Designing</span>
                            <i class="fas fa-chevron-right small"></i>
                        </div>
                        <div class="nav-pill-custom" onclick="switchTab(this, 'market-content')">
                            <span><i class="fas fa-chart-line me-2"></i> Marketing</span>
                            <i class="fas fa-chevron-right small"></i>
                        </div>
                        <div class="nav-pill-custom" onclick="switchTab(this, 'train-content')">
                            <span><i class="fas fa-university me-2"></i> Training</span>
                            <i class="fas fa-chevron-right small"></i>
                        </div>
                        <div class="nav-pill-custom" onclick="switchTab(this, 'cv-content')">
                            <span><i class="fas fa-file-invoice me-2"></i> CV Bank</span>
                            <i class="fas fa-chevron-right small"></i>
                        </div>
                    </div>
                </div>

                <!-- Content Area -->
                <div class="col-lg-8">

                    <!-- Development -->
                    <div id="dev-content" class="tab-content-pane active">

                        <!-- Senior Java Developer -->
                        <div class="job-listing-card">
                            <span class="job-status-tag">Full Time</span>
                            <h3 class="fw-bold mb-2">Senior Java Developer (Team Lead)</h3>

                            <p class="text-muted mb-2"><strong>Headline:</strong> Hiring: Senior Java Developer / Team
                                Lead (ERP Specialist)</p>

                            <p class="text-muted small mb-2">
                                We are looking for a seasoned Senior Java Developer to take ownership of a
                                comprehensive, large-scale ERP system.
                                This project involves managing over 150 controllers and 180+ entity classes across
                                modules including Finance, HR, Sales, and Inventory.
                            </p>

                            <!-- ALWAYS VISIBLE -->
                            <p class="text-muted small mb-3">
                                If you enjoy untangling complex business logic and optimizing high-impact legacy
                                systems, this is for you.
                            </p>

                            <!-- HIDDEN CONTENT -->
                            <div class="more-content">
                                <p class="fw-bold mb-2">Key Responsibilities:</p>
                                <ul class="text-muted small mb-3">
                                    <li>Lead the maintenance and architectural evolution of a full-scale ERP.</li>
                                    <li>Manage complex modules (Sales, HR Payroll, Reporting, and Finance).</li>
                                    <li>Conduct code reviews and oversee a mid-level developer.</li>
                                    <li>Optimize heavy reporting logic (handling large-scale DAOs and complex SQL
                                        queries).</li>
                                </ul>

                                <p class="fw-bold mb-2">Requirements:</p>
                                <ul class="text-muted small mb-4">
                                    <li>Experience: 5–7+ years in Java development.</li>
                                    <li>Tech Stack: Expert-level Java 8, Spring MVC, and Hibernate/JPA.</li>
                                    <li>Database: Strong SQL skills for complex reporting and data integrity.</li>
                                    <li>Domain: Previous experience with ERP, Fintech, or large-scale Management Systems
                                        is highly preferred.</li>
                                </ul>
                            </div>

                            <!-- SEE MORE BUTTON -->
                            <button class="see-more-btn" onclick="toggleMore(this)">
                                See More
                            </button>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">Market Competitive Salary</span>
                                <a href="{{ url('/apply?value=Senior Java Developer') }}" class="btn-apply-now">
                                    Apply Position
                                </a>
                            </div>
                        </div>


                        <!-- Mid-Level Java Developer -->
                        <div class="job-listing-card">
                            <span class="job-status-tag">Full Time</span>
                            <h3 class="fw-bold mb-2">Mid-Level Java Developer</h3>

                            <p class="text-muted mb-2"><strong>Headline:</strong> Hiring: Mid-Level Java Developer
                                (Spring MVC / Hibernate)</p>

                            <p class="text-muted small mb-3">
                                Are you a Java developer with a solid foundation in Spring and Hibernate? We are
                                expanding our team to maintain and enhance a robust ERP platform. You will work closely
                                with a Senior Lead to squash bugs, implement new features, and ensure system stability.
                            </p>

                            <div class="more-content">

                                <p class="fw-bold mb-2">Key Responsibilities:</p>
                                <ul class="text-muted small mb-3">
                                    <li>Handle routine maintenance and bug fixing across HR, Inventory, and CRM modules.
                                    </li>
                                    <li>Develop and maintain CRUD and configuration modules.</li>
                                    <li>Support the Senior Developer in optimizing system performance.</li>
                                    <li>Work with REST APIs and Java 8 legacy code.</li>
                                </ul>

                                <p class="fw-bold mb-2">Requirements:</p>
                                <ul class="text-muted small mb-4">
                                    <li>Experience: 3–4 years of professional experience.</li>
                                    <li>Tech Stack: Proficient in Java 8, Spring MVC, and Hibernate.</li>
                                    <li>Skills: Solid understanding of SQL and RESTful services.</li>
                                    <li>Mindset: Strong problem-solving skills and the ability to navigate a large,
                                        established codebase.</li>
                                </ul>

                            </div>

                            <button class="see-more-btn" onclick="toggleMore(this)">
                                See More
                            </button>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">Market Competitive Salary</span>
                                <a href="{{ url('/apply?value=Mid-Level Java Developer') }}" class="btn-apply-now">
                                    Apply Position
                                </a>
                            </div>
                        </div>

                    </div>

                    <!-- CV Bank -->
                    <div id="cv-content" class="tab-content-pane">
                        <div class="cv-bank-card shadow-lg">
                            <div class="mb-4">
                                <i class="fas fa-cloud-upload-alt fa-3x mb-3 text-info"></i>
                                <h2 class="fw-bold">Join Our Talent Pool</h2>
                                <p class="opacity-75">Didn't find a suitable role? Upload your CV and we'll reach out
                                    when we have a match.</p>
                            </div>

                            <form method="post" action="{{ route('cv') }}" enctype="multipart/form-data"
                                class="text-start">
                                @csrf
                                <div class="row justify-content-center">
                                    <div class="col-md-10">
                                        <input type="email" class="form-control form-input-custom" name="email"
                                            placeholder="Your Email Address" required>
                                        <input type="file" class="form-control form-input-custom" name="file"
                                            required onchange="document.getElementById('uploadBtn').disabled = false;">
                                        <div class="my-5 d-flex justify-content-center">
                                            <div class="g-recaptcha"
                                                data-sitekey="6Lf1S-0pAAAAAMHW2vPUab2-0xCq42q8thFEiFtW"></div>
                                        </div>
                                        <button class="btn-apply-now w-100 py-3 border-0 mt-2" id="uploadBtn"
                                            style="background: var(--electric-blue); color: var(--primary-navy);"
                                            disabled>Submit Your Resume</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Placeholder for Design/Market/Train -->
                    <div id="design-content" class="tab-content-pane">
                        <div class="job-listing-card text-center py-5">
                            <h4 class="fw-bold text-muted">No Openings in Designing</h4>
                            <p>We are always looking for creative talent. Please upload your portfolio to our CV Bank!
                            </p>
                        </div>
                    </div>
                    <div id="market-content" class="tab-content-pane">
                        <div class="job-listing-card text-center py-5">
                            <h4 class="fw-bold text-muted">No Openings in Marketing</h4>
                            <p>We are always looking for creative talent. Please upload your portfolio to our CV Bank!
                            </p>
                        </div>
                    </div>
                    <div id="train-content" class="tab-content-pane">
                        <div class="job-listing-card text-center py-5">
                            <h4 class="fw-bold text-muted">No Openings in Trainings</h4>
                            <p>We are always looking for creative talent. Please upload your portfolio to our CV Bank!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom Illustration -->
    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-md-5 text-center">
                <img src="{{ asset('img/career1.png') }}" class="img-fluid"
                    style="max-width: 280px; filter: grayscale(0.2);">
                <h5 class="mt-4 fw-bold color-primary">Join the future of technology.</h5>
            </div>
        </div>
    </div>

</div>

<script>
    function toggleMore(button) {
        const content = button.previousElementSibling;

        content.classList.toggle("active");

        if (content.classList.contains("active")) {
            button.innerText = "See Less";
        } else {
            button.innerText = "See More";
        }
    }

    function switchTab(element, targetId) {
        document.querySelectorAll('.nav-pill-custom').forEach(pill => pill.classList.remove('active'));
        element.classList.add('active');
        document.querySelectorAll('.tab-content-pane').forEach(pane => pane.classList.remove('active'));
        const target = document.getElementById(targetId);
        if (target) target.classList.add('active');
    }

    document.addEventListener("DOMContentLoaded", function() {
        // SUCCESS ALERT
        @if (session('success'))
            Swal.fire({
                title: 'Excellent!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonColor: '#181F44'
            });
        @endif

        // ERROR ALERT
        @if (session('error'))
            Swal.fire({
                title: 'Error!',
                text: "{{ session('error') }}",
                icon: 'error',
                confirmButtonColor: '#181F44'
            });
        @endif

        // VALIDATION ERRORS (Taki CV Bank tab wapas khul jaye agar captcha bhool jaye)
        @if ($errors->any())
            const cvTabBtn = document.querySelector('[onclick*="cv-content"]');
            if (cvTabBtn) switchTab(cvTabBtn, 'cv-content');

            Swal.fire({
                title: 'Validation Error',
                text: "{{ $errors->first() }}",
                icon: 'warning',
                confirmButtonColor: '#181F44'
            });
        @endif
    });
</script>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@include('footer')


@include('header')

 <div class="wrapper">

        <div class=" container-fluid ban-back">
        <div class="row R-back">
        <p class="pro-H">Careers</p>
        <p class="pro-crumb"><a class="heading-tags" href="/">Home </a> <i class="fa-solid fa-angles-right" style="color: #66CCFF;"></i> <a class="heading-tags" href="">Careers</a></p>
      </div>
      </div>


        <div class="container core">
          <div class="col-12 text-center mt-5 mb-5 p-5">
            <h2 class="mb-4 mt-5 core_h2">Core Values</h2>
            <p style="width:70%; margin: 0 auto;">Every day, we greet a world of opportunities, disruptive ideas, and technologies with renewed excitement.
              Six core values guide every decision we make as individuals and as teams.</p>
          </div>

          <div class="row text-center" id="dataa">
            <div class="col-sm-4 mb-3">
              <div class="card" id="corecard">
                <div class="card-body">
                   <img src="{{asset('img/pro.png')}}" class="img-fluid mb-2">
                  <h5 class="card-title">Be Proactive</h5>
                  <p class="card-text">Pay attention. Take charge and lead whenever and wherever an opportunity presents itself.</p>
                </div>
              </div>
            </div>
            <div class="col-sm-4 mb-3">
              <div class="card" id="corecard">
                <div class="card-body">
                <img src="{{asset('img/res.png')}}" class="img-fluid mb-3">
                  <h5 class="card-title">Respect For All</h5>
                  <p class="card-text">Empathize. Respect others for their uniqueness even when you have a difference of opinions.</p>
                </div>
              </div>
            </div>
            <div class="col-sm-4 mb-3">
              <div class="card" id="corecard">
                <div class="card-body">
                  <img src="{{asset('img/open.png')}}" class="img-fluid mb-3">
                  <h5 class="card-title">Openness</h5>
                  <p class="card-text">Share ideas and opinions without fearing criticism or ridicule. Wild and weird ideasare awesome.</p>
                </div>
              </div>
            </div>

          </div>

      <!--   <div class="col-12 mt-3 mb-4">
            <div class="col-12 text-center mb-5">
              <h2>Available Vacancies</h2>
            </div>
            <div class="row">
            <div class="col-sm-4 sided" style="height: 810px;">
               <a href="#dataa"><div class="innercard shadow text-center mb-5" id="mobile">
                  <h4>Development</h4>
                </div></a>
                <a href="#dataa"><div class="innercard shadow text-center mb-5" id="web">
                  <h4>Designing</h4>
                </div></a>
                <a href="#dataa"><div class="innercard shadow text-center mb-5" id="digital">
                  <h4>Marketing</h4>
                </div></a>
                <a href="#dataa"><div class="innercard shadow text-center mb-5" id="internship">
                  <h4>Training</h4>
                </div></a>
                <a href="#dataa"><div class="innercard shadow text-center" id="cv">
                  <h4>CV Bank</h4>
                </div></a>
            </div>
            <div class="col-sm-1"></div> -->


            <div class="col-12 mt-3 mb-4">
                <div class="col-12 text-center mb-5">
                  <h2>Available Vacancies</h2>
                </div>
                <div class="row">
                  <div class="col-sm-4 sided" style="height: 780px;">
                    <a href="#mobile" onclick="showTab('mobile')">
                      <div class="innercard shadow text-center mb-5">
                        <h4>Development</h4>
                      </div>
                    </a>
                    <a href="#web" onclick="showTab('web')">
                      <div class="innercard shadow text-center mb-5">
                        <h4>Designing</h4>
                      </div>
                    </a>
                    <a href="#digital" onclick="showTab('digital')">
                      <div class="innercard shadow text-center mb-5">
                        <h4>Marketing</h4>
                      </div>
                    </a>
                    <a href="#internship" onclick="showTab('internship')">
                      <div class="innercard shadow text-center mb-5">
                        <h4>Training</h4>
                      </div>
                    </a>
                    <a href="#cv" onclick="showTab('cv')">
                      <div class="innercard shadow text-center mb-5">
                        <h4>CV Bank</h4>
                      </div>
                    </a>
                  </div>
                  <div class="col-sm-1"></div>
                  <div class="col-sm-7">
                    <div id="mobile" class="content">
                        <div class="col-12 mb-4 car">
                            <div class="row p-3">
                              <div class="col-sm-12">
                                <h4>Flutter Developer</h4>
                                <span class="text-dark">
                                We are hiring a senior Flutter developer to engineer applications that will run across Android and iOS.<br>We are looking for someone passionate about performance, reliability, and design with the experience and credentials to back up that passion. Someone who can take ownership of applications, solve technical challenges and take pride in their solutions and code.<br>You’ll be a key member of the team tasked with contributing to a number of high-value projects within Absolutely Digital.<br><br>

                                <ul>
                                <li>3+ years in mobile software development</li>
                                <li>Have two or more iOS/Android apps developed with Flutter. Either deployed on the AppStore/Google Play or available on Github.</li>
                                <li>Over one year’s developing Flutter applications for mobile</li>
                                <li>Experience with third-party libraries and APIs</li>
                                <li>Understanding of the Agile development life-cycle</li>
                                <li>Experience with automated testing and building</li>
                                <li>Experience with Git</li>
                                <li>Proven experience in writing readable code, creating extensive documentation for existing code and refactoring previously written code</li>
                                <li>Experience with optimizing applications for Material Design.</li>


                                </ul>


                                <br>
                                Required Skills:<br>
          Android Development, Flutter, Darts, Git<br><br>

          Min Experience: 3 years<br>
          Market competitive Salary<br>
          Morning shift

                                </span>
                              </div>
                              <div class="col-sm-12 text-right">
                              <a href="{{url('/apply?value=Flutter Developer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                              </div>
                            </div>
                          </div>
                          <div class="col-12 mb-4 car">
                            <div class="row p-3">
                              <div class="col-sm-12">
                                <h4>Node JS Developer</h4>
                                <span class="text-dark">
                                <ul>
                                <li>1 + Years of experience as a NodeJS developer</li>
                                <li>Asynchronous programming, security compliance.</li>
                                <li>Git, CI/CD Pipelines, AWS deployment</li>
                                <li>Database Schemas</li>

                                </ul>

                                </span>
                              </div>
                              <div class="col-sm-12 text-right">
                              <a href="{{url('/apply?value=Node JS Developer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                              </div>
                            </div>
                          </div>
                          <div class="col-12 mb-4 car">
                            <div class="row p-3">
                              <div class="col-sm-12">
                                <h4>Laravel Developer</h4>
                                <span class="text-dark">
                                <ul>
                                <li>1 + Years of experience as a PHP/Laravel developer</li>
                                <li>PHP, Laravel, HTML, CSS, Javascript</li>
                                <li>Git, CI/CD Pipelines, AWS deployment</li>
                                <li>Database Schemas</li>

                                </ul>
                                </span>
                              </div>
                              <div class="col-sm-12 text-right">
                              <a href="{{url('/apply?value=Laravel Developer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                              </div>
                            </div>
                          </div>
                    </div>
                    <div id="web" class="content">
                        <div class="col-12 mb-4 car">
                            <div class="row p-3">
                              <div class="col-sm-12">
                                <h4>UI/UX Designer</h4>
                                <span class="text-dark">
                                <ul>
                                  <li>A bachelor's degree and a minimum of 1 year of UI/UX design experience for digital products or services.</li>
                                  <li>A portfolio of professional UI/UX design work for both web and mobile platforms.</li>
                                  <li>Knowledge of wireframe tools (e.g. Wireframe. cc and InVision and Figma)</li>
                                  <li>Up-to-date knowledge of design software like Adobe Illustrator and Photoshop</li>

                                  </ul>
                                </span>
                              </div>
                              <div class="col-sm-12 text-right">
                              <a href="{{url('/apply?value=UI/UX Designer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                              </div>
                            </div>
                          </div>
                          <div class="col-12 mb-4 car">
                            <div class="row p-3">
                              <div class="col-sm-12">
                                <h4>Graphic Designing</h4>
                                <span class="text-dark">
                                <ul>
                                  <li>Proven graphic designing experience</li>
                                  <li>A strong portfolio of illustrations, videos and website/mobile app mockups</li>
                                  <li>Familiarity with design software and technologies</li>
                                  <li>A keen eye for aesthetics and details</li>
                                  <li>Excellent communication skills</li>
                                  <li>Ability to work methodically and meet deadlines</li>
                                  <li>Ability to work under pressure</li>
                                  <li>Degree in Design, Fine Arts or related field is a plus</li>
                                  <li>Must have 1+ year of relevant experience</li>

                                  </ul>
                                </span>
                              </div>
                              <div class="col-sm-12 text-right">
                              <a href="{{url('/apply?value=Graphic Designer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                              </div>
                            </div>
                          </div>
                    </div>
                    <div id="digital" class="content">
                        <div class="col-12 mb-4 car">
                            <div class="row p-3">
                              <div class="col-sm-12">
                                <h4>Content Writer</h4>
                                <span class="text-dark"><ul>
                                <li>Conducting in-depth research on industry-related topics</li>
                                  <li>Developing content for blogs, brochures, paid ads, emails, social media, and the company website etc.</li>
                                  <li>Assisting the marketing team in developing content for advertising campaigns & social media channels. </li>
                                  <li> Conducting keyword research and using SEO best practices to increase traffic to the company website.</li>
                                  </ul>
                                </span>
                              </div>
                              <div class="col-sm-12 text-right">
                              <a href="{{url('/apply?value=Content Writer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                              </div>
                            </div>
                          </div>
                          <div class="col-12 mb-4 car">
                            <div class="row p-3">
                              <div class="col-sm-12">
                                <h4>SEO</h4>
                                <span class="text-dark">
                                <ul>
                                  <li>Perform competitive analysis and identify gaps in our content or areas of improvement in our web design</li>
                                  <li>Conduct keyword research using various tools (like Keyword Planner ,SEMRush and Moz)</li>
                                  <li>Track important SEO metrics including organic traffic, conversion rates and time spent on page</li>
                                  <li>Update older content and add effective calls to action (CTAs) to improve user engagement. Report on performance metrics comparing them to our SEO goals and benchmarking data</li>
                                  <li>Optimize pages for mobile</li>
                                  <li>Implement link building strategies and manage backlinks to build online authority</li>

                                  </ul>
                                </span>
                              </div>
                              <div class="col-sm-12 text-right">
                              <a href="{{url('/apply?value=SEO')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                              </div>
                            </div>
                          </div>
                    </div>
                    <div id="internship" class="content">
                        <div class="col-12 mb-4 car">
                            <div class="row p-3">
                              <div class="col-sm-12">
                                <h4> Graphic Designer Training</h4>
                                <span class="text-dark">
                                <ul>
                                  <li>Proven graphic designing experience</li>
                                  <li>A strong portfolio of illustrations, videos and website/mobile app mockups</li>
                                  <li>Familiarity with design software and technologies</li>
                                  <li>A keen eye for aesthetics and details</li>
                                  <li>Excellent communication skills</li>
                                  <li>Ability to work methodically and meet deadlines</li>
                                  <li>Ability to work under pressure</li>
                                  <li>Degree in Design, Fine Arts or related field is a plus</li>
                                  <li>Must have 1+ year of relevant experience</li>

                                  </ul>
                                </span>
                              </div>
                              <div class="col-sm-12 text-right">
                              <a href="{{url('/apply?value=Graphic Designer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                              </div>
                            </div>
                          </div>
                          <div class="col-12 mb-4 car">
                            <div class="row p-3">
                              <div class="col-sm-12">
                                <h4>UI/UX Designer Training</h4>
                                <span class="text-dark">
                                <ul>
                                  <li>A bachelor's degree and a minimum of 1 year of UI/UX design experience for digital products or services.</li>
                                  <li>A portfolio of professional UI/UX design work for both web and mobile platforms.</li>
                                  <li>Knowledge of wireframe tools (e.g. Wireframe. cc and InVision and Figma)</li>
                                  <li>Up-to-date knowledge of design software like Adobe Illustrator and Photoshop</li>

                                  </ul>
                                </span>
                              </div>
                              <div class="col-sm-12 text-right">
                              <a href="{{url('/apply?value=UI/UX Designer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                              </div>
                            </div>
                          </div>
                          <div class="col-12 mb-4 car">
                            <div class="row p-3">
                              <div class="col-sm-12">
                                <h4>Node JS Training </h4>
                                <span class="text-dark">
                                <ul>
                                  <li>1 + Years of experience as a NodeJS developer</li>
                                  <li>Asynchronous programming, security compliance.</li>
                                  <li>Git, CI/CD Pipelines, AWS deployment</li>
                                  <li>Database Schemas</li>

                                  </ul>
                                </span>
                              </div>
                              <div class="col-sm-12 text-right">
                              <a href="{{url('/apply?value=Node JS Developer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                              </div>
                            </div>
                          </div>
                          <div class="col-12 mb-4 car">
                            <div class="row p-3">
                              <div class="col-sm-12">
                                <h4>Laravel Training </h4>
                               <span class="text-dark">
                                <ul>
                                  <li>1 + Years of experience as a PHP/Laravel developer</li>
                                  <li>PHP, Laravel, HTML, CSS, Javascript</li>
                                  <li>Git, CI/CD Pipelines, AWS deployment</li>
                                  <li>Database Schemas</li>

                                  </ul>
                                </span>
                             </div>
                              <div class="col-sm-12 text-right">
                              <a href="{{url('/apply?value=Laravel Developer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                              </div>
                            </div>
                          </div>
                          <div class="col-12 mb-4 car">
                            <div class="row p-3">
                              <div class="col-sm-12">
                               <h4>SEO Training</h4>
                               <span class="text-dark">
                                <ul>
                                  <li>Perform competitive analysis and identify gaps in our content or areas of improvement in our web design</li>
                                  <li>Conduct keyword research using various tools (like Keyword Planner ,SEMRush and Moz)</li>
                                  <li>Track important SEO metrics including organic traffic, conversion rates and time spent on page</li>
                                  <li>Update older content and add effective calls to action (CTAs) to improve user engagement. Report on performance metrics comparing them to our SEO goals and benchmarking data</li>
                                  <li>Optimize pages for mobile</li>
                                  <li>Implement link building strategies and manage backlinks to build online authority</li>

                                  </ul>
                                </span>
                              </div>
                              <div class="col-sm-12 text-right">
                              <a href="{{url('/apply?value=SEO Training')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                              </div>
                            </div>
                          </div>
                          <div class="col-12 mb-4 car">
                            <div class="row p-3">
                              <div class="col-sm-12">
                                <h4>Content Writer Training</h4>
                                <span class="text-dark"><ul>
                                  <li>Conducting in-depth research on industry-related topics</li>
                                  <li>Developing content for blogs, brochures, paid ads, emails, social media, and the company website etc.</li>
                                  <li>Assisting the marketing team in developing content for advertising campaigns & social media channels. </li>
                                  <li> Conducting keyword research and using SEO best practices to increase traffic to the company website.</li>
                                  </ul></span>
                              </div>
                              <div class="col-sm-12 text-right">
                              <a href="{{url('/apply?value=Content Writer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div id="cv" class="content">
                            <div class="col-12 mb-4 car">
                                <div class="row p-3">
                                  <div class="col-sm-12">
                                    <h4>Upload CV</h4>
                                    <form method="post" action="{{url('applycv')}}" enctype="multipart/form-data">
                                    @csrf
                                        <input type="text" class="form-control mb-4" name="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" placeholder="Email" required>
                                        <input type="file" class="form-control" name="file" required onchange="enableBtn()">
                                        <div class="col-sm-12">

                                        <div class="col-sm-12 text-center">
                                  <button class="btn btn-transparent" style="background-color: #181F44; color: white; margin-top: 10px;" id="button1" disabled="disabled">Upload</button>
                                  <script>
                                      function enableBtn(){
                   document.getElementById("button1").disabled = false;
                 }
                                  </script>
                                  </div>
                                    </form>
                                  </div>

                                </div>
                              </div>
                        </div>
                    </div>
                  </div>
                </div>
              </div>
  </div>
</div>

           <!-- DEVELOPMENT -->

           <!-- <div class="col-sm-7 bottoms mobileside" id="mobiledata">
            <div class="col-12 mb-4 car">
                  <div class="row p-3">
                    <div class="col-sm-12">
                      <h4>Flutter Developer</h4>
                      <span class="text-dark">
                      We are hiring a senior Flutter developer to engineer applications that will run across Android and iOS.<br>We are looking for someone passionate about performance, reliability, and design with the experience and credentials to back up that passion. Someone who can take ownership of applications, solve technical challenges and take pride in their solutions and code.<br>You’ll be a key member of the team tasked with contributing to a number of high-value projects within Absolutely Digital.<br><br>

                      <ul>
                      <li>3+ years in mobile software development</li>
                      <li>Have two or more iOS/Android apps developed with Flutter. Either deployed on the AppStore/Google Play or available on Github.</li>
                      <li>Over one year’s developing Flutter applications for mobile</li>
                      <li>Experience with third-party libraries and APIs</li>
                      <li>Understanding of the Agile development life-cycle</li>
                      <li>Experience with automated testing and building</li>
                      <li>Experience with Git</li>
                      <li>Proven experience in writing readable code, creating extensive documentation for existing code and refactoring previously written code</li>
                      <li>Experience with optimizing applications for Material Design.</li>


                      </ul>


                      <br>
                      Required Skills:<br>
Android Development, Flutter, Darts, Git<br><br>

Min Experience: 3 years<br>
Market competitive Salary<br>
Morning shift

                      </span>
                    </div>
                    <div class="col-sm-12 text-right">
                    <a href="{{url('/apply?value=Flutter Developer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                    </div>
                  </div>
                </div>
                <div class="col-12 mb-4 car">
                  <div class="row p-3">
                    <div class="col-sm-12">
                      <h4>Node JS Developer</h4>
                      <span class="text-dark">
                      <ul>
                      <li>1 + Years of experience as a NodeJS developer</li>
                      <li>Asynchronous programming, security compliance.</li>
                      <li>Git, CI/CD Pipelines, AWS deployment</li>
                      <li>Database Schemas</li>

                      </ul>

                      </span>
                    </div>
                    <div class="col-sm-12 text-right">
                    <a href="{{url('/apply?value=Node JS Developer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                    </div>
                  </div>
                </div>
                <div class="col-12 mb-4 car">
                  <div class="row p-3">
                    <div class="col-sm-12">
                      <h4>Laravel Developer</h4>
                      <span class="text-dark">
                      <ul>
                      <li>1 + Years of experience as a PHP/Laravel developer</li>
                      <li>PHP, Laravel, HTML, CSS, Javascript</li>
                      <li>Git, CI/CD Pipelines, AWS deployment</li>
                      <li>Database Schemas</li>

                      </ul>
                      </span>
                    </div>
                    <div class="col-sm-12 text-right">
                    <a href="{{url('/apply?value=Laravel Developer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                    </div>
                  </div>
                </div>

                <div class="col-12 mb-4 car">
                 <div class="row p-3">
                    <div class="col-sm-12">
                      <h4>UI/UX Designer Karachi</h4>
                      <span class="text-dark">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span>
                    </div>
                    <div class="col-sm-12 text-right">
                    <a href="{{url('/apply')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                    </div>
                  </div>
                </div>
                <div class="col-12 mb-4 car">
                  <div class="row p-3">
                    <div class="col-sm-12">
                      <h4>UI/UX Designer Karachi</h4>
                      <span class="text-dark">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span>
                    </div>
                    <div class="col-sm-12 text-right">
                    <a href="{{url('/apply')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                    </div>
                  </div>
                </div>
                <div class="col-12 mb-4 car">
                  <div class="row p-3">
                    <div class="col-sm-12">
                      <h4>UI/UX Designer Karachi</h4>
                      <span class="text-dark">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span>
                    </div>
                    <div class="col-sm-12 text-right">
                    <a href="{{url('/apply')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                    </div>
                  </div>
                </div>

            </div> -->

            <!-- Desiging -->

        <!--  <div class="col-sm-7 bottoms" id="webdata" style="display: none;">
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                    <h4>UI/UX Designer</h4>
                    <span class="text-dark">
                    <ul>
                      <li>A bachelor's degree and a minimum of 1 year of UI/UX design experience for digital products or services.</li>
                      <li>A portfolio of professional UI/UX design work for both web and mobile platforms.</li>
                      <li>Knowledge of wireframe tools (e.g. Wireframe. cc and InVision and Figma)</li>
                      <li>Up-to-date knowledge of design software like Adobe Illustrator and Photoshop</li>

                      </ul>
                    </span>
                  </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply?value=UI/UX Designer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                    <h4>Graphic Designing</h4>
                    <span class="text-dark">
                    <ul>
                      <li>Proven graphic designing experience</li>
                      <li>A strong portfolio of illustrations, videos and website/mobile app mockups</li>
                      <li>Familiarity with design software and technologies</li>
                      <li>A keen eye for aesthetics and details</li>
                      <li>Excellent communication skills</li>
                      <li>Ability to work methodically and meet deadlines</li>
                      <li>Ability to work under pressure</li>
                      <li>Degree in Design, Fine Arts or related field is a plus</li>
                      <li>Must have 1+ year of relevant experience</li>

                      </ul>
                    </span>
                  </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply?value=Graphic Designer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                    <h4>Web Developer Karachi</h4>
                    <span class="text-dark">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span>
                  </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                    <h4>Web Developer Karachi</h4>
                    <span class="text-dark">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span>
                  </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                    <h4>Web Developer Karachi</h4>
                    <span class="text-dark">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span>
                  </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
            </div> -->

            <!-- MARKETING -->

        <!--   <div class="col-sm-7 bottoms" id="digitaldata" style="display: none;">
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                    <h4>Content Writer</h4>
                    <span class="text-dark"><ul>
                    <li>Conducting in-depth research on industry-related topics</li>
                      <li>Developing content for blogs, brochures, paid ads, emails, social media, and the company website etc.</li>
                      <li>Assisting the marketing team in developing content for advertising campaigns & social media channels. </li>
                      <li> Conducting keyword research and using SEO best practices to increase traffic to the company website.</li>
                      </ul>
                    </span>
                  </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply?value=Content Writer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                    <h4>SEO</h4>
                    <span class="text-dark">
                    <ul>
                      <li>Perform competitive analysis and identify gaps in our content or areas of improvement in our web design</li>
                      <li>Conduct keyword research using various tools (like Keyword Planner ,SEMRush and Moz)</li>
                      <li>Track important SEO metrics including organic traffic, conversion rates and time spent on page</li>
                      <li>Update older content and add effective calls to action (CTAs) to improve user engagement. Report on performance metrics comparing them to our SEO goals and benchmarking data</li>
                      <li>Optimize pages for mobile</li>
                      <li>Implement link building strategies and manage backlinks to build online authority</li>

                      </ul>
                    </span>
                  </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply?value=SEO')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                    <h4>Digital Marketing Karachi</h4>
                    <span class="text-dark">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span>
                  </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                    <h4>Digital Marketing Karachi</h4>
                    <span class="text-dark">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span>
                  </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                    <h4>Digital Marketing Karachi</h4>
                    <span class="text-dark">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span>
                  </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
            </div> -->

            <!-- TRAINING -->


        <!--    <div class="col-sm-7 bottoms" id="interndata" style="display: none;">
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                    <h4> Graphic Designer Training</h4>
                    <span class="text-dark">
                    <ul>
                      <li>Proven graphic designing experience</li>
                      <li>A strong portfolio of illustrations, videos and website/mobile app mockups</li>
                      <li>Familiarity with design software and technologies</li>
                      <li>A keen eye for aesthetics and details</li>
                      <li>Excellent communication skills</li>
                      <li>Ability to work methodically and meet deadlines</li>
                      <li>Ability to work under pressure</li>
                      <li>Degree in Design, Fine Arts or related field is a plus</li>
                      <li>Must have 1+ year of relevant experience</li>

                      </ul>
                    </span>
                  </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply?value=Graphic Designer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                    <h4>UI/UX Designer Training</h4>
                    <span class="text-dark">
                    <ul>
                      <li>A bachelor's degree and a minimum of 1 year of UI/UX design experience for digital products or services.</li>
                      <li>A portfolio of professional UI/UX design work for both web and mobile platforms.</li>
                      <li>Knowledge of wireframe tools (e.g. Wireframe. cc and InVision and Figma)</li>
                      <li>Up-to-date knowledge of design software like Adobe Illustrator and Photoshop</li>

                      </ul>
                    </span>
                  </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply?value=UI/UX Designer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                    <h4>Node JS Training </h4>
                    <span class="text-dark">
                    <ul>
                      <li>1 + Years of experience as a NodeJS developer</li>
                      <li>Asynchronous programming, security compliance.</li>
                      <li>Git, CI/CD Pipelines, AWS deployment</li>
                      <li>Database Schemas</li>

                      </ul>
                    </span>
                  </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply?value=Node JS Developer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                    <h4>Laravel Training </h4>
                   <span class="text-dark">
                    <ul>
                      <li>1 + Years of experience as a PHP/Laravel developer</li>
                      <li>PHP, Laravel, HTML, CSS, Javascript</li>
                      <li>Git, CI/CD Pipelines, AWS deployment</li>
                      <li>Database Schemas</li>

                      </ul>
                    </span>
                 </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply?value=Laravel Developer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                   <h4>SEO Training</h4>
                   <span class="text-dark">
                    <ul>
                      <li>Perform competitive analysis and identify gaps in our content or areas of improvement in our web design</li>
                      <li>Conduct keyword research using various tools (like Keyword Planner ,SEMRush and Moz)</li>
                      <li>Track important SEO metrics including organic traffic, conversion rates and time spent on page</li>
                      <li>Update older content and add effective calls to action (CTAs) to improve user engagement. Report on performance metrics comparing them to our SEO goals and benchmarking data</li>
                      <li>Optimize pages for mobile</li>
                      <li>Implement link building strategies and manage backlinks to build online authority</li>

                      </ul>
                    </span>
                  </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply?value=SEO Training')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                    <h4>Content Writer Training</h4>
                    <span class="text-dark"><ul>
                      <li>Conducting in-depth research on industry-related topics</li>
                      <li>Developing content for blogs, brochures, paid ads, emails, social media, and the company website etc.</li>
                      <li>Assisting the marketing team in developing content for advertising campaigns & social media channels. </li>
                      <li> Conducting keyword research and using SEO best practices to increase traffic to the company website.</li>
                      </ul></span>
                  </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply?value=Content Writer')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
            </div> -->

            <!-- CV -->
        <!--    <div class="col-sm-7 bottoms" id="cvdata" style="display: none;">
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12 text-center">
                    <h4>Upload CV</h4>
                    <form method="post" action="{{url('cv')}}" enctype="multipart/form-data">
                    @csrf
                    	<input type="text" class="form-control mb-3" name="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" placeholder="Email" required>
                    	<input type="file" class="form-control" name="file" required>
                    	<div class="col-sm-12 mt-3">

                    	<div class="col-sm-12 text-center mt-3">
                  <button class="btn btn-transparent" id="button1" disabled="disabled">Upload</button>
                  <script>
                  	function enableBtn(){
   document.getElementById("button1").disabled = false;
 }
                  </script>
                  </div>
                    </form>
                  </div>

                </div>
              </div>
             <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                    <h4>CV Banks Karachi</h4>
                    <span class="text-dark">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span>
                  </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                    <h4>CV Banks Karachi</h4>
                    <span class="text-dark">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span>
                  </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                    <h4>CV Banks Karachi</h4>
                    <span class="text-dark">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span>
                  </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
              <div class="col-12 mb-4 car">
                <div class="row p-3">
                  <div class="col-sm-12">
                    <h4>CV Banks Karachi</h4>
                    <span class="text-dark">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span>
                  </div>
                  <div class="col-sm-12 text-right">
                  <a href="{{url('/apply')}}" id="apply"><button class="btn" style="background-color: #181F44; color: white; margin-top: 10px;">Apply Now</button></a>
                  </div>
                </div>
              </div>
            </div>

          </div>
          </div> -->


        </div>

     </div>


     <script>

        $(document).ready(function(){
        $("#mobile").addClass("isactive");
        $("#mobile").click(function(){

        $("#mobiledata").show(500);
        $("#webdata").hide();
        $("#digitaldata").hide();
        $("#interndata").hide();
        $("#cvdata").hide();

        $(this).addClass("isactive");
        $('#digital').removeClass("isactive");
        $('#web').removeClass("isactive");
        $('#cv').removeClass("isactive");
        $('#internship').removeClass("isactive");

        });
        $("#web").click(function(){
        $("#webdata").show(500);
        $("#mobiledata").hide();
        $("#digitaldata").hide();
        $("#interndata").hide();
        $("#cvdata").hide();

        $(this).addClass("isactive");
        $('#digital').removeClass("isactive");
        $('#mobile').removeClass("isactive");
        $('#cv').removeClass("isactive");
        $('#internship').removeClass("isactive");
        });
        $("#digital").click(function(){
        $("#webdata").hide();
        $("#mobiledata").hide();
        $("#digitaldata").show(500);
        $("#interndata").hide();
        $("#cvdata").hide();

        $(this).addClass("isactive");
        $('#mobile').removeClass("isactive");
        $('#web').removeClass("isactive");
        $('#cv').removeClass("isactive");
        $('#internship').removeClass("isactive");
        });
        $("#internship").click(function(){
        $("#webdata").hide();
        $("#mobiledata").hide();
        $("#digitaldata").hide();
        $("#interndata").show(500);
        $("#cvdata").hide();

        $(this).addClass("isactive");
        $('#digital').removeClass("isactive");
        $('#web').removeClass("isactive");
        $('#cv').removeClass("isactive");
        $('#mobile').removeClass("isactive");
        });
        $("#cv").click(function(){
        $("#webdata").hide();
        $("#mobiledata").hide();
        $("#digitaldata").hide();
        $("#interndata").hide();
        $("#cvdata").show(500);

        $(this).addClass("isactive");
        $('#digital').removeClass("isactive");
        $('#web').removeClass("isactive");
        $('#mobile').removeClass("isactive");
        $('#internship').removeClass("isactive");
        });


        });
        </script>

<script>
  function showTab(tabId) {
    // Hide all tabs
    var tabs = document.getElementsByClassName('content');
    for (var i = 0; i < tabs.length; i++) {
      tabs[i].style.display = 'none';
    }

    // Show the selected tab
    document.getElementById(tabId).style.display = 'block';
  }
</script>

   <div class="container">

   <div class="col-md-6 col-sm-12 mx-auto">
   <img src="../public/img/career1.png" class="img-fluid">


   </div>
   <div class="col-md-6 col-sm-12">



   </div>
   </div>



 @include('footer')