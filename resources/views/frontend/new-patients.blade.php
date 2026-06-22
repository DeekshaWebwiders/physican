@extends('frontend.layout.layout')

@section('title', 'PlaneCare | New Patients')

@push('styles')
<style>
    .form-step {
        display: none;
    }

    .form-step.active {
        display: block;
    }

    .step-indicator {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-bottom: 30px;
    }

    .step {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: #ddd;
        color: #333;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
    }

    .step.active {
        background: var(--primary-color);
        color: #fff;
    }

    .patient-referral-form ul {
        column-count: 1 !important;
        columns: 1 !important;
        display: block !important;
        padding-left: 20px;
    }

    .patient-referral-form ul li {
        display: list-item !important;
        width: 100% !important;
        margin-bottom: 10px;
    }
</style>
@endpush

@section('content')
<!-- Hero Section Start -->
<div class="hero bg-image parallaxie hero-top-img">
</div>
<!-- Hero Section End -->

<!-- Contact Form Start -->
<div class="contact-us-form">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">

                <div class="contact-form">



                    <div class="step-indicator mb-4 d-flex justify-content-center">
                        <div class="step active">1</div>
                        <div class="step">2</div>
                        <div class="step">3</div>
                        <div class="step">4</div>
                    </div>
                    <form id="referralForm" method="POST" enctype="multipart/form-data">

                        <!-- STEP 1 -->
                        <div class="form-step active">
                            <h2 class="" data-cursor="-opaque"><span>Patient</span> Intake Form</h2>
                            <h3 class="mb-4 mt-4">Welcome</h3>
                            <p>Welcome to Xcel Physical Therapy & Wellness Center, PC. We are honored to be part of your care and appreciate the opportunity to help you move, recover, and feel your best</p>

                            <h4 class="mb-4">Patient Information</h4>

                            <div class="row">

                                <div class="col-md-3 mb-4">
                                    <input type="text" class="form-control" name="first_name" placeholder="First Name">
                                </div>

                                <div class="col-md-3 mb-4">
                                    <input type="text" class="form-control" name="middle_name" placeholder="Middle Name">
                                </div>

                                <div class="col-md-3 mb-4">
                                    <input type="text" class="form-control" name="last_name" placeholder="Last Name">
                                </div>

                                <div class="col-md-3 mb-4">
                                    <input type="text" class="form-control" name="suffix" placeholder="Suffix">
                                </div>

                                <div class="col-md-6 mb-4">
                                    <input type="text" class="form-control" name="preferred_name" placeholder="Preferred Name">
                                </div>

                                <div class="col-md-3 mb-4">
                                    <select class="form-control" name="gender">
                                        <option value="">Gender</option>
                                        <option>Male</option>
                                        <option>Female</option>
                                        <option>Other</option>
                                    </select>
                                </div>

                                <div class="col-md-3 mb-4">
                                    <input type="date" class="form-control" name="dob">
                                </div>

                                <div class="col-md-12 mb-4">
                                    <input type="text" class="form-control" name="address" placeholder="Address">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="city" placeholder="City">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="state" placeholder="State">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="zip_code" placeholder="ZIP Code">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="home_phone" placeholder="Home Phone">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="mobile_phone" placeholder="Mobile Phone">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="work_phone" placeholder="Work Phone">
                                </div>

                                <div class="col-md-12 mb-4">
                                    <input type="email" class="form-control" name="email" placeholder="Email Address">
                                </div>

                                <!-- Home Health Care Declaration -->

                                <div class="col-md-8 mb-4">
                                    <div class="form-check mt-2">
                                        <input type="checkbox" class="form-check-input" id="home_health_care" name="home_health_care" value="Yes">

                                        <label class="form-check-label" for="home_health_care">
                                            I attest that I am not currently receiving Home Health Care for any reason (i.e. Medicare Part A)
                                        </label>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="patient_initials" placeholder="Patient Initials">
                                </div>

                                <!-- Primary Insurance -->

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="primary_insurance" placeholder="Primary Insurance">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="primary_company_name" placeholder="Company Name">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="primary_subscriber_id" placeholder="Subscriber ID">
                                </div>
                                <!-- Secondary Insurance -->

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="secondary_insurance" placeholder="Secondary Insurance">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="secondary_company_name" placeholder="Company Name">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="secondary_subscriber_id" placeholder="Subscriber ID">
                                </div>

                                <!-- Financially Responsible Person -->

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="financially_responsible_person" placeholder="Financially Responsible Person">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="financial_person_name" placeholder="Name">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <input type="date" class="form-control" name="financial_person_dob">
                                </div>

                                <div class="col-md-6 mb-4">
                                    <select class="form-control" name="financial_person_gender">
                                        <option value="">Select Gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <input type="text" class="form-control" name="relationship_to_patient" placeholder="Relationship to Patient">
                                </div>

                                <!-- Physician Referral -->

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="physician_referral" placeholder="Physician Referral">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="physician_name" placeholder="Physician Name">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="physician_phone" placeholder="Physician Phone Number">
                                </div>
                                <!-- Emergency Contact -->

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="emergency_contact_name" placeholder="Emergency Contact Name">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="emergency_contact_phone" placeholder="Phone Number">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <input type="text" class="form-control" name="emergency_contact_relationship" placeholder="Relationship">
                                </div>

                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn-default next-btn">
                                    Next
                                </button>
                            </div>

                        </div>

                        <!-- STEP 2 -->
                        <div class="form-step">
                            <h2 class="mb-4" data-cursor="-opaque"><span>Injury</span> Information</h2>

                            <div class="row">

                                <!-- Patient Information -->


                                <div class="form-group col-md-4 mb-4">
                                    <label>Date of Injury</label>
                                    <input type="date" class="form-control" name="date_of_injury">
                                </div>

                                <div class="form-group col-md-4 mb-4">
                                    <label>Did you have surgery?</label>
                                    <div class="mt-2">
                                        <label>
                                            <input type="radio" name="had_surgery" value="Yes"> Yes</label>
                                        <label class="ms-3">
                                            <input type="radio" name="had_surgery" value="No"> No</label>
                                    </div>
                                </div>

                                <div class="form-group col-md-4 mb-4">
                                    <label>Date of Surgery</label>
                                    <input type="date" class="form-control" name="date_of_surgery">
                                </div>

                                <div class="form-group col-md-12 mb-4">
                                    <label>Surgical Procedure</label>
                                    <input type="text" class="form-control" name="surgical_procedure">
                                </div>

                                <div class="form-group col-md-4 mb-4">
                                    <label>Were you in a car accident?</label>
                                    <div class="mt-2">
                                        <label>
                                            <input type="radio" name="car_accident" value="Yes"> Yes</label>
                                        <label class="ms-3">
                                            <input type="radio" name="car_accident" value="No"> No</label>
                                    </div>
                                </div>

                                <div class="form-group col-md-4 mb-4">
                                    <label>Date of Accident</label>
                                    <input type="date" class="form-control" name="date_of_accident">
                                </div>

                                <div class="form-group col-md-4 mb-4">
                                    <label>Were you injured at work?</label>
                                    <div class="mt-2">
                                        <label>
                                            <input type="radio" name="work_injury" value="Yes"> Yes</label>
                                        <label class="ms-3">
                                            <input type="radio" name="work_injury" value="No"> No</label>
                                    </div>
                                </div>

                                <div class="form-group col-md-12 mb-4">
                                    <label>Is litigation involved?</label>
                                    <div class="mt-2">
                                        <label>
                                            <input type="radio" name="litigation" value="Yes"> Yes</label>
                                        <label class="ms-3">
                                            <input type="radio" name="litigation" value="No"> No</label>
                                    </div>
                                </div>

                                <div class="form-group col-md-12 mb-4">
                                    <label>What is the name and phone number of your attorney?</label>
                                    <input type="text" class="form-control" name="attorney_details">
                                </div>

                                <div class="form-group col-md-12 mb-4">
                                    <label>Have you had physical therapy for this condition before?</label>
                                    <div class="mt-2">
                                        <label>
                                            <input type="radio" name="previous_pt" value="Yes"> Yes</label>
                                        <label class="ms-3">
                                            <input type="radio" name="previous_pt" value="No"> No</label>
                                    </div>
                                </div>

                                <div class="form-group col-md-12 mb-4">
                                    <label>If yes, did it help?</label>
                                    <textarea class="form-control" name="pt_helped" rows="3"></textarea>
                                </div>

                                <div class="form-group col-md-12 mb-4">
                                    <label>Please describe the injury</label>
                                    <textarea class="form-control" name="injury_description" rows="4"></textarea>
                                </div>

                                <div class="form-group col-md-6 mb-4">
                                    <label>What activities/movements cause your symptoms?</label>
                                    <textarea class="form-control" name="symptom_activities" rows="4"></textarea>
                                </div>

                                <div class="form-group col-md-6 mb-4">
                                    <label>What activities are most affected by your symptoms?</label>
                                    <textarea class="form-control" name="affected_activities" rows="4"></textarea>
                                </div>

                                <div class="form-group col-md-12 mb-4">
                                    <label>What would you like to achieve through your physical therapy care?</label>
                                    <textarea class="form-control" name="therapy_goals" rows="4"></textarea>
                                </div>



                                <!-- Musculoskeletal Rehab -->

                                <div class="col-12 mb-5">
                                    <div class="service-entry patient-referral-form">

                                        <h3 class="check-box-heading">Past And Current Medical History</h3>

                                        <div class="row">

                                            <!-- Column 1 -->
                                            <div class="col-lg-4">
                                                <div class="row fw-bold border-bottom pb-2 mb-2">
                                                    <div class="col-2 text-center">Yes</div>
                                                    <div class="col-2 text-center">No</div>
                                                    <div class="col-8">Condition</div>
                                                </div>

                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Allergies</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Anemia</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Anxiety</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Arthritis</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Asthma</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Cancer</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Chemical Dependency</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Currently Pregnant</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Circulation Problems</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Depression</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Diabetes</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Dizzy Spells</div>
                                                </div>
                                            </div>

                                            <!-- Column 2 -->
                                            <div class="col-lg-4 border-start border-end">
                                                <div class="row fw-bold border-bottom pb-2 mb-2">
                                                    <div class="col-2 text-center">Yes</div>
                                                    <div class="col-2 text-center">No</div>
                                                    <div class="col-8">Condition</div>
                                                </div>

                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>

                                                    <div class="col-8">Emphysema</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Fibromyalgia</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Fractures</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Gallbladder Problems</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Heart Disease</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Hepatitis</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">High Blood Pressure</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Incontinence</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Kidney Problems</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Metal Implants</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Multiple Sclerosis</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Osteoporosis</div>
                                                </div>
                                            </div>

                                            <!-- Column 3 -->
                                            <div class="col-lg-4">
                                                <div class="row fw-bold border-bottom pb-2 mb-2">
                                                    <div class="col-2 text-center">Yes</div>
                                                    <div class="col-2 text-center">No</div>
                                                    <div class="col-8">Condition</div>
                                                </div>

                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Pacemaker</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Parkinsons</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Pulmonary Disease</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Rheumatoid Arthritis</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Seizures</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Smoking</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Speech Problems</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Stroke</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Thyroid Disease</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Tuberculosis</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="Yes">
                                                    </div>

                                                    <div class="col-2 text-center">
                                                        <input type="radio" name="emphysema" value="No">
                                                    </div>
                                                    <div class="col-8">Vision Problems</div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="mt-4">

                                            <div class="mb-4">
                                                <label class="form-label fw-bold">
                                                    Do you have any other medical conditions or diagnoses of which we should be aware? If yes, please describe.
                                                </label>
                                                <textarea class="form-control" name="other_medical_conditions" rows="4"></textarea>
                                            </div>

                                            <div class="mb-4">
                                                <label class="form-label fw-bold">
                                                    Have you ever had surgery? If so, describe the procedure below, including the month and year of the operation.
                                                </label>
                                                <textarea class="form-control" name="surgery_history" rows="4"></textarea>
                                            </div>

                                            <div class="mb-4">
                                                <label class="form-label fw-bold">
                                                    Describe your recreational activities.
                                                </label>
                                                <textarea class="form-control" name="recreational_activities" rows="4"></textarea>
                                            </div>

                                        </div>

                                        <div class="mt-4">

                                            <div class="row">
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label fw-bold">
                                                        Patient Name (Please Print)
                                                    </label>
                                                    <input type="text" class="form-control" name="patient_name">
                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label fw-bold">
                                                        Patient Signature (or authorized agent)
                                                    </label>
                                                    <input type="text" class="form-control" name="patient_signature">
                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label fw-bold">
                                                        Date
                                                    </label>
                                                    <input type="date" class="form-control" name="signature_date">
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                                <div class="col-12 mb-5">
                                    <div class="service-entry patient-referral-form">

                                        <!-- Medication List -->
                                        <h3 class="check-box-heading">Medication List</h3>

                                        <div class="form-group mb-5">
                                            <input type="text" class="form-control" name="medication_list" placeholder="Please list all medications you are currently taking">
                                        </div>
                                        <!-- Pain Locator -->
                                        <h3 class="check-box-heading">Pain Locator</h3>

                                        <p>
                                            Using the figurines below, please mark the areas where you feel the described sensation on your body. Please use the following symbols to describe all the affected areas. Please be as specific as possible.
                                        </p>

                                        <p>
                                            <strong>NNN</strong> Where you experience Numbness
                                            <br>
                                            <strong>BBB</strong> Where you experience Burning
                                            <br>
                                            <strong>TTT</strong> Where you experience Tingling or Pins and Needles
                                            <br>
                                            <strong>XXX</strong> Where you experience Stabbing or Aching Pains
                                        </p>

                                        <!-- Pain Locator Image -->
                                        <div class="text-center my-4">
                                            <img src="{{ asset('assets/frontend/images/image.png') }}" alt="Pain Locator" class="img-fluid w-100">
                                        </div>

                                        <!-- Pain Scale Description -->
                                        <p>
                                            Please rate your average level of pain on a scale of 0-10. “0” equals no pain, and “10” equals the most severe pain you could ever imagine. Please mark your level of pain on the body next to each affected body part.
                                        </p>

                                        <!-- Signature Section -->
                                        <div class="row mt-4">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label fw-bold">
                                                    Patient Name (Please Print)
                                                </label>
                                                <input type="text" class="form-control" name="patient_name_page2">
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label class="form-label fw-bold">
                                                    Patient Signature (or authorized agent)
                                                </label>
                                                <input type="text" class="form-control" name="patient_signature_page2">
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label class="form-label fw-bold">
                                                    Date
                                                </label>
                                                <input type="date" class="form-control" name="signature_date_page2">
                                            </div>
                                        </div>

                                        <p class="mt-4">
                                            <strong>Note:</strong> Patient must sign and date this page in his or her own handwriting. Thank you.
                                        </p>

                                    </div>
                                </div>




                            </div>
                            <div class="mt-4 d-flex align-items-center">
                                <button type="button" class="btn-default prev-btn">Previous</button>

                                <button type="button" class="btn-default next-btn ms-auto">Next</button>
                            </div>

                        </div>

                        <!-- STEP 3 -->
                        <div class="form-step">

                            <h2 class="text-anime-style-2" data-cursor="-opaque"><span>Consent for Treatment </span> and Information Use</h2>

                            <div class="service-entry patient-referral-form mt-4">

                                <p>
                                    I have read and fully understand XCEL PHYSICAL THERAPY & WELLNESS CENTER, P.C.’s (XPT&WC) “Notice of Privacy Practices.” I acknowledge that the Health Insurance Portability Act (HIPAA) Notice of Privacy has been made available to me. I understand that
                                    I have the right to restrict how my personal health information is used and disclosed for treatment, payment and administrative operations if I notify the practice. I also understand that (XPT&WC) will consider
                                    requests for restrictions on a case-by-case basis but does not have to agree to requests for restrictions. I hereby consent to the use and disclosure of my personal health information for purposes as noted in (XPT&WC)
                                    “Notice of Privacy Practices” I understand that I retain the right to revoke this consent by notifying the practice in writing at any time _________ (Initial)
                                </p>

                                <p>UNDERSTANDING “ORTHOPEDIC MANUAL PHYSICAL THERAPY” </p>
                                <p>The licensed clinical staff at (XPT&WC) is trained in “manual therapy” techniques that are considered part of “orthopedic manual physical therapy.” These and other traditional therapy activities, including electrical
                                    and hot/cold modalities and exercises will be implemented during your therapy. Use of “manual therapy” techniques implies physical contact is likely to occur between the therapist’s hands and the body of the patient.
                                    In some cases, the techniques require close contact to safely perform the technique(s) correctly. We recognize this may be your first experience with physical therapy and the process may initially be unfamiliar.
                                    We will do our very best to explain the technique(s) to you. Please notify your therapist if you have questions about a particular technique, as we may be able to adjust the technique or change to a different technique
                                    to accomplish the desired intent. I acknowledge I have read and understand the above information _________ (Initial)
                                </p>

                                <p>“OPEN” ENVIRONMENT TREATMENT SETTING CONSENT</p>
                                <p>At (XPT&WC) we understand your privacy is important. We take necessary and reasonable action to protect your rights and Protected Health Information (PHI). Your experience, however, may differ from previous physical
                                    therapy and doctor’s office experiences. For your protection and that of the therapists, our clinic is set up to treat patients in an “open” environment where incidental exposure of PHI may occur from time-to-time.
                                    Our extensive experience treating patients in this exact environment suggests it is a supportive setting fostering interaction and shared experience(s) with other patients. These experiences often set a positive
                                    tone facilitating recovery and ultimately improving the quality of your care. Furthermore, this setting allows your therapist to interact with and monitor you and your progress at all times. We realize however some
                                    patients may not be entirely comfortable with this setting. If you require or prefer a private room for your exam and/or follow-up treatment, we encourage you to discuss your request with your therapist prior to
                                    your examination and we will do everything reasonably possible to accommodate your needs. Your treatment and our conduct toward you will be equivalent, regardless of the choice you make on this matter. If you do
                                    not inform the therapist, he/she will assume you are agreeable with the “open” environment setting</p>


                                <p>If you feel the management of your request has been inappropriate, please discuss your experience with the clinical director by calling Carrie Burgert at (805) 552-1915. </p>
                                <p>I have carefully read the above statement and understand that incidental PHI may be exposed to other patients being treated in the clinic simultaneously. I also understand that I retain the right to request a private
                                    room by notifying the therapist or receptionist before the initial exam or follow up treatment.</p>

                                <!-- Signature Section -->
                                <div class="row mt-4">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">
                                            Patient Name (Please Print)
                                        </label>
                                        <input type="text" class="form-control" name="patient_name_page2">
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">
                                            Patient Signature (or authorized agent)
                                        </label>
                                        <input type="text" class="form-control" name="patient_signature_page2">
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">
                                            Date
                                        </label>
                                        <input type="date" class="form-control" name="signature_date_page2">
                                    </div>
                                </div>



                                <div>
                                    <h3 class="check-box-heading">HIPAA COMMUNICATION CONSENT</h3>
                                    <ul class="mb-4">
                                        <li>HIPAA stands for the Health Insurance Portability and Accountability Act.</li>
                                        <li>HIPAA was passed by the U.S. government in 1996 in order to establish privacy and security protections for health information.</li>
                                        <li>Information stored on our computers is encrypted.</li>
                                    </ul>

                                    <h3 class="check-box-heading">Email</h3>
                                    <ul class="mb-4">
                                        <li>
                                            Most popular email services (ex. Hotmail®, Gmail®, Yahoo®) do not utilize encrypted email.
                                        </li>

                                        <li>
                                            When we send you an email, or you send us an email, the information that is sent is not encrypted. This means a third party may be able to access the information and read it since it is transmitted over the Internet. In addition, once the email is received
                                            by you, someone may be able to access your email account and read it.
                                        </li>

                                        <li>
                                            Email is a very popular and convenient way for many people to communicate, so in their latest modification to the HIPAA act, the federal government provided guidance on email and HIPAA.
                                        </li>

                                        <li>
                                            The information is available on the U.S. Department of Health and Human Services website - https://www.hhs.gov/hipaa/index.html
                                        </li>

                                        <li>
                                            The guidelines state that if a patient has been made aware of the risks of unencrypted email, and that same patient provides consent to receive health information via email, then a health entity may send that patient personal medical information via unencrypted
                                            email.
                                        </li>
                                    </ul>

                                    <h3 class="check-box-heading">Text</h3>

                                    <ul class="mb-4">
                                        <li>When we send you a text, or you send us a text, the information that is sent is not encrypted. This means a third party may be able to access the information and read it since it is transmitted over the Internet.</li>
                                        <li>We will be using this number strictly to text for scheduling purposes. No health information will be shared via text.</li>

                                    </ul>

                                </div>

                                <div class="row mt-4">

                                    <div class="col-md-6 mb-4">
                                        <label class="fw-bold d-block mb-2">
                                            Email (Mark One)
                                        </label>

                                     <div class="form-check">
                                        <input class="form-check-input" type="radio" id="email_allow" name="email_consent"
                                            value="Allow">

                                        <label class="form-check-label" for="email_allow">
                                            Allow unencrypted email
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" id="email_not_allow" name="email_consent"
                                            value="Do Not Allow">

                                        <label class="form-check-label" for="email_not_allow">
                                            Do not allow unencrypted email
                                        </label>
                                    </div>
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label class="fw-bold d-block mb-2">
                                            Text (Mark One)
                                        </label>

                                       <div class="form-check">
                                        <input class="form-check-input"
                                            type="radio"
                                            id="text_allow"
                                            name="text_consent"
                                            value="Allow">

                                        <label class="form-check-label" for="text_allow">
                                            Allow unencrypted text
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input"
                                            type="radio"
                                            id="text_not_allow"
                                            name="text_consent"
                                            value="Do Not Allow">

                                        <label class="form-check-label" for="text_not_allow">
                                            Do not allow unencrypted text
                                        </label>
                                    </div>
                                    </div>

                                </div>

                                <div class="row">

                                    <div class="col-md-6 mb-4">
                                        <label>Email Address</label>
                                        <input type="email" class="form-control" name="hipaa_email">
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label>Mobile Phone</label>
                                        <input type="text" class="form-control" name="hipaa_mobile">
                                    </div>

                                </div>

                                <p class="mt-3">
                                    I understand the risks of unencrypted email and text and do hereby give permission to Xcel Physical Therapy & Wellness Center, PC to send me personal health information via unencrypted email and/or text as indicated above.
                                </p>

                                <div class="row mt-4">

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">
                                            Patient Name (Please Print)
                                        </label>
                                        <input type="text" class="form-control" name="hipaa_patient_name">
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">
                                            Patient Signature (or authorized agent)
                                        </label>
                                        <input type="text" class="form-control" name="hipaa_patient_signature">
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">
                                            Date
                                        </label>
                                        <input type="date" class="form-control" name="hipaa_signature_date">
                                    </div>

                                </div>


                            </div>

                            <div class="mt-4 d-flex align-items-center">
                                <button type="button" class="btn-default prev-btn">Previous</button>

                                <button type="button" class="btn-default next-btn ms-auto">Next</button>
                            </div>

                        </div>



                        <!-- STEP 4 -->
                        <div class="form-step" id="patient-consent">

                            <!-- STEP 4 - PART 1 -->
                            <div>

                                <h2 class="text-anime-style-2" data-cursor="-opaque">
                                    <span>Patient Consent and Payment </span> Agreement for Services Rendered
                                </h2>
                                <div class="service-single-content">
                                    <div class="service-entry">
                                        <p class="" data-wow-delay="0.2s">
                                            This is a contract entered into on the date indicated below between Xcel Physical Therapy & Wellness Center, PC ("Provider") and the undersigned Patient.
                                        </p>

                                        <div class="row">

                                            <div class="col-md-6 mb-4">
                                                <label>Agreement Date</label>
                                                <input type="date" class="form-control" name="agreement_date">
                                            </div>

                                            <div class="col-md-6 mb-4">
                                                <label>Patient Full Name</label>
                                                <input type="text" class="form-control" name="agreement_patient_name" placeholder="Enter Full Name">
                                            </div>

                                        </div>

                                        <h3 class="">A. Patient / Provider Relationship</h3>
                                        <p>
                                            Patient understands that it is Patient’s full responsibility to have obtained any and all
                                            necessary referrals and authorizations required prior to treatment by XPT&WC. If Patient’s insurance company requires a
                                            referral and Patient does not have one, then Patient understands and acknowledges that Patient will be responsible for the
                                            entire bill for rendered services. As such, Patient represents that the Patient has presented a physician’s order, prescription,
                                            and/or a written referral, if applicable, to engage Provider to perform physical therapy services, including but not limited to: an
                                            Initial Evaluation of the Patient’s injuries and therapeutic modalities including but not limited to joint manipulation, guided
                                            therapeutic exercises, guided functional exercises, neuromuscular re-education, therapeutic activities, gait training, A therapy,
                                            ice, heat, electrical stimulation, ultrasound, biofeedback and/or taping. Additionally, re-evaluations may be performed to assess
                                            the Patient’s progress working towards desired outcomes due to a change in medical status. Patient acknowledges that No
                                            promises or guarantees have been made as to the results or outcomes of these treatments or modalities. XPT&WC hereby agrees
                                            to provide the Patient with such services in exchange for full payment of all financial consideration as described herein.
                                        </p>


                                        <h3 class="">B. Benefit Coverage</h3>

                                        <p>
                                            . A quote of benefits from your insurance carrier is NOT a guarantee of coverage. Therefore, XPT&WC is NOT
                                            responsible for inaccurate information provided by, to, or through your insurance company. WE HIGHLY RECOMMEND CALLING
                                            YOUR INSURANCE COMPANY AND VERIFYING YOUR COVERAGE, as it is solely your responsibility to call your carrier to
                                            determine and confirm your coverage (“Benefits”) and confirm that XPT&WC is a participating provider under Patient’s
                                            Coverage
                                        </p>

                                        <p>For clarification, your insurance plan (“Coverage”) is a contract between you and your carrier, not XPT&WC. Therefore, Patient
                                            understands that per Patient’s insurance policy and the terms of this Agreement that Patient’s Coverage may not cover 100% of
                                            Patient’s bills for services provided, and as such, Patient acknowledges that Patient is financially responsible for any and all
                                            charges not covered by Patient’s insurance, including any charges resulting from a misquote of Benefits or misunderstanding of
                                            Coverage
                                        </p>

                                        <p>If Patient fails to provide all necessary and current insurance information, Patient understands that Patient’s insurance
                                            company(ies) may deny payment of claims relating to services rendered to Patient by XPT&WC. As such, Patient fully
                                            understands and accepts that if such denial occurs, Patient will still be fully responsible for any and all outstanding balances
                                            with XPT&WC.</p>

                                        <p>If the Patient is a minor, the parent/guardian hereby accepts all financial responsibility for all charges and/or fees not covered
                                            by insurance as previously stated.</p>

                                        <p> Based on the information provided to us from your carrier, the estimated cost per treatment includes, but is not limited to co-
                                            pays and coinsurance, cost of services rendered, supplies and equipment, and are due, in full at time of service as shown and
                                            initialed by responsible party: </p>

                                        <div class="row mt-4">

                                            <div class="col-md-6 mb-4">
                                                <label>Estimated Cost - First Visit</label>
                                                <input type="text" class="form-control" name="estimated_first_visit_cost" placeholder="$">
                                            </div>

                                            <div class="col-md-6 mb-4">
                                                <label>Estimated Cost - Each Subsequent Visit</label>
                                                <input type="text" class="form-control" name="estimated_subsequent_visit_cost" placeholder="$">
                                            </div>
                                            <div class="col-md-4 mb-4">
                                                <label>Patient Initials</label>
                                                <input type="text" class="form-control" name="benefit_coverage_initials" placeholder="Initials">
                                            </div>

                                        </div>


                                    </div>
                                </div>

                            </div>

                            <!-- STEP 4 - PART 2 -->
                            <div class="service-single-content">
                                <div class="service-entry">
                                    <h3 class="mb-3">BY INITIALING THIS SECTION, YOU ACKNOWLEDGE THIS INFORMATION IS AN ESTIMATE OF BENEFITS AND NOT A
                                        GUARANTEE OF PAYMENT. YOU ARE RESPONSIBLE FOR ALL TREATMENT RELATED FEES BASED ON YOUR CONTRACTUAL
                                        AGREEMENT WITH YOUR INSURANCE COMPANY EVEN IF THE EVENT YOUR BENEFITS WERE MISQUOTED TO US.</h3>

                                    <h3 class="">C. Payment for Services</h3>

                                    <p>
                                        . Patient shall be fully responsible for all payments of services, including but not limited to deductible,
                                        co-insurance, co-payments, equipment, supplies, and charges not paid for, whether in part or as a whole, by insurance per
                                        Patient’s insurance benefits. Patient’s total unpaid balance for all services, deductible, co-insurance, co- pay amounts, and any
                                        unpaid equipment and supply charges (not paid at the time of issue) are subject to XPT&WC’s collection policy. </p>

                                    <p>
                                        XPT&WC’s Collection policy is: All insurance claims responsible must be paid in full within Sixty (60) days following the date
                                        your insurance company receives a clean claim. Upon claim processing and starting the 61st day from the first statement date,
                                        should the Patient or legally designated representative fail to pay XPT&WC the full amount due per XPT&WC’s policy, a late fee
                                        equal to ten percent (10%) of the amount due shall be added to the claim balance. Additionally, starting on the 61 st day the claim
                                        is outstanding until the debt is fully settled, interest shall accrue on all past-due amounts at ten percent (10%) per annum
                                        (compounded monthly). In the event of an over-payment, XPT&WC shall have thirty (30) days following the posting of the
                                        applicable processed claim to refund the over-payment</p>



                                    <h3 class="">D. Credit Card Authorization</h3>

                                    <p>
                                        In the event the open claim balance has not been satisfied on the sixty first (61st) day from
                                        submission to the insurance company, or in the event any check used for payment by Patient is returned or declined due to
                                        insufficient funds, XPT&WC is hereby authorized to charge my credit card on file in an amount equal to the full open claim
                                        balance. All approved written payment plans are null and void if your Credit Card payment is not approved and payment cannot
                                        be collected within twenty-four (24) hours via valid Credit Card _________ (Initial) </p>


                                    <p><strong>Deductibles, co-pays, co-insurance, equipment, and supplies ARE DUE IN FULL AT THE TIME OF SERVICE.</strong> As a courtesy to
                                        you, we can automatically charge your card the estimated patient responsibility for each visit based on the estimated benefits
                                        quoted by your insurance company. Please acknowledge by initialing that you request XPT&WC to automatically charge your
                                        credit card on file for each date of service. _________ (Initial)</p>

                                    <p>Once your claims have been processed, we can determine your exact responsibility. Necessary adjustments to the amount due
                                        will then be made. If an overpayment has been made, you will be promptly refunded. Additionally, we will use your credit card to
                                        process any cancellation or no-show fees. If you prefer to provide alternate payment or slide your credit card at every
                                        appointment, we will then only use your credit card on file to satisfy any remaining fees due after claims processing, at the end
                                        of your treatment or on the 61st day from submission to the insurance company, whichever is sooner. All approved written
                                        payment plans are void if your Credit Card payment is not approved and payment cannot be collected within twenty-four (24)
                                        hours via valid Credit Card. In the event there is no credit card on file, Patient acknowledges they may be discharged from care of
                                        the provider until such time as Patient’s account is brought current</p>

                                    <h3 class="">E. Patient Discharge/Collections Fees</h3>

                                    <p>
                                        In the event Patient fails to pay for services rendered, Patient understands that Patient
                                        may be discharged from the services of Provider until such time as Patient’s account is paid in full. Patient understands and
                                        agrees: Failure to maintain a current account may result in suspension or discharge from care. Provider will make reasonable
                                        efforts to notify Patient prior to discharge, consistent with clinical judgment and applicable standards. Patient may resume care
                                        once account is brought current, subject to Provider availability. Patient accepts responsibility for any consequences resulting
                                        from interruption of care due to non-payment.</p>
                                    <p>
                                        Additionally, Patient understands that Patient may be referred to a collection agency for non-payment of fees due for services
                                        rendered by Provider. Patient understands and agrees that Patient will be responsible for all collection, agency, and/or attorneys’
                                        fees, as well as all costs associated with the collection process (including but not limited to Court costs), and that these fees and
                                        costs will be added to Patient’s account balance. Moreover, Patient understands and expressly agrees that Patient’s Personal
                                        Health Information (“PHI”), as regulated by HIPAA, may be revealed in an effort to collect all past due outstanding balances.</p>

                                    <h3 class="">F. Returned Check Fee</h3>

                                    <p>
                                        Patient understands that in the event a check used for payment is returned due to insufficient funds,
                                        Patient agrees to provide, within twenty-four (24) hours of notice, cash, money order, or certified check for the full amount of the
                                        payment owed, in addition to a $50.00 returned check charge. If Patient makes no secondary payment per the terms herein, then
                                        Patient hereby authorizes Provider to charge Patient’s Credit Card the outstanding amount per the terms of Section “E,” hereto</p>

                                    <h3 class="">G. Assignment of Benefits</h3>

                                    <p> Patient hereby authorizes assignment and/or payment of all Benefits, which are payable to Patient
                                        under the terms of Patient’s Coverage, to be assigned and/or paid directly to XPT&WC for services rendered, as provided by
                                        California State and/or federal prompt pay rules, regulations, and statutes. Patient further consents to the use and disclosure of
                                        PHI or any other relevant personal information for the purposes of treatment, payment, and general operations, including but
                                        not limited to the processing of all insurance claims. XPT&WC courtesy billing service is limited to billing primary and secondary
                                        insurance carriers; all other insurance claims are the patient’s responsibility to file. I understand I am responsible for any costs
                                        incurred by XPT&WC to adjudicate my claims. Lastly, I understand that I, my heirs and/or assignees are fully responsible for any
                                        outstanding charges, including charges for equipment and supplies not paid by my insurance.</p>


                                    <p> Patient understands that should Patient’s insurance company send payment directly to Patient, Patient will either immediately
                                        forward the actual checks, endorsed to XPT&WCP.C., or provide XPT&WC the exact amount of the insurance payment by check or
                                        cash within seven (7) days of Patient having received such insurance payment, which hereby belongs to XPT&WC</p>

                                    <p> Patient agrees that in the event Patient fails to satisfy claim balance(s) upon cashing any applicable insurance checks, the claim
                                        balance(s) can be paid by credit card, subject to the terms of Section E, hereto. Patient hereby authorizes XPT&WC to charge the
                                        credit card on file in the amount necessary to satisfy the entire unpaid claims balances including a three percent (3%) pass-
                                        through credit card service fee.
                                        __________ (Initial)</p>

                                    <P><strong>Note: Cashing check(s) with the intention of defrauding XPT&WC may be considered a crime.</strong></P>

                                    <h3 class="">H . Missed Appointment Fee</h3>

                                    <p> I understand that I will be assessed a $50 fee if I miss a scheduled appointment without having
                                        provided a twenty-four (24) hour advance notice of cancellation. We understand that from time to time there may be
                                        circumstances that require you to cancel with less than 24 hours’ notice. We will determine the fee assessment on a case-by-case
                                        basis. Because we do not overbook, giving us as much notice as possible allows us to try to fill your appointment, thereby simply
                                        allowing us to waive your fee. “No-Showing” will ALWAYS result in a missed appointment fee assessment. _________ (Initia)</p>

                                    <h3 class="">I . Out-of-Network Responsibilities</h3>
                                    <p>XPT&WC agrees to accept the amount paid for claim reimbursement when the insurance
                                        payer considers XPT&WC an “Out of Network Provider,” so long as the amount paid is an accurate payment for the services
                                        rendered. Further, the Patient’s Out-of-Pocket financial responsibility to XPT&WC will be limited to the amount equal to the
                                        Patient’s financial responsibility for In-Network providers.</p>

                                    <h3 class="">J .</h3>
                                    <p> This contract shall be governed by the laws of the County of Ventura in the State of California and all applicable federal la ws. In
                                        witness of their agreement to the terms above, the parties or their authorized agents hereby affix their signatures:</p>


                                </div>
                            </div>



                            <!-- STEP 4 - PART 4 -->
                            <div class="service-single-content">
                                <div class="service-entry">
                                    <div class="row mt-4">

                                        <div class="col-md-6 mb-4">
                                            <label>Patient Printed Name</label>
                                            <input type="text" class="form-control" name="patient_printed_name" placeholder="Patient Printed Name">
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label>Agreement Date</label>
                                            <input type="date" class="form-control" name="patient_agreement_date">
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label>Signature of Patient or Authorized Agent</label>
                                            <input type="file" class="form-control" name="patient_signature" accept="image/*,.png,.jpg,.jpeg,.pdf">
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label>Signature of Provider or Authorized Representative</label>
                                            <input type="file" class="form-control" name="authorized_signature" accept="image/*,.png,.jpg,.jpeg,.pdf">
                                        </div>

                                    </div>

                                    <hr>

                                    <h3 class="">Credit Card Authorization Form for Services Rendered at Xcel Physical Therapy & Wellness Center, P.C.</h3>

                                    <p class="" data-wow-delay="0.2s">
                                        (Debit cards may be used if they have a major credit card logo.)
                                    </p>

                                    <div class="row">

                                        <div class="col-md-12 mb-4">
                                            <h4>Card Type</h4>

                                            <div class="d-flex flex-wrap gap-4">

                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="card_type[]" value="Visa" id="visa">

                                                    <label class="form-check-label" for="visa">
                                                        Visa
                                                    </label>
                                                </div>

                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="card_type[]" value="MasterCard" id="mastercard">

                                                    <label class="form-check-label" for="mastercard">
                                                        MasterCard
                                                    </label>
                                                </div>

                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="card_type[]" value="Discover" id="discover">

                                                    <label class="form-check-label" for="discover">
                                                        Discover
                                                    </label>
                                                </div>

                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="card_type[]" value="American Express" id="amex">

                                                    <label class="form-check-label" for="amex">
                                                        American Express
                                                    </label>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label>Patient Name</label>
                                            <input type="text" class="form-control" name="cc_patient_name" placeholder="Patient Name">
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label>Name on Card</label>
                                            <input type="text" class="form-control" name="card_holder_name" placeholder="Name on Card">
                                        </div>

                                        <div class="col-md-8 mb-4">
                                            <label>Card Number</label>
                                            <input type="text" class="form-control" name="card_number" placeholder="Card Number">
                                        </div>

                                        <div class="col-md-2 mb-4">
                                            <label>Expiration</label>
                                            <input type="text" class="form-control" name="card_expiry" placeholder="MM/YY">
                                        </div>

                                        <div class="col-md-2 mb-4">
                                            <label>CVV</label>
                                            <input type="text" class="form-control" name="card_cvv" placeholder="CVV">
                                        </div>

                                        <div class="col-md-12 mb-4">
                                            <label>Billing Address</label>
                                            <input type="text" class="form-control" name="billing_address" placeholder="Billing Address">
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <input type="text" class="form-control" name="billing_city" placeholder="City">
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <input type="text" class="form-control" name="billing_state" placeholder="State">
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <input type="text" class="form-control" name="billing_zip" placeholder="ZIP Code">
                                        </div>

                                        <div class="col-md-12 mb-4">
                                            <label>Email For Receipt</label>
                                            <input type="email" class="form-control" name="receipt_email" placeholder="Email Address">
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label>Cardholder Signature Upload</label>
                                            <input type="file" class="form-control" name="cardholder_signature" accept="image/*,.png,.jpg,.jpeg,.pdf">
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label>Signature Date</label>
                                            <input type="date" class="form-control" name="cardholder_signature_date">
                                        </div>

                                    </div>

                                    <div class="hero-content-body career-btn  mt-4">
                                        <button type="submit" class="btn-default">
                                            Submit Patient Consent Form
                                        </button>
                                    </div>

                                </div>
                            </div>

                        </div>

                    </form>

                </div>

            </div>
        </div>
    </div>
</div>
<!-- Contact Form End -->

@endsection

@push('scripts')
@endpush