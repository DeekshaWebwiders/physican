<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HomeCmsRequest;
use App\Repositories\Eloquent\HomepageContentRepository;
use App\Services\Admin\HomeCmsService;
use Exception;
use Illuminate\Support\Facades\Log;

class HomeCmsController extends Controller
{
    protected $homepageContentRepository;
    protected $homeCmsService;

    public function __construct(
        HomepageContentRepository $homepageContentRepository,
        HomeCmsService $homeCmsService
    ) {
        $this->homepageContentRepository = $homepageContentRepository;
        $this->homeCmsService = $homeCmsService;
    }

    public function index()
    {
        try {

            $homeContent = $this->homepageContentRepository->getFirst();

            return view(
                'admin.content-management.index',
                compact('homeContent')
            );

        } catch (Exception $e) {

            Log::error(
                __CLASS__ . "::" .
                __FUNCTION__ . " " .
                $e->getMessage()
            );

            return back();
        }
    }

    public function update(HomeCmsRequest $request)
    {
        try {

            return $this->homeCmsService->update($request);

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