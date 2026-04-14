@include('header')

<div class="container-fluid ban-back">
    <div class="row R-back" style="margin: 0;">
        <p class="pro-H">Gallery</p>
        <p class="pro-crumb"><a class="heading-tags" href="/">Home </a> <i class="fa-solid fa-angles-right" style="color: #66CCFF;"></i><a class="heading-tags" href=""> Gallery </a></p>
    </div>
</div>



<div class="container">
    @if($galleries->isEmpty())
        <p>No images found</p>
    @else
        <div class="container service-width pt-md-5 pb-md-5 mb-5">
            <div class="row pt-md-5">
                @foreach($galleries as $gallery)
                <div class="col-lg-4 col-md-4 col-12 mb-md-4 mb-3 m-auto">
                    <div class="card c33 h-100">
                        @if ($gallery->thumbnail)
                        <a href="{{ route('gallery.show', $gallery->id) }}">
                            <img src="{{ asset($gallery->thumbnail) }}" alt="Thumbnail" height="200px" width="100%" class="card-img-top">
                        </a>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title ">{{ $gallery->title }}</h5>
                            <hr class="hr-sets">
                            <a href="{{ route('gallery.show', $gallery->id) }}" class="btn btn-primary mt-4 m-auto">View</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    @endif
</div>



@include('footer')