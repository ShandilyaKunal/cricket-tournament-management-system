<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Franchise;
use Illuminate\Support\Facades\Hash;

class FranchiseAuthController extends Controller
{
    //
    public function showLogin()
    {
        return view('franchise.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $franchise = Franchise::where('email', $request->email)->first();
        // 🔥 APPROVAL CHECK
        if ($franchise->status !== 'approved') {
            return back()->with('error', 'Wait for admin approval');
        }

        if ($franchise && Hash::check($request->password, $franchise->password)) {

            session([
                'franchise_id' => $franchise->id,
                'franchise_name' => $franchise->name
            ]);

            return redirect('/')
                ->with('success', 'Login successful');
        }

        return back()->with('error', 'Invalid email or password');
    }

    public function dashboard()
    {
        if (!session()->has('franchise_id')) {
        return redirect('/franchise/login');
    }

    $franchise = Franchise::find(session('franchise_id'));

    return view('franchise.dashboard', compact('franchise'));
    }

    public function logout()
    {
        session()->forget('franchise_id');
        session()->forget('franchise_name');

        return redirect('/')
            ->with('success', 'Logged out successfully');
            }
}
