<x-layouts.app title="Courses">

    <h1>Courses</h1>

    @auth
        <a href="{{ route('courses.create') }}" class="btn">
            Create Course
        </a>
    @endauth

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            autocomplete="off"
        >
    </div>

    <div id="course-search-error" role="alert" style="display: none;"></div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}" class="btn-secondary">View</a>

                        @can('manage-course', $course)
                            <a href="{{ route('courses.edit', $course) }}" class="btn-secondary">Edit</a>

                            <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn">Delete</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const searchError = document.querySelector('#course-search-error');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
        const currentUserId = {{ auth()->id() ?? 'null' }};
        const isAdmin = {{ auth()->user()?->role === 'admin' ? 'true' : 'false' }};
        const searchUrl = @json(Route::has('courses.search') ? route('courses.search') : url('/courses/search'));

        let searchTimeout = null;
        let courseController = null;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function setSearchError(message = '') {
            if (!searchError) return;
            if (!message) {
                searchError.textContent = '';
                searchError.style.display = 'none';
                return;
            }
            searchError.textContent = message;
            searchError.style.display = 'block';
        }

        function buildTableRow(course) {
            const canManage = Boolean(isAdmin || (currentUserId !== null && Number(course.user_id) === Number(currentUserId)));
            const durationText = course.duration !== null && course.duration !== undefined ? `${escapeHtml(course.duration)} weeks` : '';
            const feeText = Number(course.fee ?? 0).toFixed(2);
            const activeText = course.is_active ? 'Yes' : 'No';

            const manageActions = canManage ? `
                <a href="/courses/${encodeURIComponent(course.id)}/edit" class="btn-secondary">Edit</a>
                <form action="/courses/${encodeURIComponent(course.id)}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this record?')">
                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn">Delete</button>
                </form>
            ` : '';

            return `
                <tr>
                    <td>${escapeHtml(course.id)}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${durationText}</td>
                    <td>${escapeHtml(feeText)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${activeText}</td>
                    <td>
                        <a href="/courses/${encodeURIComponent(course.id)}" class="btn-secondary">View</a>
                        ${manageActions}
                    </td>
                </tr>
            `;
        }

        function renderCourses(courses) {
            if (!Array.isArray(courses) || courses.length === 0) {
                courseResults.innerHTML = '<tr><td colspan="7">No courses found.</td></tr>';
                return;
            }
            courseResults.innerHTML = courses.map(buildTableRow).join('');
        }

        async function searchCourses(searchTerm) {
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            const params = new URLSearchParams({ search: searchTerm });

            try {
                setSearchError('');
                const response = await fetch(`${searchUrl}?${params.toString()}`, {
                    signal: courseController.signal,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const data = await response.json();
                renderCourses(data.courses ?? []);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                console.error('Course search error:', error);
                setSearchError('Unable to load courses right now. Please try again.');
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            const value = this.value;
            searchTimeout = setTimeout(() => {
                searchCourses(value);
            }, 300);
        });
    </script>

</x-layouts.app>