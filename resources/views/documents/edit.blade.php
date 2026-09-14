@extends('layouts.app')

@section('content')
<a href="{{ route('documents.index') }}" class="btn-back">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="19" y1="12" x2="5" y2="12"></line>
        <polyline points="12 19 5 12 12 5"></polyline>
    </svg>
    Back to Document Repository
</a>

<div class="card mb-2" style="max-width: 650px; margin: 0 auto 1.5rem auto;">
    <h1 style="margin: 0 0 0.25rem 0; font-size: 1.4rem; font-weight: 700; color: #0f172a;">Edit Document Information</h1>
    <div style="color: #64748b; font-size: 0.85rem; margin-bottom: 1.25rem;">Internal Slug: <strong style="color: #0f172a;">{{ $document->slug }}</strong></div>

    <form method="POST" action="{{ route('documents.update', $document) }}">
        @csrf
        @method('PUT')

        <div class="mb-2">
            <label for="title">Document Title</label>
            <input id="title" name="title" type="text" value="{{ old('title', $document->title) }}" required>
            @error('title')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="mb-2">
            <label for="project_display">Target Project / SOP Reference</label>
            <div class="autocomplete-container">
                <input type="text" id="project_display" placeholder="Search by SOP or Name..." autocomplete="off" required>
                <input type="hidden" id="project_id" name="project_id" value="{{ old('project_id', $document->project_id) }}">
                <div id="autocomplete_results" class="autocomplete-results"></div>
            </div>
            @error('project_id')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="mb-2">
            <label for="description">Description (Optional)</label>
            <textarea id="description" name="description" rows="3">{{ old('description', $document->description) }}</textarea>
            @error('description')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div style="margin-top: 1.5rem; display: flex; gap: 0.5rem;">
            <button type="submit" class="btn" style="background: var(--brand-blue);">Save Changes</button>
            <a class="btn btn-secondary" href="{{ route('scan.show', $document->slug) }}" target="_blank" rel="noopener">View PDF</a>
            <a href="{{ route('documents.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<div class="card" style="max-width: 650px; margin: 0 auto;">
    <h2 style="margin: 0 0 0.5rem 0; font-size: 1.15rem; font-weight: 700; color: #0f172a;">File Status & Archive</h2>
    <p style="color: #64748b; font-size: 0.88rem; margin-bottom: 0.85rem;">File deletion is restricted to preserve physical QR code validity in the field.</p>
    <div class="mb-2" style="font-size: 0.9rem; color: #334155;">
        <strong>Attached File:</strong> {{ basename($document->current_file_path) }} ({{ number_format($document->current_file_size / 1024, 1) }} KB)
    </div>
    <div style="display: flex; align-items: center; gap: 0.5rem;">
        <button type="button" class="btn btn-danger" disabled>Delete Document</button>
        <span style="color: #94a3b8; font-size: 0.8rem;">(Contact Software Dept)</span>
    </div>
</div>

    <script>
        const projects = @json($projects);
        const searchInput = document.getElementById('project_display');
        const hiddenInput = document.getElementById('project_id');
        const resultsBox = document.getElementById('autocomplete_results');

        searchInput.addEventListener('input', function() {
            const val = this.value.toLowerCase();
            resultsBox.innerHTML = '';
            
            if (!val) {
                resultsBox.style.display = 'none';
                return;
            }

            const filtered = projects.filter(p => 
                p.name.toLowerCase().includes(val) || 
                p.sop_number.toLowerCase().includes(val)
            );

            if (filtered.length > 0) {
                filtered.forEach(p => {
                    const div = document.createElement('div');
                    div.className = 'autocomplete-item';
                    div.innerHTML = `<span class="sop-tag">${p.sop_number}</span> ${p.name}`;
                    div.onclick = function() {
                        searchInput.value = p.name;
                        hiddenInput.value = p.id;
                        resultsBox.style.display = 'none';
                    };
                    resultsBox.appendChild(div);
                });
                resultsBox.style.display = 'block';
            } else {
                resultsBox.style.display = 'none';
            }
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target !== searchInput) {
                resultsBox.style.display = 'none';
            }
        });

        // Initialize state on load
        window.addEventListener('load', () => {
            if (hiddenInput.value) {
                const selected = projects.find(p => p.id == hiddenInput.value);
                if (selected) searchInput.value = selected.name;
            }
        });
    </script>
@endsection
