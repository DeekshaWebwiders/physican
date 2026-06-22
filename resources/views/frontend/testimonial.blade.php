@extends('frontend.layout.layout')

@section('title', 'Testimonials')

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
                        Testimonials
                    </h1>
                </div>
                <!-- Page Header Box End -->

            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->


<!-- Client Testimonial Start -->
<div class="our-testimonial parallaxie">
    <div class="container">

        <!-- Section Title -->
        <div class="row section-row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h3 class="wow fadeInUp">review</h3>
                    <h2 class="text-anime-style-2" data-cursor="-opaque">
                        <span>What</span> Our Client Say
                    </h2>
                </div>
            </div>
        </div>

        <!-- Slider -->
        <div class="row">
            <div class="col-lg-12">

                <div class="testimonial-slider">
                    <div class="swiper">

                        <div class="swiper-wrapper" data-cursor-text="Drag">

                            <!-- Slide 1 -->
                            <div class="swiper-slide">
                                <div class="testimonial-item">

                                    <div class="testimonial-header">
                                        <div class="testimonial-rating">
                                            @for($i = 0; $i < 5; $i++)
                                                <i class="fa-solid fa-star"></i>
                                            @endfor
                                        </div>

                                        <div class="testimonial-content">
                                            <p>
                                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolores, quaerat atque distinctio quibusdam magni quam voluptates maxime nobis ipsam dignissimos libero nemo.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="testimonial-body">
                                        <div class="author-image">
                                            <figure class="image-anime">
                                                <img src="{{ asset('assets/frontend/images/author-1.jpg') }}" alt="">
                                            </figure>
                                        </div>

                                        <div class="author-content">
                                            <h3>Johan Duo</h3>
                                            <p>Professional Athlete</p>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- Slide 2 -->
                            <div class="swiper-slide">
                                <div class="testimonial-item">

                                    <div class="testimonial-header">
                                        <div class="testimonial-rating">
                                            @for($i = 0; $i < 5; $i++)
                                                <i class="fa-solid fa-star"></i>
                                            @endfor
                                        </div>

                                        <div class="testimonial-content">
                                            <p>
                                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolores, quaerat atque distinctio quibusdam magni quam voluptates.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="testimonial-body">
                                        <div class="author-image">
                                            <figure class="image-anime">
                                                <img src="{{ asset('assets/frontend/images/author-2.jpg') }}" alt="">
                                            </figure>
                                        </div>

                                        <div class="author-content">
                                            <h3>Jane Smith</h3>
                                            <p>Retired Teacher</p>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- Slide 3 -->
                            <div class="swiper-slide">
                                <div class="testimonial-item">

                                    <div class="testimonial-header">
                                        <div class="testimonial-rating">
                                            @for($i = 0; $i < 5; $i++)
                                                <i class="fa-solid fa-star"></i>
                                            @endfor
                                        </div>

                                        <div class="testimonial-content">
                                            <p>
                                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolores, quaerat atque distinctio quibusdam.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="testimonial-body">
                                        <div class="author-image">
                                            <figure class="image-anime">
                                                <img src="{{ asset('assets/frontend/images/author-3.jpg') }}" alt="">
                                            </figure>
                                        </div>

                                        <div class="author-content">
                                            <h3>Robert Lee</h3>
                                            <p>Construction Worker</p>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- Slide 4 -->
                            <div class="swiper-slide">
                                <div class="testimonial-item">

                                    <div class="testimonial-header">
                                        <div class="testimonial-rating">
                                            @for($i = 0; $i < 5; $i++)
                                                <i class="fa-solid fa-star"></i>
                                            @endfor
                                        </div>

                                        <div class="testimonial-content">
                                            <p>
                                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolores, quaerat atque distinctio.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="testimonial-body">
                                        <div class="author-image">
                                            <figure class="image-anime">
                                                <img src="{{ asset('assets/frontend/images/author-4.jpg') }}" alt="">
                                            </figure>
                                        </div>

                                        <div class="author-content">
                                            <h3>Banson Doe</h3>
                                            <p>Marathon Runner</p>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>

                        <div class="swiper-pagination"></div>

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
<!-- Client Testimonial End -->

@endsection

@push('scripts')
@endpush