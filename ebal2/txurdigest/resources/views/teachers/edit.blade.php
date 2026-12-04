@extends('layouts.app')

@section('title', 'Irakaslea editatu')

@section('content')
    <h1>Irakaslea editatu</h1>

    @if ($errors->any())
        <ul class="error" role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('teachers.update', $teacher) }}">
        @csrf
        @method('PUT')
        @include('teachers._form')
        <button type="submit">Gorde</button>
    </form>
@endsection