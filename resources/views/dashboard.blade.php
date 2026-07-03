@extends('layouts.app')
@section('content')
    {{ auth()->user()->name }}
    <form method="POST" action="/logout">
        @csrf
        <button type="submit">Logout</button>
    </form>
@endsection
