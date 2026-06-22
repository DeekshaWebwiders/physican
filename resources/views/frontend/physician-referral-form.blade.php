@extends('frontend.layout.layout')

@section('title', 'PlaneCare | Physician Referral Form')

@push('styles')
@endpush

@section('content')

<!-- Hero Section Start -->
<div class="hero bg-image parallaxie hero-top-img"></div>
<!-- Hero Section End -->


<!-- Contact Form Start -->
<div class="contact-us-form">

    <div class="container">

        <div class="row">

            <div class="col-lg-12">

                <div class="contact-form">

                    <div class="section-title">

                        <h3 class="wow fadeInUp">Referral Form</h3>

                        <h2 class="text-anime-style-2" data-cursor="-opaque">
                            <span>Physician</span> Referral / Physical Therapy Order Form
                        </h2>

                    </div>

                    <form id="referralForm" method="POST" action="#">

                        <div class="row">

                            @csrf

                            <!-- Patient Information -->
                            <div class="form-group col-md-12 mb-4">
                                <input type="text" class="form-control" name="patient_name" placeholder="Patient Name">
                            </div>

                            <div class="form-group col-md-6 mb-4">
                                <input type="text" class="form-control" name="patient_phone" placeholder="Patient Phone">
                            </div>

                            <div class="form-group col-md-6 mb-4">
                                <input type="date" class="form-control" name="dob">
                            </div>

                            <div class="form-group col-md-12 mb-4">
                                <input type="text" class="form-control" name="diagnosis" placeholder="Diagnosis">
                            </div>

                            <div class="form-group col-md-12 mb-5">
                                <textarea class="form-control" name="notes" rows="5" placeholder="Notes / Precautions"></textarea>
                            </div>

                            <!-- MSK -->
                            <div class="col-lg-4 col-md-6 mb-5">
                                <div class="service-entry patient-referral-form">

                                    <h3 class="check-box-heading">Musculoskeletal Rehab & Pain Management</h3>

                                    <div class="form-check mb-2">
                                        <input type="checkbox" name="musculoskeletal[]" value="Evaluate & Treat">
                                        <label>Evaluate & Treat</label>
                                    </div>

                                    <div class="form-check mb-2">
                                        <input type="checkbox" name="musculoskeletal[]" value="Post-Op Rehab">
                                        <label>Post-Op Rehab</label>
                                    </div>

                                    <div class="form-check mb-2">
                                        <input type="checkbox" name="musculoskeletal[]" value="Low Back Pain & Core Retraining">
                                        <label>Low Back Pain & Core Retraining</label>
                                    </div>

                                    <input type="text" class="form-control mt-3" name="musculoskeletal_other" placeholder="Other">

                                </div>
                            </div>

                            <!-- Balance -->
                            <div class="col-lg-4 col-md-6 mb-5">
                                <div class="service-entry patient-referral-form">

                                    <h3 class="check-box-heading">Balance & Fall Prevention</h3>

                                    <div class="form-check mb-2">
                                        <input type="checkbox" name="balance[]" value="Evaluate & Treat">
                                        <label>Evaluate & Treat</label>
                                    </div>

                                    <div class="form-check mb-2">
                                        <input type="checkbox" name="balance[]" value="Generalized Weakness">
                                        <label>Generalized Weakness</label>
                                    </div>

                                    <input type="text" class="form-control mt-3" name="balance_other" placeholder="Other">

                                </div>
                            </div>

                            <!-- Modalities -->
                            <div class="col-lg-4 col-md-12 mb-5">
                                <div class="service-entry patient-referral-form">

                                    <h3 class="check-box-heading">Modalities</h3>

                                    <div class="form-check mb-2">
                                        <input type="checkbox" name="modalities[]" value="Ultrasound">
                                        <label>Ultrasound</label>
                                    </div>

                                    <div class="form-check mb-2">
                                        <input type="checkbox" name="modalities[]" value="Electrical Stimulation">
                                        <label>Electrical Stimulation</label>
                                    </div>

                                    <input type="text" class="form-control mt-3" name="modalities_other" placeholder="Other">

                                </div>
                            </div>

                            <!-- Pelvic Floor -->
                            <div class="col-lg-6 mb-5">
                                <div class="service-entry">

                                    <h3 class="check-box-heading">Pelvic Floor Assessment</h3>

                                    <input type="checkbox" name="pelvic_floor[]" value="Evaluate & Treat"> Evaluate & Treat

                                </div>
                            </div>

                            <!-- Concussion -->
                            <div class="col-lg-6 mb-5">
                                <div class="service-entry">

                                    <h3 class="check-box-heading">Concussion Evaluation</h3>

                                    <input type="checkbox" name="concussion[]" value="Evaluate & Treat"> Evaluate & Treat

                                </div>
                            </div>

                            <!-- Physician Info -->
                            <div class="form-group col-md-6 mb-4">
                                <input type="number" class="form-control" name="frequency" placeholder="Frequency">
                            </div>

                            <div class="form-group col-md-6 mb-4">
                                <input type="number" class="form-control" name="duration_weeks" placeholder="Duration (Weeks)">
                            </div>

                            <div class="form-group col-md-12 mb-4">
                                <input type="text" class="form-control" name="physician_name" placeholder="Physician Name">
                            </div>

                            <div class="form-group col-md-6 mb-4">
                                <input type="file" class="form-control" name="signature">
                            </div>

                            <div class="form-group col-md-6 mb-4">
                                <input type="date" class="form-control" name="date">
                            </div>

                            <div class="form-group col-md-12 mb-5">
                                <input type="text" class="form-control" name="npi" placeholder="NPI (Optional)">
                            </div>

                            <div class="col-md-12">
                                <button type="submit" class="btn-default">
                                    Submit Referral Form
                                </button>
                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')
@endpush