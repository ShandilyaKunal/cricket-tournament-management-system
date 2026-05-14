<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\Tournament;

class TeamController extends Controller
{
    //
    public function index()
    {
        $teams = Team::with('tournament')->latest()->get();
        return view('teams.index', compact('teams'));
    }

    public function create()
    {
        $tournaments = Tournament::all();
        return view('teams.create', compact('tournaments'));
    }
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'tournament_id' => 'required',
        'logo' => 'image|mimes:png,jpg,jpeg|max:2048'
    ]);

    // ✅ Get tournament
    $tournament = Tournament::find($request->tournament_id);

    // ❗ Safety check
    if (!$tournament) {
        return back()->with('error', 'Tournament not found');
    }

    // ✅ Count existing teams
    $teamCount = Team::where('tournament_id', $tournament->id)->count();

    // ✅ Check max limit
    if ($teamCount >= $tournament->max_teams) {
        return back()->with('error', 'Maximum team limit reached');
    }

    // ✅ Handle logo upload
    $logoName = null;
    if ($request->hasFile('logo')) {
        $logoName = time().'.'.$request->logo->extension();
        $request->logo->move(public_path('logos'), $logoName);
    }

    // ✅ Create team
    Team::create([
        'name' => $request->name,
        'tournament_id' => $request->tournament_id,
        'logo' => $logoName
    ]);
    

    return redirect()->route('teams.index')->with('success', 'Team Added');
}
public function destroy($id)
{
    Team::findOrFail($id)->delete();
    return back()->with('success', 'Team deleted successfully');
}
}
