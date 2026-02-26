<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Candidate;
use App\Models\Vote;
use Illuminate\Support\Facades\Auth;

class VoteController extends Controller
{
   
    public function index()
    {
        $userId = Auth::id();

      
        $alreadyVoted = Vote::where('user_id', $userId)->exists();

       
        $candidates = Candidate::all();

        return view('vote.index', compact('candidates', 'alreadyVoted'));
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
        ]);

        $userId = Auth::id();

       
        if (Vote::where('user_id', $userId)->exists()) {
            return redirect()->back()->with('error', 'You have already voted.');
        }

        Vote::create([
            'user_id' => $userId,
            'candidate_id' => $request->candidate_id,
        ]);

        return redirect()->back()->with('success', 'Your vote has been submitted successfully!');
    }
}