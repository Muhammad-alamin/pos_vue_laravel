@extends('front.layouts.master')
@section('content')
    <!-- Start of Main -->
    <main class="main">
        <!-- Start of Page Header -->
        <div class="page-header">
            <div class="container">
                <h1 class="page-title mb-0">Sugget an Product</h1>
            </div>
        </div>
        <!-- End of Page Header -->

        <!-- Start of Breadcrumb -->
        <nav class="breadcrumb-nav mb-10 pb-1">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="demo1.html">Home</a></li>
                    <li>Sugget an Product</li>
                </ul>
            </div>
        </nav>
        <!-- End of Breadcrumb -->

        <!-- Start of PageContent -->
        <div class="page-content contact-us">
            <div class="container">
                <section class="contact-section">
                    <div class="row gutter-lg pb-3">
                        <div class="col-lg-6 mb-8">
                            <h4 class="title mb-3">People usually ask these</h4>
                            <div class="accordion accordion-bg accordion-gutter-md accordion-border">
                                <div class="card">
                                    <div class="card-header">
                                        <a href="#collapse1" class="collapse">How can I cancel my order?</a>
                                    </div>
                                    <div id="collapse1" class="card-body expanded">
                                        <p class="mb-0">
                                            Please Contact our support center or give me a message of contact us page.
                                        </p>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header">
                                        <a href="#collapse3" class="expand">What do I need to buy products?</a>
                                    </div>
                                    <div id="collapse3" class="card-body collapsed">
                                        <p class="mb-0">
                                            First of all you go to the shop page & select your produtcs. products adding
                                            into the cart &
                                            provide all the valid information & payment your product. You have succesfully
                                            purchase your products!
                                        </p>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header">
                                        <a href="#collapse4" class="expand">How can I track an order?</a>
                                    </div>
                                    <div id="collapse4" class="card-body collapsed">
                                        <p class="mb-0">
                                            Go to website to part you will find the track order option. click herer & put
                                            you order id.
                                            It will automatically show your product status.
                                        </p>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header">
                                        <a href="#collapse5" class="expand">How can I get money back?</a>
                                    </div>
                                    <div id="collapse5" class="card-body collapsed">
                                        <p class="mb-0">
                                            You go to the product return policy option. there will given lot of information
                                            otherwise Please Contact our support center or give me a message of contact us
                                            page.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-8">
                            <h4 class="title mb-3">Suggest Your Product</h4>
                            <form class="form contact-us-form" action="{{ route('suggestProduct.store') }}" method="post">
                                @csrf
                                <div class="form-group">
                                    <label for="customer_name">Your Name</label>
                                    <input type="text" id="customer_name" name="customer_name" class="form-control">
                                    @error('customer_name')
                                        <i class="text-danger" style="color: red">{{ $message }}</i>
                                    @enderror

                                </div>
                                <div class="form-group">
                                    <label for="customer_email">Your Email</label>
                                    <input type="email" id="customer_email" name="customer_email" class="form-control">
                                    @error('customer_email')
                                        <i class="text-danger" style="color: red">{{ $message }}</i>
                                    @enderror

                                </div>
                                <div class="form-group">
                                    <label for="customer_message">Your Message</label>
                                    <textarea id="customer_message" name="customer_message" cols="30" rows="5" class="form-control"></textarea>
                                </div>
                                <button type="submit" class="btn btn-dark btn-rounded">Send Now</button>
                            </form>
                        </div>
                    </div>
                </section>
                <!-- End of Contact Section -->
            </div>

            <!-- Google Maps - Go to the bottom of the page to change settings and map location. -->
            <div class="google-map contact-google-map" id="googlemaps"></div>
            <!-- End Map Section -->
        </div>
        <!-- End of PageContent -->
    </main>
    <!-- End of Main -->
@endsection
