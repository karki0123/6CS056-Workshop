<x-layouts.app title="Course Details">
    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl font-bold text-gray-900">
                {{ $course->title ?? $course->name ?? 'Course Details' }}
            </h1>

            <div class="flex flex-wrap items-center gap-2">
                <x-button variant="secondary" :href="route('courses.index')">
                    Back
                </x-button>
                <x-button :href="route('courses.edit', $course)">
                    Edit
                </x-button>
                {{-- Keep your existing delete form / button here if present --}}
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Title</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">
                        {{ $course->title ?? $course->name ?? '-' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Code</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">
                        {{ $course->code ?? '-' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Duration</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">
                        {{ $course->duration ?? '-' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Fee</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">
                        {{ $course->fee ?? '-' }}
                    </dd>
                </div>

                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                    <dd class="mt-1 text-sm text-gray-900 leading-relaxed">
                        {{ $course->description ?? '-' }}
                    </dd>
                </div>
            </dl>
        </div>
    </div>
</x-layouts.app>