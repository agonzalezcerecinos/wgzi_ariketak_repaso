@extends('layouts.app')

@section('title', 'Ikasleak')

@section('content')
    <h1>Ikasleak</h1>
    <a href="{{ route('students.create') }}">Ikasle berria</a>
    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif
    <ul>
        @forelse ($students as $student)
            <li>
                <a href="{{ route('students.show', $student) }}">{{ $student->name }}</a>
                · {{ $student->city }}
            </li>
        @empty
            <li>Ez dago erregistrorik.</li>
        @endforelse

        <div class="pagination">
            {{ $students->links() }}
        </div>

    </ul>
@endsection