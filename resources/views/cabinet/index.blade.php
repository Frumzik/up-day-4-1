@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 mb-0">Мои заявки</h1>
        <a class="btn btn-primary" href="{{ route('applications.create') }}">Оформить заявку</a>
    </div>

    @forelse ($applications as $application)
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h2 class="h6 mb-1">{{ $application->course->title }}</h2>
                        <div class="text-body-secondary small">
                            Заявка №{{ $application->id }} от {{ $application->created_at->format('d.m.Y') }}
                        </div>
                    </div>
                    <x-status-badge :status="$application->status" />
                </div>

                <dl class="row small mt-3 mb-0">
                    <dt class="col-sm-4">Дата начала обучения</dt>
                    <dd class="col-sm-8">{{ $application->start_date->format('d.m.Y') }}</dd>
                    <dt class="col-sm-4">Способ оплаты</dt>
                    <dd class="col-sm-8">{{ $application->payment_method->label() }}</dd>
                    @if ($application->review)
                        <dt class="col-sm-4">Ваш отзыв</dt>
                        <dd class="col-sm-8">{{ $application->review }}</dd>
                    @endif
                </dl>

                @if ($application->canBeReviewed())
                    <form class="mt-3" method="POST" action="{{ route('applications.review', $application) }}">
                        @csrf
                        <label for="review-{{ $application->id }}" class="form-label">Оставить отзыв</label>
                        <textarea id="review-{{ $application->id }}" name="review" rows="3" maxlength="1000"
                                  class="form-control mb-2" required></textarea>
                        <button class="btn btn-outline-primary btn-sm" type="submit">Отправить отзыв</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="alert alert-info">У вас пока нет заявок.</div>
    @endforelse
@endsection
