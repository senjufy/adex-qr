# QR Manager — User Manual & Operational Guide

Welcome to the **Adex QR Manager** application manual. This guide covers everything you need to know about managing projects, uploading technical documents, generating & printing QR codes, and understanding the field technician / worker scanning workflow on our platform: **[qr.adexgroupe.com](https://qr.adexgroupe.com)**.

---

## Quick Reference & Live Application Link

- **Production Platform**: [**`https://qr.adexgroupe.com`**](https://qr.adexgroupe.com)
- **Admin Management Login**: [`https://qr.adexgroupe.com/login`](https://qr.adexgroupe.com/login)
- **Public Project Hub Pattern**: `https://qr.adexgroupe.com/p/{slug}`
- **Direct PDF Stream Pattern**: `https://qr.adexgroupe.com/d/{slug}`

---

## Table of Contents

1. [Overview & Architecture](#1-overview--architecture)
2. [Access & Authentication](#2-access--authentication)
3. [Dashboard & Integrity Monitor](#3-dashboard--integrity-monitor)
4. [Project Management](#4-project-management)
   - [Creating a New Project](#creating-a-new-project)
   - [Viewing & Editing Projects](#viewing--editing-projects)
   - [Project Deletion Policy](#project-deletion-policy)
5. [Document Management](#5-document-management)
   - [Uploading a New PDF Document](#uploading-a-new-pdf-document)
   - [Managing & Editing Documents](#managing--editing-documents)
   - [File Storage & Deletion Policy](#file-storage--deletion-policy)
6. [QR Code Generation & Printing](#6-qr-code-generation--printing)
   - [Single Label Print](#single-label-print)
   - [Bulk Label Print](#bulk-label-print)
   - [Label Specifications & Durability](#label-specifications--durability)
7. [Field & Warehouse Worker Workflow](#7-field--warehouse-worker-workflow)
   - [Scanning a Project QR Code](#scanning-a-project-qr-code)
   - [Using the Project Landing Viewer](#using-the-project-landing-viewer)
8. [Permanent Route Integrity](#8-permanent-route-integrity)
9. [Troubleshooting & Support](#9-troubleshooting--support)

---

## 1. Overview & Architecture

**QR Manager** hosted at **`qr.adexgroupe.com`** is an internal Laravel-powered documentation platform designed for industrial, factory, warehouse, and field operations. It connects physical machinery, parts, or work stations to living technical PDFs via durable QR codes.

### Core Concepts

```
┌─────────────────────────────────────────────────────────────┐
│                    PROJECT (Container)                      │
│   • Name (e.g. "Centrifugal Pump Assembly")                 │
│   • SOP Number (e.g. "SOP-ENG-042")                         │
│   • Permanent Slug (e.g. "sop-eng-042-pump-assembly")       │
│   • Permanent QR Target: https://qr.adexgroupe.com/p/{slug} │
└──────────────────────────────┬──────────────────────────────┘
                               │
               ┌───────────────┴───────────────┐
               ▼                               ▼
    ┌────────────────────┐          ┌────────────────────┐
    │     Document 1     │          │     Document 2     │
    │  • User Manual PDF │          │  • Schematics PDF  │
    │  • Target: /d/slug │          │  • Target: /d/slug │
    └────────────────────┘          └────────────────────┘
```

- **Project**: The primary container for identification. Each project receives a unique QR code pointing to `https://qr.adexgroupe.com/p/{slug}`.
- **Documents**: Technical PDFs attached to a parent project (e.g., User Guides, Wiring Diagrams, Maintenance SOPs).
- **Decoupled Architecture**: You can add, replace, or update documents inside a project without ever re-printing or altering the physical QR label on the machine.

---

## 2. Access & Authentication

The application implements a role-separated security structure:

| Interface | URL / Route | Authentication Required | Purpose |
| :--- | :--- | :--- | :--- |
| **Admin Dashboard** | `https://qr.adexgroupe.com/` | **Yes** (Master Password) | Create/manage projects & documents |
| **Projects Admin** | `https://qr.adexgroupe.com/projects/*` | **Yes** (Master Password) | Manage project containers & print QRs |
| **Documents Admin** | `https://qr.adexgroupe.com/documents/*` | **Yes** (Master Password) | Upload and edit PDF files |
| **Project Viewer** | `https://qr.adexgroupe.com/p/{slug}` | **No** (Public / Unrestricted) | Mobile-friendly document hub for workers |
| **Direct PDF View** | `https://qr.adexgroupe.com/d/{slug}` | **No** (Public / Unrestricted) | Inline browser PDF delivery |

### Logging In
1. Navigate to **[`https://qr.adexgroupe.com/login`](https://qr.adexgroupe.com/login)**.
2. Enter the system **Admin Password** (configured in `.env` as `ADMIN_PASSWORD`).
3. Click **Login** to access management operations.
4. To sign out, click the **Logout** button in the top navigation bar.

---

## 3. Dashboard & Integrity Monitor

Upon logging in at `qr.adexgroupe.com`, the home dashboard gives you instant visibility into system health and quick action shortcuts:

- **QR Route Integrity Indicator**: Displays a green verified status badge. If permanent QR routes are ever modified in the codebase, a critical red warning banner will trigger.
- **Quick Action Cards**:
  - **📁 Project List**: Browse all registered projects.
  - **➕ Create Project**: Initialize a new project container.
  - **📄 All Documents**: Inspect documents grouped by their parent project.
  - **📤 Add Document**: Upload a new technical PDF.

---

## 4. Project Management

### Creating a New Project
1. Go to **Dashboard** > **Create Project** (or `https://qr.adexgroupe.com/projects/create`).
2. Fill out the required project fields:
   - **Project Name**: Descriptive name (e.g. `High-Pressure Valve Assembly`).
   - **SOP Number**: Standard Operating Procedure ID (e.g. `SOP-MEC-109`).
   - **Description (Optional)**: Operational notes, revision highlights, or equipment specifications.
3. Click **Create Project**.
4. The system automatically creates a permanent, URL-safe **Slug** and assigns a dynamic QR code pointing to `https://qr.adexgroupe.com/p/{slug}`.

### Viewing & Editing Projects
1. Navigate to **Project List** (`https://qr.adexgroupe.com/projects`).
2. Each row displays:
   - Live QR Code preview.
   - Project Name & SOP Number.
   - Total count of attached documents.
   - Action buttons: **Edit**, **View Landing**, and **Print QR**.
3. Click **Edit** to modify the Project Name, SOP Number, or Description.
4. Click **View Landing** to preview the public mobile landing page exactly as field workers will see it.

### Project Deletion Policy
> **Safety Notice:** To prevent broken physical QR codes already deployed in the factory or warehouse, direct project deletion is disabled in the UI. If a project must be decommissioned, please contact the Software / IT Department.

---

## 5. Document Management

### Uploading a New PDF Document
1. Go to **Dashboard** > **Add Document** (or `https://qr.adexgroupe.com/documents/create`).
2. Complete the document form:
   - **Title**: Human-readable name (e.g. `Electrical Schematic Rev 3`).
   - **Project / SOP Search**: Type the SOP number or project name. An instant autocomplete dropdown will appear. Click to select the target project.
   - **Description (Optional)**: Internal notes or revision changelog.
   - **Select PDF File**: Choose the `.pdf` file from your local computer.
3. Click **Create Document**.
4. The file will be stored in an isolated project folder structure (`projects/{project_slug}/{document_slug}/...`).

### Managing & Editing Documents
1. Go to **All Documents** (`https://qr.adexgroupe.com/documents`).
2. Documents are organized into visual project cards.
3. Click **Edit** next to any document to update its Title, assigned Project, or Description.
4. Click **View** to inspect the active PDF in a new browser tab.

### File Storage & Deletion Policy
> **Audit Notice:** Document file deletion is restricted to preserve historical revision integrity. Deletion must be requested through the Software Department.

---

## 6. QR Code Generation & Printing

QR codes are generated using **Level H (High)** error correction. This ensures scans succeed even if labels suffer up to 30% surface damage, dust, or scratches on the factory floor.

### Single Label Print
1. In the **Project List**, locate the desired project.
2. Click **Print QR**.
3. A clean, dual-panel label print preview will open with:
   - **Left Panel**: QR code (`https://qr.adexgroupe.com/p/{slug}`) + Project Title + SOP Number + Worker scan prompt.
   - **Right Panel**: Duplicate QR code + Company Logo for packaging or dual-sided labeling.
4. Click **Print Labels** (or press `Ctrl + P` / `Cmd + P`).

### Bulk Label Print
1. In the **Project List**, click **Bulk Print QRs** in the top right.
2. The system renders a printable grid layout containing all projects.
3. Select your label printer or standard letter/A4 sheet and print in batch.

### Recommended Physical Label Specs
- **Material**: Synthetic vinyl or polyester with laminate protection for industrial environments.
- **Minimum Size**: 40mm x 40mm (1.5" x 1.5") for reliable scanning from 0.5 - 1.5 meters.

---

## 7. Field & Warehouse Worker Workflow

Field technicians, operators, and warehouse personnel **do not need login credentials** to access technical files.

```
[Physical Equipment / Box]
       │
       ▼ Scan QR with smartphone / tablet / industrial scanner
[Browser Opens: https://qr.adexgroupe.com/p/sop-eng-042-pump-assembly]
       │
       ▼ Clean, touch-friendly Project Landing Page
┌─────────────────────────────────────────────────────────────┐
│  Pump Assembly (SOP-ENG-042)                                │
│  Available Documents:                                       │
│  [PDF] Operating Manual (1.2 MB)           [ View File ]    │
│  [PDF] Safety Guidelines (450 KB)          [ View File ]    │
│  [PDF] Troubleshooting Flowchart (820 KB)  [ View File ]    │
└─────────────────────────────────────────────────────────────┘
```

1. **Scan**: Aim any standard smartphone camera or QR scanner at the label.
2. **Browse**: The browser opens the **Project Landing Viewer** at `qr.adexgroupe.com` showing:
   - Project Name & Description.
   - List of all active documents with file sizes.
3. **Open**: Tap **View File** to read the PDF inline on screen with pinch-to-zoom and download capability.

---

## 8. Permanent Route Integrity

Physical labels deployed on machinery are permanent assets. The system enforces strict route stability on the `qr.adexgroupe.com` domain:

- **Project Hub**: `https://qr.adexgroupe.com/p/{slug}` → Always opens the project document dashboard.
- **Direct Document**: `https://qr.adexgroupe.com/d/{slug}` → Streams the PDF file directly.

These routes are protected by automated health checks. Never alter routing prefixes or database slugs for active equipment.

---

## 9. Troubleshooting & Support

### Q: How do I update a PDF when an SOP is revised?
- Go to **All Documents** > **Add Document** to attach the new revision, or edit the existing document title/record. The QR code on the machine remains unchanged.

### Q: Why is the Delete button disabled?
- Accidental deletion could break QR codes on thousands of physical units. To decommission or delete a project/document, submit a ticket to the Software Department.

### Q: What if a QR code is damaged or stained on the shop floor?
- QR Manager generates codes with **Level H error correction**, which can tolerate up to 30% surface obscuration. If damage exceeds this, reprint the label from the **Projects** list using the **Print QR** button.

---
*QR Manager Platform: [qr.adexgroupe.com](https://qr.adexgroupe.com) • Documentation © Adex. All rights reserved.*
