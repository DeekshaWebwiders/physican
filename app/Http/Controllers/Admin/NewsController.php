<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateNewsRequest;
use App\Repositories\Eloquent\NewsRepository;
use App\Services\Admin\NewsService;
use Exception;
use Illuminate\Support\Facades\Log;

class NewsController extends Controller
{
    protected $newsRepository;

    protected $newsService;

    public function __construct(
        NewsRepository $newsRepository,
        NewsService $newsService
    ) {
        $this->newsRepository = $newsRepository;

        $this->newsService = $newsService;
    }

    /**
     * News Page
     */
    public function index()
    {
        try {

            $news = $this->newsRepository->getNews();

            return view(
                'admin.news.index',
                compact('news')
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

    /**
     * Update News
     */
    public function update(UpdateNewsRequest $request)
    {
        try {

            return $this->newsService->update($request);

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