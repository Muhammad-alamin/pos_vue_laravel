@extends('front.layouts.master')
@section('content')
     <!-- Start of Main -->
     <main class="main">
        <!-- Start of Page Header -->
        <div class="page-header">
            <div class="container">
                <h1 class="page-title mb-0">Help Center</h1>
                <h4 class="page-subtitle">Product returns policy </h4>
            </div>
        </div>
        <!-- End of Page Header -->

        <!-- Start of Breadcrumb -->
        <nav class="breadcrumb-nav">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{  route('Home') }}">Home</a></li>
                    <li>Help Center</li>
                    <li>Product returns policy </li>
                </ul>
            </div>
        </nav>
        <!-- End of Breadcrumb -->

        <!-- Start of PageContent -->
        <div class="page-content pt-2">
            <div class="container">
                <div class="tab tab-vertical row gutter-lg">
                    <ul class="nav nav-tabs mb-6">
                        <li class="link-item">
                            <a href="{{ route('helpCenter') }}" class="">Terms & Condition</a>
                        </li>
                        <li class="link-item">
                            <a href="{{ route('returns') }}" class=" active">Returns</a>
                        </li>
                        <li class="link-item">
                            <a href="javascript:void(0)" class="">Shipping</a>
                        </li>
                        <li class="link-item">
                            <a href="javascript:void(0)" class="">Paymnet Method</a>
                        </li>
                        <li class="link-item">
                            <a href="{{ route('sell') }}" class="">How to Sell</a>
                        </li>
                        <li class="link-item">
                            <a href="{{ route('aboutUs') }}" class="">About Us</a>
                        </li>
                    </ul>

                    <div class="tab-content mb-6">
                        <div class="tab-pane active in" id="account-dashboard">
                            <p class="mb-4 font-weight-bold">Returns Policy

                            </p>
                            <p class="mb-4">At eFlipp, we strive to provide high-quality second-hand textbooks and other second hand goods to our customers. However, we understand that there may be instances where a customer may need to return a textbook. Please read our returns policy below for more information.

                            </p>
                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                1.</span>
                                <span style="font-size: 1.4rem;">Eligibility for Returns To be eligible for a return, the textbook must be in the same condition as it was when it was sold, and must be returned within 7 days of the original purchase date. We reserve the right to refuse a return if the textbook is not in its original condition.</span>
                        </div>

                        <div class="tab-pane active in" id="account-dashboard">

                                     <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                        2.
                                    </span>
                                        <span style="font-size: 1.4rem;">Return Process To initiate a return, please contact us at <span><a href="https://support@eflipp.com/" style="text-decoration: underline">support@eflipp.com</a></span> with your order number and a description of the issue. We will provide you with instructions on how to return the textbook. You are responsible for the shipping fees associated with the return.
                                        </span>
                        </div>

                        <div class="tab-pane active in" id="account-dashboard">

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                               3.
                           </span>
                           <span style="font-size: 1.4rem;">Refunds Once we receive the returned textbook, we will inspect it to ensure that it meets our eligibility criteria. If the textbook is eligible for a return, we will issue a refund to the original payment method, minus any shipping fees. Refunds may take up to [insert number] business days to process.</span>

                        </div>

                        <div class="tab-pane active in" id="account-dashboard">

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                               4.
                           </span>
                               <span style="font-size: 1.4rem;">Exchanges We do not offer exchanges at this time. If you need a different textbook, please initiate a return and place a new order for the desired textbook.
                               </span>
                        </div>

                        <div class="tab-pane active in" id="account-dashboard">

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                               5.
                           </span>
                               <span style="font-size: 1.4rem;">Non-Returnable Items We do not accept returns for digital textbooks or access codes.
                               </span>
                        </div>
                        <div class="tab-pane active in" id="account-dashboard">
                               <span style="font-size: 1.4rem;">By purchasing a textbook or other goods from eFlipp, you acknowledge that you have read and understood our returns policy, and you agree to comply with it. If you have any questions or concerns about our returns policy, please contact us at <span><a href="https://info@eflipp.com/" style="text-decoration: underline">info@eflipp.com</a></span>. 
                               </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of PageContent -->
        <br>
        <br>
        <br>
        <br>
        <br>
        <section class="title-section mb-5 " style="margin-bottom: 2.3rem;">
            <div class="tab tab-with-title tab-nav-center tab-nav-underline tab-line-grow">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" href="#tab-31">Getting Started</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#tab-32">Price & Fees</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#tab-33">Listings</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#tab-34">Orders</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#tab-35">Returns</a>
                    </li>
                </ul>
            </div>
            <div class="tab-content" style="margin-right: 20px;">
                <div class="tab-pane active" id="tab-31">
                    <section class="mb-10 without-bg-section pb-1">
                        <div class="accordion accordion-boxed accordion-gutter-md accordion-plus show-code-action">
                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-1" class="expand">Why Choose Us?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-1" style="display: none;">
                                    <p class="mb-0">➢ eFlipp is a user-friendly platform that doesn’t require a lot of admin work to start selling on.
                                        <p>
                                            ➢ It is built for all the youth entrepreneurs and people who are seeking to sell their second-hand
                                        goods.
                                        </p>
                                        <p>
                                            ➢ Our goal is to make room on your shelfs by taking care all the goods you don’t need. And to
                                        provide a marketplace for this generation.
                                        </p>
                                    </p>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-2" class="expand">Who can sell on eflipp?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-2">
                                    <p class="mb-0">➢ Students and anyone bellow 30 who is willing to sell their product or goods.
                                    </p>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-3" class="expand">How can I get started?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-3">
                                    <p class="mb-0">➢ eYou can register today for your selling account, by clicking become a seller and follow the
                                        procedures which takes less than 2 minutes
                                        <p>
                                            ➢ Once approved you can start listing your products which will be reviewed in 24 hours and just
                                            like that your product will be made available to all potential buyers
                                        </p>
                                    </p>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-3" class="expand">Who decides the price of the products?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-3">
                                    <p class="mb-0">➢ As a seller, you control the price of your products, you control the selling price of your products
                                        and discount price
                                    </p>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-3" class="expand">Will I get charged for selling products on Eflipp.com?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-3">
                                    <p class="mb-0">➢ No. Eflipp does not charge anything for listing any of your products online. There are no hidden
                                        selling costs. You will only pay a small commission depending on the category of your product.

                                    </p>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-3" class="expand">Who takes care of the delivery of my product?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-3">
                                    <p class="mb-0">➢ Pargo will be available as well as Person to person delivery. Easily drop of our product to your
                                        nearest pargo pick up point.

                                    </p>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-3" class="expand">How and when will I get paid?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-3">
                                    <p class="mb-0">➢ You will be paid after you request a withdrawal from your sale. Withdrawals are made available
                                        after order has been fulfilled.

                                    </p>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-3" class="expand">How many listings are required to start selling?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-3">
                                    <p class="mb-0">➢ There’s no limitation to the number of products you want to sell.

                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="tab-pane" id="tab-32">
                    <section class="mb-10 without-bg-section pb-1">
                        <div class="accordion accordion-boxed accordion-gutter-md accordion-plus show-code-action">
                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-3" class="expand">Who decides the price of the products?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-3">
                                    <p class="mb-0">➢ As a seller, you control the price of your products, you control the selling price of your products
                                        and discount price
                                    </p>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-3" class="expand">Who takes care of the delivery of my product?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-3">
                                    <p class="mb-0">➢ Pargo will be available as well as Person to person delivery. Easily drop of our product to your
                                        nearest pargo pick up point.

                                    </p>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-3" class="expand">How many listings are required to start selling?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-3">
                                    <p class="mb-0">➢ There’s no limitation to the number of products you want to sell.

                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="tab-pane" id="tab-33">
                    <section class="mb-10 without-bg-section pb-1">
                        <div class="accordion accordion-boxed accordion-gutter-md accordion-plus show-code-action">
                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-2" class="expand">Who can sell on eflipp?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-2">
                                    <p class="mb-0">➢ Students and anyone bellow 30 who is willing to sell their product or goods.
                                    </p>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-3" class="expand">How can I get started?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-3">
                                    <p class="mb-0">➢ eYou can register today for your selling account, by clicking become a seller and follow the
                                        procedures which takes less than 2 minutes
                                        <p>
                                            ➢ Once approved you can start listing your products which will be reviewed in 24 hours and just
                                            like that your product will be made available to all potential buyers
                                        </p>
                                    </p>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-3" class="expand">Will I get charged for selling products on Eflipp.com?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-3">
                                    <p class="mb-0">➢ No. Eflipp does not charge anything for listing any of your products online. There are no hidden
                                        selling costs. You will only pay a small commission depending on the category of your product.

                                    </p>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-3" class="expand">How many listings are required to start selling?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-3">
                                    <p class="mb-0">➢ There’s no limitation to the number of products you want to sell.

                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="tab-pane" id="tab-34">
                    <section class="mb-10 without-bg-section pb-1">
                        <div class="accordion accordion-boxed accordion-gutter-md accordion-plus show-code-action">
                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-3" class="expand">Will I get charged for selling products on Eflipp.com?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-3">
                                    <p class="mb-0">➢ No. Eflipp does not charge anything for listing any of your products online. There are no hidden
                                        selling costs. You will only pay a small commission depending on the category of your product.

                                    </p>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-3" class="expand">Who takes care of the delivery of my product?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-3">
                                    <p class="mb-0">➢ Pargo will be available as well as Person to person delivery. Easily drop of our product to your
                                        nearest pargo pick up point.

                                    </p>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-3" class="expand">How and when will I get paid?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-3">
                                    <p class="mb-0">➢ You will be paid after you request a withdrawal from your sale. Withdrawals are made available
                                        after order has been fulfilled.

                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="tab-pane" id="tab-35">
                    <section class="mb-10 without-bg-section pb-1">
                        <div class="accordion accordion-boxed accordion-gutter-md accordion-plus show-code-action">
                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-3" class="expand">Will I get charged for selling products on Eflipp.com?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-3">
                                    <p class="mb-0">➢ No. Eflipp does not charge anything for listing any of your products online. There are no hidden
                                        selling costs. You will only pay a small commission depending on the category of your product.

                                    </p>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <a href="#collapse2-3" class="expand">Who takes care of the delivery of my product?</a>
                                </div>
                                <div class="card-body collapsed" id="collapse2-3">
                                    <p class="mb-0">➢ Pargo will be available as well as Person to person delivery. Easily drop of our product to your
                                        nearest pargo pick up point.

                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </section>
    </main>
    <!-- End of Main -->
@endsection
