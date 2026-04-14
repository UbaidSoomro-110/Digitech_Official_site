@extends('layout.app')

@section('main_content')
    <div class="section-body">
        <div class="card-header">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-success m-2">Back</a>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('admin.gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Input for updating gallery title -->
                            <div class="form-group">
                                <label for="title">Title</label>
                                <input type="text" id="title" name="title" value="{{ old('title', $gallery->title) }}" class="form-control" required>
                            </div>

                            <!-- Input for updating thumbnail -->
                            <div class="form-group">
                                <label for="thumbnail">Thumbnail</label>
                                <input type="file" id="thumbnail" name="thumbnail" class="form-control-file">
                                @error('thumbnail')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                                @if ($gallery->thumbnail)
                                    <img src="{{ asset($gallery->thumbnail) }}" alt="Thumbnail" class="img-thumbnail" style="max-width: 200px;">
                                @endif
                            </div>

                            <!-- Input for updating multiple images -->
                            <div class="form-group">
                                <label for="images">Images</label>
                                <input type="file" id="images" name="images[]" class="form-control-file" multiple>
                                @error('images.*')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                                @foreach ($images as $image)
                                    <img src="{{ asset($image) }}" alt="Gallery Image" class="img-thumbnail" style="max-width: 200px;">
                                @endforeach
                            </div>

                            <button type="submit" class="btn btn-primary">Update Gallery</button>
                        </form>

                        <!-- Existing Images Section -->
                        <div class="photos mt-3">
                            <form action="{{ route('admin.photos-delete', $gallery->id) }}" method="post">
                                @csrf
                                <div class="row g-2">
                                    @foreach ($images as $index => $image)
                                        <div class="col-lg-2 col-md-4 col-sm-6">
                                            <div class="item">
                                                <img class="w-100" src="{{ asset($image) }}" alt="Gallery Image"/>
                                            </div>
                                            <label>
                                                <input type="checkbox" name="id[]" value="{{ $index }}"> Delete
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                @if (!empty($images))
                                    <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('Are you sure you want to delete selected photos?')">Delete Selected</button>
                                @endif
                            </form>

                            <!-- Delete All Photos Button -->
                            @if (!empty($images))
                                <form action="{{ route('admin.photos-delete-all', $gallery->id) }}" method="post" class="mt-3 mb-3">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete all photos?')">Delete All Photos</button>
                                </form>
                            @else
                                <div class="container">
                                    <div class="row justify-content-between mt-3 mb-1">
                                        <h6 class="text-danger">No photos uploaded yet.</h6>
                                    </div>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
