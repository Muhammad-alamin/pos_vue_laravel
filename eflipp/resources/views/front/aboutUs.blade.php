@extends('front.layouts.master')
@section('content')
     <!-- Start of Main -->
     <main class="main">
        <!-- Start of Page Header -->
        <div class="page-header">
            <div class="container">
                <h1 class="page-title mb-0">About Us</h1>
            </div>
        </div>
        <!-- End of Page Header -->

        <!-- Start of Breadcrumb -->
        <nav class="breadcrumb-nav">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{  route('Home') }}">Home</a></li>
                    <li>About Us</li>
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
                            <p class="mb-4">We understand that buying and selling textbooks can be an expensive and often a frustrating
                                experience for students. Some end up spending too much money on new textbooks, and some
                                struggle to sell their used books. That's where we come in. We want to make an efficient online
                                platform that makes it easy for students to buy and sell second-hand textbook from each other,
                                helping them save money and reduce waste.
                                eFlipp is more than just a textbook online marketplace, it's a community. A place that allows
                                students and our youth to sell more than textbooks. WE enable students to also sell their own
                                products giving rise to a new generation of entrepreneurs.
                                Everyone can buy and sell everything efficiently and easy.

                            </p>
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
