@extends('frontend.layout.layout')

@section('title', 'PlaneCare | Physical Therapy')

@push('styles')
@endpush

@section('content')

<!-- Page Header Start -->
<div class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">

                <!-- Page Header Box -->
                <!--
                <div class="page-header-box">
                    <h1 class="text-anime-style-2 text-white">
                        Physical Therapy
                    </h1>
                </div>
                -->

            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->


<!-- Team Details Section Start -->
<div class="page-team-single">

    <div class="container">

        <div class="row no-gutters">

            <!-- Left Image -->
            <div class="col-lg-5">

                <div class="team-member-image">

                    <figure class="image-anime">
                        <img src="{{ asset('assets/frontend/images/team-1.jpg') }}" alt="">
                    </figure>

                </div>

            </div>

            <!-- Right Content -->
            <div class="col-lg-7">

                <div class="team-member-details">

                    <div class="member-detail-header">

                        <h2 class="text-anime-style-2">
                            Physical Therapy
                        </h2>

                        <p class="wow fadeInUp">
                            Senior Physiotherapist
                        </p>

                    </div>

                    <div class="member-detail-content">

                        <p class="wow fadeInUp" data-wow-delay="0.25s">
                            Lorem Ipsum is simply dummy text of the printing and typesetting industry...
                        </p>

                    </div>

                    <div class="member-detail-body wow fadeInUp" data-wow-delay="0.5s">

                        <ul>
                            <li><span>Position</span>Physiotherapist</li>
                            <li><span>Experience</span>06 Years</li>
                            <li><span>Email</span>loremipsum@loremipsum.com</li>
                        </ul>

                    </div>

                    <div class="member-social-list">

                        <ul class="wow fadeInUp" data-wow-delay="0.75s">

                            <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                            <li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
                            <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                            <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>

                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')
@endpush