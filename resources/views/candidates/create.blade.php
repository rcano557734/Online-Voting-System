@extends('layouts.app')

@section('content')
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 500px;">
        <div class="header-blue rounded-top">
            Register New Candidate
        </div>
        <div class="card-body border border-top-0">
            <form action="{{ route('candidates.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="fw-bold">Candidate Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Position (e.g. President)</label>
                    <input type="text" name="position" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Party List</label>
                    <input type="text" name="partylist" class="form-control" required>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('candidates.index') }}" class="btn btn-secondary fw-bold w-50">Cancel</a>
                    <button type="submit" class="btn btn-primary fw-bold w-50">Save Candidate</button>
                </div>
            </form>
        </div>
    </div>
@endsection