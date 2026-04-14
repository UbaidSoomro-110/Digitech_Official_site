@include('header')

    <!-- banner start -->
    <section>
      <div
        class="container-fluid banner-bg py-5 wrapper mob-app-dev"
        style="overflow: visible"
      >
        <div class="py-5">
          <div class="row R-back mx-0 py-5">
            <div class="col-lg-1"></div>
            <div class="col-12 col-md-12 col-lg-9 text-white alingment-div">
              <p
                class="pro-H lh-sm"
                style="font-size: clamp(2.5rem, 2.1484rem + 1.875vw, 4.375rem)"
              >
                Oracle consulting services
              </p>
              <p
                style="font-size: clamp(0.9375rem, 0.832rem + 0.5625vw, 1.5rem)"
              >
                Get the most out of your ERP investment with a Digitech Infra.
                With decades of experience, our Oracle consultants deliver
                business value with lower risk.
              </p>
              <a href="#schedule">
                <button
                  class="mb-4 py-2 px-4 rounded-3 oracle-btn"
                >
                  Talk to an expert
                </button>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- banner end -->

    <!-- CTA SECTION STR -->
    <section>
      <div class="container py-5 my-5">
        <div class="row m-auto">
          <div
            class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto order-prop2"
          >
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
                <button
                  class="cta-btn mb-4 py-2 px-4 rounded-3 border-0 btn-blue"
                >
                  Get Started
                </button>
              </a>
            </div>
          </div>
          <div
            class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto order-prop1"
          >
            <div class="text-center my-3">
              <img
                src="{{asset ('img/ORACLE_fusion_cloud.png') }}"
                alt=""
                class="img-fluid m-auto"
              />
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- CTA SECTION STR -->

    <!-- Awesome Services Section Str -->
    <section class="services-1 container-fluid py-lg-5 bg-ovel">
      <div class="services-1-bg mb-lg-5"></div>
      <a
        href="#servicesSection1"
        class="move-to-services-btn out-of-view position-absolute start-50 p-3 rounded-circle btn-blue"
        role="button"
        ><i class="fa-solid fa-chevron-down fs-3"></i
      ></a>
      <div class="container px-lg-5 py-5">
        <div class="ps-lg-5 pt-5" id="servicesSection1">
          <div class="services-1-hero mx-auto mx-lg-5 py-5 w-75">
            <p class="text-center text-md-start" style="color: #e3471f">
              Awesome Services
            </p>
            <h2
              class="Industry-specific-width text-center text-white text-md-start"
            >
              Industry-specific consulting expertise
            </h2>
          </div>
          <div
            class="row gy-4 gx-5 justify-content-center justify-content-lg-end services-1-cards-wrapper ps-lg-5 mx-4 mx-sm-0"
          >
            <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4">
              <div class="card oracle-card shadow-sm p-3 my-card">
                <div class="pb-3 overflow-hidden text-white text-start">
                  <img
                    src="{{asset ('img/oracle.png') }}"
                    class="img-fluid ms-1 my-4 mt-4"
                    alt=""
                    loading="lazy"
                  />
                  <p class="fst-italic m-0">Expertise in</p>
                  <h6>Oracle Database</h6>
                </div>
              </div>
            </div>
            <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4">
              <div class="card oracle-card shadow-sm p-3 my-card">
                <div class="pb-3 overflow-hidden text-white text-start">
                  <img
                    src="{{asset ('img/oracle.png') }}"
                    class="img-fluid ms-1 my-4 mt-4"
                    alt=""
                    loading="lazy"
                  />
                  <p class="fst-italic m-0">Expertise in</p>
                  <h6>Oracle Database Performance and Tuning</h6>
                </div>
              </div>
            </div>
            <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4">
              <div class="card oracle-card shadow-sm p-3 my-card">
                <div class="pb-3 overflow-hidden text-white text-start">
                  <img
                    src="{{asset ('img/oracle.png') }}"
                    class="img-fluid ms-1 my-4 mt-4"
                    alt=""
                    loading="lazy"
                  />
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
    <section
      class="process container-fluid my-3"
      style="
        background: url(https://digitechinfra.com/public/img/applaunch-bg.png)
          no-repeat top 70% left 70%;
      "
    >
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
            class="row g-3 pe-xl-5 me-xl-3 me-xxl-5 mx-1 mx-md-4 mx-sm-0 justify-content-center justify-content-md-start"
          >
            <div class="col-12 col-sm-6 col-lg-4">
              <div class="card shadow p-2 border-0 h-100 my-card">
                <div class="card-body pb-3 overflow-hidden">
                  <img
                    src="{{asset ('img/ebs_consulting.png') }}"
                    class="img-fluid services-icon ms-1 mb-2"
                    alt=""
                    loading="lazy"
                  />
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
                  <img
                    src="{{asset ('img/ebs_upgrade.png') }}"
                    class="img-fluid services-icon ms-1 mb-2"
                    alt=""
                    loading="lazy"
                  />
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
                  <img
                    src="{{asset ('img/ebs_testing &_optimization.png') }}"
                    class="img-fluid services-icon ms-1 mb-2"
                    alt=""
                    loading="lazy"
                  />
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
                  <img
                    src="{{asset ('img/ebs_data_migration.png') }}"
                    class="img-fluid services-icon ms-1 mb-2"
                    alt=""
                    loading="lazy"
                  />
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
                  <img
                    src="{{asset ('img/ebs_integration.png') }}"
                    class="img-fluid services-icon ms-1 mb-2"
                    alt=""
                    loading="lazy"
                  />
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
                  <img
                    src="{{asset ('img/custom_development.png') }}"
                    class="img-fluid services-icon ms-1 mb-2"
                    alt=""
                    loading="lazy"
                  />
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
                  <img
                    src="{{asset ('img/managed &_support_services.png') }}"
                    class="img-fluid services-icon ms-1 mb-2"
                    alt=""
                    loading="lazy"
                  />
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
                  <img
                    src="{{asset ('img/oracle_discoverer &_business_intelligence.png') }}"
                    class="img-fluid services-icon ms-1 mb-2"
                    alt=""
                    loading="lazy"
                  />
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
                  <img
                    src="{{asset ('img/oracle_fusion_application_services.png') }}"
                    class="img-fluid services-icon ms-1 mb-2"
                    alt=""
                    loading="lazy"
                  />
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

    <!-- Cloud Consulting – Accelerate Innovation with the Power of Cloud Section Str  -->
    <section>
      <div class="container-fluid py-5" style="background-color: #051641">
        <div class="container py-5">
          <div class="row m-auto">
            <div
              class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto order-prop2"
            >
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
            <div
              class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto order-prop1"
            >
              <div class="text-center my-3">
                <img
                  src="{{asset ('img/car.png') }}"
                  alt=""
                  class="img-fluid m-auto rounded-3"
                />
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Cloud Consulting – Accelerate Innovation with the Power of Cloud Section End  -->

    <!-- Oracle Technology Consultancy – Section Str  -->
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
              <div
                class="rounded bg-white px-3 py-4 pb-5 my-3 aling-div icon-img shadow small-card my-card"
              >
                <img src="{{asset ('img/Website.png') }}" alt="" class="img-fluid" />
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
              <div
                class="rounded bg-white px-3 py-4 pb-5 my-3 aling-div icon-img shadow small-card my-card"
              >
                <img
                  src="{{asset ('img/Content Management System.png') }}"
                  alt=""
                  class="img-fluid icon-img shadow"
                />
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
                class="rounded bg-white px-3 py-4 pb-md-5 pb-lg-4 my-3 aling-div icon-img shadow small-card my-card"
              >
                <img src="{{asset ('img/E-Commerce.png') }}" alt="" class="img-fluid" />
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
              <div
                class="rounded bg-white px-3 py-4 pb-5 my-3 alingment-div icon-img shadow small-card my-card"
              >
                <img
                  src="{{asset ('img/Web Applications.png') }}"
                  alt=""
                  class="img-fluid"
                />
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
          <div class="text-center w-75 m-auto">
            <h2 class="m-auto lh-base fw-bold py-3 sub-head">
              With a blend of strategic vision and technical excellence, we help
              enterprises modernize their Oracle ecosystems—ensuring peak
              performance, high availability, and readiness for the future.
            </h2>
          </div>
        </div>
      </div>
    </section>
    <!-- Oracle Technology Consultancy – Section end  -->

    <!-- Schedule a Consultation Section Str  -->
    <section>
      <div class="container-fluid bg-7 pb-5">
        <div class="container">
          <div class="row m-auto">
            <div class="col-md-6 col-lg-6 col-12">
              <div class="form-sec-div pb-2">
                <div class="top-div py-2">
                  <p
                    id="schedule"
                    class="top-div-text text-white text-center fw-bold py-4"
                  >
                    Schedule a Consultation
                  </p>
                </div>
                <form action="" class="px-4">
                  <input
                    type="text"
                    id="fullName"
                    placeholder="Full Name *"
                    class="input-placeholder"
                  />
                  <input
                    type="email"
                    id="emailInput"
                    placeholder="Email *"
                    class="input-placeholder"
                  />
                  <input
                    type="number"
                    placeholder="Phone Number *"
                    class="input-placeholder"
                  />
                  <select
                    class="form-select input-placeholder-select"
                    aria-label="Default select example"
                  >
                    <option selected class="input-placeholder-select">
                      I am interested in
                    </option>
                    <option value="1">One</option>
                    <option value="2">Two</option>
                    <option value="3">Three</option>
                  </select>
                  <textarea
                    name="message"
                    id=""
                    class="input-placeholder"
                    placeholder="How can we help?"
                  ></textarea>
                </form>
                <div class="gap-2 mx-auto my-4">
                  <button class="btn fs-5 px-4 btnnnn-color mx-4" type="button">
                    Submit
                  </button>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-lg-6 col-12 m-auto">
              <div
                class="first-div text-white d-flex my-5 gap-3 justify-content-center"
              >
                <div>
                  <img src="{{asset ('img/mail-img.png') }}" alt="" class="img-fluid" />
                </div>
                <div>
                  <span>Mail address</span>
                  <p>contact@digitechinfra.com</p>
                </div>
              </div>
              <div
                class="first-div text-white d-flex my-5 gap-3 justify-content-center"
              >
                <div>
                  <img src="{{asset ('img/telephone.png') }}" alt="" class="img-fluid" />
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
    <!-- Schedule a Consultation Section End  -->

  @include('footer')