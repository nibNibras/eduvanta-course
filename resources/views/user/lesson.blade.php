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

    <section class="first" id="first">
        <div>
            <div style="margin-bottom: 2rem;">
                <a href="{{ route('courses.show',$lesson->course_id) }}" style="border:1.5px solid #1E3A8A; color: #1E3A8A; padding:0.1rem 1.1rem; border-radius:2rem; text-decoration:none; margin-left: 2rem;"><i class="bi bi-arrow-left-short" style="padding-right: 0.5rem"></i>Back</a>
                {{-- <h2 style="color: #1E3A8A; padding: 0 2rem; margin-top: 0.5rem; font-size: 2rem;">Courses</h2>
                <p style="color: #1E3A8A; font-size: 0.85rem; padding: 0 2rem 1rem;">Explore courses to build your skills in coding, languages, and more.</p> --}}
            </div>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 4rem; padding: 0 2rem; margin-bottom: 2rem; align-items: center;">
            <div style="flex:0 0 320px;">
                <img src="{{ asset('storage/'.$course->image) }}" 
                    style="height:280px; object-fit:cover; border-radius:0.5rem">
            </div>
            
            <div style="flex:1; min-width:300px;">
                <h1 class="mt-3 fw-bold">#{{ $lesson->order }} - {{ $lesson->title }}</h1>

                <form action="{{ route('lesson.complete',$lesson->id) }}" method="POST" style="margin-top:3rem;">
                    @csrf
                    <button type="submit" 
                        style="padding: 0.5rem 2.5rem; background: #1E3A8A; border-radius: 10px; color: #F3F4F6; font-weight: 600; font-size: 1rem;">
                        Mark as Done
                    </button>
                </form>
            </div>
        </div>

        <div style="flex:100%; margin-top:1rem; padding: 1.5rem 3rem; line-height:1.8;">
            {!! $lesson->content !!}
        </div>
    </section>

@include('layout.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>