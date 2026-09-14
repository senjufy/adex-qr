<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $projects->count() === 1 ? $projects->first()->name . ' - QR Sticker' : 'Projects - QR Stickers' }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('adex_head.jpg') }}">
    <style>
        :root {
            /* Brand blue exactly extracted from navLogo.jpeg (rgb(38, 136, 192) / CMYK C=75, M=35, Y=0, K=10) */
            --brand-blue: #2688c0;
            --brand-blue-dark: #1b6c9a;
            --text-dark: #0f172a;
            --text-muted: #475569;
            --border-light: #e2e8f0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f1f5f9;
            color: var(--text-dark);
        }

        /* Web Preview Toolbar */
        .toolbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: #ffffff;
            border-bottom: 1px solid #cbd5e1;
            padding: 0.75rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .toolbar-info {
            font-size: 0.95rem;
            color: #334155;
            font-weight: 600;
        }

        .toolbar-actions {
            display: flex;
            gap: 0.75rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--brand-blue);
            color: #ffffff;
            border: 0;
            border-radius: 0.375rem;
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s ease;
        }

        .btn:hover {
            background: var(--brand-blue-dark);
        }

        .btn-outline {
            background: #ffffff;
            color: #334155;
            border: 1px solid #cbd5e1;
        }

        .btn-outline:hover {
            background: #f8fafc;
        }

        /* Container for A4 Sheets */
        .preview-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2rem;
            padding: 2rem 1rem;
        }

        /* A4 Page (210mm x 297mm) */
        .a4-sheet {
            width: 210mm;
            height: 297mm;
            background: #ffffff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 3.5mm 4mm;
            display: grid;
            grid-template-columns: repeat(2, 100mm);
            grid-template-rows: repeat(2, 144mm);
            gap: 2mm 2mm;
            justify-content: center;
            align-content: center;
        }

        /* Individual Sticker (100mm x 144mm to fit 4 per A4 sheet with border & bleed) */
        .sticker {
            width: 100mm;
            height: 144mm;
            background: #ffffff;
            border: 2.2px solid var(--brand-blue);
            border-radius: 9px;
            padding: 2.8mm 3mm 0 3mm;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            position: relative;
        }

        /* Header Section */
        .sticker-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1.5px solid #e2e8f0;
            padding-bottom: 1.2mm;
            margin-bottom: 1.5mm;
            gap: 2mm;
        }

        .header-logo {
            display: flex;
            align-items: center;
            flex: 0 0 50%;
            max-width: 50%;
        }

        .header-logo img {
            height: 50px;
            width: 100%;
            max-width: 100%;
            object-fit: contain;
            display: block;
        }

        .header-divider {
            width: 1.5px;
            height: 44px;
            background-color: #cbd5e1;
            margin: 0 1.5mm;
            flex-shrink: 0;
        }

        .header-slogan {
            flex: 1;
            text-align: right;
            line-height: 1.08;
            font-style: italic;
        }

        .slogan-main {
            font-size: 15.5pt;
            font-weight: 800;
            color: #0f172a;
            display: block;
            letter-spacing: -0.4px;
        }

        .slogan-sub {
            font-size: 15.5pt;
            font-weight: 800;
            color: var(--brand-blue);
            display: block;
            letter-spacing: -0.4px;
        }

        /* Full-Width Project Name Banner */
        .project-banner {
            background-color: var(--brand-blue);
            color: #ffffff;
            border-radius: 7px;
            padding: 2.4mm 3.5mm;
            display: flex;
            align-items: center;
            gap: 3mm;
            margin-top: 1.8mm;
            margin-bottom: 2.2mm;
        }

        .project-icon {
            flex-shrink: 0;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .project-icon svg {
            width: 22px;
            height: 22px;
            fill: #ffffff;
        }

        .project-details {
            overflow: hidden;
            line-height: 1.15;
            flex: 1;
        }

        .project-label {
            font-size: 6.6pt;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: #bae6fd;
        }

        .project-title {
            font-size: 11.5pt;
            font-weight: 800;
            color: #ffffff;
            word-break: break-word;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Main Content 2-Column Grid (Test Report on Left, QR Box on Right) */
        .sticker-content {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 2.5mm;
            flex: 1;
            align-items: center;
            margin-bottom: 1.5mm;
        }

        /* Features List (Left Column) */
        .feature-list {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 2.6mm;
            padding: 2.3mm 0;
            border-bottom: 0.8px solid var(--border-light);
        }

        .feature-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .feature-icon-badge {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background-color: var(--brand-blue);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .feature-icon-badge svg {
            width: 16px;
            height: 16px;
            fill: currentColor;
        }

        .feature-text {
            line-height: 1.18;
        }

        .feature-title {
            font-size: 9.5pt;
            font-weight: 800;
            color: var(--brand-blue);
            text-transform: uppercase;
            letter-spacing: 0.25px;
        }

        .feature-desc {
            font-size: 7.0pt;
            color: var(--text-muted);
            font-weight: 500;
            margin-top: 1px;
            line-height: 1.2;
        }

        /* Right Column (QR & Scan CTA) */
        .right-col {
            border: 2px solid var(--brand-blue);
            border-radius: 8px;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            align-self: center;
        }

        .qr-box {
            padding: 2mm 1mm;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qr-box img {
            width: 100%;
            height: auto;
            max-width: 42mm;
            aspect-ratio: 1 / 1;
            display: block;
            image-rendering: pixelated;
        }

        .scan-cta-pill {
            background-color: var(--brand-blue);
            color: #ffffff;
            padding: 2mm 2mm;
            display: flex;
            align-items: center;
            gap: 1.8mm;
        }

        .scan-icon {
            flex-shrink: 0;
            width: 14px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .scan-icon svg {
            width: 13px;
            height: 17px;
            fill: #ffffff;
        }

        .scan-text {
            font-size: 6.2pt;
            font-weight: 700;
            line-height: 1.2;
            color: #ffffff;
        }

        /* Footer Trust Badges */
        .sticker-footer {
            background-color: var(--brand-blue);
            margin: 2mm -3.5mm 0 -3.5mm;
            padding: 2.2mm 1.5mm;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            align-items: center;
        }

        .trust-badge {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 0 1mm;
            border-right: 1px solid rgba(255, 255, 255, 0.3);
        }

        .trust-badge:last-child {
            border-right: none;
        }

        .trust-icon {
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5px;
        }

        .trust-icon svg {
            width: 16px;
            height: 16px;
            fill: #ffffff;
        }

        .trust-label {
            font-size: 6.2pt;
            font-weight: 800;
            color: #ffffff;
            text-transform: uppercase;
            line-height: 1.15;
            letter-spacing: 0.2px;
        }

        /* Print Specific Media Styles */
        @media print {
            @page {
                size: A4 portrait;
                margin: 0;
            }

            html, body {
                background: none;
                margin: 0;
                padding: 0;
                width: 210mm;
                height: 297mm;
                overflow: hidden;
            }

            .toolbar {
                display: none !important;
            }

            .preview-container {
                display: block;
                padding: 0;
                margin: 0;
                gap: 0;
            }

            .a4-sheet {
                box-shadow: none;
                margin: 0 auto;
                width: 210mm;
                height: 297mm;
                max-height: 297mm;
                page-break-inside: avoid;
                break-inside: avoid;
                page-break-after: always;
                break-after: page;
                overflow: hidden;
            }

            .a4-sheet:last-child {
                page-break-after: auto !important;
                break-after: auto !important;
            }

            .sticker {
                page-break-inside: avoid;
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <div class="toolbar-info">
            {{ $projects->count() === 1 ? $projects->first()->name . ' - QR Sticker' : 'Projects - QR Stickers' }}
        </div>
        <div class="toolbar-actions">
            <a href="{{ route('projects.index') }}" class="btn btn-outline">Back to Projects</a>
            <button type="button" class="btn" onclick="window.print()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 6 2 18 2 18 9"></polyline>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                    <rect x="6" y="14" width="12" height="8"></rect>
                </svg>
                Print Stickers
            </button>
        </div>
    </div>

    <div class="preview-container">
        @foreach ($projects as $project)
            <div class="a4-sheet">
                @for ($i = 0; $i < 4; $i++)
                    <div class="sticker">
                        <!-- Header -->
                        <div class="sticker-header">
                            <div class="header-logo">
                                <img src="{{ asset('navLogo.jpeg') }}" alt="Adex Logo">
                            </div>
                            <div class="header-divider"></div>
                            <div class="header-slogan">
                                <span class="slogan-main">Advanced Engineering</span>
                                <span class="slogan-sub">Excellence.</span>
                            </div>
                        </div>

                        <!-- Full-Width Project Name Banner -->
                        <div class="project-banner">
                            <div class="project-icon">
                                <svg viewBox="0 0 24 24">
                                    <path d="M4 21V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v16h-2v-3H8v3H4zm2-5h6v-2H6v2zm0-4h6v-2H6v2zm0-4h6V6H6v2zm10 13V9a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v12h-6zm2-8h2v-2h-2v2zm0 4h2v-2h-2v2z"/>
                                </svg>
                            </div>
                            <div class="project-details">
                                <div class="project-label">Project Name</div>
                                <div class="project-title">{{ $project->name }}</div>
                            </div>
                        </div>

                        <!-- Content Grid (Features Left, QR Right) -->
                        <div class="sticker-content">
                            <!-- Left Column: Features List -->
                            <div class="feature-list">
                                <!-- Feature 1: Test Report -->
                                <div class="feature-item">
                                    <div class="feature-icon-badge">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zM6 20V4h7v5h5v11H6zm10.3-6.7l-4.6 4.6-2.3-2.3 1.4-1.4 0.9 0.9 3.2-3.2 1.4 1.4z"/>
                                        </svg>
                                    </div>
                                    <div class="feature-text">
                                        <div class="feature-title">TEST REPORT</div>
                                        <div class="feature-desc">Access all test reports and certificates.</div>
                                    </div>
                                </div>

                                <!-- Feature 2: O & M Manual -->
                                <div class="feature-item">
                                    <div class="feature-icon-badge">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M21 5c-1.11-.35-2.33-.5-3.5-.5-1.95 0-4.05.4-5.5 1.5-1.45-1.1-3.55-1.5-5.5-1.5S2.45 4.9 1 6v14.65c0 .25.25.5.5.5.1 0 .15-.05.25-.05C3.1 20.45 5.05 20 6.5 20c1.95 0 4.05.4 5.5 1.5 1.35-.85 3.8-1.5 5.5-1.5 1.65 0 3.35.3 4.75 1.05.1.05.15.05.25.05.25 0 .5-.25.5-.5V6c-.6-.45-1.25-.75-2-1zm-1 13.5c-1.1-.35-2.3-.5-3.5-.5-1.7 0-4.15.65-5.5 1.5V8c1.35-.85 3.8-1.5 5.5-1.5 1.2 0 2.4.15 3.5.5v11.5z"/>
                                        </svg>
                                    </div>
                                    <div class="feature-text">
                                        <div class="feature-title">O & M MANUAL</div>
                                        <div class="feature-desc">Operation & maintenance manual for safe use.</div>
                                    </div>
                                </div>

                                <!-- Feature 3: Drawings -->
                                <div class="feature-item">
                                    <div class="feature-icon-badge">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zM7 10h2v7H7zm4-3h2v10h-2zm4 6h2v4h-2z"/>
                                        </svg>
                                    </div>
                                    <div class="feature-text">
                                        <div class="feature-title">DRAWINGS</div>
                                        <div class="feature-desc">General arrangement and detailed drawings.</div>
                                    </div>
                                </div>

                                <!-- Feature 4: Work Instruction -->
                                <div class="feature-item">
                                    <div class="feature-icon-badge">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1s-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm-2 14l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/>
                                        </svg>
                                    </div>
                                    <div class="feature-text">
                                        <div class="feature-title">WORK INSTRUCTION</div>
                                        <div class="feature-desc">Step-by-step work instructions and SOPs.</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: QR Code & CTA -->
                            <div class="right-col">
                                <div class="qr-box">
                                    <img
                                        src="{{ route('projects.qr', ['project' => $project->id, 'size' => 380]) }}"
                                        alt="QR Code for {{ $project->name }}"
                                    >
                                </div>
                                <div class="scan-cta-pill">
                                    <div class="scan-icon">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M17 1.01L7 1c-1.1 0-2 .9-2 2v18c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V3c0-1.1-.9-1.99-2-1.99zM17 19H7V5h10v14zm-5 3c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1z"/>
                                        </svg>
                                    </div>
                                    <div class="scan-text">
                                        Scan to access the product documentation.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Trust Badges -->
                        <div class="sticker-footer">
                            <div class="trust-badge">
                                <div class="trust-icon">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/>
                                    </svg>
                                </div>
                                <div class="trust-label">Quality Assured</div>
                            </div>
                            <div class="trust-badge">
                                <div class="trust-icon">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/>
                                    </svg>
                                </div>
                                <div class="trust-label">Engineered to Perform</div>
                            </div>
                            <div class="trust-badge">
                                <div class="trust-icon">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M20 15.5c-.7 0-1.4-.1-2-.4-.6-.2-1-.7-1-1.3v-2.1c0-.4.2-.7.5-.9 1.4-.9 2.5-2.3 2.5-4.1 0-3.3-2.7-6-6-6s-6 2.7-6 6c0 1.8 1.1 3.2 2.5 4.1.3.2.5.5.5.9v2.1c0 .6-.4 1.1-1 1.3-.6.3-1.3.4-2 .4-2.2 0-4-1.8-4-4V11C3 6 7 2 12 2s9 4 9 9v4.5c0 2.2-1.8 4-4 4zM9 19c0-.6.4-1 1-1h4c.6 0 1 .4 1 1v1c0 .6-.4 1-1 1h-4c-.6 0-1-.4-1-1v-1z"/>
                                    </svg>
                                </div>
                                <div class="trust-label">Support You Can Trust</div>
                            </div>
                            <div class="trust-badge">
                                <div class="trust-icon">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                                    </svg>
                                </div>
                                <div class="trust-label">Customer Focused</div>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
        @endforeach
    </div>
</body>
</html>
