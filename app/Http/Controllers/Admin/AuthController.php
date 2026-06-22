<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Admin\LoginRequest;
use App\Http\Requests\Admin\ForgetpasswordRequest;
use Illuminate\Support\Facades\Auth;
use App\Services\Admin\AuthServices;

class AuthController extends Controller
{
    protected $authServices;
    public function __construct(AuthServices $authServices)
    {
        $this->authServices = $authServices;
    }


    /**
     * This function displays the admin index page.
     */
    public function index(Request $request)
    {
        try {
           
            return view('admin.login');
        } catch (Exception $e) {
            Log::error(__CLASS__ . ":" . __FUNCTION__ . " : " . $e->getLine() . " " . $e->getMessage());
            return redirect()->route('admin.index')->withErrors(['error' => __('message.statusZero')]);
        }
    }

    public function login(LoginRequest $request)
    {
        try {
          
            $credentials = $request->validate([
                'email'    => ['required', 'email'],
                'password' => ['required'],
            ]);

            $user = Auth::guard('admin')->attempt($credentials);

            if ($user) {
                $request->session()->regenerate();

                return success_response(
                    ['redirect' => route('admin.dashboard')],
                    __('message.statusLogin')
                );
            }

            return error_response(
                __('message.statusInvalid'),
                null,
                422
            );
        } catch (\Exception $e) {
            Log::error(__CLASS__ . "::" . __FUNCTION__ . "() Line:" . $e->getLine() . " " . $e->getMessage());

            return error_response(
                __('message.some_thing_went_wrong'),
                $e->getMessage(),
                500
            );
        }
    }

    public function forgotPassword(Request $request)
    {
        try {
            return view('admin.forgot-password');
        } catch (Exception $e) {
            Log::error(__CLASS__ . ":" . __FUNCTION__ . " : " . $e->getLine() . " " . $e->getMessage());
            return redirect()->route('admin.forgot.password')->withErrors(['error' => __('message.statusZero')]);
        }
    }

      public function forgotPasswordSubmit(ForgetpasswordRequest $request)
    {
        try {
            return $this->authServices->sendPassword($request->all());
        } catch (\Exception $e) {
            Log::error(__CLASS__ . "::" . __FUNCTION__ . "() Line:" . $e->getLine() . " " . $e->getMessage());

            return error_response(
                __('message.some_thing_went_wrong'),
                $e->getMessage(),
                500
            );
        }
    }
}