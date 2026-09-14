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
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
        <h1 style="margin: 0; font-size: 1.4rem; font-weight: 700; color: #0f172a;">Edit Project Container</h1>
        <a href="{{ route('projects.print.single', $project) }}" target="_blank" class="btn" style="padding: 0.35rem 0.65rem; font-size: 0.8rem; background: #0f172a;">
            Print Sticker
        </a>
    </div>

    <form action="{{ route('projects.update', $project) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-2">
            <label for="name">Project Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $project->name) }}" required>
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-2">
            <label for="sop_number">SOP Number</label>
            <input type="text" name="sop_number" id="sop_number" value="{{ old('sop_number', $project->sop_number) }}" required>
            @error('sop_number')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-2">
            <label for="description">Description (Optional)</label>
            <textarea name="description" id="description" rows="4">{{ old('description', $project->description) }}</textarea>
            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-top: 1.5rem; display: flex; gap: 0.5rem;">
            <button type="submit" class="btn" style="background: var(--brand-blue);">Save Changes</button>
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

