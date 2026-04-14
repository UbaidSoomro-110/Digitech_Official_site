@include('header')
<!-- banner start -->
<div class="wrapper">
    <div class="container-fluid ban-back">
        <div class="row R-back">
            <p class="pro-H">Contact</p>
            <p class="pro-crumb"><a class="heading-tags" href="{{ route('home') }}">Home </a> <i
                    class="fa-solid fa-angles-right" style="color: #66CCFF;"></i> <a class="heading-tags"
                    href="{{ route('contact') }}"> Contact </a></p>
        </div>
    </div>
    <!-- banner end -->

    <!-- section one -->
    <div class="container p-5">
        <div class="row">
            <div class="col-md-6">
                <h2 class="A-set1">Contact us</h2>
                <h3 class="blckHSet">Grow Your Business With<span class="bluHSet"><br>Our Expertise</span></h3>
            </div>
            <div class="col-md-6 mt-5">
                <h3 class="pp">We understand the importance of approaching each work integrally and believe in the
                    power of simple.</h3>
            </div>
        </div>
    </div>

    <div class="container p-5">
        <div class="row gx-2 form-back">
            <div class="col col-md-4">
                <div class="p-3">
                    <div class="row bk-col " style="margin-top: -1rem;">
                        <div class="col-md-3 p-2">
                            <img src="{{ asset('img/earth.png') }}" alt="">
                        </div>
                        <div class="col-md-7 text-center fs-1 p-4">
                            <h2 class="hh1 fs-3 mt-4">Our Offices</h2>
                        </div>
                        <div class="col-6">

                            <h2 class="pp1 fw-bolder">Pakistan</h2>
                            <p class="pp1">B-9, Commissioner Society, Abul Hasan Isphahani Rd. Karachi</p>
                            <h2 class="pp1 fw-bolder">Türkiye</h2>
                            <p class="pp1">Küçükcekmece - İstanbul, Türkiye</p>
                            <h2 class="pp1 fw-bolder">Portugal</h2>
                            <p class="pp1">Av. 5 de outubro, Lamego, Viseu, Portugal 5100-065</p>


                        </div>
                        <div class="col-6">
                            <h2 class="pp1 fw-bolder ">UK</h2>
                            <p class="pp1">Suite 1149 Unit 3A, 34-35 Hatton Garden, Holborn,
                                London EC1N 8DX UK </p>
                            <h2 class="pp1 fw-bolder ">USA</h2>
                            <p class="pp1">8078 Potter Place Elkridge MD 21075 </p>
                            <h2 class="pp1 fw-bolder">UAE</h2>
                            <p class="pp1">Office# F-20 ALSUAIDI, Al Mararr, Dubai</p>

                        </div>
                    </div>

                    <div class="row bk-col">
                        <div class="col-md-3 p-2">
                            <img src="{{ asset('img/contact.png') }}" alt="">
                        </div>
                        <div class="col-md-7 p-4">
                            <div class="row">
                                <h2 class="hh1">Telephone number</h2>
                                <h2 class="pp1">+92 (334) 2591363 <br> +92 (21) 38898330 <br> +1 (443) 7764789</h2>
                                <h2 class="pp1"></h2>
                            </div>
                        </div>
                    </div>

                    <div class="row bk-col mb-4">
                        <div class="col-md-3 p-2">
                            <img src="{{ asset('img/Laptopwithcursor.png') }}" alt="">
                        </div>
                        <div class="col-md-7 p-4">
                            <div class="row ">
                                <h2 class="hh1">Mail address</h2>
                                <h2 class="pp1">contact@digitechinfra.com</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col col-md-8 col-sm-12 contact-form">
                <div class="bk-col1">
                    <h1 class="bluHSet" style="margin-top: 40px ;margin-bottom:40px;"> Contact Us </h1>
                    <style>
                        .swal-popup-custom {
                            max-width: 90%;
                            /* adjusts for small screens */
                            width: auto;
                            /* width auto adjusts to content */
                            padding: 1.5rem 2rem;
                            font-size: 1rem;
                            /* responsive font size */
                            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
                            border-radius: 12px;
                        }
                    </style>

                    <form action="{{ route('contact_submit') }}" method="POST" id="contactForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="T-set">Name <span class="text-danger">*</span></label>
                                    <input type="text" id="name" name="name" class="form-control"
                                        value="{{ old('name') }}" placeholder="Full Name">
                                    <div class="text-danger small mt-1"></div>
                                </div>
                            </div>

                            <div class="col-sm-6 mb-2 mt-4 mt-md-0">
                                <div class="form-group">
                                    <label class="T-set">Email address <span class="text-danger">*</span></label>
                                    <input type="email" id="email" name="email" class="form-control"
                                        value="{{ old('email') }}" placeholder="example@email.com">
                                    <div class="text-danger small mt-1"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-6 mb-2 mt-4">
                                <div class="form-group">
                                    <label class="T-set">Contact <span class="text-danger">*</span></label>
                                    <input type="text" id="phone" name="phone" class="form-control"
                                        value="{{ old('phone') }}" placeholder="+14101234567">
                                    <div class="text-danger small mt-1"></div>
                                </div>
                            </div>

                            <div class="col-sm-6 mb-2 mt-4">
                                <div class="form-group">
                                    <label class="T-set">Subject <span class="text-danger">*</span></label>
                                    <input type="text" name="subject" class="form-control" value="{{ old('subject') }}"
                                        placeholder="Subject">
                                    <div class="text-danger small mt-1"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 mb-2 mt-4">
                            <div class="form-group">
                                <label class="T-set">Message <span class="text-danger">*</span></label>
                                <textarea name="message" rows="4" class="form-control"
                                    placeholder="Your Message">{{ old('message') }}</textarea>
                                <div class="text-danger small mt-1"></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="recaptcha-wrapper">
                                    <div class="g-recaptcha" data-sitekey="6Lf1S-0pAAAAAMHW2vPUab2-0xCq42q8thFEiFtW">
                                    </div>
                                    <div class="text-danger small mt-1 captcha-error"></div>
                                </div>
                            </div>
                        </div>


                        <style>
                            /* Default wrapper: same width as input fields */
                            .recaptcha-wrapper {
                                width: 100%;
                                max-width: 100%;
                                margin: 0;
                                transform-origin: top left;
                            }

                            /* Small screens <= 426px: scale down but left aligned */
                            @media (max-width: 426px) {
                                .recaptcha-wrapper {
                                    transform: scale(0.7);
                                    transform-origin: top left;
                                }

                                .rc-anchor-normal {
                                    width: 180px !important;
                                    /* force width */
                                    transform: scale(0.7);
                                    transform-origin: top left;
                                }

                                /* Hide "I'm not a robot" text */
                                .rc-anchor-checkbox-label {
                                    display: none !important;
                                }
                            }

                            /* Extra small screens <= 321px: further reduce width and scale */
                            @media (max-width: 321px) {
                                .recaptcha-wrapper {
                                    transform: scale(0.44);
                                    /* smaller scale */
                                    transform-origin: top left;
                                }

                                .rc-anchor-normal {
                                    width: 150px !important;
                                    /* smaller width */
                                    transform: scale(0.55);
                                    transform-origin: top left;
                                }
                            }
                        </style>
                        <button class="btn btn-submi my-2" type="submit">Submit</button>
                    </form>

                    <script>
                        //  Name field logic
                        const nameInput = document.getElementById("name");
                        nameInput.addEventListener("input", function () {
                            let value = this.value.replace(/[^a-zA-Z\s]/g, ''); // Remove digits/special chars
                            value = value.replace(/\s+/g, ' '); // Clean extra spaces
                            let capitalized = value.replace(/\b\w/g, char => char.toUpperCase());
                            this.value = capitalized;
                            this.setSelectionRange(this.value.length, this.value.length); // Cursor at end
                        });

                        // Email field logic
                        const emailInput = document.getElementById("email");
                        emailInput.addEventListener("input", function () {
                            const input = this;
                            const oldValue = input.value;
                            const oldPos = input.selectionStart;

                            let newValue = '';
                            let newPos = oldPos;

                            for (let i = 0; i < oldValue.length; i++) {
                                const c = oldValue[i];
                                if (c !== ' ') {
                                    newValue += c.toLowerCase();
                                } else if (i < oldPos) {
                                    newPos--; // Adjust if space before cursor
                                }
                            }

                            input.value = newValue;
                            input.setSelectionRange(newPos, newPos);
                        });

                        // Phone field logic
                        const phoneInput = document.getElementById("phone");
                        phoneInput.addEventListener("input", function () {
                            this.value = this.value.replace(/[^0-9+]/g, '');
                        });
                    </script>




                    <style>
                        .btn-submi:hover {
                            color: #2B3690 !important;
                            background-color: white !important;
                            border: 0.5px solid #2B3690 !important;

                        }

                        .is-invalid {
                            border: 1px solid #dc3545 !important;
                        }
                    </style>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- section one end -->
<script>
    $(document).ready(function () {

        $('#contactForm').on('submit', function (e) {
            e.preventDefault();

            let form = $(this);
            let btn = form.find('button[type="submit"]');
            let url = form.attr('action');
            let formData = new FormData(this);

            btn.prop('disabled', true).text('Sending...');

            form.find('.is-invalid').removeClass('is-invalid');
            form.find('.text-danger.small').text('');
            form.find('.captcha-error').text('');

            $.ajax({
                url: url,
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,

                success: function (response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: response.success,
                            showConfirmButton: false,
                            timer: 3000
                        });

                        form[0].reset();
                        if (typeof grecaptcha !== 'undefined') grecaptcha.reset();
                    }
                },

                error: function (xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        $.each(errors, function (key, value) {
                            if (key === 'g-recaptcha-response') {
                                form.find('.captcha-error').text(value[0]);
                            } else {
                                let input = form.find('[name="' + key + '"]');
                                input.addClass('is-invalid');
                                input.closest('.form-group').find('.text-danger.small').text(value[0]);
                            }
                        });
                    }
                },

                complete: function () {
                    btn.prop('disabled', false).text('Submit');
                }
            });
        });

    });
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@include('footer')