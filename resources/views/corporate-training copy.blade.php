@include('header')

<!-- Updated favicon in comments to local asset helper -->
<link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">

<section>
  <div class="container-fluid">
    <div class="corporate_bg"></div>
  </div>
</section>

<section>
  <div class="container-fluid">
    <div class="container">
      <div class="text-center">
        <h2 class="m-auto lh-sm heading" style="color: #2b3690">
          Corporate training
        </h2>
        <p class="m-auto lh-sm w-75 para py-3">Upcoming Programs</p>
      </div>
    </div>
  </div>
</section>

<section >
  <div class="container-fluid pb-5">
    <div class="container">
      <div class="row pb-5">
        <!-- Program Cards -->
        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 my-3 aling-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/art_of_tech.jpg') }}" alt="Art of Teaching" class="img-fluid icon-img shadow" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">Art of Teaching</h2>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 pb-md-5 pb-lg-4 my-3 aling-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/artificial-intelligence.png') }}" alt="AI" class="img-fluid" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">Artificial Intelligence</h2>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 my-3 alingment-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/communication_skills.jpg') }}" alt="Communication" class="img-fluid" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">Communication Skills</h2>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 my-3 alingment-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/entrepreneurship.png') }}" alt="Entrepreneurship" class="img-fluid" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">Entrepreneurship</h2>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 pb-md-5 pb-lg-4 my-3 aling-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/soft-skills.png') }}" alt="Soft Skills" class="img-fluid" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">Soft Skills</h2>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 pb-md-5 pb-lg-4 my-3 aling-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/office-orr.avif') }}" alt="Office Orientation" class="img-fluid" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">Office Orientation</h2>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 pb-md-5 pb-lg-4 my-3 aling-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/faculty_motivation.webp') }}" alt="Motivation" class="img-fluid" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">Faculty Motivation</h2>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 pb-md-5 pb-lg-4 my-3 aling-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/ai_effect_human.png') }}" alt="AI Human" class="img-fluid" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">AI & Human Capital</h2>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 my-3 alingment-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/interr-pro.png') }}" alt="IPR" class="img-fluid" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">Intellectual Property</h2>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 pb-md-5 pb-lg-4 my-3 aling-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/master-the-art.png') }}" alt="Persuasion" class="img-fluid" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">Art of Persuasion</h2>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 my-3 alingment-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/mobile-app-trend.jpg') }}" alt="Mobile Trends" class="img-fluid" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">App Trends</h2>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 my-3 alingment-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/office-orr.png') }}" alt="Product Dev" class="img-fluid" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">Product Development</h2>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 pb-md-5 pb-lg-4 my-3 aling-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/ecomm.png') }}" alt="Networking" class="img-fluid" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">Professional Networking</h2>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 my-3 alingment-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/businessstart_upchallenges.jpeg') }}" alt="Startup" class="img-fluid" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">Startup Challenges</h2>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 pb-md-5 pb-lg-4 my-3 aling-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/career_counsell.webp') }}" alt="Career" class="img-fluid" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">Career & CV</h2>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 pb-md-5 pb-lg-4 my-3 aling-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/emerging_tech.png') }}" alt="Emerging Tech" class="img-fluid" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">Emerging Tech</h2>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 my-3 alingment-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/web-app.png') }}" alt="Security" class="img-fluid" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">Internet Security</h2>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 my-3 alingment-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/how-art-int.jpeg') }}" alt="AI Health" class="img-fluid" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">AI in Healthcare</h2>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 my-3 aling-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/ai_tools_workshop.jpg') }}" alt="AI Tools" class="img-fluid" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">AI Tools Workshop</h2>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 col-12">
          <div class="rounded bg-white px-3 py-4 my-3 alingment-div icon-img shadow small-div my-card">
            <img src="{{ asset('img/what_great_teacher_to_do_icon.jpg') }}" alt="Teachers" class="img-fluid" />
            <div>
              <h2 class="m-auto lh-base fw-bold sub-head">Great Teachers</h2>
            </div>
          </div>
        </div>
      </div>

      <div class="text-center mt-4">
        <button id="showMoreBtn" class="rounded-0 fs-6 fw-bold px-4 py-2 apply-btnnnn">
          Show More
        </button>
      </div>
    </div>
  </div>
