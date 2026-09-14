@extends('layouts.app')

@section('content')
<a href="{{ route('projects.index') }}" class="btn-back">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="19" y1="12" x2="5" y2="12"></line>
        <polyline points="12 19 5 12 12 5"></polyline>
    </svg>
    Back to Projects Directory
</a>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h1 style="margin: 0 0 1.25rem 0; font-size: 1.4rem; font-weight: 700; color: #0f172a;">New Project Container</h1>

    <form action="{{ route('projects.store') }}" method="POST">
        @csrf

        <div class="mb-2">
            <label for="name">Project Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="e.g. Adex Central Substation 33kV" required>
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-2">
            <label for="sop_number">SOP Number</label>
            <input type="text" name="sop_number" id="sop_number" value="{{ old('sop_number') }}" placeholder="e.g. SOP-2024-089" required>
            @error('sop_number')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-2">
            <label for="description">Description (Optional)</label>
            <textarea name="description" id="description" rows="4" placeholder="Brief notes or specifications for this project container...">{{ old('description') }}</textarea>
            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-top: 1.5rem; display: flex; gap: 0.5rem;">
            <button type="submit" class="btn" style="background: var(--brand-blue);">Save Project Container</button>
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

