<style>
    /* =========================================================================
       VOICES OF OUR LEARNERS - ISOLATED (vl- Prefix)
       ========================================================================= */
    .vl-section {
        padding: 120px 0;
        background-color: #fff;
        overflow: hidden;
        position: relative;
    }

    .vl-header {
        margin-bottom: 40px;
    }

    .vl-header h2 {
        color: #114a9e;
        font-weight: 700;
        font-size: 26px;
        margin-bottom: 8px;
    }

    .vl-header p {
        color: #1a1a1a;
        font-weight: 700;
        font-size: 22px;
        margin-bottom: 12px;
    }

    .vl-instruction {
        color: #bfbfbf;
        font-size: 14px;
        font-weight: 400;
    }

    .vl-divider-wrap {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .vl-divider-line {
        flex-grow: 1;
        height: 1px;
        background-color: #e5e5e5;
    }

    .vl-counter {
        font-size: 24px;
        font-weight: 700;
        color: #333;
    }

    .vl-counter span {
        color: #bfbfbf;
        font-size: 16px;
        font-weight: 400;
    }

    .vl-viewport {
        position: relative;
        height: 600px;
        /* Slightly taller to fit nav */
        display: flex;
        align-items: center;
        justify-content: center;
        -webkit-mask-image: linear-gradient(to bottom, transparent 0%, black 15%, black 90%, transparent 100%);
        mask-image: linear-gradient(to bottom, transparent 0%, black 15%, black 90%, transparent 100%);
    }

    .vl-viewport::before {
        content: "";
        position: absolute;
        inset: 0;

        background: url("{{ asset('img/testimonial_layer.png') }}") no-repeat center;
        background-size: cover;

        z-index: 1;
    }

    /* New Wrapper for Card and Nav together */
    .vl-main-content-box {
        display: flex;
        flex-direction: column;
        align-items: center;
        z-index: 20;
    }

    .vl-orbit {
        position: absolute;
        border: 2px dashed #dad9e2;
        border-radius: 50%;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1;
    }

    .vl-orbit-1 {
        width: 650px;
        height: 650px;
    }

    .vl-orbit-2 {
        width: 850px;
        height: 850px;
    }

    .vl-orbit-3 {
        width: 1050px;
        height: 1050px;
    }

    .vl-avatar {
        position: absolute;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        border: 2px solid #fff;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        z-index: 5;
        object-fit: cover;
        cursor: pointer;
        transition: transform 0.3s ease;
    }

    /* FIX: Active Orbit Icon Style */
    .active-av {
        border: 3px solid #114a9e !important;
        transform: scale(1.1);
        box-shadow: 0 0 20px rgba(17, 74, 158, 0.5) !important;
        z-index: 10 !important;
    }


    .vl-avatar:hover:not(.active-av) {
        transform: scale(1.15);
        border-color: #ced4da;
    }

    .vl-av-1 {
        top: 15%;
        left: 14%;
    }

    .vl-av-2 {
        top: 44%;
        left: 1%;
    }

    .vl-av-3 {
        bottom: 31%;
        left: 20%;
    }

    .vl-av-4 {
        top: 30%;
        right: 20%;
    }

    .vl-av-5 {
        bottom: 38%;
        right: 10%;
    }

    .vl-av-6 {
        top: 20%;
        right: 3%;
    }

    .vl-card {
        width: 420px;
        background: radial-gradient(circle at top right, #0d59bb, #003a88);
        border-radius: 25px;
        padding: 45px;
        color: #fff;
        box-shadow: 0 20px 40px rgba(0, 58, 136, 0.25);
        /* Softer shadow */
        overflow: hidden;
    }

    .vl-card::after {
        content: "";
        position: absolute;
        top: -50px;
        right: -50px;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.05) 0%, transparent 70%);
        border: 20px solid rgba(255, 255, 255, 0.03);
    }

    .vl-profile {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 30px;
    }

    .vl-profile img {
        width: 65px;
        height: 65px;
        border-radius: 50%;
        border: 2px solid rgba(255, 255, 255, 0.2);
    }

    .vl-info h4 {
        font-size: 19px;
        font-weight: 700;
        margin: 0;
        letter-spacing: 0.5px;
    }

    .vl-info p {
        font-size: 14px;
        opacity: 0.7;
        margin: 0;
    }

    .vl-quote {
        font-size: 14px;
        line-height: 1.65;
        opacity: 0.85;
        margin-bottom: 30px;
    }

    .vl-stars {
        color: #ffa500;
        font-size: 18px;
        letter-spacing: 2px;
    }

    .vl-stars .vl-star-off {
        color: rgba(255, 255, 255, 0.25);
    }

    .review-form-section {
        padding: 60px 0;
        background: #f8f9fa;
    }

    .form-card {
        background: #fff;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    .star-rating {
        direction: rtl;
        display: inline-block;
        padding: 20px 0;
    }

    .star-rating input {
        display: none;
    }

    .star-rating label {
        color: #bbb;
        font-size: 30px;
        padding: 0;
        cursor: pointer;
        transition: all 0.3s ease-in-out;
    }

    .star-rating label:hover,
    .star-rating label:hover~label,
    .star-rating input:checked~label {
        color: #ffa500;
    }

    /* --- NAV CONTAINER POSITIONED INTERNALLY --- */
    .vl-nav-container {
        margin-top: 30px;
        transform: translateX(-90px);
        /* Adjust this value to move it more or less to the left */
        /* Natural gap below card */
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        z-index: 30;
        /* 20 se badha diya */
        position: relative;
        /* ensure z-index works */
    }

    .vl-nav-btn {
        width: 32px;
        height: 32px;
        border: 3px solid #acafb1;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #acafb1;
        text-decoration: none;
        z-index: 30;
    }

    /* Navigation button hover to match active color */
    .vl-nav-btn:hover {
        border-color: #114a9e;
        color: #114a9e;
    }

    /* .vl-active-btn {
        border-color: #114a9e;
        color: #114a9e;
    } */

    .vl-dots {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .vl-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background-color: #e9ecef;
    }

    .vl-dot-active {
        width: 38px;
        height: 7px;
        background-color: #114a9e;
        border-radius: 10px;
    }

    /* --- RESPONSIVE QUERIES --- */

    @media (min-width: 1440px) {

        .vl-viewport {
            height: 600px;
            /* Reduced from 600px */
        }

        .vl-avatar {
            width: 57px;
            height: 57px;
        }

        .vl-orbit-3 {
            width: 1170px;
            height: 1170px;
        }

        .vl-orbit-2 {
            width: 910px;
            height: 910px;
        }

        .vl-orbit-1 {
            width: 680px;
            height: 680px;
        }

        .vl-av-1 {
            top: 18%;
            left: 15%;
        }

        .vl-av-2 {
            top: 44%;
            left: 3%;
        }

        .vl-av-3 {
            bottom: 31%;
            left: 23%;
        }

        .vl-av-4 {
            top: 28%;
            right: 23%;
        }

        .vl-av-5 {
            bottom: 42%;
            right: 13%;
        }

        .vl-av-6 {
            top: 20%;
            right: 5%;
        }

    }

    @media (max-width: 1200px) {

        .vl-viewport {
            height: 550px;
            /* Reduced from 600px */
        }

        .vl-avatar {
            width: 50px;
            height: 50px;
        }

        .vl-orbit-3 {
            width: 900px;
            height: 900px;
        }

        .vl-orbit-2 {
            width: 700px;
            height: 700px;
        }

        .vl-orbit-1 {
            width: 500px;
            height: 500px;
        }

        .vl-av-1 {
            top: 18%;
            left: 14%;
        }

        .vl-av-2 {
            top: 44%;
            left: 0%;
        }

        .vl-av-3 {
            bottom: 31%;
            left: 23%;
        }

        .vl-av-4 {
            top: 28%;
            right: 23%;
        }

        .vl-av-5 {
            bottom: 42%;
            right: 10%;
        }

        .vl-av-6 {
            top: 20%;
            right: 2%;
        }

    }

    @media (max-width: 992px) {

        .vl-viewport {
            height: 600px;
        }

        .vl-nav-container {
            transform: translateX(-120px);
            /* Nudge to the left */
        }

        .hero-text h1 {
            font-size: 2.8rem;
        }

        .vl-orbit-3 {
            width: 800px;
            height: 800px;
        }

        .vl-orbit-2 {
            width: 650px;
            height: 650px;
        }

        .vl-orbit-1 {
            width: 500px;
            height: 500px;
        }

        .vl-av-1 {
            top: 18%;
            left: 18%;
        }

        .vl-av-2 {
            top: 44%;
            left: 5%;
        }

        .vl-av-3 {
            bottom: 35%;
            left: 22%;
        }

        .vl-av-4 {
            top: 32%;
            right: 22%;
        }

        .vl-av-5 {
            bottom: 42%;
            right: 13%;
        }

        .vl-av-6 {
            top: 20%;
            right: 8%;
        }

    }

    @media (max-width: 768px) {
        .corporate-hero {
            padding: 60px 0;
            text-align: center;
        }

        .registration-card {
            margin-bottom: 0;
            border-radius: 25px;
            padding: 30px 20px;
        }

        .vl-orbit,
        .vl-avatar {
            display: none;
        }

        .vl-viewport {
            height: auto;
            padding: 40px 0;
            -webkit-mask-image: none;
            mask-image: none;
        }

        .vl-card {
            width: 100%;
            padding: 25px;
        }

        .vl-header {
            text-align: center;
        }

        .vl-divider-wrap {
            justify-content: center;
            margin-top: 20px;
        }

        .vl-divider-line {
            display: none;
        }

        .vl-nav-container {
            margin-top: 40px;
            transform: translateX(0px);
            /* Adjust this value to move it more or less to the left */
        }

        /* Normal spacing on mobile */
    }

    /* =========================================================================
       UNIQUE PRO-SPLIT REVIEW FORM
       ========================================================================= */
    .rfp-section {
        padding: 120px 0;
        background: #f4f7fa;
        position: relative;
    }

    .rfp-main-wrapper {
        display: flex;
        background: #ffffff;
        border-radius: 40px;
        overflow: hidden;
        box-shadow: 0 40px 100px rgba(17, 74, 158, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.8);
    }

    /* Left Side: The "Identity" Column */
    .rfp-side-panel {
        background: linear-gradient(160deg, #114a9e 0%, #002a65 100%);
        width: 35%;
        padding: 60px;
        color: #fff;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
    }

    .rfp-side-panel::before {
        content: '"';
        position: absolute;
        top: 20px;
        left: 40px;
        font-size: 180px;
        color: rgba(255, 255, 255, 0.1);
        font-family: serif;
    }

    .rfp-side-panel h3 {
        font-size: 36px;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 20px;
        position: relative;
    }

    .rfp-side-panel p {
        font-size: 17px;
        opacity: 0.8;
        line-height: 1.6;
        margin-bottom: 40px;
    }

    /* Right Side: The Form Column */
    .rfp-form-panel {
        width: 65%;
        padding: 70px;
        background: #fff;
    }

    .rfp-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .rfp-full {
        grid-column: span 2;
    }

    .rfp-input-box {
        position: relative;
    }

    .rfp-input-box label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #114a9e;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 8px;
        margin-left: 5px;
    }

    .rfp-input {
        width: 100%;
        border: 2px solid #f0f3f7;
        padding: 16px 20px;
        border-radius: 15px;
        background: #f8fafc;
        font-size: 15px;
        font-weight: 500;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .rfp-input::placeholder {
        color: #555 !important;
    }

    .rfp-input:focus {
        outline: none;
        border-color: #114a9e;
        background: #fff;
        box-shadow: 0 10px 20px rgba(17, 74, 158, 0.05);
        transform: translateY(-2px);
    }

    .rfp-textarea {
        height: 140px;
        resize: none;
    }

    /* Unique File Upload */
    .rfp-file-label {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 20px;
        background: #f1f5f9;
        border: 2px dashed #cbd5e1;
        border-radius: 15px;
        cursor: pointer;
        transition: 0.3s;
        color: #64748b;
    }

    .rfp-file-label:hover {
        background: #e2e8f0;
        border-color: #114a9e;
        color: #114a9e;
    }

    /* High-Definition Star Rating */
    .rfp-stars-container {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 8px;
    }

    .rfp-stars-container input {
        display: none;
    }

    .rfp-stars-container label {
        font-size: 32px;
        color: #e2e8f0;
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    /* Scale up and rotate slightly on hover */
    .rfp-stars-container label:hover {
        transform: scale(1.4) rotate(-10deg);
        color: #ffb800 !important;
    }

    /* The "Working" Effect: Lights up stars to the left */
    .rfp-stars-container input:checked~label,
    .rfp-stars-container label:hover,
    .rfp-stars-container label:hover~label {
        color: #ffa500;
        text-shadow: 0 0 15px rgba(255, 165, 0, 0.4);
    }

    /* Submit Button Click Effect */
    .rfp-submit:active {
        transform: scale(0.95);
    }

    /* The "Liquid" Submit Button */
    .rfp-submit {
        background: #114a9e;
        color: #fff;
        border: none;
        padding: 20px 50px;
        border-radius: 18px;
        font-size: 17px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.4s;
        box-shadow: 0 15px 35px rgba(17, 74, 158, 0.2);
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .rfp-submit:hover {
        background: #002a65;
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(17, 74, 158, 0.3);
    }

    .rfp-submit i {
        transition: transform 0.3s;
    }

    .rfp-submit:hover i {
        transform: translateX(5px);
    }

    /* Responsive */
    @media (max-width: 992px) {
        .rfp-main-wrapper {
            flex-direction: column;
        }

        .rfp-side-panel,
        .rfp-form-panel {
            width: 100%;
        }

        .rfp-side-panel {
            padding: 40px;
        }
    }

    @media (max-width: 600px) {
        .rfp-grid {
            grid-template-columns: 1fr;
        }

        .rfp-full {
            grid-column: span 1;
        }

        .rfp-form-panel {
            padding: 30px;
        }
    }
</style>

<section class="vl-section">
    <div class="container">
        <div class="row align-items-center vl-header">
            <div class="col-lg-7">
                <h2>What Our Clients Say</h2>
                <p>Insights from our clients on how our solutions have delivered measurable impact and value.</p>
                <div class="vl-instruction">Click on any profile to read the complete testimonial</div>
            </div>
            <div class="col-lg-5">
                <div class="vl-divider-wrap">
                    <div class="vl-divider-line"></div>
                    <div class="vl-counter">
                        <span id="current-index">01</span> / {{ sprintf('%02d', $testimonials->count()) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="vl-viewport">
            <!-- Background Orbits -->
            <div class="vl-orbit vl-orbit-1"></div>
            <div class="vl-orbit vl-orbit-2"></div>
            <div class="vl-orbit vl-orbit-3"></div>

            <!-- Avatars (Dynamic) -->
            @foreach ($testimonials as $key => $item)
                @if ($key < 6)
                    <img src="{{ asset('img/learners/' . ($item->avatar ?? 'default.png')) }}"
                        class="vl-avatar vl-av-{{ $key + 1 }} {{ $key == 0 ? 'active-av' : '' }}"
                        onclick="showTestimonial({{ $key }})" data-id="{{ $key }}">
                @endif
            @endforeach
            <!-- Avatars -->
            {{-- <img src="{{ asset('img/learners/av1.png') }}" class="vl-avatar vl-av-1">
            <img src="{{ asset('img/learners/av2.png') }}" class="vl-avatar vl-av-2">
            <img src="{{ asset('img/learners/av3.png') }}" class="vl-avatar vl-av-3">
            <img src="{{ asset('img/learners/av4.png') }}" class="vl-avatar vl-av-4">
            <img src="{{ asset('img/learners/av5.png') }}" class="vl-avatar vl-av-5">
            <img src="{{ asset('img/learners/av6.png') }}" class="vl-avatar vl-av-6"> --}}

            <div class="vl-main-content-box">
                <div class="vl-card" id="testimonial-card">
                    @if ($testimonials->count() > 0)
                        <div class="vl-profile">
                            <img id="display-img" src="{{ asset('img/learners/' . $testimonials[0]->avatar) }}"
                                alt="User">
                            <div class="vl-info">
                                <h4 id="display-name">{{ $testimonials[0]->name }}</h4>
                                <p id="display-designation">{{ $testimonials[0]->designation }}</p>
                                <p id="display-company">{{ $testimonials[0]->company }}</p>
                            </div>
                        </div>
                        <div class="vl-quote" id="display-content">
                            "{{ $testimonials[0]->content }}"
                        </div>
                        <div class="vl-stars" id="display-stars">
                            {{-- Handled by JS --}}
                        </div>
                    @else
                        <p>No testimonials yet.</p>
                    @endif
                </div>

                <div class="vl-nav-container">
                    <!-- Previous Button with FontAwesome Left Arrow -->
                    <a href="javascript:void(0)" class="vl-nav-btn" onclick="prevTestimonial()">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>

                    <div class="vl-dots" id="nav-dots">
                        @foreach ($testimonials as $key => $item)
                            <div class="vl-dot {{ $key == 0 ? 'vl-dot-active' : '' }}"></div>
                        @endforeach
                    </div>

                    <!-- Next Button with FontAwesome Right Arrow -->
                    <a href="javascript:void(0)" class="vl-nav-btn vl-active-btn" onclick="nextTestimonial()">
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Review Submission Form -->
@if (!isset($hideForm))
    <section class="rfp-section">
        <div class="container">
            <div class="rfp-main-wrapper">

                <!-- Side Panel -->
                <div class="rfp-side-panel">
                    <h3>Your Feedback <br>Matters.</h3>
                    <p>Have our solutions impacted your business or professional growth? Share your experience and help
                        others make informed decisions.</p>

                    <div class="mt-auto">
                        <div
                            style="font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; opacity: 0.6;">
                            Step into the spotlight
                        </div>
                    </div>
                </div>

                <!-- Form Panel -->
                <div class="rfp-form-panel">
                    @if (session('success'))
                        <div class="alert alert-success mb-5 border-0 shadow-sm p-4"
                            style="border-radius: 20px; background: #ecfdf5; color: #065f46;">
                            <strong>Success!</strong> Your testimonial has been submitted for review.
                        </div>
                    @endif

                    <form action="{{ route('testimonials.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="rfp-grid">
                            <div class="rfp-input-box">
                                <label>Full Name</label>
                                <input type="text" name="name" class="rfp-input" placeholder="e.g. Alex Henderson"
                                    required>
                            </div>

                            <div class="rfp-input-box">
                                <label>Professional Role</label>
                                <input type="text" name="designation" class="rfp-input"
                                    placeholder="e.g. Senior Manager">
                            </div>

                            <div class="rfp-input-box rfp-full">
                                <label>Current Organization</label>
                                <input type="text" name="company" class="rfp-input"
                                    placeholder="e.g. Global Tech Solutions">
                            </div>

                            <div class="rfp-input-box rfp-full">
                                <label>The Testimonial</label>
                                <textarea name="content" class="rfp-input rfp-textarea"
                                    placeholder="Share the specific impact this program had on your skills and professional life..." required></textarea>
                            </div>

                            <div class="rfp-input-box">
                                <label>Avatar / Photo</label>
                                <label for="file-upload" class="rfp-file-label">
                                    <span id="file-name">Click to upload photo</span>
                                </label>
                                <input id="file-upload" type="file" name="avatar" style="display:none;"
                                    onchange="updateFileName(this)">
                            </div>

                            <div class="rfp-input-box">
                                <label>Experience Rating</label>
                                <div class="rfp-stars-container">
                                    <input type="radio" id="rp5" name="rating" value="5" checked /><label
                                        for="rp5">★</label>
                                    <input type="radio" id="rp4" name="rating" value="4" /><label
                                        for="rp4">★</label>
                                    <input type="radio" id="rp3" name="rating" value="3" /><label
                                        for="rp3">★</label>
                                    <input type="radio" id="rp2" name="rating" value="2" /><label
                                        for="rp2">★</label>
                                    <input type="radio" id="rp1" name="rating" value="1" /><label
                                        for="rp1">★</label>
                                </div>
                            </div>

                            <div class="rfp-full pt-3">
                                <button type="submit" class="rfp-submit">
                                    Publish My Story <i>→</i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endif

<script>
    // Trigger SweetAlert on Success
    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Testimonial Received!',
            text: "{{ session('success') }}",
            confirmButtonColor: '#114a9e',
            timer: 4000,
            timerProgressBar: true,
            showConfirmButton: false,
            background: '#ffffff',
            customClass: {
                popup: 'rfp-swal-popup'
            }
        });
    @endif

    function updateFileName(input) {
        const fileName = input.files[0] ? input.files[0].name : "Click to upload photo";
        document.getElementById('file-name').innerText = fileName;
    }
</script>

<script>
    // Data from Laravel
    const testimonials = @json($testimonials);
    let currentIndex = 0;

    function showTestimonial(index) {
        if (index < 0 || index >= testimonials.length) return;

        const card = document.getElementById('testimonial-card');

        // 1. Add fade-out effect (optional, depends on your CSS)
        card.classList.add('fade-out');

        // 2. Wait for transition, then change content
        setTimeout(() => {
            currentIndex = index;
            const data = testimonials[index];

            // Update Text content
            document.getElementById('display-name').innerText = data.name;
            document.getElementById('display-designation').innerText = data.designation || '';
            document.getElementById('display-company').innerText = data.company || '';
            document.getElementById('display-content').innerText = `"${data.content}"`;

            // Update Counter
            const counterElement = document.getElementById('current-index');
            if (counterElement) {
                counterElement.innerText = (index + 1).toString().padStart(2, '0');
            }

            // Update Image
            document.getElementById('display-img').src =
                `{{ asset('img/learners') }}/${data.avatar || 'default.png'}`;

            // Update Stars
            let starsHtml = '';
            for (let i = 1; i <= 5; i++) {
                starsHtml += i <= data.rating ? '★ ' : '<span class="vl-star-off">★</span> ';
            }
            document.getElementById('display-stars').innerHTML = starsHtml;

            // Update Avatars highlight
            document.querySelectorAll('.vl-avatar').forEach(av => av.classList.remove('active-av'));
            const activeAv = document.querySelector(`.vl-avatar[data-id="${index}"]`);
            if (activeAv) activeAv.classList.add('active-av');

            // Update Dots
            document.querySelectorAll('.vl-dot, .vl-dot-active').forEach((dot, i) => {
                dot.className = i === index ? 'vl-dot-active' : 'vl-dot';
            });

            card.classList.remove('fade-out');
        }, 400);
    }

    function nextTestimonial() {
        let nextIndex = (currentIndex + 1) % testimonials.length;
        showTestimonial(nextIndex);
    }

    function prevTestimonial() {
        let prevIndex = (currentIndex - 1 + testimonials.length) % testimonials.length;
        showTestimonial(prevIndex);
    }

    // Initialize on load - NO TIMER CALLED HERE
    window.onload = () => {
        if (testimonials.length > 0) {
            showTestimonial(0);
        }
    };
</script>