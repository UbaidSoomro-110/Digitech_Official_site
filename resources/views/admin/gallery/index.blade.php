@extends('layout.app')

@section('heading', 'Gallery')

@section('button')
    <a href="{{ route('admin.gallery-create') }}" class="btn btn-success">Add Images</a>
@endsection

@section('main_content')

    <div class="container mt-4">

        <div class="card">

            <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">

                    <table class="table">

                        <thead>

                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>

                        </thead>

                        <tbody>

                            @if($gallerys->isEmpty())

                                <tr>
                                    <td colspan="3">No images found</td>
                                </tr>

                            @else

                                @foreach($gallerys as $index => $gallery)

                                    @php
                                        $images = json_decode($gallery->images, true);
                                    @endphp

                                    <tr>

                                        <td>{{ $index + 1 }}</td>

                                        <td>

                                            @foreach($images as $image)

                                                <img src="{{ asset($image) }}" width="100px" height="100px" style="margin-right:10px;">

                                            @endforeach

                                        </td>

                                        <td class="d-flex gap-3">

                                            <a href="{{ route('admin.gallery-edit', $gallery->id) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('admin.gallery-delete', $gallery->id) }}" method="post">

                                                @csrf
                                                @method('DELETE')

                                                <button onclick="return confirm('Are you sure you want to delete this project?');"
                                                    class="btn btn-danger btn-sm">

                                                    <i class="fas fa-trash"></i>

                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                @endforeach

                            @endif

                        </tbody>

                    </table>

                    <div class="d-flex justify-content-center">
                        {{ $gallerys->links() }}
                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection