@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4>My Notes</h4>
                        <a href="{{ route('notes.create') }}" class="btn btn-primary">Create New Note</a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($notes->count() > 0)
                        <div class="row">
                            @foreach($notes as $note)
                                <div class="col-md-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <h5 class="card-title">{{ $note->title }}</h5>
                                            <p class="card-text">{{ Str::limit($note->description, 150) }}</p>
                                            <p class="text-muted small">Created {{ $note->created_at->diffForHumans() }}</p>
                                        </div>
                                        <div class="card-footer">
                                            <a href="{{ route('notes.show', $note) }}" class="btn btn-sm btn-outline-primary">View</a>
                                            <a href="{{ route('notes.edit', $note) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                            <form action="{{ route('notes.destroy', $note) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Are you sure you want to delete this note?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{ $notes->links() }}
                    @else
                        <div class="text-center py-5">
                            <h5>No notes yet</h5>
                            <p>Get started by creating your first note!</p>
                            <a href="{{ route('notes.create') }}" class="btn btn-primary">Create Your First Note</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
