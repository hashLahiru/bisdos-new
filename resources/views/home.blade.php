@extends('layouts2.app')
@section('title', 'BisDos | The Perfect Digital Business Card Plan')
@section('meta_description',
    'Get
    Instantly share contact details with BisDos NFC + QR digital business cards. One card for life—customizable, affordable,
    fast delivery. Ideal for Sri Lankan professionals.')

@section('content')
    <section class="position-relative bg-body-tertiary hm-hero-section overflow-hidden">
        <div class="position-relative z-1 pb-sm-5 container pb-4 pt-5">
            <div class="row py-md-4 py-lg-5 mt-xl-2 mb-xl-5">
                <div class="col-lg-6 pt-xxl-4">
                    <h1 class="d-flex flex-column text-uppercase fst-italic pb-lg-3 mb-lg-4 hm-hero-title text-white"><span
                            class="d-none d-lg-block hm-hero-span-lg">Connect</span><span
                            class="d-none d-lg-block hm-hero-span-lg">Share</span><span
                            class="d-none d-lg-block hm-hero-span-lg">Grow</span><span
                            class="d-none d-md-block d-lg-none hm-hero-md">Connect</span><span
                            class="d-none d-md-block d-lg-none hm-hero-md">Share</span><span
                            class="d-none d-md-block d-lg-none hm-hero-md">Grow</span><span
                            class="d-md-none hm-hero-sm">Connect</span><span class="d-md-none hm-hero-sm">Share</span><span
                            class="d-md-none hm-hero-sm">Grow</span></h1>
                </div>
                <div class="col-lg-6 d-flex justify-content-end pt-4">
                    <div class="vstack justify-content-end align-items-end gap-lg-3 gap-2">
                        <div
                            class="d-flex align-items-center rounded-pill px-sm-4 hm-hero-text2 mb-1 border border-white border-opacity-25 bg-white bg-opacity-25 px-3 text-white">
                            <i class="ci-send fs-5 me-2"></i>
                            <div class="fw-medium">Instantly share contact details</div>
                        </div>
                        <div
                            class="d-flex align-items-center rounded-pill px-sm-4 hm-hero-text2 mb-1 border border-white border-opacity-25 bg-white bg-opacity-25 px-3 text-white">
                            <i class="ci-leaf fs-5 me-2"></i>
                            <div class="fw-medium">Eco-friendly, paperless solution</div>
                        </div>
                        <div
                            class="d-flex align-items-center rounded-pill px-sm-4 hm-hero-text2 mb-1 border border-white border-opacity-25 bg-white bg-opacity-25 px-3 text-white">
                            <i class="ci-settings fs-5 me-2"></i>
                            <div class="fw-medium">Customizable and professional design</div>
                        </div>
                    </div>
                </div>
            </div>
        </div><img src="assets/img/home/single-product/hero/foreground2.webp"
            class="position-absolute w-100 h-100 object-fit-cover z-2 d-none d-md-block start-0 top-0"
            alt="Foreground image"> <img src="assets/img/home/single-product/hero/background2.webp"
            class="position-absolute w-100 h-100 object-fit-cover start-0 top-0" alt="Background image">
    </section>
    <section class="pt-sm-3 pt-md-4 pt-lg-5 my-xxl-3 container pb-5 pt-2">
        <div class="row justify-content-center pb-lg-5 mb-md-3 mb-lg-0 pb-4 pt-5">
            <div class="col-lg-6 text-center">
                <h2 class="display-4 mb-0">The Smart Way to Network.</h2>
                <p>Say goodbye to paper business cards and hello to a smarter, more efficient way to share your professional
                    identity. With BisDos Digital Business Cards, you can instantly share your contact information by simply
                    tapping on NFC-enabled phones or by using a QR code for non-NFC devices.</p>
            </div>
        </div>
        <div class="row align-items-center justify-content-center pb-lg-0 mb-lg-5 mb-4 pb-3">
            <div class="col-md-4 mb-md-0 mb-4">
                <div class="vstack gap-lg-5 gap-4">
                    <div class="vstack align-items-center gap-2 text-center"><i
                            class="ci-rss fs-5 hm-section-2-i mb-3 me-2"></i>
                        <h3 class="h6 mb-0">Instant Contact Sharing</h3>
                        <p class="mb-0">Effortlessly share your contact information with just a tap. Say goodbye to paper
                            cards and connect instantly.</p>
                    </div>
                    <div class="vstack align-items-center gap-2 text-center"><i
                            class="ci-settings fs-5 hm-section-2-i mb-3 me-2"></i>
                        <h3 class="h6 mb-0">Customizable Designs</h3>
                        <p class="mb-0">Reflect your personal or business brand with customizable digital card designs
                            that stand out.</p>
                    </div>
                </div>
            </div>
            <div class="col-8 col-sm-6 col-md-4 mb-md-0 mb-4">
                <div class="ratio hm-section-2-img"><img src="assets/img/home/single-product/01.webp" alt="Image"></div>
            </div>
            <div class="col-md-4">
                <div class="vstack gap-lg-5 gap-4">
                    <div class="vstack align-items-center gap-2 text-center"><i
                            class="ci-lock fs-5 hm-section-2-i mb-3 me-2"></i>
                        <h3 class="h6 mb-0">Secure and Private</h3>
                        <p class="mb-0">Your information is safe with us. Share only what you want, keeping your data
                            secure and private.</p>
                    </div>
                    <div class="vstack align-items-center gap-2 text-center"><i
                            class="ci-activity fs-5 hm-section-2-i mb-3 me-2"></i>
                        <h3 class="h6 mb-0">Analytics and Insights</h3>
                        <p class="mb-0">Track views and interactions to understand how your card is performing and follow
                            up effectively.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center"><button type="button" class="btn btn-lg btn-dark rounded-pill"
                onclick='window.location.href="/order-info"'>Get Your Digital Business Card</button></div>
    </section>
    <section class="pt-sm-3 pt-md-4 pt-lg-5 my-xxl-3 container pb-5 pt-2">
        <div class="row mb-4">
            <div class="col-md-5 order-md-2 mb-md-0 mb-4">
                <div class="position-relative h-100 bg-body-tertiary rounded-5 overflow-hidden">
                    <div class="d-none d-md-block hm-feature-div-1 hm-feature-div-1"></div>
                    <div class="d-none d-sm-block d-md-none hm-feature-div-2"></div>
                    <div class="d-sm-none hm-feature-div-3"></div><img src="assets/img/home/single-product/feature-01.webp"
                        class="position-absolute w-100 h-100 object-fit-cover start-0 top-0" alt="Image">
                </div>
            </div>
            <div class="col-md-7 order-md-1">
                <div class="d-flex align-items-center h-100 bg-body-tertiary rounded-5 p-xl-5 p-4">
                    <div class="p-sm-3 p-xxl-2">
                        <h2 class="mb-lg-4">Sustainable & Smart</h2>
                        <p class="fs-lg pb-sm-2 pb-lg-3">Say goodbye to paper waste and embrace seamless, eco-friendly
                            networking. With just a tap, you can share unlimited contact details effortlessly, eliminating
                            the need for traditional business cards. Make a smarter choice for the planet while simplifying
                            your connections.</p>
                        <div class="d-flex flex-column flex-sm-row gap-lg-3 gap-2">
                            <div
                                class="d-flex align-items-center text-body-emphasis bg-body rounded-pill hm-feature-div-4 px-3 shadow">
                                <i class="ci-leaf me-2"></i>
                                <div class="fs-sm fw-medium">Go Green with Zero Paper Waste</div>
                            </div>
                            <div
                                class="d-flex align-items-center text-body-emphasis bg-body rounded-pill hm-feature-div-4 px-3 shadow">
                                <i class="ci-sun me-2"></i>
                                <div class="fs-sm fw-medium">Smart, Effortless Networking</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-5 mb-md-0 mb-4">
                <div class="position-relative h-100 bg-body-tertiary rounded-5 overflow-hidden">
                    <div class="d-none d-md-block hm-feature-div-1"></div>
                    <div class="d-none d-sm-block d-md-none hm-feature-div-2"></div>
                    <div class="d-sm-none hm-feature-div-3"></div><img src="assets/img/home/single-product/feature-02.webp"
                        class="position-absolute w-100 h-100 object-fit-cover start-0 top-0" alt="Image">
                </div>
            </div>
            <div class="col-md-7">
                <div class="d-flex align-items-center h-100 bg-body-tertiary rounded-5 p-xl-5 p-4">
                    <div class="p-sm-3 p-xxl-2">
                        <h2 class="mb-lg-4 pt-lg-3">Your Personal Digital Hub</h2>
                        <p class="fs-lg pb-sm-2 pb-lg-3">Take networking to the next level with your own customizable
                            portfolio website and a built-in lead generation tool. Showcase your work, capture new
                            opportunities, and grow your professional presence—all in one powerful platform designed to help
                            you stand out.</p>
                        <div class="d-flex flex-column flex-sm-row gap-lg-3 gap-2">
                            <div
                                class="d-flex align-items-center text-body-emphasis bg-body rounded-pill hm-feature-div-4 px-3 shadow">
                                <i class="ci-globe me-2"></i>
                                <div class="fs-sm fw-medium">Stand Out with a Personal Website</div>
                            </div>
                            <div
                                class="d-flex align-items-center text-body-emphasis bg-body rounded-pill hm-feature-div-4 px-3 shadow">
                                <i class="ci-activity me-2"></i>
                                <div class="fs-sm fw-medium">Capture & Track New Leads</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-5 order-md-2 mb-md-0 mb-4">
                <div class="position-relative h-100 bg-body-tertiary rounded-5 overflow-hidden">
                    <div class="d-none d-md-block hm-feature-div-1"></div>
                    <div class="d-none d-sm-block d-md-none hm-feature-div-2"></div>
                    <div class="d-sm-none hm-feature-div-3"></div><img
                        src="assets/img/home/single-product/feature-03.webp"
                        class="position-absolute w-100 h-100 object-fit-cover start-0 top-0" alt="Image">
                </div>
            </div>
            <div class="col-md-7 order-md-1">
                <div class="d-flex align-items-center h-100 bg-body-tertiary rounded-5 p-xl-5 p-4">
                    <div class="p-sm-3 p-xxl-2">
                        <h2 class="mb-lg-4">Built to Last, Rain or Shine</h2>
                        <p class="fs-lg pb-sm-2 pb-lg-3">Crafted for durability, these high-quality, water-resistant cards
                            are designed to withstand any environment. Whether in a busy office, an outdoor event, or on the
                            go, your card remains intact, ensuring long-term use without wear and tear.</p>
                        <div class="d-flex flex-column flex-sm-row gap-lg-3 gap-2">
                            <div
                                class="d-flex align-items-center text-body-emphasis bg-body rounded-pill hm-feature-div-4 px-3 shadow">
                                <i class="ci-umbrella me-2"></i>
                                <div class="fs-sm fw-medium">Water & Scratch Resistant</div>
                            </div>
                            <div
                                class="d-flex align-items-center text-body-emphasis bg-body rounded-pill hm-feature-div-4 px-3 shadow">
                                <i class="ci-zap me-2"></i>
                                <div class="fs-sm fw-medium">Perfect for Any Setting</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-5 mb-md-0 mb-4">
                <div class="position-relative h-100 bg-body-tertiary rounded-5 overflow-hidden">
                    <div class="d-none d-md-block hm-feature-div-1"></div>
                    <div class="d-none d-sm-block d-md-none hm-feature-div-2"></div>
                    <div class="d-sm-none hm-feature-div-3"></div><img
                        src="assets/img/home/single-product/feature-04.webp"
                        class="position-absolute w-100 h-100 object-fit-cover start-0 top-0" alt="Image">
                </div>
            </div>
            <div class="col-md-7">
                <div class="d-flex align-items-center h-100 bg-body-tertiary rounded-5 p-xl-5 p-4">
                    <div class="p-sm-3 p-xxl-2">
                        <h2 class="mb-lg-4 pt-lg-3">Instant & Effortless Sharing</h2>
                        <p class="fs-lg pb-sm-2 pb-lg-3">Connect instantly with a single tap—no apps, no typing, no hassle.
                            Your details are shared seamlessly in seconds, making networking faster, smarter, and more
                            convenient than ever before.</p>
                        <div class="d-flex flex-column flex-sm-row gap-lg-3 gap-2">
                            <div
                                class="d-flex align-items-center text-body-emphasis bg-body rounded-pill hm-feature-div-4 px-3 shadow">
                                <i class="ci-rss me-2"></i>
                                <div class="fs-sm fw-medium">Tap & Connect Instantly</div>
                            </div>
                            <div
                                class="d-flex align-items-center text-body-emphasis bg-body rounded-pill hm-feature-div-4 px-3 shadow">
                                <i class="ci-rocket me-2"></i>
                                <div class="fs-sm fw-medium">No Apps, No Extra Steps</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="pt-sm-3 pt-md-4 pt-lg-5 my-xxl-3 container pb-5 pt-2">
        <div class="row align-items-end justify-content-center">
            <div class="col-md-5 mb-md-0 mb-4">
                <h2 class="display-4 pb-sm-2 pb-lg-3 pb-xl-4 pb-1">Express yourself with a wide range of Digital Business
                    Cards</h2>
                <div class="list-group list-group-borderless pb-sm-2 pb-lg-3 pb-xl-4 mb-3 gap-2 pb-1" role="tablist"><a
                        class="list-group-item list-group-item-action d-flex align-items-center fs-xl fw-normal px-sm-4 active hm-price-a"
                        href="#freshness" data-bs-toggle="list" role="tab" aria-controls="freshness"
                        id="freshness-color" aria-selected="true"><span
                            class="rounded-circle hm-spn-classic me-3 border border-2"></span>BisDos Classic<span
                            class="fw-semibold ms-auto ps-3">3500.00</span></a><a
                        class="list-group-item list-group-item-action d-flex align-items-center fs-xl fw-normal px-sm-4 hm-price-a"
                        href="#sunflower" data-bs-toggle="list" role="tab" aria-controls="sunflower"
                        id="sunflower-color" aria-selected="false" tabindex="-1"><span
                            class="rounded-circle hm-spn-fusion me-3 border border-2"></span>BisDos Fusion<span
                            class="fw-semibold ms-auto ps-3">5000.00</span></a><a
                        class="list-group-item list-group-item-action d-flex align-items-center fs-xl fw-normal px-sm-4 hm-price-a"
                        href="#heavenly" data-bs-toggle="list" role="tab" aria-controls="heavenly"
                        id="heavenly-color" aria-selected="false" tabindex="-1"><span
                            class="rounded-circle hm-spn-green me-3 border border-2"></span>BisDos Green<span
                            class="fw-semibold ms-auto ps-3">6500.00</span></a></div>
                <p class="fs-sm mb-sm-4">We are currently not accepting orders and are only taking preorders until we
                    launch our business. Click the button below to place a preorder and enjoy discounts<strong>upto
                        20%</strong>when our products are available.</p><button type="button"
                    class="btn btn-lg btn-dark rounded-pill" onclick='window.location.href="/order-info"'>Get Your Digital
                    Card</button>
            </div>
            <div class="col-10 col-sm-8 col-md-7 col-xl-6 offset-xl-1">
                <div class="tab-content">
                    <div class="tab-pane show active" id="freshness" role="tabpanel" aria-labelledby="freshness-color">
                        <div class="ratio hm-price-div-img"><img
                                src="assets/img/home/single-product/colors/sunflower.webp" alt="Freshness"></div>
                    </div>
                    <div class="tab-pane" id="sunflower" role="tabpanel" aria-labelledby="sunflower-color">
                        <div class="ratio hm-price-div-img"><img src="assets/img/home/single-product/colors/heavenly.webp"
                                alt="Sunflower"></div>
                    </div>
                    <div class="tab-pane" id="heavenly" role="tabpanel" aria-labelledby="heavenly-color">
                        <div class="ratio hm-price-div-img"><img src="assets/img/home/single-product/colors/darkness.webp"
                                alt="Heavenly"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
