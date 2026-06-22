@extends('frontend.layout.layout')

@section('title', 'Prevention & Wellness')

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
                        Prevention & Wellness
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
                            <span>Prevention </span> & Wellness
                        </h2>

                        <p class="wow fadeInUp" data-wow-delay="0.8s">
                           Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since 1966, when designers at Letraset and James Mosley, the librarian at St Bride Printing Library in London, took a 1914 Cicero translation and scrambled it to make dummy text for Letraset's Body Type sheets. It has survived not only many decades, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised thanks to these sheets and more recently with desktop publishing software including versions of Lorem Ipsum.
                        </p>

                        <p class="wow fadeInUp" data-wow-delay="0.8s">
                           Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since 1966, when designers at Letraset and James Mosley, the librarian at St Bride Printing Library in London, took a 1914 Cicero translation and scrambled it to make dummy text for Letraset's Body Type sheets. It has survived not only many decades, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised thanks to these sheets and more recently with desktop publishing software including versions of Lorem Ipsum.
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

@endsection

@push('scripts')
@endpush