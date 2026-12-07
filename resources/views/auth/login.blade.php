@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <x-card title="Вход" class="mx-auto" style="max-width: 420px">
        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf
            <x-form.input name="login" label="Логин" required />
            <x-form.input name="password" label="Пароль" type="password" required />
            <button class="btn btn-primary w-100" type="submit">Войти</button>
        </form>
        <p class="mt-3 mb-0 text-center">
            Еще не зарегистрированы? <a href="{{ route('register') }}">Регистрация</a>
        </p>
    </x-card>
@endsection
