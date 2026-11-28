
<!DOCTYPE html>
<html>
<head>
    <title>Create Course</title>
</head>
<body>

    <h1>Create Course</h1>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

    <form action="/courses" method="POST">
        @csrf

        <label>Course Name</label>
        <input type="text" name="course_name" value="{{ old('course_name') }}">
        <br><br>

        <label>Course Code</label>
        <input type="text" name="course_code" value="{{ old('course_code') }}">
        <br><br>

        <label>Description</label>
        <textarea name="description">{{ old('description') }}</textarea>
        <br><br>

        <label>Duration</label>
        <input type="text" name="duration" value="{{ old('duration') }}">
        <br><br>

        <button type="submit">Create Course</button>
    </form>

    <br>
    <a href="/courses">Back to Courses</a>

</body>
</html>
