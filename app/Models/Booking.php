<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

class Booking extends Model
{
    //
    public function user(): BelongsTo 
    {
        return $this->BelongsTo(User::class);
    }

    public function item(): BelongsTo 
    {
        return $this->BelongsTo(Item::class);
    }

    protected function casts(): array
    {
    return [
        'expires_at' => 'datetime',
        'pickup_reminder_sent_at' => 'datetime',
    ];
    }

    #[Scope]
    protected function current(Builder $query): void
    {
        $query
            ->where('status','active')
            ->where('expires_at', '>', now());
    }
}