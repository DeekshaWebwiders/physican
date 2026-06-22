<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AddTeamRequest;
use App\Http\Requests\Admin\EditTeamRequest;
use App\Repositories\Eloquent\TeamRepository;
use App\Services\Admin\TeamService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TeamController extends Controller
{
    protected $teamRepository;

    protected $teamService;

    public function __construct(
        TeamRepository $teamRepository,
        TeamService $teamService
    ) {
        $this->teamRepository = $teamRepository;

        $this->teamService = $teamService;
    }

    /**
     * Team Listing Page
     */
    public function index()
    {
        try {

            return view('admin.team.index');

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
     * Team Datatable Listing
     */
    public function list(Request $request)
    {
        try {

            return $this->teamRepository->getTeamList($request);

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
     * Create Page
     */
    public function create()
    {
        try {

            return view('admin.team.create');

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
     * Store Team
     */
    public function store(AddTeamRequest $request)
    {
        try {

            return $this->teamService->store($request);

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
     * Edit Page
     */
    public function edit($id)
    {
        try {

            $team = $this->teamRepository->findById($id);

            return view(
                'admin.team.edit',
                compact('team')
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
     * Update Team
     */
    public function update(
        EditTeamRequest $request,
        $id
    ) {
        try {

            return $this->teamService->update(
                $request,
                $id
            );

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
     * Delete Team
     */
    public function destroy($id)
    {
        try {
          
            return $this->teamService->delete($id);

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

