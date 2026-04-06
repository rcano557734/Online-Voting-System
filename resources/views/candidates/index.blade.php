@extends('layouts.app')

@section('content')
    @if(session('success'))
        <div class="alert alert-success fw-bold text-center">{{ session('success') }}</div>
    @endif

    @if(auth()->user()->role === 'admin')
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="m-0 fw-bold">Manage Election</h3>
            <a href="{{ route('candidates.create') }}" class="btn btn-primary fw-bold">+ Add New Candidate</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="header-green rounded-top d-flex justify-content-between align-items-center">
                <span>Official Candidates List</span>
            </div>
            <div class="card-body p-0 border border-top-0">
                <table class="table table-hover m-0">
                    <thead class="table-dark-header">
                        <tr>
                            <th>Name</th>
                            <th>Position</th>
                            <th>Party List</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($candidates as $candidate)
                            <tr>
                                <td class="align-middle">{{ $candidate->name }}</td>
                                <td class="align-middle">{{ $candidate->position }}</td>
                                <td class="align-middle">{{ $candidate->partylist }}</td>
                                <td class="align-middle">
                                    <a href="{{ route('candidates.edit', $candidate->id) }}" class="btn btn-yellow btn-sm">Edit</a>
                                    <form action="{{ route('candidates.destroy', $candidate->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete candidate?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-red btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">No candidates found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @else
        @if($hasVoted)
            <div class="card border-success mx-auto shadow-sm" style="max-width: 600px;">
                <div class="card-header bg-success text-white text-center fw-bold fs-5">Vote Successfully Cast ✓</div>
                <div class="card-body">
                    <p class="text-center text-muted">Below is a record of your votes.</p>
                    <ul class="list-group">
                        @foreach($votedCandidates as $candidate)
                            <li class="list-group-item">
                                <span class="badge bg-primary me-2">{{ $candidate->position }}</span> 
                                <strong>{{ $candidate->name }}</strong>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @else
            <div class="card border-primary mx-auto shadow-sm" style="max-width: 700px;">
                <div class="header-blue text-center fs-5">Official Election Ballot</div>
                <div class="card-body bg-light">
                    <form action="{{ route('vote.store') }}" method="POST" onsubmit="return confirm('Cast these votes permanently?');">
                        @csrf
                        @foreach($groupedCandidates as $position => $candidates)
                            <div class="card mb-4 border-primary">
                                <div class="card-header bg-primary bg-opacity-10 text-primary fw-bold text-uppercase">
                                    Vote for {{ $position }}
                                </div>
                                <div class="card-body p-3">
                                    @foreach($candidates as $candidate)
                                        <div class="form-check p-3 border rounded mb-2 bg-white" style="cursor:pointer;" onclick="document.getElementById('cand_{{ $candidate->id }}').checked = true;">
                                            <input class="form-check-input ms-1" type="radio" name="votes[{{ $position }}]" id="cand_{{ $candidate->id }}" value="{{ $candidate->id }}" required>
                                            <label class="form-check-label ms-3 w-100" style="cursor:pointer;" for="cand_{{ $candidate->id }}">
                                                <span class="fw-bold fs-5">{{ $candidate->name }}</span><br>
                                                <span class="text-muted">{{ $candidate->partylist }}</span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                        <button type="submit" class="btn btn-success w-100 fw-bold py-3 fs-5">Submit Ballot</button>
                    </form>
                </div>
            </div>
        @endif
    @endif
@endsection