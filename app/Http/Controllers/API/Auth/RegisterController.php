<?php

namespace App\Http\Controllers\API\Auth;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\OTPRequest;
use App\Http\Requests\OTPVerificationRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller {
    /**
     * Register a new user.
     *
     * @param RegisterRequest $request
     * @return JsonResponse
     */
    public function register(RegisterRequest $request): JsonResponse {
        try {
            $validatedData = $request->validated();
            $user = User::create([
                'name'           => $validatedData['name'],
                'email'          => $validatedData['email'],
                'password'       => Hash::make($validatedData['password']),
            ]);
//            Helper::sendOtp($user,'Verify Your Email Address');
            return response()->json([
                'status'                        => true,
                'message'                       => 'User successfully registered',
                'code'                          => 201,
            ]);
        } catch (Exception $e) {
            return Helper::jsonErrorResponse('User registration failed', 500, [$e->getMessage()]);
        }
    }
    public function verifyEmail(OTPVerificationRequest $request): JsonResponse {
        try {
            $email = $request->validated()['email'];
            $otp = $request->validated()['otp'];

            $user = User::where('email',$email)->first();


            if (!empty($user->email_verified_at)){
                return  Helper::jsonErrorResponse('Email already verified.', 401);
            }

            if ($user && $user->otp === $otp && $user->otp_expire_at >= Carbon::now()) {
                $user->email_verified_at  = Carbon::now();
                $user->otp = null;
                $user->otp_expire_at = null;
                $user->save();
                return Helper::jsonResponse(true, 'Email verification successful.', 200);
            } else {
                return Helper::jsonErrorResponse('Invalid OTP code', 401);
            }
        } catch (Exception $e) {
            return Helper::jsonErrorResponse($e->getMessage(), $e->getCode());
        }
    }
    public function resendOTPEmailVerification(OTPRequest $request):jsonResponse
    {
        $email = $request->validated()['email'];
        $user = User::where('email',$email)->first();


        if (!empty($user->email_verified_at)){
            return  Helper::jsonErrorResponse('Email already verified.', 401);
        }

        Helper::sendOtp($user,'Verify Your Email Address');

        return Helper::jsonResponse(true,'OTP sent successfully.', 200);
    }

}
