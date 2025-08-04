@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Super Admin Dashboard</h1>
        <p>Welcome {{ auth()->user()->name }}</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
@endsection
