@include('header') {{-- Assuming you have a layout file named 'app.blade.php' --}}

<div class="container-fluid ban-back">
    <div class="row R-back" style="margin: 0;">
        <p class="pro-H">Gallery</p>
        <p class="pro-crumb"><a class="heading-tags" href="/">Home </a> <i class="fa-solid fa-angles-right" style="color: #66CCFF;"></i><a class="heading-tags" href=""> Gallery </a></p>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1 class="text-center p-5">{{ $gallery->title }}</h1>

            {{-- Display Images --}}
            <div class="row">
                @foreach($images as $image)
                <div class="col-md-4 mb-4">
                    <a href="{{ asset($image) }}" target="_blank" rel="noopener noreferrer">
                        <img src="{{ asset($image) }}" alt="Gallery Image" class="img-fluid" style="height: 300px;">
                    </a>
                </div>
                @endforeach
            </div>

            {{-- Display Videos --}}
            @if ($videos && count($videos) > 0)
                <div class="row mt-4">
                    @foreach($videos as $video)
                        <div class="col-md-4 mb-4 m-auto">
                            <video controls style="width: 100%;">
                                <source src="{{ asset($video) }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</div>
@include('footer')