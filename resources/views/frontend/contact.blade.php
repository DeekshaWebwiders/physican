@extends('frontend.layout.layout')

@section('title', 'PlaneCare | Contact Us')

@push('styles')
@endpush

@section('content')

<!-- Page Header Start -->
<div class="page-header">

    <div class="container">

        <div class="row">

            <div class="col-lg-12">

                <!-- Page Header Box Start -->
                <div class="page-header-box">

                    <h1 class="text-anime-style-2 text-white" data-cursor="-opaque">
                        Contact Us
                    </h1>

                </div>
                <!-- Page Header Box End -->

            </div>

        </div>

    </div>

</div>
<!-- Page Header End -->


<!-- Contact Info Start -->
<div class="page-contact">

    <div class="container">

        <div class="row">

            <div class="col-lg-3 col-md-6">

                <div class="contact-info-item wow fadeInUp">

                    <div class="icon-box">
                        <img src="{{ asset('assets/frontend/images/icon-green-location.svg') }}" alt="">
                    </div>

                    <div class="contact-info-content">
                        <h3>location</h3>
                        {{ $settings->address ?? '' }}
                    </div>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="contact-info-item wow fadeInUp" data-wow-delay="0.25s">

                    <div class="icon-box">
                        <img src="{{ asset('assets/frontend/images/icon-green-mail.svg') }}" alt="">
                    </div>

                    <div class="contact-info-content">
                        <h3>email</h3>
                        <p>{{ $settings->contact_email ?? '' }}</p>
                        <p>{{ $settings->sales_email ?? '' }}</p>
                    </div>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="contact-info-item wow fadeInUp" data-wow-delay="0.5s">

                    <div class="icon-box">
                        <img src="{{ asset('assets/frontend/images/icon-green-phone.svg') }}" alt="">
                    </div>

                    <div class="contact-info-content">
                        <h3>phone</h3>
                        <p>{{ $settings->phone ?? '' }}</p>
                        <p>{{ $settings->alternate_phone ?? '' }}</p>
                    </div>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="contact-info-item wow fadeInUp" data-wow-delay="0.75s">

                    <div class="icon-box">
                        <img src="{{ asset('assets/frontend/images/icon-green-hour.svg') }}" alt="">
                    </div>

                    <div class="contact-info-content">
                        <h3>working hours</h3>

                        <p>
                            Monday-Thursday : {{ $settings->monday_thursday_hours ?? '' }}
                        </p>

                        <p>
                            Friday : {{ $settings->friday_hours ?? '' }}
                        </p>

                        <p>
                            Saturday : {{ $settings->saturday_hours ?? 'By appointment' }}
                        </p>

                        <p>
                            Sunday : {{ $settings->sunday_hours ?? 'By appointment' }}
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
<!-- Contact Info End -->


<!-- Contact Form Start -->
<div class="contact-us-form">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <!-- Contact Image Start -->
                <div class="contact-us-img">

                    <figure class="reveal image-anime">
                        <img src="{{ asset('assets/frontend/images/contact-us-img.jpg') }}" alt="">
                    </figure>

                </div>
                <!-- Contact Image End -->

            </div>


            <div class="col-lg-6">

                <div class="contact-form">

                    <!-- Section Title Start -->
                    <div class="section-title">

                        <h3 class="wow fadeInUp">contact us</h3>

                        <h2 class="text-anime-style-2" data-cursor="-opaque">
                            <span>Get</span> In Touch With Us
                        </h2>

                    </div>
                    <!-- Section Title End -->


                    <form
                        id="contactForm"
                        action="#"
                        method="POST"
                        data-toggle="validator"
                        class="wow fadeInUp"
                        data-wow-delay="0.25s">

                        <div class="row">

                            <div class="form-group col-md-6 mb-4">

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    id="fullname"
                                    placeholder="Enter Name"
                                    required>

                            </div>


                            <div class="form-group col-md-6 mb-4">

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    id="email"
                                    placeholder="Enter Email"
                                    required>

                            </div>


                            <div class="form-group col-md-6 mb-4">

                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control"
                                    id="phone"
                                    placeholder="Phone Number"
                                    required>

                            </div>


                            <div class="form-group col-md-6 mb-4">

                                <input
                                    type="text"
                                    name="subject"
                                    class="form-control"
                                    id="subject"
                                    placeholder="Subject"
                                    required>

                            </div>


                            <div class="form-group col-md-4 mb-4">

                                <input
                                    type="text"
                                    name="city"
                                    class="form-control"
                                    id="city"
                                    placeholder="City"
                                    required>

                            </div>


                            <div class="form-group col-md-4 mb-4">

                                <input
                                    type="text"
                                    name="state"
                                    class="form-control"
                                    id="state"
                                    placeholder="State"
                                    required>

                            </div>


                            <div class="form-group col-md-4 mb-4">

                                <input
                                    type="text"
                                    name="zip"
                                    class="form-control"
                                    id="zip"
                                    placeholder="Zip Code"
                                    required>

                            </div>


                            <div class="form-group col-md-12 mb-5">

                                <textarea
                                    name="msg"
                                    class="form-control"
                                    id="msg"
                                    rows="5"
                                    placeholder="Your Message"
                                    required></textarea>

                            </div>


                            <div class="col-md-12">

                                <button type="submit" class="btn-default">
                                    send message
                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
<!-- Contact Form End -->


<!-- Google Map Start -->
<div class="google-map">

    <div class="container-fluid">

        <div class="row">

            <div class="col-lg-12">

                <div class="google-map-iframe">

                    <iframe
                        src="https://www.google.com/maps?q={{ urlencode($settings->address) }}&output=embed"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>

                </div>

            </div>

        </div>

    </div>

</div>
<!-- Google Map End -->

@endsection

@push('scripts')
@endpush