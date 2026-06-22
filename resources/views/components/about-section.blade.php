<!-- About Us Start -->
<div class="about-us">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6">
                <div class="about-us-image">
                    <div class="about-img">
                        <figure class="reveal image-anime">
                            <img src="{{ $content->about_image 
                                ? asset('storage/'.$content->about_image) 
                                : asset('assets/frontend/images/about-img.jpg') }}" 
                            alt="">
                        </figure>

                        <div class="company-experience">
                            <div class="icon-box">
                                <img src="{{ asset('assets/frontend/images/icon-experience.svg') }}" alt="">
                            </div>
                            <div class="company-experience-content">
                                <h3>
                                    <span class="counter">
                                        {{ $content->about_experience_years ?? 15 }}
                                    </span>+
                                </h3>
                                <p>years of experience</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="about-content">

                    <div class="section-title">
                        <h3 class="wow fadeInUp">
                            {{ $content->about_subtitle ?? 'about us' }}
                        </h3>

                        <h2 class="text-anime-style-2" data-cursor="-opaque">
                            {!! $content->about_title ?? 'Lorem ipsum <span>dolor sit amet</span>' !!}
                        </h2>

                        <p class="wow fadeInUp" data-wow-delay="0.25s">
                            {{ $content->about_description ?? '' }}
                        </p>
                    </div>

                    <div class="about-us-footer">

                        <div class="appointment-btn wow fadeInUp text-start" data-wow-delay="1s">
                            <a href="tel:{{ $content->about_contact_number ?? '+917896541230' }}"
                               class="btn-default">
                                Call us Now : {{ $content->about_contact_number ?? '(123) 456-7890' }}
                            </a>
                        </div>

                        <div class="footer-social-links">
                            <ul>

                                @if(!empty($settings->facebook))
                                <li>
                                    <a href="{{ $settings->facebook }}" target="_blank">
                                        <i class="fa-brands fa-facebook-f"></i>
                                    </a>
                                </li>
                                @endif

                                @if(!empty($settings->twitter))
                                <li>
                                    <a href="{{ $settings->twitter }}" target="_blank">
                                        <i class="fa-brands fa-twitter"></i>
                                    </a>
                                </li>
                                @endif

                                @if(!empty($settings->linkedin))
                                <li>
                                    <a href="{{ $settings->linkedin }}" target="_blank">
                                        <i class="fa-brands fa-linkedin-in"></i>
                                    </a>
                                </li>
                                @endif

                                @if(!empty($settings->instagram))
                                <li>
                                    <a href="{{ $settings->instagram }}" target="_blank">
                                        <i class="fa-brands fa-instagram"></i>
                                    </a>
                                </li>
                                @endif

                                @if(!empty($settings->youtube))
                                <li>
                                    <a href="{{ $settings->youtube }}" target="_blank">
                                        <i class="fa-brands fa-youtube"></i>
                                    </a>
                                </li>
                                @endif

                            </ul>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
<!-- About Us End -->