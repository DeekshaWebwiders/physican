<header class="main-header">
    <div class="header-sticky">
        <nav class="navbar navbar-expand-lg">
            <div class="container">

                <!-- Logo Start -->
                <a class="navbar-brand header-logo" href="{{ route('frontend.index') }}">
                    <img src="{{ asset('assets/frontend/images/new-img/Xcel-Logo.png') }}" alt="Logo">
                </a>
                <!-- Logo End -->

                <!-- Main Menu Start -->
                <div class="collapse navbar-collapse main-menu">
                    <div class="nav-menu-wrapper">

                        <ul class="navbar-nav mr-auto" id="menu">

                            <!-- Home -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('frontend.index') }}">Home</a>
                            </li>

                            <!-- About -->
                            <li class="nav-item submenu">
                                <a class="nav-link" href="#">About</a>
                                <ul class="sub-menu">
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('frontend.about') }}">The Team</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('frontend.career.opportunities') }}">Career Opportunities</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('frontend.news') }}">News</a>
                                    </li>
                                </ul>
                            </li>

                            <!-- Services -->
                            <li class="nav-item submenu">
                                <a class="nav-link" href="#">Services</a>
                                <ul>
                                    <li><a class="nav-link" href="{{ route('frontend.physical.therapy') }}">Physical Therapy</a></li>
                                    <li><a class="nav-link" href="{{ route('frontend.orthopedic.injuries') }}">Orthopedic Injuries</a></li>
                                    <li><a class="nav-link" href="{{ route('frontend.post.surgical.rehab') }}">Post Surgical Rehab</a></li>
                                    <li><a class="nav-link" href="#">Athletic Injuries</a></li>

                                    <li><a class="nav-link" href="{{ route('frontend.balance.fall.prevention') }}">Balance & Fall Prevention</a></li>
                                    <li><a class="nav-link" href="{{ route('frontend.concussion.rehabilitation') }}">Concussion Rehabilitation</a></li>
                                    <li><a class="nav-link" href="{{ route('frontend.vestibular.therapy') }}">Vestibular/BPPV</a></li>
                                    <li><a class="nav-link" href="{{ route('frontend.pelvic.floor') }}">Pelvic Floor</a></li>
                                    <li><a class="nav-link" href="{{ route('frontend.women.health') }}">Women's Health</a></li>
                                    <li><a class="nav-link" href="{{ route('frontend.prevention.wellness') }}">Prevention & Wellness</a></li>
                                </ul>
                            </li>

                            <!-- Physician Resources -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('frontend.physician.resources') }}">
                                    Physician Resources
                                </a>
                            </li>

                            <!-- Patients -->
                            <li class="nav-item submenu">
                                <a class="nav-link" href="#">Patients</a>
                                <ul>
                                    <li><a class="nav-link" href="{{ route('frontend.what.to.expect') }}">What To Expect</a></li>
                                    <li><a class="nav-link" href="{{ route('frontend.new.patients') }}">New Patients</a></li>
                                    <li><a class="nav-link" href="{{ route('frontend.insurance.medicare') }}">Insurance and Medicare</a></li>
                                    <li><a class="nav-link" href="{{ route('frontend.testimonials') }}">Testimonials</a></li>
                                </ul>
                            </li>

                            <!-- Contact -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('frontend.contact') }}">Contact</a>
                            </li>

                        </ul>

                    </div>
                </div>
                <!-- Main Menu End -->

                <div class="navbar-toggle"></div>

            </div>
        </nav>

        <div class="responsive-menu"></div>
    </div>
</header>