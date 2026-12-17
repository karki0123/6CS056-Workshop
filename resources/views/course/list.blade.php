<x-layouts.app title="Courses">
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Browse and manage training courses offered by the institute.
                </p>
            </div>

            <x-button :href="route('courses.create')">
                Add Course
            </x-button>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] border-collapse text-left text-sm">
                    <thead class="border-b border-gray-200 bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Title</th>
                            <th class="px-4 py-3">Code / Level</th>
                            <th class="px-4 py-3">Duration / Fee</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 text-gray-800">
                        @forelse ($courses as $course)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">
                                    {{ $course->title ?? $course->name }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $course->code ?? $course->level ?? '-' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $course->duration ?? $course->fee ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="{{ route('courses.show', $course) }}"
                                           class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 transition">
                                            View
                                        </a>
                                        <a href="{{ route('courses.edit', $course) }}"
                                           class="inline-flex items-center rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700 transition">
                                            Edit
                                        </a>
                                        {{-- Keep your existing delete form / button here with its original route, IDs, and attributes --}}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">
                                    No courses found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($courses, 'links'))
                <div class="border-t border-gray-200 px-4 py-3">
                    {{ $courses->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>