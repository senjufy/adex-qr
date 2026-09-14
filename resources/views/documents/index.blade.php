@extends('layouts.app')

@section('content')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--border-color);
    }
    .page-header-title h1 {
        margin: 0 0 0.2rem 0;
        font-size: 1.6rem;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.02em;
    }
    .page-header-title p {
        margin: 0;
        color: #334155;
        font-size: 0.92rem;
    }
    .project-doc-group {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 1.5rem;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .project-group-header {
        padding: 1rem 1.25rem;
        background: #fafafa;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.85rem;
    }
    .project-info-side {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .qr-thumb-box {
        display: inline-block;
        border-radius: 8px;
        border: 1.5px solid #cbd5e1;
        background: #fff;
        padding: 4px;
        transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .qr-thumb-box:hover {
        transform: scale(1.05);
        border-color: var(--brand-blue);
        box-shadow: 0 4px 10px rgba(38, 136, 192, 0.2);
    }
    .qr-thumb-box img {
        display: block;
        width: 110px;
        height: 110px;
    }
    .sop-tag {
        background: #f1f5f9;
        color: #0f172a;
        padding: 0.2rem 0.55rem;
        border-radius: 4px;
        font-size: 0.82rem;
        font-weight: 700;
        border: 1px solid #e2e8f0;
        display: inline-block;
    }
    .doc-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        background: #f1f5f9;
        color: #0f172a;
        padding: 0.25rem 0.6rem;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 700;
        border: 1px solid #cbd5e1;
    }
    .file-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.82rem;
        color: #475569;
        font-weight: 600;
    }
</style>

<a href="{{ route('home') }}" class="btn-back">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="19" y1="12" x2="5" y2="12"></line>
        <polyline points="12 19 5 12 12 5"></polyline>
    </svg>
    Back to Dashboard
</a>

<div class="page-header">
    <div class="page-header-title">
        <h1>Document Repository</h1>
        <p>Browse and manage technical PDF test reports organized by project container.</p>
    </div>
    <div>
        <a class="btn" href="{{ route('documents.create') }}" style="background: var(--brand-blue); padding: 0.45rem 0.85rem; font-size: 0.86rem; white-space: nowrap;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="17 8 12 3 7 8"></polyline>
                <line x1="12" y1="3" x2="12" y2="15"></line>
            </svg>
            + Upload Document
        </a>
    </div>
</div>

@forelse ($projects as $project)
    <div class="project-doc-group">
        <!-- Project Container Header -->
        <div class="project-group-header">
            <div class="project-info-side">
                <a href="{{ route('projects.qr', ['project' => $project->id, 'size' => 600]) }}" target="_blank" class="qr-thumb-box" title="Click to view full size QR code">
                    <img
                        src="{{ route('projects.qr', ['project' => $project->id, 'size' => 260]) }}"
                        alt="QR {{ $project->slug }}"
                    >
                </a>
                <div>
                    <div style="display: flex; align-items: center; gap: 0.6rem; flex-wrap: wrap; margin-bottom: 0.25rem;">
                        <span style="font-size: 1.1rem; font-weight: 700; color: #0f172a;">
                            {{ $project->name }}
                        </span>
                        <span class="sop-tag">{{ $project->sop_number ?: 'N/A' }}</span>
                        <span class="doc-badge">
                            {{ $project->documents->count() }} {{ Str::plural('file', $project->documents->count()) }}
                        </span>
                    </div>
                    @if($project->description)
                        <div style="font-size: 0.86rem; color: #475569;">
                            {{ Str::limit($project->description, 100) }}
                        </div>
                    @endif
                </div>
            </div>
            <div style="display: inline-flex; gap: 0.4rem;">
                <a href="{{ route('projects.print.single', $project) }}" target="_blank" class="btn" style="padding: 0.35rem 0.65rem; font-size: 0.78rem; background: #0f172a;" title="Print QR Sticker (100x150mm)">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                    </svg>
                    Print Sticker
                </a>
                <a href="{{ route('project.show', $project->slug) }}" target="_blank" class="btn btn-secondary" style="padding: 0.35rem 0.65rem; font-size: 0.78rem; background: #475569;" title="View Landing Page">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                        <polyline points="15 3 21 3 21 9"></polyline>
                        <line x1="10" y1="14" x2="21" y2="3"></line>
                    </svg>
                    Landing
                </a>
                <a href="{{ route('projects.edit', $project) }}" class="btn" style="padding: 0.35rem 0.65rem; font-size: 0.78rem; background: var(--brand-blue);">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                    Edit Project
                </a>
            </div>
        </div>

        <!-- Attached Documents Table -->
        <table>
            <thead>
                <tr>
                    <th>Document Title</th>
                    <th>File Specifications</th>
                    <th>Uploaded</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($project->documents as $document)
                    <tr>
                        <td>
                            <div style="font-weight: 700; color: #0f172a; font-size: 0.94rem;">{{ $document->title }}</div>
                            <div style="color: #64748b; font-size: 0.8rem; margin-top: 2px;">Route Slug: {{ $document->slug }}</div>
                        </td>
                        <td>
                            <div class="file-pill">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #ef4444;">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                </svg>
                                <span>PDF &bull; {{ number_format($document->current_file_size / 1024, 1) }} KB</span>
                            </div>
                        </td>
                        <td style="color: #475569; font-size: 0.85rem; font-weight: 500;">
                            {{ $document->created_at ? $document->created_at->format('M d, Y') : '—' }}
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 0.4rem;">
                                <a href="{{ route('scan.show', $document->slug) }}" target="_blank" rel="noopener" class="btn btn-secondary" style="padding: 0.35rem 0.65rem; font-size: 0.78rem; background: #475569;" title="View Public Document File">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    View PDF
                                </a>
                                <a href="{{ route('documents.edit', $document) }}" class="btn" style="padding: 0.35rem 0.65rem; font-size: 0.78rem; background: var(--brand-blue);">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                    Edit
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@empty
    <div class="card" style="text-align: center; padding: 3.5rem 1.5rem; color: #475569;">
        <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 0.75rem; color: #94a3b8;">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
            <line x1="16" y1="13" x2="8" y2="13"></line>
            <line x1="16" y1="17" x2="8" y2="17"></line>
        </svg>
        <p style="margin: 0 0 1rem 0; font-weight: 500; font-size: 1rem;">No technical documents uploaded yet.</p>
        <a href="{{ route('documents.create') }}" class="btn" style="background: var(--brand-blue); font-size: 0.88rem;">+ Upload Your First Document</a>
    </div>
@endforelse
@endsection

