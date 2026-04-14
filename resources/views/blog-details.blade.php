@php
    // Prepare SEO variables
    $seo_title = ($blog->meta_title ?? $blog->title) . ' | Digitech Infra';
    $seo_description = $blog->meta_description ?? Str::limit(strip_tags($blog->content), 160);

    // Dynamic Category and Canonical URL
    $category_slug = Str::slug($blog->category);
    $canonical_url = route('blog-details', [$category_slug, $blog->slug]);
@endphp

@section('title', $seo_title)

@section('meta_tags')
    <meta name="description" content="{{ $seo_description }}">
    <link rel="canonical" href="{{ $canonical_url }}">
    <meta property="og:title" content="{{ $seo_title }}">
    <meta property="og:description" content="{{ $seo_description }}">
    <meta property="og:image" content="{{ asset('uploads/blogs/' . $blog->image) }}">
    <meta property="og:url" content="{{ $canonical_url }}">
    <meta property="og:type" content="article">
    <meta name="twitter:card" content="summary_large_image">

    @if (!empty($blog->schema_tag))
        {!! $blog->schema_tag !!}
    @else
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "BlogPosting",
          "headline": "{{ $blog->title }}",
          "image": "{{ asset('uploads/blogs/'.$blog->image) }}",
          "author": {"@type": "Person", "name": "Qazi Nauman Mujahid"},
          "publisher": {"@type": "Organization", "name": "Digitech Infra"},
          "datePublished": "{{ $blog->created_at->toIso8601String() }}"
        }
        </script>
    @endif
@endsection

@include('header')

<!-- Load Fonts -->
<link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap"
    rel="stylesheet">

<style>
    :root {
        --brand-navy: #2B3690;
        --brand-sky: #66CCFF;
        --text-main: #334155;
    }

    body {
        font-family: 'Inter', sans-serif !important;
        background-color: #ffffff;
        color: var(--text-main);
    }

    /* Reading Progress Bar */
    #reading-progress {
        position: fixed;
        top: 0;
        left: 0;
        width: 0%;
        height: 4px;
        background: linear-gradient(to right, var(--brand-navy), var(--brand-sky));
        z-index: 10000;
    }

    /* Article Card Styling */
    .article-header {
        margin-top: -30px;
        background: white;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
        position: relative;
        z-index: 10;
        border: 1px solid #f1f5f9;
    }

    .main-post-title {
        color: var(--brand-navy);
        font-weight: 800;
        font-size: clamp(24px, 5vw, 42px);
        line-height: 1.2;
        margin: 20px 0;
        letter-spacing: -1px;
    }

    /* --- CONTENT TYPOGRAPHY FIX --- */
    /* --- CONTENT HEADING CONCEPTS --- */
    .post-content h1 {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--brand-navy);
        margin-top: 40px;
        margin-bottom: 20px;
    }

    .post-content h2 {
        font-size: 2.0rem;
        font-weight: 700;
        color: var(--brand-navy);
        margin-top: 35px;
        margin-bottom: 15px;
        border-left: 5px solid var(--brand-sky);
        padding-left: 15px;
    }

    .post-content h3 {
        font-size: 1.7rem;
        font-weight: 700;
        color: var(--brand-navy);
        margin-top: 30px;
        margin-bottom: 15px;
    }

    .post-content h4 {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--brand-navy);
        margin-top: 25px;
        margin-bottom: 10px;
    }

    .post-content h5,
    .post-content h6 {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--brand-navy);
        margin-top: 20px;
    }

    /* Paragraph spacing */
    .post-content p {
        margin-bottom: 1.5rem;
        line-height: 1.8;
    }

    /* List spacing */
    .post-content ul,
    .post-content ol {
        margin-bottom: 20px;
        padding-left: 20px;
    }

    /* Lists Styling */
    .post-content ul,
    .post-content ol {
        margin-bottom: 25px;
        padding-left: 25px;
    }

    .post-content li {
        margin-bottom: 10px;
    }

    /* Professional Dropcap */
    .post-content>p:first-of-type::first-letter {
        float: left;
        font-size: 75px;
        line-height: 60px;
        padding-top: 4px;
        padding-right: 12px;
        font-family: 'Playfair Display', serif;
        color: var(--brand-navy);
        font-weight: 700;
    }

    .post-content img {
        border-radius: 20px;
        margin: 30px 0;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        width: 100%;
    }

    /* --- AUTHOR CARD --- */
    .author-card-pro {
        background: var(--brand-navy);
        color: white;
        border-radius: 24px;
        padding: 40px;
        display: flex;
        gap: 30px;
        align-items: center;
        margin: 60px 0;
    }

    .author-img {
        width: 120px !important;
        height: 120px !important;
        min-width: 120px !important;
        min-height: 120px !important;
        border-radius: 50% !important;
        border: 4px solid var(--brand-sky);
        object-fit: cover !important;
        object-position: center 10% !important;
        flex-shrink: 0;
    }

    @media (max-width: 991px) {
        .article-header {
            margin-top: 20px;
            padding: 25px;
        }

        .author-card-pro {
            flex-direction: column;
            text-align: center;
        }
    }
