<?php

namespace App\Repositories\Eloquent;
use App\Models\Admin;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Support\Facades\Log;


class AdminRepository extends BaseRepository
{
    protected $model;
    protected $cache;
    public function __construct(
        Admin $model,
        Cache $cache
    ) {
        $this->model = $model;
        parent::__construct($model, $cache);
    }

    public function create($allData)

    {

        try {
            return $this->model->create($allData);
        } catch (\Exception $e) {
            Log::error("Error in UserRepository.create(): " . $e->getMessage());
            throw $e;
        }
    }

    public function update($byWhere, $update)
    {
        try {

            return $this->model->where($byWhere)->update($update);
        } catch (\Exception $e) {
            Log::error("Error in UserRepository.update(): " . $e->getMessage());
            throw $e;
        }
    }


    public function getOne($byWhere)

    {
        try {
            $data = $this->model->select('*')->where($byWhere)->first();
            return $data;
        } catch (\Exception $e) {
            Log::error("Error in UserRepository.getOne(): " . $e->getMessage());
            throw $e;
        }
    }


    public function getAll()

    {
        try {
            return $this->model->orderBy('id', 'desc')->get();
        } catch (\Exception $e) {
            Log::error("Error in UserRepository.getAll(): " . $e->getMessage());
            throw $e;
        }
    }

    public function delete($byWhere)
    {
        try {

            $model = $this->model->where($byWhere)->first();
            if ($model) {
                return $model->delete(); 
            }
            return false;
           
        } catch (\Exception $e) {
            Log::error("Error in UserRepository.delete(): " . $e->getMessage());
            throw $e;
        }
    }


    public function getByWhere($byWhere, $orderBy = ['id' => 'desc'])

    {
       try {
            $query = $this->model->where(function ($query) use ($byWhere) {
                foreach ($byWhere as $column => $condition) {

                    if (is_array($condition)) {

                        

                        if ($condition[0] === "IN") {

                            unset($condition[0]);

                            $query->whereIn($column, $condition);

                        } else {

                            $query->where($column, $condition[0], $condition[1]);

                        }

                    } else {

                        $query->where($column, $condition);

                    }

                }
            });
            $orderByString = '';
            foreach ($orderBy as $column => $direction) {

                $orderByString .= "$column $direction, ";

            }
            $orderByString = rtrim($orderByString, ', ');
            return $query->orderByRaw($orderByString)->get();

        } catch (\Exception $e) {
            Log::error("Error in UserRepository.getByWhere(): " . $e->getMessage());
            throw $e;
        }

    }
}
