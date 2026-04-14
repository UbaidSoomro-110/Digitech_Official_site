@include('header')


<!-- banner start -->
<div class="wrapper">
  <div class="container-fluid ban-back">
    <div class="row R-back">
      <p class="pro-H">About</p>
      <p class="pro-crumb">
        <a class="heading-tags" href="/">Home </a>
        <i class="fa-solid fa-angles-right" style="color: #66ccff"></i
        ><a class="heading-tags" href=""> About </a>
      </p>
    </div>
  </div>

  <!-- banner end -->

  <!-- section one -->

  <div class="container with-set">
    <div class="row">
      <div class="col-md-6 col-sm-12">
        <h2 class="A-set">About us</h2>
        <h3 class="blckHSet">
          Empowering <span class="bluHSet"><br />Digitally</span>
        </h3>
        <p class="Para-set">
          Digitech Infra is a hi-tech company which empowers the organizations
          digitally while providing competitively priced digital solutions.
          Having headquarters in United States of America and a firm local
          presence in Pakistan, Digitech Infra has already crafted an impact as
          a trusted digital solution provider to many clients globally.
        </p>

        <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link active" data-bs-toggle="tab" data-bs-target="#impact"
            >Our Impact</a
            >
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#mission"
            >Our Mission</a
            >
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#vision"
            >Our Vision</a
            >
        </li>
        </ul>
        
        <div class="tab-content">
        <div class="tab-pane fade show active" id="impact">
            Digitech Infra Private Limited focuses to enable a striving business to
            uplift the company’s digital presence
        </div>
        <div class="tab-pane fade" id="mission">
            Provide secure tech services for reliable digital presence
        </div>
        <div class="tab-pane fade" id="vision">
            Transition to the Techworld of tomorrow
        </div>
        </div>
        
        
      </div>
      <div class="col-md-6 col-sm-12 pos-set text-center">
        <img
          src="https://digitechinfra.com/public/img/about-side.png"
          alt=""
          style="width: 470px; height: 429px"
        />
        <div class="row sm-banner">
          <div class="col-md-6">
            <h2 class="num-set">12</h2>
            <p class="T-set1">years of experiences</p>
          </div>
          <div class="col-md-6">
            <img
              src="https://digitechinfra.com/public/img/dots.png"
              alt=""
              class="img-fluid"
            />
          </div>
        </div>

        <div class="row extra-card">
          <div class="col-md-3">
            <img src="https://digitechinfra.com/public/img/Trophy.png" alt="" />
          </div>
          <div class="col-md-9">
            <h3 class="hh">Best Awarded Company</h3>
            <h3 class="pp">
              We adapt our delivery to the way your work, whether as an external
              provider.
            </h3>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- section one end -->

  <!-- Section two start -->
  <div class="container p-2">
    <div class="card p-5 Card1-set">
      <div class="row text-center">
        <div class="col-md-4 col-sm-4 col-12">
          <h2 class="Hhset">Dynamic</h2>
        </div>
        <div class="col-md-4 col-sm-4 col-12">
          <h2 class="Hhset">Determined</h2>
        </div>
        <div class="col-md-4 col-sm-4 col-12">
          <h2 class="Hhset">Disruptive</h2>
        </div>
        <div class="row text-center">
          <div class="col-md-12">
            <p class="det-text">
              Three words that best describe our approach and our team.
            </p>
          </div>
        </div>
        <div class="row text-center">
          <div class="col-md-3"></div>
          <div class="col-md-6">
            <a
              href="/public/img/Digitech-Infra-profile-2025.pdf"
              class="btn btn-primary b-back mb-3"
              download
              ><i class="fa-solid fa-file-pdf"></i> Download Profile
            </a>
            &nbsp;&nbsp;

            <button onclick="appDev()" class="btn btn-primary b-back mb-3">
              <img src="https://digitechinfra.com/public/img/book.png" alt="" />
              View App Deck
            </button>
          </div>

          <div id="appDIV" style="display: none" class="mt-3">
            <iframe
              allowfullscreen="allowfullscreen"
              scrolling="no"
              class="fp-iframe"
              style="border: 1px solid lightgray; width: 100%; height: 500px"
              src="https://heyzine.com/flip-book/7a5327eb4a.html"
            ></iframe>
            <!-- src="https://heyzine.com/flip-book/816584add0.html" -->
            <!-- src="https://heyzine.com/flip-book/6905b20b6d.html" -->
            <!-- src="https://heyzine.com/flip-book/231057dbc4.html" -->
          </div>
          <script>
            function appDev() {
              var x = document.getElementById("appDIV");
              if (x.style.display === "block") {
                x.style.display = "none";
              } else {
                x.style.display = "block";
              }
            }
          </script>

          <div class="col-md-3"></div>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- Section two start -->

