<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/Group.png' ); ?>" sizes="32x32" />
    <link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/Group.png' ); ?>" sizes="192x192" />
    <link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/Group.png' ); ?>" />
    <meta name="msapplication-TileImage" content="<?php echo esc_url( get_template_directory_uri() . '/assets/Group.png' ); ?>" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --kh-edu-primary: #EC4724;
            --kh-edu-amber: #EA7A1C;
            --kh-edu-slate: #5F849A;
            --kh-edu-tint: #FFF7ED;
            --kh-edu-border: #FED7AA;
            --kh-tours-navy: #0B2545;
            --kh-tours-blue: #2A6DB5;
            --kh-tours-tint: #EFF6FF;
            --kh-tours-border: #BFDBFE;
            --kh-ssw-teal: #0F766E;
            --kh-ssw-slate: #1E3A5F;
            --kh-ssw-tint: #F0FDFA;
            --kh-ssw-border: #99F6E4;
            --kh-bg-canvas: #F3F6FA;
            --kh-surface: #FFFFFF;
            --kh-surface-subtle: #F8FAFC;
            --kh-ink-900: #0F172A;
            --kh-ink-700: #334155;
            --kh-ink-500: #64748B;
            --kh-border-subtle: rgba(203, 213, 225, 0.85);
            --kh-shadow-card: 0 1px 2px rgba(15, 23, 42, 0.04), 0 12px 28px -6px rgba(15, 23, 42, 0.08), 0 24px 48px -16px rgba(15, 23, 42, 0.08), inset 0 1px 0 rgba(255, 255, 255, 0.95);
            --kh-shadow-nav: 0 4px 24px -4px rgba(15, 23, 42, 0.08), 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        html {
            scroll-padding-top: 84px;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--kh-bg-canvas);
            color: var(--kh-ink-900);
        }

        /* Neutralize WordPress style.css a:visited purple bleed across Main Gate */
        .kh-mg-nav a,
        .kh-mg-nav a:visited,
        .kh-mg-canvas a,
        .kh-mg-canvas a:visited {
            text-decoration: none;
        }

        /* Unified Brand Ribbon combining Education (#EC4724 / #EA7A1C / #5F849A), Travel (#0B2545 / #2A6DB5) & SSW (#0F766E) */
        .kh-mg-ribbon {
            height: 4px;
            background: linear-gradient(90deg, #EC4724 0%, #EA7A1C 22%, #5F849A 45%, #0F766E 68%, #2A6DB5 86%, #0B2545 100%);
        }
        .kh-mg-nav {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(255, 255, 255, 0.90);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.85);
            transition: box-shadow 0.24s ease, background-color 0.24s ease, border-color 0.24s ease;
        }
        .kh-mg-nav.is-scrolled {
            background: rgba(255, 255, 255, 0.97);
            border-bottom-color: rgba(203, 213, 225, 0.95);
            box-shadow: var(--kh-shadow-nav);
        }
        body.admin-bar .kh-mg-nav { top: 32px; }
        @media (max-width: 782px) { body.admin-bar .kh-mg-nav { top: 46px; } }

        .kh-mg-header-inner {
            max-width: 80rem;
            margin-left: auto;
            margin-right: auto;
            padding-left: 12px;
            padding-right: 12px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        @media (min-width: 640px) {
            .kh-mg-header-inner {
                height: 68px;
                padding-left: 1.5rem;
                padding-right: 1.5rem;
                gap: 1rem;
            }
        }
        @media (min-width: 1024px) {
            .kh-mg-header-inner {
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }

        .kh-mg-brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
            flex-shrink: 1;
        }
        .kh-mg-brand-logo {
            width: 32px;
            height: 32px;
            object-fit: contain;
            flex-shrink: 0;
            transition: transform 0.22s ease;
        }
        .kh-mg-brand:hover .kh-mg-brand-logo {
            transform: scale(1.05);
        }
        .kh-mg-brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
            min-width: 0;
        }
        .kh-mg-brand-title {
            display: block;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: -0.015em;
            color: var(--kh-ink-900);
            text-transform: uppercase;
            white-space: nowrap;
        }
        .kh-mg-brand-sub {
            display: block;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: var(--kh-ink-500);
            text-transform: uppercase;
            white-space: nowrap;
            margin-top: 2px;
        }
        @media (min-width: 640px) {
            .kh-mg-brand {
                gap: 12px;
                flex-shrink: 0;
            }
            .kh-mg-brand-logo {
                width: 40px;
                height: 40px;
            }
            .kh-mg-brand-title {
                font-size: 15.5px;
                letter-spacing: -0.02em;
            }
            .kh-mg-brand-sub {
                font-size: 10px;
                letter-spacing: 0.08em;
            }
        }

        .kh-mg-desktop-nav {
            display: none;
        }
        @media (min-width: 640px) {
            .kh-mg-desktop-nav {
                display: flex;
                align-items: center;
                gap: 8px;
                flex-shrink: 0;
            }
        }
        .kh-mg-switcher-wrap {
            margin-left: 8px;
        }

        .kh-mg-mobile-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }
        @media (min-width: 640px) {
            .kh-mg-mobile-actions {
                display: none;
            }
        }
        @media (max-width: 639px) {
            .kh-mg-nav .kh-lang-switcher {
                padding: 3px !important;
                gap: 2px !important;
                font-size: 11px !important;
            }
            .kh-mg-nav .kh-lang-switcher .kh-lang-thumb {
                top: 3px !important;
                bottom: 3px !important;
            }
            .kh-mg-nav .kh-lang-switcher .kh-lang-btn {
                padding: 5px 8px !important;
                gap: 4px !important;
            }
            .kh-mg-nav .kh-lang-switcher .kh-flag-icon {
                width: 13px !important;
                height: 13px !important;
            }
        }

        .kh-mg-menu-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: var(--kh-ink-700);
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease, transform 0.18s ease;
        }
        .kh-mg-menu-btn:hover {
            background-color: #f1f5f9;
            color: var(--kh-ink-900);
        }
        .kh-mg-menu-btn[aria-expanded="true"] {
            background-color: var(--kh-edu-tint);
            border-color: rgba(236, 71, 36, 0.3);
            color: #c2410c;
        }
        .kh-mg-menu-btn:focus-visible,
        .kh-mg-nav-link:focus-visible {
            outline: 2px solid var(--kh-tours-blue);
            outline-offset: 2px;
        }

        .kh-mg-mobile-nav {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            visibility: hidden;
            background: rgba(255, 255, 255, 0.98);
            border-top: 1px solid transparent;
            transition: grid-template-rows 0.24s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.18s ease, visibility 0.24s ease, border-color 0.18s ease;
        }
        .kh-mg-mobile-nav.is-open {
            grid-template-rows: 1fr;
            opacity: 1;
            visibility: visible;
            border-top-color: rgba(226, 232, 240, 0.9);
            box-shadow: 0 16px 32px -12px rgba(15, 23, 42, 0.14);
        }
        @media (prefers-reduced-motion: reduce) {
            .kh-mg-mobile-nav {
                transition: none;
            }
        }
        @media (min-width: 640px) {
            .kh-mg-mobile-nav {
                display: none !important;
            }
        }
        .kh-mg-mobile-nav-inner {
            min-height: 0;
            overflow: hidden;
        }
        .kh-mg-mobile-nav-list {
            padding: 10px 12px 14px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .kh-mg-mobile-nav .kh-mg-nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
        }

        .kh-mg-nav-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            font-size: 14px;
            font-weight: 700;
            color: #334155;
            padding: 8px 14px;
            border-radius: 10px;
            border: 1px solid transparent;
            transition: color 0.18s ease, background-color 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .kh-mg-nav-link > span {
            display: none !important;
        }
        .kh-mg-nav-link:hover {
            color: #0B2545;
            background: #f8fafc;
            border-color: rgba(203, 213, 225, 0.75);
        }
        .kh-mg-nav-link.is-active,
        .kh-mg-nav-link[aria-current="page"] {
            color: #c2410c;
            background: linear-gradient(180deg, #fff7ed 0%, #ffedd5 100%);
            border-color: rgba(236, 71, 36, 0.28);
            box-shadow: 0 2px 8px -2px rgba(236, 71, 36, 0.16), inset 0 1px 0 rgba(255, 255, 255, 0.85);
        }
        /* Hero Section & Executive Bridge Eyebrow */
        .kh-mg-hero-section {
            position: relative;
            z-index: 10;
            max-width: 80rem;
            margin-left: auto;
            margin-right: auto;
            padding: 28px 16px 48px;
        }
        @media (min-width: 640px) {
            .kh-mg-hero-section {
                padding: 32px 24px 56px;
            }
        }
        @media (min-width: 1024px) {
            .kh-mg-hero-section {
                padding: 28px 32px 60px;
            }
        }
        .kh-mg-hero-header {
            text-align: center;
            max-width: 56rem;
            margin: 0 auto 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 11px;
        }
        @media (min-width: 640px) {
            .kh-mg-hero-header {
                margin-bottom: 28px;
                gap: 12px;
            }
        }
        .kh-mg-bridge-eyebrow {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 5px 10px;
            max-width: 100%;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(203, 213, 225, 0.92);
            box-shadow: 0 2px 10px -2px rgba(15, 23, 42, 0.06), inset 0 1px 0 rgba(255, 255, 255, 0.98);
            font-size: 8.5px;
            font-weight: 800;
            letter-spacing: 0.025em;
            text-transform: uppercase;
            color: var(--kh-ink-700);
            white-space: nowrap;
        }
        @media (min-width: 480px) {
            .kh-mg-bridge-eyebrow {
                gap: 10px;
                padding: 7px 16px;
                font-size: 11px;
                letter-spacing: 0.08em;
            }
        }
        .kh-mg-bridge-route {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: var(--kh-tours-navy);
        }
        @media (min-width: 480px) {
            .kh-mg-bridge-route {
                gap: 6px;
            }
        }
        .kh-mg-bridge-dot {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            display: inline-block;
            flex-shrink: 0;
        }
        @media (min-width: 480px) {
            .kh-mg-bridge-dot {
                width: 7px;
                height: 7px;
            }
        }
        .kh-mg-dot-np {
            background: linear-gradient(135deg, #EC4724 0%, #EA7A1C 100%);
            box-shadow: 0 0 0 3px rgba(236, 71, 36, 0.14);
        }
        .kh-mg-dot-jp {
            background: linear-gradient(135deg, #0F766E 0%, #2A6DB5 100%);
            box-shadow: 0 0 0 3px rgba(42, 109, 181, 0.14);
        }
        .kh-mg-bridge-arrow {
            color: var(--kh-edu-slate);
            font-weight: 700;
        }
        .kh-mg-bridge-sep {
            width: 1px;
            height: 12px;
            background: rgba(203, 213, 225, 0.95);
            display: inline-block;
            flex-shrink: 0;
        }
        @media (min-width: 480px) {
            .kh-mg-bridge-sep {
                height: 14px;
            }
        }
        .kh-mg-bridge-label {
            color: var(--kh-ink-700);
            font-weight: 700;
        }
        .kh-mg-hero-title {
            margin: 0;
            font-size: 1.75rem;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--kh-ink-900);
        }
        @media (min-width: 640px) {
            .kh-mg-hero-title {
                font-size: 2.35rem;
                line-height: 1.12;
            }
        }
        .kh-mg-hero-desc {
            margin: 0;
            max-width: 42rem;
            font-size: 0.92rem;
            line-height: 1.6;
            color: var(--kh-ink-700);
        }
        @media (min-width: 640px) {
            .kh-mg-hero-desc {
                font-size: 1.02rem;
            }
        }
        .kh-mg-hero-rule {
            width: 112px;
            height: 3px;
            border-radius: 9999px;
            margin-top: 2px;
            background: linear-gradient(90deg, #EC4724 0%, #EA7A1C 26%, #5F849A 50%, #0F766E 74%, #0B2545 100%);
            opacity: 0.9;
        }

        /* Subtle architectural dot canvas for layered depth */
        .kh-mg-canvas {
            position: relative;
            background-color: var(--kh-bg-canvas);
            background-image:
                linear-gradient(180deg, rgba(255, 255, 255, 0.62) 0%, rgba(243, 246, 250, 0) 240px),
                radial-gradient(circle at 10% 12%, rgba(236, 71, 36, 0.085) 0%, rgba(234, 122, 28, 0.04) 24%, transparent 46%),
                radial-gradient(circle at 90% 14%, rgba(42, 109, 181, 0.095) 0%, rgba(11, 37, 69, 0.045) 26%, transparent 48%),
                radial-gradient(circle at 50% 88%, rgba(15, 118, 110, 0.08) 0%, rgba(95, 132, 154, 0.045) 28%, transparent 50%),
                radial-gradient(rgba(15, 23, 42, 0.055) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 100% 100%, 100% 100%, 24px 24px;
        }
        .kh-mg-portal-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            align-items: stretch;
        }
        @media (min-width: 1024px) {
            .kh-mg-portal-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 20px;
            }
        }
        @media (min-width: 1241px) {
            .kh-mg-portal-grid {
                gap: 28px;
            }
        }
        .kh-mg-card {
            position: relative;
            height: 100%;
            background: linear-gradient(180deg, #ffffff 0%, #fcfdff 100%);
            border: 1px solid var(--kh-border-subtle);
            border-radius: 24px;
            box-shadow: var(--kh-shadow-card);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease, border-color 0.28s ease;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .kh-mg-card::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.95), inset 0 -1px 0 rgba(15, 23, 42, 0.03);
        }
        .kh-mg-card-top {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
        }
        .kh-mg-card-body {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            padding: 22px 20px 18px;
            gap: 14px;
        }
        @media (min-width: 640px) {
            .kh-mg-card-body {
                padding: 24px 26px 18px;
                gap: 15px;
            }
        }
        @media (min-width: 1024px) and (max-width: 1240px) {
            .kh-mg-card-body {
                padding: 20px 18px 16px;
                gap: 13px;
            }
        }
        .kh-mg-card-top-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            min-width: 0;
        }
        @media (min-width: 1024px) and (max-width: 1240px) {
            .kh-mg-card-top-row {
                gap: 8px;
                flex-wrap: wrap;
            }
        }
        .kh-mg-badge {
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
            max-width: 100%;
            flex-shrink: 0;
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            padding: 5px 10px;
            border-radius: 9999px;
            line-height: 1.2;
        }
        @media (min-width: 640px) {
            .kh-mg-badge {
                font-size: 10.5px;
                letter-spacing: 0.06em;
                padding: 5px 12px;
            }
        }
        @media (min-width: 1024px) and (max-width: 1240px) {
            .kh-mg-badge {
                font-size: 9.5px;
                letter-spacing: 0.03em;
                padding: 4px 8px;
                white-space: normal;
                text-align: center;
                flex-shrink: 1;
                min-width: 0;
            }
        }
        .kh-mg-badge-edu {
            color: #c2410c;
            background: var(--kh-edu-tint);
            border: 1px solid var(--kh-edu-border);
        }
        .kh-mg-badge-travel {
            color: #1e40af;
            background: var(--kh-tours-tint);
            border: 1px solid var(--kh-tours-border);
        }
        .kh-mg-badge-ssw {
            color: var(--kh-ssw-teal);
            background: var(--kh-ssw-tint);
            border: 1px solid var(--kh-ssw-border);
        }
        .kh-mg-card-heading-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        @media (min-width: 1024px) {
            .kh-mg-card-heading-group {
                min-height: 54px;
            }
        }
        .kh-mg-card-title {
            margin: 0;
            font-size: 1.325rem;
            line-height: 1.22;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--kh-ink-900);
        }
        @media (min-width: 1024px) and (max-width: 1240px) {
            .kh-mg-card-title {
                font-size: 1.15rem;
            }
        }
        .kh-mg-card-sub {
            margin: 0;
            font-size: 0.875rem;
            line-height: 1.35;
            font-weight: 700;
        }
        .kh-mg-card-desc {
            margin: 0;
            font-size: 0.86rem;
            line-height: 1.6;
            color: var(--kh-ink-700);
        }
        .kh-mg-card-highlight {
            margin-top: auto;
            padding: 9px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.35;
            letter-spacing: 0.01em;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .kh-mg-highlight-edu {
            color: #9a3412;
            background: rgba(255, 247, 237, 0.92);
            border: 1px solid rgba(254, 215, 170, 0.85);
        }
        .kh-mg-highlight-travel {
            color: var(--kh-tours-navy);
            background: rgba(239, 246, 255, 0.92);
            border: 1px solid rgba(191, 219, 254, 0.9);
        }
        .kh-mg-highlight-ssw {
            color: #115e59;
            background: rgba(240, 253, 250, 0.92);
            border: 1px solid rgba(153, 246, 228, 0.9);
        }
        .kh-mg-meta-strip {
            margin-top: auto;
            padding-top: 10px;
            border-top: 1px dashed rgba(203, 213, 225, 0.85);
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .kh-mg-meta-chip {
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
            font-size: 10.5px;
            font-weight: 700;
            line-height: 1.2;
            padding: 4px 8px;
            border-radius: 8px;
            letter-spacing: 0.01em;
        }
        .kh-mg-meta-edu {
            color: #9a3412;
            background: rgba(255, 247, 237, 0.9);
            border: 1px solid rgba(254, 215, 170, 0.8);
        }
        .kh-mg-meta-travel {
            color: var(--kh-tours-navy);
            background: rgba(239, 246, 255, 0.9);
            border: 1px solid rgba(191, 219, 254, 0.85);
        }
        .kh-mg-meta-ssw {
            color: #115e59;
            background: rgba(240, 253, 250, 0.9);
            border: 1px solid rgba(153, 246, 228, 0.85);
        }
        .kh-mg-card-footer {
            padding: 15px 20px 17px;
            background: rgba(248, 250, 252, 0.92);
            border-top: 1px solid rgba(226, 232, 240, 0.9);
        }
        @media (min-width: 640px) {
            .kh-mg-card-footer {
                padding: 16px 26px 18px;
            }
        }
        @media (min-width: 1024px) and (max-width: 1240px) {
            .kh-mg-card-footer {
                padding: 14px 18px 16px;
            }
        }
        .kh-mg-cta-btn {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            font-size: 0.875rem;
            font-weight: 700;
            color: #ffffff !important;
            border-radius: 12px;
            transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, filter 0.2s ease;
        }
        .kh-mg-cta-btn:focus-visible {
            outline: 2px solid var(--kh-tours-navy);
            outline-offset: 2px;
        }
        .kh-mg-cta-btn i {
            font-size: 12px;
            transition: transform 0.2s ease;
        }
        .kh-mg-card:hover .kh-mg-cta-btn i.fa-arrow-right,
        .kh-mg-cta-btn:hover i.fa-arrow-right {
            transform: translateX(4px);
        }
        .kh-mg-card:hover .kh-mg-cta-btn i.fa-arrow-up-right-from-square,
        .kh-mg-cta-btn:hover i.fa-arrow-up-right-from-square {
            transform: translate(2px, -2px);
        }
        .kh-mg-card:hover {
            transform: translateY(-8px);
        }
        .kh-mg-card-edu:hover {
            border-color: rgba(236, 71, 36, 0.38);
            box-shadow:
                0 4px 10px rgba(236, 71, 36, 0.08),
                0 22px 44px -10px rgba(236, 71, 36, 0.22),
                0 32px 64px -18px rgba(15, 23, 42, 0.16);
        }
        .kh-mg-card-travel:hover {
            border-color: rgba(42, 109, 181, 0.42);
            box-shadow:
                0 4px 10px rgba(11, 37, 69, 0.08),
                0 22px 44px -10px rgba(42, 109, 181, 0.24),
                0 32px 64px -18px rgba(15, 23, 42, 0.16);
        }
        .kh-mg-card-ssw:hover {
            border-color: rgba(15, 118, 110, 0.42);
            box-shadow:
                0 4px 10px rgba(15, 118, 110, 0.08),
                0 22px 44px -10px rgba(15, 118, 110, 0.24),
                0 32px 64px -18px rgba(15, 23, 42, 0.16);
        }
        .kh-mg-card-bar { height: 6px; width: 100%; }
        .kh-mg-card-bar-edu    { background: linear-gradient(90deg, #5F849A 0%, #EA7A1C 52%, #EC4724 100%); }
        .kh-mg-card-bar-travel { background: linear-gradient(90deg, #0B2545 0%, #2A6DB5 100%); }
        .kh-mg-card-bar-ssw    { background: linear-gradient(90deg, #0F766E 0%, #1E3A5F 100%); }

        .kh-mg-card-top-edu    { background: linear-gradient(180deg, rgba(236, 71, 36, 0.045) 0%, rgba(255, 255, 255, 0) 100%); }
        .kh-mg-card-top-travel { background: linear-gradient(180deg, rgba(42, 109, 181, 0.05) 0%, rgba(255, 255, 255, 0) 100%); }
        .kh-mg-card-top-ssw    { background: linear-gradient(180deg, rgba(15, 118, 110, 0.05) 0%, rgba(255, 255, 255, 0) 100%); }

        .kh-mg-logo-tile {
            width: 60px;
            height: 60px;
            padding: 7px;
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(226, 232, 240, 0.95);
            box-shadow: 0 6px 18px -4px rgba(15, 23, 42, 0.12), inset 0 1px 0 #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        @media (min-width: 640px) {
            .kh-mg-logo-tile {
                width: 64px;
                height: 64px;
                padding: 7px;
                border-radius: 16px;
            }
        }
        @media (min-width: 1024px) and (max-width: 1240px) {
            .kh-mg-logo-tile {
                width: 56px;
                height: 56px;
                padding: 6px;
                border-radius: 14px;
            }
        }
        .kh-mg-card:hover .kh-mg-logo-tile {
            transform: scale(1.06) translateY(-2px);
            box-shadow: 0 12px 24px -6px rgba(15, 23, 42, 0.18);
        }

        .kh-mg-btn-edu {
            background: linear-gradient(90deg, #5F849A 0%, #EA7A1C 55%, #EC4724 100%);
            box-shadow: 0 10px 22px -6px rgba(236, 71, 36, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.28);
        }
        .kh-mg-btn-edu:hover { filter: brightness(0.97); transform: translateY(-1px); box-shadow: 0 14px 26px -6px rgba(236, 71, 36, 0.55); }

        .kh-mg-btn-travel {
            background: linear-gradient(90deg, #0B2545 0%, #1d4e89 100%);
            box-shadow: 0 10px 22px -6px rgba(11, 37, 69, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }
        .kh-mg-btn-travel:hover { filter: brightness(1.08); transform: translateY(-1px); box-shadow: 0 14px 26px -6px rgba(11, 37, 69, 0.55); }

        .kh-mg-btn-ssw {
            background: linear-gradient(90deg, #0F766E 0%, #1E3A5F 100%);
            box-shadow: 0 10px 22px -6px rgba(15, 118, 110, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }
        .kh-mg-btn-ssw:hover { filter: brightness(1.08); transform: translateY(-1px); box-shadow: 0 14px 26px -6px rgba(15, 118, 110, 0.55); }

        .kh-mg-trust-bar {
            margin-top: 34px;
            display: grid;
            grid-template-columns: 1fr;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            border: 1px solid var(--kh-border-subtle);
            border-radius: 22px;
            box-shadow: 0 10px 30px -8px rgba(15, 23, 42, 0.08), inset 0 1px 0 #ffffff;
            padding: 16px 20px;
        }
        .kh-mg-trust-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 0;
        }
        .kh-mg-trust-item:first-child {
            padding-top: 4px;
        }
        .kh-mg-trust-item:last-child {
            padding-bottom: 4px;
        }
        .kh-mg-trust-item + .kh-mg-trust-item {
            border-top: 1px solid rgba(226, 232, 240, 0.95);
        }
        @media (min-width: 768px) {
            .kh-mg-trust-bar {
                margin-top: 40px;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                padding: 22px 28px;
            }
            .kh-mg-trust-item {
                padding: 4px 24px;
            }
            .kh-mg-trust-item:first-child {
                padding-top: 4px;
                padding-left: 0;
            }
            .kh-mg-trust-item:last-child {
                padding-bottom: 4px;
                padding-right: 0;
            }
            .kh-mg-trust-item + .kh-mg-trust-item {
                border-top: 0;
                border-left: 1px solid rgba(226, 232, 240, 0.95);
            }
        }
        .kh-mg-trust-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 17px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.85);
        }
        .kh-mg-trust-icon-edu {
            background: var(--kh-edu-tint);
            color: var(--kh-edu-primary);
            border: 1px solid var(--kh-edu-border);
        }
        .kh-mg-trust-icon-travel {
            background: var(--kh-tours-tint);
            color: var(--kh-tours-blue);
            border: 1px solid var(--kh-tours-border);
        }
        .kh-mg-trust-icon-ssw {
            background: var(--kh-ssw-tint);
            color: var(--kh-ssw-teal);
            border: 1px solid var(--kh-ssw-border);
        }
        .kh-mg-trust-title {
            margin: 0;
            font-size: 0.875rem;
            font-weight: 800;
            line-height: 1.3;
            color: var(--kh-ink-900);
        }
        .kh-mg-trust-desc {
            margin: 2px 0 0;
            font-size: 0.75rem;
            line-height: 1.45;
            color: var(--kh-ink-500);
        }

        /* Subpage Executive Hero & Section Framing (About & Contact) */
        .kh-mg-page-hero {
            position: relative;
            z-index: 10;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.96) 0%, rgba(248, 250, 252, 0.86) 100%);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(203, 213, 225, 0.85);
            box-shadow: 0 4px 20px -8px rgba(15, 23, 42, 0.06);
            padding: 40px 16px 38px;
        }
        @media (min-width: 640px) {
            .kh-mg-page-hero {
                padding: 56px 24px 52px;
            }
        }
        @media (min-width: 1024px) {
            .kh-mg-page-hero {
                padding: 64px 32px 58px;
            }
        }
        .kh-mg-page-hero-inner {
            max-width: 56rem;
            margin: 0 auto;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
        }
        @media (min-width: 640px) {
            .kh-mg-page-hero-inner {
                gap: 18px;
            }
        }
        .kh-mg-page-hero .kh-mg-hero-desc {
            max-width: 44rem;
        }
        .kh-mg-section {
            position: relative;
            z-index: 10;
            max-width: 74rem;
            margin-left: auto;
            margin-right: auto;
            padding: 36px 16px 56px;
        }
        @media (min-width: 640px) {
            .kh-mg-section {
                padding: 48px 24px 68px;
            }
        }
        @media (min-width: 1024px) {
            .kh-mg-section {
                padding: 56px 32px 76px;
            }
        }

        /* About Page: Story Editorial, Coordinate Strip, Impact Metrics, Pillar Highlights & The Khakehashi Way */
        .kh-mg-story-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            align-items: center;
            margin-bottom: 32px;
        }
        @media (min-width: 900px) {
            .kh-mg-story-grid {
                grid-template-columns: 1.08fr 0.92fr;
                gap: 32px;
                margin-bottom: 40px;
            }
        }
        .kh-mg-story-copy {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.96) 0%, rgba(248, 250, 252, 0.94) 100%);
            border: 1px solid var(--kh-border-subtle);
            border-radius: 24px;
            box-shadow: var(--kh-shadow-card);
            padding: 26px 22px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        @media (min-width: 640px) {
            .kh-mg-story-copy {
                padding: 32px 34px;
            }
        }
        .kh-mg-story-kicker {
            display: inline-flex;
            align-items: center;
            align-self: flex-start;
            gap: 8px;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--kh-edu-primary);
            background: var(--kh-edu-tint);
            border: 1px solid var(--kh-edu-border);
            padding: 5px 11px;
            border-radius: 9999px;
        }
        .kh-mg-story-title {
            margin: 0;
            font-size: 1.5rem;
            line-height: 1.22;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--kh-ink-900);
        }
        @media (min-width: 640px) {
            .kh-mg-story-title {
                font-size: 1.85rem;
            }
        }
        .kh-mg-story-lead {
            margin: 0;
            font-size: 0.96rem;
            line-height: 1.65;
            font-weight: 600;
            color: var(--kh-tours-navy);
        }
        .kh-mg-story-body {
            margin: 0;
            font-size: 0.9rem;
            line-height: 1.7;
            color: var(--kh-ink-700);
        }
        .kh-mg-coord-strip {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px 14px;
            padding: 10px 14px;
            margin-top: 4px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(203, 213, 225, 0.9);
            box-shadow: 0 2px 10px -3px rgba(15, 23, 42, 0.06);
            font-size: 11.5px;
            font-weight: 700;
            color: var(--kh-ink-700);
        }
        .kh-mg-coord-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }
        .kh-mg-coord-sep {
            width: 1px;
            height: 14px;
            background: rgba(203, 213, 225, 0.95);
        }
        .kh-mg-story-media {
            position: relative;
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid var(--kh-border-subtle);
            box-shadow: var(--kh-shadow-card);
            background: linear-gradient(135deg, #0B2545 0%, #1E3A5F 48%, #0F766E 100%);
            min-height: 290px;
            aspect-ratio: 4 / 3;
        }
        .kh-mg-story-media::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(11, 37, 69, 0.08) 0%, rgba(15, 23, 42, 0.72) 100%);
            pointer-events: none;
            z-index: 1;
        }
        .kh-mg-story-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .kh-mg-story-badge {
            position: absolute;
            left: 16px;
            right: 16px;
            bottom: 16px;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 16px;
            background: rgba(15, 23, 42, 0.80);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #ffffff;
            box-shadow: 0 12px 28px -8px rgba(15, 23, 42, 0.48);
        }
        .kh-mg-story-badge-title {
            margin: 0;
            font-size: 0.85rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.3;
        }
        .kh-mg-story-badge-sub {
            margin: 2px 0 0;
            font-size: 0.74rem;
            color: #cbd5e1;
            line-height: 1.35;
        }
        .kh-mg-story-badge-tag {
            flex-shrink: 0;
            padding: 5px 10px;
            border-radius: 9999px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            background: rgba(236, 71, 36, 0.22);
            border: 1px solid rgba(254, 215, 170, 0.45);
            color: #ffedd5;
            white-space: nowrap;
        }

        .kh-mg-metrics-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 32px;
        }
        @media (min-width: 900px) {
            .kh-mg-metrics-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 18px;
                margin-bottom: 40px;
            }
        }
        .kh-mg-metric-card {
            position: relative;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid var(--kh-border-subtle);
            border-radius: 20px;
            padding: 20px 18px 18px;
            box-shadow: 0 8px 22px -10px rgba(15, 23, 42, 0.08), inset 0 1px 0 #ffffff;
            display: flex;
            flex-direction: column;
            gap: 5px;
            overflow: hidden;
        }
        .kh-mg-metric-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #EC4724 0%, #2A6DB5 55%, #0F766E 100%);
        }
        .kh-mg-metric-edu::before { background: linear-gradient(90deg, #5F849A 0%, #EA7A1C 52%, #EC4724 100%); }
        .kh-mg-metric-travel::before { background: linear-gradient(90deg, #0B2545 0%, #2A6DB5 100%); }
        .kh-mg-metric-ssw::before { background: linear-gradient(90deg, #0F766E 0%, #1E3A5F 100%); }
        .kh-mg-metric-val {
            font-size: 1.55rem;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--kh-ink-900);
            font-variant-numeric: tabular-nums;
        }
        @media (min-width: 640px) {
            .kh-mg-metric-val {
                font-size: 1.75rem;
            }
        }
        .kh-mg-metric-label {
            font-size: 0.84rem;
            font-weight: 800;
            color: var(--kh-ink-900);
            line-height: 1.3;
        }
        .kh-mg-metric-sub {
            font-size: 0.74rem;
            line-height: 1.45;
            color: var(--kh-ink-500);
        }

        .kh-mg-pillar-highlights {
            list-style: none;
            margin: auto 0 0;
            padding: 12px 0 0;
            border-top: 1px dashed rgba(203, 213, 225, 0.85);
            display: flex;
            flex-direction: column;
            gap: 7px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--kh-ink-700);
        }
        .kh-mg-pillar-highlights li {
            display: flex;
            align-items: center;
            gap: 8px;
            line-height: 1.35;
        }
        .kh-mg-pillar-highlights i {
            font-size: 11px;
            flex-shrink: 0;
        }

        .kh-mg-way-grid {
            margin-top: 32px;
            display: grid;
            grid-template-columns: 1fr;
            gap: 18px;
        }
        @media (min-width: 768px) {
            .kh-mg-way-grid {
                margin-top: 40px;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 22px;
            }
        }
        .kh-mg-way-card {
            position: relative;
            background: linear-gradient(180deg, #ffffff 0%, #fcfdff 100%);
            border: 1px solid var(--kh-border-subtle);
            border-radius: 22px;
            padding: 24px;
            box-shadow: var(--kh-shadow-card);
            display: flex;
            flex-direction: column;
            gap: 10px;
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }
        .kh-mg-way-card:hover {
            transform: translateY(-4px);
        }
        .kh-mg-way-step {
            display: inline-flex;
            align-items: center;
            align-self: flex-start;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .kh-mg-way-title {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--kh-ink-900);
            line-height: 1.3;
        }
        .kh-mg-way-desc {
            margin: 0;
            font-size: 0.85rem;
            line-height: 1.65;
            color: var(--kh-ink-700);
        }

        /* About Page: Division Cards Footer Link & Corporate Pillars Strip */
        .kh-mg-about-link {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 4px 0;
            transition: opacity 0.18s ease, transform 0.2s ease;
        }
        .kh-mg-about-link i {
            font-size: 12px;
            transition: transform 0.2s ease;
        }
        .kh-mg-card:hover .kh-mg-about-link i.fa-arrow-right,
        .kh-mg-about-link:hover i.fa-arrow-right {
            transform: translateX(4px);
        }
        .kh-mg-card:hover .kh-mg-about-link i.fa-arrow-up-right-from-square,
        .kh-mg-about-link:hover i.fa-arrow-up-right-from-square {
            transform: translate(2px, -2px);
        }
        .kh-mg-about-link-edu { color: #c2410c !important; }
        .kh-mg-about-link-travel { color: #1d4ed8 !important; }
        .kh-mg-about-link-ssw { color: var(--kh-ssw-teal) !important; }

        .kh-mg-pillars-panel {
            margin-top: 32px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.96) 0%, rgba(248, 250, 252, 0.94) 100%);
            border: 1px solid var(--kh-border-subtle);
            border-radius: 24px;
            box-shadow: var(--kh-shadow-card);
            overflow: hidden;
        }
        @media (min-width: 640px) {
            .kh-mg-pillars-panel {
                margin-top: 40px;
            }
        }
        .kh-mg-pillars-head {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 22px 22px 18px;
            border-bottom: 1px solid rgba(226, 232, 240, 0.92);
            background: rgba(255, 255, 255, 0.72);
        }
        @media (min-width: 768px) {
            .kh-mg-pillars-head {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                padding: 24px 30px 20px;
            }
        }
        .kh-mg-pillars-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--kh-tours-navy);
        }
        .kh-mg-pillars-title {
            margin: 4px 0 0;
            font-size: 1.2rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--kh-ink-900);
        }
        @media (min-width: 640px) {
            .kh-mg-pillars-title {
                font-size: 1.35rem;
            }
        }
        .kh-mg-pillars-sub {
            margin: 0;
            font-size: 0.85rem;
            color: var(--kh-ink-500);
            max-width: 28rem;
            line-height: 1.5;
        }
        .kh-mg-pillars-grid {
            display: grid;
            grid-template-columns: 1fr;
        }
        .kh-mg-pillar-item {
            padding: 20px 22px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }
        .kh-mg-pillar-item + .kh-mg-pillar-item {
            border-top: 1px solid rgba(226, 232, 240, 0.92);
        }
        @media (min-width: 768px) {
            .kh-mg-pillars-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
            .kh-mg-pillar-item {
                padding: 24px 28px;
            }
            .kh-mg-pillar-item + .kh-mg-pillar-item {
                border-top: 0;
                border-left: 1px solid rgba(226, 232, 240, 0.92);
            }
        }
        .kh-mg-pillar-title {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 800;
            color: var(--kh-ink-900);
            line-height: 1.35;
        }
        .kh-mg-pillar-desc {
            margin: 5px 0 0;
            font-size: 0.84rem;
            line-height: 1.6;
            color: var(--kh-ink-700);
        }

        /* About Page: Partner CTA Banner */
        .kh-mg-cta-banner {
            margin-top: 32px;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 60%, #eff6ff 100%);
            border: 1px solid var(--kh-border-subtle);
            border-radius: 24px;
            box-shadow: var(--kh-shadow-card), inset 0 1px 0 rgba(255, 255, 255, 0.96);
            overflow: hidden;
        }
        @media (min-width: 640px) {
            .kh-mg-cta-banner {
                margin-top: 40px;
            }
        }
        .kh-mg-cta-banner-inner {
            padding: 26px 22px 28px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 20px;
        }
        @media (min-width: 640px) {
            .kh-mg-cta-banner-inner {
                padding: 34px 32px;
            }
        }
        @media (min-width: 900px) {
            .kh-mg-cta-banner-inner {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                text-align: left;
                padding: 36px 40px;
                gap: 28px;
            }
        }
        .kh-mg-cta-banner-copy {
            display: flex;
            flex-direction: column;
            gap: 8px;
            max-width: 38rem;
        }
        .kh-mg-cta-kicker {
            display: inline-flex;
            align-items: center;
            align-self: center;
            gap: 6px;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--kh-ssw-teal);
            background: var(--kh-ssw-tint);
            border: 1px solid var(--kh-ssw-border);
            padding: 4px 10px;
            border-radius: 9999px;
        }
        @media (min-width: 900px) {
            .kh-mg-cta-kicker {
                align-self: flex-start;
            }
        }
        .kh-mg-cta-banner-title {
            margin: 0;
            font-size: 1.4rem;
            line-height: 1.25;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--kh-ink-900);
        }
        @media (min-width: 640px) {
            .kh-mg-cta-banner-title {
                font-size: 1.6rem;
            }
        }
        .kh-mg-cta-banner-desc {
            margin: 0;
            font-size: 0.9rem;
            line-height: 1.6;
            color: var(--kh-ink-700);
        }
        .kh-mg-cta-banner-actions {
            display: flex;
            flex-direction: column;
            width: 100%;
            gap: 10px;
            flex-shrink: 0;
        }
        @media (min-width: 520px) {
            .kh-mg-cta-banner-actions {
                flex-direction: row;
                width: auto;
                justify-content: center;
            }
        }
        .kh-mg-btn-banner-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px 22px;
            border-radius: 12px;
            font-size: 0.875rem;
            font-weight: 700;
            color: #ffffff !important;
            background: linear-gradient(90deg, #0B2545 0%, #1d4e89 100%);
            box-shadow: 0 10px 22px -6px rgba(11, 37, 69, 0.42), inset 0 1px 0 rgba(255, 255, 255, 0.22);
            transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
            white-space: nowrap;
        }
        .kh-mg-btn-banner-primary:hover {
            filter: brightness(1.08);
            transform: translateY(-1px);
            box-shadow: 0 14px 26px -6px rgba(11, 37, 69, 0.52);
        }
        .kh-mg-btn-banner-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px 20px;
            border-radius: 12px;
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--kh-ink-900) !important;
            background: #ffffff;
            border: 1px solid rgba(203, 213, 225, 0.95);
            box-shadow: 0 2px 6px -2px rgba(15, 23, 42, 0.06);
            transition: background-color 0.18s ease, border-color 0.18s ease, transform 0.18s ease;
            white-space: nowrap;
        }
        .kh-mg-btn-banner-secondary:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
            transform: translateY(-1px);
        }
        .kh-mg-btn-banner-primary:focus-visible,
        .kh-mg-btn-banner-secondary:focus-visible {
            outline: 2px solid var(--kh-tours-blue);
            outline-offset: 2px;
        }

        /* Contact Page: Quick Routing Desks & Split Panels */
        .kh-mg-contact-stack {
            display: flex;
            flex-direction: column;
            gap: 28px;
        }
        @media (min-width: 640px) {
            .kh-mg-contact-stack {
                gap: 36px;
            }
        }
        .kh-mg-desk-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }
        @media (min-width: 768px) {
            .kh-mg-desk-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 20px;
            }
        }
        .kh-mg-desk-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px 20px 20px 22px;
            background: linear-gradient(180deg, #ffffff 0%, #fcfdff 100%);
            border: 1px solid var(--kh-border-subtle);
            border-radius: 20px;
            box-shadow: 0 4px 16px -4px rgba(15, 23, 42, 0.06), inset 0 1px 0 rgba(255, 255, 255, 0.95);
            overflow: hidden;
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.22s ease;
        }
        .kh-mg-desk-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }
        .kh-mg-desk-edu::before { background: linear-gradient(90deg, #5F849A 0%, #EA7A1C 52%, #EC4724 100%); }
        .kh-mg-desk-travel::before { background: linear-gradient(90deg, #0B2545 0%, #2A6DB5 100%); }
        .kh-mg-desk-ssw::before { background: linear-gradient(90deg, #0F766E 0%, #1E3A5F 100%); }
        .kh-mg-desk-card:hover {
            transform: translateY(-4px);
        }
        .kh-mg-desk-edu:hover {
            border-color: rgba(236, 71, 36, 0.36);
            box-shadow: 0 14px 28px -8px rgba(236, 71, 36, 0.18), 0 4px 10px -2px rgba(15, 23, 42, 0.06);
        }
        .kh-mg-desk-travel:hover {
            border-color: rgba(42, 109, 181, 0.38);
            box-shadow: 0 14px 28px -8px rgba(42, 109, 181, 0.20), 0 4px 10px -2px rgba(15, 23, 42, 0.06);
        }
        .kh-mg-desk-ssw:hover {
            border-color: rgba(15, 118, 110, 0.38);
            box-shadow: 0 14px 28px -8px rgba(15, 118, 110, 0.20), 0 4px 10px -2px rgba(15, 23, 42, 0.06);
        }
        .kh-mg-desk-card:focus-visible {
            outline: 2px solid var(--kh-tours-blue);
            outline-offset: 2px;
        }
        .kh-mg-desk-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 19px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.85);
            transition: transform 0.22s ease;
        }
        .kh-mg-desk-card:hover .kh-mg-desk-icon {
            transform: scale(1.06);
        }
        .kh-mg-desk-content {
            min-width: 0;
            flex: 1 1 auto;
        }
        .kh-mg-desk-kicker {
            margin: 0;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            line-height: 1.3;
        }
        .kh-mg-desk-value {
            margin: 3px 0 0;
            font-size: 0.92rem;
            font-weight: 800;
            color: var(--kh-ink-900);
            line-height: 1.35;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .kh-mg-desk-sub {
            margin: 2px 0 0;
            font-size: 0.76rem;
            color: var(--kh-ink-500);
            line-height: 1.35;
        }

        .kh-mg-contact-split {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            align-items: stretch;
        }
        @media (min-width: 1024px) {
            .kh-mg-contact-split {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 28px;
            }
        }
        .kh-mg-panel {
            position: relative;
            background: linear-gradient(180deg, #ffffff 0%, #fcfdff 100%);
            border: 1px solid var(--kh-border-subtle);
            border-radius: 24px;
            box-shadow: var(--kh-shadow-card);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .kh-mg-panel-body {
            padding: 24px 20px 26px;
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
        }
        @media (min-width: 640px) {
            .kh-mg-panel-body {
                padding: 32px 34px 34px;
            }
        }
        .kh-mg-panel-head {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 20px;
        }
        .kh-mg-panel-title {
            margin: 0;
            font-size: 1.45rem;
            line-height: 1.25;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--kh-ink-900);
        }

        /* Contact Form 7 Executive Wrapper (neutralizes CF7 markup typo classes) */
        .kh-mg-contact-form {
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
        }
        .kh-mg-contact-form .wpcf7,
        .kh-mg-contact-form .wpcf7-form {
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
        }
        .kh-mg-contact-form .wpcf7-form > div {
            display: flex;
            flex-direction: column;
            gap: 16px;
            flex: 1 1 auto;
        }
        .kh-mg-contact-form p {
            margin: 0;
        }
        .kh-mg-contact-form p > br {
            display: none;
        }
        .kh-mg-contact-form label {
            display: inline-block;
            margin-bottom: 6px;
            font-size: 0.84rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            color: var(--kh-ink-900);
        }
        .kh-mg-contact-form .wpcf7-form-control-wrap {
            display: block;
            width: 100%;
        }
        .kh-mg-contact-form input[type="text"],
        .kh-mg-contact-form input[type="email"],
        .kh-mg-contact-form input[type="tel"],
        .kh-mg-contact-form select,
        .kh-mg-contact-form textarea {
            display: block;
            width: 100%;
            box-sizing: border-box;
            font-family: inherit;
            font-size: 1rem;
            line-height: 1.5;
            color: var(--kh-ink-900);
            background-color: #f8fafc;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            padding: 11px 14px;
            margin: 0;
            box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.03);
            transition: border-color 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;
        }
        .kh-mg-contact-form input[type="text"],
        .kh-mg-contact-form input[type="email"],
        .kh-mg-contact-form input[type="tel"],
        .kh-mg-contact-form select {
            min-height: 48px;
        }
        .kh-mg-contact-form textarea {
            min-height: 136px;
            resize: vertical;
        }
        .kh-mg-contact-form input::placeholder,
        .kh-mg-contact-form textarea::placeholder {
            color: #94a3b8;
        }
        .kh-mg-contact-form input[type="text"]:hover,
        .kh-mg-contact-form input[type="email"]:hover,
        .kh-mg-contact-form input[type="tel"]:hover,
        .kh-mg-contact-form select:hover,
        .kh-mg-contact-form textarea:hover {
            border-color: #94a3b8;
            background-color: #ffffff;
        }
        .kh-mg-contact-form input[type="text"]:focus,
        .kh-mg-contact-form input[type="email"]:focus,
        .kh-mg-contact-form input[type="tel"]:focus,
        .kh-mg-contact-form select:focus,
        .kh-mg-contact-form textarea:focus {
            background-color: #ffffff;
            border-color: var(--kh-edu-primary);
            outline: 2px solid transparent;
            box-shadow: 0 0 0 3px rgba(236, 71, 36, 0.16), 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .kh-mg-contact-form input[aria-invalid="true"],
        .kh-mg-contact-form textarea[aria-invalid="true"],
        .kh-mg-contact-form select[aria-invalid="true"] {
            border-color: #dc2626;
            background-color: #fef2f2;
        }
        .kh-mg-contact-form input[type="submit"] {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 48px;
            padding: 13px 22px;
            margin-top: 4px;
            font-family: inherit;
            font-size: 0.92rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            color: #ffffff !important;
            background: linear-gradient(90deg, #5F849A 0%, #EA7A1C 55%, #EC4724 100%) !important;
            border: 0 !important;
            border-radius: 12px !important;
            cursor: pointer;
            box-shadow: 0 10px 22px -6px rgba(236, 71, 36, 0.42), inset 0 1px 0 rgba(255, 255, 255, 0.28) !important;
            transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.2s ease, filter 0.2s ease;
        }
        .kh-mg-contact-form input[type="submit"]:hover {
            filter: brightness(0.97);
            transform: translateY(-1px) !important;
            box-shadow: 0 14px 26px -6px rgba(236, 71, 36, 0.52) !important;
        }
        .kh-mg-contact-form input[type="submit"]:focus-visible {
            outline: 2px solid var(--kh-tours-navy);
            outline-offset: 2px;
        }
        .kh-mg-contact-form .wpcf7-spinner {
            margin: 8px auto 0;
            display: block;
        }
        .kh-mg-contact-form .wpcf7-not-valid-tip {
            display: block;
            margin-top: 6px;
            font-size: 0.78rem;
            font-weight: 600;
            color: #b91c1c;
        }
        .kh-mg-contact-form .wpcf7-response-output {
            margin: 14px 0 0 !important;
            padding: 11px 14px !important;
            border-radius: 12px !important;
            font-size: 0.84rem !important;
            font-weight: 600 !important;
            line-height: 1.45 !important;
        }
        .kh-mg-contact-form .wpcf7-form.invalid .wpcf7-response-output,
        .kh-mg-contact-form .wpcf7-form.unaccepted .wpcf7-response-output,
        .kh-mg-contact-form .wpcf7-form.failed .wpcf7-response-output {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }
        .kh-mg-contact-form .wpcf7-form.sent .wpcf7-response-output {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        /* Contact Page: Head Office Details, Office Hours & Map Frame */
        .kh-mg-office-body {
            justify-content: space-between;
            gap: 22px;
        }
        .kh-mg-office-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .kh-mg-office-row {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 14px;
            background: #f8fafc;
            border: 1px solid rgba(226, 232, 240, 0.9);
        }
        .kh-mg-office-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 14px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.85);
        }
        .kh-mg-office-text {
            font-size: 0.86rem;
            line-height: 1.45;
            color: var(--kh-ink-700);
            min-width: 0;
        }
        .kh-mg-office-label {
            display: block;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--kh-ink-500);
            margin-bottom: 1px;
        }
        .kh-mg-office-value {
            color: var(--kh-ink-900);
            font-weight: 600;
            word-break: break-word;
        }
        .kh-mg-office-link {
            color: var(--kh-ink-900) !important;
            font-weight: 700;
            transition: color 0.16s ease;
        }
        .kh-mg-office-link:hover {
            color: var(--kh-tours-blue) !important;
        }
        .kh-mg-hours-bar {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 14px;
            padding: 7px 12px;
            border-radius: 9999px;
            background: var(--kh-ssw-tint);
            border: 1px solid var(--kh-ssw-border);
            color: var(--kh-ssw-teal);
            font-size: 11.5px;
            font-weight: 700;
            line-height: 1.3;
        }
        .kh-mg-hours-dot {
            width: 7px;
            height: 7px;
            border-radius: 9999px;
            background: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.18);
            flex-shrink: 0;
        }
        .kh-mg-map-frame {
            position: relative;
            width: 100%;
            height: 260px;
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid var(--kh-border-subtle);
            background:
                radial-gradient(circle at 50% 42%, rgba(42, 109, 181, 0.08) 0%, transparent 60%),
                linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.06), 0 6px 18px -6px rgba(15, 23, 42, 0.08);
        }
        @media (min-width: 1024px) {
            .kh-mg-map-frame {
                height: 300px;
            }
        }
        .kh-mg-map-placeholder {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: var(--kh-ink-500);
            font-size: 0.8rem;
            font-weight: 700;
            pointer-events: none;
            z-index: 0;
        }
        .kh-mg-map-placeholder i {
            font-size: 22px;
            color: var(--kh-tours-blue);
            opacity: 0.75;
        }
        .kh-mg-map-frame iframe {
            position: relative;
            z-index: 1;
            display: block;
            width: 100%;
            height: 100%;
            border: 0;
        }

        /* Shared Main Gate Corporate Footer */
        .kh-mg-footer {
            position: relative;
            z-index: 10;
            background: linear-gradient(180deg, #0f172a 0%, #09111f 100%);
            color: #cbd5e1;
            border-top: 1px solid #1e293b;
        }
        .kh-mg-footer a,
        .kh-mg-footer a:visited {
            text-decoration: none;
        }
        .kh-mg-footer-inner {
            max-width: 80rem;
            margin-left: auto;
            margin-right: auto;
            padding: 44px 16px 36px;
            display: grid;
            grid-template-columns: 1fr;
            gap: 32px;
        }
        @media (min-width: 640px) {
            .kh-mg-footer-inner {
                padding: 48px 24px 40px;
            }
        }
        @media (min-width: 768px) {
            .kh-mg-footer-inner {
                grid-template-columns: 1.2fr 1fr 1fr;
                gap: 40px;
            }
        }
        @media (min-width: 1024px) {
            .kh-mg-footer-inner {
                padding: 52px 32px 44px;
            }
        }
        .kh-mg-footer-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .kh-mg-footer-logo-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            flex-shrink: 0;
        }
        .kh-mg-footer-logo {
            height: 36px;
            width: auto;
            display: block;
            object-fit: contain;
        }
        .kh-mg-footer-name {
            font-size: 1rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.015em;
            text-transform: uppercase;
        }
        .kh-mg-footer-tagline {
            margin: 12px 0 0;
            font-size: 0.875rem;
            line-height: 1.6;
            color: #94a3b8;
            max-width: 24rem;
        }
        .kh-mg-footer-heading {
            margin: 0 0 12px;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #ffffff;
        }
        .kh-mg-footer-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-size: 0.875rem;
        }
        .kh-mg-footer-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #cbd5e1 !important;
            transition: color 0.18s ease, transform 0.18s ease;
        }
        .kh-mg-footer-link:hover {
            color: #ffffff !important;
        }
        .kh-mg-footer-link-edu:hover {
            color: #fb923c !important;
        }
        .kh-mg-footer-link-travel:hover {
            color: #60a5fa !important;
        }
        .kh-mg-footer-link-ssw:hover {
            color: #2dd4bf !important;
        }
        .kh-mg-footer-arrow {
            display: inline-block;
            transition: transform 0.18s ease;
        }
        .kh-mg-footer-link:hover .kh-mg-footer-arrow {
            transform: translateX(3px);
        }
        .kh-mg-footer-link:focus-visible,
        .kh-mg-back-top:focus-visible {
            outline: 2px solid #60a5fa;
            outline-offset: 2px;
            border-radius: 6px;
        }
        .kh-mg-footer-address {
            padding-top: 6px;
            font-size: 0.76rem;
            line-height: 1.5;
            color: #94a3b8;
        }
        .kh-mg-footer-bottom {
            border-top: 1px solid #1e293b;
            padding: 18px 16px 24px;
        }
        @media (min-width: 640px) {
            .kh-mg-footer-bottom {
                padding: 20px 24px 26px;
            }
        }
        @media (min-width: 1024px) {
            .kh-mg-footer-bottom {
                padding: 20px 32px 26px;
            }
        }
        .kh-mg-footer-bottom-inner {
            max-width: 80rem;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-align: center;
        }
        .kh-mg-footer-copy {
            margin: 0;
            font-size: 0.76rem;
            color: #94a3b8;
        }

        /* Footer Grouped Division Social Links */
        .kh-mg-footer-socials-grid {
            max-width: 80rem;
            margin: 0 auto;
            padding: 0 16px 28px;
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }
        @media (min-width: 640px) {
            .kh-mg-footer-socials-grid {
                padding: 0 24px 32px;
            }
        }
        @media (min-width: 768px) {
            .kh-mg-footer-socials-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 20px;
            }
        }
        @media (min-width: 1024px) {
            .kh-mg-footer-socials-grid {
                padding: 0 32px 34px;
            }
        }
        .kh-mg-footer-social-group {
            padding: 14px 16px;
            border-radius: 16px;
            background: rgba(15, 23, 42, 0.55);
            border: 1px solid rgba(51, 65, 85, 0.75);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .kh-mg-footer-social-title {
            margin: 0;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #e2e8f0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .kh-mg-footer-social-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .kh-mg-footer-social-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 9999px;
            font-size: 11.5px;
            font-weight: 700;
            color: #cbd5e1 !important;
            background: rgba(30, 41, 59, 0.9);
            border: 1px solid rgba(71, 85, 105, 0.7);
            transition: color 0.18s ease, border-color 0.18s ease, background-color 0.18s ease, transform 0.18s ease;
        }
        .kh-mg-footer-social-pill:hover {
            color: #ffffff !important;
            background: rgba(51, 65, 85, 0.95);
            border-color: rgba(148, 163, 184, 0.85);
            transform: translateY(-1px);
        }

        /* Bottom-Right Floating Action Dock & Scroll-Triggered Back-to-Top */
        .kh-mg-dock {
            position: fixed;
            right: 14px;
            bottom: 14px;
            z-index: 9995;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
        }
        @media (min-width: 640px) {
            .kh-mg-dock {
                right: 24px;
                bottom: 24px;
                gap: 12px;
            }
        }
        .kh-mg-dock-list {
            display: none;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
        }
        .kh-mg-dock-list.is-open {
            display: flex;
        }
        @media (min-width: 640px) {
            .kh-mg-dock-list {
                display: flex !important;
                gap: 11px;
            }
        }
        .kh-mg-dock-item {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }
        .kh-mg-dock-label {
            position: absolute;
            right: 58px;
            padding: 5px 10px;
            border-radius: 8px;
            background: #0f172a;
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            white-space: nowrap;
            opacity: 0;
            transform: translateX(4px);
            pointer-events: none;
            box-shadow: 0 8px 20px -4px rgba(15, 23, 42, 0.4);
            transition: opacity 0.2s ease, transform 0.2s ease;
        }
        .kh-mg-dock-item:hover .kh-mg-dock-label,
        .kh-mg-dock-item:focus-within .kh-mg-dock-label {
            opacity: 1;
            transform: translateX(0);
        }
        @media (max-width: 639px) {
            .kh-mg-dock-list.is-open .kh-mg-dock-label {
                position: static;
                opacity: 1;
                transform: none;
                pointer-events: auto;
            }
        }
        .kh-mg-dock-btn {
            position: relative;
            width: 46px;
            height: 46px;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff !important;
            font-size: 20px;
            border: 2px solid #ffffff;
            box-shadow: 0 10px 24px -6px rgba(15, 23, 42, 0.38);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            text-decoration: none;
        }
        @media (min-width: 640px) {
            .kh-mg-dock-btn {
                width: 48px;
                height: 48px;
                font-size: 21px;
            }
        }
        .kh-mg-dock-btn:hover {
            transform: scale(1.08);
        }
        .kh-mg-dock-wa-edu {
            background: linear-gradient(135deg, #22c55e 0%, #15803d 100%);
            box-shadow: 0 10px 22px -6px rgba(21, 128, 61, 0.48), 0 0 0 2px #EC4724;
        }
        .kh-mg-dock-wa-tours {
            background: linear-gradient(135deg, #16a34a 0%, #14532d 100%);
            box-shadow: 0 10px 22px -6px rgba(20, 83, 45, 0.48), 0 0 0 2px #2A6DB5;
        }
        .kh-mg-dock-wa-ssw {
            background: linear-gradient(135deg, #14b8a6 0%, #0f766e 100%);
            box-shadow: 0 10px 22px -6px rgba(15, 118, 110, 0.48), 0 0 0 2px #0F766E;
        }
        .kh-mg-dock-badge {
            position: absolute;
            top: -5px;
            left: -5px;
            padding: 2px 5px;
            border-radius: 9999px;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            background: #0f172a;
            color: #ffffff;
            border: 1.5px solid #ffffff;
            line-height: 1;
            pointer-events: none;
        }
        .kh-mg-dock-toggle {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 14px;
            border-radius: 9999px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            background: linear-gradient(90deg, #15803d 0%, #0f766e 100%);
            color: #ffffff;
            font-family: inherit;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.02em;
            cursor: pointer;
            box-shadow: 0 10px 26px -6px rgba(15, 118, 110, 0.5);
            transition: transform 0.18s ease;
        }
        .kh-mg-dock-toggle:active {
            transform: scale(0.96);
        }
        @media (min-width: 640px) {
            .kh-mg-dock-toggle {
                display: none !important;
            }
        }
        .kh-mg-back-top {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            padding: 0;
            border-radius: 9999px;
            border: 2px solid rgba(255, 255, 255, 0.85);
            background: linear-gradient(135deg, #0B2545 0%, #2A6DB5 100%);
            color: #ffffff;
            font-family: inherit;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 10px 24px -6px rgba(11, 37, 69, 0.48);
            transition: transform 0.22s ease, opacity 0.22s ease, box-shadow 0.22s ease;
        }
        @media (min-width: 640px) {
            .kh-mg-back-top {
                width: 48px;
                height: 48px;
            }
        }
        .kh-mg-back-top.is-hidden {
            display: none;
        }
        .kh-mg-back-top:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px -6px rgba(11, 37, 69, 0.58);
        }
        .kh-mg-dock-btn:focus-visible,
        .kh-mg-dock-toggle:focus-visible,
        .kh-mg-back-top:focus-visible,
        .kh-mg-footer-social-pill:focus-visible {
            outline: 2px solid #60a5fa;
            outline-offset: 2px;
        }

        /* Testimonial Active Slide Styles */
        .slide-item { display: none; }
        .slide-item.active { display: block; animation: smoothFade 0.6s cubic-bezier(0.4, 0, 0.2, 1); }
        @keyframes smoothFade {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <?php
    remove_action( 'wp_head', 'wp_site_icon', 99 );
    wp_head();
    ?>
</head>
<body <?php body_class( 'bg-slate-50 text-slate-900 antialiased' ); ?>>
<?php wp_body_open(); ?>

<?php
$mg_hdr       = function_exists( 'kh_get_maingate_settings' ) ? kh_get_maingate_settings() : array();
$mg_hdr_logo  = ! empty( $mg_hdr['portal_logo'] ) ? $mg_hdr['portal_logo'] : ( get_template_directory_uri() . '/assets/Group.png' );
$mg_hdr_name  = ! empty( $mg_hdr['portal_name'] ) ? $mg_hdr['portal_name'] : 'Khakehashi Group';
$is_mg_home   = is_front_page();
$is_mg_about  = is_page( 'group-about' ) || is_page_template( 'page-group-about.php' );
$is_mg_contact = is_page( 'group-contact' ) || is_page_template( 'page-group-contact.php' );
?>
<div class="kh-mg-ribbon"></div>
<header class="kh-mg-nav" id="khMgHeader">
    <div class="kh-mg-header-inner">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="kh-mg-brand">
            <img src="<?php echo esc_url( $mg_hdr_logo ); ?>" alt="<?php echo esc_attr( $mg_hdr_name ); ?>" class="kh-mg-brand-logo">
            <div class="kh-mg-brand-text">
                <span class="kh-mg-brand-title"><?php echo esc_html( $mg_hdr_name ); ?></span>
                <span class="kh-mg-brand-sub">Nepal &times; Japan Bridge</span>
            </div>
        </a>

        <nav class="kh-mg-desktop-nav" aria-label="Main Gate Navigation">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="kh-mg-nav-link <?php echo $is_mg_home ? 'is-active' : ''; ?>"<?php echo $is_mg_home ? ' aria-current="page"' : ''; ?>>Home</a>
            <a href="<?php echo esc_url( home_url( '/group-about/' ) ); ?>" class="kh-mg-nav-link <?php echo $is_mg_about ? 'is-active' : ''; ?>"<?php echo $is_mg_about ? ' aria-current="page"' : ''; ?>>About</a>
            <a href="<?php echo esc_url( home_url( '/group-contact/' ) ); ?>" class="kh-mg-nav-link <?php echo $is_mg_contact ? 'is-active' : ''; ?>"<?php echo $is_mg_contact ? ' aria-current="page"' : ''; ?>>Contact</a>
            <?php if ( function_exists( 'kh_render_edu_lang_switcher' ) ) : ?>
                <div class="kh-mg-switcher-wrap"><?php kh_render_edu_lang_switcher(); ?></div>
            <?php endif; ?>
        </nav>

        <div class="kh-mg-mobile-actions">
            <?php if ( function_exists( 'kh_render_edu_lang_switcher' ) ) : ?>
                <?php kh_render_edu_lang_switcher(); ?>
            <?php endif; ?>
            <button type="button" id="khMgMenuBtn" class="kh-mg-menu-btn" aria-label="Toggle menu" aria-expanded="false" aria-controls="khMgMobileNav">
                <i class="fa-solid fa-bars text-base" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <nav id="khMgMobileNav" class="kh-mg-mobile-nav" aria-label="Main Gate Mobile Navigation" aria-hidden="true">
        <div class="kh-mg-mobile-nav-inner">
            <div class="kh-mg-mobile-nav-list">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="kh-mg-nav-link <?php echo $is_mg_home ? 'is-active' : ''; ?>"<?php echo $is_mg_home ? ' aria-current="page"' : ''; ?>>Home</a>
                <a href="<?php echo esc_url( home_url( '/group-about/' ) ); ?>" class="kh-mg-nav-link <?php echo $is_mg_about ? 'is-active' : ''; ?>"<?php echo $is_mg_about ? ' aria-current="page"' : ''; ?>>About</a>
                <a href="<?php echo esc_url( home_url( '/group-contact/' ) ); ?>" class="kh-mg-nav-link <?php echo $is_mg_contact ? 'is-active' : ''; ?>"<?php echo $is_mg_contact ? ' aria-current="page"' : ''; ?>>Contact</a>
            </div>
        </div>
    </nav>
</header>
<script>
(function(){
    var hdr = document.getElementById('khMgHeader');
    if (hdr) {
        var syncScroll = function() {
            hdr.classList.toggle('is-scrolled', window.scrollY > 10);
        };
        syncScroll();
        window.addEventListener('scroll', syncScroll, { passive: true });
    }
    var btn = document.getElementById('khMgMenuBtn');
    var nav = document.getElementById('khMgMobileNav');
    if (!btn || !nav) return;
    var icon = btn.querySelector('i');
    var setOpen = function(open) {
        nav.classList.toggle('is-open', open);
        nav.setAttribute('aria-hidden', open ? 'false' : 'true');
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (icon) {
            icon.classList.toggle('fa-bars', !open);
            icon.classList.toggle('fa-xmark', open);
        }
    };
    btn.addEventListener('click', function(){
        setOpen(!nav.classList.contains('is-open'));
    });
    document.addEventListener('keydown', function(e){
        if (e.key === 'Escape' && nav.classList.contains('is-open')) {
            setOpen(false);
            btn.focus();
        }
    });
    window.addEventListener('resize', function(){
        if (window.innerWidth >= 640 && nav.classList.contains('is-open')) {
            setOpen(false);
        }
    });
})();
</script>
