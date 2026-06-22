<?php

namespace App\Repositories\Eloquent;

use App\Models\ContactUs;
use Exception;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ContactUsRepository extends BaseRepository
{
    /**
     * Model
     */
    protected $model;

    /**
     * Constructor
     */
    public function __construct(
        ContactUs $model,
        Cache $cache
    ) {
        $this->model = $model;

        parent::__construct($model, $cache);
    }

    /**
     * Contact List
     */
    public function getContactList($request)
    {
        try {

            $query = $this->model
                ->latest();

            return DataTables::of($query)

                ->addIndexColumn()

                ->editColumn('message', function ($row) {

                    return Str::words(
                        strip_tags($row->message),
                        20,
                        '...'
                    );
                })

                ->addColumn('action', function ($row) {

                    return '

                        <button
                            type="button"
                            class="btn btn-sm btn-info viewContactBtn mb-2"

                            data-name="' . e($row->name) . '"

                            data-email="' . e($row->email) . '"

                            data-phone="' . e($row->phone) . '"

                            data-subject="' . e($row->subject) . '"

                            data-country="' . e($row->country) . '"

                            data-city="' . e($row->city) . '"

                            data-state="' . e($row->state) . '"

                            data-message="' . e($row->message) . '">

                            View

                        </button>

                        <button
                            type="button"
                            class="btn btn-sm btn-danger"
                            onclick="commonDelete(`' . route('admin.contact.us.delete', $row->id) . '`)">

                            Delete

                        </button>

                    ';
                })

                ->rawColumns([
                    'action'
                ])

                ->make(true);

        } catch (Exception $e) {

            Log::error(
                'Failed to fetch contact list.',
                [
                    'message' => $e->getMessage(),
                ]
            );

            return [];
        }
    }

    /**
     * Delete Contact
     */
    public function deleteContact($id)
    {
        try {

            return $this->model
                ->where('id', $id)
                ->delete();

        } catch (Exception $e) {

            Log::error(
                'Failed to delete contact.',
                [
                    'message' => $e->getMessage(),
                ]
            );

            return false;
        }
    }
}