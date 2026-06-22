<?php

namespace App\Repositories\Eloquent;

use App\Models\HomepageContent;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Support\Facades\Log;
use Exception;

class HomepageContentRepository extends BaseRepository
{
    /**
     * HomepageContent model instance.
     *
     * @var HomepageContent
     */
    protected $model;

    /**
     * Create a new repository instance.
     *
     * @param HomepageContent $model
     * @param Cache $cache
     */
    public function __construct(
        HomepageContent $model,
        Cache $cache
    ) {
        $this->model = $model;

        parent::__construct($model, $cache);
    }

    /**
     * Get first homepage content record.
     *
     * @return HomepageContent|null
     */
    public function getFirst()
    {
        try {
            return $this->model->first();
        } catch (Exception $e) {
            Log::error('Failed to fetch homepage content.', [
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Create homepage content.
     *
     * @param array $data
     * @return HomepageContent|null
     */
    public function create(array $data)
    {
        try {
            return $this->model->create($data);
        } catch (Exception $e) {
            Log::error('Failed to create homepage content.', [
                'data' => $data,
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Update homepage content by ID.
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateContent($id, array $data)
    {
        try {
            return $this->model
                ->where('id', $id)
                ->update($data);
        } catch (Exception $e) {
            Log::error('Failed to update homepage content.', [
                'id' => $id,
                'data' => $data,
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }
}