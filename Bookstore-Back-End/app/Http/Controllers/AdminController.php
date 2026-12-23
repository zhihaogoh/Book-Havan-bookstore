<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminRequest;
use App\Http\Resources\AdminResources;
use App\Models\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()  {
        return Admin::all();
    }

    public function Register(AdminRequest $request)
    {
         $validated=$request->validated();

        $validated['admin_role'] = $validated['admin_role'] ?? 'admin';
        $admin =Admin::create($validated);

        return response()->json([
            'message' => 'User registered successfully',
            'admin' => new AdminResources($admin),
        ], 201);

    }

    // public function Login(LoginRequest $request)
    // {
    //     $login=$request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required',
    //     ]);


    //     if(!Auth::attempt($login)){

    //         return response()->json([
    //             'message' => 'Invalid email or password',
    //         ], 401);
    //     }
    //     $user = User::where('email', $request->email)->firstOrFail();

    //     $token = $user->createToken('auth_token')->plainTextToken;

    //     $user->update([
    //         'token' => $token,
    //     ]);

    //     return response()->json([
    //         'message' => 'User logged in successfully',
    //         'access_token' => $token,
    //         'token_type' => 'Bearer',
    //     ]);
    // }

    // public function getUser(Request $request)
    // {
    //     $user = $request->user();

    //     return response()->json([
    //         'user' => new UserResource($user),
    //         'token' => $request->bearerToken(),
    //     ]);
    // }

    // public function update(UpdateProfileRequest $request)
    // {
    //     $profile = $request->user();
    //     $validated = $request->validated();
    //     $profile ->update($validated);
    //     return response() -> json([
    //         'message' => 'Profile updated successfully',
    //         'user' => new UserResource($profile)
    //     ],200);
    // }

    // public function updatePassword(UpdatePasswordRequest $request){
    //     $user = $request->user();

    //     $validated = $request->validated();
    //     $user-> password = Hash::make($validated['new_password']);
    //     $user->save();

    //     return response() -> json([
    //         'message' => 'Edit password successfully'
    //     ],200);
    // }


    // public function Logout(Request $request)
    // {
    //     $user = $request->user();
    //     $token = $user->currentAccessToken();

    //     if ($token instanceof TransientToken) {
    //         Auth::guard('web')->logout();

    //         if ($request->hasSession()) {
    //             $request->session()->invalidate();
    //             $request->session()->regenerateToken();
    //         }
    //     } else {
    //         $token?->delete();
    //     }

    //     $user->update([
    //         'token' => null,
    //     ]);

    //     return response()->json([
    //         'message' => 'User logged out successfully',
    //     ]);
    // }
}
