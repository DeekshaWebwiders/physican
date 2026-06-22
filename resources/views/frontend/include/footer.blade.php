<footer class="main-footer">
    <div class="container">
        <div class="row">

            <!-- Logo + Social -->
            <div class="col-lg-3">
                <div class="about-footer">

                    <div class="footer-logo">
                        <img src="{{ asset('assets/frontend/images/new-img/Xcel-Logo.png') }}" alt="">
                    </div>

                    <div class="footer-social-links">
                        <ul>

                            @if(!empty($settings->facebook))
                            <li><a href="{{ $settings->facebook }}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                            @endif

                            @if(!empty($settings->linkedin))
                            <li><a href="{{ $settings->linkedin }}" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a></li>
                            @endif

                            @if(!empty($settings->instagram))
                            <li><a href="{{ $settings->instagram }}" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                            @endif

                            @if(!empty($settings->youtube))
                            <li><a href="{{ $settings->youtube }}" target="_blank"><i class="fa-brands fa-youtube"></i></a></li>
                            @endif

                        </ul>
                    </div>

                </div>
            </div>

            <!-- Working Hours -->
            <div class="col-lg-3 col-md-4">
                <div class="about-working-hour">
                    <h3>working hours</h3>
                    <ul>
                        <li>Monday-Thursday : {{ $settings->monday_thursday_hours ?? '' }}</li>
                        <li>Friday : {{ $settings->friday_hours ?? '' }}</li>
                        <li>Saturday :{{ $settings->saturday_hours ?? 'By appointment' }}</li>
                        <li>Sunday : {{ $settings->sunday_hours ?? 'By appointment' }}</li>
                    </ul>
                </div>
            </div>

            <!-- Address -->
            <div class="col-lg-3 col-md-4">
                <div class="about-service-list">
                    <h3>Address</h3>
                    <div class="about-footer-content">
                        <p>
                            {!! nl2br(e($settings->address)) !!}<br>

                            @if(!empty($settings->phone))
                                Phone: <a href="tel:{{ $settings->phone }}">{{ $settings->phone }}</a><br>
                            @endif

                            @if(!empty($settings->alternate_phone))
                                Alternate: <a href="tel:{{ $settings->alternate_phone }}">{{ $settings->alternate_phone }}</a><br>
                            @endif

                            @if(!empty($settings->contact_email))
                                Email: <a href="mailto:{{ $settings->contact_email }}">{{ $settings->contact_email }}</a><br>
                            @endif

                            @if(!empty($settings->sales_email))
                                Sales: <a href="mailto:{{ $settings->sales_email }}">{{ $settings->sales_email }}</a>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Location Map -->
            <div class="col-lg-3 col-md-4">
                <div class="footer-contact">
                    <h3>Location</h3>

                    <div class="footer-info-box">
                        <iframe
                            width="100%"
                            height="200"
                            style="border:0;"
                            loading="lazy"
                            allowfullscreen
                            src="https://www.google.com/maps?q={{ urlencode($settings->address) }}&output=embed">
                        </iframe>
                    </div>

                </div>
            </div>

        </div>

        <!-- Footer Links -->
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="footer-links">
                    <ul>
                        <li><a href="{{ route('frontend.index') }}">Home</a></li>
                        <li><a href="{{ route('frontend.about') }}">About</a></li>
                        <li><a href="{{ route('frontend.prevention.wellness') }}">Services</a></li>
                        <li><a href="{{ route('frontend.physician.resources') }}">For Physicians</a></li>
                        <li><a href="{{ route('frontend.patient.resource') }}">For Patients</a></li>
                        <li><a href="{{ route('frontend.physician.referral.form') }}">Patients Form</a></li>
                        <li><a href="{{ route('frontend.what.to.expect') }}">What To Expect</a></li>
                        <li><a href="{{ route('frontend.testimonials') }}">Testimonials</a></li>
                        <li><a href="{{ route('frontend.career.opportunities') }}">Career</a></li>
                        <li><a href="{{ route('frontend.contact') }}">Contact Us</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="footer-copyright">
            <div class="row align-items-center">

                <div class="col-lg-6 col-md-6">
                    <div class="footer-copyright-text">
                        <p>
                            ©{{ now()->year }} {{ env('APP_NAME') }} and Wellness Center, P.C.. All Rights Reserved.
                        </p>
                    </div>
                </div>

                <div class="col-lg-6 col-md-6">
                    <div class="footer-links">
                        <ul class="text-end">
                            <li><a href="#">Terms & Conditions</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>

    </div>
</footer>