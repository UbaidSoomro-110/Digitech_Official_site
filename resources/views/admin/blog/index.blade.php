@extends('layout.app')
@section('heading', 'Manage Blogs')
@section('button')
    <a href="{{ route('admin.blog-create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Blog</a>
@endsection

@section('main_content')
    <div class="container-fluid mt-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="example1">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($blogs as $blog)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <img src="{{ asset('uploads/blogs/' . $blog->image) }}" width="80px"
                                            class="rounded">
                                    </td>
                                    <td>{{ $blog->title }}</td>
                                    <td><span class="badge badge-info">{{ $blog->category }}</span></td>
                                    <td>
                                        <a href="{{ route('admin.blog-edit', $blog->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <!-- Unique ID for the form and a special class for the button -->
                                        <form id="delete-form-{{ $blog->id }}"
                                            action="{{ route('admin.blog-delete', $blog->id) }}" method="post"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm"
                                                onclick="confirmDelete({{ $blog->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2B3690', // Your brand navy
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
@endsection
