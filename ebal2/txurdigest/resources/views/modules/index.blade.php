@extends('layouts.app')

@section('title', 'Modules')

@section('content')
    <h1>Moduloak</h1>
    <a href="{{ route('modules.create') }}">Modulo berria</a>
    @if (session('status'))
    <p class="status">{{ session('status') }}</p>        
    @endif
    <ul>
        @forelse ($modules as $module)
            <li>
                <a href="{{ route('modules.show', $module) }}">{{ $module->name }}</a>
                · {{ $module->code }}
            </li>
        @empty
            <li>Ez dago erregistrorik.</li>
        @endforelse

        <div class="pagination">
            {{ $modules->links() }}
        </div>
    </ul>
@endsection