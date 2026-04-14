@include('header')

<style>
    /* Global Typography */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

    body {
        font-family: 'Bricolage Grotesque', sans-serif;
        overflow-x: hidden;
        background-color: #fff;
    }

    /* --- Hero Section Styling --- */
    .corporate-hero {
        position: relative;
        background: url("{{ asset('img/corporatebackground.png') }}") no-repeat center center/cover;
        padding: 100px 0 100px 0;
        min-height: 550px;
        display: flex;
        align-items: center;
        color: white;
        z-index: 1;
    }

    .corporate-hero::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
    }

    .hero-text h1 {
        font-size: 3.8rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .hero-text p {
        font-size: 1.6rem;
        opacity: 0.9;
    }

    /* --- Registration Card (Half-Out) --- */
    .registration-card {
        background: #ffffff;
        padding: 40px 35px;
        border-radius: 45px;
        box-shadow: 0 15px 45px rgba(0, 0, 0, 0.2);
        color: #333;
        position: relative;
        z-index: 100;
        margin-bottom: -160px;
    }

    .registration-card h2 {
        color: #114a9e;
        font-weight: 700;
        text-align: center;
        margin-bottom: 30px;
        font-size: 1.8rem;
    }

    /* Form Design */
    .form-group-custom {
        margin-bottom: 20px;
    }

    .form-input-custom {
        border: none;
        border-bottom: 1px solid #ced4da;
        border-radius: 0;
        padding: 10px 0;
        width: 100%;
        font-size: 14px;
        color: #555;
        background: transparent;
    }

    .form-input-custom::placeholder {
        color: #114a9e !important;
        opacity: 1;
        /* Ensures visibility in Firefox */
    }

    .form-input-custom option {
        color: #114a9e;
    }

    select.form-input-custom:invalid,
    select.form-input-custom option[value=""] {
        color: #114a9e !important;
    }

    .form-input-custom:focus {
        outline: none;
        border-bottom: 1px solid #114a9e;
    }

    .btn-register-submit {
        background-color: #113f8c;
        color: white;
        width: 100%;
        border-radius: 50px;
        padding: 12px;
        font-weight: 600;
        border: none;
        margin-top: 15px;
        font-size: 15px;
    }

    /* --- Offering Section --- */
    .offering-section {
        padding-top: 80px;
        padding-bottom: 100px;
    }

    .section-title-offering {
        color: #114a9e;
        font-weight: 700;
        font-size: 2.2rem;
        margin-bottom: 60px;
    }

    .offering-card {
        position: relative;
        margin-bottom: 80px;
    }

    .offering-card img {
        width: 100%;
        height: 280px;
        object-fit: cover;
        border-radius: 15px;
        display: block;
    }

    .offering-label {
        position: absolute;
        bottom: -30px;
        left: 20px;
        right: 20px;
        background-color: #113f8c;
        color: white;
        padding: 18px 22px;
        border-radius: 5px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        z-index: 10;
        min-height: 70px;
        display: flex;
        align-items: center;
    }

    .offering-label span {
        display: block;
        font-weight: 600;
        font-size: 17px;
        line-height: 1.2;
        padding-right: 45px;
    }

    .arrow-btn {
        position: absolute;
        top: -10px;
        right: 12px;
        background-color: white;
        color: #113f8c;
        width: 40px;
        height: 37px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        font-size: 18px;
    }

    /* --- Corporate Clients Section --- */
    .clients-section {
        padding: 30px 0;
        background-color: #fff;
    }

    .clients-wrapper {
        background-color: #f8f9fc;
        border-radius: 30px;
        padding: 10px 30px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        width: 100%;
    }

    .clients-wrapper h2 {
        color: #114a9e;
        font-weight: 700;
        font-size: 30px;
    }

    .logo-container {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
        justify-content: space-around;
        gap: 10px;
        width: 100%;
        overflow: hidden;
    }

    .client-logo {
        max-width: 130px;
        height: auto;
        object-fit: contain;
        transition: transform 0.3s ease;
    }

    /* =========================================================================
   CORPORATE CLIENTS RESPONSIVE FIX
   ========================================================================= */

    /* Tablet View (992px and below) */
    @media (max-width: 992px) {
        .clients-wrapper {
            border-radius: 50px;
            padding: 40px 30px;
        }

        .logo-container {
            flex-wrap: wrap;
            /* Allows wrapping on tablet */
            justify-content: center;
            gap: 30px;
            /* Balanced space for tablet grid */
        }

        .client-logo {
            max-width: 110px;
            /* Slightly smaller to fit rows better */
        }
    }

    /* Mobile View (576px and below) - Single Icon per Row */
    @media (max-width: 576px) {
        .clients-wrapper {
            border-radius: 30px;
            padding: 30px 15px;
        }

        .clients-wrapper h2 {
            font-size: 24px;
            margin-bottom: 30px;
        }

        .logo-container {
            flex-direction: column;
            /* Forces icons to stack one by one */
            gap: 40px;
            /* Vertical spacing between icons */
            overflow: visible;
        }

        .client-logo {
            max-width: 180px;
            /* Larger size since they are alone on a row */
            width: 70%;
            /* Responsive width */
            margin: 0 auto;
        }
    }
</style>

<!-- Hero Section -->
<section class="corporate-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 hero-text">
                <h1>Corporate training</h1>
                <p>Training offered</p>
            </div>
            <div class="col-lg-5">
                <div class="registration-card">
                    <h2>Training Registration</h2>
                    <form id="corporateForm">
                        @csrf
                        <div class="form-group-custom">
                            <input type="text" name="full_name" placeholder="Full Name *" class="form-input-custom"
                                required>
                        </div>
                        <div class="form-group-custom">
                            <input type="text" name="organization" placeholder="Organization *"
                                class="form-input-custom" required>
                        </div>
                        <div class="form-group-custom">
                            <input type="email" name="email" placeholder="Email *" class="form-input-custom" required>
                        </div>
                        <div class="form-group-custom">
                            <input type="text" name="contact" placeholder="Contact Number *" class="form-input-custom"
                                required>
                        </div>
                        <div class="form-group-custom">
                            <select name="training" class="form-input-custom" required>
                                <option value="" selected disabled>Select Training</option>

                                <option value="Mastering Persuasion Skills">Mastering Persuasion Skills</option>
                                <option value="Cybersecurity">Cybersecurity</option>
                                <option value="SAP (Systems, Applications & Products)">SAP (Systems, Applications &
                                    Products)</option>
                                <option value="Artificial Intelligence (AI)">Artificial Intelligence (AI)</option>
                                <option value="Blockchain Technology in Banking">Blockchain Technology in Banking
                                </option>
                                <option value="Digital Transformation Leadership">Digital Transformation Leadership
                                </option>
                                <option value="Power BI">Power BI</option>
                                <option value="Scrum Master">Scrum Master</option>
                                <option value="DevSecOps">DevSecOps</option>
                                <option value="Emerging Technologies">Emerging Technologies</option>
                                <option value="Intellectual Property rights (IPR)">Intellectual Property rights (IPR)
                                </option>
                                <option value="Art of Teaching">Art of Teaching</option>
                                <option value="Business Startup Challenges">Business Startup Challenges</option>
                                <option value="Communication Skills">Communication Skills</option>
                                <option value="Career Counseling">Career Counseling</option>
                                <option value="Leadership Development">Leadership Development</option>
                                <option value="Effective Coaching">Effective Coaching</option>
                                <option value="Team Building">Team Building</option>
                                <option value="Effective Communication">Effective Communication</option>
                                <option value="Conflict Management">Conflict Management</option>
                                <option value="Selling & Building Customer Relationship">Selling & Building Customer
                                    Relationship</option>
                                <option value="Stress Management">Stress Management</option>
                                <option value="Effective Decision Making">Effective Decision Making</option>
                                <option value="Effective Change Management">Effective Change Management</option>
                                <option value="Effective Career Development">Effective Career Development</option>
                                <option value="Effective Project Management">Effective Project Management</option>
                                <option value="ITIL Service Management">ITIL Service Management</option>
                            </select>
                        </div>

                        <div class="g-recaptcha my-4" data-sitekey="6Lf1S-0pAAAAAMHW2vPUab2-0xCq42q8thFEiFtW"></div>

                        <button type="submit" class="btn-register-submit">Register</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Offering Section -->
<section class="offering-section">
    <div class="container">
        <h2 class="section-title-offering">What We Are Offering</h2>
        <div class="row">
            <div class="col-md-6 col-lg-4">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">


                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="Persuasion">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/persuasion1.png') }}" alt="Icon"
                                        style="width: 220px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Mastering Persuasion Skills</span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>

                            </div>
                        </div>

                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Mastering Persuasion Skills for Business Success</h3>
                                <h5>Enhance influence, negotiation, and leadership through expert corporate training.
                                </h5>
                                <p>Unlock the power of persuasion with DigitechInfra’s corporate training programs
                                    designed to refine communication, negotiation, and decision-making skills.</p>
                                <p>Learn
                                    techniques rooted in psychology and business strategy.</p>
                                <p>A 2018 study highlighted by
                                    the Harvard Business Review found that these techniques are effective in inspiring
                                    teams, winning clients, and driving results.</p>
                                <p>Ideal for sales professionals,
                                    managers, and leaders seeking to elevate their interpersonal impact in corporate
                                    environments.</p>

                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 ">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">

                        <!-- Front Side -->
                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="Cyber">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/cybersecurity.png') }}" alt="Icon"
                                        style="width: 180px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Cybersecurity</span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Comprehensive Cybersecurity Training for Corporate Teams</h3>
                                <h5>Protect your business from digital threats with cutting-edge cybersecurity skills.
                                </h5>
                                <p>DigitechInfra’s cybersecurity training equips your employees with the knowledge to
                                    safeguard sensitive data, prevent cyber attacks, and ensure compliance with industry
                                    standards.</p>

                                <p>From network security to risk management and ethical hacking, our hands-on sessions
                                    prepare teams to proactively address security challenges.</p>

                                <p>Perfect for IT staff, managers, and decision-makers aiming to create a secure digital
                                    environment.</p>

                                <p>DigitechInfra’s cybersecurity training equips your employees with the knowledge to
                                    safeguard sensitive data, prevent cyber attacks, and ensure compliance with industry
                                    standards.</p>

                                <p>From network security to risk management and ethical hacking, our hands-on sessions
                                    prepare teams to proactively address security challenges.</p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 ">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">

                        <!-- Front Side -->
                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="SAP">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/sap3.png') }}" alt="Icon"
                                        style="width: 150px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>SAP (Systems, Applications & Products)</span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Advanced SAP Corporate Training for Modern Enterprises</h3>
                                <h5>Boost efficiency and streamline operations with expert-led SAP training for your
                                    team.
                                </h5>
                                <p>
                                    Elevate your organization’s operational excellence with DigitechInfra’s SAP training
                                    programs. Our sessions cover SAP modules, integration techniques, and real-world
                                    application strategies designed to enhance productivity, reduce errors, and empower
                                    your team to leverage SAP for maximum business impact.
                                </p>

                                <p>
                                    Our training focuses on practical implementation, helping professionals understand
                                    how to efficiently manage enterprise systems, streamline workflows, and optimize
                                    business operations using SAP technologies.
                                </p>

                                <p>
                                    Ideal for IT professionals, business analysts, and enterprise managers looking to
                                    master SAP in real-world scenarios and strengthen their expertise in enterprise
                                    resource planning.
                                </p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">

                        <!-- Front Side -->
                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="AI_ttols">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/AI_tools.png') }}" alt="Icon"
                                        style="width: 150px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Artificial Intelligence (AI)</span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>AI Tools Training Workshop for Corporate Teams</h3>
                                <h5> Equip your workforce with the latest AI skills to drive innovation and efficiency.
                                </h5>
                                <p>
                                    Stay ahead in the AI-driven business world with DigitechInfra’s practical AI tools
                                    workshop. Our sessions focus on AI applications, automation, data analysis, and
                                    business intelligence tools, enabling teams to integrate AI into daily operations
                                    seamlessly.
                                </p>

                                <p>
                                    Perfect for IT professionals, analysts, and managers aiming to boost productivity,
                                    innovation, and decision-making through AI adoption.
                                </p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">

                        <!-- Front Side -->
                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="blockchain">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/blockchain5.png') }}" alt="Icon"
                                        style="width: 150px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Blockchain Technology in Banking</span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Blockchain Technology Training for the Banking Sector</h3>
                                <h5>Understand and implement blockchain solutions to revolutionize banking operations.
                                </h5>
                                <p>Transform your banking operations with DigitechInfra’s specialized blockchain
                                    training programs.</p>

                                <p>Learn how blockchain enhances security, transparency, and efficiency in financial
                                    transactions.</p>

                                <p>Our workshops cover blockchain fundamentals, smart contracts, decentralized finance,
                                    and practical banking applications.</p>

                                <p>These programs prepare your team to innovate and lead in the fintech industry.</p>

                                <p>Suitable for banking professionals, IT teams, and compliance officers.</p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">

                        <!-- Front Side -->
                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="digital transformation">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/digital_transformation6.png') }}" alt="Icon"
                                        style="width: 150px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Digital Transformation Leadership</span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Digital Transformation Leadership Training for Corporate Executives</h3>
                                <h5>Lead organizational change with strategic insights and innovative digital solutions.
                                </h5>
                                <p>Empower your leaders with DigitechInfra’s Digital Transformation Leadership program.
                                </p>
                                <p>Learn how to drive digital strategy, implement technology-driven initiatives, and
                                    foster a culture of innovation within your organization.</p>
                                <p>This training covers change management, digital maturity frameworks, and emerging
                                    technologies to help executives and managers navigate the evolving digital landscape
                                    and ensure sustainable business growth.</p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">


                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="dPower BI">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/power_bi7.png') }}" alt="Icon"
                                        style="width: 150px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Power BI</span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Power BI Training for Data-Driven Corporate Decisions</h3>
                                <h5>Transform data into actionable insights with expert-led Power BI sessions.
                                </h5>
                                <p>DigitechInfra’s Power BI corporate training equips your team to analyze, visualize,
                                    and report business data effectively.</p>
                                <p>Learn to create interactive dashboards, leverage advanced analytics, and make
                                    data-driven decisions to improve performance.</p>
                                <p>Ideal for business analysts, managers, and IT teams aiming to harness the full
                                    potential of Power BI for strategic decision-making and operational efficiency.</p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">

                        <!-- Front Side -->
                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="scrum master">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/scrum_master8.png') }}" alt="Icon"
                                        style="width: 150px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Scrum Master</span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Certified Scrum Master Corporate Training
                                </h3>
                                <h5> Master Agile practices and lead high-performing project teams successfully.</h5>
                                <p>Enhance your team’s agility with DigitechInfra’s Scrum Master training program.</p>
                                <p>Learn Scrum principles, agile project management, and best practices to effectively
                                    manage projects, reduce delivery time, and increase team collaboration.</p>
                                <p>Perfect for project managers, product owners, and IT professionals seeking to
                                    implement Agile methodologies in real-world business scenarios.</p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">

                        <!-- Front Side -->
                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="DevSecOps">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/DevSecOps9.png') }}" alt="Icon"
                                        style="width: 180px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>DevSecOps</span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>DevSecOps Corporate Training for Secure and Efficient DevOps</h3>
                                <h5>Integrate development, security, and operations to accelerate secure software
                                    delivery.</h5>
                                <p>DigitechInfra’s DevSecOps training provides practical knowledge to embed security
                                    into your development lifecycle.</p>
                                <p>Learn automated security testing, continuous integration/continuous deployment
                                    (CI/CD) practices, and best DevSecOps strategies to improve compliance, efficiency,
                                    and resilience. Ideal for software engineers, IT managers, and DevOps teams looking
                                    to adopt a security-first approach in modern software development.</p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">

                        <!-- Front Side (existing design bilkul same) -->
                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="emerging technologies">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/emerging_technologies10.png') }}" alt="Icon"
                                        style="width: 130px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Emerging Technologies</span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3> Emerging Technologies Training for Future-Ready Corporate Teams
                                </h3>
                                <h5>Stay ahead of the curve by mastering AI, Internet of Things (IoT), Blockchain, and
                                    more.
                                </h5>
                                <p>Prepare your organization for the future with DigitechInfra’s Emerging Technologies
                                    training.</p>
                                <p>Explore the latest innovations in AI, IoT, blockchain, and cloud computing, and learn
                                    how to apply them strategically in your business.</p>
                                <p>This program is designed for executives, IT professionals, and innovators looking to
                                    gain a competitive edge by leveraging cutting-edge technology.</p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">

                        <!-- Front Side -->
                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="IPR">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/ipr11.png') }}" alt="Icon"
                                        style="width: 130px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Intellectual Property rights (IPR)</span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Intellectual Property Rights (IPR) Corporate Training
                                </h3>
                                <h5>Protect innovations, ideas, and creative assets with expert IPR guidance.
                                </h5>
                                <p>DigitechInfra’s IPR training equips your team with essential knowledge to safeguard
                                    intellectual property, patents, trademarks, and copyrights.</p>
                                <p>Learn strategies for legal compliance, IP management, and commercialization of
                                    innovations.</p>
                                <p>Ideal for entrepreneurs, legal teams, R&D professionals, and business leaders
                                    looking to protect and monetize their creative and technological assets effectively.
                                </p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">

                        <!-- Front Side (existing design bilkul same) -->
                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="art of teaching">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/art_of_teaching12.png') }}" alt="Icon"
                                        style="width: 130px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Art of Teaching</span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Mastering the Art of Teaching for Corporate Trainers</h3>
                                <h5>Enhance learning delivery, engagement, and knowledge retention in professional
                                    settings.
                                </h5>
                                <p>Elevate your training programs with DigitechInfra’s Art of Teaching workshops.</p>
                                <p>Learn effective instructional techniques, adult learning principles, and interactive
                                    methods to engage participants and maximize learning outcomes.</p>
                                <p>Perfect for corporate trainers, educators, and HR professionals responsible for
                                    employee development and continuous learning programs.</p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">

                        <!-- Front Side (existing design bilkul same) -->
                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="Business Startup Challenges">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/business_startup_challenges13.png') }}" alt="Icon"
                                        style="width: 130px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Business Startup Challenges</span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Overcoming Business Startup Challenges Training</h3>
                                <h5>Equip entrepreneurs with practical strategies to navigate early-stage business
                                    hurdles.</h5>
                                <p>DigitechInfra’s corporate training addresses the critical challenges faced by
                                    startups, including funding, market entry, operational management, and scaling
                                    strategies.</p>
                                <p>Learn actionable solutions, risk mitigation, and growth techniques.</p>
                                <p>A 2022 report by industry experts at Forbes found that these strategies are effective
                                    for overcoming business startup challenges.</p>
                                <p>Ideal for founders, startup teams, and business managers looking to build resilient
                                    and successful ventures.
                                </p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">

                        <!-- Front Side -->
                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="Communication Skills">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/communication_skills14.png') }}" alt="Icon"
                                        style="width: 130px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Communication Skills</span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Corporate Communication Skills Training Program
                                </h3>
                                <h5>Build effective communication, collaboration, and workplace relationships</h5>
                                <p>Strengthen your team’s communication abilities with DigitechInfra’s practical
                                    corporate training.</p>
                                <p>Focus on verbal, non-verbal, and written communication, active listening, and
                                    presentation skills.</p>
                                <p>Designed for employees at all levels, this program enhances teamwork, client
                                    engagement, and leadership effectiveness, ultimately boosting organizational
                                    performance.</p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">


                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="Career Counseling">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/career_counseling15.png') }}" alt="Icon"
                                        style="width: 130px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Career Counseling</span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Career Counseling and Development Training</h3>
                                <h5> Guide employees toward meaningful career growth and professional success.
                                </h5>
                                <p>DigitechInfra’s Career Counseling program helps individuals identify strengths, set
                                    goals, and navigate career pathways.</p>
                                <p>Our expert-led sessions provide personalized guidance, skill assessments, and
                                    actionable strategies to advance careers.</p>
                                <p>Ideal for HR teams, managers, and professionals seeking structured support for talent
                                    development and employee retention.</p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <!-- NEW cORPORATE TRAINONG TOPICES sTART HERE -->

            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">


                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="Leadership Development">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/leadership_development16.png') }}" alt="Icon"
                                        style="width: 130px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Leadership Development
                                    </span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Leadership Development Training for Corporate Excellence
                                </h3>
                                <h5> Cultivate visionary leaders who drive innovation, performance, and growth.
                                </h5>
                                <p>DigitechInfra’s Leadership Development programs equip executives and managers with
                                    the skills to inspire teams, implement strategic initiatives, and foster
                                    high-performance cultures. Training includes emotional intelligence,
                                    decision-making, change management, and team leadership techniques. Perfect for
                                    emerging leaders, senior managers, and executives committed to organizational
                                    success.
                                </p>

                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">


                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="Effective Coaching">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/effective_coaching17.png') }}" alt="Icon"
                                        style="width: 130px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Effective Coaching
                                    </span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Effective Coaching Skills Training for Corporate Leaders
                                </h3>
                                <h5> Empower your team with coaching techniques that drive performance and growth.

                                </h5>
                                <p>DigitechInfra’s Effective Coaching program trains managers and team leaders to
                                    mentor employees, provide constructive feedback, and foster professional
                                    development.
                                </p>
                                <p>Learn coaching frameworks, communication strategies, and performance enhancement
                                    techniques that improve engagement, productivity, and organizational success.</p>
                                <p>Ideal for leaders aiming to build a high-performing, motivated workforce.</p>

                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">


                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="Team Building">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/team_building18.png') }}" alt="Icon"
                                        style="width: 130px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Team Building
                                    </span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Corporate Team Building Training Programs
                                </h3>
                                <h5> Strengthen collaboration, trust, and synergy among your employees.

                                </h5>
                                <p>Boost team cohesion with DigitechInfra’s Team Building workshops.
                                </p>
                                <p>Our sessions focus on problem-solving, collaboration, trust-building, and effective
                                    communication, helping employees work seamlessly together.</p>
                                <p>Suitable for cross-functional teams, project groups, and corporate departments
                                    seeking improved collaboration, innovation, and overall productivity.</p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">


                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="Effective Communication">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/effective_communication19.png') }}" alt="Icon"
                                        style="width: 130px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Effective Communication
                                    </span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Effective Corporate Communication Skills Training
                                </h3>
                                <h5> Enhance clarity, influence, and workplace collaboration through practical
                                    communication techniques.
                                </h5>
                                <p>DigitechInfra’s Effective Communication program empowers employees to express ideas
                                    clearly, engage stakeholders, and resolve conflicts efficiently.
                                </p>
                                <p>Training covers verbal, non-verbal, and digital communication strategies, active
                                    listening, and persuasive messaging.</p>
                                <p>Ideal for professionals at all levels aiming to strengthen interpersonal skills and
                                    drive business success.</p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">


                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="Conflict Management">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/conflict_management20.png') }}" alt="Icon"
                                        style="width: 130px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Conflict Management
                                    </span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Conflict Management Training for Corporate Teams
                                </h3>
                                <h5> Resolve workplace conflicts effectively and foster a positive organizational
                                    culture.
                                </h5>
                                <p>DigitechInfra’s Conflict Management program equips employees and managers with
                                    strategies to identify, address, and resolve workplace disputes.
                                </p>
                                <p>Learn negotiation, mediation, and problem-solving techniques that minimize friction
                                    and enhance team harmony.</p>
                                <p>Perfect for HR professionals, managers, and leaders focused on building a
                                    collaborative, productive work environment.
                                </p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>


            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">


                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}"
                                    alt="Selling & Building Customer Relationship">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/selling_building21.png') }}" alt="Icon"
                                        style="width: 130px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Selling & Building Customer Relationship
                                    </span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3> Sales and Customer Relationship Management Training

                                </h3>
                                <h5>Master selling techniques and build long-term client relationships for business
                                    growth.
                                </h5>
                                <p>DigitechInfra’s corporate training on Selling & Building Customer Relationships helps
                                    sales teams and managers develop persuasive selling skills, enhance customer
                                    engagement, and foster loyalty.
                                </p>
                                <p>Learn techniques for relationship-building, consultative selling, and client
                                    retention that drive revenue and sustainable business growth.</p>
                                <p>Ideal for sales professionals, account managers, and customer success teams.
                                </p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>


            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">


                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="Stress Management">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/stress_management22.png') }}" alt="Icon"
                                        style="width: 130px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Stress Management
                                    </span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3> Corporate Stress Management Training for Employee Wellbeing
                                </h3>
                                <h5>Reduce workplace stress and enhance productivity with practical strategies.
                                </h5>
                                <p>DigitechInfra’s Stress Management program helps employees recognize, manage, and
                                    reduce stress effectively.
                                </p>
                                <p>Learn techniques for time management, mindfulness, resilience building, and
                                    maintaining work-life balance. </p>
                                <p> Ideal for professionals and managers seeking to create a healthier, more productive
                                    work environment while improving focus and team performance.
                                </p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">


                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="Effective Decision Making">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/effective_decision_making22.png') }}" alt="Icon"
                                        style="width: 130px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Effective Decision Making
                                    </span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Effective Decision-Making Training for Corporate Leaders
                                </h3>
                                <h5> Make strategic, data-driven, and confident business decisions.
                                </h5>
                                <p>DigitechInfra’s Effective Decision Making program equips leaders and managers with
                                    tools and frameworks to analyze information, assess risks, and make informed
                                    choices.
                                </p>
                                <p>Learn critical thinking, problem-solving, and scenario-based decision strategies to
                                    improve organizational performance and achieve business objectives. </p>
                                <p>Perfect for executives, managers, and team leads responsible for high-impact
                                    decisions.
                                </p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">


                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="Effective Change Management">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/effective_change_management23.png') }}" alt="Icon"
                                        style="width: 130px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Effective Change Management
                                    </span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Change Management Training for Corporate Teams
                                </h3>
                                <h5>Navigate organizational change smoothly and drive successful transformation.
                                </h5>
                                <p>DigitechInfra’s Effective Change Management program prepares leaders and employees to
                                    embrace and implement organizational change.
                                </p>
                                <p>Learn strategies for communication, stakeholder engagement, resistance management,
                                    and sustainable transformation.</p>
                                <p>Ideal for HR professionals, project managers, and executives aiming to lead teams
                                    through successful digital and operational transitions.
                                </p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">


                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="Effective Career Development">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/effective_career_development24.png') }}" alt="Icon"
                                        style="width: 130px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Effective Career Development
                                    </span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Career Development Training for Corporate Growth
                                </h3>
                                <h5>Plan, grow, and achieve career goals with structured guidance and mentoring.
                                </h5>
                                <p>DigitechInfra’s Effective Career Development program empowers employees to identify
                                    strengths, set actionable goals, and build professional growth paths.
                                </p>
                                <p>Training includes skill assessment, career mapping, mentoring techniques, and
                                    personal development planning.</p>
                                <p>Perfect for HR teams, managers, and employees seeking structured support for
                                    long-term career success.
                                </p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">


                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="Effective Project Management">
                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/effective_project_management25.png') }}" alt="Icon"
                                        style="width: 130px; max-width: 100%; height: auto;">
                                </div>
                                <div class="offering-label">
                                    <span>Effective Project Management
                                    </span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>Corporate Project Management Training for Successful Delivery
                                </h3>
                                <h5>Lead projects efficiently, meet deadlines, and achieve organizational goals.
                                </h5>
                                <p>DigitechInfra’s Effective Project Management program provides professionals with
                                    essential project planning, execution, and monitoring skills.
                                </p>
                                <p> Learn Agile and traditional project management techniques, risk management, team
                                    coordination, and performance tracking.</p>
                                <p> Ideal for project managers, team leads, and executives looking to deliver successful
                                    projects on time and within budget.
                                </p>
                            </div>
                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mt-3">
                <div class="offering-card-wrapper">
                    <div class="offering-card-inner">

                        <!-- Front -->
                        <div class="offering-card-front">
                            <div class="offering-card">
                                <img src="{{ asset('img/card_background.png') }}" alt="ITIL Training">

                                <div class="card-center-overlay">
                                    <img src="{{ asset('img/itil26.png') }}" alt="ITIL Icon"
                                        style="width: 180px; max-width: 100%; height: auto;">
                                </div>

                                <div class="offering-label">
                                    <span>ITIL Service Management</span>
                                    <a href="javascript:void(0)" class="arrow-btn flip-btn">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Back -->
                        <div class="offering-card-back">
                            <div class="offering-card-back-content">
                                <h3>ITIL-Based IT Service Management for Business Efficiency</h3>

                                <h5>Optimize IT services, improve processes, and deliver consistent value.</h5>

                                <p>DigitechInfra’s ITIL training equips professionals with globally recognized best
                                    practices
                                    for IT service management, focusing on aligning IT services with business needs.</p>

                                <p>Learn incident management, problem management, change control, and service lifecycle
                                    optimization using ITIL frameworks.</p>

                                <p>Ideal for IT professionals, service managers, and organizations aiming to enhance
                                    service
                                    quality, reduce downtime, and improve operational efficiency.</p>
                            </div>

                            <a href="javascript:void(0)" class="back-btn flip-btn">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
            <!-- NEW cORPORATE TRAINONG TOPICES END HERE -->
        </div>
    </div>
