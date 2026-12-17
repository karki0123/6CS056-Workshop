<x-layouts.app title="Create Course">
    <div class="mx-auto w-full max-w-2xl">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="mb-6 text-xl font-bold text-gray-900">Create Course</h1>

            <form action="{{ route('courses.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="mb-1 block text-sm font-medium text-gray-700">
                        Name
                    </label>
                    <input type="text"
                           name="name"
                           id="name"
                           value="{{ old('name') }}"
                           class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="mb-1 block text-sm font-medium text-gray-700">
                        Description
                    </label>
                    <textarea name="description"
                              id="description"
                              rows="4"
                              class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="duration" class="mb-1 block text-sm font-medium text-gray-700">
                        Duration (weeks)
                    </label>
                    <input type="number"
                           name="duration"
                           id="duration"
                           value="{{ old('duration') }}"
                           class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">
                    @error('duration')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="fee" class="mb-1 block text-sm font-medium text-gray-700">
                        Fee
                    </label>
                    <input type="number"
                           name="fee"
                           id="fee"
                           step="any"
                           value="{{ old('fee') }}"
                           class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">
                    @error('fee')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="difficulty" class="mb-1 block text-sm font-medium text-gray-700">
                        Difficulty
                    </label>
                    <select name="difficulty"
                            id="difficulty"
                            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">
                        <option value="Easy" @selected(old('difficulty') === 'Easy')>Easy</option>
                        <option value="Medium" @selected(old('difficulty') === 'Medium')>Medium</option>
                        <option value="Hard" @selected(old('difficulty') === 'Hard')>Hard</option>
                    </select>
                    @error('difficulty')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-1">
                    <label for="active" class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-gray-700">
                        <input type="checkbox"
                               name="active"
                               id="active"
                               value="1"
                               @checked(old('active', true))
                               class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span>Active</span>
                    </label>
                    @error('active')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-6 flex flex-wrap items-center gap-3 pt-2">
                    <button type="submit"
                            class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none">
                        Create Course
                    </button>

                    <a href="{{ route('courses.index') }}"
                       class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>