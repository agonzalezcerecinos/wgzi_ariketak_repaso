@extends('layouts.app')

@section('title', 'Irakaslea · Fitxa')

@section('content')

    @if (session('status'))
        <p class="status"> {{ session('status') }}</p>
    @endif

    <h1>{{ $teacher->name }}</h1>
    <p>Helbide elektronikoa: {{ $teacher->email }}</p>
    {{-- <a href="{{ route('students.edit', $student) }}">Editatu</a>
    <a href="{{ route('students.delete', $student) }}">Ezabatu</a> --}}
    <a href="{{ route('teachers.index') }}">Itzuli zerrendara</a>

@endsection