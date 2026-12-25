@extends('layouts.app')

@section('content')
    <form method="POST" action="{{ route('login') }}" class="bg-white rounded shadow p-4 space-y-3">
        @csrf
        <h1 class="text-xl font-bold">Login</h1>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="border rounded p-2 w-full">
        <input type="password" name="password" placeholder="Password" class="border rounded p-2 w-full">
        <button class="bg-blue-600 text-white rounded px-4 py-2">Login</button>
    </form>
@endsection