@extends('layouts.app')

@section('content')
<style>
    .erp-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--border-color);
    }
    .erp-header-title h1 {
        margin: 0 0 0.2rem 0;
        font-size: 1.6rem;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.02em;
    }
    .erp-header-title p {
        margin: 0;
        color: #334155;
        font-size: 0.92rem;
    }
    .system-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.4rem 0.85rem;
        border-radius: 9999px;
        font-size: 0.82rem;
        font-weight: 600;
        background: #f0fdf4;
        color: #166534;
        border: 1px solid #bbf7d0;
    }
    .system-status-pill.warning {
        background: #fef2f2;
        color: #991b1b;
        border-color: #fecaca;
    }

    /* ERP Module Cards Grid */
    .erp-cards-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1.25rem;
        margin-bottom: 2.25rem;
    }
    @media (max-width: 992px) {
        .erp-cards-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 580px) {
        .erp-cards-grid {
            grid-template-columns: 1fr;
        }
    }
    .erp-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.6rem 1.4rem;
        min-height: 200px;
        text-decoration: none;
        color: #0f172a;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
        transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
        position: relative;
    }
    .erp-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px -4px rgba(15, 23, 42, 0.1);
        border-color: var(--brand-blue);
    }
    .erp-card-header {
        display: flex;
        align-items: center;
        gap: 0.95rem;
        margin-bottom: 0.85rem;
    }
    .erp-card-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        background: #f1f5f9;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .erp-card-title {
        margin: 0;
        font-size: 1.15rem;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.01em;
    }
    .erp-card-desc {
        margin: 0 0 1.25rem 0;
        font-size: 0.88rem;
        color: #475569;
        line-height: 1.5;
    }
    .erp-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 1rem;
        border-top: 1px solid #f1f5f9;
        font-size: 0.88rem;
        font-weight: 700;
        color: #0f172a;
    }
    .erp-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.65rem;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 700;
        background: #f1f5f9;
        color: #0f172a;
        border: 1px solid #cbd5e1;
    }

    /* Section & Table Styles */
    .section-title-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.85rem;
    }
    .section-title-bar h2 {
        font-size: 1.15rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }
    .section-title-bar a {
        font-size: 0.88rem;
        font-weight: 700;
        color: #0f172a;
        text-decoration: underline;
    }
    .section-title-bar a:hover {
        color: #334155;
    }
    .erp-table-container {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .sop-tag {
        background: #f1f5f9;
        color: #0f172a;
        padding: 0.2rem 0.55rem;
        border-radius: 4px;
        font-size: 0.82rem;
        font-weight: 700;
        border: 1px solid #e2e8f0;
    }
    .doc-count {
        color: #0f172a;
        font-weight: 700;
        font-size: 0.88rem;
    }
</style>

@if(!$health['is_healthy'])
    <div style="background: #fee2e2; border: 2px solid #ef4444; color: #991b1b; padding: 1rem 1.25rem; border-radius: 10px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
            <line x1="12" y1="9" x2="12" y2="13"></line>
            <line x1="12" y1="17" x2="12.01" y2="17"></line>
        </svg>
        <div>
            <strong style="display: block; font-size: 1rem;">CRITICAL: Route Integrity Failure</strong>
            <span style="font-size: 0.88rem;">Permanent QR scan routes have changed. Physical QR labels deployed in the field may fail to resolve!</span>
        </div>
    </div>
@endif

<!-- ERP Header -->
<div class="erp-header">
    <div class="erp-header-title">
        <h1>Adex QR Operations Portal</h1>
        <p>Industrial documentation management and physical QR code deployment.</p>
    </div>
    <div>
        @if($health['is_healthy'])
            <div class="system-status-pill" title="Permanent QR routing verified operational.">
                <span style="color: #16a34a; font-size: 0.9rem;">●</span> QR Routes Safe & Active
            </div>
        @else
            <div class="system-status-pill warning" title="Routing check mismatch detected.">
                <span>⚠️</span> Route Mismatch Warning
            </div>
        @endif
    </div>
</div>

<!-- 4 ERP Action Modules Grid -->
<div class="erp-cards-grid">
    <a href="{{ route('projects.index') }}" class="erp-card">
        <div>
            <div class="erp-card-header">
                <div class="erp-card-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"></path>
                        <path d="M8 10h8"></path>
                        <path d="M8 14h5"></path>
                    </svg>
                </div>
                <h3 class="erp-card-title">Projects Directory</h3>
            </div>
            <p class="erp-card-desc">Browse and search all project containers, inspect QR codes, and view documentation.</p>
        </div>
        <div class="erp-card-footer">
            <span class="erp-badge">{{ $totalProjects }} {{ Str::plural('Project', $totalProjects) }}</span>
            <span>Open &rarr;</span>
        </div>
    </a>

    <a href="{{ route('projects.create') }}" class="erp-card">
        <div>
            <div class="erp-card-header">
                <div class="erp-card-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="16"></line>
                        <line x1="8" y1="12" x2="16" y2="12"></line>
                    </svg>
                </div>
                <h3 class="erp-card-title">Create Project</h3>
            </div>
            <p class="erp-card-desc">Register a new project container, assign an SOP reference, and auto-generate its QR code.</p>
        </div>
        <div class="erp-card-footer">
            <span style="font-weight: 600; color: #475569; font-size: 0.8rem;">New Container</span>
            <span>Launch &rarr;</span>
        </div>
    </a>

    <a href="{{ route('documents.index') }}" class="erp-card">
        <div>
            <div class="erp-card-header">
                <div class="erp-card-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                    </svg>
                </div>
                <h3 class="erp-card-title">Document Repository</h3>
            </div>
            <p class="erp-card-desc">Access and search all uploaded technical PDF test reports and project specifications.</p>
        </div>
        <div class="erp-card-footer">
            <span class="erp-badge">{{ $totalDocuments }} {{ Str::plural('Document', $totalDocuments) }}</span>
            <span>Open &rarr;</span>
        </div>
    </a>

    <a href="{{ route('documents.create') }}" class="erp-card">
        <div>
            <div class="erp-card-header">
                <div class="erp-card-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="17 8 12 3 7 8"></polyline>
                        <line x1="12" y1="3" x2="12" y2="15"></line>
                    </svg>
                </div>
                <h3 class="erp-card-title">Upload Document</h3>
            </div>
            <p class="erp-card-desc">Upload a new PDF test report or specification sheet and link it to an existing project.</p>
        </div>
        <div class="erp-card-footer">
            <span style="font-weight: 600; color: #475569; font-size: 0.8rem;">Attach PDF</span>
            <span>Upload &rarr;</span>
        </div>
    </a>
</div>

<!-- Recent Projects Quick Access -->
<div class="section-title-bar">
    <h2>Recent Projects</h2>
    <a href="{{ route('projects.index') }}">View all projects ({{ $totalProjects }}) &rarr;</a>
</div>

<div class="erp-table-container">
    @if($recentProjects->isEmpty())
        <div style="padding: 2.5rem 1.5rem; text-align: center; color: #475569;">
            <p style="margin: 0 0 0.75rem 0; font-weight: 500;">No projects created yet.</p>
            <a href="{{ route('projects.create') }}" class="btn" style="background: var(--brand-blue); font-size: 0.85rem;">Create Your First Project</a>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Project Name</th>
                    <th>SOP Reference</th>
                    <th>Documents</th>
                    <th>Created</th>
                    <th style="text-align: right;">Quick Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentProjects as $project)
                    <tr>
                        <td>
                            <span style="font-weight: 700; color: #0f172a; font-size: 0.95rem;">
                                {{ $project->name }}
                            </span>
                        </td>
                        <td>
                            <span class="sop-tag">{{ $project->sop_number ?: 'N/A' }}</span>
                        </td>
                        <td>
                            <span class="doc-count">
                                {{ $project->documents_count }} {{ Str::plural('file', $project->documents_count) }}
                            </span>
                        </td>
                        <td style="color: #475569; font-size: 0.85rem; font-weight: 500;">
                            {{ $project->created_at ? $project->created_at->format('M d, Y') : '—' }}
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 0.4rem;">
                                <a href="{{ route('projects.print.single', $project) }}" target="_blank" class="btn" style="padding: 0.35rem 0.65rem; font-size: 0.8rem; background: #0f172a;" title="Print QR Sticker (100x150mm)">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                                        <rect x="6" y="14" width="12" height="8"></rect>
                                    </svg>
                                    Print Sticker
                                </a>
                                <a href="{{ route('project.show', $project->slug) }}" target="_blank" class="btn btn-secondary" style="padding: 0.35rem 0.65rem; font-size: 0.8rem; background: #475569;" title="View Landing Page">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                        <polyline points="15 3 21 3 21 9"></polyline>
                                        <line x1="10" y1="14" x2="21" y2="3"></line>
                                    </svg>
                                    Landing
                                </a>
                                <a href="{{ route('projects.edit', $project) }}" class="btn" style="padding: 0.35rem 0.65rem; font-size: 0.8rem; background: var(--brand-blue);">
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
    @endif
</div>
@endsection

