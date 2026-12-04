<x-layouts.app title="Student Details">
    <h1>Student Details</h1>

    <p><strong>ID:</strong> {{ $student->id }}</p>
    <p><strong>Name:</strong> {{ $student->name }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Phone:</strong> {{ $student->phone }}</p>
    <p><strong>Address:</strong> {{ $student->address }}</p>
    <p><strong>Date of Birth:</strong> {{ $student->date_of_birth }}</p>

    <div style="margin-top: 16px;">
        @auth
            <a href="{{ route('students.edit', $student) }}" class="btn">Edit Student</a>

            <form action="{{ route('students.destroy', $student) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn">Delete</button>
            </form>
        @endauth

        <a href="{{ route('students.index') }}" class="btn-secondary">Back to Students</a>
    </div>
</x-layouts.app>