</section>

<!-- AI Section with Local Asset helpers -->
<section  class="py-4">
  <div class="container py-5 my-5">
    <div class="row m-auto">
      <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto order-1">
        <div class="alingment-div topmargin-div">
          <h2 class="m-auto lh-sm heading pb-3" style="color: #2b3690">Use of AI in Corporate Culture</h2>
          <h2 class="m-auto lh-base fw-bold py-3 sub-heading">Leverage AI to boost productivity.</h2>
          <p class="m-auto lh-base para mb-4">Artificial Intelligence is transforming modern corporate culture by improving efficiency,
                        automating repetitive tasks, and supporting smarter decision-making. Businesses are now
                        using AI-powered tools for data analysis, customer support, workflow automation, and
                        employee productivity tracking. By integrating AI into daily operations, organizations
                        can reduce manual workload, enhance collaboration, and allow employees to focus on more
                        strategic and creative tasks. AI also helps companies analyze large amounts of data to
                        identify trends, predict business outcomes, and improve overall performance. As companies
                        continue to adopt intelligent technologies, AI is becoming a key driver of innovation,
                        operational excellence, and sustainable business growth in the corporate environment.
                    </p>
                    <p class="m-auto lh-base para mb-4">
                        Beyond operational efficiency, AI is reshaping corporate learning and development by
                        providing personalized training programs, skill assessments, and career path recommendations.
                        It also aids in improving employee engagement through intelligent feedback systems and
                        performance analytics. Additionally, organizations are leveraging AI to enhance customer
                        experiences, streamline supply chains, and optimize financial operations.
                    </p>
                    <p class="m-auto lh-base para mb-4">
                        However, the adoption of AI requires careful consideration of ethical and privacy concerns,
                        ensuring transparent algorithms and responsible data usage. Companies must also invest in
                        upskilling their workforce to work alongside AI, fostering a culture that balances human
                        creativity with machine intelligence. Looking ahead, AI is expected to further revolutionize
                        decision-making processes, enable predictive strategies, and create entirely new business
                        models, making it an indispensable element of modern corporate strategy.
                    </p>
                </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto order-prop1">
                <div class="row g-3">
                    <div class="col-6 col-md-4 col-lg-12">
                        <a href="{{ asset('img1/ai-training1.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/ai-training1.jpg') }}"
                                class="img-fluid rounded shadow-sm rounded-0" alt="" />
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ asset('img1/ai-training5.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/ai-training5.jpg') }}"
                                class="img-fluid rounded shadow-sm rounded-0" alt="" />
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ asset('img1/ai-training3.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/ai-training3.jpg') }}"
                                class="img-fluid rounded shadow-sm rounded-0" alt="" />
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ asset('img1/ai-training8.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/ai-training8.jpg') }}"
                                class="img-fluid rounded h-100 shadow-sm rounded-0" alt="" />
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ asset('img1/ai-training6.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/ai-training6.jpg') }}"
                                class="img-fluid rounded shadow-sm rounded-0" alt="" />
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Engagement Section -->
<section style="background-color: #f3f9ff" class="py-4">
    <div class="container py-5 my-5">
        <div class="row m-auto">
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto">
                <div class="row g-3">
                    <div class="col-6 col-md-4 col-lg-12">
                        <a href="{{ asset('img1/power1.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/power1.jpg') }}" class="img-fluid rounded shadow-sm rounded-0"
                                alt="" />
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ asset('img1/power2.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/power2.jpg') }}" class="img-fluid rounded shadow-sm rounded-0"
                                alt="" />
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ asset('img1/power3.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/power3.jpg') }}" class="img-fluid rounded shadow-sm rounded-0"
                                alt="" />
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ asset('img1/power4.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/power4.jpg') }}"
                                class="img-fluid rounded shadow-sm h-100 rounded-0" alt="" />
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ asset('img1/power1.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/power1.jpg') }}" class="img-fluid rounded shadow-sm rounded-0"
                                alt="" />
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto order-prop2">
                <div class="alingment-div topmargin-div">
                    <h2 class="m-auto lh-sm heading pb-3" style="color: #2b3690">Empowering Teams</h2>
                    <h2 class="m-auto lh-base fw-bold py-3 sub-heading">Engagement & Recognition</h2>
                    <p class="m-auto lh-base para mb-4">
                        Momentum and culture drive excellence. Empowering teams involves creating an environment
                        where employees feel valued, motivated, and supported in achieving their goals. Organizations
                        that prioritize engagement foster collaboration, innovation, and a sense of ownership among
                        team members. Recognition programs, whether through awards, peer-to-peer acknowledgment, or
                        performance bonuses, not only boost morale but also reinforce positive behaviors and
                        productivity.
                    </p>
                    <p class="m-auto lh-base para mb-4">
                        Beyond formal recognition, effective communication, transparent leadership, and opportunities
                        for professional growth are key to building strong, high-performing teams. By encouraging
                        continuous learning, cross-functional collaboration, and active participation in
                        decision-making,
                        companies can unlock the full potential of their workforce. Teams that feel empowered are
                        more likely to take initiative, innovate, and contribute to the long-term success of the
                        organization.
                    </p>
                    <p class="m-auto lh-base para mb-4">
                        Modern organizations also leverage technology and AI tools to track performance, provide
                        personalized feedback, and design engagement strategies tailored to individual strengths
                        and preferences. By combining human-centric management practices with intelligent tools,
                        businesses can cultivate a culture of recognition, accountability, and shared success,
                        resulting in higher retention, satisfaction, and overall organizational performance.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Human Capital Section -->
