---
name: "Akbid Bhakti Husada — Design System"
description: "Warm, airy, and trustworthy academic healthcare design system for Akademi Kebidanan Bhakti Husada."
---

## Overview

The **Akbid Bhakti Husada** design system embodies a **Clean Academic Healthcare** aesthetic—welcoming, airy, and trustworthy, deliberately avoiding cold, sterile hospital tropes. It pairs grounded **Deep Teal** with a compassionate **Warm Rose** accent against crisp white cards and a soft slate-tinted neutral canvas.

- **Brand Personality:** Credible, nurturing, approachable, and academically rigorous.
- **Target Audience:** Prospective midwifery students, parents, community health partners (Puskesmas/Desa Binaan), and academic administrators.
- **Design Style:** Corporate / Modern editorial clarity with soft rounded geometry, generous whitespace, and crisp hairline borders.

## Colors

The palette preserves the institution's core brand colors: **Deep Teal (`#0F766E`)** for primary trust and academic authority, and **Warm Rose (`#BE5B66`)** for human warmth, maternal care, and community outreach. Supporting tonal containers and dark text pairs are derived to guarantee WCAG AA contrast across all light-mode surfaces.

```yaml
colors:
  primary: "#0F766E"
  on-primary: "#FFFFFF"
  primary-hover: "#00504A"
  primary-container: "#E8F3F0"
  on-primary-container: "#003733"
  warm-rose: "#BE5B66"
  on-warm-rose: "#250008"
  warm-rose-dark: "#9C404C"
  on-warm-rose-dark: "#FFFFFF"
  warm-rose-container: "#FFECED"
  on-warm-rose-container: "#5F1221"
  surface: "#F8FAFC"
  surface-card: "#FFFFFF"
  surface-subtle: "#F1F5F9"
  on-surface: "#0F172A"
  on-surface-muted: "#475569"
  outline: "#E2E8F0"
  outline-strong: "#CBD5E1"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  error-container: "#FFDAD6"
  on-error-container: "#410002"
```

## Typography

A dual-sans pairing balances modern institutional authority with effortless reading comfort:
- **Plus Jakarta Sans** for display titles, section headings, and card titles—bold, friendly, and contemporary.
- **Inter** for body copy, navigation links, metadata, form labels, and buttons—exceptionally legible across desktop and mobile viewports.

Every display and headline level above `32px` defines a corresponding `-mobile` token for `360px` viewports.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.75px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.5px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.2px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: -0.1px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
  body-lg:
    fontFamily: "Inter"
    fontSize: 18px
    fontWeight: 400
    lineHeight: 28px
  body-md:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
  body-sm:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
  label-lg:
    fontFamily: "Inter"
    fontSize: 15px
    fontWeight: 600
    lineHeight: 20px
  label-md:
    fontFamily: "Inter"
    fontSize: 13px
    fontWeight: 600
    lineHeight: 18px
  label-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
```

## Layout & Spacing

The portal uses a **Fixed-Max-Width Container (`1240px` within a `1366px` desktop viewport)** with generous horizontal padding (`24px` on desktop, `16px` on mobile at `360px`), and a **12-column CSS Grid** that collapses cleanly to 1 or 2 columns on mobile.

Spacing adheres to a strict `4px` / `8px` base rhythm. Section vertical rhythm (`64px`–`80px` on desktop, `48px` on mobile) stays visually distinct from internal card padding (`24px`) and control padding (`10px 20px`).

```yaml
spacing:
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 32px
  2xl: 48px
  3xl: 64px
  section-y: 72px
```

## Elevation & Depth

Surface hierarchy relies primarily on **tonal contrast** (`#F8FAFC` page canvas vs. `#FFFFFF` cards) paired with **crisp 1px hairline borders (`#E2E8F0`)** and **subtle ambient shadows** (`0 4px 20px -2px rgba(15, 23, 42, 0.05)`) on interactive cards and sticky navigation. Heavy drop shadows and dark overlays are avoided to preserve an airy, open academic feel.

## Shapes

Corner geometry is friendly and consistent across all components:
- **Cards, feature panels, and image frames:** `16px` (`rounded-lg`)
- **Buttons, form inputs, and navigation pills:** `8px` (`rounded`)
- **Status badges and filter chips:** `9999px` (`rounded-full`)

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Interactions are responsive and calm, honoring `prefers-reduced-motion`. Hover states on cards and buttons transition color, border, and subtle `translateY(-2px)` lift smoothly without layout shifts.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  card-hover:
    duration: 200ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Language & Tone:** Warm, clear, and respectful **Bahasa Indonesia** suitable for an accredited Indonesian midwifery academy—informative without bureaucratic stiffness.
- **Capitalisation:** Title Case for navigation items, section headings, and institution titles; Sentence case for summaries, form labels, and descriptions.
- **Button & Action Labels:** Clear, outcome-oriented Indonesian verb phrases (`Lihat Program Studi`, `Pengabdian Masyarakat`, `Login Admin`, `Lihat Detail`, `Masuk ke Portal`).
- **Dates & Numbers:** Indonesian standard date format (`14 Oktober 2026`), `tabular-nums` for dates, years, and counts.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
