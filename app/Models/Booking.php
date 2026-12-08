<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
    ];
    }
}
