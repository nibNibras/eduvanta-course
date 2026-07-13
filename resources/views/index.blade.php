<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="/assets/images/eduvanta-favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <title>Eduvanta Course</title>
</head>

<body>
    <header>
        <nav class="navbar">
            <div class="navbar-left">
                <img src="{{ asset('assets/images/eduvanta-logo.png') }}">
            </div>

            <div class="navbar-right">
                <button class="btn-regist" onclick="window.location='{{ route('register') }}'"> Register </button>
                <button class="btn-login" onclick="window.location='{{ route('login') }}'"> Login </button> 
            </div>
        </nav>
    </header>

    <section class="hero" id="hero">
        <div class="hero-content">
            <div class="hero-text">
                <h1>Start Your Learning Journey with Eduvanta</h1>
                <p class="text-muted">If you want to master new skills like coding or foreign languages, Eduvanta provides structured courses you can learn from home with a clear learning path.</p>
                <button class="btn-primary" onclick="window.location='{{ route('register') }}'"> Get Started </button>
            </div>
            <div class="hero-image">
                <img src="{{ asset('assets/images/hero-image.png') }}" alt="Hero Image">
            </div>
        </div>
    </section>

    <section class=popular-courses id="popular-courses">
        <div style="display: flex; justify-content: space-between">
            <div>
                <h2 style="color: #1E3A8A; padding: 0 2rem;">Popular Courses</h2>
                <p style="color: #1E3A8A; font-size: 0.85rem; padding: 0 2rem 1rem;">Explore courses to build your skills in coding, languages, and more.</p>
            </div>

            <div style="padding: 1rem;">
                <a href="{{ route('courses.browse') }}" style="background:#1E3A8A; color:white; padding:0.7rem 1.5rem; border-radius:2rem; text-decoration:none">Browse Courses</a>
            </div>
        </div>
        <hr style="height: 1px; border-width: 0; color: #1E3A8A; background-color:#1E3A8A; margin: 1rem 0 2.5rem 0;">

        <div class="course-list" style="display:flex; gap:2rem; flex-wrap:wrap; padding:0 2rem;">
            @foreach($courses as $course)

            <a href="{{ route('course.detail', $course->id) }}" style="text-decoration:none; color:inherit; flex:0 0 calc(33.333% - 1.34rem);">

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
    </section>

    <section class="how" id="how">

    </section>

    @include('layout.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>