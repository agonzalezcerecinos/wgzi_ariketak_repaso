@extends('layouts.app')

@section('title', 'Moduloen Notak · Fitxa')

@section('content')

    <h2>Matrikulatutako moduluak</h2>
    <ul>
        @forelse ($student->modules as $module)
            <li><a href="{{ route('modules.show', $module) }}">{{ $module->name }}</a> nota: {{ $module->pivot->grade }}</li>
        @empty
            <li>Ikaslea ez dago inongo modulutan matrikulatuta.</li>
        @endforelse
    </ul>

    <a href="{{ route('students.show', $student) }}">Itzuli zerrendara</a>
@endsection