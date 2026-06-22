<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Admin\UpdatePasswordRequest;
use App\Http\Requests\Admin\UpdateProfileRequest;
use Illuminate\Support\Facades\Auth;
use App\Services\Admin\AuthServices;
use App\Repositories\Eloquent\StaffRepository;
use App\Repositories\Eloquent\NewsHtmlPageRepository;

class DashboardController extends Controller
{
    protected $authServices;
    
    public function __construct(AuthServices $authServices)
    {
        $this->authServices = $authServices;
    
    }

    /**
     * This function displays the user index page.
     */
    public function index(Request $request)
    {
        try {

            $totalDoctor = 0;
            $totalPatent = 0;
            return view('admin.dashboard', compact('totalDoctor', 'totalPatent'));
            
        } catch (Exception $e) {
            Log::error(__CLASS__ . ":" . __FUNCTION__ . " : " . $e->getLine() . " " . $e->getMessage());
             return error_response(
                __('message.some_thing_went_wrong'),
                null,
                500
            );
        }
    }

    public function profile(Request $request)
    {
        try {
            $user = auth()->guard('admin')->user(); 
            return view('admin.my-profile', compact('user'));
        } catch (Exception $e) {
            Log::error(__CLASS__ . ":" . __FUNCTION__ . " : " . $e->getLine() . " " . $e->getMessage());
            return error_response(
                __('message.some_thing_went_wrong'),
                null,
                500
            );
        }
    }


    public function profileUpdate(UpdateProfileRequest $request)
    {
        try {
         
            return $this->authServices->updateProfile($request);

        } catch (Exception $e) {
            Log::error(__CLASS__ . ':' . __FUNCTION__ . ' : ' . $e->getLine() . ' ' . $e->getMessage());
            return error_response(
                __('message.some_thing_went_wrong'),
                null,
                500
            );
        }
    }

    public function storeChangePassword(UpdatePasswordRequest $request)
    {
        try {
            return $this->authServices->storeChangePassword($request->all());
        } catch (Exception $e) {
            Log::error(__CLASS__ . ':' . __FUNCTION__ . ' : ' . $e->getLine() . ' ' . $e->getMessage());
            return error_response(
                __('message.some_thing_went_wrong'),
                null,
                500
            );
        }
    }

     public function logout(Request $request)
    {
        try {
          
            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return success_response(
                ['redirect' => route('admin.index')],
                __('message.logout')
            );
            
        } catch (\Exception $e) {
            Log::error(__CLASS__ . "::" . __FUNCTION__ . "() Line:" . $e->getLine() . " " . $e->getMessage());

            return error_response(
                __('message.some_thing_went_wrong'),
                null,
                500
            );
        }
    }
}
