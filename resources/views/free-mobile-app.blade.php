<!DOCTYPE html>
<html>

<head>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css"
    integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
  <script src="js/jssor.slider-27.5.0.min.js" type="text/javascript"></script>
  <link rel="stylesheet" type="text/css" href="{{ asset('asset-fma/css/landingpage.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
    integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"
    crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"
    integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49"
    crossorigin="anonymous"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"
    integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy"
    crossorigin="anonymous"></script>
  <title>Mobile App Development</title>
  <link rel="icon" type="image/x-icon" href="{{ asset('img/diafavicon.ico') }}">
  <script data-ad-client="ca-pub-7213046059085633" async
    src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
</head>

<body>


 <!-- ======= old navbar ======== -->
  <nav class="navbar navbar-expand-lg navbar-light bg-lignt fixed-top" style="background-color: white;">
   <!-- <img src="{{ asset('/asset-fma/img/freeapp/DIA logo.png') }}" style="width: 150px;"> -->
    <a href="https://digitechinfra.com"><img src="{{ asset('/img/logo.png') }}" style="width: 150px;"> </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault"
      aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarsExampleDefault">
      <ul class="navbar-nav ml-auto py-md-2">
        <li class="nav-item active">
          <a class="nav-link" href="https://digitechinfra.com">Home<span class="sr-only">(current)</span></a>
        </li>
        {{-- <li class="nav-item">
          <a class="nav-link" href="http://engitechservices.com/#about">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="http://engitechservices.com/#work">Projects</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="http://engitechservices.com/#service">Services</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="http://engitechservices.com/#team">Team</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="http://engitechservices.com/#contact">Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="http://engitechservices.com/#contact">Contact</a>
        </li>  --}}

      </ul>
    </div>
  </nav>
 <!-- ======= old navbar ======== navbar End -->

  <!-- Image and form start-->
  <div class="row" style="margin-top: 80px; margin-right: 50px;">
    <div class="col-md-8 col-lg-8 col-sm-12 col-xs-12 col-12 d-md-none d-lg-block d-none ">
      <img src="{{ asset('/asset-fma/img/freeapp/1.png') }}" id="mainimg" class="mainimg">
    </div>
    <!-- <div class="col-md-3 col-lg-1 col-sm-6 col-xs-6" style="">
 onsubmit="return check()"
	</div> -->
    <div class="col-md-12 col-lg-4 col-sm-12 col-xs-12 col-12" id="form">
      <h4 id="applyfor">APPLY FOR MOBILE APP </h4>
      <form class="form-group" method="post" action="{{ route('mobile-app.store') }}">
        @csrf
        <h5 id="lname">Name</h5>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control">
        <div class="text-danger">
            @error('name')
                {{ $message }}
            @enderror
        </div>

        <h5 id="lcompany">Company Name</h5>
        <input type="text" name="company_name" value="{{ old('company_name') }}" class="form-control">
        <div class="text-danger">
            @error('company_name')
                {{ $message }}
            @enderror
        </div>
        <h5 id="lcompany">Business Type</h5>
        <input type="text" name="business_type" value="{{ old('business_type') }}" class="form-control">
        <div class="text-danger">
            @error('business_type')
                {{ $message }}
            @enderror
        </div>
        <h5 id="lcompany">Email</h5>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control">
        <div class="text-danger">
            @error('email')
                {{ $message }}
            @enderror
        </div>
        <h5 id="lcompany">Phone</h5>
        <input type="phone" name="phone" value="{{ old('phone') }}" class="form-control">
        <div class="text-danger">
            @error('phone')
                {{ $message }}
            @enderror
        </div>
        <h5 id="lcompany">Description</h5>
        <input type="text" name="description" value="{{ old('description') }}" class="form-control" >
        <div style="text-align: center;">
          <button type="Submit"  class="btn btn-secondary">Submit</button>
        </div>
      </form>
    </div>
  </div>
  <!-- Image and form end -->

  <!-- heading -->
  <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
    <h2 id="helpingbusiness">We Are Helping Businesses To Grow</h2>
    <p id="helpingpera">Please share with us what type of buisness you own and we will assist you to get it promoted<br>
      and raise your income by providing you a mobile Application and / or a website.</p>
  </div>
  <div class="wrapper" style=" text-align: center;">
    <button class="btn btn-secondary" src="#">Apply for free mobile app</button>
  </div>
  <div>
    <hr color="#fb7604" ; style="margin-top: 40px; width: 80%;">
  </div>
  <!-- heading end  -->
  <!-- what you get -->

  <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
    <h2 style="color: #1f63ac; margin-top: 40px; text-align: center;">What You Will Get</h2>
    <p style="text-align: center; color:#888; font-size: 20px;margin-top: 15px;">State of the art mobile Application For iOS &
      Android with admin panel as well as Website</p>
  </div>
  <!-- <div class="wrapper" style=" text-align: center;">
     <button type="Submite" class="btn btn-secondary" style="border-radius: 20px; width: 150px; height: 40px; margin-top: 20px;background-color: #394071;margin-right: 25px;">All</button>
     <button type="Submite" class="btn btn-secondary" style="border-radius: 20px; width: 150px; height: 40px; margin-top: 20px;background-color: #394071;margin-right: 25px;">Design</button>
     <button type="Submite" class="btn btn-secondary" style="border-radius: 20px; width: 150px; height: 40px; margin-top: 20px;background-color: #394071;margin-right: 25px;">Development</button>
     <button type="Submite" class="btn btn-secondary" style="border-radius: 20px; width: 150px; height: 40px; margin-top: 20px;background-color: #394071;margin-right: 25px;">Print</button>
