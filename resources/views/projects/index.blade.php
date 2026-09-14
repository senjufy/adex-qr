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
    .erp-table-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .table-top-bar {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fafafa;
    }
    .table-top-bar span {
        font-size: 0.88rem;
        font-weight: 700;
        color: #0f172a;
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
    .doc-count {
        color: #0f172a;
        font-weight: 700;
        font-size: 0.88rem;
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
        width: 72px;
        height: 72px;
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
        <h1>Projects Directory</h1>
        <p>Manage project containers, technical specifications, and physical QR codes.</p>
    </div>
    <div>
        <a class="btn" href="{{ route('projects.create') }}" style="background: var(--brand-blue); padding: 0.45rem 0.85rem; font-size: 0.86rem; white-space: nowrap;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            + New Project
        </a>
    </div>
</div>

<div class="erp-table-card">
    <div class="table-top-bar">
        <span>Total Records: {{ $projects->total() }}</span>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 90px; text-align: center;">QR Code</th>
                <th>Project Name</th>
                <th>SOP Reference</th>
                <th>Description</th>
                <th>Documents</th>
                <th style="text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($projects as $project)
                <tr>
                    <td style="text-align: center; vertical-align: middle;">
                        <a href="{{ route('projects.qr', ['project' => $project->id, 'size' => 600]) }}" target="_blank" class="qr-thumb-box" title="Click to view full size QR code">
                            <img
                                src="{{ route('projects.qr', ['project' => $project->id, 'size' => 180]) }}"
                                alt="QR {{ $project->slug }}"
                            >
                        </a>
                    </td>
                    <td>
                        <span style="font-weight: 700; color: #0f172a; font-size: 0.98rem;">
                            {{ $project->name }}
                        </span>
                    </td>
                    <td>
                        <span class="sop-tag">{{ $project->sop_number ?: 'N/A' }}</span>
                    </td>
                    <td style="color: #475569; font-size: 0.88rem; max-width: 250px;">
                        {{ $project->description ? Str::limit($project->description, 65) : '—' }}
                    </td>
                    <td>
                        <span class="doc-count">
                            {{ $project->documents_count }} {{ Str::plural('file', $project->documents_count) }}
                        </span>
                    </td>
                    <td style="text-align: right;">
                        <div style="display: inline-flex; gap: 0.4rem;">
                            <a href="{{ route('projects.print.single', $project) }}" target="_blank" class="btn" style="padding: 0.4rem 0.75rem; font-size: 0.82rem; background: #0f172a;" title="Print QR Sticker (100x150mm)">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                                    <rect x="6" y="14" width="12" height="8"></rect>
                                </svg>
                                Print Sticker
                            </a>
                            <a href="{{ route('project.show', $project->slug) }}" target="_blank" class="btn btn-secondary" style="padding: 0.4rem 0.75rem; font-size: 0.82rem; background: #475569;" title="View Landing Page">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                    <polyline points="15 3 21 3 21 9"></polyline>
                                    <line x1="10" y1="14" x2="21" y2="3"></line>
                                </svg>
                                Landing
                            </a>
                            <a href="{{ route('projects.edit', $project) }}" class="btn" style="padding: 0.4rem 0.75rem; font-size: 0.82rem; background: var(--brand-blue);">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                </svg>
                                Edit
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding: 3rem 1.5rem; text-align: center; color: #475569;">
                        <p style="margin: 0 0 0.75rem 0; font-weight: 500;">No projects found in directory.</p>
                        <a href="{{ route('projects.create') }}" class="btn" style="background: var(--brand-blue); font-size: 0.85rem;">Create Your First Project</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($projects->hasPages())
        <div style="padding: 1rem 1.25rem; border-top: 1px solid var(--border-color);">
            {{ $projects->links() }}
        </div>
    @endif
</div>
@endsection
