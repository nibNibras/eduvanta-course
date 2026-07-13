<link rel="shortcut icon" href="/assets/images/eduvanta-favicon.png" type="image/x-icon">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

@extends('layout.master')

@section('content')

    <div class="container-fluid p-4" style="margin-left:250px; background:#F3F4F6; min-height: 90vh; width: auto; "> 
        <div class="card shadow-sm rounded" style="display: flex; flex-direction: row;">
            <div style="padding: 3.5rem 0 0 2rem;">
                <a href="{{ route('admin.courses') }}" class="btn mb-3" style="border: 2px solid #1E3A8A; border-radius: 2rem; color:#1E3A8A"><i class="bi bi-arrow-left"></i></a>
            </div>
            <div class="p-5">
                <img src="{{ asset('storage/'.$course->image) }}" style="width:250px;" class="mb-3">
            </div>
            <div class="card-body p-5">
                <div style="margin-bottom: 3rem;">
                    <h3><strong>{{ $course->title }}</strong></h3>

                    <p>{{ $course->description }}</p>
                            
                    <p ><strong><i class="bi bi-clock-history" style="margin-right: 0.5rem;"></i> Duration :</strong> {{ $course->duration }}</p>
                    <p><strong><i class="bi bi-speedometer2" style="margin-right: 0.5rem;"></i> Level :</strong> {{ $course->level }}</p>
                </div>

                <div style="display:flex; gap: 1rem;">
                    <a href="{{ route('admin.lessons.create',$course->id) }}" class="btn" style="background-color: #1E3A8A; color: white; border-radius: 2rem; padding: 0.3rem 1.5rem;"> Add Lesson </a>
                    <a href="{{ route('admin.courses.edit',$course->id) }}" class="btn" style="background-color: #FFBF00; color: white; border-radius: 2rem; padding: 0.3rem 1.5rem;">Edit Course</a>
                    <a href="{{ route('admin.courses.destroy',$course->id) }}" class="btn" onclick="return confirm('Are you sure?')" style="background-color: #DC3545; color: white; border-radius: 2rem; padding: 0.3rem 1.5rem;">Delete Course</a>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded">
            <div class="card-body">
                <div class="table-responsive" style="max-height: 420px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th scope="col">Order</th>
                                <th scope="col">Title</th>
                                {{-- <th scope="col">Content</th> --}}
                                <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($course->lessons as $lesson)
                            <tr>
                                <td>{{ $lesson->order }}</td>
                                <td>{{ $lesson->title }}</td>
                                {{-- <td>{{ $lesson->content }}</td> --}}
                                <td style="display: flex; gap: 4rem; justify-content: right; padding: 1rem 2rem; align-items: center;">
                                    <form onsubmit="return confirm('Delete this lesson?');" action="{{ route('admin.lessons.delete',$lesson->id) }}" method="POST"> @csrf @method('DELETE')
                                        <a href="{{ route('admin.lessons.edit',$lesson->id) }}" class="btn btn-sm" style="background-color: #FFBF00; color: white; border-radius: 2rem; padding: 0.3rem 1.5rem;">Edit</a>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm" style="color: rgb(220, 53, 69); font-size: 1.1rem;"><i class="bi bi-trash"></i></button>

                                        {{-- <a href="{{ route('lesson.up',$lesson->id) }}">Up</a>
                                        <a href="{{ route('lesson.down',$lesson->id) }}"><i class="bi bi-arrow-down-short"></i></a> --}}
                                    </form>

                                    <div style="display: flex; flex-direction: row; gap: 0.5rem;">
                                        <form action="{{ route('lesson.up',$lesson->id) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-sm" style="font-size: 2rem; color: #1E3A8A; font-weight: 700; border: 1.5px solid #1E3A8A; border-radius: 2rem;""><i class="bi bi-arrow-up-short"></i></button>
                                        </form>
                                        
                                        <form action="{{ route('lesson.down',$lesson->id) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-sm" style="font-size: 2rem; color: #1E3A8A; font-weight: 700; border: 1.5px solid #1E3A8A; border-radius: 2rem;"><i class="bi bi-arrow-down-short"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">No lessons yet</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

   

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection