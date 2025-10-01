<?php

public function login(Request $request)
{
    // Validasi input
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // Cek kredensial
    if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
        $user = Auth::user();

        // Redirect berdasarkan role
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Welcome, Admin!');
        } elseif ($user->role === 'user') {
            return redirect()->route('user.dashboard')->with('success', 'Welcome, User!');
        }

        // Logout jika role tidak sesuai
        Auth::logout();
        return redirect('/login')->withErrors(['error' => 'Access denied. Role not recognized.']);
    }

    // Jika gagal, kembalikan ke form login dengan error
    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ]);
}
