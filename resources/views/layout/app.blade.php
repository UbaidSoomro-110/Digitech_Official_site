<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport" />

    <link rel="icon" href="{{ asset('img/favicon.ico') }}" type="image/x-icon"> 
    <title>Admin Panel</title>

    @include('layout.styles')

    @include('layout.scripts')
</head>

<body>
    <div id="app">
        <div class="main-wrapper">

            @include('layout.nav')

            @include('layout.sidebar')

            <div class="main-content">
                <section class="section">
                    <div class="section-header justify-content-between">
                        <h1>@yield('heading')</h1>
                        @yield('button')
                    </div>

                    @yield('main_content')


                </section>
            </div>

        </div>
    </div>

    @include('layout.scripts_footer')

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Global Success Message
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000
            });
        @endif

        // Global Error Message
        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
            });
        @endif
    </script>

    @if ($errors->any())
        <script>
            @foreach ($errors->all() as $error)
                iziToast.error({
                    title: '',
                    position: 'topRight',
                    message: '{{ $error }}',
                });
            @endforeach
        </script>
    @endif

    {{--
    @session('error')
    <script>
        iziToast.error({
            title: '',
            position: 'topRight',
            message: '{{ session('error') }}',
        });
    </script>
    @endsession --}}

    <!--Start of Tawk.to Script-->
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();
        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/641c7eca4247f20fefe79b8d/1gs7kuiep';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
    <!--End of Tawk.to Script-->

    {{-- @session('success')
  <script>
    iziToast.success({
        title: '',
        position: 'topRight',
        message: '{{ session('success') }}',
    });

</script>
@endsession --}}

</body>

</html>
