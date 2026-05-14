<?php

namespace App\Http\Controllers;

use App\Models\MatchFixture;
use App\Models\Score;
use App\Models\Ball;
use App\Models\MatchState;
use App\Models\Player;
use Illuminate\Http\Request;

class ScoreController extends Controller
{
    // ================================
    // 🔥 LIVE SCORE PAGE
    // ================================
    public function index($match_id)
    {
        $match = MatchFixture::with([
            'team1','team2',
            'battingTeam','bowlingTeam'
        ])->findOrFail($match_id);

        $score = Score::firstOrCreate(
            ['match_fixture_id' => $match_id],
            [
                'innings' => 1,
                'team1_runs'=>0,
                'team1_wickets'=>0,
                'team1_overs'=>'0.0',

                'team2_runs'=>0,
                'team2_wickets'=>0,
                'team2_overs'=>'0.0',

                'target'=>0,
                'winner_team_id'=>null
            ]
        );

         // 🔥 MATCH STATE
    $state = MatchState::where('match_id',$match_id)->first();

    // 🔥 PLAYERS
    $battingPlayers = Player::where('team_id',$match->batting_team_id)->get();
    $bowlingPlayers = Player::where('team_id',$match->bowling_team_id)->get();

    return view('scores.live', compact(
        'match','score','state','battingPlayers','bowlingPlayers'
    ));
    }

    // ================================
    // 🎯 BALL STORE (CORE ENGINE)
    // ================================
    public function ballStore(Request $request, $match_id)
    {
        $match = MatchFixture::findOrFail($match_id);
        $score = Score::where('match_fixture_id',$match_id)->first();

        $runs = $request->runs ?? 0;
        $isWicket = $request->is_wicket ?? 0;

        // 🎙 Commentary
        $comment = $this->commentary($runs, $isWicket);

        // 🔥 Save Ball
        Ball::create([
            'match_fixture_id'=>$match_id,
            'runs'=>$runs,
            'is_wicket'=>$isWicket,
            'commentary'=>$comment
        ]);

        // 🔢 Get Balls
        $balls = Ball::where('match_fixture_id',$match_id)->get();

        $totalBalls = $balls->count();
        $overs = floor($totalBalls/6).".".($totalBalls%6);

        // ================================
        // 🥇 FIRST INNINGS
        // ================================
        if($score->innings == 1){

            $runsTotal = $balls->sum('runs');
            $wickets = $balls->where('is_wicket',1)->count();

            $score->update([
                'team1_runs'=>$runsTotal,
                'team1_wickets'=>$wickets,
                'team1_overs'=>$overs
            ]);

            // 🛑 End of innings (10 wickets OR 20 overs)
            if($wickets >= 10 || $totalBalls >= 120){

                $score->update([
                    'innings' => 2,
                    'target' => $runsTotal + 1
                ]);

                // ❗ Clear balls for 2nd innings
                Ball::where('match_fixture_id',$match_id)->delete();
            }
        }

        // ================================
        // 🥈 SECOND INNINGS
        // ================================
        else{

            $runsTotal = $balls->sum('runs');
            $wickets = $balls->where('is_wicket',1)->count();

            $score->update([
                'team2_runs'=>$runsTotal,
                'team2_wickets'=>$wickets,
                'team2_overs'=>$overs
            ]);

            // 🎯 WIN CHECK
            if($runsTotal >= $score->target){
                $score->update([
                    'winner_team_id'=>$match->batting_team_id,
                ]);

                $match->update(['status'=>'completed']);
            }

            // 🛑 All out / overs complete
            if($wickets >= 10 || $totalBalls >= 120){

                if($runsTotal < $score->target){
                    $score->update([
                        'winner_team_id'=>$match->bowling_team_id,
                    ]);
                }

                $match->update(['status'=>'completed']);
            }
        }

        return response()->json(['success'=>true]);
    }

    // ================================
    // 🎙 COMMENTARY SYSTEM
    // ================================
    private function commentary($runs,$wicket)
    {
        if($wicket) return "🔥 OUT! Big wicket!";

        return match($runs){
            0=>"Dot ball.",
            1=>"Quick single.",
            2=>"Good running!",
            3=>"Brilliant 3 runs!",
            4=>"🔥 FOUR!",
            6=>"💥 SIX!",
            default=>"Runs scored"
        };
    }

    // ================================
    // 🔄 LIVE DATA (AJAX)
    // ================================
    public function liveData($match_id)
    {
        $score = Score::where('match_fixture_id',$match_id)->first();
        $balls = Ball::where('match_fixture_id',$match_id)->latest()->take(10)->get();
        $count = Ball::where('match_fixture_id',$match_id)->count();

        return response()->json([
            'score'=>$score,
            'balls'=>$balls,
            'count'=>$count
        ]);
    }

    // ================================
    // 📊 SCORECARD PAGE
    // ================================
    public function scorecard($match_id)
    {
        $match = MatchFixture::with('team1','team2')->findOrFail($match_id);
        $balls = Ball::where('match_fixture_id',$match_id)->get();
        $score = Score::where('match_fixture_id',$match_id)->first();

        return view('scores.scorecard',compact('match','balls','score'));
    }

    // ================================
    // 🔁 RESET MATCH
    // ================================
    public function reset($match_id)
    {
        Ball::where('match_fixture_id',$match_id)->delete();
        Score::where('match_fixture_id',$match_id)->delete();

        return back()->with('success','Match Reset Done');
    }
}