<?php

namespace App\Http\Controllers\API\Auth;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\OTPRequest;
use App\Http\Requests\PasswordResetRequest;
use App\Http\Requests\ResetPasswordOTPVerificationRequest;
use App\Models\PasswordReset;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Str;

class ResetPasswordController extends Controller {

    public function forgotPassword(OTPRequest $request)
    {
        $email = $request->validated()['email'];

        $user = User::where('email', $email)->first();
        if (empty($user)) {
            return Helper::jsonErrorResponse('User not found.', 404);
        }
        Helper::sendOtp($user,'Reset Your Password');

        return  Helper::jsonResponse(true, 'Password reset OTP sent successfully.', 200);
    }
    /**
     * Verify the provided OTP code.
     *
     * @param ResetPasswordOTPVerificationRequest $request
     * @return JsonResponse
     * @throws Exception
     */
    public function verifyOTP(ResetPasswordOTPVerificationRequest $request): JsonResponse {
        try {
            $otp   = $request->validated()['otp'];
            $email = $request->validated()['email'];

            $user = User::where('email', $email)->first();
            if ($user && $user->otp === $otp && $user->otp_expire_at >= Carbon::now()) {
                // Generate a token
                $token = Str::random(60);

                // Save the token to the database or a cache store
                $user->reset_password_token = $token;
                $user->token_expire_at = Carbon::now()->addHour();
                $user->otp = null;
                $user->otp_expire_at = null;
                $user->save();
                return response()->json([
                    'status'     => true,
                    'message'    => 'OTP verified successfully.',
                    'code'       => 200,
                    'token'      => $token,
                ]);
            } else {
                return Helper::jsonErrorResponse('Invalid OTP code', 401);
            }
        } catch (Exception $e) {
            return Helper::jsonErrorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Reset the user's password.
     *
     * @param PasswordResetRequest $request
     * @return JsonResponse
     * @throws Exception
     */
    public function resetPassword(PasswordResetRequest $request): JsonResponse {
        try {
            $email = $request->validated()['email'];
            $token = $request->validated()['token'];
            $password = $request->validated()['password'];

            $user = User::where('email', $email)->first();
            if ($user && !empty($user->reset_password_token) && $user->reset_password_token === $token && $user->token_expire_at >= Carbon::now()) {
               $user->password = Hash::make($password);
               $user->reset_password_token = null;
               $user->token_expire_at = null;
                $user->save();
                return Helper::jsonResponse(true, 'Your password has been reset successfully.', 200);
            } else {
                return Helper::jsonErrorResponse('Token mismatch', 401);
            }
        } catch (Exception $e) {
            return Helper::jsonErrorResponse($e->getMessage(), 500);
        }
    }

}
