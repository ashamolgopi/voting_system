@extends('layouts.auth')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow">
             <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Vote for Your Candidate</h4>

        <form action="{{ route('logout') }}" method="POST" class="mb-0">
            @csrf
            <button type="submit" class="btn btn-sm btn-danger">
                Logout
            </button>
        </form>
    </div>

            

            <div class="card-body">

                {{-- Success message --}}
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Error message --}}
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Already voted --}}
                @if($alreadyVoted)
                    <div class="alert alert-info text-center">
                        You have already voted. Thank you!
                    </div>
                @else

                    @if($candidates->count() > 0)
                        <form method="POST" action="{{ route('vote.store') }}">
                            @csrf

                            @foreach($candidates as $candidate)
                                <div class="form-check mb-3">
                                    <input class="form-check-input"
                                           type="radio"
                                           name="candidate_id"
                                           value="{{ $candidate->id }}"
                                           id="candidate{{ $candidate->id }}">

                                    <label class="form-check-label" for="candidate{{ $candidate->id }}">
                                        <strong>{{ $candidate->name }}</strong>
                                        <span class="text-muted">({{ $candidate->party }})</span>
                                    </label>
                                </div>
                            @endforeach

                            @error('candidate_id')
                                <div class="text-danger mb-2">{{ $message }}</div>
                            @enderror

                            <button type="submit" class="btn btn-primary btn-block mt-3">
                                Submit Vote
                            </button>
                        </form>
                    @else
                        <div class="alert alert-warning text-center">
                            No candidates available.
                        </div>
                    @endif

                @endif
            </div>
        </div>

    </div>
</div>
@endsection