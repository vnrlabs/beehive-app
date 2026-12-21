@extends('ui-shell::layouts.public')

@section('content')
    <section class="mx-auto max-w-3xl px-6 py-16">
        <h1 class="text-3xl font-semibold">{{ config('app.name') }}</h1>
        <a class="mt-4 inline-block underline" href="{{ route('login') }}">{{ __('starter.sign_in') }}</a>
    </section>
@endsection
