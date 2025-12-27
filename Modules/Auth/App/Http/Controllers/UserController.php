<?php

namespace Modules\Auth\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Auth\App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('auth::users.index', compact('users'));

    }

    public function create()
    {
        return view('auth::users.create');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('auth::users.edit', compact('user'));
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name'  => 'nullable|string|max:255',
            'last_name'   => 'nullable|string|max:255',
            'mobile'    => 'required|unique:users,mobile',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'first_name'     => $request->first_name,
            'last_name'     => $request->last_name,
            'mobile'    => $request->mobile,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('auth::users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Display a single user.
     */
    public function show($id)
    {
        $user = User::findOrFail($id);

        return view('auth::users.show', compact('user'));
    }

    /**
     * Update an existing user.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'first_name'  => 'nullable|string|max:255',
            'last_name'   => 'nullable|string|max:255',
            'mobile' => 'nullable|unique:users,mobile,' . $user->id,
            'password' => 'nullable|min:6',
        ]);

        $user->name  = $request->name;
        $user->mobile = $request->mobile;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('auth::users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the user.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // حذف نرم
        $user->delete();

        return redirect()->route('auth::users.index')
            ->with('success', 'User deleted successfully.');
    }

    public function toggleActive($id)
    {
        $user = User::findOrFail($id);

        if (is_null($user->blocked_at)) {
            $user->blocked_at = now();
            $message = 'User blocked successfully.';
        }

        else {
            $user->blocked_at = null;
            $message = 'User unblocked successfully.';
        }

        $user->save();

        return redirect()->route('auth::users.index')->with('success', $message);
    }

    public function profile()
    {
        $user = Auth::user();
        return view('auth::users.profile', compact('user'));
    }

    /**
     * به‌روزرسانی پروفایل کاربر لاگین شده
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'first_name' => 'nullable|string|max:255',
            'last_name'  => 'nullable|string|max:255',
            'mobile'     => 'nullable|unique:users,mobile,' . $user->id,
            'password'   => 'nullable|min:6',
        ]);

        $user->first_name = $request->first_name;
        $user->last_name  = $request->last_name;
        $user->mobile     = $request->mobile;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('auth::users.profile')
            ->with('success', 'Profile updated successfully.');
    }

}
