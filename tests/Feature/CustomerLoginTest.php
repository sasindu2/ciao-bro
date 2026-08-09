<?php

namespace Tests\Feature;

use App\Models\CustomerSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_login_with_name_and_italian_phone_number(): void
    {
        $response = $this->post(route('customer.login'), [
            'display_name' => 'Mario Rossi',
            'phone_number' => '+39 333 123 4567',
        ]);

        $response
            ->assertRedirect(route('home'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('customer_session_key');

        $this->assertDatabaseHas('customer_sessions', [
            'display_name' => 'Mario Rossi',
            'phone_number' => '+393331234567',
        ]);
    }

    public function test_customer_login_requires_valid_italian_phone_number(): void
    {
        $response = $this->from(route('customer.login.create'))->post(route('customer.login'), [
            'display_name' => 'Mario Rossi',
            'phone_number' => '+1 555 123 4567',
        ]);

        $response
            ->assertRedirect(route('customer.login.create'))
            ->assertSessionHasErrors('phone_number');

        $this->assertSame(0, CustomerSession::query()->count());
    }

    public function test_customer_details_are_required_before_confirming_order(): void
    {
        $response = $this->from(route('customer.cart'))->post(route('customer.orders.confirm'));

        $response
            ->assertRedirect(route('customer.login.create'))
            ->assertSessionHasErrors('customer');
    }

    public function test_customer_pages_redirect_to_login_before_customer_login(): void
    {
        $this->get(route('home'))->assertRedirect(route('customer.login.create'));
        $this->get(route('customer.menu'))->assertRedirect(route('customer.login.create'));
        $this->get(route('customer.cart'))->assertRedirect(route('customer.login.create'));
    }
}
