# Project QR Sticker Specification (`Sticker.md`)

This document defines the complete technical, visual, and print layout specifications for the dynamic Project QR Sticker in the QR Manager application.

---

## 1. Overview & Purpose
The sticker serves as a durable physical placard/label attached to manufactured equipment, switchgear, and project sites. It provides field engineers, technicians, and clients immediate mobile access to all project documentation (O&M manuals, drawings, test reports, and work instructions) via a high-contrast QR code.

---

## 2. Visual Reference & Assets

- **Visual Design Reference:** [docs/QR_Design.png](file:///opt/lampp/htdocs/qr-manager/docs/QR_Design.png) (Exact layout, iconography, badges, and structure)
- **Company Brand Logo:** [public/navLogo.jpeg](file:///opt/lampp/htdocs/qr-manager/public/navLogo.jpeg) (Top header brand mark)

---

## 3. Color Palette & Print Specifications

| Element | Color Space / Values | Hex Approximation | Usage |
| :--- | :--- | :--- | :--- |
| **Primary Brand Blue** | **CMYK: `C: 75%, M: 35%, Y: 0%, K: 10%`** | `#2688c0` / `rgb(38, 136, 192)` | Headers, accent badges, borders, CTA container, footer background |
| **Background / Contrast** | **CMYK: `C: 0%, M: 0%, Y: 0%, K: 0%`** | `#FFFFFF` / `rgb(255, 255, 255)` | Main card body, QR quiet zone, contrast text |
| **Text Dark** | **CMYK: `C: 0%, M: 0%, Y: 0%, K: 100%`** | `#111827` / `#000000` | Section headings, body descriptions, QR modules |

> **Note on Print Color Rendering:**  
> Use `print-color-adjust: exact; -webkit-print-color-adjust: exact;` in CSS to enforce accurate CMYK/color fidelity when printing from web browsers.

---

## 4. Physical Dimensions & Sheet Layout

| Specification | Dimension / Value |
| :--- | :--- |
| **Individual Sticker Size** | **100 mm (Width) × 150 mm (Height)** |
| **Paper Sheet Format** | **Standard A4** (210 mm × 297 mm) |
| **Stickers Per Page** | **4 stickers per sheet** |
| **Grid Arrangement** | **2 × 2 Grid** on a single portrait A4 sheet |
| **Page Margins** | ~5 mm top/bottom, ~5 mm left/right (centered) |
| **Gutters / Cut Lines** | ~0–4 mm gap with optional light cutting guides |

```
+-----------------------------------------------------------+
|                          A4 SHEET                         |
|  +--------------------+           +--------------------+  |
|  |     STICKER 1      |           |     STICKER 2      |  |
|  |   (100 x 150 mm)   |           |   (100 x 150 mm)   |  |
|  |                    |           |                    |  |
|  +--------------------+           +--------------------+  |
|                                                           |
|  +--------------------+           +--------------------+  |
|  |     STICKER 3      |           |     STICKER 4      |  |
|  |   (100 x 150 mm)   |           |   (100 x 150 mm)   |  |
|  |                    |           |                    |  |
|  +--------------------+           +--------------------+  |
+-----------------------------------------------------------+
```

---

## 5. Dynamic vs. Static Data Structure

### A. Dynamic Fields (Variable Per Project)
1. **Project Name (`$project->name`):**
   - Displayed in the top-left highlight card beneath the label **`PROJECT NAME`**.
   - Handles multi-line wrapping gracefully for longer project names.
2. **Project QR Code (`$project->qr_url` / dynamic QR generator):**
   - Generated dynamically based on the project's unique document viewing URL.
   - High-DPI crisp vector (SVG) or high-resolution PNG rendering.

### B. Static Content & Sections

#### 1. Header (Top)
- **Left:** Company Logo ([public/navLogo.jpeg](file:///opt/lampp/htdocs/qr-manager/public/navLogo.jpeg))
- **Right:** Slogan / Tagline: *"Advance engineering excellence."*

#### 2. Full-Width Project Name Banner (Middle Top)
- Building Icon + **PROJECT NAME** subtitle + **`{{ $project->name }}`**
- Spans 100% width across the sticker, providing ample space for long engineering project names.

#### 3. Left Column (Documentation Sections)
1. **TEST REPORT:**
   - Circular Document Icon + *"Access all test reports and certificates."*
2. **O & M MANUAL:**
   - Circular Book Icon + *"Operation & maintenance manual for safe use."*
3. **DRAWINGS:**
   - Circular Blueprint Icon + *"General arrangement and detailed drawings."*
4. **WORK INSTRUCTION:**
   - Circular Checklist Icon + *"Step-by-step work instructions and SOPs."*

#### 4. Right Column (QR & Action Callout)
1. **QR Code Frame:**
   - White rounded container with a high-contrast black QR code and standard quiet margin.
2. **Scan Callout Badge:**
   - Blue pill/card with Smartphone icon + *"Scan to access the product documentation."*

#### 5. Footer Bar (Bottom Trust Badges)
1. **Quality Assured** (Shield Icon)
2. **Engineered to Perform** (Gear / Cog Icon)
3. **Support You Can Trust** (Headset Icon)
4. **Customer Focused** (Team / Users Icon)

---

## 6. Routing & Application Integration

- **Print Route:** `/public/projects/{id}/print` (Route name: `projects.print.single` / `projects.print`)
- **Controller Action:** `ProjectController@printSingle`
- **Blade Template:** `resources/views/projects/print.blade.php` (or dedicated sticker print template)
- **Behavior:**
  - Navigating to `/public/projects/{id}/print` renders the A4 layout populated with 4 identical dynamic stickers for project `{id}`.
  - Includes a web preview bar with a **Print Stickers** button (`window.print()`) and **Back to Project** navigation.
  - Automatically suppresses navigation buttons during physical print or PDF export.

---

## 7. Implementation Guidelines

1. **CSS Unit Standards:**
   - Define sticker dimensions explicitly in physical millimeters: `width: 100mm; height: 150mm; box-sizing: border-box;`.
   - Set `@page { size: A4 portrait; margin: 0; }` for accurate multi-sticker pagination.
2. **Vector Iconography:**
   - Use inline SVG icons to ensure zero pixelation on high-DPI industrial label printers.
3. **Print Optimization:**
   - Ensure `break-inside: avoid;` and `page-break-inside: avoid;` on sticker containers to prevent splitting across pages.
