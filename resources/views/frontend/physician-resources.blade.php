@extends('frontend.layout.layout')

@section('title', 'PlaneCare | Physician Resources')

@push('styles')
@endpush

@section('content')

<!-- Hero Section Start -->
<div class="hero bg-image parallaxie hero-top-img">
</div>
<!-- Hero Section End -->


<!-- About Us Start -->
<div class="about-us">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-12">

                <div class="about-content">

                    <!-- Section Title Start -->
                    <div class="section-title">

                        <h3 class="wow fadeInUp">Lorem ipsum</h3>

                        <h2 class="text-anime-style-2" data-cursor="-opaque">
                            Lorem ipsum <span>dolor sit amet</span>
                        </h2>

                        <p class="wow fadeInUp" data-wow-delay="0.25s">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
                        </p>

                    </div>
                    <!-- Section Title End -->


                    <!-- About Us Footer Start -->
                    <div class="about-us-footer">

                        <div class="w-100">
                            <p class="wow fadeInUp" data-wow-delay="0.25s" style="margin: 10px;">
                                <b>Click Here:</b>
                            </p>
                        </div>

                        <div class="appointment-btn wow fadeInUp text-start" data-wow-delay="1s">

                            <a href="{{ route('frontend.physician.referral.form') }}" class="btn-default">
                                Online Fill-in Physician Referral Form
                            </a>

                        </div>

                        <p class="wow fadeInUp" data-wow-delay="0.25s">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                        </p>

                    </div>
                    <!-- About Us Footer End -->

                </div>

            </div>

        </div>
    </div>
</div>
<!-- About Us End -->

@endsection

@push('scripts')
@endpush