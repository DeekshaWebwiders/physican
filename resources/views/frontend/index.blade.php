@extends('frontend.layout.layout')
@section('title', 'PlaneCare | Airports')
@push('styles')
  
@endpush
@section('content')

<!-- Hero Section Start -->
<div class="hero bg-image hero-slider">
    <div class="hero-slider-layout">
        <div class="swiper">
            <div class="swiper-wrapper">
                <!-- Hero Slide Start -->
                <div class="swiper-slide">
                    <div class="hero-slide">
                        <!-- Slider Image Start -->
                        <div class="hero-slider-image">
                          <img src="{{ asset('storage/'.$homepageContent->banner_image ?? 'assets/frontend/images/hero-bg.jpg') }}" alt="">
                        </div>
                        <!-- Slider Image End -->

                        <!-- Slider Content Start -->
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="col-lg-12">
                                    <!-- Hero Content Start -->
                                    <div class="hero-content">
                                        <!-- Section Title Start -->
                                        <div class="section-title">
                                            <!-- <h3 class="wow fadeInUp">welcome to physiocare</h3> -->
                                            <h1 class="text-anime-style-2" data-cursor="-opaque">
                                                <span>{{ $homepageContent->banner_title ?? 'Lorem' }}</span>
                                            </h1>

                                            <p>
                                                {{ $homepageContent->banner_description ?? 'Default description here...' }}
                                            </p>
                                        </div>
                                        <!-- Section Title End -->

                                        <!-- Hero Content Body Start -->
                                        <!-- <div class="hero-content-body wow fadeInUp" data-wow-delay="0.5s">
                                            <a href="#" class="btn-default">explore services</a>
                                            <a href="#" class="btn-default btn-highlighted">book appointment</a>
                                        </div> -->
                                        <!-- Hero Content Body End -->
                                    </div>
                                    <!-- Hero Content End -->
                                </div>
                            </div>
                        </div>
                        <!-- Slider Content End -->
                    </div>
                </div>
                <!-- Hero Slide End -->

                <!-- Hero Slide Start -->
                <div class="swiper-slide">
                    <div class="hero-slide">
                        <!-- Slider Image Start -->
                        <div class="hero-slider-image">
                            <img src="{{ asset('storage/'.$homepageContent->banner_image ?? 'assets/frontend/images/hero-bg-2.jpg') }}" alt="">
                        </div>
                        <!-- Slider Image End -->

                        <!-- Slider Content Start -->
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="col-lg-12">
                                    <!-- Hero Content Start -->
                                    <div class="hero-content">
                                        <!-- Section Title Start -->
                                        <div class="section-title">
                                            <!-- <h3 class="wow fadeInUp">welcome to physiocare</h3> -->
                                            <h1 class="text-anime-style-2" data-cursor="-opaque">
                                                <span>{{ $homepageContent->banner_title ?? 'Lorem' }}</span>
                                            </h1>

                                            <p>
                                                {{ $homepageContent->banner_description ?? 'Default description here...' }}
                                            </p>
                                        </div>
                                        <!-- Section Title End -->

                                        <!-- Hero Content Body Start -->
                                        <!-- <div class="hero-content-body wow fadeInUp" data-wow-delay="0.5s">
                                            <a href="#" class="btn-default">explore services</a>
                                            <a href="#" class="btn-default btn-highlighted">book appointment</a>
                                        </div> -->
                                        <!-- Hero Content Body End -->
                                    </div>
                                    <!-- Hero Content End -->
                                </div>
                            </div>
                        </div>
                        <!-- Slider Content End -->
                    </div>
                </div>
                <!-- Hero Slide End -->
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</div>
<!-- Hero Section End -->

<!-- Home Contact Us Start -->
<div class="home-contact-us">
    <div class="container">
        <div class="row">

        </div>
    </div>
</div>
<!-- Home Contact Us End -->

<!-- About Us Start -->
<x-about-section :content="$homepageContent" />
<!--  About Us End -->

