<?php

namespace App\Http\Controllers\Web\Auth;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        try {
            $credentials = $request->only('email', 'password');
            $token  = auth('web')->attempt($credentials);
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

    public function logout(Request $request)
    {
        try {
            auth('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return response()->json([
                'success' => true,
                'message' => 'User logged out successfully.',
            ]);
        }catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}
