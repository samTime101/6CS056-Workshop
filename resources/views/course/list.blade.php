@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Manage all training courses offered by the institute.</p>
        </div>

        <a
            href="{{ route('courses.create') }}"
            class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto"
        >
            Create Course
        </a>
    </div>

    <div class="mt-6 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="mb-4">
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 sm:max-w-sm"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Duration</th>
                        <th class="px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results">
                    @forelse($courses as $course)
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} weeks</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <a href="{{ route('courses.show', $course) }}" class="mr-3 font-medium text-blue-600 hover:text-blue-800 hover:underline">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="mr-3 font-medium text-blue-600 hover:text-blue-800 hover:underline">Edit</a>

                                <form
                                    action="{{ route('courses.destroy', $course) }}"
                                    method="POST"
                                    style="display:inline"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="cursor-pointer font-medium text-red-600 hover:text-red-800 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const params = new URLSearchParams({ search: search });

            try {
                const response = await fetch(`{{ route('courses.search') }}?${params}`, {
                    signal: courseController.signal,
                    headers: { Accept: 'application/json' },
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const courses = await response.json();

                courseResults.innerHTML = courses.length
                    ? courses.map(buildTableRow).join('')
                    : `<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>`;
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML = `<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Unable to load courses. Please try again.</td></tr>`;
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function () {
                searchCourses(searchInput.value);
            }, 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">${course.id}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${course.name}</td>
                    <td class="whitespace-nowrap px-4 py-3">${course.duration} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${course.difficulty}</td>
                    <td class="whitespace-nowrap px-4 py-3">${course.is_active ? 'Active' : 'Inactive'}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <a href="/courses/${course.id}" class="mr-3 font-medium text-blue-600 hover:text-blue-800 hover:underline">View</a>
                        <a href="/courses/${course.id}/edit" class="mr-3 font-medium text-blue-600 hover:text-blue-800 hover:underline">Edit</a>
                        <form action="/courses/${course.id}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="cursor-pointer font-medium text-red-600 hover:text-red-800 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
@endsection