<!-- Solution Your Plan Start -->
<div class="solution-your-plan">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6">

                <div class="solution-plan-image">

                    <div class="solution-plan-img-1">
                        <figure class="image-anime reveal">
                            <img src="{{ $homepageContent->why_choose_image_one 
                                ? asset('storage/'.$homepageContent->why_choose_image_one) 
                                : asset('assets/frontend/images/solution-plan-img-1.jpg') }}"
                            alt="">
                        </figure>
                    </div>

                    <div class="solution-plan-img-2">
                        <figure class="image-anime reveal">
                            <img src="{{ $homepageContent->why_choose_image_two 
                                ? asset('storage/'.$homepageContent->why_choose_image_two) 
                                : asset('assets/frontend/images/solution-plan-img-2.jpg') }}"
                            alt="">
                        </figure>
                    </div>

                </div>

            </div>

            <div class="col-lg-6">

                <div class="solution-plan-content">

                    <div class="section-title">

                        <h3 class="wow fadeInUp">
                            {{ $homepageContent->why_choose_subtitle ?? 'Why Choose Us' }}
                        </h3>

                        <h2 class="text-anime-style-2" data-cursor="-opaque">
                            {!! $homepageContent->why_choose_title ?? '<span>Solution</span> Your Plan' !!}
                        </h2>

                        <p class="wow fadeInUp" data-wow-delay="0.25s">
                            {{ $homepageContent->why_choose_description ?? '' }}
                        </p>

                    </div>

                    <div class="solution-plan-body wow fadeInUp" data-wow-delay="0.5s">
                        <ul>

                            @if(!empty($homepageContent->why_choose_point_one))
                                <li>{{ $homepageContent->why_choose_point_one }}</li>
                            @endif

                            @if(!empty($homepageContent->why_choose_point_two))
                                <li>{{ $homepageContent->why_choose_point_two }}</li>
                            @endif

                            @if(!empty($homepageContent->why_choose_point_three))
                                <li>{{ $homepageContent->why_choose_point_three }}</li>
                            @endif

                        </ul>
                    </div>

                </div>

            </div>

        </div>
    </div>
</div>
<!-- Solution Your Plan End -->

<!-- Our Team Start -->
<x-team-section
    :teams="$teams"
    title="therapist team"
    subtitle="<span>Meet Our</span> Doctors"
/>
<!-- Our Team End -->

<!-- Client Testimonial Start -->
<div class="our-testimonial parallaxie">
    <div class="container">
        <div class="row section-row">
            <div class="col-lg-12">
                <!-- Section Title Start -->
                <div class="section-title">
                    <h3 class="wow fadeInUp">review</h3>
                    <h2 class="text-anime-style-2" data-cursor="-opaque"><span>What</span> Our Client Say</h2>
                </div>
                <!-- Section Title End -->
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <!-- Testimonial Slider Start -->
                <div class="testimonial-slider">
                    <div class="swiper">
                        <div class="swiper-wrapper" data-cursor-text="Drag">
                            <!-- Testimonial Slide Start -->
                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <div class="testimonial-header">
                                        <div class="testimonial-rating">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                        </div>
                                        <div class="testimonial-content">
                                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                                        </div>
                                    </div>
                                    <div class="testimonial-body">
                                        <div class="author-image">
                                            <figure class="image-anime">
                                                <img src="{{ asset('assets/frontend/images/author-1.jpg') }}" alt="">
                                            </figure>
                                        </div>
                                        <div class="author-content">
                                            <h3>johan duo</h3>
                                            <p>professional athlete</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Testimonial Slide End -->

                            <!-- Testimonial Slide Start -->
                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <div class="testimonial-header">
                                        <div class="testimonial-rating">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                        </div>
                                        <div class="testimonial-content">
                                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                                        </div>
                                    </div>
                                    <div class="testimonial-body">
                                        <div class="author-image">
                                            <figure class="image-anime">
                                                <img src="{{ asset('assets/frontend/images/author-2.jpg') }}" alt="">
                                            </figure>
                                        </div>
                                        <div class="author-content">
                                            <h3>jane smith</h3>
                                            <p>retired teacher</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Testimonial Slide End -->

                            <!-- Testimonial Slide Start -->
                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <div class="testimonial-header">
                                        <div class="testimonial-rating">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                        </div>
                                        <div class="testimonial-content">
                                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                                        </div>
                                    </div>
                                    <div class="testimonial-body">
                                        <div class="author-image">
                                            <figure class="image-anime">
                                                <img src="{{ asset('assets/frontend/images/author-3.jpg') }}" alt="">
                                            </figure>
                                        </div>
                                        <div class="author-content">
                                            <h3>robert lee</h3>
                                            <p>construction worker</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Testimonial Slide End -->

                            <!-- Testimonial Slide Start -->
                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <div class="testimonial-header">
                                        <div class="testimonial-rating">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                        </div>
                                        <div class="testimonial-content">
                                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                                        </div>
                                    </div>
                                    <div class="testimonial-body">
                                        <div class="author-image">
                                            <figure class="image-anime">
                                                <img src="{{ asset('assets/frontend/images/author-4.jpg') }}" alt="">
                                            </figure>
                                        </div>
                                        <div class="author-content">
                                            <h3>banson doe</h3>
                                            <p>marathon runner</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Testimonial Slide End -->
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
                <!-- Testimonial Slider End -->
            </div>
        </div>
    </div>
</div>
<!-- Client Testimonial End -->

@endsection

@push('scripts')

@endpush