<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [], ['email' => 'Email', 'password' => 'Password']);

        if (!Auth::attempt($data)) {
            return response()->json(['success' => false, 'msg' => 'Email বা Password ভুল।'], 422);
        }

        $user = Auth::user();

        if ($user->isAdmin()) {
            Auth::logout();
            return response()->json(['success' => false, 'msg' => '⛔ Admin account দিয়ে এখানে login করা যাবে না।'], 403);
        }

        $request->session()->regenerate();

        return response()->json([
            'success' => true,
            'name' => $user->name,
            'role' => $user->role,
            'msg' => "✅ Login সফল! স্বাগতম {$user->name}!",
        ]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json([
            'success' => true,
            'name' => $user->name,
            'role' => $user->role,
            'msg' => "✅ Register সফল! স্বাগতম {$user->name}!",
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('home');
    }
}
