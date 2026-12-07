@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <x-card title="Регистрация" class="mx-auto" style="max-width: 480px">
        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf
            <x-form.input name="login" label="Логин" required />
            <x-form.input name="password" label="Пароль" type="password" required />
            <x-form.input name="full_name" label="ФИО" required />
            <x-form.input name="phone" label="Телефон" type="tel" placeholder="+7 (900) 000-00-00" required />
            <x-form.input name="email" label="E-mail" type="email" required />
            <button class="btn btn-primary w-100" type="submit">Зарегистрироваться</button>
        </form>
        <p class="mt-3 mb-0 text-center">
            Уже зарегистрированы? <a href="{{ route('login') }}">Вход</a>
        </p>
    </x-card>
@endsection
