@extends('frontend.layout.layout')

@section('title', "Women's Health")

@push('styles')
@endpush

@section('content')

<!-- Page Header Start -->
<div class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">

                <div class="page-header-box">
                    <h1 class="text-anime-style-2 text-white" data-cursor="-opaque">
                        Women's Health
                    </h1>
                </div>

            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->


<!-- Page Service Single Start -->
<div class="page-service-single">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">

                <div class="service-single-content">

                    <div class="service-entry">

                        <h2 class="text-anime-style-2" data-cursor="-opaque">
                            <span>Women's </span> Health
                        </h2>

                        <p class="wow fadeInUp" data-wow-delay="0.8s">
                            Lorem Ipsum is simply dummy text of the printing and typesetting industry...
                        </p>

                        <p class="wow fadeInUp" data-wow-delay="0.8s">
                            Lorem Ipsum is simply dummy text of the printing and typesetting industry...
                        </p>

                        <!-- Images -->
                        <div class="service-entry-image">
                            <div class="row">

                                <div class="col-md-6 col-12">
                                    <figure class="image-anime reveal">
                                        <img src="{{ asset('assets/frontend/images/service-entry-img-1.jpg') }}" alt="">
                                    </figure>
                                </div>

                                <div class="col-md-6 col-12">
                                    <figure class="image-anime reveal">
                                        <img src="{{ asset('assets/frontend/images/service-entry-img-2.jpg') }}" alt="">
                                    </figure>
                                </div>

                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
</div>
<!-- Page Service Single End -->

@endsection

@push('scripts')
@endpush