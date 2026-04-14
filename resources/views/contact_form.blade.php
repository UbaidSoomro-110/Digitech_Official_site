<!-- Tell us about your project Section Str  -->
<section>
    <div class="container-fluid bg-7 pb-5">
        <div class="container">
            <div class="row m-auto">
                <div class="col-md-6 col-lg-6 col-12">
                    <div class="form-sec-div pb-2">
                        <div class="top-div py-3">
                            <p class="top-div-text text-white text-center fw-bold py-3 m-0" style=" font-size: 23px;">
                                Tell us about your project
                            </p>
                        </div>
                        <form action="{{ route('contact_submit') }}" method="POST" enctype="multipart/form-data"
                            class="px-4" id="contactForm">

                            @csrf

                            {{-- Name --}}
                            <div class="mb-3">
                                <input type="text" name="name" value="{{ old('name') }}"
                                    placeholder="Full Name *" pattern="[A-Za-z\s]+"
                                    oninput="this.value = this.value.replace(/[^A-Za-z\s]/g,'')"
                                    class="input-placeholder form-control @error('name') is-invalid @enderror"
                                    style="color:black;">

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="mb-3">
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="Email *"
                                    class="input-placeholder form-control @error('email') is-invalid @enderror"
                                    style="color:black;">

                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Phone --}}
                            <div class="mb-3">
                                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Phone *"
                                    inputmode="numeric" pattern="[0-9]+"
                                    oninput="this.value = this.value.replace(/[^0-9]/g,'')"
                                    class="input-placeholder form-control @error('phone') is-invalid @enderror"
                                    style="color:black;"> 

                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Subject --}}
                            <div class="mb-3">
                                <input type="text" name="subject" value="{{ old('subject') }}"
                                    placeholder="Subject *"
                                    class="input-placeholder form-control @error('subject') is-invalid @enderror"
                                    style="color:black;">

                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Message --}}
                            <div class="mb-3">
                                <textarea name="message" placeholder="Message" style="line-height:20px; color: black;"
                                    class="input-placeholder form-control @error('message') is-invalid @enderror">{{ old('message') }}</textarea>

                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Attachment --}}
                            <div class="mb-3">
                                <input type="file" name="attachment"
                                    class="input-placeholder form-control @error('attachment') is-invalid @enderror"
                                    style="height: 30px; color: black;">

                                <div class="invalid-feedback attachment-error">
                                    @error('attachment')
                                        {{ $message }}
                                    @enderror
                                </div>
                            </div>



                            {{-- CAPTCHA --}}
                            <div class="mb-3 d-flex flex-column align-items-center justify-content-center text-center">

                                <!-- Responsive Wrapper -->
                                <div style="transform: scale(1); transform-origin:center;" class="captcha-scale">

                                    <div class="g-recaptcha" data-sitekey="6Lf1S-0pAAAAAMHW2vPUab2-0xCq42q8thFEiFtW">
                                    </div>

                                </div>

                                <!-- AJAX Validation Error -->
                                <div class="captcha-error text-danger small mt-2 text-center w-100"></div>

                            </div>


                            <div class="d-grid col-12 mx-auto my-4">
                                <button class="btn  fw-bold btnnnn-color" type="submit">
                                    Submit
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-12 m-auto">
                    <div
                        class="first-div text-white d-flex flex-column flex-md-row align-items-center text-center text-md-start my-5 gap-2 gap-md-3 justify-content-center">
                        <div>
                            <img src="{{ asset('img/mail-img.png') }}" alt="" class="img-fluid" />
                        </div>
                        <div>
                            <span>Mail address</span>
                            <p class="mb-1">contact@digitechinfra.com</p>
                            <p class="mb-0">hr@digitechinfra.com</p>
                        </div>
                    </div>
                    <div
                        class="first-div text-white d-flex flex-column flex-md-row align-items-center text-center text-md-start my-5 gap-2 gap-md-3 justify-content-center">
                        <div>
                            <img src="{{ asset('img/telephone.png') }}" alt="" class="img-fluid" />
                        </div>
                        <div>
                            <span>Telephone number</span>
                            <p class="mb-1">+1 443 7764789</p>
                            <p class="mb-0">+92 (21) 38898330</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Tell us about your project Section End  -->

<!-- Contact form validation and Ajax reloading logic start here  -->
<script>
    $(document).ready(function() {

        $('#contactForm').on('submit', function(e) {
            e.preventDefault();

            let form = $(this);
            let url = form.attr('action');

            // FormData (important for file upload)
            let formData = new FormData(this);

            // ✅ force captcha token add (AJAX issue fix)
            if (typeof grecaptcha !== "undefined") {
                formData.append(
                    'recaptcha-response',
                    grecaptcha.getResponse()
                );
            }

            // Submit button loading state
            let submitBtn = form.find('button[type="submit"]');
            submitBtn.prop('disabled', true).text('Submitting...');

            // ✅ clear old errors
            form.find('.is-invalid').removeClass('is-invalid');
            form.find('.invalid-feedback').text('');
            form.find('.captcha-error').text('');

            $.ajax({
                url: url,
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,

                success: function(response) {

                    if (response.success) {

                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: response.success,
                            showConfirmButton: false,
                            timer: 3000,
                            customClass: {
                                popup: 'swal-popup-custom'
                            }
                        });

                        // reset form
                        form[0].reset();

                        // reset captcha
                        if (typeof grecaptcha !== "undefined") {
                            grecaptcha.reset();
                        }
                    }
                },

                error: function(xhr) {

                    if (xhr.status === 422) {

                        let errors = xhr.responseJSON.errors;

                        $.each(errors, function(key, value) {

                            // ✅ CAPTCHA ERROR
                            if (key === 'recaptcha-response') {
                                form.find('.captcha-error').text(value[0]);
                                return;
                            }

                            // ✅ FILE INPUT ERROR
                            if (key === 'attachment') {
                                let fileInput = form.find('[name="attachment"]');
                                fileInput.addClass('is-invalid');
                                form.find('.attachment-error').text(value[0]);
                                return;
                            }

                            // ✅ NORMAL INPUTS
                            let input = form.find('[name="' + key + '"]');

                            input.addClass('is-invalid');

                            input.closest('.mb-3')
                                .find('.invalid-feedback')
                                .text(value[0]);
                        });
                    }
                },

                complete: function() {
                    // enable button again
                    submitBtn.prop('disabled', false).text('Submit');
                }
            });

        });

    });
</script>
<script>
    function resizeCaptcha() {

        let width = window.innerWidth;
        let scale = 1;

        if (width < 320) {
            scale = 0.55;
        } else if (width < 400) {
            scale = 0.60;
        } else if (width < 576) {
            scale = 0.70;
        } else if (width < 768) {
            scale = 0.80;
        } else if (width < 992) {
            scale = 0.90;
        }

        document.querySelectorAll('.captcha-scale').forEach(el => {
            el.style.transform = "scale(" + scale + ")";
        });
    }

    window.addEventListener("load", resizeCaptcha);
    window.addEventListener("resize", resizeCaptcha);
</script>
<!-- Contact form validation and Ajax reloading logic End here  -->
