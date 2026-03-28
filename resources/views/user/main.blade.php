<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="/assets/images/eduvanta-favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="/assets/css/style.css">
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
                <a href="#hero">Home</a>
                <a href="#browse-courses">Browse Courses</a>
                <a href="#contact">My Course</a>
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
        {{-- <h2>Popular Courses</h2>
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
        </div> --}}

    </section>

    @include('layout.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>