<?php

namespace App\Services;

use App\Models\CustomerSession;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Str;

class CustomerSessionManager
{
    public function current(Session $session): CustomerSession
    {
        $sessionKey = $session->get('customer_session_key');

        if (! $sessionKey) {
            $sessionKey = (string) Str::uuid();
            $session->put('customer_session_key', $sessionKey);
        }

        return CustomerSession::firstOrCreate(
            ['session_key' => $sessionKey],
            ['display_name' => 'Guest']
        );
    }
}
