<?php

namespace App\Repositories\Eloquent;

use App\Models\Service;
use Exception;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class ServiceRepository extends BaseRepository
{
    /**
     * Model
     */
    protected $model;

    /**
     * Constructor
     */
    public function __construct(Service $model)
    {
        $this->model = $model;

        parent::__construct($model);
    }

    /**
     * Service Datatable List
     */
    public function getServiceList($request)
    {
        try {

            $query = $this->model
                ->with('images')
                ->latest();

            return DataTables::of($query)

                ->addIndexColumn()

                // IMAGES
                ->editColumn('images', function ($row) {

                    $html = '<div class="service-images-wrapper">';

                    foreach ($row->images as $img) {

                        $imageUrl = asset(
                            'storage/' . $img->image
                        );

                        $html .= '

                            <a href="' . $imageUrl . '"
                               data-lightbox="service-' . $row->id . '">

                                <img src="' . $imageUrl . '"
                                     class="service-thumb">

                            </a>

                        ';
                    }

                    $html .= '</div>';

                    return $html;
                })

                // STATUS
                ->editColumn('status', function ($row) {

                    return $row->status == 1

                        ? '
                            <span class="badge bg-success">
                                Active
                            </span>
                        '

                        : '
                            <span class="badge bg-danger">
                                Inactive
                            </span>
                        ';
                })

                // DESCRIPTION LIMIT
                ->editColumn('description', function ($row) {

                    $text = strip_tags(
                        $row->description
                    );

                    $words = explode(' ', $text);

                    if (count($words) > 15) {

                        return implode(
                            ' ',
                            array_slice($words, 0, 15)
                        ) . '...';
                    }

                    return $text;
                })

                // ACTION
                ->addColumn('action', function ($row) {

                    $editUrl = route(
                        'admin.service.edit',
                        $row->id
                    );

                    $deleteUrl = route(
                        'admin.service.delete',
                        $row->id
                    );

                    return '

                        <a href="' . $editUrl . '"
                           class="btn btn-primary btn-sm">

                            Edit

                        </a>

                        <button
                            onclick="commonDelete(`' . $deleteUrl . '`)"
                            class="btn btn-danger btn-sm">

                            Delete

                        </button>

                    ';
                })

                ->rawColumns([
                    'images',
                    'action',
                    'status'
                ])

                ->make(true);

        } catch (Exception $e) {

            Log::error(
                'Failed to fetch service listing.',
                [
                    'message' => $e->getMessage(),
                ]
            );

            return [];
        }
    }

    /**
     * Find Service By ID
     */
    public function findById($id)
    {
        try {

            return $this->model
                ->with('images')
                ->find($id);

        } catch (Exception $e) {

            Log::error(
                'Failed to fetch service.',
                [
                    'message' => $e->getMessage(),
                ]
            );

            return null;
        }
    }

    /**
     * Create Service
     */
    public function create(array $data)
    {
        try {

            return $this->model
                ->create($data);

        } catch (Exception $e) {

            Log::error(
                'Failed to create service.',
                [
                    'message' => $e->getMessage(),
                ]
            );

            return null;
        }
    }

    /**
     * Update Service
     */
    public function updateService(
        $id,
        array $data
    ) {
        try {

            return $this->model
                ->where('id', $id)
                ->update($data);

        } catch (Exception $e) {

            Log::error(
                'Failed to update service.',
                [
                    'message' => $e->getMessage(),
                ]
            );

            return false;
        }
    }

    /**
     * Delete Service
     */
    public function deleteService($id)
    {
        try {

            return $this->model
                ->where('id', $id)
                ->delete();

        } catch (Exception $e) {

            Log::error(
                'Failed to delete service.',
                [
                    'message' => $e->getMessage(),
                ]
            );

            return false;
        }
    }

    /**
     * Check Slug Exists
     */
    public function slugExists(
        $slug,
        $ignoreId = null
    ) {
        try {

            $query = $this->model
                ->where('slug', $slug);

            if ($ignoreId) {

                $query->where(
                    'id',
                    '!=',
                    $ignoreId
                );
            }

            return $query->exists();

        } catch (Exception $e) {

            Log::error(
                'Failed to check slug.',
                [
                    'message' => $e->getMessage(),
                ]
            );

            return false;
        }
    }
}