<div class="container text-center p-4 mt-5">
  <h2 class="A-set">Team Members</h2>
  <h3 class="blckHSet">Passionate Personalities,<span class="bluHSet"><br>Versatile</span> Brains</h3>
</div>
<!-- cards -->

<div class="container">
  <div class="row">
    <div class="col-md-4 col-sm-12 col-xs-12 mb-5 test">
      <div class="card cc">
        <img
          src="https://digitechinfra.com/public/img/nauman.png"
          class="c-img-set"
          alt=""
          style="width: 100%"
        />
        <div class="overlay">
          <div class="text">
            Qazi is an IT professional having 30 year experience and has served
            on top positions in renowned government organization, MNCs and
            successful startups. He has exposure of serving fortune 50 companies
            as well as global based customers. He has dealt with main global
            payment gateways being Charge back Specialist and Scam Detection
            Expert.
            <div class="col-bod mt-3">
              <a href="https://www.linkedin.com/in/qazinm">
                <img src="https://digitechinfra.com/public/img/l.png" alt="" />
              </a>
            </div>
          </div>
        </div>
        <div class="container c-info-set">
          <h4 class="c-heading" style="font-size: 27px !important">
            QAZI NAUMAN MUJAHID
          </h4>
          <p class="c-sub-h">Chief Executive Officer</p>
        </div>
      </div>
    </div>

    <div class="col-md-4 col-sm-12 col-xs-12 mb-5 test">
      <div class="card cc">
        <img
          src="https://digitechinfra.com/public/img/mujahid.png"
          class="c-img-set"
          alt=""
          style="width: 100%"
        />
        <div class="overlay">
          <div class="text">
            Rizwan Mujahid is an innovation marketing manager with 30+ years of
            experience in devising, optimizing, and executing full-spectrum
            marketing strategies combined with extensive expertise in handling
            clients and teams simultaneously. His promotional and advertising
            campaigns have been game-changing for companies and clients both
            locally and internationally.
            <div class="col-bod mt-3">
              <a href="#">
                <img
                  src="https://digitechinfra.com/public/img/l.png"
                  alt="icon"
                />
              </a>
            </div>
          </div>
        </div>
        <div class="container c-info-set">
          <h4 class="c-heading">RIZWAN MUJAHID</h4>
          <p class="c-sub-h">Director Marketing (US)</p>
        </div>
      </div>
    </div>

    <div class="col-md-4 col-sm-12 col-xs-12 mb-5 test">
      <div class="card cc">
        <img
          src="https://digitechinfra.com/public/img/mrs.mujahid.png"
          class="c-img-set"
          alt=""
          style="width: 100%"
        />
        <div class="overlay">
          <div class="text">
            Erum is a self-motivated and energetic Delivery Manager with a
            decade-long experience in project management and different aspects
            of business-as-usual IT service delivery for local and international
            clients. She is responsible for client objectives, activities &
            developments, and virtual operations.
            <div class="col-bod mt-3">
              <a href="#">
                <img
                  src="https://digitechinfra.com/public/img/l.png"
                  alt="icon"
                />
              </a>
            </div>
          </div>
        </div>
        <div class="container c-info-set">
          <h4 class="c-heading">ERUM RIZWAN</h4>
          <p class="c-sub-h">Delivery Manager (US)</p>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-4 col-sm-12 col-xs-12 mb-5 test">
      <div class="card cc">
        <img
          src="https://digitechinfra.com/public/img/Imran.png"
          class="c-img-set"
          alt=""
          style="width: 100%"
        />
        <div class="overlay">
          <div class="text">
            Imran is working in technology field since the last 30 years. From
            analyzing and diagnosing to design and implementation he has a
            diverse portfolio of implementing successful technology solutions.
            His creative problem solving skills and analytical mind benefitted
            many businesses. He is an advocate of SDGs and loves to implement
            environment friendly solutions.
            <div class="col-bod mt-3">
              <a href="#">
                <img
                  src="https://digitechinfra.com/public/img/l.png"
                  alt="icon"
                />
              </a>
            </div>
          </div>
        </div>
        <div class="container c-info-set">
          <h4 class="c-heading">IMRAN AHMED</h4>
          <p class="c-sub-h">Head of Operations (UAE)</p>
        </div>
      </div>
    </div>

    <div class="col-md-4 col-sm-12 col-xs-12 mb-5 test">
      <div class="card cc overflow-hidden">
        <img
          src="https://digitechinfra.com/public/img/amna.png"
          class="c-img-set"
          alt=""
          style="width: 100%"
        />
        <div class="overlay">
          <div class="text">
            Amna Shariq is an accomplished professional serving as the Head of
            Enterprise Solutions. With over a decade of expertise, she excels in
            leading transformative projects, implementing scalable technologies,
            and fostering collaboration. Her strategic approach and dedication
            to innovation drive impactful solutions that empower businesses to
            thrive.
            <div class="col-bod mt-3">
              <a
                href="https://www.linkedin.com/in/amna-shariq-siddiqui-25aba0331/"
              >
                <img
                  src="https://digitechinfra.com/public/img/l.png"
                  alt="icon"
                />
              </a>
            </div>
          </div>
        </div>
        <div class="container c-info-set">
          <h4 class="c-heading">AMNA SHARIQ SIDDIQUE</h4>
          <p class="c-sub-h">Head of Enterprise Solutions</p>
        </div>
      </div>
    </div>

    <div class="col-md-4 col-sm-12 col-xs-12 mb-5 test">
      <div class="card cc">
        <img
          src="https://digitechinfra.com/public/img/yousha-abbas.jpeg"
          class="c-img-set"
          alt=""
          style="width: 100%"
        />
        <div class="overlay">
          <div class="text">
            Syed Yousha Abbas is a results-driven Operations & Project Manager
            with 5+ years of experience in software development, digital
            transformation, and entrepreneurship. He has founded ventures
            including Pakistan's first mobile online pharmacy, and as a Global
            AI Summit 2024 honoree and Shark Tank Pakistan participant, he
            brings a proven track record of turning ideas into scalable
            solutions.
            <div class="col-bod mt-3">
              <a
                href="https://www.linkedin.com/in/syed-yousha-abbas-920459145/"
              >
                <img
                  src="https://digitechinfra.com/public/img/l.png"
                  alt="icon"
                />
              </a>
            </div>
          </div>
        </div>
        <div class="container c-info-set">
          <h4 class="c-heading">SYED YOUSHA ABBAS</h4>
          <p class="c-sub-h">Project Manager</p>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-4 col-sm-12 col-xs-12 m-auto mb-5 test">
      <div class="card cc">
        <img
          src="https://digitechinfra.com/public/img/musab1.png"
          class="c-img-set"
          alt=""
          style="width: 100%"
        />
        <div class="overlay">
          <div class="text">
          Syed M. Musab is a skilled Software Engineer with over four years of experience, known for leading innovative projects like the world’s first virtual hospital. He excels in team leadership, client collaboration, and building efficient, user-focused applications. His work has earned international recognition and multiple awards. Musab is passionate about clean code and enhancing user experiences.
            <div class="col-bod mt-3">
              <a href="https://www.linkedin.com/in/syed-musab/">
                <img
                  src="https://digitechinfra.com/public/img/l.png"
                  alt="icon"
                />
              </a>
            </div>
          </div>
        </div>
        <div class="container c-info-set">
          <h4 class="c-heading">SYED M. MUSAB</h4>
          <p class="c-sub-h">Head of Mobile Development</p>
        </div>
      </div>
    </div>

    <!-- end -->

    <div class="col-md-4 col-sm-12 col-xs-12 m-auto mb-5 test">
      <div class="card cc">
        <img
          src="https://digitechinfra.com/public/img/rabees-11.png"
          class="c-img-set"
          alt=""
          style="width: 100%; filter: invert(0)"
        />
        <div class="overlay">
          <div class="text">
            Rabees Waheed, as Head of Development, is a seasoned professional
            with a proven track record in managing and advancing software
            projects. Skilled in backend and frontend technologies like PHP,
            Laravel, and React, he excels in driving technical excellence and
            innovation. His expertise in modern development practices and system
            optimization ensures the successful delivery of impactful projects.
            <div class="col-bod mt-3">
              <a href="https://www.linkedin.com/in/rabees-waheed-426b191a4/">
                <img
                  src="https://digitechinfra.com/public/img/l.png"
                  alt="icon"
                />
              </a>
            </div>
          </div>
        </div>
        <div class="container c-info-set">
          <h4 class="c-heading">RABEES WAHEED</h4>
          <p class="c-sub-h">Head of Software Development</p>
        </div>
      </div>
    </div>
  </div>
</div>




<!-- cards -->



<!-- section three start -->

<div class="container pt-5 pb-5">
  <img
    src="https://digitechinfra.com/public/img/percent_back.png"
    alt=""
    class="img-fluid"
  />
</div>

<!-- section three end -->




@include('footer')