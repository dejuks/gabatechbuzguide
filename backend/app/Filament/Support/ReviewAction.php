<?php

namespace App\Filament\Support;

use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Illuminate\Database\Eloquent\Model;

/** Approve / reject buttons that call the model's own review methods. */
class ReviewAction
{
    public static function approve(array $from): Action
    {
        return Action::make('approve')
            ->color('success')
            ->requiresConfirmation()
            ->visible(fn (Model $record) => in_array($record->status, $from, true))
            ->action(fn (Model $record) => $record->approve(auth()->user()));
    }

    /** For methods that need a reason: reject, suspend, unpublish. */
    public static function withReason(string $method, array $from): Action
    {
        return Action::make($method)
            ->color('danger')
            ->visible(fn (Model $record) => in_array($record->status, $from, true))
            ->schema([Textarea::make('reason')->required()->maxLength(1000)])
            ->action(fn (Model $record, array $data) => $record->{$method}(auth()->user(), $data['reason']));
    }
}
