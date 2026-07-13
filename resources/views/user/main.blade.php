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

    <style> .progress{ display:flex; height:10px; overflow:hidden; background-color:#dcdee0; border-radius:50px; width:100%; } .progress-bar{ display:flex; justify-content:center; color:#fff; text-align:center; white-space:nowrap; background-color:#1E3A8A; transition:width .6s ease; border-radius:50px; } .text-primary{ color:#1E3A8A; } .fw-bold{ font-weight:700; } .mt-3{ margin-top:1rem; } </style>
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

    <section class="herowin" id="hero" style="padding-bottom: 4rem">
        <div class="greetings" style="width: 100%;  padding: 0 2rem;">
            <h1 class="fw-bold"> Hello, {{ auth()->user()->name }} 👋 </h1>
            <p class="text-muted" style="padding-bottom: 1rem;">Continue your learning journey today.</p>
        </div>
        
        <hr style="height: 1.5px; border-width: 0; color: #1E3A8A; background-color:#1E3A8A;">

        
        
        <div style="display: flex; justify-content: space-between; padding: 2rem 2rem 1rem;">
            <div>
                <h2 style="color: #1E3A8A;">My Courses</h2>
            </div>
            @if($myCourses->isEmpty())
    
            <div style="padding: 0 2rem 2rem; height: 40vh; justify-items: center; align-items: center; padding-top: 5rem;">
                <div style="background:#F1F5F9; border-radius:1rem; padding:2rem; text-align:center;">
                    <h4 style="color:#1E3A8A; margin-bottom:0.5rem;">Kamu belum punya course</h4>
                    <p style="color:#64748B; margin-bottom:1rem;">Yuk mulai belajar sekarang</p>
                </div>
            </div>
            @endif
    
            @unless($myCourses->isEmpty())
            <div class="course-list" style="display:flex; gap:2rem; flex-wrap:wrap; padding:0 2rem;">
                @foreach($myCourses as $course)
                    <div style="margin-top: 0.5rem;">
                        <a href="{{ route('my-courses') }}" style="background:#1E3A8A; color:white; padding:0.7rem 1.5rem; border-radius:2rem; text-decoration:none">Show All</a>
                    </div>
                </div>
                @endforeach
            </div>
        @endunless
        
        
        <div class="course-list" style="display:flex; gap:2rem; flex-wrap:wrap; padding:0 2rem;">
            @foreach($myCourses as $course)

            @php
                $totalLessons = $course->lessons->count();

                $completedLessons = auth()->user()
                ->completedLessons
                ->whereIn('id', $course->lessons->pluck('id'))
                ->count();

                $progress = $totalLessons > 0
                ? round(($completedLessons / $totalLessons) * 100)
                : 0;
            @endphp
            
            <a href="{{ route('courses.show',$course->id) }}" style="text-decoration:none; color:inherit; flex:0 0 calc(33.333% - 1.34rem);">

                <div class="course-card"
                    style="border:2px solid #1E3A8A; padding:2rem; border-radius:1.5rem; height:100%; color:#1E3A8A;">
                    
                    <img src="{{ asset('storage/'.$course->image) }}" 
                        style="width:100%; height:180px; object-fit:cover; border-radius:0.5rem">

                    <h3 class="mt-3 fw-bold" style="padding-bottom: 1.5rem">{{ $course->title }}</h3>


                    <div class="mt-3" style="display:flex; flex-direction: row; gap: 0.5rem;">
                        <div class="progress" style="height:20px;">
                            <div class="progress-bar" role="progressbar" style="width:{{ $progress }}%"></div>
                        </div>
                        <small class="fw-bold text-primary">{{ $progress }}%</small>
                    </div>

                </div>
            </a>
            @endforeach
        </div>
    </section>

    {{--<section class=popular-courses id="popular-courses">
         <h2>Popular Courses</h2>
        <div class="course-list">
            <div class="course-card">
                <img src="{{ asset('assets/images/course1.png') }}" alt="Course 1">
                <h3>Web Development</h3>
                <p>Learn to build websites and web applications using HTML, CSS, JavaScript, and popular frameworks.</p>
            </div>
            <div class="course-card">
                <img src="{{ asset('assets/images/course2.png') }}" alt="Course 2">
                <h3>Data Science</h3>
                <p>Master data analysis, visualization, and machine learning techniques using Python and R.</p>
            </div>
            <div class="course-card">
                <img src="{{ asset('assets/images/course3.png') }}" alt="Course 3">
                <h3>Digital Marketing</h3>
                <p>Learn SEO, social media marketing, content marketing, and other digital marketing strategies.</p>
            </div>
        </div> 

    </section>--}}

    <section class="courses" id="browse-courses" style="padding-bottom: 4rem">
        <div style="display: flex; justify-content: space-between">
            <div>
                <h2 style="color: #1E3A8A; padding: 0 2rem;">Popular Courses</h2>
                <p style="color: #1E3A8A; font-size: 0.85rem; padding: 0 2rem 1rem;">Explore courses to build your skills in coding, languages, and more.</p>
            </div>

            <div style="padding: 1rem;">
                <a href="{{ route('courses.index') }}" style="background:#1E3A8A; color:white; padding:0.7rem 1.5rem; border-radius:2rem; text-decoration:none">Browse Courses</a>
            </div>
        </div>
        <hr style="height: 1px; border-width: 0; color: #1E3A8A; background-color:#1E3A8A; margin: 1rem 0 2.5rem 0;">

        <div class="course-list" style="display:flex; gap:2rem; flex-wrap:wrap; padding:0 2rem;">
            @foreach($browseCourses as $course)

            <a href="{{ route('courses.show', $course->id) }}" style="text-decoration:none; color:inherit; flex:0 0 calc(33.333% - 1.34rem);">

                <div class="course-card" 
                    style="border:2px solid #1E3A8A; padding:2rem; border-radius:1.5rem; height:100%; color:#1E3A8A; ">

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
            @endforeach
        </div>
        
        {{-- <div class="course-list" style="display:flex; gap:2rem; flex-wrap:wrap; padding:0 2rem;">
            @foreach($browseCourses as $course)

            <div class="course-card" 
                style="border:2px solid #1E3A8A; padding:2rem; border-radius:1.5rem; flex:0 0 calc(33.333% - 1.34rem);">

                <img src="{{ asset('storage/'.$course->image) }}" 
                    style="width:100%; height:180px; object-fit:cover; border-radius:0.5rem">

                <h5 class="mt-3 fw-bold">{{ $course->title }}</h5>

                <div class="mt-3">
                    <small>{{ $course->lessons_count }} lessons included</small><br>
                    <small>{{ $course->duration }} to complete</small><br>
                    <small>{{ $course->level }} level</small>
                </div>

                <a href="{{ route('courses.show',$course->id) }}" 
                class="btn mt-3"
                style="background:#1E3A8A; color:white; border-radius:2rem">
                View Course
                </a>
            </div>
            @endforeach
        </div> --}}
    </section>

    @include('layout.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>