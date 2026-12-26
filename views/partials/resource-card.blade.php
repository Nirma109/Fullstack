<div class="resource-card">

    <h3>{{ $resource['Title'] }}</h3>

    <p>{{ $resource['Description'] }}</p>

    <p>Course: {{ $resource['CourseName'] }}</p>

    <p>Type: {{ $resource['ResourceType'] }}</p>

    @if (!empty($resource['ThumbnailFile']))
        <img src="uploads/{{ $resource['ThumbnailFile'] }}"
     alt="{{ $resource['Title'] }}"
     width="150">
    @endif

    <a href="{{ $resource['ResourceLink'] }}" target="_blank">
        View Resource
    </a>

</div>
