<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Eloquent\ContactUsRepository;
use App\Services\Admin\ContactUsService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContactUsController extends Controller
{
    protected $contactUsRepository;

    protected $contactUsService;

    public function __construct(
        ContactUsRepository $contactUsRepository,
        ContactUsService $contactUsService
    ) {
        $this->contactUsRepository = $contactUsRepository;

        $this->contactUsService = $contactUsService;
    }

    /**
     * Contact Listing Page
     */
    public function index()
    {
        try {

            return view('admin.contact-us.index');

        } catch (Exception $e) {

            Log::error(
                __CLASS__ . "::" .
                __FUNCTION__ . " " .
                $e->getMessage()
            );

            return back();
        }
    }

    /**
     * Contact Datatable Listing
     */
    public function list(Request $request)
    {
        try {

            return $this->contactUsRepository
                ->getContactList($request);

        } catch (Exception $e) {

            Log::error(
                __CLASS__ . "::" .
                __FUNCTION__ . " " .
                $e->getMessage()
            );

            return error_response(
                __('message.some_thing_went_wrong'),
                null,
                500
            );
        }
    }

    /**
     * Delete Contact
     */
    public function destroy($id)
    {
        try {

            return $this->contactUsService
                ->delete($id);

        } catch (Exception $e) {

            Log::error(
                __CLASS__ . "::" .
                __FUNCTION__ . " " .
                $e->getMessage()
            );

            return error_response(
                __('message.some_thing_went_wrong'),
                null,
                500
            );
        }
    }
}