<section class="py-4">
    <div class="container py-5 my-5">
        <div class="row m-auto">
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto order-prop1">
                <div class="row g-3">
                    <div class="col-6 col-md-4 col-lg-12">
                        <a href="{{ asset('img1/ai-related1.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/ai-related1.jpg') }}" class="img-fluid rounded shadow-sm rounded-0"
                                alt="" />
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ asset('img1/ai-related2.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/ai-related2.jpg') }}" class="img-fluid rounded shadow-sm rounded-0"
                                alt="" />
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ asset('img1/guest_of_honor3.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/guest_of_honor3.jpg') }}"
                                class="img-fluid rounded shadow-sm rounded-0" alt="" />
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ asset('img1/ai-related1.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/sample2.jpg') }}" class="img-fluid rounded shadow-sm rounded-0"
                                alt="" />
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ asset('img1/ai-related1.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/sample1.jpg') }}" class="img-fluid rounded shadow-sm rounded-0"
                                alt="" />
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto order-1">
                <div class="alingment-div topmargin-div">
                    <h2 class="m-auto lh-sm heading pb-3" style="color: #2b3690">Human Capital in the Age of AI</h2>
                    <h2 class="m-auto lh-base fw-bold py-3 sub-heading">Preparing for the Future of Work</h2>
                    <p class="m-auto lh-base para mb-4">
                        Shaping the talent landscape with AI insights is essential for organizations to remain
                        competitive in the rapidly evolving business environment. AI is not only transforming
                        processes but also redefining the skills and capabilities required of the modern workforce.
                        Companies must identify key competencies, reskill existing employees, and attract talent
                        that can thrive alongside intelligent systems.
                    </p>
                    <p class="m-auto lh-base para mb-4">
                        Human capital management in the age of AI involves integrating data-driven insights
                        into workforce planning, recruitment, and performance management. Predictive analytics
                        can help leaders forecast talent needs, optimize team structures, and make informed
                        decisions about training and career development programs. AI tools can also automate
                        repetitive HR tasks, allowing professionals to focus on strategic initiatives and
                        employee engagement.
                    </p>
                    <p class="m-auto lh-base para mb-4">
                        Preparing employees for the future of work requires fostering a culture of continuous
                        learning, adaptability, and digital literacy. Organizations must emphasize collaboration
                        between humans and AI, where machines handle routine data-intensive tasks and humans
                        apply critical thinking, creativity, and emotional intelligence. By balancing technological
                        advancement with human-centered development, companies can ensure sustainable growth and
                        employee satisfaction.
                    </p>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- IPR Section -->
