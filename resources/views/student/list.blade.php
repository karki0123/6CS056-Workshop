<x-layouts.app title="Students">

    <h1>Students</h1>

    @auth
        <a href="{{ route('students.create') }}" class="btn">
            Create Student
        </a>
    @endauth

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            autocomplete="off"
        >
    </div>

    <div id="student-search-error" role="alert" style="display: none;"></div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination">
        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>
        <span id="student-page">
            Page 1
        </span>
        <button
            type="button"
            id="student-next"
        >
            Next
        </button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        const studentSearchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const studentError = document.querySelector('#student-search-error');
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
        const isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function setStudentError(message = '') {
            if (!studentError) return;
            if (!message) {
                studentError.textContent = '';
                studentError.style.display = 'none';
                return;
            }
            studentError.textContent = message;
            studentError.style.display = 'block';
        }

        function renderStudents(data) {
            let studentTableRows = '';

            if (!Array.isArray(data.students) || data.students.length === 0) {
                studentTableRows = '<tr><td colspan="5">No students found.</td></tr>';
                studentTableBody.innerHTML = studentTableRows;
                return;
            }

            data.students.forEach(student => {
                const authActions = isAuthenticated ? `
                    <a href="/students/${encodeURIComponent(student.id)}/edit" class="btn-secondary">Edit</a>
                    <form action="/students/${encodeURIComponent(student.id)}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn">Delete</button>
                    </form>
                ` : '';

                studentTableRows += `
                    <tr>
                        <td>${escapeHtml(student.id)}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>
                            <a href="/students/${encodeURIComponent(student.id)}" class="btn-secondary">View</a>
                            ${authActions}
                        </td>
                    </tr>
                `;
            });

            studentTableBody.innerHTML = studentTableRows;
        }

        function updateStudentPagination(currentPage, lastPage) {
            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;
            pageLabel.textContent = `Page ${currentPage}`;
        }

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            const search = studentSearchInput ? studentSearchInput.value.trim() : '';
            const params = new URLSearchParams({
                page: String(page),
            });

            if (search !== '') {
                params.set('search', search);
            }

            try {
                setStudentError('');
                const response = await fetch(`/students/data?${params.toString()}`, {
                    signal: studentController.signal,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const data = await response.json();
                renderStudents(data);

                currentStudentPage = Number(data.current_page ?? 1);
                lastStudentPage = Number(data.last_page ?? 1);
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                console.error('Student load error:', error);
                setStudentError('Unable to load students right now. Please try again.');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        nextButton.addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        previousButton.addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        studentSearchInput.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>

</x-layouts.app>