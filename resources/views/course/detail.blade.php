
<!DOCTYPE html>
<html>
<head>
    <title>Course Details</title>
</head>
<body>

    <h1>Course Details</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <p><strong>ID:</strong> {{ $course->id }}</p>
    <p><strong>Course Name:</strong> {{ $course->course_name }}</p>
    <p><strong>Course Code:</strong> {{ $course->course_code }}</p>
    <p><strong>Description:</strong> {{ $course->description }}</p>
    <p><strong>Duration:</strong> {{ $course->duration }}</p>

    <a href="/courses/{{ $course->id }}/edit">Edit Course</a>
    <br><br>
    <a href="/courses">Back to Courses</a>

</body>
</html>
