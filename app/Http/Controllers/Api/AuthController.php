<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AppVersion;
use App\Services\TokenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends BaseController
{
    protected $tokenService;

    public function __construct(TokenService $tokenService)
    {
        $this->tokenService = $tokenService;
    }

    /**
     * App Version Force
     * Equivalent to app_version_force_get()
     */
    public function appVersionForce()
    {
        $version = AppVersion::first();
        
        if (!$version) {
            return $this->respond([
                'ios_forceupdate_version' => null,
                'ios_payment_version' => null,
                'android_forceupdate_version' => null,
                'android_payment_version' => null,
            ]);
        }

        return $this->respond([
            'ios_forceupdate_version' => $version->ios_force_update ?? null,
            'ios_payment_version' => $version->ios_pay_version ?? null,
            'android_forceupdate_version' => $version->android_force_update ?? null,
            'android_payment_version' => $version->android_pay_version ?? null,
        ]);
    }

    /**
     * Login
     * Equivalent to login_get()
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->respondError('Validation failed', $validator->errors(), 400);
        }

        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            return $this->respond([
                'status' => 0,
                'message' => 'User not found!',
                'validity' => 0,
                'user_id' => 0,
            ]);
        }

        // TODO: Implement OTP sending logic
        // For now, return success
        return $this->respond([
            'status' => 1,
            'message' => 'OTP Send Successfully!',
            'validity' => 1,
            'user_id' => $user->id,
        ]);
    }

    /**
     * Verify OTP
     * Equivalent to verify_otp_get()
     */
    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string',
            'otp' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->respondError('Validation failed', $validator->errors(), 400);
        }

        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            return $this->respond([
                'status' => 0,
                'message' => 'Invalid OTP',
                'userdata' => [],
            ]);
        }

        // TODO: Implement OTP verification logic
        // For now, generate token directly
        
        $token = $this->tokenService->generateToken($user);
        
        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role_id' => $user->role_id,
            'role_label' => $user->role_label,
            'avatar' => $user->avatar,
        ];

        return $this->respond([
            'status' => 1,
            'message' => 'Login Success!',
            'userdata' => array_merge($userData, ['token' => $token]),
        ]);
    }

    /**
     * Register
     * Equivalent to register_get()
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|unique:users',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return $this->respondError('Validation failed', $validator->errors(), 400);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role_id' => 2, // Default student role
            'role_label' => 'Student',
            'status' => 1,
        ]);

        $token = $this->tokenService->generateToken($user);

        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role_id' => $user->role_id,
            'role_label' => $user->role_label,
            'avatar' => $user->avatar,
            'token' => $token,
        ];

        return $this->respond([
            'status' => 1,
            'message' => 'Registration Success!',
            'userdata' => $userData,
            'validity' => 1,
        ]);
    }

    /**
     * Get current user
     */
    public function user(Request $request)
    {
        return $this->respond($request->user());
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        $this->tokenService->revokeCurrentToken($request);

        return $this->respond([
            'status' => 1,
            'message' => 'Logout Success!',
        ]);
    }
}
