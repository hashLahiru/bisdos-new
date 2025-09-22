@extends('layouts2.app')

@section('title', 'BisDos | Affordable Digital Card Packages')
@section('meta_description',
    'Secure your BisDos NFC + QR digital card order by completing payment today. Don’t forget
    to apply discount coupons for great savings!')

@section('content')
    <div class="container py-5">
        <div class="row pt-sm-3 pt-lg-4 pb-md-3 pb-lg-4 pb-xl-5 pb-2 pt-1">
            <div class="col-lg-8 col-xl-7 position-relative z-2 mb-lg-0 mb-5">
                <div class="accordion d-flex flex-column pe-lg-4 pe-xl-0 gap-5" id="checkout">
                    <!-- Delivery info overview + Edit button -->
                    <div class="accordion-item d-flex align-items-start border-0">
                        <div
                            class="pi-overview-div-1 d-flex align-items-center justify-content-center bg-body-secondary text-dark-emphasis rounded-circle flex-shrink-0">
                            <i class="ci-check fs-base"></i>
                        </div>
                        <div class="w-100 ps-md-4 ps-3">
                            <div class="d-flex align-items-center">
                                <h2 class="accordion-header h5 mb-0 me-3" id="deliveryInfoHeading">
                                    <span class="d-none d-lg-inline">Order information</span>
                                    <button type="button" class="accordion-button collapsed fs-5 d-lg-none py-1"
                                        data-bs-toggle="collapse" data-bs-target="#deliveryInfo" aria-expanded="false"
                                        aria-controls="deliveryInfo">
                                        <span class="me-2">Order information</span>
                                    </button>
                                </h2>
                            </div>
                            <div class="accordion-collapse d-lg-block collapse" id="deliveryInfo"
                                aria-labelledby="deliveryInfoHeading" data-bs-parent="#checkout">
                                <div class="accordion-body pt-md-4 p-0 pt-3">
                                    <h3 class="fs-sm mb-2">Package Details</h3>
                                    <p class="fs-sm">
                                        <span id="package_details"></span>
                                    </p>
                                    <h3 class="fs-sm mb-2">Card Details</h3>
                                    <div class="d-flex align-items-center fs-sm">
                                        <span id="card_name"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping address overview + Edit button -->
                    <div class="accordion-item d-flex align-items-start border-0">
                        <div
                            class="pi-overview-div-1 d-flex align-items-center justify-content-center bg-body-secondary text-dark-emphasis rounded-circle flex-shrink-0">
                            <i class="ci-check fs-base"></i>
                        </div>
                        <div class="w-100 ps-md-4 ps-3">
                            <div class="d-flex align-items-center">
                                <h2 class="accordion-header h5 mb-0 me-3" id="shippingAddressHeading">
                                    <span class="d-none d-lg-inline">
                                        Shipping address
                                    </span>
                                    <button type="button" class="accordion-button collapsed fs-5 d-lg-none py-1"
                                        data-bs-toggle="collapse" data-bs-target="#shippingAddress" aria-expanded="false"
                                        aria-controls="shippingAddress">
                                        <span class="me-2">
                                            Shipping address
                                        </span>
                                    </button>
                                </h2>
                            </div>
                            <div class="accordion-collapse d-lg-block collapse" id="shippingAddress"
                                aria-labelledby="shippingAddressHeading" data-bs-parent="#checkout">
                                <ul class="accordion-body list-unstyled fs-sm pt-md-4 mb-0 p-0 pt-3">
                                    <li> <span id="del_name"></span> </li>
                                    <li> <span id="del_email"></span> </li>
                                    <li> <span id="del_mobile"></span> </li>
                                    <li> <span id="del_city"></span> </li>
                                    <li> <span id="del_address"></span> </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Payment method -->
                    <div class="d-flex align-items-start">
                        <div
                            class="pi-paymnent-div d-flex align-items-center justify-content-center bg-primary rounded-circle fs-sm fw-semibold lh-1 flex-shrink-0 text-white">
                            3
                        </div>
                        <div class="w-100 ps-md-4 ps-3">
                            <h2 class="h5 mb-0">Payment</h2>

                            <!-- Promo code input -->
                            <h3 class="fs-sm mb-2 mt-3">Have a promo code? </h3>
                            <div class="input-group mb-3 mt-3">
                                <input type="text" class="form-control" placeholder="Enter promo code"
                                    id="promoCodeInput">
                                <button class="btn btn-outline-primary" type="button"
                                    id="applyPromoCodeButton">Apply</button>
                            </div>

                            <div class="form-check mb-lg-4">
                                <input type="checkbox" class="form-check-input" id="accept-terms" />
                                <label for="accept-terms" class="form-check-label nav align-items-center">
                                    I accept the
                                    <a class="nav-link text-decoration-underline fw-normal ms-1 p-0"
                                        href="terms-and-conditions.html">
                                        Terms and Conditions
                                    </a>
                                </label>
                            </div>

                            <form id="paymentForm" method="post" action="https://sandbox.payhere.lk/pay/checkout">
                                <input type="hidden" name="merchant_id" value="1228927">
                                <!-- Replace your Merchant ID -->
                                <input type="hidden" name="return_url" id="payhere_return_url"
                                    value="https://site.bisdos.com/thank-you">
                                <input type="hidden" name="cancel_url" value="https://site.bisdos.com/cancel-payment">
                                <input type="hidden" name="notify_url" value="https://site.bisdos.com/api/payment-notify">

                                <input type="hidden" name="order_id" id="payhere_ord_id">
                                <input type="hidden" name="items" id="payhere_items">
                                <input type="hidden" name="currency" id="payhere_currency">
                                <input type="hidden" name="amount" id="payhere_amount">
                                <input type="hidden" name="first_name" id="payhere_first_name">
                                <input type="hidden" name="last_name" id="payhere_last_name">
                                <input type="hidden" name="email" id="payhere_email">
                                <input type="hidden" name="phone" id="payhere_phone">
                                <input type="hidden" name="address" id="payhere_address">
                                <input type="hidden" name="city" id="payhere_city">
                                <input type="hidden" name="country" id="payhere_country">
                                <input type="hidden" name="hash" id="payhere_hash">
                                <button type="submit" class="btn btn-lg btn-primary w-100 d-none d-lg-flex">
                                    Pay &nbsp; <span id="span_final_total"> </span> LKR
                                </button>
                                <button type="submit" class="btn btn-primary w-100 d-lg-none mt-3">
                                    Pay &nbsp; <span id="span_final_total2"> </span> LKR
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order summary (sticky sidebar) -->
            <aside class="col-lg-4 offset-xl-1 pi-summary-aside">
                <div class="position-sticky pi-summary-div-1 top-0">
                    <div class="bg-body-tertiary rounded-5 mb-3 p-4">
                        <div class="p-sm-2 p-lg-0 p-xl-2">
                            <div class="border-bottom mb-4 pb-4">
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <h5 class="mb-0">Order summary</h5>
                                </div>
                                <div id="classic_white_prev" class="pi-summary-prev">
                                    <div class="img-pair">
                                        <img src="assets/img/summary/classic-white-front.webp" class="p-1"
                                            alt="professional visiting card design" />
                                        <img src="assets/img/summary/classic-white-back.webp" class="p-1"
                                            alt="QR based visiting card" />
                                    </div>
                                </div>
                                <div id="classic_black_prev" class="pi-summary-prev">
                                    <div class="img-pair">
                                        <img src="assets/img/summary/classic-black-front.webp" class="p-1"
                                            alt="elegant business card" />
                                        <img src="assets/img/summary/classic-black-back.webp" class="p-1"
                                            alt="professional looking business card" />
                                    </div>
                                </div>
                                <div id="fusion_prev" class="pi-summary-prev">
                                    <div class="img-pair">
                                        <img src="assets/img/summary/fusion-front.webp" class="p-1"
                                            alt="custom business card" />
                                        <img src="assets/img/summary/fusion-back.webp" class="p-1"
                                            alt="nfc business card" />
                                    </div>
                                </div>
                                <div id="green_prev" class="pi-summary-prev">
                                    <div class="img-pair">
                                        <img src="assets/img/summary/bamboo-front.webp" class="p-1"
                                            alt="bamboo business card" />
                                        <img src="assets/img/summary/bamboo-back.webp" class="p-1"
                                            alt="wooden digital business card" />
                                    </div>
                                </div>
                            </div>
                            <ul class="list-unstyled fs-sm mb-0 gap-3" id="order-summary">
                                <li class="d-flex justify-content-between">
                                    Subtotal :
                                    <span class="text-dark-emphasis fw-medium" id="subtotalFee">
                                        3500.00
                                    </span>
                                </li>
                                <li class="d-flex justify-content-between pi-price-li" id="opt_black_color_fee">
                                    Printing Cost:
                                    <span class="text-dark-emphasis fw-medium" id="span_black_color_fee">
                                        0.00
                                    </span>
                                </li>
                                <li class="d-flex justify-content-between pi-price-li" id="design-cost">
                                    Custom Design Fee:
                                    <span class="text-dark-emphasis fw-medium" id="span_custom_design_fee">
                                        0.00
                                    </span>
                                </li>
                                <li class="d-flex justify-content-between pi-price-li" id="eco-design-cost">
                                    Custom Engrave + Design:
                                    <span class="text-dark-emphasis fw-medium" id="span_eco_design_fee">
                                        0.00
                                    </span>
                                </li>
                                <li class="d-flex justify-content-between pi-price-li" id="promotion-value">
                                    Discount (Promo Code):
                                    <span class="text-danger fw-medium" id="span_promotion_value">
                                        0.00
                                    </span>
                                </li>
                            </ul>
                            <div class="border-top mt-4 pt-4">
                                <div class="d-flex justify-content-between mb-3">
                                    <span class="fs-sm">
                                        Estimated total:
                                    </span>
                                    <span class="h5 mb-0" id="estimated-total">
                                        3500.00
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
        <div id="termsToast"
            class="pi-toast-error toast align-items-center bg-danger position-fixed end-0 top-0 m-3 border-0 text-white"
            role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    Please accept the Terms and Conditions before proceeding.
                </div>
                <button type="button" class="btn-close btn-close-white m-auto me-2" data-bs-dismiss="toast"
                    aria-label="Close"></button>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById("paymentForm");
            const checkbox = document.getElementById("accept-terms");
            const toastEl = document.getElementById("termsToast");
            const toast = new bootstrap.Toast(toastEl);

            form.addEventListener("submit", function(e) {
                if (!checkbox.checked) {
                    e.preventDefault();
                    toast.show();
                }
            });
        });
    </script>
    <script>
        let final_total = 0.00;
        document.addEventListener('DOMContentLoaded', function() {
            const orderSummary = JSON.parse(sessionStorage.getItem('orderSummary') || '{}');
            const deliverySummery = JSON.parse(sessionStorage.getItem('deliverySummery') || '{}');

            const classicBlackPrev = document.getElementById('classic_black_prev');
            const classicWhitePrev = document.getElementById('classic_white_prev');
            const fusionPrev = document.getElementById('fusion_prev');
            const greenPrev = document.getElementById('green_prev');

            console.log(orderSummary);

            let cardRoleAndCompany = ' ';
            if (orderSummary.cardName) {
                cardRoleAndCompany += orderSummary.cardName;
                if (orderSummary.cardRole) {
                    if (orderSummary.cardCompany) {
                        cardRoleAndCompany += ' | ';
                        cardRoleAndCompany += orderSummary.cardRole
                        cardRoleAndCompany += ' | ';
                        cardRoleAndCompany += orderSummary.cardCompany;
                    } else {
                        cardRoleAndCompany += orderSummary.cardRole;
                    }
                    document.getElementById('card_name').innerText = cardRoleAndCompany;
                }
            }

            let packageSummary = '';
            if (orderSummary.package) {
                packageSummary += orderSummary.package;
                if (orderSummary.package === 'Classic') {
                    packageSummary += ' | ';
                    packageSummary += orderSummary.color;
                } else if (orderSummary.package === 'Fusion') {
                    packageSummary += ' | Custom Design ';
                } else {
                    packageSummary += ' | ';
                    if (orderSummary.ecoDesignOption === 'custom-design') {
                        packageSummary += 'With custom design';
                    } else {
                        packageSummary += 'With standard design';
                    }
                }

                if (orderSummary.packageType) {
                    packageSummary += ' | ';
                    packageSummary += orderSummary.packageType;
                }

                document.getElementById('package_details').innerText = packageSummary;
            }

            const order_id = sessionStorage.getItem('order_id');
            console.log('order_id:', order_id);

            if (deliverySummery.del_first_name && deliverySummery.del_last_name) {
                document.getElementById('del_name').innerText = deliverySummery.del_first_name + ' ' +
                    deliverySummery.del_last_name;
            }

            if (deliverySummery.del_email) {
                document.getElementById('del_email').innerText = deliverySummery.del_email;
            }

            if (deliverySummery.del_mobile) {
                document.getElementById('del_mobile').innerText = deliverySummery.del_mobile;
            }

            if (deliverySummery.del_city && deliverySummery.del_postal_code) {
                document.getElementById('del_city').innerText = deliverySummery.del_city + ' ' + deliverySummery
                    .del_postal_code;
            }

            if (deliverySummery.del_address_line) {
                document.getElementById('del_address').innerText = deliverySummery.del_address_line;
            }


            if (orderSummary.subtotal) {
                document.getElementById('subtotalFee').innerText = orderSummary.subtotal;
            }

            if (parseFloat(orderSummary.blackCardFee) > 0) {
                document.getElementById('opt_black_color_fee').style.display = 'flex';
                document.getElementById('span_black_color_fee').innerText = orderSummary.blackCardFee;
            }

            if (parseFloat(orderSummary.customDesignFee) > 0) {
                document.getElementById('design-cost').style.display = 'flex';
                document.getElementById('span_custom_design_fee').innerText = orderSummary.customDesignFee;
            }

            if (parseFloat(orderSummary.ecoDesignFee) > 0) {
                document.getElementById('eco-design-cost').style.display = 'flex';
                document.getElementById('span_eco_design_fee').innerText = orderSummary.ecoDesignFee;
            }

            if (orderSummary.total) {
                document.getElementById('estimated-total').innerText = orderSummary.total;
                document.getElementById('span_final_total').innerText = orderSummary.total;
                document.getElementById('span_final_total2').innerText = orderSummary.total;
            }

            if (orderSummary.package === 'Classic') {
                if (orderSummary.color === 'Black') {
                    greenPrev.style.display = 'none';
                    classicBlackPrev.style.display = 'block';
                    classicWhitePrev.style.display = 'none';
                    fusionPrev.style.display = 'none';
                } else {
                    greenPrev.style.display = 'none';
                    classicBlackPrev.style.display = 'none';
                    classicWhitePrev.style.display = 'block';
                    fusionPrev.style.display = 'none';
                }
            } else if (orderSummary.package === 'Fusion') {
                greenPrev.style.display = 'none';
                classicBlackPrev.style.display = 'none';
                classicWhitePrev.style.display = 'none';
                fusionPrev.style.display = 'block';
            } else if (orderSummary.package === 'Green') {
                greenPrev.style.display = 'block';
                classicBlackPrev.style.display = 'none';
                classicWhitePrev.style.display = 'none';
                fusionPrev.style.display = 'none';
            }
        });

        document.getElementById('applyPromoCodeButton').addEventListener('click', function() {
            const promoCode = document.getElementById('promoCodeInput').value;
            let orderSummary = JSON.parse(sessionStorage.getItem('orderSummary') || '{}');

            fetch('{{ route('promo-code.check') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        promo_code: promoCode,
                        order_id: sessionStorage.getItem('order_id'),
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('span_promotion_value').innerText = data.discount_value + '%';
                        document.getElementById('promotion-value').style.display = 'flex';

                        const originalTotal = parseFloat(orderSummary.total || 0);
                        const discountPercentage = parseFloat(data.discount_value);

                        const discountAmount = (originalTotal * discountPercentage) / 100;
                        const finalTotal = originalTotal - discountAmount;
                        final_total = finalTotal;

                        document.getElementById('estimated-total').innerText = finalTotal.toFixed(2);
                        document.getElementById('span_final_total').innerText = finalTotal.toFixed(2);
                        document.getElementById('span_final_total2').innerText = finalTotal.toFixed(2);


                        console.log('Updated orderSummary: ', sessionStorage.getItem('orderSummary'));

                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        });

        document.getElementById('accept-terms').addEventListener('change', function() {
            if (this.checked) {
                const orderSummary = JSON.parse(sessionStorage.getItem('orderSummary'));
                const deliverySummery = JSON.parse(sessionStorage.getItem('deliverySummery'));
                const order_id = sessionStorage.getItem('order_id');

                const rawAmount = final_total || orderSummary.total;
                const currency = "LKR";

                const formattedAmount = parseFloat(rawAmount).toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).replaceAll(',', '');

                document.getElementById('payhere_ord_id').value = order_id;
                document.getElementById('payhere_items').value = orderSummary.package;
                document.getElementById('payhere_currency').value = currency;
                document.getElementById('payhere_amount').value = formattedAmount;

                document.getElementById('payhere_first_name').value = deliverySummery.del_first_name;
                document.getElementById('payhere_last_name').value = deliverySummery.del_last_name;
                document.getElementById('payhere_email').value = deliverySummery.del_email;
                document.getElementById('payhere_phone').value = deliverySummery.del_mobile;
                document.getElementById('payhere_address').value = deliverySummery.del_address_line;
                document.getElementById('payhere_city').value = deliverySummery.del_city;
                document.getElementById('payhere_country').value = 'Sri Lanka';
                preparePayment(order_id, formattedAmount);

                console.log('Amount used:', formattedAmount);
            }
        });

        async function preparePayment(orderId, amount) {
            const response = await fetch('/api/generate-payment-data', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    order_id: orderId,
                    amount: amount
                })
            });

            const data = await response.json();

            document.querySelector('[name="merchant_id"]').value = data.merchant_id;
            document.querySelector('[name="hash"]').value = data.hash;
        }
    </script>
@endsection
