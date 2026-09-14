@extends('layouts.app')

@section('content')
<a href="{{ route('documents.index') }}" class="btn-back">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="19" y1="12" x2="5" y2="12"></line>
        <polyline points="12 19 5 12 12 5"></polyline>
    </svg>
    Back to Document Repository
</a>

<div class="card" style="max-width: 650px; margin: 0 auto;">
    <h1 style="margin: 0 0 1.25rem 0; font-size: 1.4rem; font-weight: 700; color: #0f172a;">Upload Technical Document</h1>

    <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-2">
            <label for="title">Document Title</label>
            <input id="title" name="title" type="text" value="{{ old('title') }}" placeholder="e.g. Type Test Report - 33kV Switchgear" required>
            @error('title')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="mb-2">
            <label for="project_display">Target Project / SOP Reference</label>
            <div class="autocomplete-container">
                <input type="text" id="project_display" placeholder="Type project name or SOP to search..." autocomplete="off" required>
                <input type="hidden" id="project_id" name="project_id" value="{{ old('project_id') }}">
                <div id="autocomplete_results" class="autocomplete-results"></div>
            </div>
            @error('project_id')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="mb-2">
            <label for="description">Description (Optional)</label>
            <textarea id="description" name="description" rows="3" placeholder="Additional notes or specifications...">{{ old('description') }}</textarea>
            @error('description')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="mb-2">
            <label for="pdf">Select PDF Document</label>
            <input id="pdf" name="pdf" type="file" accept="application/pdf" required>
            @error('pdf')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div style="margin-top: 1.5rem; display: flex; gap: 0.5rem;">
            <button type="submit" class="btn" style="background: var(--brand-blue);">Upload & Link Document</button>
            <a href="{{ route('documents.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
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

        // Handle browser autofill or back-button state
        window.addEventListener('load', () => {
            if (hiddenInput.value) {
                const selected = projects.find(p => p.id == hiddenInput.value);
                if (selected) searchInput.value = selected.name;
            }
        });
    </script>
@endsection
