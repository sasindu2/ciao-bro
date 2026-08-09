<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomerSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_key',
        'display_name',
        'phone_number',
        'table_reference',
        'last_ordered_at',
    ];

    protected $casts = [
        'last_ordered_at' => 'datetime',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function hasCustomerDetails(): bool
    {
        return filled($this->display_name) && filled($this->phone_number);
    }
}
