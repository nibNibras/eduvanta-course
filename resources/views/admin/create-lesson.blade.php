<html style="background:#F3F4F6; height: 100%;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eduvanta - Create Course</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="shortcut icon" href="{{ asset('assets/images/eduvanta-favicon.png') }}" type="image/x-icon">
</head>
<body>
    {{-- <div> --}}
        <div style="padding: 2.4rem 5rem;">
            <img src="{{ asset('assets/images/eduvanta-favicon.png') }}" alt="Eduvanta Logo" style="height: 40px; display: flex; justify-content: center; justify-items: center; justify-self: center;">
            <h2 style="justify-content: center; font-weight:500; display: flex; color: #1E3A8A;">Add Lesson for: {{ $course->title }}</h2>
            <form action="{{ route('admin.lessons.store',$course->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label style="color: #1E3A8A; font-weight: 700; font-size: larger; margin-left: 1.5rem; margin-bottom: 0.5rem;">Lesson Title</label><br>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" style="border: 1.5px solid #1E3A8A; border-radius: 3rem;" value="{{ old('title') }}" placeholder="Enter lesson title" required>

                    @error('title')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label style="color: #1E3A8A;font-weight: 700; font-size: larger; margin-left: 1.5rem; margin-bottom: 0.5rem;">Content</label><br>
                    <textarea name="content" class="form-control @error('content') is-invalid @enderror" value="{{ old('content') }}" placeholder="Enter lesson content" rows="5"></textarea>
                    {{-- <textarea name="content" class="form-control @error('content') is-invalid @enderror" rows="5" placeholder="Enter lesson content">{{ old('content') }}</textarea> --}}

                    @error('content')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div style="display: flex; justify-content: right;">
                    <a href="{{ route('admin.courses.show',$course->id) }}" class="btn" style="border: 2px solid #1E3A8A; border-radius: 2rem; padding: 0.3rem 1.5rem; color: #1E3A8A; font-weight: 700; margin-right: 1rem;"> Cancel </a>
                    <button class="btn" style="background: #1E3A8A; border-radius: 2rem; padding: 0.3rem 1.5rem; color: white; font-weight: 700; margin-right: 1rem;">Add Lesson</button>
                </div>
                </div>
            </form>
        </div>

        <script src="https://cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
        <script>
            // ✅ ADDED: Initialize CKEditor on the content textarea
            CKEDITOR.replace('content');
        </script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    {{-- </div> --}}
</body>
</html>

{{-- <div class="container-fluid p-4" style="margin-left:250px">

    
        @csrf

        <div class="mb-3">
            <label></label>
            
        </div>

        <div class="mb-3">
            <label>Lesson Content</label>
            <textarea name="content" class="form-control" rows="6"></textarea>
        </div>

        <button class="btn btn-success">Save Lesson</button>
        <a href="{{ route('admin.courses.show',$course->id) }}" class="btn btn-secondary">Back</a>

    </form>
</div> --}}