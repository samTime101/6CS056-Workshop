@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Register</h1>

        @include('partials.errors')

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf

            <x-form-input label="Name" name="name" />

            <x-form-input label="Email" name="email" type="email" />

            <x-form-input label="Password" name="password" type="password" />

            <x-form-input label="Confirm Password" name="password_confirmation" type="password" />

            <button
                type="submit"
                class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
                Register
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Already have an account?
            <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">
                Login
            </a>
        </p>
    </div>
@endsection
