@extends('layout')

@section('title', 'Edit Resource')

@section('content')

<div class="edit-resource-container">

    <h1>Edit Resource</h1>

    @if ($message !== '')
        <p class="edit-resource-message">
            {{ $message }}
        </p>
    @endif

    <form method="POST" action="edit-resource.php?id={{ $resource['ResourceID'] }}"
          enctype="multipart/form-data">

        <label>Resource Title:</label>
        <input type="text" name="Title"
               value="{{ $resource['Title'] }}" required>

        <br><br>

        <label>Description:</label>
        <textarea name="Description">{{ $resource['Description'] ?? '' }}</textarea>

        <br><br>

        <label>Resource Type:</label>
        <select name="ResourceType" required>

            @foreach (['Lecture Notes', 'Practice Exercises', 'Online Tutorials', 'Study Material'] as $type)
                <option value="{{ $type }}"
                    {{ $resource['ResourceType'] === $type ? 'selected' : '' }}>
                    {{ $type }}
                </option>
            @endforeach

        </select>

        <br><br>

        <label>Resource Link:</label>
        <input type="url" name="ResourceLink"
               value="{{ $resource['ResourceLink'] ?? '' }}">

        <br><br>

        <label>New Thumbnail Image:</label>
        <input type="file" name="ThumbnailFile"
               accept="image/jpeg,image/png,image/webp">

        <br><br>

        <label>Course:</label>
        <select name="CourseID" required>

            @foreach ($courses as $course)
                <option value="{{ $course['CourseID'] }}"
                    {{ $resource['CourseID'] == $course['CourseID'] ? 'selected' : '' }}>
                    {{ $course['CourseName'] }}
                </option>
            @endforeach

        </select>

        <br><br>

        <button type="submit">Update Resource</button>

    </form>

    <a href="index.php" class="edit-back-home">Back to Homepage</a>

</div>

@endsection
