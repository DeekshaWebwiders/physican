<?php

namespace App\Services\Admin;

use App\Repositories\Eloquent\ContactUsRepository;
use Illuminate\Support\Facades\Log;

class ContactUsService
{
    protected $contactUsRepository;

    public function __construct(
        ContactUsRepository $contactUsRepository
    ) {
        $this->contactUsRepository = $contactUsRepository;
    }

    /**
     * Delete Contact
     */
    public function delete($id)
    {
        try {

            $this->contactUsRepository
                ->deleteContact($id);

            return success_response(
                null,
                'Contact deleted successfully.'
            );

        } catch (\Exception $e) {

            Log::error(
                'Contact Delete Error : ' .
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