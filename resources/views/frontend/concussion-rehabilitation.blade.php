@extends('frontend.layout.layout')

@section('title', 'PlaneCare | Concussion Rehabilitation')

@push('styles')
@endpush

@section('content')

<!-- Page Header Start -->
<div class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">

                <!-- Page Header Box Start -->
                <!--
                <div class="page-header-box">
                    <h1 class="text-anime-style-2 text-white" data-cursor="-opaque">
                        Concussion Rehabilitation
                    </h1>
                </div>
                -->
                <!-- Page Header Box End -->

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

                <!-- Service Single Content Start -->
                <div class="service-single-content">

                    <!-- Service Entry Start -->
                    <div class="service-entry">

                        <h2 class="text-anime-style-2" data-cursor="-opaque">
                            <span>Concussion</span> Rehabilitation
                        </h2>

                        <p class="wow fadeInUp" data-wow-delay="0.8s">
                            Lorem Ipsum is simply dummy text of the printing
                            and typesetting industry. Lorem Ipsum has been the
                            industry's standard dummy text ever since 1966.
                        </p>

                        <p class="wow fadeInUp" data-wow-delay="0.8s">
                            Lorem Ipsum is simply dummy text of the printing
                            and typesetting industry. It has survived not only
                            many decades, but also the leap into electronic
                            typesetting, remaining essentially unchanged.
                        </p>


                        <!-- Service Entry Image Start -->
                        <div class="service-entry-image">

                            <div class="row">

                                <div class="col-md-6 col-12">

                                    <div class="service-entry-img-1">

                                        <figure class="image-anime reveal">
                                            <img src="{{ asset('assets/frontend/images/service-entry-img-1.jpg') }}" alt="">
                                        </figure>

                                    </div>

                                </div>

                                <div class="col-md-6 col-12">

                                    <div class="service-entry-img-2">

                                        <figure class="image-anime reveal">
                                            <img src="{{ asset('assets/frontend/images/service-entry-img-2.jpg') }}" alt="">
                                        </figure>

                                    </div>

                                </div>

                            </div>

                        </div>
                        <!-- Service Entry Image End -->

                    </div>
                    <!-- Service Entry End -->

                </div>
                <!-- Service Single Content End -->

            </div>

        </div>

    </div>

</div>
<!-- Page Service Single End -->

@endsection

@push('scripts')
@endpush