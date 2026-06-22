<?php

namespace App\Services\Admin;

use App\Repositories\Eloquent\TeamRepository;
use App\Traits\MediaUploadTrait;
use Illuminate\Support\Facades\Log;

class TeamService
{
    use MediaUploadTrait;

    protected $teamRepository;

    public function __construct(
        TeamRepository $teamRepository
    ) {
        $this->teamRepository = $teamRepository;
    }

    /**
     * Store Team
     */
    public function store($request)
    {
        try {

            $data = [

                'name' => $request->name,

                'email' => $request->email,

                'description' => $request->description,

                'status' => $request->status ?? 1,
            ];

            /*
            |-----------------------------------
            | Upload Image
            |-----------------------------------
            */
            if ($request->hasFile('image')) {

                $data['image'] = $this->uploadMedia(
                    $request->file('image'),
                    'team'
                );
            }

            /*
            |-----------------------------------
            | Create Team
            |-----------------------------------
            */
            $this->teamRepository->create($data);

            return success_response(

                [
                    'redirect' => route('admin.team.index')
                ],

                'Team member added successfully.'
            );

        } catch (\Exception $e) {

            Log::error(
                'TeamService Store Error : ' .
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
     * Update Team
     */
    public function update(
        $request,
        $id
    ) {
        try {

            $team = $this->teamRepository->findById($id);

            $data = [

                'name' => $request->name,

                'email' => $request->email,

                'description' => $request->description,

                'status' => $request->status ?? 1,
            ];

            /*
            |-----------------------------------
            | Update Image
            |-----------------------------------
            */
            if ($request->hasFile('image')) {

                if (!empty($team?->image)) {

                    $this->deleteMedia($team->image);
                }

                $data['image'] = $this->uploadMedia(
                    $request->file('image'),
                    'team'
                );
            }

            /*
            |-----------------------------------
            | Update Team
            |-----------------------------------
            */
            $this->teamRepository->updateTeam(
                $id,
                $data
            );

            return success_response(

                [
                    'redirect' => route('admin.team.index')
                ],

                'Team member updated successfully.'
            );

        } catch (\Exception $e) {

            Log::error(
                'TeamService Update Error : ' .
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
     * Delete Team
     */
    public function delete($id)
    {
        try {

            $team = $this->teamRepository->findById($id);

            /*
            |-----------------------------------
            | Delete Image
            |-----------------------------------
            */
            if (!empty($team?->image)) {

                $this->deleteMedia($team->image);
            }

            /*
            |-----------------------------------
            | Delete Team
            |-----------------------------------
            */
            $this->teamRepository->deleteTeam($id);

            return success_response(
                null,
                'Team member deleted successfully.'
            );

        } catch (\Exception $e) {

            Log::error(
                'TeamService Delete Error : ' .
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

