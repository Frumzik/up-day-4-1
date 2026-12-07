@extends('layouts.app')

@section('title', 'Оформление заявки')

@section('content')
    <x-card title="Оформление заявки на обучение" class="mx-auto" style="max-width: 520px">
        <form method="POST" action="{{ route('applications.store') }}" novalidate>
            @csrf
            <x-form.select name="course_id" label="Курс" :options="$courses" required />
            <x-form.input name="start_date" label="Желаемая дата начала обучения" type="date" :min="now()->toDateString()" required />
            <x-form.select name="payment_method" label="Способ оплаты" :options="$paymentMethods" required />
            <button class="btn btn-primary w-100" type="submit">Отправить заявку</button>
        </form>
    </x-card>
@endsection
