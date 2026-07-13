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
            <h2 style="justify-content: center; font-weight:500; display: flex; color: #1E3A8A;">Edit Course</h2>
            <form action="{{ route('admin.courses.update',$course->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label style="color: #1E3A8A; font-weight: 700; font-size: larger; margin-left: 1.5rem; margin-bottom: 0.5rem;">Change Image</label>
                    <input type="file" name="image" class="form-control" style="border: 1.5px solid #1E3A8A; border-radius: 3rem;">
                </div>

                <div class="mb-3">
                    <label style="color: #1E3A8A; font-weight: 700; font-size: larger; margin-left: 1.5rem; margin-bottom: 0.5rem;">Title</label>
                    <input type="text" name="title" value="{{ $course->title }}" class="form-control" style="border: 1.5px solid #1E3A8A; border-radius: 3rem;">
                </div>

                <div class="mb-3">
                    <label style="color: #1E3A8A; font-weight: 700; font-size: larger; margin-left: 1.5rem; margin-bottom: 0.5rem;">Description</label>
                    <textarea name="description" class="form-control" style="border: 1.5px solid #1E3A8A; border-radius: 1rem;">{{ $course->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label style="color: #1E3A8A; font-weight: 700; font-size: larger; margin-left: 1.5rem; margin-bottom: 0.5rem;">Duration</label>
                    <input type="text" name="duration" value="{{ $course->duration }}" class="form-control" style="border: 1.5px solid #1E3A8A; border-radius: 3rem;">
                </div>

                <div class="mb-3">
                    <label style="color: #1E3A8A; font-weight: 700; font-size: larger; margin-left: 1.5rem; margin-bottom: 0.5rem;">Level</label>
                    <select name="level" class="form-control" style="border: 1.5px solid #1E3A8A; border-radius: 3rem;">
                        <option value="Beginner" {{ $course->level == 'Beginner' ? 'selected' : '' }}>Beginner</option>
                        <option value="Intermediate" {{ $course->level == 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
                        <option value="Advanced" {{ $course->level == 'Advanced' ? 'selected' : '' }}>Advanced</option>
                    </select>
                </div>

                <div style="display: flex; justify-content: right;">
                    <a href="{{ route('admin.courses') }}" class="btn" style="border: 2px solid #1E3A8A; border-radius: 2rem; padding: 0.3rem 1.5rem; color: #1E3A8A; font-weight: 700; margin-right: 1rem;"> Cancel </a>
                    <button class="btn" style="background: #1E3A8A; border-radius: 2rem; padding: 0.3rem 1.5rem; color: white; font-weight: 700; margin-right: 1rem;">Save Changes</button>
                </div>
            </form>
        </div>
    {{-- </div> --}}
</body>
</html>