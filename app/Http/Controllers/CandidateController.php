<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Vote;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            // Admin View: Fetch all candidates
            $candidates = Candidate::all();
            return view('candidates.index', compact('candidates'));
        } else {
            // User View: Check if they voted, group candidates for the ballot
            $hasVoted = Vote::where('user_id', auth()->id())->exists();
            $groupedCandidates = Candidate::all()->groupBy('position');
            
            $votedCandidates = [];
            if ($hasVoted) {
                $voteIds = Vote::where('user_id', auth()->id())->pluck('candidate_id');
                $votedCandidates = Candidate::whereIn('id', $voteIds)->get();
            }

            return view('candidates.index', compact('groupedCandidates', 'hasVoted', 'votedCandidates'));
        }
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $request->validate(['name' => 'required', 'position' => 'required', 'partylist' => 'required']);
        Candidate::create($request->all());
        return redirect()->route('candidates.index')->with('success', 'Candidate Added.');
    }

    public function edit(Candidate $candidate)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        return view('candidates.edit', compact('candidate'));
    }

    public function update(Request $request, Candidate $candidate)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $request->validate(['name' => 'required', 'position' => 'required', 'partylist' => 'required']);
        $candidate->update($request->all());
        return redirect()->route('candidates.index')->with('success', 'Candidate Updated.');
    }

    public function destroy(Candidate $candidate)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $candidate->delete();
        return redirect()->route('candidates.index')->with('success', 'Candidate Removed.');
    }

    // NEW: Handle the voter's submission
    public function storeVote(Request $request)
    {
        if (auth()->user()->role === 'admin') abort(403, 'Admins cannot vote.');
        
        if ($request->has('votes')) {
            foreach ($request->votes as $position => $candidate_id) {
                Vote::create([
                    'user_id' => auth()->id(),
                    'candidate_id' => $candidate_id
                ]);
            }
        }
        return redirect()->route('candidates.index')->with('success', 'Your votes have been securely cast!');
    }
}