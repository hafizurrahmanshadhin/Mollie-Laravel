<?php

namespace App\Http\Controllers\API\Auth;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;

class LoginController extends Controller {
    /**
     * Log in an existing user.
     *
     * @param LoginRequest $request
     * @return JsonResponse
     * @throws Exception
     */
    public function login(LoginRequest $request): JsonResponse {
        try {
            $credentials = $request->only('email', 'password');
            $user = User::where('email', $request->email)->first();
            $token  = auth('api')->attempt($credentials);
            if (!$token) {
                return Helper::jsonResponse(false, 'Login failed. Invalid email or password.', 401);
            }
            return response()->json([
                'status'     => true,
                'message'    => 'User logged in successfully.',
                'code'       => 200,
                'token_type' => 'bearer',
                'token'      => $token,
                'expires_in' => auth()->factory()->getTTL() * 60,
                'data' => auth()->user()
            ]);
        } catch (Exception $e) {
            return Helper::jsonErrorResponse( $e->getMessage(), 500);
        }
    }

    public function refreshToken()
    {
        $refreshToken = auth('api')->refresh();

        return response()->json([
            'status'     => true,
            'message'    => 'Access token refreshed successfully.',
            'code'       => 200,
            'token_type' => 'bearer',
            'token'      => $refreshToken,
            'expires_in' => auth()->factory()->getTTL() * 60,
        ]);
    }


}
