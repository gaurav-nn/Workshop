
<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
</head>
<body>

    <h1>Edit Course</h1>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

    <form action="/courses/{{ $course->id }}" method="POST">
        @csrf
        @method('PUT')

        <label>Course Name</label>
        <input type="text" name="course_name"
               value="{{ old('course_name', $course->course_name) }}">
        <br><br>

        <label>Course Code</label>
        <input type="text" name="course_code"
               value="{{ old('course_code', $course->course_code) }}">
        <br><br>

        <label>Description</label>
        <textarea name="description">{{ old('description', $course->description) }}</textarea>
        <br><br>

        <label>Duration</label>
        <input type="text" name="duration"
               value="{{ old('duration', $course->duration) }}">
        <br><br>

        <button type="submit">Update Course</button>
    </form>

    <br>
    <a href="/courses">Back to Courses</a>

</body>
</html>