</div> -->
  <!-- what you get -->
  <!-- Slider Start -->
  <div class="row">
    <div class="col-md-2 col-lg-2 col-sm-12 col-xs-12"></div>
    <div id="carouselExampleIndicators" class="col-md-8 col-lg-8 col-sm-12 col-xs-12 carousel slide"
      data-ride="carousel">
      <ol class="carousel-indicators">
        <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active" style="background-color: blue;">
        </li>
        <li data-target="#carouselExampleIndicators" data-slide-to="1" style="background-color: blue;"></li>
        <!-- <li data-target="#carouselExampleIndicators" data-slide-to="2" style="background-color: blue;"></li> -->
      </ol>
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="{{ asset('/asset-fma/img/freeapp/2.png') }}" class="d-block w-100" alt="...">
        </div>
        <div class="carousel-item">
          <img src="{{ asset('/asset-fma/img/freeapp/2.1.png') }}" class="d-block w-100" alt="...">
        </div>
        <!-- <div class="carousel-item">
      <img src="{{ asset('/asset-fma/img/freeapp/2.png') }}" class="d-block w-100" alt="...">
    </div> -->
      </div>
      <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
      </a>
      <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
      </a>
    </div>
    <div class="col-md-2 col-lg-2 col-sm-12 col-xs-12"></div>
  </div>
  <!-- Slider End -->
  <!-- text area -->
  <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
    <h2 style="color: #1f63ac; margin-top: 50px; text-align: center;">WHO CAN APPLY</h2>
    <p style="text-align: center;color:#888; font-size: 20px;margin-top: 15px;">if you own a business and want to have a mobile
      Application for it or want to improve<br>
      the existing Mobile App then contact us.</p>
  </div>
  <!-- text area end -->
  <!-- Who can apply -->
  <div class="container">

    <div class="row gap-3" style="margin-bottom: 30px">
      <!-- <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12 d-sm-none d-md-block" style="margin-bottom: 15px;"></div> -->
      <div class="col-md-12 m-2 col-lg-3-1 col-sm-12 col-12" id="img1">
        <div id="imgdiv">
          <h5 style="color: #1f63ac;">RESTAURANTS</h5>
        </div>
        <div id="imgdiv1"><img src="{{ asset('/asset-fma/img/freeapp/l7.png') }}" style="width: 130px;"></div>
      </div>
      <div class="col-md-12 m-2 col-lg-3-1 col-sm-12 col-12" id="imgall">
        <div id="imgdiv"><h5 style=" color: #1f63ac;">HOSPITAL</h5>
        </div>
        <div id="imgdiv1"><img src="{{ asset('/asset-fma/img/freeapp/l8.png') }}" style="width: 130px;"></div>
      </div>
      <div class="col-md-12 m-2 col-lg-3-1 col-sm-12 col-12" id="imgall">
        <div id="imgdiv">
          <h5 style="color: #03116b;">SCHOOL</h5>
        </div>
        <div id="imgdiv1"><img src="{{ asset('/asset-fma/img/freeapp/l6.png') }}" style="width: 130px;"></div>
      </div>
      <!-- <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12 d-sm-none d-md-block"></div> -->



      <!-- <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12 d-sm-none d-md-block" style="margin-bottom: 15px;"></div> -->
      <div class="col-md-12 m-2 col-lg-3-1 col-sm-12 col-12" id="img1">
        <div id="imgdiv">
          <h5 style="color: #03116b;">SUPERMARKET</h5>
        </div>
        <div id="imgdiv1"><img src="{{ asset('/asset-fma/img/freeapp/l5.png') }}" style="width: 130px;"></div>
      </div>
      <div class="col-md-12 m-2 col-lg-3-1 col-sm-12 col-12" id="imgall">
        <div id="imgdiv"><h5 style=" color: #03116b;">TRAVELLING</h5>
        </div>
        <div id="imgdiv1"><img src="{{ asset('/asset-fma/img/freeapp/l4.png') }}" style="width: 130px;"></div>
      </div>
      <div class="col-md-12 m-2 col-lg-3-1 col-sm-12 col-12" id="imgall">
        <div id="imgdiv"><h5 style=" color: #03116b;">HOME AUTOMATION</h5>
        </div>
        <div id="imgdiv1"><img src="{{ asset('/asset-fma/img/freeapp/l3.png') }}" style="width: 130px;"></div>
      </div>
      <!-- <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12 d-sm-none d-md-block"></div> -->


      <!-- <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12 d-sm-none d-md-block" style="margin-bottom: 15px;"></div> -->
      <div class="col-md-12 m-2 col-lg-3-1 col-sm-12 col-12" id="img1">
        <div id="imgdiv">
          <h5 style="color: #03116b;">BUILDERS</h5>
        </div>
        <div id="imgdiv1"><img src="{{ asset('/asset-fma/img/freeapp/l2.png') }}" style="width: 130px;"></div>
      </div>
      <div class="col-md-12 m-2 col-lg-3-1 col-sm-12 col-12" id="imgall">
        <div id="imgdiv">
          <h5 style="color: #03116b;">APPERAL</h5>
        </div>
        <div id="imgdiv1"><img src="{{ asset('/asset-fma/img/freeapp/l1.png') }}" style="width: 130px;"></div>
      </div>
      <div class="col-md-12 m-2 col-lg-3-1 col-sm-12 col-12" id="imgall">
        <div id="imgdiv">
          <h5 style="color: #03116b;">LOGISTICS</h5>
        </div>
        <div id="imgdiv1"><img src="{{ asset('/asset-fma/img/freeapp/l9 (2).png') }}" style="width: 130px;"></div>
      </div>
      <!-- <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12 d-sm-none d-md-block"></div> -->

      <!-- <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12 d-sm-none d-md-block" style="margin-bottom: 15px;"></div> -->

      <!-- <div class="col-md-6 col-lg-4 col-sm-12 col-12 " id="imgall10">
        <div id="imgdiv10">
          <h5 style="color: #03116b;">Or Any Such Business</h5>
        </div>
        <div id="imgdiv1"><img src="{{ asset('/asset-fma/img/freeapp/l1.png') }}"  style="width: 130px;"></div>
      </div> -->
    </div>
  </div>


  <!-- <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12 d-sm-none d-md-block"></div> -->

  <!-- who can apply end -->

  <!-- Solution part -->
  <div class="row m-0 row-margin">
    <div class="col-md-3 col-lg-3 col-sm-2 col-xs-2" id="soldiv1"></div>
    <div class="col-md-6 col-lg-6 col-sm-8 col-xs-8" id="solution">
      <h5 style="color: white; margin-top: 12px;">THEN WE HAVE A SOLUTION FOR YOU</h5>
    </div>
    <div class="col-md-3 col-lg-3 col-sm-2 col-xs-2" id="soldiv1"></div>
  </div>
  <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
    <h3 style="color: #1f63ac; margin-top: 20px; text-align: center;">NOTABLE CLIENTS</h3>
    <p style="text-align: center;font-size: 20px;margin-top: -5px;">In the last few years, we have helped and guided
      organizations to achieve outstanding results.</p>
  </div>

  <!-- clients -->
  <!-- <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12" id="soldiv2">
	<img src="srvic.png') }}" style="width: 90px;">
	<img src="qarbook.png') }}" style="width: 120px; margin-left: 20px;">
	<img src="gma.jpg" style="width: 70px; margin-left: 20px;">
	<img src="js.png') }}" style="width: 70px; margin-left: 20px;">
	<img src="hs.jpg" style="width: 60px; margin-left: 20px;">
	<img src="ghani.JPG" style="width: 60px; margin-left: 20px;">
	<img src="ring.png') }}" style="width: 100px; margin-left: 20px;">
	<img src="usit.png') }}" style="width: 120px; margin-left: 20px;">
	<img src="creative.jpg" style="width: 80px; margin-left: 20px;">
	<img src="" style="width: 80px; margin-left: 20px;">
	<img src="" style="width: 100px; margin-left: 20px;">
