<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Log;
use App\Repositories\Eloquent\HomepageContentRepository;
use App\Repositories\Eloquent\TeamRepository;

class HomeController extends Controller
{

    protected $homepageContentRepository;
    protected $teamRepository;


    public function __construct(HomepageContentRepository $homepageContentRepository,TeamRepository $teamRepository)
    {
        $this->homepageContentRepository = $homepageContentRepository;
        $this->teamRepository = $teamRepository;

    }
   
    /**
     * This function displays the user index page.
    */
    public function index(Request $request)
    {
        try {
            $homepageContent = $this->homepageContentRepository->getFirst();
            $teams = $this->teamRepository->getAll();
            return view('frontend.index',compact(['homepageContent','teams']));
        } catch (Exception $e) {
            Log::error(__CLASS__ . ":" . __FUNCTION__ . " : " . $e->getLine() . " " . $e->getMessage());
            return redirect()->route('frontend.index')->withErrors(['error' => __('message.statusZero')]);
        }
    }

    /**
     * This function displays the about page.
    */
    public function about(Request $request)
    {
        try {

            $homepageContent = $this->homepageContentRepository->getFirst();
            $teams = $this->teamRepository->getAll();
            return view('frontend.about',compact(['homepageContent','teams']));

        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" .
                __FUNCTION__ . " : " .
                $e->getLine() . " " .
                $e->getMessage()
            );

            return redirect()
                ->route('frontend.about')
                ->withErrors([
                    'error' => __('message.statusZero')
                ]);
        }
    }

    /**
     * This function displays the service details page.
    */
    public function serviceDetails(Request $request)
    {
        try {

            return view('frontend.service-details');

        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" .
                __FUNCTION__ . " : " .
                $e->getLine() . " " .
                $e->getMessage()
            );

            return redirect()
                ->route('frontend.service.details')
                ->withErrors([
                    'error' => __('message.statusZero')
                ]);
        }
    }

    /**
     * This function displays the balance & fall prevention page.
     */
    public function balanceFallPrevention(Request $request)
    {
        try {

            return view('frontend.balance-fall-prevention');

        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" .
                __FUNCTION__ . " : " .
                $e->getLine() . " " .
                $e->getMessage()
            );

            return redirect()
                ->route('frontend.balance.fall.prevention')
                ->withErrors([
                    'error' => __('message.statusZero')
                ]);
        }
    }

    /**
     * This function displays the career opportunities page.
     */
    public function careerOpportunities(Request $request)
    {
        try {

            return view('frontend.career-opportunities');

        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" .
                __FUNCTION__ . " : " .
                $e->getLine() . " " .
                $e->getMessage()
            );

            return redirect()
                ->route('frontend.career.opportunities')
                ->withErrors([
                    'error' => __('message.statusZero')
                ]);
        }
    }

    /**
     * This function displays the concussion rehabilitation page.
     */
    public function concussionRehabilitation(Request $request)
    {
        try {

            return view('frontend.concussion-rehabilitation');

        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" .
                __FUNCTION__ . " : " .
                $e->getLine() . " " .
                $e->getMessage()
            );

            return redirect()
                ->route('frontend.concussion.rehabilitation')
                ->withErrors([
                    'error' => __('message.statusZero')
                ]);
        }
    }

    /**
     * This function displays the contact page.
     */
    public function contact(Request $request)
    {
        try {

            return view('frontend.contact');

        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" .
                __FUNCTION__ . " : " .
                $e->getLine() . " " .
                $e->getMessage()
            );

            return redirect()
                ->route('frontend.contact')
                ->withErrors([
                    'error' => __('message.statusZero')
                ]);
        }
    }

    /**
     * This function displays the insurance & medicare page.
     */
    public function insuranceMedicare(Request $request)
    {
        try {

            return view('frontend.insurance-medicare');

        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" .
                __FUNCTION__ . " : " .
                $e->getLine() . " " .
                $e->getMessage()
            );

            return redirect()
                ->route('frontend.insurance.medicare')
                ->withErrors([
                    'error' => __('message.statusZero')
                ]);
        }
    }

    /**
     * This function displays the new patients page.
     */
    public function newPatients(Request $request)
    {
        try {

            return view('frontend.new-patients');

        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" .
                __FUNCTION__ . " : " .
                $e->getLine() . " " .
                $e->getMessage()
            );

            return redirect()
                ->route('frontend.new.patients')
                ->withErrors([
                    'error' => __('message.statusZero')
                ]);
        }
    }

    /**
     * This function displays the news page.
     */
    public function news(Request $request)
    {
        try {

            return view('frontend.news');

        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" .
                __FUNCTION__ . " : " .
                $e->getLine() . " " .
                $e->getMessage()
            );

            return redirect()
                ->route('frontend.news')
                ->withErrors([
                    'error' => __('message.statusZero')
                ]);
        }
    }

    /**
     * This function displays the orthopedic injuries page.
     */
    public function orthopedicInjuries(Request $request)
    {
        try {

            return view('frontend.orthopedic-injuries');

        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" .
                __FUNCTION__ . " : " .
                $e->getLine() . " " .
                $e->getMessage()
            );

            return redirect()
                ->route('frontend.orthopedic.injuries')
                ->withErrors([
                    'error' => __('message.statusZero')
                ]);
        }
    }

    /**
     * This function displays the patient resource page.
     */
    public function patientResource(Request $request)
    {
        try {

            return view('frontend.patient-resource');

        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" .
                __FUNCTION__ . " : " .
                $e->getLine() . " " .
                $e->getMessage()
            );

            return redirect()
                ->route('frontend.patient.resource')
                ->withErrors([
                    'error' => __('message.statusZero')
                ]);
        }
    }

    /**
     * This function displays the pelvic floor page.
     */
    public function pelvicFloor(Request $request)
    {
        try {

            return view('frontend.pelvic-floor');

        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" .
                __FUNCTION__ . " : " .
                $e->getLine() . " " .
                $e->getMessage()
            );

            return redirect()
                ->route('frontend.pelvic.floor')
                ->withErrors([
                    'error' => __('message.statusZero')
                ]);
        }
    }

    /**
     * This function displays the physical therapy page.
     */
    public function physicalTherapy(Request $request)
    {
        try {

            return view('frontend.physical-therapy');

        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" .
                __FUNCTION__ . " : " .
                $e->getLine() . " " .
                $e->getMessage()
            );

            return redirect()
                ->route('frontend.physical.therapy')
                ->withErrors([
                    'error' => __('message.statusZero')
                ]);
        }
    }


    /**
     * Show Physician Referral Form page
    */
    public function physicianReferralForm(Request $request)
    {
        try {

            return view('frontend.physician-referral-form');

        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" .
                __FUNCTION__ . " : " .
                $e->getLine() . " " .
                $e->getMessage()
            );

            return redirect()
                ->route('frontend.physician.referral.form')
                ->withErrors([
                    'error' => __('message.statusZero')
                ]);
        }
    }

    /**
     * Physician Resources page
     */
    public function physicianResources(Request $request)
    {
        try {
            return view('frontend.physician-resources');
        } catch (Exception $e) {
            Log::error(__CLASS__ . ":" . __FUNCTION__ . " : " . $e->getLine() . " " . $e->getMessage());

            return redirect()
                ->route('frontend.index')
                ->withErrors(['error' => __('message.statusZero')]);
        }
    }

    /**
     * Post Surgical Rehab page
     */
    public function postSurgicalRehab(Request $request)
    {
        try {
            return view('frontend.post-surgical-rehab');
        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" . __FUNCTION__ . " : " .
                $e->getLine() . " " . $e->getMessage()
            );

            return redirect()
                ->route('frontend.index')
                ->withErrors(['error' => __('message.statusZero')]);
        }
    }

    /**
     * Prevention & Wellness page
     */
    public function preventionWellness(Request $request)
    {
        try {
            return view('frontend.prevention-wellness');
        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" . __FUNCTION__ . " : " .
                $e->getLine() . " " . $e->getMessage()
            );

            return redirect()
                ->route('frontend.index')
                ->withErrors(['error' => __('message.statusZero')]);
        }
    }

    /**
     * This function displays the testimonials page.
     */
    public function testimonials(Request $request)
    {
        try {
            return view('frontend.testimonial');
        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" . __FUNCTION__ . " : " .
                $e->getLine() . " " . $e->getMessage()
            );

            return redirect()
                ->route('frontend.index')
                ->withErrors([
                    'error' => __('message.statusZero')
                ]);
        }
    }

    /**
     * Vestibular Therapy page
     */
    public function vestibularTherapy(Request $request)
    {
        try {
            return view('frontend.vestibular-therapy');
        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" . __FUNCTION__ . " : " .
                $e->getLine() . " " . $e->getMessage()
            );

            return redirect()
                ->route('frontend.index')
                ->withErrors([
                    'error' => __('message.statusZero')
                ]);
        }
    }


    /**
     * What to Expect page
     */
    public function whatToExpect(Request $request)
    {
        try {
            return view('frontend.what-to-expect');
        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" . __FUNCTION__ . " : " .
                $e->getLine() . " " . $e->getMessage()
            );

            return redirect()
                ->route('frontend.index')
                ->withErrors([
                    'error' => __('message.statusZero')
                ]);
        }
    }

    /**
     * Women's Health page
    */
    public function womenHealth(Request $request)
    {
        try {
            return view('frontend.women-health');
        } catch (Exception $e) {

            Log::error(
                __CLASS__ . ":" . __FUNCTION__ . " : " .
                $e->getLine() . " " . $e->getMessage()
            );

            return redirect()
                ->route('frontend.index')
                ->withErrors([
                    'error' => __('message.statusZero')
                ]);
        }
    }
                

}

