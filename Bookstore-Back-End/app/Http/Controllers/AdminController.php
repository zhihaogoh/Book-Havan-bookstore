<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\UpdateAdminPasswordRequest;
use App\Http\Requests\UpdateAdminProfileRequest;
use App\Http\Requests\UpdateMemberAdmin;
use App\Http\Resources\AdminResources;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\TransientToken;

class AdminController extends Controller
{
    public function index()
    {
        return Admin::all();
    }

    public function show(string $id)
    {
        $admin = Admin::find($id);
        if (!$admin) {
            return response()->json([
                'message' => 'Admin not found'
            ], 404);
        }
        return response()->json([
            'message' => 'Admin found',
            'admin' => $admin
        ], 200);
    }

    public function Register(AdminRequest $request)
    {
        $validated = $request->validated();

        $validated['admin_role'] = $validated['admin_role'] ?? 'admin';
        $admin = Admin::create($validated);

        return response()->json([
            'message' => 'User registered successfully',
            'admin' => new AdminResources($admin),
        ], 201);
    }

    public function Login(LoginRequest $request)
    {
        $login = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);


        $admin = Admin::where('email', $login['email'])->first();

        if (!$admin || !Hash::check($login['password'], $admin->password)) {

            return response()->json([
                'message' => 'Invalid email or password',
            ], 401);
        }

        $token = $admin->createToken('auth_token')->plainTextToken;

        $admin->update([
            'token' => $token,
        ]);

        return response()->json([
            'message' => 'Admin logged in successfully',
            'admin' => new AdminResources($admin),
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function getAdmin(Request $request)
    {
        $admin = $request->user();


        return response()->json([
            'admin' => new AdminResources($admin),
            'token' => $request->bearerToken(),
        ]);
    }

    public function update(UpdateAdminProfileRequest $request)
    {
        $profile = $request->user();
        $validated = $request->validated();
        $profile->update($validated);
        return response()->json([
            'message' => 'Profile updated successfully',
            'admin' => new AdminResources($profile)
        ], 200);
    }

    public function updatePassword(UpdateAdminPasswordRequest $request)
    {
        $user = $request->user();

        $validated = $request->validated();
        $user->password = Hash::make($validated['new_password']);
        $user->save();

        return response()->json([
            'message' => 'Edit password successfully'
        ], 200);
    }

    public function destroy(string $id)
    {
        $admin = Admin::find($id);
        if (!$admin) {
            return response()->json([
                'message' => 'Admin not found'
            ], 404);
        }
        $admin->delete();
        return response()->json([
            'message' => 'Admin deleted successfully'
        ], 200);
    }

        public function updateMemberAdmin(UpdateMemberAdmin $request, string $id)
    {
        $admin = Admin::find($id);
        if (!$admin) {
            return response()->json([
                'message' => 'Admin not found',
            ], 404);
        }

        $validated = $request->validated();

        $admin->update($validated);
        return response()->json([
            'message' => 'Admin updated successfully',
            'admin' => new AdminResources($admin)
        ], 200);
    }

    public function Logout(Request $request)
    {
        $admin = $request->user();
        $token = $admin->currentAccessToken();

        if ($token instanceof TransientToken) {
            Auth::guard('web')->logout();

            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }
        } else {
            $token?->delete();
        }

        $admin->update([
            'token' => null,
        ]);

        return response()->json([
            'message' => 'User logged out successfully',
        ]);
    }
}