</div> -->

  <div id="jssor_1"
    style="position:relative;margin:0 auto;top:0px;left:0px;width:980px;height:100px;overflow:hidden;visibility:hidden; background-color: white;">
    <!-- Loading Screen -->
    <div data-u="loading" class="jssorl-009-spin"
      style="position:absolute;top:0px;left:0px;width:100%;height:100%;text-align:center;background-color:rgba(0,0,0,0.7);">
      <img style="margin-top:-19px;position:relative;top:50%;width:38px;height:38px;" src="asset-fma/img/spin.svg" />
    </div>
    <div data-u="slides"
      style="cursor:default;position:relative;top:0px;left:0px;width:980px;height:100px;overflow:hidden;">
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/1.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/2.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/3.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/4.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/5.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/6.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/42.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/7.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/8.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/9.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/10.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/11.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/12.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/13.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/14.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/15.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/16.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/17.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/18.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/46.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/20.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/21.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/22.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/23.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/24.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/25.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/26.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/27.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/28.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/29.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/30.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/43.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/31.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/32.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/33.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/34.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/35.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/36.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/37.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/38.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/39.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/40.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/41.png') }}" />
      </div>

      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/44.png') }}" />
      </div>
      <div>
        <img data-u="image" src="{{ asset('/asset-fma/img/freeapp/icons/45.png') }}" />
      </div>


    </div>
  </div>

  <!-- <!-- #endregion  -->





  <!-- clients end -->
  <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
    <h5 style="color: #394071; margin-top: 15px; text-align: center;">We’re a friendly bunch</h5>
    <p style="text-align: center;font-size: 15px;margin-top: -5px;">We create projects for companies and startups with a
      passion for quality.</p>
  </div>
  <hr color="#fb7604" ; style="margin-top: 10px; width: 20%;">
  <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
    <p style="text-align: center;font-size: 15px; margin-top: -10px;"><img src="{{ asset('/asset-fma/img/freeapp/ww.ico')}}"
        style="height: 20px;"></i> +1 443 7764789</p>
    <p style="text-align: center;font-size: 15px; margin-top: -10px;">Email : Contact@digitechinfra.com</p>
    <p style="text-align: center;font-size: 15px; margin-top: -10px;">Address : Office # 19, 2nd Floor, United Trade Center, Gulshan-e-Iqbal Block 6, Karachi</p>
  </div>
  <!-- Solution part -->
  <!-- footer -->
  <!-- <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
	<nav class="navbar navbar-expand-lg " id="navbar1">
  <div class="col-md-5 col-lg-5 col-sm-6 col-xs-6"><img src="logo.png') }}"></div>
  <div class="col-md-7 col-lg-7 col-sm-6 col-xs-6">
  	<a href="https://www.facebook.com/engitechservices/" class="fa fa-facebook"></a>
  	<a href="#" class="fa fa-google"></a>
    <a href="https://www.linkedin.com/company/engitechservices/" class="fa fa-linkedin"></a>
    <a href="#" class="fa fa-instagram"></a>
  </div>
