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
                <a href="{{ route('courses.index') }}" style="border:1.5px solid #1E3A8A; color: #1E3A8A; padding:0.1rem 1.1rem; border-radius:2rem; text-decoration:none; margin-left: 2rem;"><i class="bi bi-arrow-left-short" style="padding-right: 0.5rem"></i>Back</a>
                {{-- <h2 style="color: #1E3A8A; padding: 0 2rem; margin-top: 0.5rem; font-size: 2rem;">Courses</h2>
                <p style="color: #1E3A8A; font-size: 0.85rem; padding: 0 2rem 1rem;">Explore courses to build your skills in coding, languages, and more.</p> --}}
            </div>

            <div style="display: flex; gap: 4rem; padding: 0 2rem; margin-bottom: 2rem;">
                <div>
                    <img src="{{ asset('storage/'.$course->image) }}" 
                            style="height:280px; object-fit:cover; border-radius:0.5rem">
                </div>

                <div>
                    <h1 class="mt-3 fw-bold">{{ $course->title }}</h1>
                    <p style="margin-top:0.5rem; font-size: 1rem; text-indent: 2rem; margin-bottom: 2rem;"> {{ $course->description }} </p>

                    @if(!$isEnrolled)

                    <form action="{{ route('courses.enroll',$course->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn" style="padding: 0.5rem 2.5rem; background: #1E3A8A; border-radius: 10px; color: #F3F4F6; font-weight: 600; font-size: 1rem;">Enroll Now</button>
                    </form>
                    
                    @else
                    <a href="#lessons" class="btn btn-login" style="padding: 0.5rem 2.5rem; background: #1E3A8A; border-radius: 10px; color: #F3F4F6; font-weight: 600; font-size: 1rem; text-decoration: none;">Explore Lessons</a>
                    @endif

                    {{-- <form action="{{ route('courses.enroll',$course->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn mt-3" style="background:#1E3A8A; color:white; border-radius:2rem;"> Enroll Course </button>
                    </form> --}}
                </div>
            </div>

            <div style="margin-bottom: 2rem;">
                <div style="display:flex; justify-content: center; ">
                    <h3 class="fw-bold">Course Details</h3>            
                </div>
                <hr style="height: 1px; border-width: 0; color: #1E3A8A; background-color:#1E3A8A; margin: 1rem 0 1rem 0;">
                <div style="display: flex; gap: 4rem; padding: 1rem 7%; justify-content: space-around;">
                    <p><i class="bi bi-book" style="padding-right: 1rem; -webkit-text-stroke: 1px;"></i>{{ $course->lessons_count }} lessons included</p><br>
                    <p><i class="bi bi-clock-history" style="padding-right: 1rem; -webkit-text-stroke: 1px;"></i>{{ $course->duration }} to complete</p><br>
                    <p><i class="bi bi-speedometer2" style="padding-right: 1rem;  -webkit-text-stroke: 1px;"></i>{{ $course->level }} level</p>
                </div>
                <hr style="height: 1px; border-width: 0; color: #1E3A8A; background-color:#1E3A8A; margin: 1rem 0 2.5rem 0;">
                        
                @if($isEnrolled)
                    <div id="lessons" style="height:50vh; align-items:center; margin-top: 4rem; ">
                        <div style="margin: 2rem 2rem 1rem 2rem;">
                            <h2 class="fw-bold">Lessons</h2>            
                        </div>

                        @php
                            $completedLessons = auth()->user()->completedLessons->pluck('id')->toArray();
                        @endphp

                        @foreach($course->lessons as $lesson)
                            <a href="{{ route('lesson.show',$lesson->id) }}" style="text-decoration:none; color:inherit;">
                                <div style="border:1.5px solid #1E3A8A; padding: 1.5rem 3rem; border-radius:1rem; margin-bottom:1rem; display:flex; justify-content:space-between; align-items:center;">
                                    <h3>#{{ $lesson->order }} - {{ $lesson->title }}</h3>
                                    {{-- <p>{{ $lesson->content }}</p> --}}

                                    @if(in_array($lesson->id,$completedLessons))
                                        <span style="color:green">Done</span>
                                    @else
                                        <span style="color:gray">Not completed</span>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div></div>
                @endif
            </div>
        </div>
            
        {{-- <hr style="height: 1px; border-width: 0; color: #1E3A8A; background-color:#1E3A8A; margin: 1rem 0 2.5rem 0;"> --}}
        
    </section>


@include('layout.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

{{-- <img src="{{ asset('storage/'.$course->image) }}" style="width:100%; height:280px; object-fit:cover; border-radius:1rem">

<h2 class="mt-4">{{ $course->title }}</h2> <p class="text-muted">{{ $course->description }}</p> <div class="mt-3"> <b>{{ $course->lessons_count }} lessons</b><br> <b>{{ $course->duration }}</b><br> <b>{{ $course->level }} level</b> </div> --}}