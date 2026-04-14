@extends('layout.app')
@section('heading', 'Manage Categories')
@section('main_content')
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h4>Add Category</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.category-store') }}" method="post">
                        @csrf
                        <input type="text" name="name" class="form-control mb-3" placeholder="Category Name" required>
                        <button type="submit" class="btn btn-primary w-100">Save Category</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $cat)
                                <tr>
                                    <td>{{ $cat->name }}</td>
                                    <td>
                                        <form id="cat-delete-{{ $cat->id }}"
                                            action="{{ route('admin.category-delete', $cat->id) }}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm"
                                                onclick="deleteCategory({{ $cat->id }})">Delete</button>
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
        function deleteCategory(id) {
            Swal.fire({
                title: 'Delete Category?',
                text: "This may affect blogs using this category!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2B3690',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete!'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('cat-delete-' + id).submit();
                }
            })
        }
    </script>
@endsection
