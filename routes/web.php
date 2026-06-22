<?php

use Illuminate\Support\Facades\Route;

Route::prefix('/')->name('frontend.')->namespace('App\Http\Controllers\Frontend')->group(function () {

    // frontend routes
    Route::get('/', 'HomeController@index')->name('index');
    Route::get('/about', 'HomeController@about')->name('about');
    Route::get('/service-details', 'HomeController@serviceDetails')->name('service.details');
    Route::get('/balance-fall-prevention', 'HomeController@balanceFallPrevention')->name('balance.fall.prevention');
    Route::get('/career-opportunities', 'HomeController@careerOpportunities')->name('career.opportunities');
    Route::get('/concussion-rehabilitation', 'HomeController@concussionRehabilitation')->name('concussion.rehabilitation');
    Route::get('/contact', 'HomeController@contact')->name('contact');
    Route::get('/insurance-medicare', 'HomeController@insuranceMedicare')->name('insurance.medicare');
    Route::get('/new-patients', 'HomeController@newPatients')->name('new.patients');
    Route::get('/news', 'HomeController@news')->name('news');
    Route::get('/orthopedic-injuries', 'HomeController@orthopedicInjuries')->name('orthopedic.injuries');
    Route::get('/patient-resource', 'HomeController@patientResource')->name('patient.resource');
    Route::get('/pelvic-floor', 'HomeController@pelvicFloor')->name('pelvic.floor');
    Route::get('/physical-therapy', 'HomeController@physicalTherapy')->name('physical.therapy');
    Route::get('/physician-referral-form', 'HomeController@physicianReferralForm')
    ->name('physician.referral.form');
    Route::get('/physician-resources', 'HomeController@physicianResources')
    ->name('physician.resources');
    Route::get('/post-surgical-rehab', 'HomeController@postSurgicalRehab')
    ->name('post.surgical.rehab');
    Route::get('/prevention-wellness', 'HomeController@preventionWellness')
    ->name('prevention.wellness');
    Route::get('/testimonials', 'HomeController@testimonials')->name('testimonials');
    Route::get('/vestibular-therapy', 'HomeController@vestibularTherapy')->name('vestibular.therapy');
    Route::get('/what-to-expect', 'HomeController@whatToExpect')->name('what.to.expect');
    Route::get('/women-health', 'HomeController@womenHealth')->name('women.health');


  
});

require __DIR__ . '/admin.php';