<!-- Our Team Start -->
<div class="our-team">
    <div class="container">

        <!-- Section Title -->
        <div class="row align-items-center section-row">

            <div class="col-lg-9">
                <div class="section-title">
                    <h3 class="wow fadeInUp">
                        {{ $title ?? 'Therapist Team' }}
                    </h3>

                    <h2 class="text-anime-style-2" data-cursor="-opaque">
                        {!! $subtitle ?? '<span>Meet Our</span> Doctors' !!}
                    </h2>
                </div>
            </div>

            <div class="col-lg-3">
                <!-- Section Button Start -->
                <div class="section-btn wow fadeInUp" data-wow-delay="0.25s">
                    <a href="#" class="btn-default">view all team</a>
                </div>
                <!-- Section Button End -->
            </div>

        </div>

        <!-- Team List -->
        <div class="row">

            @forelse($teams as $team)

                <div class="col-lg-3 col-md-6">

                    <div class="team-member-item wow fadeInUp">

                        <!-- Image -->
                        <div class="team-image">
                            <figure class="image-anime">
                                <img src="{{ $team->image
                                    ? asset('storage/'.$team->image)
                                    : asset('assets/frontend/images/team-1.jpg') }}"
                                alt="{{ $team->name }}">
                            </figure>
                        </div>

                        <!-- Content -->
                        <div class="team-content">

                            <h3>{{ $team->name }}</h3>

                            <p>
                                {{ \Illuminate\Support\Str::limit($team->description, 120) }}
                            </p>

                            @if(!empty($team->email))
                                <p class="mt-2">
                                    Owner :  <a href="mailto:{{ $team->email }}">
                                        {{ $team->email }}
                                    </a>
                                </p>
                            @endif

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <p>No team members found.</p>
                </div>

            @endforelse

        </div>

    </div>
</div>
<!-- Our Team End -->


  