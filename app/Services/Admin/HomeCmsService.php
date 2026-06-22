<?php

namespace App\Services\Admin;

use App\Repositories\Eloquent\HomepageContentRepository;
use App\Traits\MediaUploadTrait;
use Illuminate\Support\Facades\Log;

class HomeCmsService
{
    use MediaUploadTrait;

    protected $homepageContentRepository;

    public function __construct(
        HomepageContentRepository $homepageContentRepository
    ) {
        $this->homepageContentRepository = $homepageContentRepository;
    }

    public function update($request)
    {
        try {

            $content = $this->homepageContentRepository->getFirst();

            $data = [

                // BANNER
                'banner_title'       => $request->banner_title,
                'banner_description' => $request->banner_description,

                // ABOUT
                'about_subtitle'         => $request->about_subtitle,
                'about_title'            => $request->about_title,
                'about_description'      => $request->about_description,
                'about_experience_years' => $request->about_experience_years,
                'about_contact_number'   => $request->about_contact_number,

                // WHY CHOOSE
                'why_choose_subtitle'    => $request->why_choose_subtitle,
                'why_choose_title'       => $request->why_choose_title,
                'why_choose_description' => $request->why_choose_description,

                'why_choose_point_one'   => $request->why_choose_point_one,
                'why_choose_point_two'   => $request->why_choose_point_two,
                'why_choose_point_three' => $request->why_choose_point_three,
            ];

            /*
            |---------------------------
            | Banner Image
            |---------------------------
            */
            if ($request->hasFile('banner_image')) {

                if (!empty($content?->banner_image)) {
                    $this->deleteMedia($content->banner_image);
                }

                $data['banner_image'] = $this->uploadMedia(
                    $request->file('banner_image'),
                    'homepage'
                );
            }

            /*
            |---------------------------
            | About Image
            |---------------------------
            */
            if ($request->hasFile('about_image')) {

                if (!empty($content?->about_image)) {
                    $this->deleteMedia($content->about_image);
                }

                $data['about_image'] = $this->uploadMedia(
                    $request->file('about_image'),
                    'homepage'
                );
            }

            /*
            |---------------------------
            | Why Choose Images
            |---------------------------
            */
            if ($request->hasFile('why_choose_image_one')) {

                if (!empty($content?->why_choose_image_one)) {
                    $this->deleteMedia($content->why_choose_image_one);
                }

                $data['why_choose_image_one'] = $this->uploadMedia(
                    $request->file('why_choose_image_one'),
                    'homepage'
                );
            }

            if ($request->hasFile('why_choose_image_two')) {

                if (!empty($content?->why_choose_image_two)) {
                    $this->deleteMedia($content->why_choose_image_two);
                }

                $data['why_choose_image_two'] = $this->uploadMedia(
                    $request->file('why_choose_image_two'),
                    'homepage'
                );
            }

            /*
            |---------------------------
            | Save
            |---------------------------
            */
            if (!$content) {
                $this->homepageContentRepository->create($data);
            } else {
                $this->homepageContentRepository->updateContent(
                    $content->id,
                    $data
                );
            }

            return success_response(null, 'Homepage content updated successfully.');

        } catch (\Exception $e) {

            Log::error('HomeCmsService Update Error : ' . $e->getMessage());

            return error_response(
                __('message.some_thing_went_wrong'),
                null,
                500
            );
        }
    }
}