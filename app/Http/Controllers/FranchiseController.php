<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Franchise;
use Illuminate\Support\Facades\Hash;
use App\Models\MatchFixture;

class FranchiseController extends Controller
{
    //
    public function index()
{
    $franchises = Franchise::latest()->get();
    return view('franchise.index', compact('franchises'));
}
    public function create()
    {
        return view('franchise.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:franchises,email',
            'password' => 'required|min:6',
            'logo' => 'nullable|image'
        ]);

        $logoName = null;

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $logoName = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/franchises'), $logoName);
        }

        Franchise::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'logo' => $logoName,
            'status' => 'pending' // Default status
        ]);

        return back()->with('success', 'Franchise registered successfully!');
    }
    public function destroy($id)
{
    // ✅ Delete matches where franchise is team1 OR team2
    MatchFixture::where(function($q) use ($id){
        $q->where('team1_id',$id)
          ->orWhere('team2_id',$id);
    })
    ->whereIn('status', ['upcoming','live'])
    ->delete();

    // ✅ Then delete franchise
    Franchise::findOrFail($id)->delete();

    return back()->with('success', 'Franchise & related matches deleted');
}
public function approve($id)
{
    $franchise = Franchise::findOrFail($id);
    $franchise->status = 'approved';
    $franchise->save();

    return back()->with('success', 'Franchise approved successfully');
}
}