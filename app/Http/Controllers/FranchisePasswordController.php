<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FranchisePasswordController extends Controller
{
    //
    public function sendReset(Request $request)
{
    $request->validate(['email' => 'required|email']);

    $franchise = \App\Models\Franchise::where('email', $request->email)->first();

    if (!$franchise) {
        return back()->with('error', 'Email not found');
    }

    session(['reset_email' => $request->email]);

    return redirect('/franchise/reset-password');
}
public function updatePassword(Request $request)
{
    $request->validate([
        'password' => 'required|min:6|confirmed'
    ]);

    $email = session('reset_email');

    $franchise = \App\Models\Franchise::where('email', $email)->first();

    $franchise->update([
        'password' => bcrypt($request->password)
    ]);

    session()->forget('reset_email');

    return redirect('/franchise/login')->with('success', 'Password updated');
}
}
