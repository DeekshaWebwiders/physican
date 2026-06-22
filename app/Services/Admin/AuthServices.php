<?php

namespace App\Services\Admin;

use Illuminate\Support\Facades\Log;
use App\Repositories\Eloquent\AdminRepository;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Mail\DemoMail;
use App\Traits\MediaUploadTrait;

class AuthServices
{

    use MediaUploadTrait;
    protected $adminRepository;

    public function __construct(AdminRepository $adminRepository)
    {
        $this->adminRepository = $adminRepository;
    }

    public function sendPassword($request)
    {
        try {
            $adminData = $this->adminRepository->getOne([
                'email' => $request['email']
            ]);

            if (!$adminData) {
                return error_response(
                    __('message.notExist'),
                    null,
                    422
                );
            }

            $randomPassword = mt_rand(100000, 999999);

            $this->adminRepository->update(
                ['id' => $adminData->id],
                ['password' => Hash::make($randomPassword)]
            );

            $body  = 'Hello, ' . $adminData->name;
            $body .= '<p>This is an automated message. If you did not initiate the Forgot Password process, please ignore this email.</p>';
            $body .= '<p>Your temporary password is <b>' . $randomPassword . '</b>. Please do not share it.</p>';

            $mailData = [
                'subject' => 'Forgot Password',
                'email'   => $adminData->email,
                'body'    => $body,
            ];

            // Mail::send does NOT return true/false – exceptions are thrown on failure
            Mail::to("deeksha.webwiders@gmail.com")->send(new DemoMail($mailData));

           
            return success_response(
                null,
                __('message.checkEmail'),
                200
            );
        } catch (\Exception $e) {
            Log::error(
                'Error in AuthServices/sendPassword: ' .
                    $e->getMessage() .
                    ' on line ' .
                    $e->getLine()
            );

            return error_response(
                __('message.some_thing_went_wrong'),
                null,
                500
            );
        }
    }

    public function updateProfile($request)
    {
        try {

            $user = Auth::guard('admin')->user();

            $data = [
                'name'                       => $request->name,
                'email'                      => $request->email,
                'address'                    => $request->address,
                'phone'                      => $request->phone,
                'alternate_phone'            => $request->alternate_phone,
                'contact_email'              => $request->contact_email,
                'sales_email'                => $request->sales_email,

                // Working hours 
                'monday_thursday_hours'      => $request->monday_thursday_hours,
                'friday_hours'               => $request->friday_hours,
                'saturday_hours'             => $request->saturday_hours,
                'sunday_hours'               => $request->sunday_hours,

                'facebook'                   => $request->facebook,
                'linkedin'                   => $request->linkedin,
                'instagram'                  => $request->instagram,
                'youtube'                    => $request->youtube,

                'doctor_email_unique_check'  => $request->has('doctor_email_unique_check') ? 1 : 0,
                'patient_email_unique_check' => $request->has('patient_email_unique_check') ? 1 : 0,
            ];

            if ($request->hasFile('profile_image')) {

                if (!empty($user->profile_image)) {
                    $this->deleteMedia($user->profile_image);
                }

                $data['profile_image'] = $this->uploadMedia(
                    $request->file('profile_image'),
                    'profile_images'
                );
            }

            $this->adminRepository->update(
                ['id' => $user->id],
                $data
            );

            return success_response(
                ['redirect' => route('admin.profile')],
                __('message.profileUpdate'),
                200
            );

        } catch (\Exception $e) {

            Log::error($e);

            return error_response(
                __('message.some_thing_went_wrong'),
                null,
                500
            );
        }
    }

    public function storeChangePassword($data)
    {
        try {

            $user =  Auth::guard('admin')->user();

            if (!Hash::check($data['old_password'], $user->password)) {
                return error_response(
                    __('message.old_pass_not_match'),
                    null,
                    422
                );
            }

            $this->adminRepository->update(
                ['id' => $user->id],
                ['password' => Hash::make($data['new_password'])]
            );

            return success_response(
                ['redirect' => route('admin.profile')],
                __('message.password_changed'),
                200
            );
        } catch (\Exception $e) {
            Log::error('Error in AuthServices.storeChangePassword: ' . $e->getMessage());

            return error_response(
                __('message.some_thing_went_wrong'),
                null,
                500
            );
        }
    }

   
}
