<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AddServiceRequest;
use App\Http\Requests\Admin\EditServiceRequest;
use App\Repositories\Eloquent\ServiceRepository;
use App\Services\Admin\ServiceService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ServiceController extends Controller
{
    protected $serviceRepository;
    protected $serviceService;

    public function __construct(
        ServiceRepository $serviceRepository,
        ServiceService $serviceService
    ) {
        $this->serviceRepository = $serviceRepository;
        $this->serviceService = $serviceService;
    }

    public function index()
    {
        try {
            return view('admin.service.index');
        } catch (Exception $e) {
            Log::error(__CLASS__.'::'.__FUNCTION__.' '.$e->getMessage());
            return back();
        }
    }

    public function list(Request $request)
    {
        try {
            return $this->serviceRepository->getServiceList($request);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            return error_response(__('message.some_thing_went_wrong'), null, 500);
        }
    }

    public function create()
    {
        try {
            return view('admin.service.create');
        } catch (Exception $e) {
            Log::error($e->getMessage());
            return back();
        }
    }

    public function store(AddServiceRequest $request)
    {
        try {
            return $this->serviceService->store($request);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            return error_response(__('message.some_thing_went_wrong'), null, 500);
        }
    }

    public function edit($id)
    {
        try {
            $service = $this->serviceRepository->findById($id);
            return view('admin.service.edit', compact('service'));
        } catch (Exception $e) {
            Log::error($e->getMessage());
            return back();
        }
    }

    public function update(EditServiceRequest $request, $id)
    {
        try {
            return $this->serviceService->update($request, $id);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            return error_response(__('message.some_thing_went_wrong'), null, 500);
        }
    }

    public function destroy($id)
    {
        try {
            return $this->serviceService->delete($id);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            return error_response(__('message.some_thing_went_wrong'), null, 500);
        }
    }
}