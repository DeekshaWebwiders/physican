<?php

namespace App\Services\Admin;

use App\Repositories\Eloquent\NewsRepository;
use App\Traits\MediaUploadTrait;
use Illuminate\Support\Facades\Log;

class NewsService
{
    use MediaUploadTrait;

    protected $newsRepository;

    public function __construct(
        NewsRepository $newsRepository
    ) {
        $this->newsRepository = $newsRepository;
    }

    /**
     * Update News
     */
    public function update($request)
    {
        try {

            $news = $this->newsRepository->getNews();

            $data = [

                'title' => $request->title,

                'description' => $request->description,

                'doctor_name' => $request->doctor_name,

                'doctor_designation' => $request->doctor_designation,

                'doctor_email' => $request->doctor_email,

                'status' => $request->status ?? 1

            ];

            /*
            |-----------------------------------
            | Upload Doctor Image
            |-----------------------------------
            */
            if ($request->hasFile('doctor_image')) {

                if (!empty($news?->doctor_image)) {

                    $this->deleteMedia(
                        $news->doctor_image
                    );
                }

                $data['doctor_image'] = $this->uploadMedia(
                    $request->file('doctor_image'),
                    'news'
                );
            }

            /*
            |-----------------------------------
            | Create Or Update
            |-----------------------------------
            */
            if ($news) {

                $this->newsRepository->updateNews(
                    $news->id,
                    $data
                );

            } else {

                $this->newsRepository->createNews($data);
            }

            return success_response(

                [
                    'redirect' => route('admin.news.index')
                ],

                'News updated successfully.'
            );

        } catch (\Exception $e) {

            Log::error(
                'NewsService Update Error : ' .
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