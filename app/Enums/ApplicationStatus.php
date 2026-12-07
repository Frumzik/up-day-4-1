<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case New = 'new';
    case InProgress = 'in_progress';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Новая',
            self::InProgress => 'Идет обучение',
            self::Completed => 'Обучение завершено',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::New => 'text-bg-secondary',
            self::InProgress => 'text-bg-primary',
            self::Completed => 'text-bg-success',
        };
    }
}
