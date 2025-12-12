@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4>{{ $note->title }}</h4>
                        <div>
                            <a href="{{ route('notes.edit', $note) }}" class="btn btn-outline-secondary">Edit</a>
                            <a href="{{ route('notes.index') }}" class="btn btn-outline-primary">Back to Notes</a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="mb-4">
                        <h6 class="text-muted">Description</h6>
                        <p class="lead">{{ $note->description }}</p>
                    </div>

                    <hr>

                    <div class="row text-muted small">
                        <div class="col-md-6">
                            <strong>Created:</strong> {{ $note->created_at->format('M j, Y \a\t g:i A') }}
                        </div>
                        <div class="col-md-6">
                            <strong>Last Updated:</strong> {{ $note->updated_at->format('M j, Y \a\t g:i A') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
