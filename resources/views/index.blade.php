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
        <h2 style="color: #1E3A8A; padding: 0 2rem; text-decoration: underline;">Popular Courses</h2>
        <p style="font-size: 0.85rem; padding: 0 2rem 2rem;">Explore courses to build your skills in coding, languages, and more.</p>
        <div class="course-list" style="display: flex; color: #1E3A8A; gap: 2rem;">
            <div class="course-card" style="border: 2px solid #1E3A8A; padding: 2rem; border-radius: 1.5rem; width: 100%;">
                {{-- <img src="{{ asset('assets/images/course1.png') }}" alt="Course 1"> --}}
                <h3>Web Development</h3>
                <p style="font-size: 0.85rem; gap: 0.5rem; display: flex;">
                    <i class="bi bi-clock-history"></i>
                    <span>2 hours to complete</span>
                </p>
                <p style="font-size: 0.85rem; gap: 0.5rem; display: flex;">
                    <i class="bi bi-speedometer2"></i>
                    <span>Introductory level</span>
                </p>
            </div>
            <div class="course-card" style="border: 2px solid #1E3A8A; padding: 2rem; border-radius: 1.5rem; width: 100%;">
                {{-- <img src="{{ asset('assets/images/course2.png') }}" alt="Course 2"> --}}
                <h3>Data Science</h3>
                <p style="font-size: 0.85rem; gap: 0.5rem; display: flex;">
                    <i class="bi bi-clock-history"></i>
                    <span>2 hours to complete</span>
                </p>
                <p style="font-size: 0.85rem; gap: 0.5rem; display: flex;">
                    <i class="bi bi-speedometer2"></i>
                    <span>Introductory level</span>
                </p>
            </div>
            <div class="course-card" style="border: 2px solid #1E3A8A; padding: 2rem; border-radius: 1.5rem; width: 100%; height: 100%;">
                {{-- <img src="{{ asset('assets/images/course3.png') }}" alt="Course 3"> --}}
                <h3>Digital Marketing</h3>
                <p style="font-size: 0.85rem; gap: 0.5rem; display: flex;">
                    <i class="bi bi-clock-history"></i>
                    <span>2 hours to complete</span>
                </p>
                <p style="font-size: 0.85rem; gap: 0.5rem; display: flex;">
                    <i class="bi bi-speedometer2"></i>
                    <span>Introductory level</span>
                </p>
            </div>
        </div>

    </section>

    {{-- @include('layout.footer') --}}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>