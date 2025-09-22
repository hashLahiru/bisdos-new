@php
    $orderId = request()->query('order');
@endphp

@extends('layouts2.app')

@section('title', 'BisDos | Choose Your e-Business Card Plan')
@section('meta_description',
    'Enter your delivery address to complete your BisDos digital card order. We offer fast, careful islandwide delivery
    across Sri Lanka for your convenience.')

@section('content')
    <style>
        .img-pair {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .img-pair img {
            max-width: 48%;
            height: auto;
            border-radius: 8px;
        }

        @media (max-width: 576px) {
            .img-pair img {
                max-width: 100%;
            }
        }
    </style>
    <div class="container py-5">
        <div class="row pt-sm-3 pt-lg-4 pb-md-3 pb-lg-4 pb-xl-5 pb-2 pt-1">
            <div class="col-lg-8 col-xl-7 mb-lg-0 mb-5">
                <div class="accordion d-flex flex-column pe-lg-4 pe-xl-0 gap-5" id="checkout">

                    <!-- Delivery info overview + Edit button -->
                    <div class="accordion-item d-flex align-items-start border-0">
                        <div
                            class="di-overview-div d-flex align-items-center justify-content-center bg-body-secondary text-dark-emphasis rounded-circle flex-shrink-0">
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


                    <!-- Shipping address form -->
                    <div class="d-flex align-items-start">
                        <div
                            class="di-overview-div d-flex align-items-center justify-content-center bg-primary rounded-circle fs-sm fw-semibold lh-1 flex-shrink-0 text-white">
                            2</div>
                        <div class="w-100 ps-md-4 ps-3">
                            <h1 class="h5 mb-md-4">Shipping address</h1>
                            <form class="needs-validation" novalidate="" method="POST"
                                action="{{ route('delivery-info.submit') }}">
                                @csrf
                                <input type="hidden" name="id" value="{{ $orderId }}">
                                <div class="row row-cols-1 row-cols-sm-2 g-3 g-sm-4 mb-4">
                                    <div class="col">
                                        <label class="form-label" for="del_first_name">First name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-lg" name="del_first_name"
                                            id="shipping-fn" required="">
                                    </div>
                                    <div class="col">
                                        <label class="form-label" for="del_last_name">Last name<span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-lg" name="del_last_name"
                                            id="shipping-ln" required="">
                                    </div>
                                    <div class="col">
                                        <label class="form-label" for="del_email">Email address <span
                                                class="text-danger">*</span></label>
                                        <input type="email" class="form-control form-control-lg" name="del_email"
                                            id="shipping-email" required="">
                                    </div>
                                    <div class="col">
                                        <label class="form-label" for="del_mobile">Mobile number <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-lg" name="del_mobile"
                                            id="shipping-mobile" required="">
                                    </div>
                                    <div class="col">
                                        <label class="form-label" for="del_city">City <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select form-control-lg form-control" name="del_city"
                                            required="">
                                            <option value="">Select your city</option>
                                            <option value="Ampara">Ampara</option>
                                            <option value="Anuradhapura">Anuradhapura</option>
                                            <option value="Badulla">Badulla</option>
                                            <option value="Batticaloa">Batticaloa</option>
                                            <option value="Colombo">Colombo</option>
                                            <option value="Galle">Galle</option>
                                            <option value="Gampaha">Gampaha</option>
                                            <option value="Hambantota">Hambantota</option>
                                            <option value="Jaffna">Jaffna</option>
                                            <option value="Kalutara">Kalutara</option>
                                            <option value="Kandy">Kandy</option>
                                            <option value="Kegalle">Kegalle</option>
                                            <option value="Kilinochchi">Kilinochchi</option>
                                            <option value="Kurunegala">Kurunegala</option>
                                            <option value="Mannar">Mannar</option>
                                            <option value="Matale">Matale</option>
                                            <option value="Matara">Matara</option>
                                            <option value="Monaragala">Monaragala</option>
                                            <option value="Mullaitivu">Mullaitivu</option>
                                            <option value="Nuwara Eliya">Nuwara Eliya</option>
                                            <option value="Polonnaruwa">Polonnaruwa</option>
                                            <option value="Puttalam">Puttalam</option>
                                            <option value="Ratnapura">Ratnapura</option>
                                            <option value="Trincomalee">Trincomalee</option>
                                            <option value="Vavuniya">Vavuniya</option>
                                        </select>
                                    </div>
                                    <div class="col">
                                        <label class="form-label" for="del_postal_code">Postcode <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-lg" name="del_postal_code"
                                            id="shipping-postcode" required="">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="del_address_line">House / apartment number and street
                                        address <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-lg" name="del_address_line"
                                        id="shipping-address" required="">
                                </div>
                                <button type="submit" class="btn btn-lg btn-primary w-100 d-none d-lg-flex">
                                    Continue
                                    <i class="ci-chevron-right fs-lg me-n1 ms-1"></i>
                                </button>
                                <button type="submit" class="btn btn-primary w-100 d-lg-none mt-3">
                                    Continue
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Payment -->
                    <div class="d-flex align-items-start">
                        <div
                            class="di-overview-div d-flex align-items-center justify-content-center bg-body-secondary text-body-secondary rounded-circle fs-sm fw-semibold lh-1 flex-shrink-0">
                            3</div>
                        <h2 class="h5 text-body-secondary ps-md-4 mb-0 ps-3">Payment</h2>
                    </div>
                </div>
            </div>


            <!-- Order summary (sticky sidebar) -->
            <aside class="col-lg-4 offset-xl-1 di-summary-aside">
                <div class="position-sticky di-summary-div-1 top-0">
                    <div class="bg-body-tertiary rounded-5 mb-3 p-4">
                        <div class="p-sm-2 p-lg-0 p-xl-2">
                            <div class="border-bottom mb-4 pb-4">
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <h5 class="mb-0">Order summary</h5>
                                </div>
                                <div id="classic_white_prev" class="di-summary-img-prev">
                                    <div class="img-pair">
                                        <img src="assets/img/summary/classic-white-front.webp" class="p-1"
                                            alt="iPhone" />
                                        <img src="assets/img/summary/classic-white-back.webp" class="p-1"
                                            alt="iPhone" />
                                    </div>
                                </div>
                                <div id="classic_black_prev" class="di-summary-img-prev">
                                    <div class="img-pair">
                                        <img src="assets/img/summary/classic-black-front.webp" class="p-1"
                                            alt="iPhone" />
                                        <img src="assets/img/summary/classic-black-back.webp" class="p-1"
                                            alt="iPhone" />
                                    </div>
                                </div>
                                <div id="fusion_prev" class="di-summary-img-prev">
                                    <div class="img-pair">
                                        <img src="assets/img/summary/fusion-front.webp" class="p-1" alt="iPhone" />
                                        <img src="assets/img/summary/fusion-back.webp" class="p-1" alt="iPhone" />
                                    </div>
                                </div>
                                <div id="green_prev" class="di-summary-img-prev">
                                    <div class="img-pair">
                                        <img src="assets/img/summary/bamboo-front.webp" class="p-1" alt="iPhone" />
                                        <img src="assets/img/summary/bamboo-back.webp" class="p-1" alt="iPhone" />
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
                                <li class="d-flex justify-content-between di-summary-prices" id="opt_black_color_fee">
                                    Printing Cost:
                                    <span class="text-dark-emphasis fw-medium" id="span_black_color_fee">
                                        0.00
                                    </span>
                                </li>
                                <li class="d-flex justify-content-between di-summary-prices" id="design-cost">
                                    Custom Design Fee:
                                    <span class="text-dark-emphasis fw-medium" id="span_custom_design_fee">
                                        0.00
                                    </span>
                                </li>
                                <li class="d-flex justify-content-between di-summary-prices" id="eco-design-cost">
                                    Custom Engrave + Design:
                                    <span class="text-dark-emphasis fw-medium" id="span_eco_design_fee">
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
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const orderSummary = JSON.parse(sessionStorage.getItem('orderSummary') || '{}');
            console.log('Order Summary:', orderSummary);

            const urlParams = new URLSearchParams(window.location.search);
            const orderId = urlParams.get('order');
            sessionStorage.setItem('order_id', orderId);

            const classicBlackPrev = document.getElementById('classic_black_prev');
            const classicWhitePrev = document.getElementById('classic_white_prev');
            const fusionPrev = document.getElementById('fusion_prev');
            const greenPrev = document.getElementById('green_prev');

            const deliveryForm = document.querySelector('form[action="{{ route('delivery-info.submit') }}"]');
            deliveryForm.addEventListener('submit', function(e) {
                // Collect delivery info
                const deliveryInfo = {
                    del_first_name: document.querySelector('[name="del_first_name"]').value,
                    del_last_name: document.querySelector('[name="del_last_name"]').value,
                    del_email: document.querySelector('[name="del_email"]').value,
                    del_mobile: document.querySelector('[name="del_mobile"]').value,
                    del_city: document.querySelector('[name="del_city"]').value,
                    del_postal_code: document.querySelector('[name="del_postal_code"]').value,
                    del_address_line: document.querySelector('[name="del_address_line"]').value,
                    order_id: orderId
                };

                // Save to sessionStorage
                sessionStorage.setItem('deliverySummery', JSON.stringify(deliveryInfo));
                console.log('Saved delivery info:', deliveryInfo);
            });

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
                        cardRoleAndCompany += ' | ';
                        cardRoleAndCompany += orderSummary.cardRole;
                    }
                    document.getElementById('card_name').innerText = cardRoleAndCompany;
                } else {
                    cardRoleAndCompany += ' | ';
                    cardRoleAndCompany += orderSummary.cardCompany;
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
    </script>
@endsection
