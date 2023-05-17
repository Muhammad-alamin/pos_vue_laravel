@extends('front.layouts.master')
@section('content')
     <!-- Start of Main -->
     <main class="main">
        <!-- Start of Page Header -->
        <div class="page-header">
            <div class="container">
                <h1 class="page-title mb-0">Help Center</h1>
                <h4 class="page-subtitle">How to Sell</h4>
            </div>
        </div>
        <!-- End of Page Header -->

        <!-- Start of Breadcrumb -->
        <nav class="breadcrumb-nav">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{  route('Home') }}">Home</a></li>
                    <li>Help Center</li>
                    <li>How to Sell</li>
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
                            <p class="mb-4">How to Sell Second-Hand Textbooks on eFlipp

                            </p>
                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                1. Create a Seller Account : </span>
                                <span style="font-size: 1.4rem;">If you don't already have an account on eFlipp, you'll need to create one to start selling. To do this, visit the eFlipp website and click on "Sign Up" in the top right corner. Follow the prompts to create your account.</span>
                        </div>

                        <div class="tab-pane active in" id="account-dashboard">

                                     <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                        2. List Your Textbooks or items :
                                    </span>
                                        <span style="font-size: 1.4rem;">Once you have an account, you can start listing your textbooks for sale. To do this, click on "Add Product" in the dashboard bar and follow the prompts to enter information about your textbook, including its title, condition, quantity, etc. Be sure to provide accurate and complete information about the textbook's condition and any other relevant details.
                                        </span>
                        </div>
                        <div class="tab-pane active in" id="account-dashboard">

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                               3. Set a Price  :
                           </span>
                               <span style="font-size: 1.4rem;">You are responsible for setting the price for your textbooks. Be sure to price them competitively to increase the likelihood of a sale. You may want to check the prices of similar textbooks on eFlipp and other websites to get an idea of what a fair price would be.
                               </span>
                        </div>

                        <div class="tab-pane active in" id="account-dashboard">

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                               4. Approval :
                           </span>
                               <span style="font-size: 1.4rem;">Wait for approval, once you item is approved it will be listed on our website.
                               </span>
                        </div>

                        <div class="tab-pane active in" id="account-dashboard">

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                               5. Fulfill Orders  :
                           </span>
                               <span style="font-size: 1.4rem;">When a customer purchase one of your textbooks, you'll receive an email from eFlipp. You are responsible for fulfilling the order in a timely and professional manner. Be sure to package the textbook securely and ship it within the specified time frame. You can use Courier Guy or Aramex for deliveries. Eflipp will refund you the delivery fee during your withdrawal.
                               </span>
                        </div>

                        <div class="tab-pane active in" id="account-dashboard">

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                6.	Promote Your Listings :
                           </span>
                               <span style="font-size: 1.4rem;">To increase the visibility of your listings, you may want to promote them through social media or other channels. Encourage your friends and followers to check out your listings and spread the word about your store.
                               </span>
                        </div>

                        <div class="tab-pane active in" id="account-dashboard">

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                7.	Monitor  :
                           </span>
                               <span style="font-size: 1.4rem;">Your Performance Check your account regularly to monitor your sales and performance. Pay attention to customer feedback and use it to improve your listings and customer service.
                        </div>

                        <div class="tab-pane active in" id="account-dashboard">
                               <span style="font-size: 1.4rem;">Selling on eFlipp can be a great way to earn extra money while helping students save money on their textbooks. Follow these tips to maximize your sales and provide a positive experience for your customers.
                               </span>
                        </div>

                        <div class="tab-pane active in" id="account-dashboard">

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                8.Sell to Us :
                           </span>
                               <span style="font-size: 1.4rem;">Another way for you to get your goods sold fast is to sell it to us, send and email with the product pictures and your price. Note that the commission rule still applies, meaning you will sell it to us at 15% less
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