</style>

<div id="reading-progress"></div>

<div class="wrapper">
    <!-- RESTORED BREADCRUMB BANNER -->
    <div class="container-fluid ban-back">
        <div class="row R-back">
            <p class="pro-H">Industry Insights</p>
            <p class="pro-crumb">
                <a class="heading-tags" href="{{ route('home') }}">Home</a>
                <i class="fa-solid fa-angles-right mx-2" style="color: #66CCFF; font-size: 12px;"></i>
                <a class="heading-tags" href="{{ route('blog') }}"> Blog </a>
                <i class="fa-solid fa-angles-right mx-2" style="color: #66CCFF; font-size: 12px;"></i>
                {{-- FIXED: Show Category Name directly instead of another detail link --}}
                <span class="heading-tags opacity-75"> {{ $blog->category }} </span>
            </p>
        </div>
    </div>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">

                <header class="article-header mb-5">
                    <span class="badge bg-info text-dark px-3 py-2 mb-3">{{ $blog->category }}</span>
                    <h1 class="main-post-title">{{ $blog->title }}</h1>
                    <div class="d-flex gap-4 text-muted small border-top pt-3">
                        <span><i class="fa-regular fa-user me-2 text-info"></i> Digitech Editorial</span>
                        <span><i class="fa-regular fa-calendar me-2 text-info"></i>
                            {{ $blog->created_at->format('M d, Y') }}</span>
                    </div>
                </header>

                <figure class="mb-5">
                    <img src="{{ asset('uploads/blogs/' . $blog->image) }}" class="img-fluid rounded-4 shadow-sm w-100"
                        style="max-height: 500px; object-fit: cover;" alt="{{ $blog->title }}">
                </figure>

                <!-- DYNAMIC CONTENT (With Headings Support) -->
                <article class="post-content">
                    {!! $blog->content !!}
                </article>

                <section class="author-card-pro shadow-lg">
                    <img src="{{ asset('img/nauman.png') }}" class="author-img" alt="Qazi Nauman">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: #fff;">Qazi Nauman Mujahid</h4>
                        <p class="text-info fw-bold mb-2">CEO • 30+ Years Global IT Experience</p>
                        <p class="opacity-90">Expert in high-scale tech infrastructure and digital transformation.
                            Driving global business growth through innovation.</p>
                    </div>
                </section>

                <nav class="text-center mt-5 pt-4 border-top">
                    <a href="{{ route('blog') }}" class="btn btn-navy text-white px-5 py-3 rounded-pill fw-bold shadow"
                        style="background: var(--brand-navy);">
                        <i class="fa-solid fa-arrow-left me-2"></i> EXPLORE ALL BLOGS
                    </a>
                </nav>

            </div>
        </div>
    </main>
</div>

<script>
    window.onscroll = function() {
        let winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        let height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        document.getElementById("reading-progress").style.width = (winScroll / height) * 100 + "%";
    };
</script>

@include('footer')
