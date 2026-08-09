<?php

namespace App\Services;

use App\Models\CustomerSession;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Arr;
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
            ['display_name' => null]
        );
    }

    public function login(Session $session, array $customerDetails): CustomerSession
    {
        $customerSession = $this->current($session);

        $customerSession->update([
            'display_name' => Arr::get($customerDetails, 'display_name'),
            'phone_number' => $this->normalizeItalianPhoneNumber((string) Arr::get($customerDetails, 'phone_number')),
        ]);

        return $customerSession;
    }

    public function logout(Session $session): void
    {
        $session->forget(['customer_session_key', 'cart_items']);
    }

    private function normalizeItalianPhoneNumber(string $phoneNumber): string
    {
        $phoneNumber = trim($phoneNumber);
        $phoneNumber = preg_replace('/[^\d+]/', '', $phoneNumber) ?? $phoneNumber;

        if (str_starts_with($phoneNumber, '0039')) {
            $phoneNumber = '+39'.substr($phoneNumber, 4);
        }

        if (! str_starts_with($phoneNumber, '+') && preg_match('/^[03]/', $phoneNumber)) {
            $phoneNumber = '+39'.$phoneNumber;
        }

        return $phoneNumber;
    }
}
