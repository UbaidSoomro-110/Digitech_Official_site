@extends('layout.app')
@section('heading', 'Applied Candidates')
@section('main_content')

<div class="section-body mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-primary fw-bold">Recent Job Applications</h4>
                    <span class="badge bg-primary">{{ $applications->count() }} Total Applications</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="example1">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0">#</th>
                                    <th class="border-0">Candidate Details</th>
                                    <th class="border-0">Position</th>
                                    <th class="border-0">Applied Date</th>
                                    <th class="border-0 text-center">Resume</th>
                                    <th class="border-0 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($applications as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold text-dark">{{ $item->name }}</span>
                                            <small class="text-muted"><i class="fas fa-envelope me-1"></i> {{ $item->email }}</small>
                                            <small class="text-muted"><i class="fas fa-phone me-1"></i> {{ $item->phone }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-soft-info text-info p-2 px-3" style="background: #e0f4ff; color: #007bff; border-radius: 8px;">
                                            {{ $item->subject }}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-dark">{{ $item->created_at->format('d M, Y') }}</small><br>
                                        <small class="text-muted">{{ $item->created_at->diffForHumans() }}</small>
                                    </td>
                                    <td class="text-center">
                                        @if($item->file)
                                            <a href="{{ asset('assets/'.$item->file) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                                <i class="fas fa-file-download me-1"></i> View CV
                                            </a>
                                        @else
                                            <span class="text-danger small">No File</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <form id="candidate-delete-{{ $item->id }}" action="{{ route('admin.applied-delete', $item->id) }}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-light text-danger btn-sm rounded-circle"
                                                    onclick="confirmDelete({{ $item->id }})" title="Delete Application">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">No applications found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert Script -->
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Remove Application?',
            text: "This candidate's data and CV will be permanently deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#181F44',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('candidate-delete-' + id).submit();
            }
        })
    }

    // Success Alert
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Deleted!',
            text: "{{ session('success') }}",
            timer: 3000,
            showConfirmButton: false
        });
    @endif
</script>

<style>
    .table td {
        padding: 1rem 0.75rem;
        vertical-align: middle;
    }
    .btn-outline-primary:hover {
        background-color: #181F44;
        border-color: #181F44;
    }
    .badge {
        font-weight: 600;
        letter-spacing: 0.3px;
    }
</style>

@endsection
