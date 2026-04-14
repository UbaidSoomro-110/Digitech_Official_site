@include('header')

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Top AI Software & Custom Digital Products | USA & UAE</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Inter:ital,opsz,wght@0,14..32,100..900&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    />

    <!-- SEO & Verification -->
    <!-- SEO & Dynamic Meta Tags (FIXED) -->

    <meta
      name="description"
      content="Looking for the best AI software and custom digital products? DigitechInfra offers expert developers for rapid delivery, full ownership, and secure solutions in USA & UAE. Call +92 (21) 38898330 today."
    />

    <meta
      name="google-site-verification"
      content="IaNZsDoIBElzIcHGwhOJal0un8KPIr8Vhh9WVWlT3FA"
    />

    <!-- Favicon -->
    <link
      rel="icon"
      type="image/x-icon"
      href="https://digitechinfra.com/public/img/favicon.ico"
    />

    <!-- Preconnect for Performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="preconnect" href="https://cdn.jsdelivr.net" />

    <!-- Fonts -->
    <link
      href="https://fonts.googleapis.com/css2?family=Fira+Sans:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap"
      rel="stylesheet"
    />
    <link href="https://fonts.cdnfonts.com/css/gilroy-bold" rel="stylesheet" />
    <link href="https://fonts.cdnfonts.com/css/exo-4" rel="stylesheet" />

    <!-- CSS Libraries -->

    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css"
    />
    <link
      rel="stylesheet"
      type="text/css"
      href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css"
    />
    <link
      rel="stylesheet"
      type="text/css"
      href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css"
    />

    <!-- Main Style -->
   <link rel="stylesheet" href="https://www.digitechinfra.com//public/css/style.css">
    <!-- <link rel="stylesheet" href="./style/style.css" />-->

    <!-- Critical JS (Head) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <style>
      /* ── Grid ── */
      .team-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        /* max-width: 960px; */
        margin: 0 auto;
      }

      /* ── Card ── */
      .card {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        /* aspect-ratio: 3/4; */
        cursor: pointer;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
      }

      /* ── Photo placeholder ──
     Replace with <img class="card-photo" src="your.jpg" alt="Name">
     when using real images                                          */
      .card-photo-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: filter 0.45s ease;
      }

      .card-photo-placeholder svg {
        width: 55%;
        height: 55%;
        opacity: 0.22;
      }

      /* Real photo */
      .card-photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: filter 0.45s ease;
      }

      /* ── DEFAULT: name & designation at the TOP ── */
      .card-default-info {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        background: linear-gradient(
          to bottom,
          rgba(10, 10, 10, 0.48) 0%,
          rgba(10, 10, 10, 0) 100%
        );
        padding: 18px 18px 40px;
        transition: opacity 0.35s ease;
      }

      .card-name {
        font-size: 18px;
        font-weight: 600;
        color: #fff;
        line-height: 1.2;
      }

      .card-designation {
        font-size: 10.5px;
        font-weight: 400;
        color: rgba(255, 255, 255, 0.7);
        letter-spacing: 1.2px;
        text-transform: uppercase;
        margin-top: 4px;
      }

      /* ── Hover Overlay ── */
      .card-hover-overlay {
        position: absolute;
        inset: 0;
        background: #615f5fe5;
        opacity: 0;
        transition: opacity 0.4s ease;
        border-radius: 16px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 18px;
        pointer-events: none;
      }

      /* LinkedIn icon — top right */
      .linkedin-btn {
        align-self: flex-end;
        width: 38px;
        height: 38px;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        pointer-events: all;
        flex-shrink: 0;
        transition: background 0.2s;
      }

      .linkedin-btn:hover {
        background: rgba(255, 255, 255, 0.32);
      }

      .linkedin-btn svg {
        width: 18px;
        height: 18px;
        fill: #fff;
      }

      /* Name, designation & description — bottom on hover */
      .card-hover-content {
        display: flex;
        flex-direction: column;
        gap: 4px;
      }

      .hover-name {
        font-size: 20px;
        font-weight: 600;
        color: #fff;
        line-height: 1.2;
      }

      .hover-designation {
        font-size: 10.5px;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.65);
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-bottom: 6px;
      }

      .hover-divider {
        width: 28px;
        height: 1.5px;
        background: rgba(255, 255, 255, 0.4);
        margin-bottom: 8px;
      }

      .hover-description {
        font-family: "DM Sans", sans-serif;
        font-size: 12px;
        font-weight: 300;
        color: rgba(255, 255, 255, 0.85);
        line-height: 1.65;
      }

      /* ── Hover triggers ── */
      .card:hover .card-photo,
      .card:hover .card-photo-placeholder {
        filter: blur(3px) brightness(0.55);
      }

      .card:hover .card-default-info {
        opacity: 0;
      }

      .card:hover .card-hover-overlay {
        opacity: 1;
        pointer-events: all;
      }

      /* ── Responsive ── */
      @media (max-width: 768px) {
        .team-grid {
          grid-template-columns: repeat(2, 1fr);
          gap: 16px;
        }
        .section-title {
          font-size: 32px;
        }
      }

      @media (max-width: 480px) {
        .team-grid {
          grid-template-columns: 1fr;
        }
        body {
          padding: 40px 20px;
        }
      }
    </style>

    <!-- ACCORDIAN HOVER STYLING  -->

    <style>
      :root {
        --card-bg: #f2f4fa;
        --border: #dde0ed;
        --border-hover: #a0b4f0;
        --text-heading: #181818;
        --text-body: #5a5a5a;
        --accent: #224e9f;
        --radius: 16px;
        --dur: 0.55s;
        --ease: cubic-bezier(0.4, 0, 0.2, 1);
      }

      .custom-card {
        background: var(--card-bg);
        border: 1.5px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
        cursor: pointer;
        transition: all 0.5s var(--ease);
      }

      .custom-card:hover {
        border-color: var(--border-hover);
        box-shadow: 0 12px 40px rgba(31, 77, 232, 0.12);
      }

      /* TITLE */
      .card-titleee {
        font-size: 28px;
        font-weight: 600;
        color: #224e9f;
        padding: 22px 28px;
        margin: 0;
        transition: all 0.4s ease;
      }

      /* Smooth hide instead of removing */
      .custom-card:hover .card-titleee {
        opacity: 0;
        transform: translateY(-10px);
        padding: 0;
      }

      /* CONTENT WRAPPER */
      .card-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.6s ease;
      }

      /* EXPAND */
      .custom-card:hover .card-content {
        max-height: 500px; /* enough height */
      }

      /* INNER CONTENT */

      .content-inner {
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.5s ease;
        padding-bottom: 28px;
      }

      .custom-card:hover .content-inner {
        opacity: 1;
        transform: translateY(0);
      }

      /* IMAGE */
      .card-image {
        width: 100%;
        height: 320px;
        overflow: hidden;
        border-radius: 12px;
      }

      .card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
      }

      /* subtle zoom effect */
      .custom-card:hover .card-image img {
        transform: scale(1.05);
      }

      .custom-card {
        will-change: transform;
      }

      .custom-card:hover {
        transform: translateY(-6px);
      }
    </style>
  </head>
  <body>
    <!-- ========== HEADER AND MEGAMENU STR ========== -->

    <!-- ========== HEADER AND MEGAMENU END ========== -->

    <!-- OLDDDD SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        /* ─── helpers ─── */
        function closeMegaMenus() {
          document
            .querySelectorAll(".mega-menu")
            .forEach((m) => m.classList.remove("open"));
        }

        /* ─── mega open / close on hover (desktop) ─── */
        document.querySelectorAll(".mega-dropdown").forEach(function (li) {
          const menu = li.querySelector(".mega-menu");
          let t;
          li.addEventListener("mouseenter", function () {
            clearTimeout(t);
            closeMegaMenus();
            menu.classList.add("open");
          });
          li.addEventListener("mouseleave", function () {
            t = setTimeout(() => menu.classList.remove("open"), 150);
          });
          menu.addEventListener("mouseenter", () => clearTimeout(t));
          menu.addEventListener("mouseleave", function () {
            t = setTimeout(() => menu.classList.remove("open"), 150);
          });
        });

        /* ─── mobile click ─── */
        document.querySelectorAll(".mega-trigger").forEach(function (a) {
          a.addEventListener("click", function (e) {
            if (window.innerWidth < 992) {
              e.preventDefault();
              const menu =
                this.closest(".mega-dropdown").querySelector(".mega-menu");
              const open = menu.classList.contains("open");
              closeMegaMenus();
              if (!open) menu.classList.add("open");
            }
          });
        });

        /* ─── training dropdown ─── */
        const tt = document.getElementById("trainingToggle");
        const tm = document.getElementById("trainingMenu");
        const td = document.getElementById("trainingDrop");
        if (tt && tm && td) {
          td.addEventListener("mouseenter", () => tm.classList.add("open"));
          td.addEventListener("mouseleave", () => tm.classList.remove("open"));
          tt.addEventListener("click", (e) => {
            e.preventDefault();
            tm.classList.toggle("open");
          });
        }

        /* ─── outside click ─── */
        document.addEventListener("click", function (e) {
          if (
            !e.target.closest(".mega-dropdown") &&
            !e.target.closest("#trainingDrop")
          ) {
            closeMegaMenus();
            if (tm) tm.classList.remove("open");
          }
        });

        /* ─── PREVIEW UPDATER ─── */
        function updatePreview(megaId, img, title, desc, tag, cta) {
          const mega = document.getElementById(megaId);
          if (!mega) return;

          const imgEl = mega.querySelector('[id$="-preview-img"]');
          const titleEl = mega.querySelector('[id$="-preview-title"]');
          const descEl = mega.querySelector('[id$="-preview-desc"]');
          const tagEl = mega.querySelector('[id$="-preview-tag"]');
          const ctaEl = mega.querySelector('[id$="-preview-cta"]');

          if (!imgEl) return;

          // fade out
          imgEl.classList.add("fading");
          titleEl.style.opacity = "0";
          descEl.style.opacity = "0";

          setTimeout(function () {
            if (img) {
              imgEl.src = img;
            }
            if (title) {
              titleEl.textContent = title;
            }
            if (desc) {
              descEl.textContent = desc;
            }
            if (tag) {
              tagEl.textContent = tag;
            }
            if (cta) {
              ctaEl.href = cta;
            }

            imgEl.classList.remove("fading");
            titleEl.style.opacity = "1";
            descEl.style.opacity = "1";
          }, 200);
        }

        /* ─── CATEGORY HOVER → update sidebar panel + preview ─── */
        document.querySelectorAll(".mm-cat").forEach(function (cat) {
          cat.addEventListener("mouseenter", function () {
            const panelId = this.dataset.panel;
            const mega = this.closest(".mega-menu");

            // active category
            mega
              .querySelectorAll(".mm-cat")
              .forEach((c) => c.classList.remove("active"));
            this.classList.add("active");

            // show panel
            mega
              .querySelectorAll(".mm-panel")
              .forEach((p) => p.classList.remove("active"));
            const panel = mega.querySelector("#" + panelId);
            if (panel) panel.classList.add("active");

            // update preview with category-level data
            updatePreview(
              mega.id,
              this.dataset.img,
              this.dataset.title,
              this.dataset.desc,
              this.dataset.tag,
              this.dataset.cta,
            );
          });
        });

        /* ─── ITEM HOVER → update preview with item-level data ─── */
        document.querySelectorAll(".mm-item").forEach(function (item) {
          item.addEventListener("mouseenter", function () {
            const mega = this.closest(".mega-menu");
            if (!mega) return;
            updatePreview(
              mega.id,
              this.dataset.previewImg,
              this.dataset.previewTitle,
              this.dataset.previewDesc,
              null, // keep tag
              null, // keep cta
            );
          });
        });

        /* ─── NAVBAR TOGGLER ─── */
        const toggler = document.getElementById("manualToggler");
        const collapse = document.getElementById("navbarSupportedContent");
        if (toggler && collapse) {
          const bs = new bootstrap.Collapse(collapse, { toggle: false });
          toggler.addEventListener("click", () =>
            collapse.classList.contains("show") ? bs.hide() : bs.show(),
          );
        }

        /* ─── SCROLL HIDE ─── */
        const header = document.querySelector(".smart-header");
        let last = 0;
        window.addEventListener(
          "scroll",
          function () {
            const st = window.pageYOffset;
            if (st > last && st > 80) header.classList.add("hide");
            else header.classList.remove("hide");
            last = st <= 0 ? 0 : st;
          },
          { passive: true },
        );
      });
    </script>
    <script
      defer
      src="https://static.cloudflareinsights.com/beacon.min.js/v8c78df7c7c0f484497ecbca7046644da1771523124516"
      integrity="sha512-8DS7rgIrAmghBFwoOTujcf6D9rXvH8xm8JQ1Ja01h9QX8EzXldiszufYa4IFfKdLUKTTrnSFXLDkUEOTrZQ8Qg=="
      data-cf-beacon='{"version":"2024.11.0","token":"6d8535fb69734b3e88c5489cda5522c1","r":1,"server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}'
      crossorigin="anonymous"
    ></script>

    <!-- THREE COLUMN LAYOUTTTTTTTTTTTTT  -->

    <!-- ========== BANNER START ========== -->
    <div class="wrapper" style="margin-top: 90px;">
      <div class="container-fluid about_background d-flex">
        <div class="container m-auto">
          <div class="row">
            <div class="col-12 col-sm-12 col-md-6 col-lg-6 m-auto">
              <div>
                <p class="about_heading text-white">
                  Powering Smarter IT Solutions to Drive Your Business Forward,
                  Faster.
                </p>
              </div>
            </div>
            <div class="col-12 col-sm-12 col-md-6 col-lg-6"></div>
          </div>
        </div>
      </div>
    </div>
    <!-- ========== BANNER END ========== -->

    <!-- ========== PARAGRAPH TEXT CONTENT SECTION STR ========== -->

    <section>
      <div class="container-fluid my-5">
        <div class="container m-auto py-4 px-4">
          <div class="row">
            <div class="col-12 col-sm-12 col-md-10 col-lg-9 m-auto">
              <div class="border-bottom pb-3">
                <p class="about_content-paraaa">
                  <span class="text-dark about_content-paraaa">
                    About Digitech Infra.
                  </span>
                  As a full-service IT partner with over 06 years of experience
                  providing managed services and information technology
                  solutions nationwide, our dynamic team of IT consultants is
                  uniquely positioned and ready to support all of your
                  technology needs. Our process-driven, customer-centric
                  approach to technology is what sets us apart from other IT
                  companies.
                </p>
              </div>

              <div class="row mt-4">
                <div class="col-12 col-sm-12 col-md-10 col-lg-6">
                  <p class="about_content-sub-para">
                    <span class="text-dark about_content-paraaa"> Vision </span>
                    <br />
                    To optimize and secure business operations through
                    accessible IT solutions.
                  </p>
                </div>
                <div class="col-12 col-sm-12 col-md-10 col-lg-6">
                  <p class="about_content-sub-para">
                    <span class="text-dark about_content-paraaa">
                      Mission
                    </span>
                    <br />

                    DIPL exists to bridge the gap between technology and people,
                    empowering organizations to securely embrace technology as a
                    competitive advantage and thrive.
                  </p>
                </div>
              </div>
            </div>
            <div class="col-12 col-sm-12 col-md-2 col-lg-3 m-auto"></div>
          </div>
        </div>
      </div>
    </section>
    <!-- ========== PARAGRAPH TEXT CONTENT SECTION END ========== -->

    <!-- ========== ACCORDIAN HOVER SECTION STR ========== -->

    <section>
      <div class="container">
        <div class="custom-wrap">
          <!-- Card 1 -->
          <div class="custom-card my-3">
            <div class="card-titleee">Client Success is Our Success</div>
            <div class="card-content">
              <div class="content-inner px-4">
                <div class="row">
                  <div
                    class="col-12 col-sm-12 col-md-6 col-lg-6 left-col d-flex"
                  >
                    <div
                      class="d-flex justify-content-around flex-column w-100"
                    >
                      <h3 class="about_subheading">
                        Client Success is Our Success
                      </h3>
                      <p class="text-content">
                        We take immense pride in providing long-term,
                        comprehensive solutions for our clients’ IT needs.
                      </p>
                    </div>
                  </div>
                  <div class="col-12 col-sm-12 col-md-6 col-lg-6 right-col">
                    <div class="card-image">
                      <img
                        src="https://www.digitechinfra.com/public/img/about-img1.png"
                        alt="Client Success"
                        class="img-fluid"
                      />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Card 2 -->
          <div class="custom-card my-3">
            <div class="card-titleee">Hungry for the Journey</div>
            <div class="card-content">
              <div class="content-inner px-4">
                <div class="row">
                  <div
                    class="col-12 col-sm-12 col-md-6 col-lg-6 left-col d-flex"
                  >
                    <div
                      class="d-flex justify-content-around flex-column w-100"
                    >
                      <h3 class="about_subheading">Hungry for the Journey</h3>
                      <p class="text-content">
                        At Digitech Infra, we’re excited about what we are
                        building and work each day to move the ball forward.
                      </p>
                    </div>
                  </div>
                  <div class="col-12 col-sm-12 col-md-6 col-lg-6 right-col">
                    <div class="card-image">
                      <img
                        src="https://www.digitechinfra.com/public/img/about-img2.png"
                        alt="Client Success"
                        class="img-fluid"
                      />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Card3  -->
          <div class="custom-card my-3">
            <div class="card-titleee">Client Success is Our Success</div>
            <div class="card-content">
              <div class="content-inner px-4">
                <div class="row">
                  <div
                    class="col-12 col-sm-12 col-md-6 col-lg-6 left-col d-flex"
                  >
                    <div
                      class="d-flex justify-content-around flex-column w-100"
                    >
                      <h3 class="about_subheading">Ownership Thinking</h3>
                      <p class="text-content">
                        Our team is empowered to innovate, make decisions, and
                        lead using their unique experiences and skills in a
                        culture that inspires focus and accountability.
                      </p>
                    </div>
                  </div>
                  <div class="col-12 col-sm-12 col-md-6 col-lg-6 right-col">
                    <div class="card-image">
                      <img
                        src="https://www.digitechinfra.com/public/img/about-img3.png"
                        alt="Client Success"
                        class="img-fluid"
                      />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Card4  -->
          <div class="custom-card my-3">
            <div class="card-titleee">Surrender The Ego</div>
            <div class="card-content">
              <div class="content-inner px-4">
                <div class="row">
                  <div
                    class="col-12 col-sm-12 col-md-6 col-lg-6 left-col d-flex"
                  >
                    <div
                      class="d-flex justify-content-around flex-column w-100"
                    >
                      <h3 class="about_subheading">Surrender The Ego</h3>
                      <p class="text-content">
                        Our drive sets us apart, propelling us to embrace
                        complexity, inspire innovation, and create
                        transformative solutions that have a lasting impact.
                      </p>
                    </div>
                  </div>
                  <div class="col-12 col-sm-12 col-md-6 col-lg-6 right-col">
                    <div class="card-image">
                      <img
                        src="https://www.digitechinfra.com/public/img/about-img4.png"
                        alt="Client Success"
                        class="img-fluid"
                      />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Card5  -->
          <div class="custom-card my-3">
            <div class="card-titleee">Driven by Open-Minded Decisions</div>
            <div class="card-content">
              <div class="content-inner px-4">
                <div class="row">
                  <div
                    class="col-12 col-sm-12 col-md-6 col-lg-6 left-col d-flex"
                  >
                    <div
                      class="d-flex justify-content-around flex-column w-100"
                    >
                      <h3 class="about_subheading">
                        Driven by Open-Minded Decisions
                      </h3>
                      <p class="text-content">
                        We make sure every decision is based on open-mindedness
                        and advancing collective goals.
                      </p>
                    </div>
                  </div>
                  <div class="col-12 col-sm-12 col-md-6 col-lg-6 right-col">
                    <div class="card-image">
                      <img
                        src="https://www.digitechinfra.com/public/img/about-img5.png"
                        alt="Client Success"
                        class="img-fluid"
                      />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== ACCORDIAN HOVER SECTION END ========== -->

    <!-- ========== PARAGRAPH CONTENT SECTION STR ========== -->

    <section>
      <div class="container-fluid my-5">
        <div class="container m-auto py-4 px-lg-5">
          <div class="row pe-lg-5">
            <div class="col-12 col-sm-12 col-md-10 col-lg-9 m-auto">
              <div>
                <p class="about_content-para">
                  Tech Leaders Powering Our Services. The Digitech Infra Team is
                  comprised of seasoned security professionals, practitioners,
                  and business leaders with extensive experience in both the
                  public and private sectors. Their diverse backgrounds provide
                  a well-rounded and practical approach to solving complex
                  business challenges. We understand the difficulties that
                  organizations encounter in showcasing the value of their IT
                  investments while effectively managing evolving cyber threats.
                </p>
              </div>
            </div>
            <div class="col-12 col-sm-12 col-md-2 col-lg-3 m-auto"></div>
          </div>
        </div>
      </div>
    </section>
    <!-- ========== PARAGRAPH CONTENT SECTION END ========== -->

    <section>
      <div class="container">
        <div>
          <h3 class="about_subheading">Our Leadership Team</h3>
        </div>

        <div class="team-grid">
          <div class="card">
            <!-- Photo -->
            <div class="card-photo-placeholder">
              <img
                src="https://www.digitechinfra.com/public/img/qazi_nauman.png"
                alt="Qazi_Nauman"
                class="img-fluid w-100"
              />
            </div>

            <!-- Default info — TOP -->
            <div class="card-default-info">
              <div class="card-name">Qazi Nauman Mujahid</div>
              <div class="card-designation">Chief Operating Officer</div>
            </div>

            <!-- Hover overlay -->
            <div class="card-hover-overlay">
              <a
                class="linkedin-btn"
                href="https://www.linkedin.com/in/qazinm/"
                target="_blank"
                title="LinkedIn"
              >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                  <path
                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"
                  />
                </svg>
              </a>
              <div class="card-hover-content">
                <!-- <div class="hover-name"> Raza Khan</div>
              <div class="hover-designation">Chief Executive Officer</div> -->
                <!-- <div class="hover-divider"></div> -->
                <p class="hover-description">
                  Qazi Nauman is an IT professional having 30 year experience
                  and has served on top positions in renowned government
                  organization, MNCs and successful startups. He has exposure of
                  serving fortune 50 companies as well as global based
                  customers. He has dealt with main global payment gateways
                  being Charge back Specialist and Scam Detection Expert.
                </p>
              </div>
            </div>
          </div>

          <!-- /card 1 -->

          <div class="card">
            <!-- Photo -->
            <div class="card-photo-placeholder">
              <img
                src="https://www.digitechinfra.com/public/img/rizwan_mujahid.png"
                alt=""
                class="img-fluid w-100"
              />
            </div>

            <!-- Default info — TOP -->
            <div class="card-default-info">
              <div class="card-name">RIZWAN MUJAHID</div>
              <div class="card-designation">Director Marketing (US)</div>
            </div>

            <!-- Hover overlay -->
            <div class="card-hover-overlay">
              <a
                class="linkedin-btn"
                href="https://linkedin.com"
                target="_blank"
                title="LinkedIn"
              >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                  <path
                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"
                  />
                </svg>
              </a>
              <div class="card-hover-content">
                <!-- <div class="hover-name"> Raza Khan</div>
              <div class="hover-designation">Chief Executive Officer</div> -->
                <!-- <div class="hover-divider"></div> -->
                <p class="hover-description">
                  Rizwan Mujahid is an innovation marketing manager with 30+
                  years of experience in devising, optimizing, and executing
                  full-spectrum marketing strategies combined with extensive
                  expertise in handling clients and teams simultaneously. His
                  promotional and advertising campaigns have been game-changing
                  for companies and clients both locally and internationally.
                </p>
              </div>
            </div>
          </div>

          <div class="card">
            <!-- Photo -->
            <div class="card-photo-placeholder">
              <img src="https://www.digitechinfra.com/public/img/mrs.rizwan.png" alt="" class="img-fluid w-100" />
            </div>

            <!-- Default info — TOP -->
            <div class="card-default-info">
              <div class="card-name">ERUM RIZWAN</div>
              <div class="card-designation">Delivery Manager (US)</div>
            </div>

            <!-- Hover overlay -->
            <div class="card-hover-overlay">
              <a
                class="linkedin-btn"
                href="https://linkedin.com"
                target="_blank"
                title="LinkedIn"
              >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                  <path
                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"
                  />
                </svg>
              </a>
              <div class="card-hover-content">
                <!-- <div class="hover-name"> Raza Khan</div>
              <div class="hover-designation">Chief Executive Officer</div> -->
                <!-- <div class="hover-divider"></div> -->
                <p class="hover-description">
                  Erum is a self-motivated and energetic Delivery Manager with a
                  decade-long experience in project management and different
                  aspects of business-as-usual IT service delivery for local and
                  international clients. She is responsible for client
                  objectives, activities & developments, and virtual operations.
                </p>
              </div>
            </div>
          </div>

          <div class="card">
            <!-- Photo -->
            <div class="card-photo-placeholder">
              <img src="https://www.digitechinfra.com/public/img/Imran_ahmed.png" alt="" class="img-fluid w-100" />
            </div>

            <!-- Default info — TOP -->
            <div class="card-default-info">
              <div class="card-name">IMRAN AHMED</div>
              <div class="card-designation">Head of Operations (UAE)</div>
            </div>

            <!-- Hover overlay -->
            <div class="card-hover-overlay">
              <a
                class="linkedin-btn"
                href="https://linkedin.com"
                target="_blank"
                title="LinkedIn"
              >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                  <path
                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"
                  />
                </svg>
              </a>
              <div class="card-hover-content">
                <!-- <div class="hover-name"> Raza Khan</div>
              <div class="hover-designation">Chief Executive Officer</div> -->
                <!-- <div class="hover-divider"></div> -->
                <p class="hover-description">
                  Imran is working in technology field since the last 30 years.
                  From analyzing and diagnosing to design and implementation he
                  has a diverse portfolio of implementing successful technology
                  solutions. His creative problem solving skills and analytical
                  mind benefitted many businesses. He is an advocate of SDGs and
                  loves to implement environment friendly solutions.
                </p>
              </div>
            </div>
          </div>

          <div class="card">
            <!-- Photo -->
            <div class="card-photo-placeholder">
              <img src="https://www.digitechinfra.com/public/img/amna_shariq.png" alt="" class="img-fluid w-100" />
            </div>

            <!-- Default info — TOP -->
            <div class="card-default-info">
              <div class="card-name">AMNA SHARIQ SIDDIQUE</div>
              <div class="card-designation">Head of Enterprise Solutions</div>
            </div>

            <!-- Hover overlay -->
            <div class="card-hover-overlay">
              <a
                class="linkedin-btn"
                href="https://www.linkedin.com/in/amna-shariq-siddiqui-25aba0331/"
                target="_blank"
                title="LinkedIn"
              >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                  <path
                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"
                  />
                </svg>
              </a>
              <div class="card-hover-content">
                <!-- <div class="hover-name"> Raza Khan</div>
              <div class="hover-designation">Chief Executive Officer</div> -->
                <!-- <div class="hover-divider"></div> -->
                <p class="hover-description">
                  Amna Shariq is an accomplished professional serving as the
                  Head of Enterprise Solutions. With over a decade of expertise,
                  she excels in leading transformative projects, implementing
                  scalable technologies, and fostering collaboration. Her
                  strategic approach and dedication to innovation drive
                  impactful solutions that empower businesses to thrive.
                </p>
              </div>
            </div>
          </div>

          <div class="card">
            <!-- Photo -->
            <div class="card-photo-placeholder">
              <img
                src="https://www.digitechinfra.com/public/img/yousha-abbass.png"
                alt=""
                class="img-fluid w-100"
              />
            </div>

            <!-- Default info — TOP -->
            <div class="card-default-info">
              <div class="card-name">SYED YOUSHA ABBAS</div>
              <div class="card-designation">Project Manager</div>
            </div>

            <!-- Hover overlay -->
            <div class="card-hover-overlay">
              <a
                class="linkedin-btn"
                href="https://www.linkedin.com/in/syed-yousha-abbas-920459145/"
                target="_blank"
                title="LinkedIn"
              >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                  <path
                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"
                  />
                </svg>
              </a>
              <div class="card-hover-content">
                <!-- <div class="hover-name"> Raza Khan</div>
              <div class="hover-designation">Chief Executive Officer</div> -->
                <!-- <div class="hover-divider"></div> -->
                <p class="hover-description">
                  Syed Yousha Abbas is a results-driven Operations & Project
                  Manager with 5+ years of experience in software development,
                  digital transformation, and entrepreneurship. He has founded
                  ventures including Pakistan's first mobile online pharmacy,
                  and as a Global AI Summit 2024 honoree and Shark Tank Pakistan
                  participant, he brings a proven track record of turning ideas
                  into scalable solutions.
                </p>
              </div>
            </div>
          </div>

          <div class="card">
            <!-- Photo -->
            <div class="card-photo-placeholder">
              <img
                src="./img/muhammad_musab.png"
                alt=""
                class="img-fluid w-100"
              />
            </div>

            <!-- Default info — TOP -->
            <div class="card-default-info">
              <div class="card-name">SYED M. MUSAB</div>
              <div class="card-designation">Head of Mobile Development</div>
            </div>

            <!-- Hover overlay -->
            <div class="card-hover-overlay">
              <a
                class="linkedin-btn"
                href="https://www.linkedin.com/in/syed-musab/"
                target="_blank"
                title="LinkedIn"
              >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                  <path
                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"
                  />
                </svg>
              </a>
              <div class="card-hover-content">
                <!-- <div class="hover-name"> Raza Khan</div>
              <div class="hover-designation">Chief Executive Officer</div> -->
                <!-- <div class="hover-divider"></div> -->
                <p class="hover-description">
                  Syed M. Musab is a skilled Software Engineer with over four
                  years of experience, known for leading innovative projects
                  like the world’s first virtual hospital. He excels in team
                  leadership, client collaboration, and building efficient,
                  user-focused applications. His work has earned international
                  recognition and multiple awards. Musab is passionate about
                  clean code and enhancing user experiences.
                </p>
              </div>
            </div>
          </div>

          <div class="card">
            <!-- Photo -->
            <div class="card-photo-placeholder">
              <img
                src="./img/rabees_waheed.png"
                alt=""
                class="img-fluid w-100"
              />
            </div>

            <!-- Default info — TOP -->
            <div class="card-default-info">
              <div class="card-name">RABEES WAHEED</div>
              <div class="card-designation">Head of Software Development</div>
            </div>

            <!-- Hover overlay -->
            <div class="card-hover-overlay">
              <a
                class="linkedin-btn"
                href="https://www.linkedin.com/in/rabees-waheed-426b191a4/"
                target="_blank"
                title="LinkedIn"
              >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                  <path
                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"
                  />
                </svg>
              </a>
              <div class="card-hover-content">
                <!-- <div class="hover-name"> Raza Khan</div>
              <div class="hover-designation">Chief Executive Officer</div> -->
                <!-- <div class="hover-divider"></div> -->
                <p class="hover-description">
                  Rabees Waheed, as Head of Development, is a seasoned
                  professional with a proven track record in managing and
                  advancing software projects. Skilled in backend and frontend
                  technologies like PHP, Laravel, and React, he excels in
                  driving technical excellence and innovation. His expertise in
                  modern development practices and system optimization ensures
                  the successful delivery of impactful projects.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- /team-grid -->
    </section>

    <!-- Section two start -->

    <!-- ========== SUPPORTING BUSSINESS SECTION STR ========== -->

    <section>
      <div class="container-fluid my-5">
        <div
          class="container m-auto py-4 px-5"
          style="background-color: #f2f4fa; border-radius: 50px"
        >
          <div class="row">
            <div class="col-12 col-sm-12 col-md-6 col-lg-5 m-auto">
              <div>
                <h3 class="about_subheading">
                  Supporting Businesses Across the World
                </h3>
                <p class="Para-set">
                  Our multinational team provides comprehensive IT solutions
                  that keep you secure, efficient, and future-ready. We deliver
                  localized expertise with enterprise-level resources, ensuring
                  that no matter where you operate, you have a trusted DIPL by
                  your side.
                </p>
              </div>
            </div>
            <div class="col-12 col-sm-12 col-md-6 col-lg-7 m-auto">
              <div class="m-auto">
                <img
                  src="https://www.digitechinfra.com/public/img/global_about_image.png"
                  alt=""
                  class="img-fluid"
                />
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- ========== SUPPORTING BUSSINESS SECTION END ========== -->
    <!-- 
