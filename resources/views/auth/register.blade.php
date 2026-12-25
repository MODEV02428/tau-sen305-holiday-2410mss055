@extends('layouts.app')

@section('content')
    <form method="POST" action="{{ route('register') }}" class="bg-white rounded shadow p-4 space-y-3">
        @csrf
        <h1 class="text-xl font-bold">Register</h1>
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Name" class="border rounded p-2 w-full">
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="border rounded p-2 w-full">
        <input type="password" name="password" placeholder="Password (8+ characters)" class="border rounded p-2 w-full">
        <input type="password" name="password_confirmation" placeholder="Repeat password" class="border rounded p-2 w-full">
        <button class="bg-blue-600 text-white rounded px-4 py-2">Create account</button>
    </form>
@endsection