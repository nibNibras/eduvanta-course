<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="/assets/images/eduvanta-favicon.png" type="image/x-icon">
    {{-- <link rel="stylesheet" href="/assets/css/style.css"> --}}
    <link rel="stylesheet" href="/assets/css/main-users.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <title>Eduvanta Course</title>
</head>

<body>
    <header>
        <nav class="navbar navbar-n">
            <div class="navbar-left">
                <img src="{{ asset('assets/images/eduvanta-logo.png') }}">
            </div>

            <div class="navbar-middle">
                <a href="{{ route('main') }}">Home</a>
                <a href="{{ route('courses.index') }}">Browse Courses</a>
                <a href="{{ route('my-courses') }}">My Course</a>
            </div>

            <div class="navbar-right">
                {{-- <button class="btn-regist" onclick="window.location='{{ route('register') }}'"> Register </button> --}}
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-link btn-login">Logout</button>
                </form>
                {{-- <button class="btn-login" onclick="window.location='{{ route('logout') }}'"> Logout </button>  --}}
            </div>
        </nav>
    </header>

    <section class="first" id="first" style="padding-bottom: 4rem">
        <div style="display: flex; justify-content: space-between">
            <div>
                <a href="{{ route('main') }}" style="border:1.5px solid #1E3A8A; color: #1E3A8A; padding:0.1rem 1.1rem; border-radius:2rem; text-decoration:none; margin-left: 2rem;"><i class="bi bi-arrow-left-short" style="padding-right: 0.5rem"></i>Back</a>
                <h2 style="color: #1E3A8A; padding: 0 2rem; margin-top: 0.5rem; font-size: 2rem;">Courses</h2>
                <p style="color: #1E3A8A; font-size: 0.85rem; padding: 0 2rem 1rem;">Explore courses to build your skills in coding, languages, and more.</p>
            </div>

            <div>
                <form method="GET" action="{{ route('courses.index') }}" style="padding: 2rem 2rem;">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search course..." style="width:300px; padding: 1rem 1.5rem; border-radius:1rem; border:2px solid #1E3A8A;">
                    {{-- <button style="background:#1E3A8A; color:white; padding:0.6rem 1.2rem; border:none; border-radius:2rem;"><i class="bi bi-search"></i></button> --}}
                </form>
            </div>
            
            {{-- <div style="padding: 1rem;">
                <a href="{{ route('courses.index') }}" style="background:#1E3A8A; color:white; padding:0.7rem 1.5rem; border-radius:2rem; text-decoration:none">Browse Courses</a>
            </div> --}}
        </div>
        <hr style="height: 1px; border-width: 0; color: #1E3A8A; background-color:#1E3A8A; margin: 1rem 0 2.5rem 0;">

        <div class="course-list" style="display:flex; flex-wrap:wrap; gap:2rem; padding:0 2rem; justify-content: center;">
                @forelse($courses as $course)

                <a href="{{ route('courses.show',$course->id) }}" style="text-decoration:none; color:inherit; flex:0 0 calc(33.333% - 1.34rem);">

                    <div class="course-card" style="border:2px solid #1E3A8A; padding:2rem; border-radius:1.5rem; height:100%; color:#1E3A8A;">
                        <img src="{{ asset('storage/'.$course->image) }}" 
                            style="width:100%; height:180px; object-fit:cover; border-radius:0.5rem">

                        <h3 class="mt-3 fw-bold" style="padding-bottom: 2.5rem">{{ $course->title }}</h3>

                        <div class="mt-3">
                            <small><i class="bi bi-book" style="padding-right: 1rem; -webkit-text-stroke: 1px;"></i>{{ $course->lessons_count }} lessons included</small><br>
                            <small><i class="bi bi-clock-history" style="padding-right: 1rem; -webkit-text-stroke: 1px;"></i>{{ $course->duration }} to complete</small><br>
                            <small><i class="bi bi-speedometer2" style="padding-right: 1rem;  -webkit-text-stroke: 1px;"></i>{{ $course->level }} level</small>
                        </div>
                    </div>
                </a>
                @empty
                    <div style="display:flex; flex-wrap:wrap; gap:2rem; padding: 5rem 2rem; justify-content: center; font-size: 2rem; font-weight: 600;">
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4"> Courses Not Found </td>
                        </tr>
                    </div>
                @endforelse
            </div>
            {{ $courses->links() }}
    </section>


@include('layout.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>