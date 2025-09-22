@extends('layouts2.app')

@section('title', 'BisDos | Customize Your Digital Business Card')
@section('meta_description',
    'Order your custom BisDos business card today! If your payment wasn\'t successful, retry to
    get your personalized card delivered fast to your doorstep in Sri Lanka.')

@section('content')
    <section class="pt-sm-4 mb-md-3 mb-lg-4 mb-xl-5 container mb-2 pb-5 pt-3">
        <div class="position-relative rounded-5 p-sm-5 cp-div-0 overflow-hidden p-4">
            <div class="position-relative z-2 py-md-5 my-md-2 my-lg-5 cp-div-1 mx-auto py-4 text-center">
                <h1 class="pt-xl-4 text-danger mb-4">❌ Payment Cancelled</h1>

                <p class="text-dark-emphasis pb-sm-4 fs-5 pb-3">
                    Your payment was not completed or was cancelled. <br>
                    If this was a mistake, you can try placing the order again.
                </p>

                <div class="alert alert-warning cp-div-2 mx-auto mt-4">
                    <strong>Note:</strong> If any amount was deducted, it will be refunded automatically.
                    If not, please contact us immediately with your order details.
                </div>

                <a class="btn btn-lg btn-outline-dark rounded-pill mt-5" href="{{ url('/') }}">
                    Return to Home
                </a>
            </div>
        </div>
    </section>
@endsection
