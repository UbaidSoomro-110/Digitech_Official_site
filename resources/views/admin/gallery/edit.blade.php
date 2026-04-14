@extends('layout.app')

@section('heading','Edit Gallery')

@section('button')
<a href="{{ route('admin.gallery-index') }}" class="btn btn-primary">Back</a>
@endsection

@section('main_content')

<div class="container mt-4">

<div class="card">

<div class="card-body">

<form action="{{ route('admin.gallery.update',$gallery->id) }}" method="POST" enctype="multipart/form-data">

@csrf
@method('PUT')

<div class="mb-3">
<label>Title</label>
<input type="text" name="title" value="{{ $gallery->title }}" class="form-control">
</div>

<div class="mb-3">
<label>Change Thumbnail</label>
<input type="file" name="thumbnail" class="form-control">
</div>

<div class="mb-3">
<label>Add More Images</label>
<input type="file" name="images[]" multiple class="form-control">
</div>

<div class="mb-3">
<label>Existing Images</label>
<br>

@foreach($images as $img)

<img src="{{ asset($img) }}" width="100" style="margin:5px">

@endforeach

</div>

<button class="btn btn-success">Update Gallery</button>

</form>

</div>
</div>
</div>

@endsection