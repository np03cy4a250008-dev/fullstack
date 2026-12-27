
<article class="card">

    <h2>{{ $resource['title'] }}</h2>

    <img
        src="uploads/{{ rawurlencode($resource['image']) }}"
        alt="{{ $resource['alt'] }}"
    >

    <p>{{ $resource['description'] }}</p>

    <span>{{ $resource['category'] }}</span>

    <span>{{ $resource['level'] }}</span>

    @if (isset($resource['Length']))
        <span>{{ $resource['Length'] }} weeks</span>
    @endif

    @if ($showActions ?? false)

        <a href="edit.php?id={{ (int) $resource['CourseID'] }}">Edit</a>

        <a href="delete.php?id={{ (int) $resource['CourseID'] }}">Delete</a>

    @endif

</article>
