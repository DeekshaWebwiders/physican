<?php

namespace App\Repositories\Eloquent;

use App\Models\News;
use Exception;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Support\Facades\Log;

class NewsRepository extends BaseRepository
{
    /**
     * News Model
     */
    protected $model;

    /**
     * Constructor
     */
    public function __construct(
        News $model,
        Cache $cache
    ) {
        $this->model = $model;

        parent::__construct($model, $cache);
    }

    /**
     * Get News
     */
    public function getNews()
    {
        try {

            return $this->model
                ->first();

        } catch (Exception $e) {

            Log::error(
                'Failed to fetch news.',
                [
                    'message' => $e->getMessage(),
                ]
            );

            return null;
        }
    }

    /**
     * Create News
     */
    public function createNews(array $data)
    {
        try {

            return $this->model
                ->create($data);

        } catch (Exception $e) {

            Log::error(
                'Failed to create news.',
                [
                    'message' => $e->getMessage(),
                ]
            );

            return null;
        }
    }

    /**
     * Update News
     */
    public function updateNews(
        $id,
        array $data
    ) {
        try {

            return $this->model
                ->where('id', $id)
                ->update($data);

        } catch (Exception $e) {

            Log::error(
                'Failed to update news.',
                [
                    'message' => $e->getMessage(),
                ]
            );

            return false;
        }
    }
}