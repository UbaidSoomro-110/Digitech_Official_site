@extends('layout.app')
@section('heading', 'Manage Testimonials')

@section('main_content')
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-radius: 15px 15px 0 0;">
                    <div>
                        <h5 class="mb-0 fw-bold text-dark">Learner Testimonials</h5>
                        <p class="text-muted small mb-0">Manage and moderate reviews submitted by learners.</p>
                    </div>
                    <span class="badge rounded-pill bg-primary px-3 py-2">
                        {{ $testimonials->count() }} Total Reviews
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light text-uppercase">
                                <tr>
                                    <th class="ps-4" style="font-size: 0.75rem; font-weight: 700; color: #6c757d;">User Identity</th>
                                    <th style="font-size: 0.75rem; font-weight: 700; color: #6c757d;">Learner Feedback</th>
                                    <th style="font-size: 0.75rem; font-weight: 700; color: #6c757d;">Rating</th>
                                    <th style="font-size: 0.75rem; font-weight: 700; color: #6c757d;">Status</th>
                                    <th class="text-end pe-4" style="font-size: 0.75rem; font-weight: 700; color: #6c757d; width: 220px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($testimonials as $item)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="position-relative">
                                                    <img src="{{ asset('img/learners/' . ($item->avatar ?? 'default.png')) }}"
                                                         class="rounded-circle" width="50" height="50"
                                                         style="object-fit: cover; border: 2px solid #f0f3f7;">
                                                </div>
                                                <div class="ms-3">
                                                    <div class="fw-bold text-dark mb-0">{{ $item->name }}</div>
                                                    <div class="text-primary small fw-semibold">{{ $item->designation }}</div>
                                                    <div class="text-muted" style="font-size: 0.7rem;"><i class="fas fa-building me-1"></i>{{ $item->company }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-muted" style="max-width: 320px; font-size: 0.85rem; line-height: 1.5; font-style: italic;">
                                                "{{ Str::limit($item->content, 150) }}"
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex text-warning">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i class="{{ $i <= $item->rating ? 'fas' : 'far' }} fa-star" style="font-size: 0.8rem; margin-right: 2px;"></i>
                                                @endfor
                                            </div>
                                        </td>
                                        <td>
                                            @if($item->status == 1)
                                                <span class="badge-custom badge-live">
                                                    <span class="dot bg-success"></span> Live
                                                </span>
                                            @else
                                                <span class="badge-custom badge-pending">
                                                    <span class="dot bg-warning"></span> Pending
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="d-flex justify-content-end align-items-center gap-2">
                                                <!-- Toggle Approval -->
                                                @if($item->status == 1)
                                                    <a href="{{ route('admin.testimonial-toggle', $item->id) }}"
                                                       class="btn btn-action btn-primary" title="Hide from Website">
                                                        <i class="fas fa-eye-slash"></i>
                                                    </a>
                                                @else
                                                    <a href="{{ route('admin.testimonial-toggle', $item->id) }}"
                                                       class="btn btn-action btn-success" title="Approve & Publish">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                @endif

                                                <!-- Delete -->
                                                <form id="delete-form-{{ $item->id }}"
                                                      action="{{ route('admin.testimonial-delete', $item->id) }}"
                                                      method="post" class="m-0">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-action btn-danger"
                                                        onclick="confirmDelete({{ $item->id }})" title="Delete Review">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">No testimonials found in database.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Custom Modern Badges */
        .badge-custom {
            display: inline-flex;
            align-items: center;
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-live { background: #e8fadf; color: #2d7a12; }
        .badge-pending { background: #fff8dd; color: #92720e; }

        .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            margin-right: 6px;
            display: inline-block;
        }

        /* Action Buttons */
        .btn-action {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            padding: 0;
            transition: all 0.3s;
            border: none;
        }
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0,0,0,0.1);
        }
        .btn-secondary { background: #f1f5f9; color: #475569; }
        .btn-secondary:hover { background: #e2e8f0; color: #1e293b; }

        /* Table Cleanups */
        .table thead th { border-bottom: none; }
        .table tbody td { border-bottom: 1px solid #f1f5f9; }
        .table-hover tbody tr:hover { background-color: #f8fafc !important; }

        /* Gap utility for old bootstrap */
        .gap-2 { gap: 0.5rem; }
    </style>

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This testimonial will be removed permanently.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2B3690',
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel',
                borderRadius: '15px'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
@endsection