<section style="background-color: #f3f9ff" class="py-4" >
    <div class="container py-5 my-5">
        <div class="row m-auto">
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto">
                <div class="row g-3">
                    <div class="col-6 col-md-4 col-lg-12">
                        <a href="{{ asset('img1/Historic1.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/Historic1.jpg') }}" class="img-fluid rounded shadow-sm rounded-0"
                                alt="" />
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ asset('img1/Historic2.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/Historic2.jpg') }}" class="img-fluid rounded shadow-sm rounded-0"
                                alt="" />
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ asset('img1/Historic3.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/Historic3.jpg') }}" class="img-fluid rounded shadow-sm rounded-0"
                                alt="" />
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ asset('img1/Historic4.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/Historic4.jpg') }}" class="img-fluid rounded shadow-sm rounded-0"
                                alt="" />
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ asset('img1/Historic1.jpg') }}" data-lightbox="eventGallery">
                            <img src="{{ asset('img1/Historic1.jpg') }}" class="img-fluid rounded shadow-sm rounded-0"
                                alt="" />
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-6 col-12 px-4 m-auto order-prop2">
                <div class="alingment-div topmargin-div">
                    <h2 class="m-auto lh-sm heading pb-3" style="color: #2b3690">Intellectual Property Rights</h2>
                    <h2 class="m-auto lh-base fw-bold py-3 sub-heading">Protecting Innovation</h2>
                    <p class="m-auto lh-base para mb-4">
                        Empowering professionals to lead in a knowledge-driven economy requires robust protection
                        of intellectual property (IP). Intellectual property rights safeguard innovations,
                        creative works, trademarks, patents, and trade secrets, ensuring that organizations can
                        maintain a competitive advantage while incentivizing continued innovation.
                    </p>
                    <p class="m-auto lh-base para mb-4">
                        Companies must implement comprehensive IP strategies that include identifying and
                        documenting proprietary assets, filing patents, securing trademarks, and enforcing
                        copyrights. By protecting intellectual property, organizations prevent unauthorized use
                        or replication of their innovations, safeguard revenue streams, and build brand equity.
                    </p>
                    <p class="m-auto lh-base para mb-4">
                        In the era of AI and digital transformation, IP management becomes even more critical.
                        Businesses must address AI-generated inventions, algorithmic ownership, and data rights
                        while balancing innovation with ethical considerations and compliance with evolving
                        legal frameworks. Training employees on IP awareness and incorporating legal safeguards
                        into product development cycles are key to minimizing risk and maximizing strategic value.
                    </p>

                </div>
            </div>
        </div>
    </div>
</section>
<!-- Section two start -->

<!-- Video Slider Section Start-->
<!-- <section>
    <div class="container py-5 my-4">
        <div class="text-center">
            <h2 class="m-auto lh-sm heading" style="color: #2b3690">Videos</h2>
            <div class="video-slider-container mt-4">
                <div class="center">
                    <div class="mx-3 px-3">
                        <a href="{{ asset('img1/video-5.mp4') }}" class="glightbox" data-type="video">
                            <img src="{{ asset('img1/video-5.jpg') }}" class="w-100 testimoniyal-thumbnail"
                                alt="Video Thumbnail" />
                        </a>
                        <p class="text-start mt-2">Representing P@SHA on Aaj News highlighting Pakistan's IT momentum.
                        </p>
                    </div>

                    <div class="mx-3 px-3">
                        <a href="{{ asset('img1/video-6.mp4') }}" class="glightbox" data-type="video">
                            <img src="{{ asset('img1/video-6.jpg') }}" class="w-100 testimoniyal-thumbnail"
                                alt="Video Thumbnail" />
                        </a>
                        <p class="text-start mt-2">Raising awareness on online scams on Suno News HD.</p>
                    </div>

                    <div class="mx-3 px-3">
                        <a href="{{ asset('img1/video7.mp4') }}" class="glightbox" data-type="video">
                            <img src="{{ asset('img1/video7.jpg') }}" class="w-100 testimoniyal-thumbnail"
                                alt="Video Thumbnail" />
                        </a>
                        <p class="text-start mt-2">Key cybersecurity insights on digital vigilance.</p>
                    </div>

                    <div class="mx-3 px-3">
                        <a href="{{ asset('img1/vid-2.mp4') }}" class="glightbox" data-type="video">
                            <img src="{{ asset('img1/vid2-thumb.jpg') }}" class="w-100 testimoniyal-thumbnail"
                                alt="Video Thumbnail" />
                        </a>
                        <p class="text-start mt-2">Expert insights on digital threats on K21 News.</p>
                    </div>

                    <div class="mx-3 px-3">
                        <a href="{{ asset('img1/vid1.mp4') }}" class="glightbox" data-type="video">
                            <img src="{{ asset('img1/vid1.jpg') }}" class="w-100 testimoniyal-thumbnail"
                                alt="Video Thumbnail" />
                        </a>
                        <p class="text-start mt-2">Challenges for Pakistani freelancers and AI tool benefits.</p>
                    </div>

                    <div class="mx-3 px-3">
                        <a href="{{ asset('img1/vid_4.mp4') }}" class="glightbox" data-type="video">
                            <img src="{{ asset('img1/vid-4.jpg') }}" class="w-100 testimoniyal-thumbnail"
                                alt="Video Thumbnail" />
                        </a>
                        <p class="text-start mt-2">Online fraud and safety tips live on K21 News.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->
