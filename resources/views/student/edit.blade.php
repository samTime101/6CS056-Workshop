@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Student</h1>

        <div class="w-full rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            @include('partials.errors')

            <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <x-form-input label="Name" name="name" :value="$student->name" />

                <x-form-input label="Email" name="email" type="email" :value="$student->email" />

                <x-form-input label="Phone" name="phone" :value="$student->phone" />

                <x-form-textarea label="Address" name="address" :value="$student->address" />

                <x-form-input
                    label="Date of Birth"
                    name="date_of_birth"
                    type="date"
                    :value="$student->date_of_birth?->format('Y-m-d')"
                />

                <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
                    <button
                        type="submit"
                        class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto"
                    >
                        Update Student
                    </button>
                    <a
                        href="{{ route('students.index') }}"
                        class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100 sm:w-auto"
                    >
                        Back to Students
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
