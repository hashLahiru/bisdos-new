@extends('layouts2.app')

@section('title', 'BisDos | Digital Business Cards for You')
@section('meta_description',
    'Choose your digital business card package and customize your details. Start your BisDos
    order today with advanced NFC and QR code options for easy sharing.')

@section('content')
    <div class="container py-5">
        <div class="row pt-sm-3 pt-lg-4 pb-md-3 pb-lg-4 pb-xl-5 pb-2 pt-1">
            <div class="col-lg-8 col-xl-7 mb-lg-0 mb-5">
                <div class="d-flex flex-column pe-lg-4 pe-xl-0 gap-5">
                    <div class="d-flex align-items-start">
                        <div
                            class="oi-div-1 d-flex align-items-center justify-content-center bg-primary rounded-circle fs-sm fw-semibold lh-1 flex-shrink-0 text-white">
                            1
                        </div>
                        <div class="ps-md-4 oi-div-2 flex-shrink-0 flex-grow-0 ps-3">
                            <h1 class="h5 mb-md-4">
                                Order information
                            </h1>
                            <form class="needs-validation" novalidate="" id="orderForm" method="POST"
                                action="{{ route('order-info.submit') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="row row-cols-1 row-cols-sm-1 g-3 g-sm-4 mb-4">
                                    <div class="col">
                                        <label class="form-label">Package <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-lg package-select" id="package-select"
                                            name="package" required>
                                            <option value="">Select your package</option>

                                            {{-- <option value="Classic" disabled
                                                {{ old('package') == 'Classic' ? 'selected' : '' }}>
                                                BisDos Classic
                                                (Standard Design)</option>
                                            <option value="Fusion" disabled
                                                {{ old('package') == 'Fusion' ? 'selected' : '' }}>
                                                BisDos Fusion (Custom Design)</option> --}}

                                            <option value="Classic" disabled
                                                {{ old('package') == 'Classic' ? 'selected' : '' }}>
                                                BisDos Classic
                                                (Inactive Temporarily)</option>
                                            <option value="Fusion" disabled
                                                {{ old('package') == 'Fusion' ? 'selected' : '' }}>
                                                BisDos Fusion (Inactive Temporarily)</option>
                                            <option value="Green" {{ old('package') == 'Green' ? 'selected' : '' }}>BisDos
                                                Green(Wooden Bamboo Card)</option>
                                        </select>
                                        <div class="invalid-feedback">Please select a package.</div>
                                        <div class="form-text package-info oi-package-subtext" id="info_classic">
                                            Your card will be printed using our standard design with premium quality
                                            materials.
                                        </div>
                                        <div class="form-text package-info oi-package-subtext" id="info_fusion">
                                            Get a fully custom-designed card with unlimited design revisions and premium
                                            finishes.
                                        </div>
                                        <div class="form-text package-info oi-package-subtext" id="info_green">
                                            Eco-friendly wooden bamboo card with engraved design. Perfect for making a
                                            sustainable impression.
                                        </div>
                                    </div>
                                    <div class="col" id="color_options">
                                        <label class="form-label mb-2 pb-1">Select Color: <span class="text-body fw-normal"
                                                id="colorOption">White</span></label>
                                        <div class="d-flex flex-wrap gap-2">
                                            <input type="radio" class="btn-check color-radio" name="color"
                                                id="color-white" value="White" checked>
                                            <label for="color-white"
                                                class="btn btn-icon btn-sm btn-outline-secondary oi-classic-color-text oi-classic-color-text">WHITE</label>
                                            <input type="radio" class="btn-check color-radio" name="color"
                                                id="color-black" value="Black">
                                            <label for="color-black"
                                                class="btn btn-icon btn-sm btn-outline-secondary oi-classic-color-text oi-classic-color-text">BLACK</label>
                                        </div>
                                        <div class="invalid-feedback">Please select a color.</div>
                                        <div class="form-text color-info">
                                            Black cards require special printing techniques which may incur additional
                                            costs.
                                        </div>
                                    </div>
                                    <div class="col oi-design-upload-div" id="design_1">
                                        <label class="form-label">Card Design <span class="text-danger">*</span></label>
                                        <div class="form-check">
                                            <input type="radio" class="form-check-input design-option"
                                                name="design_option" id="have-design" value="have-design" checked>
                                            <label for="have-design" class="form-check-label">I have a design</label>
                                        </div>
                                        <div class="form-check">
                                            <input type="radio" class="form-check-input design-option"
                                                name="design_option" id="no-design" value="no-design">
                                            <label for="no-design" class="form-check-label">I don't have a design</label>
                                        </div>
                                        <div class="invalid-feedback">Please select a design option.</div>
                                        <div class="form-text oi-design-upload-sub" id="info_design_upload">
                                            Our expert design team will create a custom design just for you.
                                        </div>
                                    </div>
                                    <div class="col oi-fusion-uploader" id="design_upload">
                                        <label for="file-input" class="form-label">Upload Design <span
                                                class="text-danger">*</span></label>
                                        <input type="file" class="form-control" id="file-input" name="design_file"
                                            accept=".jpg,.jpeg,.png,.pdf">
                                        <div class="invalid-feedback">Please upload your design file.</div>
                                        <div class="form-text">
                                            For best results, upload high-resolution files (1050 x 600 pixels at 300 DPI) in
                                            PDF, PNG or JPG format.
                                        </div>
                                    </div>
                                    <div class="col oi-green-uploader" id="design_2">
                                        <label class="form-label">Card Design <span class="text-danger">*</span></label>
                                        <div class="form-check">
                                            <input type="radio" class="form-check-input eco-design-option"
                                                name="eco_design_option" id="standard-design" value="standard-design"
                                                checked>
                                            <label for="standard-design" class="form-check-label">Use the standard
                                                design</label>
                                        </div>
                                        <div class="form-check">
                                            <input type="radio" class="form-check-input eco-design-option"
                                                name="eco_design_option" id="custom-design" value="custom-design">
                                            <label for="custom-design" class="form-check-label">I want a custom
                                                design</label>
                                        </div>
                                        <div class="invalid-feedback">Please select a design option.</div>
                                        <div class="form-text" id="green_text">
                                            Our engraving specialists will work with you to create a unique wooden card
                                            design.
                                        </div>
                                    </div>
                                    <div class="col">
                                        <label class="form-label">Package Type <span class="text-danger">*</span></label>
                                        <select class="form-select" id="package_type" name="package_type" required>
                                            <option value="">Select your package</option>
                                            <option value="Standard"
                                                {{ old('package_type') == 'Standard' ? 'selected' : '' }}>Standard (No
                                                Subscription Fee)</option>
                                            <option value="Premium"
                                                {{ old('package_type') == 'Premium' ? 'selected' : '' }}>Premium (Include
                                                Subscription Fee)</option>
                                        </select>
                                        <div class="invalid-feedback">Please select a package type.</div>
                                        <div class="form-text">
                                            Premium plan includes: Free personal portfolio site, lead management system,
                                            integration with up to 6 social media accounts, and contact collection when
                                            someone scans your card. Includes 1 year free subscription (990.00 LKR/yr
                                            after).
                                        </div>
                                    </div>
                                    <div class="col">
                                        <label for="card-name" class="form-label">Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-lg" id="card-name"
                                            name="name" value="{{ old('name') }}" required>
                                        <div class="invalid-feedback">Please provide your name.</div>
                                        <div class="form-text">
                                            The name that will be prominently displayed on your business card
                                        </div>
                                    </div>
                                    <div class="col">
                                        <label for="shipping-ln" class="form-label">Role <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-lg" id="shipping-ln"
                                            name="role" value="{{ old('role') }}" required>
                                        <div class="invalid-feedback">Please provide your role.</div>
                                        <div class="form-text">
                                            Your professional title that appears below your name
                                        </div>
                                    </div>
                                    <div class="col">
                                        <label for="shipping-email" class="form-label">Company Name </label>
                                        <input type="text" class="form-control form-control-lg" id="shipping-email"
                                            name="company" value="{{ old('company') }}">
                                        <div class="invalid-feedback">Please provide your company name.</div>
                                        <div class="form-text">
                                            Optional: Your company name and logo can be included in the design
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="subtotal" id="hidden_subtotal">
                                <input type="hidden" name="total" id="hidden_total">
                                <input type="hidden" name="black_card_fee" id="hidden_blackCardFee">
                                <input type="hidden" name="custom_design_fee" id="hidden_customDesignFee">
                                <input type="hidden" name="eco_design_fee" id="hidden_ecoDesignFee">
                                <button type="submit" class="btn btn-lg btn-primary w-100 d-none d-lg-flex">
                                    Continue
                                    <i class="ci-chevron-right fs-lg me-n1 ms-1"></i>
                                </button>

                                <!-- Visible only on smaller screens -->
                                <button type="submit" class="btn btn-primary w-100 d-lg-none mt-3">
                                    Continue
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Shipping address -->
                    <div class="d-flex align-items-start">
                        <div
                            class="oi-shipping d-flex align-items-center justify-content-center bg-body-secondary text-body-secondary rounded-circle fs-sm fw-semibold lh-1 flex-shrink-0">
                            2
                        </div>
                        <h2 class="h5 text-body-secondary ps-md-4 mb-0 ps-3">
                            Shipping address
                        </h2>
                    </div>

                    <!-- Payment -->
                    <div class="d-flex align-items-start">
                        <div
                            class="oi-shipping d-flex align-items-center justify-content-center bg-body-secondary text-body-secondary rounded-circle fs-sm fw-semibold lh-1 flex-shrink-0">
                            3
                        </div>
                        <h2 class="h5 text-body-secondary ps-md-4 mb-0 ps-3">
                            Payment
                        </h2>
                    </div>
                </div>
            </div>

            <!-- Order summary (sticky sidebar) -->
            <aside class="col-lg-4 offset-xl-1 oi-summary-aside">
                <div class="position-sticky oi-summary-div-1 top-0">
                    <div class="bg-body-tertiary rounded-5 mb-3 p-4">
                        <div class="p-sm-2 p-lg-0 p-xl-2">
                            <div class="border-bottom mb-4 pb-4">
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <h5 class="mb-0">Order summary</h5>
                                </div>
                                <div id="classic_white_prev" class= 'oi-summary-prev'>
                                    <div class="img-pair">
                                        <img src="assets/img/summary/classic-white-front.webp" class="p-1"
                                            alt="iPhone" />
                                        <img src="assets/img/summary/classic-white-back.webp" class="p-1"
                                            alt="iPhone" />
                                    </div>
                                </div>
                                <div id="classic_black_prev" class= 'oi-summary-prev'>
                                    <div class="img-pair">
                                        <img src="assets/img/summary/classic-black-front.webp" class="p-1"
                                            alt="iPhone" />
                                        <img src="assets/img/summary/classic-black-back.webp" class="p-1"
                                            alt="iPhone" />
                                    </div>
                                </div>
                                <div id="fusion_prev" class= 'oi-summary-prev'>
                                    <div class="img-pair">
                                        <img src="assets/img/summary/fusion-front.webp" class="p-1" alt="iPhone" />
                                        <img src="assets/img/summary/fusion-back.webp" class="p-1" alt="iPhone" />
                                    </div>
                                </div>
                                <div id="green_prev" class= 'oi-summary-prev'>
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
                                <li class="d-flex justify-content-between oi-price-summary-li" id="opt_black_color_fee">
                                    Printing Cost:
                                    <span class="text-dark-emphasis fw-medium" id="span_black_color_fee">
                                        0.00
                                    </span>
                                </li>
                                <li class="d-flex justify-content-between oi-price-summary-li" id="design-cost">
                                    Custom Design Fee:
                                    <span class="text-dark-emphasis fw-medium" id="span_custom_design_fee">
                                        0.00
                                    </span>
                                </li>
                                <li class="d-flex justify-content-between oi-price-summary-li" id="eco-design-cost">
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
        const basePrices = {
            Classic: 3500,
            Fusion: 5000,
            Green: 6500
        };

        let blackCardFee = 0;
        let customDesignFee = 0;
        let ecoDesignFee = 0;

        const subtotalElem = document.getElementById('subtotalFee');
        const totalElem = document.getElementById('estimated-total');
        const blackCostElem = document.getElementById('opt_black_color_fee');
        const spanBlackColorFee = document.getElementById('span_black_color_fee');
        const designCostElem = document.getElementById('design-cost');
        const spanCustomDesignFee = document.getElementById('span_custom_design_fee')
        const ecoDesignCostElem = document.getElementById('eco-design-cost');
        const infoDesignUpload = document.getElementById('info_design_upload');
        const spanEcoDesignCost = document.getElementById('span_eco_design_fee');
        const orderForm = document.getElementById('orderForm');


        function updateOrderSummary() {
            const selectedPackage = document.getElementById('package-select').value;
            const designUpload = document.getElementById('design_upload');
            const selectedColor = document.querySelector('input[name="color"]:checked')?.value;
            const designOption = document.querySelector('input[name="design_option"]:checked');
            const ecoDesignOption = document.querySelector('input[name="eco_design_option"]:checked');
            const classicWhitePrev = document.getElementById('classic_white_prev');
            const classicBlackPrev = document.getElementById('classic_black_prev');
            const fusionPrev = document.getElementById('fusion_prev');
            const greenPrev = document.getElementById('green_prev');

            const greenText = document.getElementById('green_text');
            const classicLabel = document.getElementById('info_classic');
            const fusionLabel = document.getElementById('info_fusion');
            const greenLabel = document.getElementById('info_green');

            let total = 0;
            let subtotal = 0;

            if (basePrices[selectedPackage]) {
                subtotal = basePrices[selectedPackage];
                total = basePrices[selectedPackage];
            }

            if (selectedColor === 'Black') {
                blackCardFee = 1000;
                blackCostElem.style.display = 'flex';

                classicBlackPrev.style.display = 'block';
                classicWhitePrev.style.display = 'none';
                fusionPrev.style.display = 'none';
                greenPrev.style.display = 'none';
            } else {
                blackCardFee = 0;
                blackCostElem.style.display = 'none';
                spanBlackColorFee.textContent = '0.00';

                classicWhitePrev.style.display = 'block';
                classicBlackPrev.style.display = 'none';
                fusionPrev.style.display = 'none';
                greenPrev.style.display = 'none';
            }

            if (selectedPackage !== 'Classic') {
                classicLabel.style.display = 'block';
                color_options.style.display = 'none';
            } else {
                color_options.style.display = 'block';
                customDesignFee = 0;
                classicLabel.style.display = 'block';
                fusionLabel.style.display = 'none';
                greenLabel.style.display = 'none';
            }

            if (selectedPackage === 'Fusion') {
                fusionPrev.style.display = 'block';
                classicBlackPrev.style.display = 'none';
                classicWhitePrev.style.display = 'none';
                greenPrev.style.display = 'none';

                fusionLabel.style.display = 'block';
                classicLabel.style.display = 'none';
                greenLabel.style.display = 'none';

                blackCardFee = 0;
                ecoDesignFee = 0;
                if (designOption?.value === 'have-design') {
                    customDesignFee = 0;
                    designCostElem.style.display = 'none';
                    designUpload.style.display = 'block';
                    infoDesignUpload.style.display = 'none';

                } else {
                    customDesignFee = 2000;
                    total += customDesignFee;
                    designCostElem.style.display = 'flex';
                    designUpload.style.display = 'none';
                    infoDesignUpload.style.display = 'block';
                }
            } else {
                designCostElem.style.display = 'none';
                designUpload.style.display = 'none';
            }

            if (selectedPackage === 'Green') {
                greenPrev.style.display = 'block';
                classicBlackPrev.style.display = 'none';
                classicWhitePrev.style.display = 'none';
                fusionPrev.style.display = 'none';

                greenLabel.style.display = 'block';
                classicLabel.style.display = 'none';
                fusionLabel.style.display = 'none';

                blackCardFee = 0;
                customDesignFee = 0;
                if (ecoDesignOption?.value === 'custom-design') {
                    ecoDesignFee = 2000;
                    total += ecoDesignFee;
                    ecoDesignCostElem.style.display = 'flex';
                    greenText.style.display = 'flex';
                } else {
                    ecoDesignFee = 0;
                    ecoDesignCostElem.style.display = 'none';
                    greenText.style.display = 'none';
                }
            } else {
                ecoDesignCostElem.style.display = 'none';
            }

            total += blackCardFee;
            subtotalElem.textContent = subtotal.toFixed(2);
            totalElem.textContent = total.toFixed(2);
            spanBlackColorFee.textContent = blackCardFee.toFixed(2);
            spanCustomDesignFee.textContent = customDesignFee.toFixed(2);
            spanEcoDesignCost.textContent = ecoDesignFee.toFixed(2);

            document.getElementById('hidden_subtotal').value = subtotal.toFixed(2);
            document.getElementById('hidden_total').value = total.toFixed(2);
            document.getElementById('hidden_blackCardFee').value = blackCardFee.toFixed(2);
            document.getElementById('hidden_customDesignFee').value = customDesignFee.toFixed(2);
            document.getElementById('hidden_ecoDesignFee').value = ecoDesignFee.toFixed(2);

            let cardName = document.getElementById('card-name').value;
            let cardRole = document.getElementById('shipping-ln').value;
            let cardCompany = document.getElementById('shipping-email').value;
            let packageType = document.getElementById('package_type');


            sessionStorage.setItem('orderSummary', JSON.stringify({
                package: selectedPackage,
                color: selectedColor,
                designOption: designOption?.value,
                ecoDesignOption: ecoDesignOption?.value,
                packageType: packageType?.value,
                cardName: cardName,
                cardRole: cardRole,
                cardCompany: cardCompany,
                subtotal: subtotal.toFixed(2),
                total: total.toFixed(2),
                blackCardFee: blackCardFee.toFixed(2),
                customDesignFee: customDesignFee.toFixed(2),
                ecoDesignFee: ecoDesignFee.toFixed(2)
            }));
        }

        function toggleDesignSections() {
            const selectedPackage = document.getElementById('package-select').value;
            const designOption = document.querySelector('input[name="design_option"]:checked');

            document.getElementById('design_1').style.display = selectedPackage === 'Fusion' ? 'block' : 'none';
            document.getElementById('design_upload').style.display = (selectedPackage === 'Fusion' && designOption
                ?.value === 'have-design') ? 'block' : 'none';
            document.getElementById('design_2').style.display = selectedPackage === 'Green' ? 'block' : 'none';

            updateOrderSummary();
        }

        function validateForm() {
            const selectedPackage = document.getElementById('package-select').value;
            const form = document.getElementById('orderForm');

            form.addEventListener('submit', function(event) {
                const selectedPackage = document.getElementById('package-select').value;

                // Temporarily remove 'required' from optional fields
                document.getElementById('shipping-email').removeAttribute('required');
                document.getElementById('shipping-ln').removeAttribute('required');

                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                    form.classList.add('was-validated');
                    return false;
                }

                // Additional package-specific validations
                if (selectedPackage === 'Classic') {
                    const colorSelected = document.querySelector('input[name="color"]:checked');
                    if (!colorSelected) {
                        document.getElementById('color_options').querySelector('.invalid-feedback').style.display =
                            'block';
                        event.preventDefault();
                        return false;
                    }
                }

                if (selectedPackage === 'Fusion') {
                    const designOption = document.querySelector('input[name="design_option"]:checked');
                    if (!designOption) {
                        document.getElementById('design_1').querySelector('.invalid-feedback').style.display =
                            'block';
                        event.preventDefault();
                        return false;
                    }

                    if (designOption.value === 'have-design') {
                        const fileInput = document.getElementById('file-input');
                        if (!fileInput.files || fileInput.files.length === 0) {
                            fileInput.classList.add('is-invalid');
                            event.preventDefault();
                            return false;
                        } else {
                            fileInput.classList.remove('is-invalid');
                        }
                    }
                }

                if (selectedPackage === 'Green') {
                    const ecoDesignOption = document.querySelector('input[name="eco_design_option"]:checked');
                    if (!ecoDesignOption) {
                        document.getElementById('design_2').querySelector('.invalid-feedback').style.display =
                            'block';
                        event.preventDefault();
                        return false;
                    }
                }

                // If all is good
                form.classList.add('was-validated');
            });

            return true;
        }

        document.getElementById('package-select').addEventListener('change', () => {
            updateOrderSummary();
            toggleDesignSections();
        });

        document.querySelectorAll('input[name="color"]').forEach(el => {
            el.addEventListener('change', updateOrderSummary);
        });

        document.querySelectorAll('input[name="design_option"]').forEach(el => {
            el.addEventListener('change', () => {
                updateOrderSummary();
                toggleDesignSections();
            });
        });

        document.querySelectorAll('input[name="eco_design_option"]').forEach(el => {
            el.addEventListener('change', updateOrderSummary);
        });

        orderForm.addEventListener('submit', validateForm);

        updateOrderSummary();
    </script>
@endsection
