@extends('layout.app')

@section('heading', 'Gallery Content')

@section('main_content')
    <div class="section-body">
        <div class="card-header">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-success m-2">Back</a>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('admin.gallery-store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="title">Title</label>
                                <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="thumbnail">Thumbnail Image</label>
                                <input type="file" name="thumbnail" id="thumbnail" class="form-control-file" required>
                            </div>

                            <div class="form-group">
                                <label for="images">Images</label>
                                <input type="file" name="images[]" id="images" class="form-control-file" multiple>
                            </div>
                            <div class="form-group">
                                <label for="videos">Videos</label>
                                <input type="file" name="videos[]" id="videos" class="form-control-file" multiple accept="video/*">
                            </div>
                            <button type="submit">Upload</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
