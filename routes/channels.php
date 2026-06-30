<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('admin.orders', function ($user): bool {
    return $user?->role === 'admin';
});
