<?php

declare(strict_types=1);

namespace App;

enum IdeaStatus: string
{
    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::InProgress => 'In Progress',
            self::Completed => 'Completed',
        };
    }

    public static function values(): array
    {
        return array_map(fn (IdeaStatus $status) => $status->value, self::cases());
    }
}
