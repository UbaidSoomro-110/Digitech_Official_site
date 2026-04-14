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
        margin-top: 20px;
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

                            {{-- <p class="text-muted mb-2"><strong>Headline:</strong> Hiring: Senior Java Developer / Team
                                Lead (ERP Specialist)</p> --}}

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
                                    Apply Now
                                </a>
                            </div>
                        </div>


                        <!-- Mid-Level Java Developer -->
                        <div class="job-listing-card">
                            <span class="job-status-tag">Full Time</span>
                            <h3 class="fw-bold mb-2">Mid-Level Java Developer</h3>

                            {{-- <p class="text-muted mb-2"><strong>Headline:</strong> Hiring: Mid-Level Java Developer
                                (Spring MVC / Hibernate)</p> --}}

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
                                    Apply Now
                                </a>
                            </div>
                        </div>

                        <!-- IBM API Connect -->
                        <div class="job-listing-card">
                            <span class="job-status-tag">Full Time</span>
                            <h3 class="fw-bold mb-2">IBM API Connect</h3>

                            <p class="fw-bold mb-2">Requirements:</p>
                            <div class="more-content">
                                <ul class="text-muted small mb-3">
                                    <li>Experience: 3-6+ years in API development and integration</li>
                                    <li>Platform Expertise: Hands-on experience with IBM APIConnect (API creation,
                                        deployment, and management)</li>
                                    <li>API Development: Strong knowledge of REST & SOAP APIs</li>
                                    <li>Gateway Policies: Experience in configuring API Gateway policies (security, rate
                                        limiting, transformation)</li>
                                    <li>Integration: Experience integrating with backend systems (Java,.NET, databases,
                                        third-party APls)</li>
                                    <li>Security: Knowledge of Auth, JWT, API Key management, SSL/TLS</li>
                                    <li>Data Transformation: Experience with JSON, XML, XSLT,DataPower policies</li>
                                    <li>Testing Tools: Experience with Postman / Swagger</li>
                                    <li>Version Control: Proficient in Git</li>
                                    <li>Troubleshooting: Strong debugging and issue resolution skills</li>
                                </ul>

                                <p class="fw-bold mb-2">Preferred (Good to Have):</p>
                                <ul class="text-muted small mb-4">
                                    <li>Experience with IBM DataPower Gateway</li>
                                    <li>Knowledge of Microservices Architecture</li>
                                    <li>Familiarity with Cloud platforms (AWS / Azure / IBMCloud)</li>
                                    <li>Experience in API lifecycle management</li>
                                    <li>Understanding of CI/CD pipelines</li>
                                    <li>Experience in Banking / Fintech / Enterprise systems</li>
                                </ul>
                            </div>

                            <button class="see-more-btn" onclick="toggleMore(this)">See More</button>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">Market Competitive Salary</span>
                                <a href="{{ url('/apply?value=IBM API Connect') }}" class="btn-apply-now">Apply
                                    Position</a>
                            </div>
                        </div>


                        <!-- MERN Stack Developer -->
                        <div class="job-listing-card">
                            <span class="job-status-tag">Full Time</span>
                            <h3 class="fw-bold mb-2">Mern Stack developer</h3>


                            <p class="fw-bold mb-2">Requirements:</p>
                            <div class="more-content">
                                <ul class="text-muted small mb-3">
                                    <li>Experience: 2-5 years of professional experience in MERN stack development</li>
                                    <li>Frontend: Strong skills in React.js (hooks, state management, component
                                        lifecycle)</li>
                                    <li>Backend: Experience with Node.js and Express.js for building APls</li>
                                    <li>Database: Good knowledge of MongoDB (schema design, queries, aggregation)</li>
                                    <li>API Development: Experience in building and consuming RESTful APls</li>
                                    <li>Version Control: Proficient in Git and Git workflows</li>
                                    <li>Problem Solving: Ability to debug, fix issues, and optimize performance</li>
                                    <li>Code Quality: Understanding of clean code, reusable components, and best
                                        practices</li>
                                    <li>Communication: Ability to work in a team and follow instructions</li>
                                </ul>

                                <p class="fw-bold mb-2">Preferred (Good to Have):</p>
                                <ul class="text-muted small mb-4">
                                    <li>Preferred (Good to Have):</li>
                                    <li>Experience with Redux / Context API</li>
                                    <li>Familiarity with Next.js</li>
                                    <li>Knowledge of JWT Authentication & Security</li>
                                    <li>Experience working on large-scale or production-level applications</li>
                                    <li>Basic understanding of DevOps / deployment (Docker, CI/CD)</li>
                                </ul>
                            </div>

                            <button class="see-more-btn" onclick="toggleMore(this)">See More</button>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">Market Competitive Salary</span>
                                <a href="{{ url('/apply?value=Mern Stack developer') }}" class="btn-apply-now">Apply
                                    Position</a>
                            </div>
                        </div>


                        <!-- .NET Microservices Professional -->
                        <div class="job-listing-card">
                            <span class="job-status-tag">Full Time</span>
                            <h3 class="fw-bold mb-2">.NET Microservices Professional</h3>

                            <p class="fw-bold mb-2">Requirements:</p>
                            <div class="more-content">
                                <ul class="text-muted small mb-3">
                                    <li>Experience: 3-5+ years of professional experience in .NET development</li>
                                    <li>Core Skills: Strong expertise in .NET Core / ASP.NET Core</li>
                                    <li>Architecture: Hands-on experience with Microservices Architecture</li>
                                    <li>API Development: Strong experience in building RESTful APIs</li>
                                    <li>Database: Good knowledge of SQL Server / NoSQL (MongoDB)</li>
                                    <li>Messaging Systems: Experience with RabbitMQ / Kafka / Service Bus</li>
                                    <li>Containerization: Familiarity with Docker and container-based deployments</li>
                                    <li>Cloud: Experience with AWS / Azure (especially microservices deployment)</li>
                                    <li>Authentication: Knowledge of JWT, Auth, Identity Server</li>
                                    <li>Version Control: Proficient in Git</li>
                                    <li>Problem Solving: Strong debugging and performance optimization skills</li>
                                    <li>System Understanding: Ability to work with distributed systems and handle
                                        scalability challenges</li>
                                </ul>

                                <p class="fw-bold mb-2">Preferred (Good to Have):</p>
                                <ul class="text-muted small mb-4">
                                    <li>Experience with Kubernetes (K8s)</li>
                                    <li>Knowledge of C/CD pipelines (GitHub Actions, Azure DevOps, Jenkins)</li>
                                    <li>Experience with API Gateway & Load Balancing</li>
                                    <li>Familiarity with Event-Driven Architecture</li>
                                    <li>Experience in Fintech /ERP / large-scale systems</li>
                                </ul>
                            </div>

                            <button class="see-more-btn" onclick="toggleMore(this)">See More</button>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">Market Competitive Salary</span>
                                <a href="{{ url('/apply?value=.NET Microservices Professional') }}"
                                    class="btn-apply-now">Apply Now</a>
                            </div>
                        </div>


                        <!-- SQA Engineer -->
                        <div class="job-listing-card">
                            <span class="job-status-tag">Full Time</span>
                            <h3 class="fw-bold mb-2">SQA Engineer</h3>

                            <p class="fw-bold mb-2">Responsibilities:</p>
                            <div class="more-content">
                                <ul class="text-muted small mb-4">
                                    <li>Conduct manual and automated testing of web and mobile applications</li>
                                    <li>Identify, document, and track defects and issues</li>
                                    <li>Collaborate with developers to resolve bugs and improve performance</li>
                                    <li>Ensure compliance with quality standards and best practices</li>
                                    <li>Perform regression testing and validate fixes</li>
                                    <li>Prepare detailed test plans, cases, and reports</li>
                                    <li>Stay updated on SQA tools and techniques</li>
                                </ul>
                            </div>

                            <button class="see-more-btn" onclick="toggleMore(this)">See More</button>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">Market Competitive Salary</span>
                                <a href="{{ url('/apply?value=SQA Engineer') }}" class="btn-apply-now">Apply
                                    Position</a>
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
                                class="text-start" id="cv-form">
                                @csrf

                                <div class="row justify-content-center">
                                    <div class="col-md-10">

                                        <!-- EMAIL -->
                                        <input type="email" class="form-control form-input-custom" name="email"
                                            placeholder="Your Email Address">
                                        <small class="text-danger error-text" id="error-email"></small>

                                        <!-- FILE -->
                                        <input type="file" class="form-control form-input-custom" name="file"
                                            accept=".pdf,.doc,.docx">
                                        <small class="text-danger error-text" id="error-file"></small>

                                        <!-- CAPTCHA -->
                                        <div class="my-5 d-flex justify-content-center">
                                            <div class="g-recaptcha"
                                                data-sitekey="6Lf1S-0pAAAAAMHW2vPUab2-0xCq42q8thFEiFtW"></div>
                                        </div>
                                        <small class="text-danger error-text" id="error-captcha"></small>

                                        <button type="submit" class="btn-apply-now w-100 py-3 border-0 mt-2"
                                            id="uploadBtn"
                                            style="background: var(--electric-blue); color: var(--primary-navy);">
                                            Submit Your Resume
                                        </button>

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
                        {{-- <div class="job-listing-card text-center py-5">
                            <h4 class="fw-bold text-muted">No Openings in Marketing</h4>
                            <p>We are always looking for creative talent. Please upload your portfolio to our CV Bank!
                            </p>
                        </div> --}}
                        <!-- Social Media Manager Intern -->
                        <div class="job-listing-card">
                            <span class="job-status-tag">Internship</span>
                            <h3 class="fw-bold mb-2">Social Media Manager (intern)</h3>

                            <p class="fw-bold mb-2">Requirements:</p>
                            <div class="more-content">
                                <ul class="text-muted small mb-3">
                                    <li>Education: Bachelor's degree (in progress or completed) in Marketing, Media
                                        Sciences, BBA, or related field</li>
                                    <li>Experience: Fresh or up to 6 months (internship or personal projects acceptable)
                                    </li>
                                    <li>Platforms Knowledge: Basic understanding of Instagram, Facebook, Linkedin,
                                        TikTok</li>
                                    <li>Content Creation: Ability to create simple posts, captions, and ideas for social
                                        media</li>
                                    <li>Design Skills: Basic knowledge of Canva or similar design tools</li>
                                    <li>Communication Skills: Good written and verbal communication</li>
                                    <li>Trend Awareness: Understanding of current social media trends</li>
                                    <li>Time Management: Ability to post regularly and manage schedules</li>
                                    <li>Creativity: Ability to think of engaging content ideas</li>
                                </ul>

                                <p class="fw-bold mb-2">Preferred (Good to Have):</p>
                                <ul class="text-muted small mb-4">
                                    <li>Experience with Meta Business Suite / scheduling tools</li>
                                    <li>Basic knowledge of hashtags, reach, and engagement strategies</li>
                                    <li>Understanding of basic analytics (views, engagement, reach)</li>
                                </ul>
                            </div>

                            <button class="see-more-btn" onclick="toggleMore(this)">See More</button>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">Internship Opportunity</span>
                                <a href="{{ url('/apply?value=Social Media Manager (intern)') }}"
                                    class="btn-apply-now">Apply Now</a>
                            </div>
                        </div>
                    </div>
                    <div id="train-content" class="tab-content-pane">
                        <!-- HR Intern -->
                        <div class="job-listing-card">
                            <span class="job-status-tag">Internship</span>
                            <h3 class="fw-bold mb-2">HR intern</h3>

                            <p class="fw-bold mb-2">Requirements:</p>
                            <div class="more-content">
                                <ul class="text-muted small mb-3">
                                    <li>Education: Bachelor's degree (in progress or completed) in HR, BBA, Business
                                        Administration, or related field</li>
                                    <li>Experience: Fresh or up to 6 months experience (internship experience is a plus)
                                    </li>
                                    <li>Communication Skills: Good verbal and written communication</li>
                                    <li>Basic HR Knowledge: Understanding of recruitment, onboarding, and employee
                                        records</li>
                                    <li>MS Office: Basic knowledge of Word, Excel, and Google Sheets</li>
                                    <li>Organization Skills: Ability to manage multiple tasks and stay organized</li>
                                    <li>Confidentiality: Ability to handle sensitive employee information responsibly
                                    </li>
                                    <li>Teamwork: Ability to work in a team environment</li>
                                </ul>

                                <p class="fw-bold mb-2">Preferred (Good to Have):</p>
                                <ul class="text-muted small mb-4">
                                    <li>Familiarity with Linkedin hiring / job posting</li>
                                    <li>Basic knowledge of HR tools or ATS (Applicant Tracking System)</li>
                                    <li>Strong interpersonal skills</li>
                                    <li>Willingness to learn and grow in HR field</li>
                                </ul>
                            </div>

                            <button class="see-more-btn" onclick="toggleMore(this)">See More</button>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">Internship Opportunity</span>
                                <a href="{{ url('/apply?value=HR intern') }}" class="btn-apply-now">Apply
                                    Position</a>
                            </div>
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
        const card = button.closest('.job-listing-card');
        const content = card.querySelector('.more-content');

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

    document.getElementById('cv-form').addEventListener('submit', function(e) {
        e.preventDefault();

        // Clear previous errors
        document.querySelectorAll('.error-text').forEach(el => el.innerText = '');

        let form = this;
        let formData = new FormData(form);

        let captcha = grecaptcha.getResponse();
        if (!captcha) {
            document.getElementById('error-captcha').innerText = "Please verify reCAPTCHA";
            return;
        }

        formData.append('g-recaptcha-response', captcha);

        let btn = document.getElementById('uploadBtn');
        btn.innerHTML = 'Processing...';
        btn.disabled = true;

        fetch("{{ route('cv') }}", {
                method: "POST",
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
            .then(res => res.json().then(data => ({
                status: res.status,
                body: data
            })))
            .then(response => {

                btn.innerHTML = 'Submit Your Resume';
                btn.disabled = false;

                // ❌ VALIDATION ERRORS
                if (response.status === 422 && response.body.errors) {

                    for (let key in response.body.errors) {
                        let input = document.querySelector(`[name="${key}"]`);
                        let el = document.getElementById('error-' + key);

                        if (el) {
                            el.innerText = response.body.errors[key][0];
                        }

                        if (input) {
                            input.classList.add('is-invalid');
                        }
                    }

                    return;
                }

                // ❌ ERROR (duplicate, server etc.)
                if (response.body.error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Submission Failed',
                        text: response.body.error,
                        confirmButtonColor: '#181F44'
                    });
                }

                // ✅ SUCCESS
                if (response.body.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: 'Your resume has been submitted successfully. We will review your details and contact you if required.',
                        confirmButtonColor: '#181F44'
                    }).then(() => {
                        window.location.href = "{{ route('careers') }}";
                    });

                    form.reset();
                    grecaptcha.reset();
                }

            })
            .catch(() => {
                btn.innerHTML = 'Submit Your Resume';
                btn.disabled = false;

                Swal.fire({
                    icon: 'error',
                    title: 'Server Error',
                    text: 'Something went wrong. Please try again.',
                    confirmButtonColor: '#181F44'
                });
            });
    });
</script>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@include('footer')