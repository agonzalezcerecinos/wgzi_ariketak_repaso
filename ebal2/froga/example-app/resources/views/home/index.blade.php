@extends('layouts.app')

@section('title', 'Hasiera')

@section('content')
    <section class="home-hero">
        <p class="home-hero__eyebrow">Kaixo, ongi etorri</p>
        <h1>Nire bloga</h1>
        <p class="home-hero__description">
            Ideiak eta esperientziak partekatzeko nire txokoa.
        </p>
    </section>



    <x-alert type="danger">
        <x-slot:title>
            Hau da Titulua
        </x-slot:title>

        Egiaztatu sartutako datuak.

    </x-alert>

    <x-alert2 type="success">
        Datuak ondo gorde dira.
    </x-alert2>

@endsection