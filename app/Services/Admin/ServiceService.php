<?php

namespace App\Services\Admin;

use App\Repositories\Eloquent\ServiceRepository;
use App\Traits\MediaUploadTrait;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ServiceService
{
    use MediaUploadTrait;

    protected $serviceRepository;

    public function __construct(ServiceRepository $serviceRepository)
    {
        $this->serviceRepository = $serviceRepository;
    }

    public function store($request)
    {
        try {

            $slug = Str::slug($request->title);

            $baseSlug = $slug;
            $count = 1;

            while ($this->serviceRepository->slugExists($slug)) {
                $slug = $baseSlug . '-' . $count++;
            }

            $service = $this->serviceRepository->create([
                'title' => $request->title,
                'slug' => $slug,
                'description' => $request->description,
                'status' => $request->status ?? 1,
            ]);

            foreach ($request->file('images') as $image) {

                $path = $this->uploadMedia($image, 'service');

                $service->images()->create([
                    'image' => $path
                ]);
            }

            return success_response([
                'redirect' => route('admin.service.index')
            ], 'Service created successfully.');

        } catch (\Exception $e) {

            Log::error('Service Store Error: '.$e->getMessage());

            return error_response(__('message.some_thing_went_wrong'), null, 500);
        }
    }

    public function update($request, $id)
    {
        try {

            $service = $this->serviceRepository->findById($id);

            $data = [
                'title' => $request->title,
                'description' => $request->description,
                'status' => $request->status ?? 1,
            ];

            // slug update if title changed
            if ($service->title != $request->title) {

                $slug = Str::slug($request->title);
                $baseSlug = $slug;
                $count = 1;

                while ($this->serviceRepository->slugExists($slug, $id)) {
                    $slug = $baseSlug . '-' . $count++;
                }

                $data['slug'] = $slug;
            }

            $this->serviceRepository->updateService($id, $data);

            // REMOVE ONLY SELECTED OLD IMAGES
            if ($request->removed_images) {

                $removeIds = explode(',', $request->removed_images);

                $imagesToDelete = $service->images()
                    ->whereIn('id', $removeIds)
                    ->get();

                foreach ($imagesToDelete as $img) {

                    // delete file
                    $this->deleteMedia($img->image);

                    // delete db row
                    $img->delete();
                }
            }



            // ADD NEW IMAGES
            if ($request->hasFile('images')) {

                // current remaining images count
                $currentCount = $service->images()->count();

                foreach ($request->file('images') as $image) {

                    // stop after 2
                    if ($currentCount >= 2) {
                        break;
                    }

                    $path = $this->uploadMedia($image, 'service');

                    $service->images()->create([
                        'image' => $path
                    ]);

                    $currentCount++;
                }
            }

            return success_response([
                'redirect' => route('admin.service.index')
            ], 'Service updated successfully.');

        } catch (\Exception $e) {

            Log::error('Service Update Error: '.$e->getMessage());

            return error_response(__('message.some_thing_went_wrong'), null, 500);
        }
    }

    public function delete($id)
    {
        try {

            $service = $this->serviceRepository->findById($id);

            foreach ($service->images as $img) {
                $this->deleteMedia($img->image);
            }

            $this->serviceRepository->deleteService($id);

            return success_response(null, 'Service deleted successfully.');

        } catch (\Exception $e) {

            Log::error('Service Delete Error: '.$e->getMessage());

            return error_response(__('message.some_thing_went_wrong'), null, 500);
        }
    }
}