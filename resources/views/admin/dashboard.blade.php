<link rel="shortcut icon" href="/assets/images/eduvanta-favicon.png" type="image/x-icon">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

@extends('layout.master')

@section('content')
    <div class="container-fluid p-4" style="margin-left:250px; background:#F3F4F6; height: 90vh; width: auto; gap: 1.5rem; ">
        {{-- <div class="bg-white rounded-4 p-3 mb-4 d-flex justify-content-between align-items-center shadow-sm">
            <input class="form-control w-25 rounded-pill" placeholder="Search task">
            <div class="d-flex align-items-center gap-3">
                <img src="https://i.pravatar.cc/40" class="rounded-circle">
                <div> 
                    <div class="fw-semibold">Totok Michael</div>
                    <small class="text-muted">tmichael20@mail.com</small>
                </div>
            </div>
        </div> --}}
        <div class="row g-4 mb-4" style="justify-content: center; display: flex; gap: 1.5rem;">
            <div style="width: 20rem">
                <div class="p-4 rounded-4 shadow-sm" style="border: 3px solid #1E3A8A; border-radius: 1rem; color: #1E3A8A;">
                    <div><strong>Current Users</strong></div>
                    <h2 class="fw-bold" style="color: #14B8A6; text-shadow: 0 0.25rem 0.25rem rgba(0, 0, 0, 0.075);"><strong>{{ $totalUsers }}</strong></h2>
                    <small class="text-muted">Increased from last month</small>
                </div>
            </div>
            <div style="width: 20rem">
                <div class="p-4 rounded-4 shadow-sm" style="border: 3px solid #1E3A8A; border-radius: 1rem; color: #1E3A8A;">
                    <div><strong>Current Courses</strong></div>
                    <h2 class="fw-bold" style="color: #14B8A6; text-shadow: 0 0.25rem 0.25rem rgba(0, 0, 0, 0.075);"><strong>{{ $totalCourses }}</strong></h2>
                    <small class="text-muted">Increased from last month</small>
                </div>
            </div>
            <div style="width: 20rem">
                <div class="p-4 rounded-4 shadow-sm" style="border: 3px solid #1E3A8A; border-radius: 1rem; color: #1E3A8A;">
                    <div><strong>Current Lessons</strong></div>
                    <h2 class="fw-bold" style="color: #14B8A6; text-shadow: 0 0.25rem 0.25rem rgba(0, 0, 0, 0.075);"><strong>{{ $totalLessons }}</strong></h2>
                    <small class="text-muted">Increased from last month</small>
                </div>
            </div>
        </div>

        <h3 class="p-3 rounded-4" style="color: #FFBF00; text-shadow: 0 0.25rem 0.25rem rgba(0, 0, 0, 0.075);"><strong>Recent Users</strong></h3>

        <div class="card shadow-sm rounded-4" style="justify-content: center;">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                {{-- <th class="text-end"></th> --}}
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td class="fw-semibold">{{ $user->name }}</td>
                                <td class="text-muted">{{ $user->email }}</td>
                                <td>
                                    @if($user->role == 'admin')
                                        <span class="badge bg-danger">Admin</span>
                                    @else
                                        <span class="badge bg-primary">User</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->status == 'active')
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                {{-- <td class="text-end">
                                    <form action="{{ route('users.delete',$user->id) }}" method="POST" onsubmit="return confirm('Delete this user?')" class="d-inline delete-form"> @csrf @method('DELETE') <button class="btn btn-sm btn-link text-danger p-0" style="font-size: 1.25rem;"> <i class="bi bi-trash fs-5"></i> </button> </form>
                                </td> --}}
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- <div class="modal fade" id="deleteModal{{ $user->id }}" tabindex="-1"> <div class="modal-dialog modal-dialog-centered"> <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Delete User</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
            Are you sure you want to delete {{ $user->name }} ?
        </div>

        <div class="modal-footer">

            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            Cancel
            </button>

            <form action="/users/{{ $user->id }}" method="POST">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger">Yes, Delete</button>
            </form>
        </div>
    </div> --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection

@section('js')
    <script src="{{ asset('adminlte/plugins/chart.js/Chart.min.js') }}"></script>
    <!-- AdminLTE for demo purposes -->
    {{-- <script src="{{ asset('adminlte/dist/js/demo.js') }}"></script> --}}
    <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
    <script src="{{ asset('adminlte/dist/js/pages/dashboard3.js') }}"></script>
@endsection

