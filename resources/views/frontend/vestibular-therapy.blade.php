@extends('frontend.layout.layout')

@section('title', 'Vestibular Therapy')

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
                        Vestibular Therapy
                    </h1>
                </div>
                <!-- Page Header Box End -->

            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->


<!-- Solution Your Plan Start -->
<div class="solution-your-plan" style="background: #fff">
    <div class="container">
        <div class="row align-items-center">

            <!-- Left Images -->
            <div class="col-lg-6">
                <div class="solution-plan-image">

                    <div class="solution-plan-img-1">
                        <figure class="image-anime reveal">
                            <img src="{{ asset('assets/frontend/images/solution-plan-img-1.jpg') }}" alt="">
                        </figure>
                    </div>

                    <div class="solution-plan-img-2">
                        <figure class="image-anime reveal">
                            <img src="{{ asset('assets/frontend/images/solution-plan-img-2.jpg') }}" alt="">
                        </figure>
                    </div>

                </div>
            </div>

            <!-- Right Content -->
            <div class="col-lg-6">
                <div class="solution-plan-content">

                    <div class="section-title">
                        <h3 class="wow fadeInUp">Vestibular/BPPV</h3>

                        <h2 class="text-anime-style-2" data-cursor="-opaque">
                            <span>Lorem ipsum</span> dolor sit amet
                        </h2>

                        <p class="wow fadeInUp" data-wow-delay="0.25s">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                        </p>

                        <p class="wow fadeInUp" data-wow-delay="0.25s">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                        </p>

                        <p class="wow fadeInUp" data-wow-delay="0.25s">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
<!-- Solution Your Plan End -->

@endsection

@push('scripts')
@endpush