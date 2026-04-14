@extends('layout.app')

@section('heading','Add Gallery')

@section('button')
<a href="{{ route('admin.gallery-index') }}" class="btn btn-primary">Back</a>
@endsection

@section('main_content')

<div class="container mt-4">

<div class="card">

<div class="card-body">

<form action="{{ route('admin.gallery-store') }}" method="POST" enctype="multipart/form-data">

@csrf

<div class="mb-3">
<label>Title</label>
<input type="text" name="title" class="form-control" required>
</div>

<div class="mb-3">
<label>Thumbnail</label>
<input type="file" name="thumbnail" class="form-control" required>
</div>

<div class="mb-3">
<label>Images</label>
<input type="file" name="images[]" multiple class="form-control">
</div>

<div class="mb-3">
<label>Videos</label>
<input type="file" name="videos[]" multiple class="form-control">
</div>

<button class="btn btn-success">Upload Gallery</button>

</form>

</div>
</div>
</div>

@endsection