</section>
<style>
    .offering-card {
        position: relative;
    }

    /* Center overlay image */
    .card-center-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        /* perfect center */
        pointer-events: none;
        /* click issues avoid */
    }

    .card-center-overlay img {
        width: 200px;
        /* adjust size */
        max-width: 100%;
        height: auto;
    }

    .offering-card-wrapper {
        perspective: 1000px;
    }

    .offering-card-inner {
        position: relative;
        width: 100%;
        height: 320px;
        /* Fixed height */
        transition: transform 0.8s;
        transform-style: preserve-3d;
    }

    .offering-card-wrapper.flipped .offering-card-inner {
        transform: rotateY(180deg);
    }

    /* Front & Back */
    .offering-card-front,
    .offering-card-back {
        position: absolute;
        width: 100%;
        height: 100%;
        backface-visibility: hidden;
        border-radius: 10px;
    }

    /* Front styling unchanged */
    .offering-card-front {
        z-index: 2;
    }

    /* Back side */
    .offering-card-back {
        background: #2b3690;
        color: white;
        transform: rotateY(180deg);
        display: flex;
        flex-direction: column;
        padding: 20px;
        box-sizing: border-box;
    }

    /* Scrollable content */
    .offering-card-back-content {
        flex: 1;
        overflow-y: auto;
        padding-right: 10px;
    }

    /* Scrollbar optional styling */
    .offering-card-back-content::-webkit-scrollbar {
        width: 6px;
    }

    .offering-card-back-content::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.5);
        border-radius: 3px;
    }

    .offering-card-back h3 {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .offering-card-back h5 {
        font-size: 1rem;
        font-weight: 500;
        margin-bottom: 12px;
    }

    .offering-card-back p {
        font-size: 0.9rem;
        line-height: 1.5;
        margin-bottom: 8px;
    }

    /* Fixed arrow */
    .back-btn {
        width: 40px;
        height: 40px;
        background: #ffffff;
        color: #2b3690;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        margin-top: 7px;

    }
</style>
<script>
    document.querySelectorAll(".offering-card-wrapper").forEach(card => {
        card.addEventListener("click", function (e) {

            // Prevent double toggle when clicking button
            if (e.target.closest(".flip-btn")) return;

            this.classList.toggle("flipped");
        });
    });

    // Existing button click (keep this also)
    document.querySelectorAll(".flip-btn").forEach(btn => {
        btn.addEventListener("click", function (e) {
            e.stopPropagation(); // important
            let card = this.closest(".offering-card-wrapper");
            card.classList.toggle("flipped");
        });
    });
</script>

<!-- Corporate Clients Section -->
<section class="clients-section">
    <div class="container">
        <div class="clients-wrapper">
            <h2>Corporate Clients</h2>

            <div class="logo-container">
                <div class="logo-track">

                    <!-- Original Logos -->
                    <img src="{{ asset('img/clients/srvic.png') }}" class="client-logo">
                    <img src="{{ asset('img/clients/psx.png') }}" class="client-logo">
                    <img src="{{ asset('img/clients/pak-cables.png') }}" class="client-logo">
                    <img src="{{ asset('img/clients/portqasimlogo.webp') }}" class="client-logo">
                    <img src="{{ asset('img/clients/dpworld.png') }}" class="client-logo">
                    <img src="{{ asset('img/clients/herdem.png') }}" class="client-logo">
                    <img src="{{ asset('img/clients/maxims.png') }}" class="client-logo">

                    <!-- Duplicate for infinite scroll -->
                    <img src="{{ asset('img/clients/srvic.png') }}" class="client-logo">
                    <img src="{{ asset('img/clients/psx.png') }}" class="client-logo">
                    <img src="{{ asset('img/clients/pak-cables.png') }}" class="client-logo">
                    <img src="{{ asset('img/clients/portqasimlogo.webp') }}" class="client-logo">
                    <img src="{{ asset('img/clients/dpworld.png') }}" class="client-logo">
                    <img src="{{ asset('img/clients/herdem.png') }}" class="client-logo">
                    <img src="{{ asset('img/clients/maxims.png') }}" class="client-logo">

                </div>
            </div>

        </div>
    </div>
    <style>
        .clients-wrapper {
            background: #F3F5FA8C;
            border-radius: 50px;
            padding: 30px 40px;
            text-align: center;
        }

        /* Title */
        .clients-wrapper h2 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 25px;
            color: #2b3690;
        }

        /* Logo container */
        .logo-container {
            overflow: hidden;
            width: 100%;
            position: relative;
            cursor: grab;
        }

        .logo-container:active {
            cursor: grabbing;
        }

        /* Moving track */
        .logo-track {
            display: flex;
            align-items: center;
            gap: 50px;
            width: max-content;
            animation: scrollLogos 25s linear infinite;
        }

        /* Logos */
        .client-logo {
            height: 60px;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .logo-track:hover {
            animation-play-state: paused;
        }

        .client-logo:hover {
            transform: scale(1.1);
        }

        /* Animation */
        @keyframes scrollLogos {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }
    </style>

</section>
<!-- Voices Section -->
@include('partials.testimonial-section')
{{-- @include('partials.testimonial-section', ['hideForm' => true]) --}}


<script>
    $(document).ready(function () {
        $('#corporateForm').on('submit', function (e) {
            e.preventDefault();

            // Check if Captcha is completed
            var response = grecaptcha.getResponse();
            if (response.length == 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Captcha Required',
                    text: 'Please check the I am not a robot box.'
                });
                return false;
            }

            let formData = $(this).serialize();

            $.ajax({
                url: "{{ route('corporate.store') }}",
                method: "POST",
                data: formData,
                beforeSend: function () {
                    $('.btn-register-submit').html('Processing...').attr('disabled', true);
                },
                success: function (response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Your registration has been submitted successfully.',
                        confirmButtonColor: '#113f8c'
                    });
                    $('#corporateForm')[0].reset();
                    grecaptcha.reset(); // Reset Captcha after success
                    $('.btn-register-submit').html('Register').attr('disabled', false);
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Please check all fields and try again.',
                    });
                    $('.btn-register-submit').html('Register').attr('disabled', false);
                }
            });
        });
    });
</script>

@include('footer')