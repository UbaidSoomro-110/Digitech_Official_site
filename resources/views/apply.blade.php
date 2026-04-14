@include('header')

<!-- SweetAlert2 Library -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    :root {
        --primary-navy: #181F44;
        --electric-blue: #66CCFF;
        --soft-bg: #F0F4F8;
        --text-deep: #1A202C;
    }

    .apply-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 80px 0;
        min-height: 100vh;
        position: relative;
        overflow: hidden;
    }

    .apply-card {
        background: #ffffff;
        border-radius: 24px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        z-index: 1;
        position: relative;
        overflow: hidden;
    }

    .apply-header-gradient {
        background: var(--primary-navy);
        padding: 40px;
        text-align: center;
        color: white;
    }

    .job-badge-top {
        display: inline-block;
        background: rgba(102, 204, 255, 0.2);
        color: var(--electric-blue);
        padding: 6px 20px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 700;
        margin-top: 10px;
    }

    .apply-card-body {
        padding: 50px;
    }

    .custom-label {
        font-weight: 700;
        color: var(--primary-navy);
        margin-bottom: 8px;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
    }

    .is-invalid {
        border: 2px solid #dc3545 !important;
        box-shadow: 0 0 0 0.15rem rgba(220, 53, 69, 0.25);
    }

    .error-text {
        font-size: 13px;
        margin-top: 4px;
        display: block;
    }

    .form-control {
        background: #fdfdfd;
        border: 2px solid #edf2f7;
        padding: 14px 18px;
        border-radius: 12px;
        transition: 0.3s;
    }

    .readonly-field {
        background-color: #f8fafc !important;
        border: 2px dashed #cbd5e0 !important;
        color: var(--primary-navy) !important;
        font-weight: 600;
    }

    .btn-submit {
        background: var(--primary-navy);
        color: white;
        padding: 16px 40px;
        border-radius: 12px;
        font-weight: 700;
        border: none;
        width: 100%;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s;
    }

    .btn-submit:hover:not(:disabled) {
        background: var(--electric-blue);
        color: var(--primary-navy);
        transform: translateY(-3px);
    }

    .btn-submit:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
</style>

<div class="apply-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-9 col-lg-10">

                <!-- Main Card -->
                <div class="card apply-card">
                    <div class="apply-header-gradient">
                        <h2 class="fw-bold mb-0">Application Form</h2>
                        <span class="job-badge-top">
                            <i class="fas fa-briefcase me-2"></i>
                            {{ request()->get('value') ?? 'General Application' }}
                        </span>
                    </div>

                    <div class="apply-card-body">
                        <form method="post" action="{{ route('applycv') }}" enctype="multipart/form-data"
                            id="job-form">
                            @csrf
                            <div class="mb-4">
                                <label class="custom-label">Position</label>
                                <input type="text" name="subject" class="form-control readonly-field"
                                    value="{{ request()->get('value') ?? 'General Application' }}" readonly>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="custom-label">Full Name</label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ old('name') }}">
                                    <small class="text-danger error-text" id="error-name"></small>
                                </div>

                                <div class="col-md-6">
                                    <label class="custom-label">Email Address</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ old('email') }}">
                                    <small class="text-danger error-text" id="error-email"></small>
                                </div>

                                <div class="col-md-6">
                                    <label class="custom-label">Phone</label>
                                    <input type="text" name="phone" class="form-control"
                                        onkeypress="return isNumber(event)">
                                    <small class="text-danger error-text" id="error-phone"></small>
                                </div>

                                <div class="col-md-6">
                                    <label class="custom-label">Upload CV</label>
                                    <input type="file" name="file" class="form-control" id="cv-file"
                                        accept=".pdf,.doc,.docx">
                                    <small class="text-danger error-text" id="error-file"></small>
                                </div>

                                <div class="my-5 d-flex justify-content-center">
                                    <div class="g-recaptcha" data-sitekey="6Lf1S-0pAAAAAMHW2vPUab2-0xCq42q8thFEiFtW">
                                    </div>
                                    <small class="text-danger error-text" id="error-captcha"></small>
                                </div>

                                <button type="submit" class="btn-submit" id="submit-btn">
                                    Submit Application <i class="fas fa-paper-plane ms-2"></i>
                                </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('footer')

<script>
    document.querySelectorAll('.form-control').forEach(input => {
        input.addEventListener('input', function() {
            this.classList.remove('is-invalid');

            let errorEl = document.getElementById('error-' + this.name);
            if (errorEl) {
                errorEl.innerText = '';
            }
        });
    });

    document.getElementById('job-form').addEventListener('submit', function(e) {
        e.preventDefault();

        // Clear previous errors + styles
        document.querySelectorAll('.error-text').forEach(el => el.innerText = '');
        document.querySelectorAll('.form-control').forEach(el => el.classList.remove('is-invalid'));

        let form = this;
        let formData = new FormData(form);

        let captcha = grecaptcha.getResponse();
        if (!captcha) {
            let captchaErr = document.getElementById('error-captcha');
            captchaErr.innerText = "Please verify reCAPTCHA";

            // highlight container (optional)
            document.querySelector('.g-recaptcha').classList.add('is-invalid');
            return;
        }

        formData.append('g-recaptcha-response', captcha);

        let btn = document.getElementById('submit-btn');
        btn.innerHTML = 'Processing...';
        btn.disabled = true;

        fetch("{{ route('applycv') }}", {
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

                btn.innerHTML = 'Submit Application';
                btn.disabled = false;

                // ❌ VALIDATION ERRORS
                if (response.status === 422 && response.body.errors) {

                    let firstErrorField = null;

                    for (let key in response.body.errors) {

                        let input = document.querySelector(`[name="${key}"]`);
                        let el = document.getElementById('error-' + key);

                        if (el) {
                            el.innerText = response.body.errors[key][0];
                        }

                        if (input) {
                            input.classList.add('is-invalid');

                            if (!firstErrorField) {
                                firstErrorField = input;
                            }
                        }
                    }

                    // 👉 scroll + focus first error
                    if (firstErrorField) {
                        firstErrorField.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        firstErrorField.focus();
                    }

                    return;
                }

                // ❌ GENERAL ERROR
                if (response.body.error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Submission Failed',
                        text: response.body.error,
                        confirmButtonColor: '#181F44'
                    });
                    return;
                }

                // ✅ SUCCESS
                if (response.body.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Application Submitted',
                        text: 'Your application has been successfully submitted. Our team will review your details and contact you if required.',
                        confirmButtonColor: '#181F44'
                    }).then(() => {
                        window.location.href = "{{ route('careers') }}";
                    });

                    form.reset();
                    grecaptcha.reset();
                }

            })
            .catch(() => {
                btn.innerHTML = 'Submit Application';
                btn.disabled = false;

                Swal.fire({
                    icon: 'error',
                    title: 'Server Error',
                    text: 'Something went wrong. Please try again.'
                });
            });
    });
</script>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>
