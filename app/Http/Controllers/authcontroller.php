<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Show login page
     */
    public function showLoginForm()
    {
        return view('login');
    }

    /**
     * Handle login request
     */
public function login(Request $request)
{
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required'
    ]);

    $user = \App\Models\User::where('email', $credentials['email'])->first();

    if (!$user || !Hash::check($credentials['password'], $user->password)) {
        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ]);
    }

    if ($user->status !== 'active') {
        return back()->with('error', 'Your account is blocked.');
    }

    Auth::login($user);
    $request->session()->regenerate();

    return redirect()->route('home');
}


    /**
     * Show registration page
     */
    public function showRegisterForm()
    {
        return view('sign-up');
    }

    /**
     * Handle user registration
     */
  public function register(Request $request)
{
    $validated = $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
        'role'     => 'required|in:super_admin,editor',
     
    ]);

    $user = User::create([
        'name'     => $validated['name'],
        'email'    => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role'     => $validated['role'],
        'status'   => 'active', 
    ]);

    Auth::login($user);

   return redirect()->route('admin.index')->with('success', 'User registered successfully.');

}


public function edit($id)
{
    $user = User::findOrFail($id);
    return view('edit_user', compact('user'));
}
    /**
     * Logout user
     */


    public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'role' => 'required|in:super_admin,editor',
        'status' => 'required|in:active,inactive', 
    ]);

    $user->name = $validated['name'];
    $user->email = $validated['email'];
    $user->role = $validated['role'];
    $user->status = $validated['status'];

    if (!empty($validated['password'])) {
        $user->password = Hash::make($validated['password']);
    }

    $user->save();

    return redirect()->route('admin.index')->with('success', 'User updated successfully.');
}


    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Show password change form
     */
  public function index()
{
    $users = User::all(); 
    return view('show_admins', compact('users'));
}



public function destroy($id)
{
    $user = User::findOrFail($id);

    // Optional: Don't allow deleting self
    if (auth()->id() == $user->id) {
        return redirect()->back()->with('error', 'You cannot delete your own account.');
    }

    $user->delete();

    return redirect()->route('admin.index')->with('success', 'User deleted successfully.');
}



public function toggleStatus($id)
{
    $user = User::findOrFail($id);
    $user->status = $user->status === 'active' ? 'inactive' : 'active';
    $user->save();

    return back()->with('success', 'User status updated successfully.');
}

    /**
     * Handle password change
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed'
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Current password does not match.']);
        }

        Auth::user()->update([
            'password' => Hash::make($request->new_password)
        ]);

        return back()->with('success', 'Password changed successfully!');
    }
}
