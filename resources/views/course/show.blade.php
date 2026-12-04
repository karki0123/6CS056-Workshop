@can('manage-course', $course)
    <a href="{{ route('courses.edit', $course) }}">Edit</a>

    <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit">Delete</button>
    </form>
@endcan