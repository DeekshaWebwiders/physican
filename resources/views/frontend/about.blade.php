@extends('frontend.layout.layout')

@section('title', 'PlaneCare | About Us')

@push('styles')
@endpush

@section('content')

<!-- Hero Section Start -->
<div class="hero bg-image parallaxie hero-top-img"></div>
<!-- Hero Section End -->


<!-- About Us Start -->
<x-about-section :content="$homepageContent" />
<!-- About Us End -->


<!-- Team Section Start -->
<x-team-section
    :teams="$teams"
    title="therapist team"
    subtitle="<span>Meet Our</span>Therapist Team"
/>
<!-- Team Section End -->


<!-- Need Attention Start -->
<div class="need-attention parallaxie">

    <div class="container">

        <div class="row section-row">

            <div class="section-title">

                <h3 class="wow fadeInUp">Lorem ipsum</h3>

                <h2 class="text-anime-style-2" data-cursor="-opaque">
                    Lorem ipsum dolor
                </h2>

                <p class="wow fadeInUp" data-wow-delay="0.25s">
                   Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquet ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
                </p>

            </div>

        </div>

    </div>

</div>
<!-- Need Attention End -->

@endsection

@push('scripts')
@endpush