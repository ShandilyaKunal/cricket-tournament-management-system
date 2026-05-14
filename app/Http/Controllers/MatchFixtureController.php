<?php

namespace App\Http\Controllers;

use App\Models\MatchFixture;
use App\Models\Franchise;
use App\Models\Tournament;
use Illuminate\Http\Request;

class MatchFixtureController extends Controller
{
    // 📌 Show all matches
    public function index()
    {
        $matches = MatchFixture::with(['team1','team2','tournament'])
            ->latest()
            ->get();

        return view('matches.index', compact('matches'));
    }

    // 📌 Create manual match form
    public function create()
    {
        $teams = Franchise::orderBy('name')->get();
        $tournaments = Tournament::all();

        return view('matches.create', compact('teams','tournaments'));
    }

    // 📌 Store manual match (ADMIN)
    public function store(Request $request)
    {
        $request->validate([
            'tournament_id' => 'required|exists:tournaments,id',
            'team1_id' => 'required|different:team2_id',
            'team2_id' => 'required',
            'match_date' => 'required|date',
            'venue' => 'required',
            'status' => 'nullable',
            'round' => 'required',
        ]);

        MatchFixture::create([
            'tournament_id' => $request->tournament_id,
            'team1_id' => $request->team1_id,
            'team2_id' => $request->team2_id,
            'match_date' => $request->match_date,
            'venue' => $request->venue,
            'status' => $request->status ?? 'upcoming',
            'round' => $request->round,
        ]);

        return redirect()->route('matches.index')
            ->with('success','Match Created Successfully');
    }

    // 🚀 KNOCKOUT MATCH GENERATION
    public function generateTournamentMatches($tournament_id)
    {
        $tournament = Tournament::findOrFail($tournament_id);

        // ✔ USE FRANCHISE AS TEAMS
        $teams = Franchise::orderBy('id')->get();

        $teamCount = $teams->count();

        // ❌ Validate knockout teams
        if (!in_array($teamCount, [4, 8, 16])) {
            return back()->with('error', 'Knockout requires 4, 8 or 16 teams');
        }

        // ❌ Prevent duplicate generation
        if (MatchFixture::where('tournament_id', $tournament_id)->exists()) {
            return back()->with('error', 'Matches already generated');
        }

        // =========================
        // 🟢 ROUND 1
        // =========================
        for ($i = 0; $i < $teamCount; $i += 2) {
            MatchFixture::create([
                'tournament_id' => $tournament_id,
                'team1_id' => $teams[$i]->id,
                'team2_id' => $teams[$i + 1]->id,
                'match_date' => now()->addDays(1),
                'venue' => 'Stadium',
                'status' => 'upcoming',
                'round' => $teamCount == 16 ? 'round_of_16' : 'quarterfinal',
            ]);
        }

        // =========================
        // 🟡 SEMI FINAL
        // =========================
        $semiCount = ($teamCount == 16) ? 4 : 2;

        for ($i = 0; $i < $semiCount / 2; $i++) {
            MatchFixture::create([
                'tournament_id' => $tournament_id,
                'team1_id' => null,
                'team2_id' => null,
                'match_date' => now()->addDays(5),
                'venue' => 'Stadium',
                'status' => 'upcoming',
                'round' => 'semifinal',
            ]);
        }

        // =========================
        // 🔴 FINAL
        // =========================
        MatchFixture::create([
            'tournament_id' => $tournament_id,
            'team1_id' => null,
            'team2_id' => null,
            'match_date' => now()->addDays(10),
            'venue' => 'Stadium',
            'status' => 'upcoming',
            'round' => 'final',
        ]);

        return back()->with('success', 'Knockout Tournament Generated Successfully');
    }

    // 📌 Show single match
    public function show($id)
    {
        $match = MatchFixture::with(['team1','team2','tournament'])
            ->findOrFail($id);

        return view('matches.show', compact('match'));
    }

    // 📌 Edit match
    public function edit($id)
    {
        $match = MatchFixture::findOrFail($id);
        return view('matches.edit', compact('match'));
    }

    // 📌 Update match
    public function update(Request $request, $id)
    {
        $request->validate([
            'match_date' => 'required|date',
            'venue' => 'required',
        ]);

        $match = MatchFixture::findOrFail($id);

        $match->update([
            'match_date' => $request->match_date,
            'venue' => $request->venue,
            'status' => $request->status ?? $match->status,
        ]);

        return back()->with('success','Match Updated Successfully');
    }
    public function tossUpdate(Request $request, $id)
{
    $match = MatchFixture::findOrFail($id);

    $team1 = $match->team1_id;
    $team2 = $match->team2_id;

    $tossWinner = $request->toss_winner_id;
    $decision = $request->toss_decision;

    if($decision == 'bat'){
        $batting = $tossWinner;
        $bowling = ($tossWinner == $team1) ? $team2 : $team1;
    } else {
        $bowling = $tossWinner;
        $batting = ($tossWinner == $team1) ? $team2 : $team1;
    }

    $match->update([
        'toss_winner_id' => $tossWinner,
        'toss_decision' => $decision,
        'batting_team_id' => $batting,
        'bowling_team_id' => $bowling,
        'total_overs' => $request->total_overs,
        'status' => 'live'
    ]);

    return back()->with('success','Toss Updated');
}
public function control($id)
{
    $match = MatchFixture::with('team1','team2','tossWinner','battingTeam','bowlingTeam')
                ->findOrFail($id);

    return view('matches.control', compact('match'));
}
public function updateControl(Request $request, $id)
{
    $match = MatchFixture::findOrFail($id);

    // ❌ STOP if already done
    if(!is_null($match->toss_winner_id)){
        return back()->with('error','Toss already done!');
    }

    // ✅ VALIDATION
    $request->validate([
        'toss_winner_id' => 'required|in:'.$match->team1_id.','.$match->team2_id,
        'toss_decision' => 'required|in:bat,bowl'
    ]);

    $team1 = $match->team1_id;
    $team2 = $match->team2_id;

    $tossWinner = $request->toss_winner_id;
    $decision = $request->toss_decision;

    // 🎯 LOGIC
    if($decision == 'bat'){
        $batting = $tossWinner;
        $bowling = ($tossWinner == $team1) ? $team2 : $team1;
    } else {
        $bowling = $tossWinner;
        $batting = ($tossWinner == $team1) ? $team2 : $team1;
    }

    // 🔥 SAVE
    $match->update([
        'toss_winner_id' => $tossWinner,
        'toss_decision' => $decision,
        'batting_team_id' => $batting,
        'bowling_team_id' => $bowling,
        'status' => 'live'
    ]);

    // 🔥 RELOAD RELATION
    $match->load('battingTeam','bowlingTeam');

    return back()->with('success','Toss Done & Match Started');
}

    // 📌 Delete match
    public function destroy($id)
    {
        MatchFixture::findOrFail($id)->delete();

        return back()->with('success','Match Deleted Successfully');
    }
}