</nav>
</div>
  <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12" id="soldiv22">
    <div class="row">
      <div class="col-md-5 col-lg-5 col-sm-6 col-xs-6 d-none" style="margin-top: 15px;"><img src="{{ asset('/asset-fma/img/freeapp/logo.png') }}"
          style="width: 150px;"></div>
      <div class="col-md-12 col-lg-12 col-sm-6 col-xs-6 " style="margin-top: 5px; text-align: center;">
        <a href="https://www.facebook.com/engitechservices/" class="fa fa-facebook"
          style="height: 50px; width: 50px; margin-top: 5px;"></a>
        <a href="https://www.linkedin.com/company/engitechservices/" class="fa fa-linkedin"
          style="height: 50px; width: 50px; margin-top: 5px;"></a>
      </div>
    </div>
  </div>
  <!-- footer end -->

  <script type="text/javascript">
    jssor_1_slider_init = function () {

      var jssor_1_options = {
        $AutoPlay: 1,
        $Idle: 0,
        $SlideDuration: 5000,
        $SlideEasing: $Jease$.$Linear,
        $PauseOnHover: 4,
        $SlideWidth: 140,
        $Align: 0
      };

      var jssor_1_slider = new $JssorSlider$("jssor_1", jssor_1_options);

      /*#region responsive code begin*/

      var MAX_WIDTH = 580;

      function ScaleSlider() {
        var containerElement = jssor_1_slider.$Elmt.parentNode;
        var containerWidth = containerElement.clientWidth;

        if (containerWidth) {

          var expectedWidth = Math.min(MAX_WIDTH || containerWidth, containerWidth);

          jssor_1_slider.$ScaleWidth(expectedWidth);
        }
        else {
          window.setTimeout(ScaleSlider, 30);
        }
      }

      ScaleSlider();

      $Jssor$.$AddEvent(window, "load", ScaleSlider);
      $Jssor$.$AddEvent(window, "resize", ScaleSlider);
      $Jssor$.$AddEvent(window, "orientationchange", ScaleSlider);
      /*#endregion responsive code end*/
    };
  </script>

  <script type="text/javascript">
    function check() {
      var name = document.getElementById('name');
      var company = document.getElementById('company');
      var business = document.getElementById('business');
      var description = document.getElementById('description');
      if (name.value == "" || company.value == "" || business.value == "" || description.value == "") {
        alert("Field is empty");
        return false;
      }
      else {
        alert("Your message has been received and you will be contacted shortly.");
        true;
      }
    }

    $(function () {
      $(document).scroll(function () {
        var $nav = $(".navbar-fixed-top");
        $nav.toggleClass('scrolled', $(this).scrollTop() > $nav.height());
      });
    });
  </script>
  <script type="text/javascript">jssor_1_slider_init();</script>
</body>

</html>