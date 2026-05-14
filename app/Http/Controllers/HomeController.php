<?php

namespace App\Http\Controllers;
use App\Models\MatchFixture;
use App\Models\Tournament;
use App\Models\Franchise;

use Illuminate\Http\Request;

class HomeController extends Controller
{
public function index()
{
    $pendingFranchises = Franchise::where('status', 'pending')->latest()->get();
    // 🏆 Tournaments
        $tournaments = Tournament::latest()->get();

        // 📅 Upcoming Matches
        $upcomingMatches = MatchFixture::with('team1','team2')
            ->where('status', 'upcoming')
            ->orderBy('match_date', 'asc')
            ->get();

        // 🔴 Live Matches
        $liveMatches = MatchFixture::with('team1','team2','score')
            ->where('status', 'live')
            ->get();
        //Players squad
        $franchises = Franchise::with('players')->get();

        // ✅ Completed Matches
        $completedMatches = MatchFixture::with('team1','team2','score')
            ->where('status', 'completed')
            ->get();
            return view('welcome', compact(
            'tournaments', // ✅ ADD THIS
            'upcomingMatches',
            'liveMatches',
            'completedMatches',
            'franchises',
            'pendingFranchises'
        ));
}
}
