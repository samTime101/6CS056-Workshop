@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Course</h1>

        <div class="w-full rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            @include('partials.errors')

            <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <x-form-input label="Name" name="name" :value="$course->name" />

                <x-form-textarea label="Description" name="description" :value="$course->description" />

                <x-form-input label="Duration (weeks)" name="duration" type="number" min="1" :value="$course->duration" />

                <x-form-input label="Fee" name="fee" type="number" step="0.01" min="0" :value="$course->fee" />

                <x-form-select label="Difficulty" name="difficulty">
                    @foreach(['Easy', 'Medium', 'Hard'] as $level)
                        <option
                            value="{{ $level }}"
                            {{ old('difficulty', $course->difficulty ?? '') === $level ? 'selected' : '' }}
                        >
                            {{ $level }}
                        </option>
                    @endforeach
                </x-form-select>

                <div>
                    <label for="is_active" class="mb-1 block text-sm font-medium text-gray-700">Is Active</label>
                    <input type="hidden" name="is_active" value="0">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        class="h-4 w-4 cursor-pointer rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-blue-500"
                        {{ old('is_active', $course->is_active ?? true) ? 'checked' : '' }}
                    >
                    @error('is_active')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
                    <button
                        type="submit"
                        class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto"
                    >
                        Update Course
                    </button>
                    <a
                        href="{{ route('courses.index') }}"
                        class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100 sm:w-auto"
                    >
                        Back to Courses
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