<!-- Video Slider Section End-->




<!-- bootstrap script  -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    document
      .querySelectorAll(".dropdown-toggle")
      .forEach(function (dropdown) {
        dropdown.addEventListener("click", function (e) {
          e.preventDefault();
          let menu = this.nextElementSibling;
          menu.classList.toggle("show");
        });
      });

    // Close dropdown if clicked outside
    window.addEventListener("click", function (e) {
      document.querySelectorAll(".dropdown-menu").forEach(function (menu) {
        if (!menu.parentElement.contains(e.target)) {
          menu.classList.remove("show");
        }
      });
    });
  });
</script>

<!--Start of Tawk.to Script-->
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
    showSlides((slideIndex += n));
  }

  // Thumbnail image controls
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
    dots[slideIndex - 1].className += " active";
    captionText.innerHTML = dots[slideIndex - 1].alt;
  }
</script>
<!-- External Scripts (Standard CDNs) -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>

<!-- Logic Scripts -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    // GLightbox
    const videoLightbox = GLightbox({
      selector: '.glightbox',
      touchNavigation: true,
      loop: true,
      autoplayVideos: true,
    });

    // Show More Cards Logic
    const cards = document.querySelectorAll(".my-card");
    const showMoreBtn = document.getElementById("showMoreBtn");
    const showLimit = 8;

    cards.forEach((card, index) => {
      if (index >= showLimit && card.parentElement) {
        card.parentElement.style.display = 'none';
      }
    });

    if (showMoreBtn) {
      if (cards.length <= showLimit) showMoreBtn.style.display = 'none';
      showMoreBtn.addEventListener("click", function () {
        cards.forEach((card) => {
          if (card.parentElement) card.parentElement.style.display = '';
        });
        this.style.display = "none";
      });
    }
  });

  // Slick Slider Logic
  $(document).ready(function () {
    $('.center').slick({
      dots: true,
      infinite: true,
      speed: 500,
      slidesToShow: 3,
      slidesToScroll: 1,
      autoplay: true,
      autoplaySpeed: 3000,
      centerMode: true,
      centerPadding: '60px',
      responsive: [{
        breakpoint: 1024,
        settings: {
          slidesToShow: 2,
          centerPadding: '40px'
        }
      },
      {
        breakpoint: 768,
        settings: {
          slidesToShow: 1,
          centerMode: false
        }
      }
      ]
    });
  });
</script>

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


<!--lightbox script end-->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"
  integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>

<!--comment by ahmed-->
<!-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"
      integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous">
    </script> -->

<!-- Comment Due to nav-bar toggle issue (28/Aug/2025) -->
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>
<script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
  integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
  data-cf-beacon='{"version":"2024.11.0","token":"6d8535fb69734b3e88c5489cda5522c1","r":1,"server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}'
  crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
@include('footer')
