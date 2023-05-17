@extends('front.layouts.master')
@section('content')
     <!-- Start of Main -->
     <main class="main">
        <!-- Start of Page Header -->
        <div class="page-header">
            <div class="container">
                <h1 class="page-title mb-0">Help Center</h1>
                <h4 class="page-subtitle">Terms & Condition</h4>
            </div>
        </div>
        <!-- End of Page Header -->

        <!-- Start of Breadcrumb -->
        <nav class="breadcrumb-nav">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{  route('Home') }}">Home</a></li>
                    <li>Help Center</li>
                    <li>Terms & Condition</li>
                </ul>
            </div>
        </nav>
        <!-- End of Breadcrumb -->

        <!-- Start of PageContent -->
        <div class="page-content pt-2">
            <div class="container">
                <div class="tab tab-vertical row gutter-lg">
                    <ul class="nav nav-tabs mb-6" role="tablist">
                        <li class="link-item">
                            <a href="{{ route('helpCenter') }}" class=" active">Terms & Condition</a>
                        </li>
                        <li class="link-item">
                            <a href="{{ route('returns')}}" class="">Returns</a>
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
                            <p class="mb-4">Welcome to eFlipp, a platform for buying and selling second-hand textbooks and other items. By accessing and using our website, you agree to comply with the following terms and conditions:

                            </p>
                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                1. Use of Website : </span>
                                <span style="font-size: 1.4rem;">You may use the website to browse,
                                 purchase, and sell second-hand textbooks
                                  in accordance with our policies and procedures.
                                   You may not use the website for any other purposes,
                                    including but not limited to spamming, soliciting,
                                     or engaging in any illegal activity.</span>
                        </div>

                        <div class="tab-pane active in" id="account-dashboard">

                                     <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                        2. User Accounts :
                                    </span>
                                        <span style="font-size: 1.4rem;">To use some features of the website, you may be required to create a user account.
                                             You are responsible for maintaining the confidentiality of your account information,
                                              and you agree to notify us immediately of any unauthorized use of your account.
                                        </span>
                        </div>

                        <div class="tab-pane active in" id="account-dashboard">

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                               3.
                           </span>
                           <span style="font-size: 1.4rem;">By selling textbooks on eFlipp, you agree to comply with the following terms and conditions:</span>


                        <ul class="list-style-none list-type-check">
                            <li style="font-size: 1.4rem;"> <span class="font-weight-bold" style="font-size: 1.4rem;">Eligibility to Sell: </span> To sell textbooks on eFlipp, you must be at least 18 years of age and have the legal right to sell the textbooks. You must also comply with all applicable laws and regulations related to the sale of second-hand goods.</li>
                            <br>
                            <li style="font-size: 1.4rem;"> <span class="font-weight-bold" style="font-size: 1.4rem;">Listing Textbooks: </span> When listing textbooks for sale on eFlipp, you must provide accurate and complete information about the textbook, including its condition, edition, and ISBN. You are responsible for ensuring that the textbook is in the condition described in the listing.</li>
                            <br>
                            <li style="font-size: 1.4rem;"> <span class="font-weight-bold" style="font-size: 1.4rem;">Pricing: </span> You are responsible for setting the price for the textbooks you list for sale on eFlipp. You agree to price your textbooks competitively and to update your prices as necessary to remain competitive.</li>
                            <br>
                            <li style="font-size: 1.4rem;"> <span class="font-weight-bold" style="font-size: 1.4rem;">Sales and Fulfillment: </span> When a customer purchases a textbook from you on eFlipp, you are responsible for fulfilling the order in a timely and professional manner. You agree to ship the textbook within 4-7 business days of receiving the order, and to provide tracking information to the customer. Late shipping will be feed at R12. Pargo will be used for deliveries. </li>
                            <br>
                            <li style="font-size: 1.4rem;"> <span class="font-weight-bold" style="font-size: 1.4rem;">Returns and Refunds: </span> You are responsible for handling returns and refunds in accordance with eFlipp's Returns Policy. You agree to accept returns and issue refunds for eligible textbooks, and to communicate with customers in a professional and timely manner regarding returns and refunds.</li>
                            <br>
                            <li style="font-size: 1.4rem;"> <span class="font-weight-bold" style="font-size: 1.4rem;">Prohibited Items: </span> You may not list or sell any textbooks that are prohibited by law, including but not limited to counterfeit textbooks, stolen textbooks, or textbooks that infringe on intellectual property rights. You are responsible for ensuring that the textbooks you list for sale on eFlipp do not violate any laws or regulations.</li>
                            <br>
                            <li style="font-size: 1.4rem;"> <span class="font-weight-bold" style="font-size: 1.4rem;">Intellectual Property: </span> You may not use any copyrighted material, including but not limited to images or text, in your listings or communications with customers without the proper permissions or licenses.</li>
                            <br>
                            <li style="font-size: 1.4rem;"> <span class="font-weight-bold" style="font-size: 1.4rem;">Termination of Seller: </span> Account We reserve the right to terminate your seller account on eFlipp at any time for any reason, including but not limited to violation of these terms and conditions or our policies and procedures.</li>
                        </ul>

                        </div>

                        <div class="tab-pane active in" id="account-dashboard">

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                               4. Purchasing Textbooks  :
                           </span>
                               <span style="font-size: 1.4rem;">When purchasing textbooks on our website, you agree to pay the listed price, plus any applicable taxes and shipping fees. You are responsible for verifying the condition and description of the textbooks before making a purchase.
                               </span>
                        </div>

                        <div class="tab-pane active in" id="account-dashboard">

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                               5. Intellectual Property :
                           </span>
                               <span style="font-size: 1.4rem;">The content on our website, including but not limited to text, images, and logos, is the property of eFlipp and is protected by intellectual property laws. You may not use or reproduce any content from our website without our prior written consent.
                               </span>
                        </div>

                        <div class="tab-pane active in" id="account-dashboard">

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                               6. Disclaimer of Warranties  :
                           </span>
                               <span style="font-size: 1.4rem;">We make no warranties or representations about the accuracy, completeness, or suitability of the information on our website. We are not responsible for any errors or omissions in the content on our website, and we do not guarantee the quality or condition of any textbooks or other items sold on our platform.
                               </span>
                        </div>

                        <div class="tab-pane active in" id="account-dashboard">

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                7.	Limitation of Liability :
                           </span>
                               <span style="font-size: 1.4rem;">We are not liable for any damages arising from your use of our website, including but not limited to direct, indirect, incidental, or consequential damages. Our liability is limited to the maximum extent permitted by law.
                               </span>
                        </div>

                        <div class="tab-pane active in" id="account-dashboard">

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                8.	Modification of Terms and Condition  :
                           </span>
                               <span style="font-size: 1.4rem;">We may modify these terms and conditions at any time, and your continued use of our website constitutes your acceptance of the modified terms.
                               </span>
                        </div>

                        <div class="tab-pane active in" id="account-dashboard">

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                9.	Governing Law  :
                           </span>
                               <span style="font-size: 1.4rem;">These terms and conditions are governed by and construed in accordance with the laws of the GCIS and any disputes arising from your use of our website will be resolved by the GCIS.
                               </span>
                        </div>

                        <div class="tab-pane active in" id="account-dashboard">
                               <span style="font-size: 1.4rem;">By using eFlipp, you acknowledge that you have read and understood these terms and conditions, and you agree to comply with them. If you do not agree with these terms and conditions, please do not use our website.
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
