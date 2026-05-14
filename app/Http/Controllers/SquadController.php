<?php

namespace App\Http\Controllers;

use function Symfony\Component\String\u;

use App\Models\Player;
use App\Models\Tournament;
use App\Models\MatchState;
use App\Models\MatchFixture;
use Illuminate\Http\Request;

class SquadController extends Controller
{
    //
    public function getPlayers($tournamentId)
    {
        try {

        // SAFE QUERY (NO COLUMN DEPENDENCY)
        $players = Player::all();

        return response()->json([
            'players' => $players
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'error' => $e->getMessage()
        ], 500);

    }
    }
    public function squadPage()
{
    $tournaments = Tournament::all();

    return view('players.squad', compact('tournaments'));
}
public function startMatch(Request $request, $match_id)
{
    $match = MatchFixture::findOrFail($match_id);

    // ❌ Prevent duplicate start
    $state = MatchState::where('match_id',$match_id)->first();
    if($state && $state->striker_id){
        return back()->with('error','Match already started!');
    }

    // ✅ VALIDATION
    $request->validate([
        'batting_mode' => 'required|in:1,2',
        'striker_id' => 'required|exists:players,id',
        'bowler_id' => 'required|exists:players,id',
        'non_striker_id' => 'nullable|different:striker_id'
    ]);

    // ✅ CREATE STATE
    $state = MatchState::firstOrCreate([
        'match_id'=>$match_id
    ]);

    $state->update([
        'batting_mode' => $request->batting_mode,
        'striker_id' => $request->striker_id,
        'non_striker_id' => $request->batting_mode == 2 ? $request->non_striker_id : null,
        'bowler_id' => $request->bowler_id
    ]);

    return back()->with('success','Match Started Successfully');
}
}
