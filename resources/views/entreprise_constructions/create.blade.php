@extends('layouts.app')

@section('content')
<h1>Create Construction Company</h1>

<div class="card">
    <div class="card-body">
        <form action="{{ route('entreprise_constructions.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Company Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea class="form-control" id="address" name="address" rows="3" required>{{ old('address') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Create Company</button>
            <a href="{{ route('entreprise_constructions.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
