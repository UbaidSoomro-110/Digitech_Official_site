@php
    // SEO for Listing Page
    $seo_title = 'Blog & Insights | Digitech Infra';
    $seo_description = 'Explore the latest trends in Web Development, Cloud Solutions, and Digital Strategy from the experts at Digitech Infra.';
@endphp

@section('title', $seo_title)
@section('meta_tags')
    <meta name="description" content="{{ $seo_description }}">
    <meta property="og:title" content="{{ $seo_title }}">
    <meta property="og:description" content="{{ $seo_description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
@endsection

@include('header')

<!-- SEO SCHEMA TAG START (DYNAMIC ITEM LIST) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "itemListElement": [
    @foreach ($blogs as $index => $blog)
    {
      "@type": "ListItem",
      "position": {{ $index + 1 }},
      {{-- FIXED: Added Category parameter to match new route --}}
      "url": "{{ route('blog-details', [\Illuminate\Support\Str::slug($blog->category), $blog->slug]) }}",
      "name": "{{ $blog->title }}"
    }@if(!$loop->last),@endif
    @endforeach
  ]
}
</script>
<!-- SEO SCHEMA TAG END -->

<!-- Load Font -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --brand-navy: #2B3690;
        --brand-sky: #66CCFF;
        --soft-bg: #F8FAFF;
        --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    body {
        font-family: 'Inter', sans-serif !important;
        background-color: var(--soft-bg);
        overflow-x: hidden;
    }

    /* --- PROFESSIONAL BLOG CONTENT AREA --- */
    .blog-content-wrapper {
        padding: 80px 0;
    }

    .section-tagline {
        color: var(--brand-sky);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 13px;
        margin-bottom: 10px;
        display: block;
    }

    .section-main-title {
        color: var(--brand-navy);
        font-weight: 800;
        font-size: clamp(28px, 4vw, 36px);
        margin-bottom: 40px;
    }

    /* Featured Card */
    .featured-article {
        background: #ffffff;
        border-radius: 30px;
        overflow: hidden;
        display: flex;
        box-shadow: 0 20px 60px rgba(43, 54, 144, 0.08);
        margin-bottom: 50px;
        border: 1px solid rgba(255, 255, 255, 0.5);
        transition: var(--transition);
    }

    .featured-article:hover {
        transform: translateY(-5px);
        box-shadow: 0 30px 70px rgba(43, 54, 144, 0.12);
    }

    .featured-img-wrap {
        flex: 1.2;
        min-height: 400px;
        position: relative;
        overflow: hidden;
    }

    .featured-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 1.5s ease;
    }

    .featured-article:hover .featured-img-wrap img {
        transform: scale(1.08);
    }

    .featured-text-wrap {
        flex: 1;
        padding: 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    /* Post Cards */
    .post-card-pro {
        background: #ffffff;
        border-radius: 20px;
        border: none;
        height: 100%;
        transition: var(--transition);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .post-card-pro:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 45px rgba(43, 54, 144, 0.1);
    }

    .post-card-img-wrap {
        height: 240px;
        overflow: hidden;
    }

    .post-card-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.8s ease;
    }

    .post-card-pro:hover .post-card-img-wrap img {
        transform: scale(1.1);
    }

    .post-card-body {
        padding: 30px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .post-category {
        color: var(--brand-sky);
        font-weight: 800;
        font-size: 11px;
        text-transform: uppercase;
        margin-bottom: 12px;
        display: block;
        letter-spacing: 1px;
    }

    .post-title {
        color: var(--brand-navy);
        font-weight: 700;
        font-size: 20px;
        line-height: 1.4;
        margin-bottom: 15px;
    }

    /* Sidebar Widgets */
    .sidebar-widget-pro {
        background: #ffffff;
        border-radius: 24px;
        padding: 35px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.02);
        border: 1px solid #f1f5f9;
    }

    .widget-title {
        color: var(--brand-navy);
        font-weight: 800;
        font-size: 18px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .widget-title::after {
        content: '';
        flex: 1;
        height: 2px;
        background: var(--soft-bg);
    }

    .cat-link-pro {
        display: flex;
        justify-content: space-between;
        color: #475569;
        text-decoration: none !important;
        padding: 12px 0;
        font-weight: 600;
        transition: 0.3s;
        border-bottom: 1px solid #f8fafc;
    }

    .cat-link-pro:hover {
        color: var(--brand-navy);
        padding-left: 8px;
    }

    .cta-sidebar-card {
        background: linear-gradient(135deg, var(--brand-navy) 0%, #1a235a 100%);
        border-radius: 24px;
        padding: 40px 30px;
        color: #ffffff;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    /* --- PROFESSIONAL PAGINATION DESIGN --- */
    .pagination-wrapper {
        margin-top: 60px;
        display: flex;
        justify-content: center;
    }

    /* Target standard Bootstrap/Laravel Pagination tags */
    .pagination {
        display: flex;
        gap: 10px;
        border: none;
    }

    .pagination .page-item .page-link {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px !important;
        /* Premium rounded corners */
        border: 1px solid #e2e8f0;
        background-color: #ffffff;
        color: var(--brand-navy);
        font-weight: 700;
        font-size: 15px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.04);
    }

    /* Active State */
    .pagination .page-item.active .page-link {
        background-color: var(--brand-navy) !important;
        border-color: var(--brand-navy) !important;
        color: #ffffff !important;
        box-shadow: 0 10px 20px rgba(43, 54, 144, 0.2);
    }

    /* Hover State */
    .pagination .page-item .page-link:hover:not(.active) {
        background-color: var(--brand-sky);
        border-color: var(--brand-sky);
        color: var(--brand-navy);
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(102, 204, 255, 0.3);
    }

    /* Disabled/Arrow State */
    .pagination .page-item.disabled .page-link {
        opacity: 0.5;
        background-color: #f8fafc;
        border-color: #edf2f7;
    }

    /* Fix for Laravel default SVG icons if they appear too large */
    .pagination svg {
        width: 20px;
        height: 20px;
    }

    @media (max-width: 991px) {
        .featured-article {
            flex-direction: column;
        }

        .featured-img-wrap {
            min-height: 300px;
        }

        .featured-text-wrap {
            padding: 40px 30px;
        }
    }
</style>

<div class="wrapper">
    <!-- RESTORED BREADCRUMB BANNER -->
    <div class="container-fluid ban-back">
        <div class="row R-back">
            <p class="pro-H">Blogs</p>
            <p class="pro-crumb">
                <a class="heading-tags" href="{{ route('home') }}">Home </a>
                <i class="fa-solid fa-angles-right mx-2" style="color: #66CCFF; font-size: 12px;"></i>
                <span class="heading-tags">Insights</span>
            </p>
        </div>
    </div>

    <main class="blog-content-wrapper">
        <div class="container">
            @if ($blogs->count() > 0)
                <div class="row g-lg-5 g-4">

                    <!-- LEFT CONTENT: POSTS -->
                    <div class="col-lg-8">
                        <span class="section-tagline">Global Perspectives</span>
                        <h2 class="section-main-title">Digital Strategy & Intelligence</h2>

                        @php $featured = $blogs->first(); @endphp
                        <!-- Featured Article (Latest) -->
                        <article class="featured-article">
                            <div class="featured-img-wrap">
                                <img src="{{ asset('uploads/blogs/' . $featured->image) }}"
                                    alt="{{ $featured->title }}">
                            </div>
                            <div class="featured-text-wrap">
                                <span class="post-category">
                                    <a href="{{ route('blog', ['category' => $featured->category]) }}"
                                        style="color: inherit; text-decoration: none;">
                                        {{ $featured->category }}
                                    </a>
                                </span>
                                <h2 class="fw-800 mb-3" style="color: var(--brand-navy); font-size: 28px;">
                                    {{-- FIXED LINK: Added Category Slug --}}
                                    <a href="{{ route('blog-details', [\Illuminate\Support\Str::slug($featured->category), $featured->slug]) }}"
                                        style="color: inherit; text-decoration: none;">{{ $featured->title }}</a>
                                </h2>
                                <p class="text-muted mb-4">{{ \Illuminate\Support\Str::limit(strip_tags($featured->content), 160) }}</p>
                                <div class="d-flex align-items-center justify-content-between">
                                    {{-- FIXED LINK: Added Category Slug --}}
                                    <a href="{{ route('blog-details', [\Illuminate\Support\Str::slug($featured->category), $featured->slug]) }}"
                                        class="btn btn-primary px-4 py-2 rounded-3 shadow"
                                        style="background: var(--brand-navy); border: none; font-weight: 600;">Read
                                        More</a>
                                    <span
                                        class="small text-muted fw-bold">{{ $featured->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </article>

                        <!-- Blog Grid (Looping the rest) -->
                        <div class="row g-4">
                            @foreach ($blogs->skip(1) as $blog)
                                <div class="col-md-6">
                                    <div class="post-card-pro">
                                        <div class="post-card-img-wrap">
                                            <img src="{{ asset('uploads/blogs/' . $blog->image) }}"
                                                alt="{{ $blog->title }}">
                                        </div>
                                        <div class="post-card-body">
                                            <span class="post-category">
                                                <a href="{{ route('blog', ['category' => $blog->category]) }}"
                                                    style="color: inherit; text-decoration: none;">
                                                    {{ $blog->category }}
                                                </a>
                                            </span>
                                            <h3 class="post-title">
                                                {{-- FIXED LINK: Added Category Slug --}}
                                                <a href="{{ route('blog-details', [\Illuminate\Support\Str::slug($blog->category), $blog->slug]) }}"
                                                    style="color: inherit; text-decoration: none;">{{ $blog->title }}</a>
                                            </h3>
                                            <p class="text-muted small mb-4">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 100) }}</p>
                                            {{-- FIXED LINK: Added Category Slug --}}
                                            <a href="{{ route('blog-details', [\Illuminate\Support\Str::slug($blog->category), $blog->slug]) }}"
                                                class="text-brand-navy fw-800 text-decoration-none small mt-auto">VIEW
                                                DETAILS <i class="fa-solid fa-arrow-right-long ms-2"></i></a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Dynamic Pagination -->
                        <div class="pagination-wrapper">
                            {{ $blogs->appends(request()->query())->links() }}
                        </div>
                    </div>

                    <!-- RIGHT CONTENT: SIDEBAR -->
                    <aside class="col-lg-4">
                        <div class="sticky-top" style="top: 110px; z-index: 10;">
                            <!-- Search Widget -->
                            <div class="sidebar-widget-pro">
                                <h5 class="widget-title">Search Hub</h5>
                                <form action="{{ route('blog') }}" method="GET">
                                    <div class="input-group bg-light rounded-pill p-1 border">
                                        <input type="text" name="search"
                                            class="form-control border-0 bg-transparent ps-3"
                                            placeholder="Search keywords..." value="{{ request('search') }}">
                                        <button type="submit"
                                            class="btn btn-navy rounded-circle text-white d-flex align-items-center justify-content-center"
                                            style="background: var(--brand-navy); width: 40px; height: 40px;"><i
                                                class="fa-solid fa-magnifying-glass"></i></button>
                                    </div>
                                </form>
                            </div>

                            <!-- Expertise Areas Widget -->
                            <div class="sidebar-widget-pro">
                                <h5 class="widget-title">Expertise Areas</h5>
                                <nav class="d-flex flex-column">
                                    <a href="{{ route('blog') }}"
                                        class="cat-link-pro {{ !request('category') ? 'text-primary fw-bold' : '' }}">
                                        <span>All Categories</span>
                                    </a>

                                    @foreach ($categories as $cat)
                                        <a href="{{ route('blog', ['category' => $cat->name]) }}"
                                            class="cat-link-pro {{ request('category') == $cat->name ? 'text-primary fw-bold' : '' }}">
                                            <span>{{ $cat->name }}</span>
                                            @php
                                                $count = \App\Models\Blog::where('category', $cat->name)->count();
                                            @endphp
                                            <span
                                                class="badge rounded-pill bg-light text-dark border">{{ $count }}</span>
                                        </a>
                                    @endforeach
                                </nav>
                            </div>

                            <!-- Download CTA Widget -->
                            <div class="cta-sidebar-card shadow-lg">
                                <i class="fa-solid fa-file-contract mb-3 display-5"
                                    style="color: var(--brand-sky);"></i>
                                <h4 class="fw-bold mb-3">Company Capability</h4>
                                <p class="small opacity-75 mb-4">Detailed breakdown of our 12-year journey and
                                    award-winning infrastructure solutions.</p>
                                <a href="#" class="btn btn-info w-100 fw-bold py-3 rounded-pill shadow"
                                    style="background: var(--brand-sky); color: var(--brand-navy); border:none;">
                                    <i class="fa-solid fa-download me-2"></i> DOWNLOAD PROFILE
                                </a>
                            </div>
                        </div>
                    </aside>

                </div>
            @else
                <div class="text-center py-5">
                    <h3 class="text-muted">No blogs published yet.</h3>
                    <a href="{{ route('home') }}" class="btn btn-primary mt-3">Return Home</a>
                </div>
            @endif
        </div>
    </main>
</div>

@include('footer')
