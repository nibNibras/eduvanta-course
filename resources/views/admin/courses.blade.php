<link rel="shortcut icon" href="/assets/images/eduvanta-favicon.png" type="image/x-icon">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

@extends('layout.master')

@section('content')
    <div class="container-fluid p-4" style="margin-left:250px; background:#F3F4F6; height: 90vh; width: auto; gap: 1.5rem; ">
        <div style="display: flex; justify-content: space-between; justify-items: center;">
            <div>
                <h3 class="rounded-4" style="color: #FFBF00; text-shadow: 0 0.25rem 0.25rem rgba(0, 0, 0, 0.075); padding: 0.5rem 1rem 0rem 1rem;"><strong>All Courses</strong>
                    
                </h3><h5 class="text-muted rounded-4" style="font-size: 0.95rem; padding: 0rem 1rem 0.5rem 1rem;">{{ $totalCourses }} Courses Available</h5>
            </div>

            <div>
                <form method="GET" action="{{ route('admin.courses') }}" class="p-3 rounded-4" >
                    <div class="input-group">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search courses" style="border: 1.5px solid #1e3b8a86; border-radius: 0.25rem; color: #1E3A8A;">
                        <button class="btn btn-primary" style="margin-left: 1rem; background: #1E3A8A; padding: 0.5rem 1rem; border-radius: 2rem;">
                            <i class="bi bi-search"></i>
                        </button>
                        <a href="{{ route('admin.courses.create') }}" class="btn btn-md" style="margin-left: 1rem; background: #1E3A8A; color: white; font-weight: 700; padding: 0.5rem 1rem; border-radius: 2rem;">ADD COURSE</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded">
            <div class="card-body">
                <div class="table-responsive" style="max-height: 420px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th scope="col">IMAGE</th>
                                <th scope="col">TITLE</th>
                                <th scope="col">DESCRIPTION</th>
                                <th scope="col">DURATION</th>
                                <th scope="col">LEVEL</th>
                                <th scope="col" style="width: 20%"></th>

                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($courses as $course)
                            <tr>
                                <td class="text-center">
                                    <img src="{{ asset('storage/'.$course->image) }}" style="width:80px">
                                </td>
                                <td>{{ $course->title }}</td>
                                <td>{{ $course->description }}</td>
                                <td>{{ $course->duration }}</td>
                                <td>
                                    @if($course->level == 'Beginner')
                                        <span class="badge" style="color: #28A745;">Beginner</span>
                                    @elseif($course->level == 'Intermediate')
                                        <span class="badge" style="color: #FFC107;">Intermediate</span>
                                    @elseif($course->level == 'Advanced')
                                        <span class="badge" style="color: rgb(220, 53, 69);">Advanced</span>
                                    @else
                                        <span class="badge" style="color: #6C757D;">{{ $course->level }}</span>
                                    @endif
                                </td>
                                <td class="text-end" style="display: flex; justify-content: center;">
                                    <form onsubmit="return confirm('Delete this course?');" action="{{ route('admin.courses.destroy',$course->id) }}" method="POST">
                                        <a href="{{ route('admin.courses.show',$course->id) }}" class="btn btn-sm" style="background: #2563EB; font-size: 1.1rem; color: white; border-radius: 2rem; margin-right: 0.5rem; padding: 0.5rem;"><i class="bi bi-info"></i></a>
                                        <a href="{{ route('admin.courses.edit',$course->id) }}" class="btn btn-sm" style="background: #FFBF00; font-size: 1.1rem; color: white; border-radius: 2rem; margin-right: 0.5rem; padding: 0.5rem"><i class="bi bi-pencil-square"></i></a>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm" style="background: rgb(220, 53, 69); font-size: 1.1rem; color: white; border-radius: 2rem; padding: 0.5rem"><i class="bi bi-trash-fill"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">No course found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $courses->links() }}
                </div>
            </div>
        </div>

        {{-- <div class="card shadow-sm rounded-4" style="justify-content: center;">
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
                        </tbody> --}}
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
                        {{-- <div class="mt-3"> {{ $users->links() }} </div> --}}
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

