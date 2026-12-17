<x-layouts.app title="Students">
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Students</h1>
                <p class="mt-1 text-sm text-gray-600">
                    View enrolled students, contact details, and course records.
                </p>
            </div>

            <x-button :href="route('students.create')">
                Add Student
            </x-button>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] border-collapse text-left text-sm">
                    <thead class="border-b border-gray-200 bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Course</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 text-gray-800">
                        @forelse ($students as $student)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">
                                    {{ $student->name }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $student->email }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $student->course->title ?? $student->course->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="{{ route('students.show', $student) }}"
                                           class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 transition">
                                            View
                                        </a>
                                        <a href="{{ route('students.edit', $student) }}"
                                           class="inline-flex items-center rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700 transition">
                                            Edit
                                        </a>
                                        <x-delete-form :action="route('students.destroy', $student)" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">
                                    No students found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($students, 'links'))
                <div class="border-t border-gray-200 px-4 py-3">
                    {{ $students->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>