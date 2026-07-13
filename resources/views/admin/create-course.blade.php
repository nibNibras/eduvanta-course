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
            <h2 style="justify-content: center; font-weight:500; display: flex; color: #1E3A8A;">Create New Course</h2>
            <form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label style="color: #1E3A8A; font-weight: 700; font-size: larger; margin-left: 1.5rem; margin-bottom: 0.5rem;">Thumbnail</label><br>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" style="border: 1.5px solid #1E3A8A; border-radius: 3rem;">

                    @error('image')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label style="color: #1E3A8A;font-weight: 700; font-size: larger; margin-left: 1.5rem; margin-bottom: 0.5rem;">Course Title</label><br>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="Enter course title" style="border: 1.5px solid #1E3A8A; border-radius: 3rem;">

                    @error('title')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label style="color: #1E3A8A;font-weight: 700; font-size: larger; margin-left: 1.5rem; margin-bottom: 0.5rem;">Description</label><br>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" value="{{ old('description') }}" placeholder="Enter course description" style="border: 1.5px solid #1E3A8A; border-radius: 1rem;"></textarea>

                    @error('description')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label style="color: #1E3A8A;font-weight: 700; font-size: larger; margin-left: 1.5rem; margin-bottom: 0.5rem;">Duration</label><br>
                    <input type="text" name="duration" class="form-control @error('duration') is-invalid @enderror" value="{{ old('duration') }}" placeholder="ex: 6 hours" style="border: 1.5px solid #1E3A8A; border-radius: 3rem;">

                    @error('duration')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label style="color: #1E3A8A;font-weight: 700; font-size: larger; margin-left: 1.5rem; margin-bottom: 0.5rem;">Level</label><br>
                    <select name="level" class="form-control @error('level') is-invalid @enderror" style="border: 1.5px solid #1E3A8A; border-radius: 3rem;">
                        <option value="Beginner">Beginner</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Advanced">Advanced</option>
                    </select>

                    @error('level')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div style="display: flex; justify-content: right;">
                    <a href="{{ route('admin.courses') }}" class="btn" style="border: 2px solid #1E3A8A; border-radius: 2rem; padding: 0.3rem 1.5rem; color: #1E3A8A; font-weight: 700; margin-right: 1rem;"> Cancel </a>
                    <button class="btn" style="background: #1E3A8A; border-radius: 2rem; padding: 0.3rem 1.5rem; color: white; font-weight: 700; margin-right: 1rem;">Create Course</button>
                </div>
                </div>
            </form>
        </div>
    {{-- </div> --}}
</body>
</html>