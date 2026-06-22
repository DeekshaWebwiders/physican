@extends('frontend.layout.layout')

@section('title', 'PlaneCare | Career Opportunities')

@push('styles')
@endpush

@section('content')

<!-- Hero Section Start -->
<div class="hero bg-image parallaxie hero-top-img"></div>
<!-- Hero Section End -->


<!-- Page Service Single Start -->
<div class="page-service-single">

    <div class="container">

        <div class="row">

            <div class="col-lg-8">

                <!-- Page Header Start -->
                <div class="container">

                    <div class="row">

                        <div class="col-lg-12 p-0 mb4">

                            <!-- Page Header Box Start -->
                            <div class="page-header-box">

                                <h1 class="text-anime-style-2 text-start" data-cursor="-opaque">
                                    Career <span>Opportunities</span>
                                </h1>

                            </div>
                            <!-- Page Header Box End -->

                        </div>

                    </div>

                </div>
                <!-- Page Header End -->


                <!-- Service Single Content Start -->
                <div class="service-single-content">

                    <!-- Service Entry Start -->
                    <div class="service-entry">

                        <h3 class="wow fadeInUp">
                            Lorem ipsum dolor
                        </h3>

                        <p class="wow fadeInUp" data-wow-delay="0.2s">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquet ex ea commodo consequat.
                        </p>

                        <p class="wow fadeInUp" data-wow-delay="0.4s">
                            Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
                        </p>

                        <p class="wow fadeInUp" data-wow-delay="0.2s">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquet ex ea commodo consequat.
                        </p>


                        <ul class="wow fadeInUp" data-wow-delay="1s">

                            <li>Lorem ipsum dolor sit amet.</li>
                            <li>Consectetur adipiscing elit.</li>
                            <li>Sed do eiusmod tempor incididunt.</li>
                            <li>Lorem ipsum dolor sit amet.</li>
                            <li>Consectetur adipiscing elit.</li>
                            <li>Sed do eiusmod tempor incididunt.</li>
                            <li>Lorem ipsum dolor sit amet.</li>

                        </ul>


                        <!-- Buttons Start -->
                        <div class="hero-content-body career-btn wow fadeInUp" data-wow-delay="0.5s">

                            <a href="#" class="btn-default">
                                Lorem ipsum dolor sit amet
                            </a>

                            <a href="#" class="btn-default">
                                consectetur adipiscing elit
                            </a>

                        </div>
                        <!-- Buttons End -->


                        <p class="wow fadeInUp" data-wow-delay="0.8s">
                            Curabitur pretium tincidunt lacus. Nulla gravida orci a odio. Nullam varius, turpis et commodo pharetra, est eros bibendum elit, nec luctus magna felis sollicitudin mauris. Integer in mauris eu nibh euismod gravida. Duis ac tellus et risus vulputate vehicula.
                        </p>

                    </div>
                    <!-- Service Entry End -->

                </div>
                <!-- Service Single Content End -->

            </div>


            <div class="col-lg-4">

                <!-- Sidebar Start -->
                <div class="service-sidebar">

                    <!-- Sidebar CTA Start -->
                    <div class="sidebar-cta-box wow fadeInUp" data-wow-delay="0.5s">

                        <div class="icon-box">
                            <img src="{{ asset('assets/frontend/images/new-img/Xcel-Logo.png') }}" alt="">
                        </div>

                        <div class="cta-content">

                            <p>
                                Demy Clinic: ​123 Main Street, Suite B
                                City Name, ST 12345
                                Phone: (555) 123-4567
                                ​Fax: (555) 123-4568
                            </p>

                        </div>

                    </div>
                    <!-- Sidebar CTA End -->


                    <!-- Map Start -->
                    <div class="map-career wow fadeInUp p-0">

                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4404.434502453351!2d75.87340657590542!3d22.700492528269624!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3962fce00dab6609%3A0x4eb255304aefd4af!2sWebwiders%20Software%20Solutions!5e1!3m2!1sen!2sin!4v1781089750863!5m2!1sen!2sin"
                            width="100%"
                            height="300"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>

                    </div>
                    <!-- Map End -->

                </div>
                <!-- Sidebar End -->

            </div>

        </div>

    </div>

</div>
<!-- Page Service Single End -->

@endsection

@push('scripts')
@endpush