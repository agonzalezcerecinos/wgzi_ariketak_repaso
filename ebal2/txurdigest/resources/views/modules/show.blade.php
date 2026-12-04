@extends('layouts.app')

@section('title', 'Moduloa · Fitxa')

@section('content')

    @if (session('status'))
        <p class="status"> {{ session('status') }}</p>
    @endif

    <h1>{{ $module->name }}</h1>
    <p>Moduloen kodea: {{ $module->code }}</p>
    <p>Moduloen irakasle izena: <a href="{{ route('teachers.show', $module->teacher) }}">{{ $module->teacher->name }}</a>
    </p>

    <h2>Matrikulatutako ikasleak</h2>
    <ul>
        @forelse ($module->students as $student)
            <li><a href="{{ route('students.show', $student) }}">{{ $student->name }}</a></li>
        @empty
            <li>Ez dago matrikulatutako ikaslerik.</li>
        @endforelse
    </ul>

    <a href="{{ route('modules.edit', $module) }}">Editatu</a>
    <a href="{{ route('modules.delete', $module) }}">Ezabatu</a>
    <a href="{{ route('modules.index') }}">Itzuli zerrendara</a>

@endsection