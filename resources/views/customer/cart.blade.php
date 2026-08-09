@extends('layouts.customer')

@section('content')
    <div class="page-shell page-shell--standalone">
        <section class="cart-page">
            <div class="section-heading">
                <div><span class="section-kicker">Checkout</span><h1>My cart</h1></div>
                <a class="text-button" href="{{ route('customer.menu') }}">Add more <span>&rarr;</span></a>
            </div>

            <div class="cart-panel cart-panel--page" id="cart">
                <section class="customer-login" aria-labelledby="customer-summary-title">
                    <div>
                        <span class="section-kicker">Customer</span>
                        <h3 id="customer-summary-title">{{ $customerSession->display_name }}</h3>
                        <p>{{ $customerSession->phone_number }}</p>
                    </div>
                    <form action="{{ route('customer.logout') }}" method="post">
                        @csrf
                        <button class="text-button" type="submit">Logout</button>
                    </form>
                </section>

                <div class="cart-lines">
                    @forelse ($cartItems as $line)
                        <div class="cart-line">
                            <div class="cart-line__icon">{!! $line['item']->category->type === 'drink' ? '&#129380;' : '&#127829;' !!}</div>
                            <div><strong>{{ $line['item']->name }}</strong><small>Qty {{ $line['quantity'] }}</small><span>&euro;{{ number_format($line['subtotal'], 2, ',', '.') }}</span></div>
                            <form action="{{ route('customer.cart.remove', $line['item']) }}" method="post">@csrf @method('DELETE')<button type="submit" aria-label="Remove {{ $line['item']->name }}">&times;</button></form>
                        </div>
                    @empty
                        <div class="cart-empty"><span>&#128722;</span><strong>Your cart is empty</strong><p>Add something delicious from the menu.</p></div>
                    @endforelse
                </div>

                <div class="cart-total"><span>Total</span><strong>&euro;{{ number_format($cartTotal, 2, ',', '.') }}</strong></div>
                <form action="{{ route('customer.orders.confirm') }}" method="post">
                    @csrf
                    <button class="button button--primary button--block" type="submit" @disabled($cartItems->isEmpty())>Confirm order <span>&rarr;</span></button>
                </form>
            </div>
        </section>
    </div>
@endsection
