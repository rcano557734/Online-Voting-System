@extends('layouts.app')

@section('content')
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 500px;">
        <div class="header-blue rounded-top bg-warning text-dark">
            Update Candidate Information
        </div>
        <div class="card-body border border-top-0">
            <form action="{{ route('candidates.update', $candidate->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="fw-bold">Candidate Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $candidate->name }}" required>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Position</label>
                    <input type="text" name="position" class="form-control" value="{{ $candidate->position }}" required>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Party List</label>
                    <input type="text" name="partylist" class="form-control" value="{{ $candidate->partylist }}" required>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('candidates.index') }}" class="btn btn-secondary fw-bold w-50">Cancel</a>
                    <button type="submit" class="btn btn-warning fw-bold w-50 text-dark">Update Candidate</button>
                </div>
            </form>
        </div>
    </div>
@endsection