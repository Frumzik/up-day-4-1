@extends('layouts.app')

@section('title', 'Панель администратора')

@section('content')
    <h1 class="h4 mb-4">Все заявки</h1>

    <div class="table-responsive">
        <table class="table table-hover align-middle bg-white shadow-sm">
            <thead class="table-light">
            <tr>
                <th>№</th>
                <th>Пользователь</th>
                <th>Курс</th>
                <th>Дата начала</th>
                <th>Оплата</th>
                <th>Отзыв</th>
                <th>Статус</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($applications as $application)
                <tr>
                    <td>{{ $application->id }}</td>
                    <td>
                        {{ $application->user->full_name }}
                        <div class="small text-body-secondary">{{ $application->user->phone }}, {{ $application->user->email }}</div>
                    </td>
                    <td>{{ $application->course->title }}</td>
                    <td>{{ $application->start_date->format('d.m.Y') }}</td>
                    <td>{{ $application->payment_method->label() }}</td>
                    <td class="small">{{ $application->review ?? '—' }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.applications.update', $application) }}" class="d-flex gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select form-select-sm">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected($application->status === $status)>{{ $status->label() }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-sm btn-primary" type="submit">Сохранить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-body-secondary">Заявок пока нет.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $applications->links() }}
@endsection
