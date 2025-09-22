@extends('layouts2.app')

@section('title', 'BisDos | Select a Smart Digital Card Plan')
@section('meta_description',
    'Your BisDos digital business card order was successful! We’ll now process your request and
    deliver your personalized NFC + QR code card to your doorstep.')

@section('content')
    <section class="pt-sm-4 mb-md-3 mb-lg-4 mb-xl-5 container mb-2 pb-5 pt-3">
        <div class="position-relative rounded-5 p-sm-5 ty-main-div overflow-hidden p-4">
            <div class="position-relative z-2 py-md-5 my-md-2 my-lg-5 ty-second-div mx-auto py-4 text-center">
                <h1 class="pt-xl-4 mb-4">🎉 Thank You for Your Order!</h1>

                <p class="text-dark-emphasis pb-sm-4 fs-5 pb-3">
                    Your order <strong>#{{ $order->custom_order_id }}</strong> has been successfully placed. We’ll start
                    processing it shortly.
                </p>

                <div class="rounded-4 ty-third-div mx-auto mt-4 border p-4 text-start shadow">
                    <h5 class="mb-3">🧾 <strong>Order Summary</strong></h5>
                    <ul class="list-unstyled mb-3">
                        <li><strong>Package:</strong> {{ $order->package }}</li>

                        @if ($order->package === 'Classic')
                            <li><strong>Color:</strong> {{ $order->color }}</li>
                        @elseif ($order->package === 'Fusion')
                            <li><strong>Design Option:</strong>
                                {{ $order->design_option === 'have-design' ? 'Design Submitted' : 'Custom Design' }}
                            </li>
                        @elseif ($order->package === 'Green')
                            <li><strong>Eco Design:</strong>
                                {{ $order->eco_design_option === 'standard-design' ? 'Standard Design' : 'Custom Design' }}
                            </li>
                        @endif

                        <li><strong>Total:</strong> <span class="text-success">Rs
                                {{ number_format($order->total, 2) }}/=</span></li>
                    </ul>

                    <hr>

                    <h6 class="mb-2">📦 <strong>Delivery Information</strong></h6>
                    <p class="mb-0">
                        {{ $order->del_first_name }} {{ $order->del_last_name }}<br>
                        {{ $order->del_address_line }}<br>
                        {{ $order->del_city }}, {{ $order->del_postal_code }}<br>
                        {{ $order->del_mobile }} | {{ $order->del_email }}
                    </p>
                </div>

                @if ($order->package_type === 'Premium')
                    <div class="alert alert-info rounded-4 mt-4 text-white shadow-sm">
                        <h5 class="mb-3">🎉 Invite & Earn!</h5>
                        <p>As a <strong>premium user</strong>, you’ve been given a referral code.</p>
                        <p><strong>Check your email</strong> for your unique code and start sharing it with friends!</p>
                        <p>
                            When someone buys a card using your code, you’ll receive a <strong>1 year free
                                subscription</strong> per referral, and they’ll get a <strong>10% discount</strong>
                            instantly.
                        </p>

                    </div>
                @endif

                <a class="btn btn-lg btn-dark rounded-pill mt-5" href="{{ url('/') }}">
                    Continue Shopping
                </a>
            </div>
        </div>
    </section>
@endsection
