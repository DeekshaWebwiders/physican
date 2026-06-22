<?php

namespace App\Repositories\Eloquent;

use App\Models\Team;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Support\Facades\Log;
use Exception;
use Yajra\DataTables\Facades\DataTables;

class TeamRepository extends BaseRepository
{
    /**
     * Team model instance
     */
    protected $model;

    /**
     * Constructor
     */
    public function __construct(
        Team $model,
        Cache $cache
    ) {
        $this->model = $model;

        parent::__construct($model, $cache);
    }

    /**
     * Team Datatable List
     */
    public function getTeamList($request)
    {
        try {

            $query = $this->model
                ->latest();

            return DataTables::of($query)

                ->addIndexColumn()

                ->editColumn('image', function ($row) {

                    return '
                        <img
                            src="' . asset('storage/' . $row->image) . '"
                            width="60"
                            height="60"
                            style="
                                object-fit:cover;
                                border-radius:8px;
                            ">
                    ';
                })
                ->editColumn('description', function ($row) {
                    return ' <div> ' . nl2br(e(wordwrap($row->description, 45, "\n", true))) . ' </div> '; 
                })
                ->editColumn('status', function ($row) {

                    if ($row->status == 1) {

                        return '
                            <span class="badge bg-success">
                                Active
                            </span>
                        ';
                    }

                    return '
                        <span class="badge bg-danger">
                            Inactive
                        </span>
                    ';
                })

                ->addColumn('action', function ($row) {

                    $editUrl = route(
                        'admin.team.edit',
                        $row->id
                    );

                    $deleteUrl = route(
                        'admin.team.delete',
                        $row->id
                    );

                    return '

                        <a
                            href="' . $editUrl . '"
                            class="btn btn-sm btn-primary">

                            Edit

                        </a>

                        <button
                            type="button"
                            class="btn btn-sm btn-danger"
                            onclick="commonDelete(`' . $deleteUrl . '`)">

                            Delete

                        </button>
                    ';
                })

                ->rawColumns([
                    'description',
                    'image',
                    'status',
                    'action'
                ])

                ->make(true);

        } catch (Exception $e) {

            Log::error(
                'Failed to fetch team listing.',
                [
                    'message' => $e->getMessage(),
                ]
            );

            return [];
        }
    }

    /**
     * Find Team By ID
     */
    public function findById($id)
    {
        try {

            return $this->model
                ->find($id);

        } catch (Exception $e) {

            Log::error(
                'Failed to fetch team.',
                [
                    'message' => $e->getMessage(),
                ]
            );

            return null;
        }
    }

    /**
     * Create Team
     */
    public function create(array $data)
    {
        try {

            return $this->model
                ->create($data);

        } catch (Exception $e) {

            Log::error(
                'Failed to create team.',
                [
                    'message' => $e->getMessage(),
                ]
            );

            return null;
        }
    }

    /**
     * Update Team
     */
    public function updateTeam(
        $id,
        array $data
    ) {
        try {

            return $this->model
                ->where('id', $id)
                ->update($data);

        } catch (Exception $e) {

            Log::error(
                'Failed to update team.',
                [
                    'message' => $e->getMessage(),
                ]
            );

            return false;
        }
    }

    /**
     * Delete Team
     */
    public function deleteTeam($id)
    {
        try {

            return $this->model
                ->where('id', $id)
                ->delete();

        } catch (Exception $e) {

            Log::error(
                'Failed to delete team.',
                [
                    'message' => $e->getMessage(),
                ]
            );

            return false;
        }
    }

    /**
     * Get all active team members
     */
    public function getAll()
    {
        try {
            return $this->model
                ->where('status', 1)
                ->latest()
                ->get();

        } catch (Exception $e) {

            Log::error(
                'Failed to fetch active team members.',
                [
                    'message' => $e->getMessage(),
                ]
            );

            return collect(); 
        }
    }

}
