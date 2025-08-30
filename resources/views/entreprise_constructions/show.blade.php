@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>{{ $entrepriseConstruction->name }}</h1>
    <div>
        <a href="{{ route('entreprise_constructions.edit', $entrepriseConstruction) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('entreprise_constructions.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Company Details</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $entrepriseConstruction->name }}</p>
                <p><strong>Address:</strong> {{ $entrepriseConstruction->address }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Projects ({{ $entrepriseConstruction->projects->count() }})</h5>
            </div>
            <div class="card-body">
                @if($entrepriseConstruction->projects->count() > 0)
                    <ul class="list-group">
                        @foreach($entrepriseConstruction->projects as $project)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $project->project_name }}</strong><br>
                                <small>Client: {{ $project->client->name }}</small>
                            </div>
                            <span class="badge bg-primary">${{ number_format($project->budget, 2) }}</span>
                        </li>
                        @endforeach
                    </ul>
                @else
                    <p>No projects assigned yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
