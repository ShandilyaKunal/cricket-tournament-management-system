<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Player;
use App\Models\Franchise;
use Illuminate\Support\Facades\DB;

class PlayerController extends Controller
{
    //
    public function index($team_id)
    {
        $team = Franchise::findOrFail($team_id);
        $players = Player::where('team_id', $team_id)->get();

        return view('players.index', compact('team', 'players'));
    }

    public function create($team_id)
    {
        $team = Franchise::findOrFail($team_id);
        return view('players.create', compact('team'));
    }

    public function store(Request $request, $team_id)
    {
        $request->validate([
            'name' => 'required',
            'age' => 'required|integer',
            'aadhaar_number' => 'required|digits:12|unique:players,aadhaar_number',
            'mobile_number' => 'required|digits:10|unique:players,mobile_number',
            'image' => 'nullable|image',
            'description' => 'nullable'
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imagePath = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/players'), $imagePath);
        }

        Player::create([
            'team_id' => $team_id,
            'name' => $request->name,
            'age' => $request->age,
            'role' => $request->role,
            'aadhaar_number' => $request->aadhaar_number,
            'mobile_number' => $request->mobile_number,
            'description' => $request->description,
            'image' => $imagePath
        ]);

        return redirect()->route('players.index', $team_id)
            ->with('success', 'Player added successfully');
    }
    public function selectSquad($tournament_id)
    {
        $franchise_id = session('franchise_id');

        $players = Player::where('team_id', $franchise_id)->get();

        return view('players.squad', compact('players','tournament_id'));
    }
    public function saveSquad(Request $request)
{
    $request->validate([
        'players' => 'required|array|min:11|max:11'
    ]);

    $franchise_id = session('franchise_id');
    $tournament_id = $request->tournament_id;

    // ❌ Remove old squad
    DB::table('squads')
        ->where('tournament_id', $tournament_id)
        ->where('franchise_id', $franchise_id)
        ->delete();

    // ✅ Insert new squad
    foreach ($request->players as $player_id) {
        DB::table('squads')->insert([
            'tournament_id' => $tournament_id,
            'franchise_id' => $franchise_id,
            'player_id' => $player_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    return back()->with('success','✅ Squad Selected Successfully (11 Players)');
}
}
