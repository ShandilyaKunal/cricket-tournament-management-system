<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tournament;
use App\Models\MatchFixture;
use Illuminate\Support\Facades\DB;

class TournamentController extends Controller
{
    // Show all tournaments
    public function index()
    {
        $tournaments = Tournament::latest()->get();
        return view('tournaments.index', compact('tournaments'));
    }
    // Show form
    public function create()
    {
        return view('tournaments.create');
    }

    // Store data
    public function store(Request $request)
    {
        $request->validate([
        'name' => 'required',
        'location' => 'required',
        'max_teams' => 'required|integer',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after:start_date',
        'format' => 'required'
    ]);

        Tournament::create($request->all());

        return redirect()->route('tournaments.index')->with('success','Tournament Created');
    }
    public function join(Request $request)
{
    $team_id = session('franchise_id'); // franchise = team
    $tournament_id = $request->tournament_id;

    // ❌ Check already joined
    $exists = DB::table('tournament_team')
        ->where('team_id', $team_id)
        ->where('tournament_id', $tournament_id)
        ->exists();

    if($exists){
        return back()->with('error','Already joined this tournament');
    }

    // ✅ Check max team limit
    $tournament = Tournament::find($tournament_id);

    $teamCount = DB::table('tournament_team')
        ->where('tournament_id', $tournament_id)
        ->count();

    if($teamCount >= $tournament->max_teams){
        return back()->with('error','Tournament full');
    }

    // ✅ Insert
    DB::table('tournament_team')->insert([
        'team_id' => $team_id,
        'tournament_id' => $tournament_id,
        'created_at' => now(),
        'updated_at' => now()
    ]);

    return back()->with('success','Joined tournament successfully');
}
public function destroy($id)
{
    // Pehle matches delete
    MatchFixture::where('tournament_id', $id)->delete();

    // Fir tournament delete
    Tournament::findOrFail($id)->delete();

    return back()->with('success', 'Tournament & matches deleted');
}
}
