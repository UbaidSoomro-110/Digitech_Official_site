<!-- hellow  -->
@include('header')

        <!-- banner-start -->
        <div class=" container-fluid ban-back">
        <div class="row R-back">
        <p class="pro-H">404</p>
        <p class="pro-crumb">Home <i class="fa-solid fa-angles-right" style="color: #66CCFF;"></i>Not Found</p>
      </div>
      </div>
    <!-- banner-end -->

    <!-- section_404 -->
    <div class="container mt-md-5 pt-md-5 pt-5 mt-5 mb-5 text-center">
        <img src="{{ asset('img/404.png') }}" class="img-fluid  vertmove" width="500" alt="">
    </div>
    <div class="text-center mb-md-5 pb-md-5 mb-5">
    <a href="/">
      <div class="btn btn-blue text-center">Go back home!</div>
    </a>
    </div>

    <!-- section_404 -->

@include('footer')
