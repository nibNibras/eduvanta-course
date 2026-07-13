<link rel="shortcut icon" href="/assets/images/eduvanta-favicon.png" type="image/x-icon">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

@extends('layout.master')

@section('content')
    <div class="container-fluid p-4" style="margin-left:250px; background:#F3F4F6; height: 90vh; width: auto; gap: 1.5rem; ">
        <div style="display: flex; justify-content: space-between; justify-items: center;">
            <div>
                <h3 class="rounded-4" style="color: #FFBF00; text-shadow: 0 0.25rem 0.25rem rgba(0, 0, 0, 0.075); padding: 0.5rem 1rem 0rem 1rem;"><strong>All Users</strong>
                    
                </h3><h5 class="text-muted rounded-4" style="font-size: 0.95rem; padding: 0rem 1rem 0.5rem 1rem;">{{ $totalUsers }} Users Registered</h5>
            </div>

            <div>
                <form method="GET" action="{{ route('users') }}" class="p-3 rounded-4" >
                    <div class="input-group">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name or email" style="border: 1.5px solid #1e3b8a86; border-radius: 0.25rem; color: #1E3A8A;">
                        <button class="btn btn-primary" style="margin-left: 1rem; background: #1E3A8A; padding: 0.5rem 1rem; border-radius: 2rem;">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>


        <div class="card shadow-sm rounded-4" style="justify-content: center;">
            <div class="card-body">
                <div class="table-responsive" style="max-height: 420px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th class="text-end"></th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($users as $user)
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
                                <td class="text-end">
                                    <form action="{{ route('users.delete',$user->id) }}" method="POST" onsubmit="return confirm('Delete this user?')" class="d-inline delete-form"> @csrf @method('DELETE') <button class="btn btn-sm btn-link text-danger p-0" style="font-size: 1.25rem;"> <i class="bi bi-trash fs-5"></i> </button> </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4"> User Not Found </td>
                            </tr>
                            @endforelse
                        </tbody>
                        {{-- <tbody>
                            @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge bg-info text-dark"> {{ $user->role }} </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4"> User Not Found </td>
                            </tr>
                            @endforelse
                        </tbody> --}}
                        <div class="mt-3"> {{ $users->links() }} </div>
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

