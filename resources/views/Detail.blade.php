@include('header')

          
          <div class="wrapper">
    <div class="container-fluid ban-back">
        <div class="row R-back">
            <p class="pro-H">{{$ser->service_name}}</p>
            <p class="pro-crumb"><a class="heading-tags" href="/">Home </a> <i class="fa-solid fa-angles-right"
                    style="color: #66CCFF;"></i> <a class="heading-tags" href=""> {{$ser->service_name}}</a></p>
        </div>
    </div>
    <!-- banner end -->


          <div class="container mt-4 mb-4">
          <div class="row">
            
            <div class="col-sm-12 mt-4 p-3">
              <h4 class="man-H">{{$ser->service_name}}</h4>
              <p class="man-T">{{$ser->long_description}}

               

               </p>
            </div>
          </div>
        </div>
      
        
        
@include('footer')