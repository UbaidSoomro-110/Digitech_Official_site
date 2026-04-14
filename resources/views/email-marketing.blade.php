@include('header')

<!-- banner start -->
<div class="wrapper">
    <div class="container-fluid ban-back">
        <div class="row R-back">
            <p class="pro-H">Email Marketing</p>
            <p class="pro-crumb">
                <a class="heading-tags" href="{{ route('home') }}">Home </a>
                <i class="fa-solid fa-angles-right" style="color: #66CCFF;"></i>
                <a class="heading-tags" href="{{ route('email-marketing') }}"> Email Marketing</a>
            </p>
        </div>
    </div>
    <!-- banner end -->

    <div class="wrapper">
        <div class="container mt-4 mb-4">
            <div class="row">
                <div class="col-sm-12 text-center p-3">
                    <h2>Email Marketing Services</h2>
                    <p>Our email marketing services help you connect with your customers effectively, driving engagement and conversions. We design, implement, and manage email campaigns that are personalized, targeted, and optimized for maximum ROI. With advanced automation and analytics, we ensure your messages reach the right audience at the right time.</p>
                </div>

                <div class="col-sm-5 text-center p-3 d-flex">
                    <img src="{{ asset('img/email-marketing1.png') }}" class="img-fluid m-auto" style="padding-top: 30px;">
                </div>
                <div class="col-sm-7 mt-4 p-3">
                    <h2>OUR EMAIL CAMPAIGN SERVICES</h2>
                    <p class="man-T">At Digitech Infra Private Limited, we provide comprehensive email marketing solutions including:</p>
                    <ul class="list-unstyled">
                        <li>
                            <h6>Email Campaign Design</h6>
                            <p>Create visually appealing and mobile-friendly email templates that capture attention and engage your audience.</p>
                        </li>
                        <li>
                            <h6>Email Automation</h6>
                            <p>Automate personalized email sequences for onboarding, promotions, and customer retention.</p>
                        </li>
                        <li>
                            <h6>Segmentation & Targeting</h6>
                            <p>Reach the right customers with tailored messages using advanced audience segmentation and behavior-based targeting.</p>
                        </li>
                        <li>
                            <h6>Analytics & Optimization</h6>
                            <p>Measure the performance of your email campaigns, optimize for higher open and click-through rates, and maximize ROI.</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="container mt-4 mb-4">
            <div class="row">
                <div class="col-sm-7 mt-4 p-3">
                    <h2>OUR EMAIL AUTOMATION SERVICES</h2>
                    <p class="man-Tps-2">We offer advanced automation tools to streamline your email marketing workflow. Our services include:</p>
                    <ul class="list-unstyled">
                        <li>
                            <h6>Drip Campaigns</h6>
                            <p>Engage leads over time with automated sequences that nurture relationships and drive conversions.</p>
                        </li>
                        <li>
                            <h6>Behavioral Triggers</h6>
                            <p>Send timely emails based on user actions, ensuring your communication is relevant and effective.</p>
                        </li>
                        <li>
                            <h6>Performance Optimization</h6>
                            <p>Analyze metrics and fine-tune automation to improve engagement, reduce unsubscribes, and increase ROI.</p>
                        </li>
                        <li>
                            <h6>Deliverability & Security</h6>
                            <p>Ensure your emails reach inboxes safely and securely, with robust measures to prevent spam and maintain sender reputation.</p>
                        </li>
                    </ul>
                </div>
                <div class="col-sm-5 text-center p-3 d-flex">
                    <img src="{{ asset('img/email-marketing2.png') }}" class="img-fluid m-auto" style="padding-top: 30px;">
                </div>
            </div>
        </div>
    </div>
</div>

@include('footer')