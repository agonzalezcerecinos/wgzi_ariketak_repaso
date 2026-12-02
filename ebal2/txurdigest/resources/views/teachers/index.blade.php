@extends('layouts.app')

@section('title', 'Irakasleak')

@section('content')
    <h1>Irakasleak</h1>
    <a href="{{ route('teachers.create') }}">Irakasle berria</a>
    @if (session('status'))
        <p class="status"> {{ session('status') }}</p>
    @endif
    <ul>
        @forelse ($teachers as $teacher)
            <li>
                <a href="{{ route('teachers.show', $teacher) }}">{{ $teacher->name }}</a>
            </li>
        @empty
            <li>Ez dago erregistrorik.</li>
        @endforelse

        <div class="pagination">
            {{ $teachers->links() }}
        </div>
    </ul>

@endsection