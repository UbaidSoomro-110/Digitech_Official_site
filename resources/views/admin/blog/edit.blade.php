@extends('layout.app')
@section('heading', 'Edit Blog')
@section('button')
    <a href="{{ route('admin.blog-index') }}" class="btn btn-primary">Back to List</a>
@endsection

@section('main_content')

    <style>
        /* 1. Summernote Dropdown Visibility Fix */
        /* Aksar Bootstrap 5 Summernote ke dropdown ko hide kar deta hai */
        .note-editor .dropdown-toggle::after {
            display: inline-block !important;
            margin-left: 0.255em !important;
            vertical-align: 0.255em !important;
            content: "" !important;
            border-top: 0.3em solid !important;
            border-right: 0.3em solid transparent !important;
            border-bottom: 0 !important;
            border-left: 0.3em solid transparent !important;
        }

        .note-editor .note-dropdown-menu {
            padding: 10px !important;
        }

        /* Dropdown dikhane ke liye logic */
        .note-editor .show .note-dropdown-menu {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
            background: #fff !important;
            border: 1px solid #ccc !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
            z-index: 10001 !important;
        }

        .note-dropdown-item h1,
        .note-dropdown-item h2,
        .note-dropdown-item h3 {
            color: #333 !important;
            margin: 5px 0 !important;
            cursor: pointer !important;
        }

        /* Heading sizes inside the dropdown for visual help */
        .note-dropdown-item[data-value="h1"] {
            font-size: 24px;
            font-weight: bold;
        }

        .note-dropdown-item[data-value="h2"] {
            font-size: 20px;
            font-weight: bold;
        }

        .note-dropdown-item[data-value="h3"] {
            font-size: 18px;
            font-weight: bold;
        }
    </style>
    <div class="container-fluid mt-4">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.blog-update', $blog->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group mb-3">
                                <label>Blog Title *</label>
                                <input type="text" name="title" class="form-control" value="{{ $blog->title }}"
                                    required>
                            </div>
                            <div class="form-group mb-3">
                                <label>Content *</label>
                                <!-- Snote ID use karenge conflict rokne ke liye -->
                                <textarea name="content" id="blog_editor" class="form-control snote">{{ old('content', $blog->content ?? '') }}</textarea>
                            </div>

                            <!-- SEO SECTION (Added to match Create Layout) -->
                            <div class="card card-primary mt-4">
                                <div class="card-header bg-light border-bottom">
                                    <h5 class="mb-0 text-primary">SEO & Meta Settings</h5>
                                </div>
                                <div class="card-body">
                                    <!-- EDIT SLUG -->
                                    <div class="form-group mb-3">
                                        <label class="fw-bold">URL Slug</label>
                                        <input type="text" name="slug" class="form-control"
                                            value="{{ old('slug', $blog->slug) }}">
                                        <small class="text-danger">Warning: Changing this will break old shared links of
                                            this blog!</small>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Meta Title</label>
                                        <input type="text" name="meta_title" class="form-control"
                                            value="{{ old('meta_title', $blog->meta_title) }}"
                                            placeholder="SEO Title for Google Search">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Meta Description</label>
                                        <textarea name="meta_description" class="form-control" rows="3" placeholder="Brief summary for search engines">{{ old('meta_description', $blog->meta_description) }}</textarea>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="fw-bold">Schema Tag (JSON-LD Script)</label>
                                        <textarea name="schema_tag" class="form-control text-monospace" rows="15"
                                            style="font-family: 'Courier New', Courier, monospace; background-color: #f8f9fa; height: 300px; resize: vertical;"
                                            placeholder='<script type="application/ld+json">...</script>'>{{ old('schema_tag', $blog->schema_tag) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label>Category *</label>
                                <select name="category" class="form-control" required>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->name }}"
                                            {{ $blog->category == $cat->name ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label>Current Image</label>
                                <div class="mb-2 text-center">
                                    <img src="{{ asset('uploads/blogs/' . $blog->image) }}" alt="Current Blog"
                                        width="100%" class="rounded border shadow-sm"
                                        style="max-height: 250px; object-fit: cover;">
                                </div>
                                <label>Change Featured Image (Optional)</label>
                                <input type="file" name="image" class="form-control">
                                <small class="text-muted">Recommended: 1200x800px</small>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-success btn-block w-100 mt-4">Update Blog</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // 1. Conflict Fix: Pehle check karein agar TinyMCE is textarea ko kharab kar raha hai
            if (typeof tinymce !== 'undefined') {
                tinymce.remove('#blog_editor');
            }

            // 2. Summernote Initialization with explicit Heading tags
            if ($('.snote').length) {
                $('.snote').summernote({
                    height: 400,
                    placeholder: 'Type your content... Highlight text to change into Heading (H1, H2)',
                    toolbar: [
                        ['style', ['style']], // Ye Heading Dropdown hai
                        ['font', ['bold', 'underline', 'italic', 'clear']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture', 'video']],
                        ['view', ['fullscreen', 'codeview']]
                    ],
                    // Headings specify karna zaroori hai
                    styleTags: [
                        'p',
                        {
                            title: 'Blockquote',
                            tag: 'blockquote',
                            className: 'blockquote',
                            value: 'blockquote'
                        },
                        'pre', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'
                    ],
                    // Bootstrap 5 dropdown behavior fix
                    callbacks: {
                        onInit: function() {
                            $('.note-editor [data-toggle="dropdown"]').each(function() {
                                $(this).attr('data-bs-toggle', 'dropdown');
                            });
                        }
                    }
                });
            }
        });
    </script>
@endsection
