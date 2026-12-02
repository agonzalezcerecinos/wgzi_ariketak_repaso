

@extends('layouts.app')

@section('title', 'Froga')

@section('content')
    <section class="froga-card">
        <header class="froga-card__intro">
            <p class="froga-card__eyebrow">Froga orria</p>
            <h1>Kaixo, {{ $n }}!</h1>
            <p class="froga-card__subtitle">Zelan zaude gaur?</p>
        </header>

        <div class="froga-card__content">
            <div class="froga-card__status {{ count($users) > 0 ? 'is-available' : 'is-empty' }}" role="status">
                @if (count($users) === 1)
                    Erabiltzaile bakarra dago
                @elseif (count($users) > 1)
                    {{ count($users) }} erabiltzaile daude
                @else
                    Ez dago erabiltzailearik
                @endif
            </div>

            @if (count($users) > 0)
                <ul class="user-list">
                    @foreach ($users as $userKey => $userValue)
                        <li class="user-list__item">
                            <span class="user-list__avatar" aria-hidden="true">
                                {{ strtoupper(substr($userKey, 0, 1)) }}
                            </span>
                            <span class="user-list__name">{{ $userKey }}</span>
                            <span class="user-list__number">{{ $userValue }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="froga-card__empty">Oraindik ez dago erabiltzaile izenik zerrendan.</p>
            @endif
        </div>
    </section>
@endsection

