
@extends('layout')

@section('title', 'Add New Resource')

@section('content')

<div class="add-resource-container">

    <h1>Add New Resource</h1>

    @if ($message !== '')
        <p class="add-resource-message">
            {{ $message }}
        </p>
    @endif

    <form method="POST" action="add-resource.php"
          enctype="multipart/form-data">

        <label>Resource Title:</label>
        <input type="text" name="Title" required>

        <br><br>

        <label>Description:</label>
        <textarea name="Description"></textarea>

        <br><br>

        <label>Resource Type:</label>
        <select name="ResourceType" required>
            <option value="">Select Type</option>
            <option value="Lecture Notes">Lecture Notes</option>
            <option value="Practice Exercises">Practice Exercises</option>
            <option value="Online Tutorials">Online Tutorials</option>
            <option value="Study Material">Study Material</option>
        </select>

        <br><br>

        <label>Resource Link:</label>
        <input type="url" name="ResourceLink">

        <br><br>

        <label>Thumbnail Image:</label>
        <input type="file" name="ThumbnailFile"
       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

        <br><br>

        <label>Existing Course:</label>
        <select name="CourseID">
            <option value="">Select Existing Course</option>

            @foreach ($courses as $course)
                <option value="{{ $course['CourseID'] }}">
                    {{ $course['CourseName'] }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Or Enter a New Course:</label>
        <input type="text" name="OtherCourse"
               placeholder="e.g. Biology, Mathematics">

        <br><br>

        <button type="submit">Add Resource</button>

    </form>

    <a href="index.php" class="back-home">Back to Homepage</a>

</div>

@endsection