</div> -->

    <!-- jQuery (load only once – newest version) -->
    <script
      data-cfasync="false"
      src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"
    ></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>

    <!-- Bootstrap JS -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"
    ></script>

    <!-- MEGAMENU HOVER SCRIPT STR -->

    <script>
      document.querySelectorAll(".mega-link").forEach((link) => {
        link.addEventListener("mouseenter", function () {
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

    <!-- HOME HERO SECTION 
           STR  -->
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

    <!-- HEADER HOVER IMAGE CLASS PROPERTY APPLY STR  -->
    <script>
      document.querySelectorAll(".mega-link").forEach((link) => {
        link.addEventListener("mouseenter", function () {
          const imgSrc = this.dataset.img;

          const preview = document.querySelector(".mega-preview");

          preview.innerHTML = `
      <img src="${imgSrc}" class="mega-img" />
    `;
        });
      });
    </script>
    <!-- HEADER HOVER IMAGE CLASS PROPERTY APPLY END  -->

    <!-- Lightbox2 JS -->
    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"
      integrity="sha512-k2GFCTbp9rQU412BStrcD/rlwv1PYec9SNrkbQlo6RZCf75l6KcC3UwDY8H5n5hl4v77IDtIPwOk9Dqjs/mMBQ=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    ></script>

    <!--====== Form Script Str ======-->
    <script>
      const fullNameInput = document.getElementById("fullName");

      fullNameInput.addEventListener("input", function () {
        // Remove any numbers
        let value = fullNameInput.value.replace(/[0-9]/g, "");

        // Capitalize first letter of each word
        let words = value.split(" ");
        for (let i = 0; i < words.length; i++) {
          if (words[i].length > 0) {
            words[i] =
              words[i][0].toUpperCase() + words[i].substring(1).toLowerCase();
          }
        }

        fullNameInput.value = words.join(" ");
      });
    </script>

    <script>
      const emailInput = document.getElementById("emailInput");

      // Prevent space while typing
      emailInput.addEventListener("keydown", function (e) {
        if (e.key === " ") {
          e.preventDefault();
        }
      });
      // Remove pasted spaces
      emailInput.addEventListener("input", function () {
        this.value = this.value.replace(/\s/g, "");
      });
    </script>

    <script>
      // Function to capitalize the first letter
      function capitalizeFirstLetter(field) {
        let value = field.value;
        if (value.length > 0) {
          field.value = value.charAt(0).toUpperCase() + value.slice(1);
        }
      }

      // Select the input and textarea
      const subjectInput = document.querySelector(
        'input[placeholder="Subject *"]',
      );
      const messageTextarea = document.querySelector(
        'textarea[placeholder="Message"]',
      );

      // Add event listeners
      subjectInput.addEventListener("input", () =>
        capitalizeFirstLetter(subjectInput),
      );
      messageTextarea.addEventListener("input", () =>
        capitalizeFirstLetter(messageTextarea),
      );
    </script>
    <!--====== Form Script End ======-->

    <!-- Slick Carousel JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>

    <!-- Splide JS (from second file) -->
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>

    <!-- Tawk.to live chat (same in both) -->
    <script type="text/javascript">
      var Tawk_API = Tawk_API || {},
        Tawk_LoadStart = new Date();
      (function () {
        var s1 = document.createElement("script"),
          s0 = document.getElementsByTagName("script")[0];
        s1.async = true;
        s1.src = "https://embed.tawk.to/641c7eca4247f20fefe79b8d/1gs7kuiep";
        s1.charset = "UTF-8";
        s1.setAttribute("crossorigin", "*");
        s0.parentNode.insertBefore(s1, s0);
      })();
    </script>

    <!-- Lightbox modal controls (from both files – identical) -->
    <script>
      function openModal() {
        document.getElementById("myModal").style.display = "block";
      }

      function closeModal() {
        document.getElementById("myModal").style.display = "none";
      }
      var slideIndex = 1;
      showSlides(slideIndex);

      function plusSlides(n) {
        showSlides((slideIndex += n));
      }

      function currentSlide(n) {
        showSlides((slideIndex = n));
      }

      function showSlides(n) {
        var i;
        var slides = document.getElementsByClassName("mySlides");
        var dots = document.getElementsByClassName("demo");
        var captionText = document.getElementById("caption");
        if (n > slides.length) {
          slideIndex = 1;
        }
        if (n < 1) {
          slideIndex = slides.length;
        }
        for (i = 0; i < slides.length; i++) {
          slides[i].style.display = "none";
        }
        for (i = 0; i < dots.length; i++) {
          dots[i].className = dots[i].className.replace(" active", "");
        }
        slides[slideIndex - 1].style.display = "block";
        if (dots.length > 0) dots[slideIndex - 1].className += " active";
        if (captionText) captionText.innerHTML = dots[slideIndex - 1].alt;
      }
    </script>

    <!-- Floating services arrow visibility (only in first file) -->
    <script>
      const button = document.querySelector(".move-to-services-btn");
      const targetSection = document.querySelector(".services-1");
      window.addEventListener("scroll", () => {
        if (!button || !targetSection) return;
        const targetRect = targetSection.getBoundingClientRect();
        if (Math.round(targetRect.top) >= Math.round(window.innerHeight - 25)) {
          button.classList.add("out-of-view");
        } else {
          button.classList.remove("out-of-view");
        }
      });
    </script>

    <!-- Slick initializations (only in first file)
 <script>
    $(document).ready(function(){
        $('.center').slick({
            centerMode: true,
            centerPadding: '140px',
            slidesToShow: 3,
            autoplay: true,
            speed: 12000,
            responsive: [
                { breakpoint: 768, settings: { arrows: false, centerMode: false, slidesToShow: 3 } },
                { breakpoint: 480,  settings: { arrows: false, centerMode: false, slidesToShow: 1 } },
                { breakpoint: 1620, settings: { arrows: true, centerMode: false, slidesToShow: 3 } }
            ]
        });

        $('.carousel-item').slick({
            centerMode: false,
            centerPadding: '100px',
            slidesToShow: 1,
            autoplay: true,
            speed: 17000,
            responsive: [
                { breakpoint: 768, settings: { arrows: true, centerPadding: '140px', slidesToShow: 1 } },
                { breakpoint: 480, settings: { arrows: false, centerPadding: '140px', slidesToShow: 1 } }
            ]
        });
    });
</script> -->

    <!-- Mouse follower balls (only in first file – decorative) -->
    <script>
      var balls = document.getElementsByClassName("ball");
      document.onmousemove = function () {
        var x = (event.clientX * 50) / window.innerWidth + "%";
        var y = (event.clientY * 50) / window.innerHeight + "%";
        for (var i = 0; i < balls.length; i++) {
          balls[i].style.left = x;
          balls[i].style.top = y;
          balls[i].style.transform = "translate(-" + x + ",-" + y + ")";
        }
      };
    </script>

    <!-- Splide initializations (only in second file) -->
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        new Splide("#splideBootstrap", {
          type: "loop",
          perPage: 6,
          perMove: 1,
          gap: "1rem",
          autoplay: true,
          breakpoints: {
            1200: {
              perPage: 3,
            },
            992: {
              perPage: 2,
            },
            576: {
              perPage: 1,
            },
          },
        }).mount();

        new Splide("#eco-app-int", {
          type: "loop",
          perPage: 6,
          perMove: 1,
          gap: "1rem",
          autoplay: true,
          breakpoints: {
            1200: {
              perPage: 3,
            },
            992: {
              perPage: 2,
            },
            576: {
              perPage: 1,
            },
          },
        }).mount();

        new Splide("#crm-int-api", {
          type: "loop",
          perPage: 6,
          perMove: 1,
          gap: "1rem",
          autoplay: true,
          breakpoints: {
            1200: {
              perPage: 3,
            },
            992: {
              perPage: 2,
            },
            576: {
              perPage: 1,
            },
          },
        }).mount();
      });
    </script>

    <!-- Cloudflare Insights (same in both) -->
    <script
      defer
      src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
      integrity="sha512ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
      data-cf-beacon='{"version":"2024.11.0","token":"6d8535fb69734b3e88c5489cda5522c1","r":1,"server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}'
      crossorigin="anonymous"
    ></script>
  </body>
</html>



@include('footer')