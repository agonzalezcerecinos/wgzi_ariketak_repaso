@extends('layouts.app')

@section('title', 'Moduloa · Fitxa')

@section('content')

    @if (session('status'))
        <p class="status"> {{ session('status') }}</p>
    @endif

    <h1>{{ $module->name }}</h1>
    <p>Moduloen kodea: {{ $module->code }}</p>
    <p>Moduloen irakasle izena: <a href="{{ route('teachers.show', $module->teacher) }}">{{ $module->teacher->name }}</a> </p>
    {{-- <a href="{{ route('students.edit', $student) }}">Editatu</a>
    <a href="{{ route('students.delete', $student) }}">Ezabatu</a> --}}
    <a href="{{ route('modules.index') }}">Itzuli zerrendara</a>

@endsection