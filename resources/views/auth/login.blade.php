{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="flex justify-center items-center min-h-screen bg-gray-100">
    <form action="{{ route('login.process') }}" method="POST"class="w-96 bg-white p-6 rounded shadow">
        @csrf
        <h2 class="text-2xl font-semibold mb-6 text-center">Login</h2>

        @if ($errors->any())
            <div class="mb-4 text-red-500 text-sm text-center">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="mb-4">
            <label class="block mb-1 font-medium">Email</label>
            <input type="email" name="email" class="w-full border p-2 rounded" required autofocus>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Password</label>
            <input type="password" name="password" class="w-full border p-2 rounded" required>
        </div>

        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white p-2 rounded transition">Login</button>
    </form>
</div>
@endsection
