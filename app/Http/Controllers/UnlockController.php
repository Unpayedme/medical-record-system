<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UnlockController extends Controller
{
    public function show(Request $request)
    {
        // If already logged in, redirect to dashboard
        if ($request->session()->get('unlocked', false)) {
            return redirect()->route('dashboard');
        }
        return view('auth.password');
    }

    public function unlock(Request $request)
    {
        $request->validate(['system_password' => 'required|string']);
        $password = $request->input('system_password');
        if ($password === env('SYSTEM_PASSWORD', 'clinic123')) {
            $request->session()->put('unlocked', true);
            return redirect()->route('dashboard');
        }
        return back()->withErrors(['system_password' => 'Incorrect password'])->withInput();
    }

    public function logout(Request $request)
    {
        $request->session()->forget('unlocked');
        return redirect()->route('unlock.form');
    }
}
