@extends('web.layouts.app')
@section('content')

<link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    *,
    *::before,
    *::after {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    :root {
        --black: #0a0a0a;
        --white: #ffffff;
        --off-white: #f7f6f3;
        --navy: #0b1f3a;
        --teal: #00c2a8;
        --teal-light: #e6faf8;
        --gray: #f0efeb;
        --text: #1a1a1a;
        --muted: #6b7280;
        --border: #e5e5e5;
        --nav-h: 76px;
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        font-family: 'Lora', serif;
        font-size: 16px;
        color: var(--text);
    }

    /* ── NAV ── */
    nav {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: var(--nav-h);
        background: var(--white);
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 56px;
        z-index: 200;
    }

    .nav-logo img {
        height: 32px;
    }

    .nav-links {
        display: flex;
        align-items: center;
        gap: 8px;
        list-style: none;
    }

    .nav-links a {
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        color: var(--text);
        font-size: 13px;
        font-weight: 500;
        letter-spacing: 0.04em;
        text-transform: lowercase;
        padding: 8px 14px;
        border-radius: 4px;
        transition: background 0.2s, color 0.2s;
    }

    .nav-links .wave {
        width: 16px;
        opacity: 0.4;
    }

    .nav-links a:hover {
        background: var(--gray);
    }

    .nav-cta {
        background: var(--teal) !important;
        color: var(--white) !important;
        padding: 10px 22px !important;
        border-radius: 4px;
        font-weight: 600 !important;
    }

    .nav-cta:hover {
        background: #00a890 !important;
    }

    /* ── HERO ── */
    #hero {
        min-height: 100vh;
        padding-top: var(--nav-h);
        background: var(--navy);
        color: var(--white);
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    .hero-left {
        padding: 80px 56px 80px 56px;
        z-index: 2;
    }

    /* ── CONTACT ── */
    .contact-info {
        padding-top: 8px;
    }

    .contact-tagline {
        font-family: 'Lora', serif;
        font-size: clamp(28px, 3vw, 28px);
        font-weight: 800;
        color: var(--navy);
        line-height: 1.1;
        margin-bottom: 20px;
        letter-spacing: -0.02em;
    }

    .contact-tagline span {
        color: #7a0d7d;
    }

    .contact-body {
        font-size: 15px;
        line-height: 1.8;
        color: var(--muted);
        margin-bottom: 36px;
    }

    .contact-highlights {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .contact-highlight {
        display: flex;
        align-items: center;
        gap: 14px;
        font-size: 14px;
        color: var(--navy);
        font-weight: 500;
    }

    .ch-dot {
        width: 8px;
        height: 8px;
        background: var(--navy);
        border-radius: 50%;
        flex-shrink: 0;
    }

    /* Rotating words */
    .hero-tagline {
        font-family: 'Lora', serif;
        font-size: clamp(52px, 7vw, 70px);
        font-weight: 800;
        line-height: 1.2;
        text-transform: uppercase;
        margin-bottom: 40px;
    }

    .tagline-child {
        font-size: clamp(52px, 7vw, 20px);
    }

    .hero-word-rotate {
        color: var(--teal);
        display: inline-block;
        font-size: clamp(52px, 7vw, 20px);
        position: relative;
        min-width: 280px;
    }

    .hero-subtitle {
        font-family: 'Lora', serif;
        font-size: clamp(20px, 2.5vw, 32px);
        font-weight: 500;
        color: rgba(255, 255, 255, 0.85);
        line-height: 1.3;
        margin-bottom: 6px;
    }

    .hero-body {
        font-size: 15px;
        line-height: 1.8;
        color: rgba(255, 255, 255, 0.65);
        max-width: 480px;
        margin-bottom: 48px;
    }

    .hero-ctas {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 28px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
        letter-spacing: 0.02em;
    }

    .btn-primary {
        background: var(--teal);
        color: var(--white);
    }

    .btn-primary:hover {
        background: #00a890;
    }

    .btn-ghost {
        background: transparent;
        color: var(--white);
        border: 1.5px solid rgba(255, 255, 255, 0.3);
    }

    .btn-ghost:hover {
        border-color: var(--teal);
        color: var(--teal);
    }

    .btn img {
        width: 18px;
        filter: invert(1);
    }

    .btn-primary img {
        filter: invert(1);
    }

    .hero-right {
        position: relative;
        height: 100%;
        min-height: 500px;
    }

    .hero-right img.hero-photo {
        position: absolute;
        right: 0;
        bottom: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
    }

    .hero-shape {
        position: absolute;
        bottom: 0;
        left: -60px;
        width: 180px;
        z-index: 3;
    }

    .hero-icon {
        position: absolute;
        top: 48px;
        right: 48px;
        width: 64px;
        opacity: 0.8;
    }

    .scroll-indicator {
        position: absolute;
        bottom: 36px;
        left: 56px;
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 5;
    }

    .scroll-indicator img {
        width: 32px;
        filter: invert(1) opacity(0.5);
        animation: bounce 2s infinite;
    }

    .scroll-indicator span {
        font-size: 11px;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.4);
    }

    @keyframes bounce {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(8px);
        }
    }

    /* ── LOGOS ── */
    #logos {
        background: var(--off-white);
        padding: 48px 56px;
        overflow: hidden;
    }

    #logos h2 {
        font-family: 'Lora', serif;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 32px;
        color: var(--navy);
    }

    .logos-track-wrap {
        overflow: hidden;
    }

    .logos-track {
        display: flex;
        gap: 48px;
        align-items: center;
        animation: scroll-logos 20s linear infinite;
        width: max-content;
    }

    .logos-track img {
        height: 28px;
        width: auto;
        filter: grayscale(100%);
        opacity: 0.5;
        transition: opacity 0.3s;
    }

    .logos-track img:hover {
        opacity: 1;
        filter: none;
    }

    @keyframes scroll-logos {
        from {
            transform: translateX(0);
        }

        to {
            transform: translateX(-50%);
        }
    }

    /* ── SECTION SHARED ── */
    section {
        padding: 0 56px 100px 56px;
    }

    .section-wave {
        display: flex;
        align-items: center;
    }

    .section-wave img {
        width: 24px;
    }

    .section-wave-label {
        font-size: 11px;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        font-weight: 600;
        color: 7a0d7d;
    }

    .section-heading {
        font-family: 'Lora', serif;
        font-size: 28px;
        font-weight: bold;
        line-height: 1.05;
        color: 7a0d7d;
        margin-bottom: 20px;
    }

    .section-heading .highlight {
        color: 7a0d7d;
    }

    .section-heading .italic {
        font-style: italic;
    }

    .section-sub {
        font-size: 17px;
        line-height: 1.75;
        color: var(--muted);
        margin-bottom: 48px;
        text-align: center;
    }

    /* ── SERVICES ── */
    #services {
        background: var(--white);
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2px;
        background: var(--border);
        border: 1px solid var(--border);
        margin-bottom: 64px;
    }

    .service-card {
        background: var(--white);
        padding: 40px 36px;
        transition: background 0.2s;
    }

    .service-card:hover {
        background: #e9d6ea;
    }

    .service-title {
        font-family: 'Lora', serif;
        font-size: 22px;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 8px;
    }

    .service-subtitle {
        font-size: 14px;
        color: var(--teal);
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-bottom: 20px;
    }

    .service-body {
        font-size: 14px;
        line-height: 1.75;
        color: var(--muted);
        margin-bottom: 28px;
    }

    .service-items {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .service-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .service-item-icon {
        width: 32px;
        height: 32px;
        flex-shrink: 0;
    }

    .service-item-text {
        font-size: 13px;
        font-weight: 600;
        color: var(--navy);
    }

    .service-item-sub {
        font-size: 12px;
        color: var(--muted);
        font-weight: 400;
    }

    .service-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        color: var(--teal);
        text-decoration: none;
        margin-top: 28px;
        transition: gap 0.2s;
    }

    .service-link:hover {
        gap: 14px;
    }

    .service-link img {
        width: 16px;
    }

    /* ── ALLIANCES ── */
    #alliances {
        background: var(--navy);
        color: var(--white);
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        align-items: center;
    }

    #alliances .section-heading {
        color: var(--white);
    }

    #alliances .section-sub {
        color: rgba(255, 255, 255, 0.6);
    }

    .partners-logos {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .partner-logo-box {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s;
    }

    .partner-logo-box:hover {
        background: rgba(0, 194, 168, 0.1);
        border-color: var(--teal);
    }

    .partner-logo-box img {
        height: 28px;
        width: auto;
        filter: brightness(0) invert(1);
        opacity: 0.7;
    }

    /* ── SOLUTIONS ── */
    #solutions {
        background: var(--white);
    }

    .solutions-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2px;
        background: var(--border);
        border: 1px solid var(--border);
        margin-top: 12px;
    }

    .solution-card {
        background: var(--white);
        padding: 40px 36px 44px;
        transition: background 0.2s;
        position: relative;
        overflow: hidden;
    }

    .solution-card:hover {
        background: #e9d6ea;
    }

    .solution-card:hover .sol-num {
        color: var(--teal);
    }

    .sol-num {
        font-family: 'Lora', serif;
        font-size: 48px;
        font-weight: 800;
        color: #f0efeb;
        line-height: 1;
        margin-bottom: 16px;
        transition: color 0.2s;
    }

    .sol-icon {
        width: 44px;
        height: 44px;
        background: #e9d6ea;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }

    .sol-icon svg {
        width: 22px;
        height: 22px;
        stroke: var(--teal);
        fill: none;
        stroke-width: 1.8;
    }

    .sol-title {
        font-family: 'Lora', serif;
        font-size: 18px;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 12px;
        line-height: 1.3;
    }

    .sol-body {
        font-size: 13px;
        line-height: 1.75;
        color: var(--muted);
    }

    /* ── ANCILLARY ── */
    #ancillary {
        background: var(--white);
        align-items: center;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        align-items: start;
    }

    .ancillary-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr 1fr 1fr;
        gap: 14px;
    }

    .ancillary-item {
        background: var(--off-white);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 18px 20px;
        transition: border-color 0.2s, background 0.2s;
    }

    .ancillary-item:hover {
        border-color: #7a0d7d;
        background: #e9d6ea;
    }

    .anc-icon {
        width: 36px;
        height: 36px;
        background: var(--white);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 10px;
        border: 1px solid var(--border);
    }

    .anc-icon svg {
        width: 18px;
        height: 18px;
        stroke: #7a0d7d;
        fill: none;
        stroke-width: 1.8;
    }

    .anc-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--navy);
        line-height: 1.4;
    }

    .anc-note {
        font-size: 12px;
        color: var(--muted);
        margin-top: 2px;
    }

    /* ── INNOVATION ── */
    #innovation {
        background: var(--off-white);
    }

    .innovation-inner {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        align-items: center;
    }

    .innovation-visual {
        background: var(--white);
        border-radius: 12px;
        padding: 48px;
        border: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 300px;
    }

    .innovation-visual img {
        width: 100%;
        max-width: 280px;
    }

    /* ── JOIN ── */
    #join {
        background: var(--white);
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        align-items: center;
    }

    .join-photo {
        position: relative;
    }

    .join-photo img {
        width: 100%;
        border-radius: 8px;
        display: block;
    }

    .join-photo-shape {
        position: absolute;
        bottom: -20px;
        left: -20px;
        width: 80px;
    }

    .join-badge {
        position: absolute;
        bottom: 32px;
        right: -20px;
        background: var(--teal);
        color: var(--white);
        padding: 20px 28px;
        border-radius: 8px;
        font-family: 'Lora', serif;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.2;
        text-transform: uppercase;
    }

    /* ── TECH SPECS ── */
    #specs {
        background: var(--off-white);
    }

    .specs-inner {
        display: grid;
        grid-template-columns: 0.9fr 1.1fr;
        gap: 64px;
        align-items: start;
    }

    .specs-table {
        background: var(--white);
        border: 1px solid var(--border);
        justify-self: end;
        width: 100%;
        max-width: 800px;
    }

    .specs-table-header {
        background: #222222;
        padding: 18px 28px;
        font-family: 'Lora', serif;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.7);
    }

    .spec-row {
        display: grid;
        grid-template-columns: 1fr 1.4fr;
        border-bottom: 1px solid var(--border);
    }

    .spec-row:last-child {
        border-bottom: none;
    }

    .spec-key {
        padding: 14px 28px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--muted);
        border-right: 1px solid var(--border);
        background: #fafafa;
    }

    .spec-key1 {
        padding: 17px 28px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--muted);
        border-right: 1px solid var(--border);
        background: #fafafa;
    }

    .spec-key2 {
        padding: 22px 28px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--muted);
        border-right: 1px solid var(--border);
        background: #fafafa;
    }


    .spec-key-tech {
        padding: 23px 28px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--muted);
        border-right: 1px solid var(--border);
        background: #fafafa;
    }

    .spec-val-tech {
        padding: 14px 28px;
        font-size: 13px;
        color: var(--navy);
        font-weight: 500;
        line-height: 1.5;
    }

    .spec-key-tech2 {
        padding: 40px 28px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--muted);
        border-right: 1px solid var(--border);
        background: #fafafa;
    }

    .spec-val-tech2 {
        padding: 32px 28px;
        font-size: 13px;
        color: var(--navy);
        font-weight: 500;
        line-height: 1.5;
    }

    .spec-val {
        padding: 14px 28px;
        font-size: 13px;
        color: var(--navy);
        font-weight: 500;
        line-height: 1.5;
    }

    .spec-val1 {
        padding: 14px 28px;
        font-size: 13px;
        color: var(--navy);
        font-weight: 500;
        line-height: 1.5;
    }

    .spec-val .highlight {
        color: #7a0d7d;
        font-weight: 700;
    }

    /* ── HOW WE'RE DIFFERENT ── */
    #different {
        background: rgb(34, 34, 34);
        color: var(--white);
        align-items: center;
    }

    #different .section-heading {
        color: var(--white);
    }

    .different_section {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .diff-body {
        font-size: 18px;
        line-height: 1.75;
        color: rgba(255, 255, 255, 0.65);
        max-width: 640px;
        margin-bottom: 40px;
    }

    /* --Tech Specification -- */

    .tech-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 20px;
        margin-top: 48px;
    }

    .env-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        margin-top: 48px;
    }

    .env-card {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid;
        border-color: #222222;
        border-radius: 12px;
        padding: 36px 30px;
        transition: background 0.3s ease, border-color 0.3s ease;
    }

    .env-card:hover {
        border-color: #7a0d7d;
        background: #e9d6ea;
    }

    .env-icon {
        width: 48px;
        height: 48px;
        background: var(-light);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }

    .env-icon svg {
        width: 24px;
        height: 24px;
        stroke: #700877;
        fill: none;
        stroke-width: 1.8;
    }

    .env-title {
        font-family: 'Lora', serif;
        font-size: 18px;
        font-weight: 700;
        color: #222222;
        margin-bottom: 8px;
    }

    .env-body {
        font-size: 13px;
        line-height: 1.75;
        color: #222222;
    }

    .env-value {
        font-family: 'Lora', serif;
        font-size: 28px;
        font-weight: 800;
        color: #222222;
        margin-bottom: 4px;
    }

    /* ── IDEAS ── */
    #ideas {
        background: var(--off-white);
    }

    .ideas-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .idea-card {
        background: var(--white);
        border-radius: 8px;
        padding: 36px 32px;
        border: 1px solid var(--border);
        text-decoration: none;
        color: inherit;
        display: block;
        transition: box-shadow 0.2s, transform 0.2s;
    }

    .idea-card:hover {
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.08);
        transform: translateY(-4px);
    }

    .idea-tag {
        font-size: 11px;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: var(--teal);
        font-weight: 600;
        margin-bottom: 12px;
    }

    .scroll-indicator {
        position: absolute;
        bottom: 36px;
        left: 56px;
        display: flex;
        align-items: center;
        gap: 10px;
        z-index: 5;
    }

    .scroll-arrow {
        width: 28px;
        height: 28px;
        border: 1.5px solid rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: bounce 2s infinite;
    }

    .scroll-arrow svg {
        width: 12px;
        height: 12px;
        stroke: white;
        fill: none;
        stroke-width: 2.5;
        opacity: 0.5;
    }

    .scroll-indicator span {
        font-size: 10px;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.3);
    }

    @keyframes bounce {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(6px);
        }
    }

    /* ── MARQUEE STRIP ── */
    #marquee-strip {
        background: var(--teal);
        padding: 14px 0;
        overflow: hidden;
        white-space: nowrap;
    }

    .marquee-track {
        display: inline-block;
        animation: marquee 22s linear infinite;
        font-family: 'Lora', serif;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--white);
    }

    .marquee-track span {
        margin: 0 36px;
        opacity: 0.7;
    }

    .marquee-track .sep {
        opacity: 0.4;
        margin: 0 16px;
    }

    @keyframes marquee {
        from {
            transform: translateX(0);
        }

        to {
            transform: translateX(-50%);
        }
    }

    .idea-title {
        font-family: 'Lora', serif;
        font-size: 17px;
        font-weight: 700;
        color: var(--navy);
        line-height: 1.4;
        margin-bottom: 20px;
    }

    .idea-link {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        color: var(--teal);
    }

    .idea-link img {
        width: 16px;
    }

    /* ── CONTACT ── */
    #contact {
        background: var(--white);
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        align-items: start;
    }

    .contact-photo {
        border-radius: 8px;
        overflow: hidden;
        position: relative;
    }

    .contact-photo img {
        width: 100%;
        display: block;
    }

    .contact-form-wrap {
        padding-top: 8px;
    }

    .contact-form-wrap h2 {
        font-family: 'Lora', serif;
        font-size: 28px;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 8px;
    }

    .contact-form-wrap p {
        font-size: 15px;
        color: var(--muted);
        margin-bottom: 32px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--navy);
        margin-bottom: 6px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px 16px;
        border: 1.5px solid var(--border);
        border-radius: 4px;
        font-family: 'Lora', serif;
        font-size: 14px;
        color: var(--text);
        background: var(--white);
        transition: border-color 0.2s;
        outline: none;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: var(--teal);
    }

    .form-group textarea {
        min-height: 100px;
        resize: vertical;
    }

    .form-submit {
        background: var(--teal);
        color: var(--white);
        border: none;
        padding: 14px 32px;
        border-radius: 4px;
        font-family: 'Lora', serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }

    .form-submit:hover {
        background: #00a890;
    }

    /* ── FOOTER ── */
    footer {
        background: var(--navy);
        color: rgba(255, 255, 255, 0.6);
        padding: 56px;
    }

    .footer-top {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr 1fr;
        gap: 48px;
        margin-bottom: 48px;
        padding-bottom: 48px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .footer-logo {
        margin-bottom: 20px;
    }

    .footer-logo img {
        height: 28px;
        filter: brightness(0) invert(1);
    }

    .footer-desc {
        font-size: 13px;
        line-height: 1.8;
        color: rgba(255, 255, 255, 0.45);
        margin-bottom: 24px;
    }

    .footer-social {
        display: flex;
        gap: 14px;
    }

    .footer-social a img {
        width: 20px;
        filter: brightness(0) invert(1);
        opacity: 0.4;
        transition: opacity 0.2s;
    }

    .footer-social a:hover img {
        opacity: 1;
    }

    .footer-col h4 {
        font-family: 'Lora', serif;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.35);
        margin-bottom: 18px;
    }

    .footer-col ul {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .footer-col ul a {
        text-decoration: none;
        color: rgba(255, 255, 255, 0.55);
        font-size: 13px;
        transition: color 0.2s;
    }

    .footer-col ul a:hover {
        color: var(--teal);
    }

    .footer-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .footer-bottom p {
        font-size: 12px;
        color: rgba(255, 255, 255, 0.3);
    }

    /* ── REVEAL ── */
    .reveal {
        opacity: 0;
        transform: translateY(28px);
        transition: opacity 0.7s ease, transform 0.7s ease;
    }

    .reveal.visible {
        opacity: 1;
        transform: none;
    }

    .product_demo {
        background: #f5f5f5;
        padding: 10px 0px 20px 0;
        /* reduced top padding from 30px to 10px */
        text-align: center;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        min-height: 60vh;
    }

    .product_demo .container {
        width: 100%;
    }

    .product_demo::before {
        content: "";
        position: absolute;
        width: 700px;
        height: 700px;
        border-radius: 50%;
        background: radial-gradient(rgba(255, 255, 255, 0.08), transparent 70%);
        top: -320px;
        left: -180px;
        animation: floatGlow 10s ease-in-out infinite;
    }

    .product_demo::after {
        content: "";
        position: absolute;
        width: 500px;
        height: 500px;
        border-radius: 50%;
        background: radial-gradient(rgba(255, 255, 255, 0.05), transparent 70%);
        bottom: -220px;
        right: -140px;
        animation: floatGlow 12s ease-in-out infinite;
    }

    .product_demo .container {
        position: relative;
        z-index: 2;
    }

    .demo-badge {
        display: inline-block;
        background: #fff;
        border: 1px solid #000000;
        color: #000000;
        padding: 10px 22px;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 30px;
        backdrop-filter: blur(8px);
        animation: fadeUp 0.8s ease;
    }

    .product_demo h2 {
        color: #000000;
        font-weight: 800;
        font-size: 28px;
        line-height: 1.15;
        margin-bottom: 24px;
        position: relative;
        animation: fadeUp 1s ease;
        letter-spacing: -1px;
    }

    .product_demo p {
        color: #000000;
        font-size: 15px;
        line-height: 1.9;
        max-width: 760px;
        margin: 0 auto 45px;
        animation: fadeUp 1.2s ease;
    }

    .demo-actions {
        animation: fadeUp 1.4s ease;
    }

    .product_demo .enterprise-btn {
        background: #fff;
        color: #7a0d7d !important;
        font-weight: 700;
        font-size: 16px;
        padding: 18px 42px;
        display: inline-flex;
        align-items: center;
        gap: 14px;
        text-decoration: none;
        transition: all 0.35s ease;
        position: relative;
        overflow: hidden;
        z-index: 1;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.28);
    }

    .product_demo .enterprise-btn::before {
        content: "";
        position: absolute;
        width: 0%;
        height: 100%;
        left: 0;
        top: 0;
        background: #7a0d7d;
        transition: width 0.4s ease;
        z-index: -1;
    }

    .product_demo .enterprise-btn:hover::before {
        width: 100%;
    }

    .product_demo .enterprise-btn:hover {
        color: #fff !important;
        transform: translateY(-6px) scale(1.03);
        box-shadow: 0 22px 45px rgba(0, 0, 0, 0.35);
    }

    .product_demo .enterprise-btn i {
        transition: 0.35s ease;
    }

    .product_demo .enterprise-btn:hover i {
        transform: translateX(7px);
    }



    /* ── MOBILE ── */
    @media (max-width: 960px) {
        nav {
            padding: 0 24px;
        }

        .nav-links {
            display: none;
        }

        section {
            padding: 30px 24px;
        }

        #hero {
            grid-template-columns: 1fr;
        }

        .hero-left {
            padding: 60px 24px;
        }

        .hero-right {
            display: none;
        }

        .services-grid {
            grid-template-columns: 1fr;
        }

        #alliances,
        .innovation-inner,
        #join,
        #contact {
            grid-template-columns: 1fr;
            gap: 40px;
            padding: 60px 24px;
        }

        .partners-logos {
            grid-template-columns: repeat(3, 1fr);
        }

        .ideas-grid {
            grid-template-columns: 1fr;
        }

        footer {
            padding: 40px 24px;
        }

        .footer-top {
            grid-template-columns: 1fr 1fr;
        }

        #logos {
            padding: 40px 24px;
        }

        .join-badge {
            display: none;
        }
    }

    /* ---- Rev Slider Buttons ---- */
    .rev-slider-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 20px;
    }

    .rev-slider-btn a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 30px;
        font-size: 15px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .rev-slider-btn a:first-child {
        background: #000000;
        color: #fff !important;
        border: 2px solid #000000;
    }

    .rev-slider-btn a:first-child:hover {
        background: transparent;
        color: #000000 !important;
    }

    .rev-slider-btn a:last-child {
        background: transparent;
        color: #000000 !important;
        border: 2px solid #fff;
    }

    .rev-slider-btn a:last-child:hover {
        background: #fff;
        color: #fff !important;
    }

    /* Tablet */
    @media (max-width: 991px) {
        .rev-slider-btn a {
            padding: 11px 26px;
            font-size: 14px;
        }
    }

    /* Mobile */
    @media (max-width: 767px) {
        .rev-slider-btn {
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .rev-slider-btn a {
            width: 100%;
            max-width: 280px;
            padding: 12px 20px;
            font-size: 14px;
        }
    }

    /* Small mobile */
    @media (max-width: 480px) {
        .rev-slider-btn a {
            max-width: 240px;
            padding: 10px 16px;
            font-size: 13px;
        }
    }

    @media (max-width: 767px) {
        .tech-grid {
            grid-template-columns: 1fr;
        }

        @media (max-width: 767px) {

            .ancillary-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }

            .ancillary-item {
                width: 100%;
            }

        }
    }

    @media (max-width: 767px) {

        .env-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .env-card {
            width: 100%;
        }

    }

    @media (max-width: 767px) {
        .aboout-2-head-area {
            background-image: url('/dist/images/elite4_mobile_banner.webp');
            background-position: top center;
            background-size: cover;
        }
    }

    /* =====================================================================
       BANNER: same design as the Hyperloop and Razor6 page banners
       ===================================================================== */
    #ind26-hero {
        position: relative;
        width: 100%;
        min-height: 95vh; /* BANNER HEIGHT: 95% of the screen */
        display: flex;
        margin: 0;
        padding: 0;
        overflow: hidden;
        background: #000;
        /* clips the fixed image to this section, so the next one slides over it */
        -webkit-clip-path: inset(0);
        clip-path: inset(0);
    }

    /* FIXED IMAGE. The picture itself comes from the class aboout-2-head-area
       (theme CSS on desktop, the mobile rule above on phones) */
    #ind26-hero .ind26-bg {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100vh !important;
        height: 100lvh !important;
        min-height: 0 !important;
        max-height: none !important;
        margin: 0 !important;
        padding: 0 !important;
        z-index: 0;
        background-size: cover !important;
        background-position: center !important;
        background-repeat: no-repeat !important;
        background-attachment: scroll !important;
        pointer-events: none;
    }

    #ind26-hero .ind26-bg::before,
    #ind26-hero .ind26-bg::after {
        display: none !important;
    }

    /* BLACK FILM over the image: .1 = 10% (raise to darken) */
    #ind26-hero .ind26-veil {
        position: absolute;
        inset: 0;
        z-index: 1;
        background: rgba(0, 0, 0, .1);
        pointer-events: none;
    }

    #ind26-hero .ind26-inner {
        position: relative;
        z-index: 2;
        flex: 1;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 30px 15px;
    }

    #ind26-hero .ind26-card {
        position: relative;
        width: 100%;
        max-width: 1130px;
        padding: 20px;
        text-align: center;
    }

    /* frosted whitish panel behind the text */
    #ind26-hero .ind26-textbox {
        width: fit-content;
        max-width: 100%;
        margin: 0 auto;
        padding: 34px 44px 36px;
        border-radius: 16px;
        background: rgba(255, 255, 255, .62); /* CARD COLOUR: lower .62 = more see-through, higher = whiter */
        border: 1px solid rgba(255, 255, 255, .45);
        box-shadow: 0 16px 40px rgba(0, 0, 0, .25);
        -webkit-backdrop-filter: blur(6px);
        backdrop-filter: blur(6px);
    }

    body:not(#_) #ind26-hero * {
        font-family: 'Raleway', sans-serif !important;
        font-style: normal !important;
        font-variant-numeric: lining-nums;
    }

    body:not(#_) #ind26-hero .ind26-eyebrow {
        font-size: 13px !important;
        font-weight: 700 !important;
        line-height: 1.8 !important;
        letter-spacing: .16em !important;
        text-transform: uppercase !important;
        color: #343434 !important;
        margin: 0 0 22px !important;
    }

    body:not(#_) #ind26-hero .ind26-title {
        font-size: 44px !important;
        font-weight: 800 !important;
        line-height: 1.25 !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
        color: #14130f !important;
        margin: 0 0 26px !important;
        padding: 0 !important;
    }

    body:not(#_) #ind26-hero .ind26-title span {
        font: inherit !important;
        color: #7a0d7d !important;
    }

    body:not(#_) #ind26-hero .ind26-text {
        font-size: 17px !important;
        font-weight: 500 !important;
        line-height: 1.7 !important;
        letter-spacing: 0 !important;
        color: #343434 !important;
        max-width: 900px;
        margin: 0 auto !important;
    }

    #ind26-hero .ind26-btns {
        display: flex;
        gap: 16px;
        justify-content: center;
        margin-top: 28px;
    }

    body:not(#_) #ind26-hero .ind26-btn {
        display: block;
        height: 52px;
        line-height: 48px !important;
        padding: 0 40px;
        font-size: 12px !important;
        font-weight: 800 !important;
        letter-spacing: .06em !important;
        text-transform: uppercase !important;
        text-decoration: none;
        white-space: nowrap;
        border: 2px solid #7a0d7d;
        background: transparent;
        color: #7a0d7d;
        transition: all .2s ease;
    }

    body:not(#_) #ind26-hero .ind26-btn-dark {
        background: #7a0d7d;
        border-color: #7a0d7d;
        color: #fff;
    }

    body:not(#_) #ind26-hero .ind26-btn:hover {
        background: #14130f;
        border-color: #14130f;
        color: #fff;
    }

    #ind26-hero .ind26-in {
        animation: ind26Rise .8s ease both;
    }

    @keyframes ind26Rise {
        from { opacity: 0; transform: translateY(24px); }
        to   { opacity: 1; transform: none; }
    }

    @media (prefers-reduced-motion: reduce) {
        #ind26-hero .ind26-in { animation: none; }
    }

    @media (max-width: 991px) {
        #ind26-hero .ind26-textbox { padding: 28px 30px 26px; }
        body:not(#_) #ind26-hero .ind26-title { font-size: 36px !important; }
    }

    @media (max-width: 767px) {
        /* PHONE POSITION: center = middle of the screen; flex-end = near the bottom */
        #ind26-hero .ind26-inner { align-items: center; padding: 84px var(--side-space) calc(84px - 5vh); } /* top space keeps the card clear of the menu */
        #ind26-hero .ind26-card { padding: 10px 0; }
        #ind26-hero .ind26-textbox { padding: 22px 18px; }
        body:not(#_) #ind26-hero .ind26-eyebrow { margin-bottom: 14px !important; }
        body:not(#_) #ind26-hero .ind26-title { font-size: 28px !important; margin-bottom: 18px !important; }
        body:not(#_) #ind26-hero .ind26-text { font-size: 15px !important; }
        #ind26-hero .ind26-text br { display: none; }
        #ind26-hero .ind26-btns { flex-direction: column; gap: 12px; margin-top: 22px; }
        body:not(#_) #ind26-hero .ind26-btn { padding: 0 24px; }
    }

    /* ── GET IN TOUCH (unique class names so theme CSS can't interfere) ── */
    .rz-contact {
        background: #fff;
        padding: 80px 24px !important;
    }

    .rz-contact-inner {
        max-width: 1140px;
        margin: 0 auto;
        padding-left: 0;                /* extra space on the left of the image */
        display: flex !important;
        align-items: center;            /* image and text vertically centred */
        gap: 45px;                      /* SPACE between the image and the text */
    }

    .rz-contact-photo,
    .rz-contact-text {
        flex: 1 1 0;                    /* two equal halves */
        min-width: 0;
        position: relative !important;
        top: auto !important;
        left: auto !important;
        width: auto !important;
        height: auto !important;
        margin: 0 !important;
    }

    .rz-contact-photo {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.08);
    }

    /* ---- shift the image to the left (desktop only) ---- */
    @media (min-width: 992px) {
        .rz-contact .rz-contact-inner .rz-contact-photo.visible,
        .rz-contact .rz-contact-inner .rz-contact-photo {
            left: 0 !important;         /* negative = moves left; use a positive value to move right */
        }
    }

    .rz-contact-photo img {
        display: block;
        width: 100% !important;
        height: auto !important;
        aspect-ratio: 4 / 3;
        object-fit: cover;
        object-position: center;
        margin: 0 !important;
    }

    .rz-eyebrow {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: #7a0d7d;
        margin-bottom: 12px;
    }

    .rz-contact-title {
        font-family: 'Lora', serif;
        font-size: 30px;
        font-weight: 800;
        line-height: 1.2;
        color: var(--navy);
        margin: 0 0 16px;
    }

    .rz-contact-title span {
        color: #7a0d7d;
    }

    .rz-contact-body {
        font-size: 15px;
        line-height: 1.8;
        color: var(--muted);
        margin: 0 0 24px;
        text-align: left;
    }

    .rz-contact-list {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .rz-contact-list li {
        position: relative;
        padding-left: 22px;
        margin-bottom: 12px;
        font-size: 15px;
        line-height: 1.5;
        color: var(--navy);
        font-weight: 500;
    }

    .rz-contact-list li::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0.5em;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #7a0d7d;
    }

    @media (max-width: 991px) {
        .rz-contact-inner {
            flex-direction: column;
            gap: 36px;
            padding-left: 0;            /* no extra left space when stacked on phones */
        }

        .rz-contact-photo,
        .rz-contact-text {
            flex: none;
            width: 100% !important;
        }

        .rz-contact {
            padding: 50px 20px !important;
        }
    }

    /* =====================================================================
       SECTION HEADERS: one style for every section heading and subheading
       ===================================================================== */
    body:not(#_) .ts-head {
        max-width: 820px;
        margin: 0 auto 40px !important;
        padding: 0;
        text-align: center;
    }

    body:not(#_) .ts-head h2,
    body:not(#_) .rz-contact-title,
    body:not(#_) .product_demo h2 {
        font-family: 'Raleway', sans-serif !important;
        font-size: 30px !important;
        font-weight: 800 !important;
        line-height: 1.25 !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
        color: #14130f !important;
        font-variant-numeric: lining-nums;
    }

    body:not(#_) .ts-head h2 {
        margin: 0 0 14px !important;
        padding: 0 !important;
    }

    body:not(#_) .ts-head h2 span {
        font: inherit !important;
        color: #7a0d7d !important;
    }

    body:not(#_) .ts-head .ts-sub,
    body:not(#_) .ts-head .ts-note {
        font-family: 'Raleway', sans-serif !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
        font-variant-numeric: lining-nums;
        margin: 0 !important;
        padding: 0;
    }

    body:not(#_) .ts-head .ts-sub {
        font-size: 17px !important;
        font-weight: 600 !important;
        line-height: 1.6 !important;
        color: #343434 !important;
    }

    body:not(#_) .ts-head .ts-note {
        font-size: 15px !important;
        font-weight: 500 !important;
        line-height: 1.8 !important;
        color: #5c5a52 !important;
    }

    body:not(#_) .ts-head .ts-sub + .ts-note { margin-top: 8px !important; }

    /* space above the headers that sit directly at the top of a section */
    .solution-area > .container:first-of-type { padding-top: 80px; }
    #different { padding-top: 80px; }
    #ancillary { padding-top: 50px; }
    #different .tech-grid, #different .env-grid { margin-top: 0; }

    /* ── BUILT FOR SPEED / SUITED BEST FOR ── */
    .sb-section {
        padding: 80px 24px !important;
        background: #f5f5f5;
        overflow: hidden;
    }

    /* SIZE OF THE LIST + IMAGE: lower max-width and height to make both smaller */
    .sb-panel {
        display: grid;
        grid-template-columns: 340px 1fr;
        gap: 24px;
        max-width: 960px;
        height: 400px;
        margin: 0 auto;
    }

    .sb-list,
    .sb-photo {
        min-width: 0;
        min-height: 0;
        background: #fff;
        border: 1px solid #e5e5e5;
        border-radius: 12px;
        overflow: hidden;
    }

    .sb-list {
        display: flex;
        flex-direction: column;
        padding: 22px 24px 14px;
    }

    body:not(#_) .sb-list h3 {
        font-family: 'Raleway', sans-serif !important;
        font-size: 18px !important;
        font-weight: 700 !important;
        line-height: 1.4 !important;
        text-transform: none !important;
        color: #7a0d7d !important;
        margin: 0 0 8px !important;
    }

    .sb-list ul {
        flex: 1;
        display: flex;
        flex-direction: column;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    body:not(#_) .sb-list li {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 40px;
        margin: 0;
        padding: 0;
        border-top: 1px solid #eee;
        font-family: 'Raleway', sans-serif !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        line-height: 1.4 !important;
        color: #343434 !important;
    }

    .sb-icon {
        flex: none;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: #f3e8f4;
    }

    body:not(#_) .sb-icon i {
        font-size: 16px !important;
        line-height: 1 !important;
        color: #7a0d7d !important;
    }

    .sb-photo img {
        display: block;
        width: 100% !important;
        height: 100% !important;
        max-width: none;
        object-fit: cover;
        object-position: center;
    }

    @media (max-width: 991px) {
        .sb-panel { grid-template-columns: 290px 1fr; height: 380px; }
        .sb-list { padding: 20px 18px 12px; }
    }

    @media (max-width: 767px) {
        body:not(#_) .ts-head { margin-bottom: 30px !important; }
        body:not(#_) .ts-head h2,
        body:not(#_) .rz-contact-title,
        body:not(#_) .product_demo h2 { font-size: 24px !important; }
        body:not(#_) .ts-head .ts-sub { font-size: 15px !important; }
        .solution-area > .container:first-of-type,
        #different { padding-top: 50px; }
        #ancillary { padding-top: 20px; }
        .sb-section { padding: 50px 20px !important; }
        .sb-panel { grid-template-columns: 1fr; height: auto; gap: 18px; }
        /* PHONE IMAGE: the box takes the shape of the picture, so there is no white space at the sides */
        .sb-photo { order: -1; height: auto; }
        .sb-photo picture { display: block; }
        .sb-photo img { height: auto !important; aspect-ratio: 3 / 2; object-fit: cover; } /* 3 / 2 = shape of the phone picture (1200 x 800) */
    }

    /* tablets: one table / card per row, so nothing runs off the screen */
    @media (max-width: 960px) {
        .tech-grid,
        .env-grid { grid-template-columns: 1fr; }
    }

    /* =====================================================================
       PAGE LAYOUT: same as the Industries, Cloud and Enterprise pages.
       Change these values to restyle the whole page.
       ===================================================================== */
    .hl {
        --section-space: 110px; /* SECTION SPACING: top and bottom space of every section */
        --radius: 8px;          /* CORNERS: cards, images, tables and buttons */
        --h2: 28px;             /* SECTION HEADING SIZE */
        --h3: 20px;             /* card titles */
        --card-text: 15px;
    }
    body:not(#_) .hl *:not(i) { font-family: 'Raleway', sans-serif !important; font-variant-numeric: lining-nums; }

    /* headings */
    body:not(#_):not(#__) .hl :is(.ts-head h2, .rz-contact-title, .product_demo h2) {
        font-size: var(--h2) !important;
        font-weight: 700 !important;
        line-height: 1.25 !important;
        color: var(--ts-heading, #14130f) !important;
    }
    /* SUBHEADINGS: the lines and text under each section heading */
    body:not(#_):not(#__) .hl :is(.ts-sub, .ts-note, .rz-contact-body, .product_demo p) {
        font-size: 15px !important;
        font-weight: 500 !important;
        line-height: 1.8 !important;
        letter-spacing: 0 !important;
        color: #616161 !important;
    }
    /* card titles and card text */
    body:not(#_):not(#__) .hl :is(.solution-single-content h2, .env-title, .sb-list h3) {
        font-size: var(--h3) !important;
        font-weight: 700 !important;
        line-height: 1.35 !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
    }
    body:not(#_):not(#__) .hl :is(.solution-single-content p, .env-body) {
        font-size: var(--card-text) !important;
        font-weight: 500 !important;
        line-height: 1.8 !important;
    }
    body:not(#_) .hl .env-value { font-weight: 700 !important; }

    /* equal space above and below every section */
    body:not(#_) .hl .solution-area { margin: 0 !important; padding: var(--section-space) 0 0 !important; }
    body:not(#_) .hl .solution-area > .container:first-of-type { padding-top: 0 !important; }
    body:not(#_) .hl .solution-content { margin: 0 !important; padding: 0 0 var(--section-space) !important; }
    body:not(#_) .hl :is(#different, #ancillary, .sb-section, .rz-contact, .product_demo) {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        padding-top: var(--section-space) !important;
        padding-bottom: var(--section-space) !important;
    }
    body:not(#_) .hl .product_demo { min-height: 0; }
    body:not(#_) .hl #ancillary > .reveal:first-child { padding: 0 !important; }
    body:not(#_):not(#__) .hl .ts-head { margin-bottom: 30px !important; } /* GAP between a heading and the cards below it */
    .hl .rz-contact-list li:last-child { margin-bottom: 0; }

    /* keeps the six solution cards in even rows */
    @media (min-width: 768px) {
        .hl .solution-content .row:first-child { display: flex; flex-wrap: wrap; }
        .hl .solution-content .row:first-child::before,
        .hl .solution-content .row:first-child::after { display: none; }
    }

    /* no borders on the cards */
    .hl :is(.env-card, .sb-list, .sb-photo, .ancillary-item, .specs-table) {
        border: 0;
        border-radius: var(--radius);
    }
    .hl .env-card { background: #fff; }
    .hl .env-card:hover { background: #e9d6ea; }
    .hl .specs-table { overflow: hidden; box-shadow: 0 3px 12px rgba(0, 0, 0, .16); }
    /* TECHNICAL SPECIFICATIONS: all three cards the same height, same spacing in every row */
    .hl .tech-grid { align-items: stretch; }
    .hl .tech-grid > .reveal { display: flex; }
    .hl .tech-grid .specs-table { display: flex; flex-direction: column; }
    .hl .tech-grid .specs-table-header { padding: 18px 22px; }
    .hl .tech-grid .spec-row {
        flex: 1 0 auto; /* rows grow to fill the card, and always fit their text */
        min-height: 58px; /* ROW HEIGHT: smallest height of a row */
    }
    .hl .tech-grid :is(.spec-key, .spec-key1, .spec-key2) {
        display: flex;
        align-items: center;
        padding: 10px 22px; /* ROW SPACING: top/bottom, left/right */
        line-height: 1.5;
    }
    .hl .tech-grid :is(.spec-val, .spec-val1) {
        display: block;
        align-self: center;
        padding: 10px 22px;
        line-height: 1.5;
    }
    @media (min-width: 961px) and (max-width: 1199px) {
        .hl .tech-grid :is(.specs-table-header, .spec-key, .spec-key1, .spec-key2, .spec-val, .spec-val1) { padding-left: 14px; padding-right: 14px; }
        .hl .tech-grid :is(.spec-key, .spec-key1, .spec-key2) { font-size: 11px; letter-spacing: 0; }
    }
    .hl .rz-contact-photo { border-radius: var(--radius); }

    /* banner card and buttons */
    .hl #ind26-hero .ind26-textbox { border: 0; border-radius: var(--radius); }
    body:not(#_) .hl #ind26-hero .ind26-btn { border-radius: var(--radius); }
    body:not(#_) .hl .product_demo .enterprise-btn {
        border-radius: var(--radius);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    @media (max-width: 767px) {
        .hl { --h3: 18px; }
        .hl { --side-space: 24px; } /* SIDE SPACE ON PHONES: left and right, for the banner card and every section */

        /* the same left and right margin for every section below the banner */
        body:not(#_):not(#__) .hl :is(#different, #ancillary, .sb-section, .rz-contact, .product_demo) {
            padding-left: var(--side-space) !important;
            padding-right: var(--side-space) !important;
        }
        body:not(#_):not(#__) .hl :is(.solution-area > .container, .solution-content > .container) {
            padding-left: var(--side-space) !important;
            padding-right: var(--side-space) !important;
        }
        body:not(#_):not(#__) .hl :is(#different, .product_demo) .container {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        body:not(#_):not(#__) .hl .container > .row {
            margin-left: -15px !important;
            margin-right: -15px !important;
        }
        body:not(#_):not(#__) .hl .container > .row > [class*="col-"] {
            padding-left: 15px !important;
            padding-right: 15px !important;
        }
        body:not(#_) .hl #ind26-hero .ind26-title { font-size: 30px !important; }
        body:not(#_) .hl #ind26-hero .ind26-text { font-size: 16px !important; }
    }
    @media (max-width: 480px) {
        .hl { --card-text: 14px; }
        body:not(#_) .hl #ind26-hero .ind26-title { font-size: 26px !important; }
    }

    /* "CORE SOLUTIONS" ON PHONES: icon and heading on one line, text below (same as Complete Solutions on the home page) */
    @media (max-width: 767px) {
        body:not(#_):not(#__):not(#___) .hl .solution-area .solution-single-content {
            display: grid !important;
            grid-template-columns: 32px minmax(0, 1fr);
            column-gap: 12px; /* SPACE BETWEEN ICON AND HEADING */
            row-gap: 10px; /* SPACE BETWEEN HEADING AND TEXT */
            align-items: center;
            width: 100% !important;
            height: auto !important;
            min-height: 0 !important;
            margin: 0 0 32px !important; /* SPACE BETWEEN THE SIX ITEMS */
            padding: 0 !important;
            border: 0 !important;
            text-align: left !important;
        }

        body:not(#_):not(#__):not(#___) .hl .solution-area .solution-single-content::before,
        body:not(#_):not(#__):not(#___) .hl .solution-area .solution-single-content::after,
        body:not(#_):not(#__):not(#___) .hl .solution-area .solution-single-content > a { display: none !important; } /* the links are empty */

        body:not(#_):not(#__):not(#___) .hl .solution-area .solution-single-content > :is(span, h2, p) {
            position: static !important;
            float: none !important;
            transform: none !important;
            width: auto !important;
            height: auto !important;
            min-height: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            text-align: left !important;
        }

        body:not(#_):not(#__):not(#___) .hl .solution-area .solution-single-content > span { grid-area: 1 / 1; display: block !important; line-height: 1 !important; }
        body:not(#_):not(#__):not(#___) .hl .solution-area .solution-single-content > h2 { grid-area: 1 / 2; }
        body:not(#_):not(#__):not(#___) .hl .solution-area .solution-single-content > p { grid-area: 2 / 1 / auto / -1; }

        body:not(#_):not(#__):not(#___) .hl .solution-area .solution-single-content > span i {
            position: static !important;
            display: block !important;
            width: auto !important;
            height: auto !important;
            margin: 0 !important;
            padding: 0 !important;
            font-size: 30px !important; /* ICON SIZE */
            line-height: 1 !important;
        }

        body:not(#_):not(#__):not(#___) .hl .solution-area .solution-content .row > div { margin-bottom: 0 !important; }
        body:not(#_):not(#__):not(#___) .hl .solution-area .solution-content .row > div:last-child .solution-single-content { margin-bottom: 0 !important; }
    }

    /* IMAGE ZOOM: click a picture to open it full size (same as the Industries page) */
    .hl .zoomable {
        cursor: zoom-in;
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .hl .zoomable:hover {
        transform: scale(1.02);
        box-shadow: 0 16px 48px rgba(122, 13, 125, 0.28) !important;
    }

    .img-modal {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        background: rgba(10, 10, 10, 0.88);
        opacity: 0;
        visibility: hidden;
        transition: opacity .3s ease, visibility .3s ease;
    }

    .img-modal.open {
        opacity: 1;
        visibility: visible;
    }

    .img-modal-figure {
        margin: 0;
        max-width: 100%;
        max-height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        transform: scale(.94);
        transition: transform .3s ease;
    }

    .img-modal.open .img-modal-figure {
        transform: scale(1);
    }

    .img-modal-figure img {
        display: block;
        max-width: 92vw;
        max-height: 82vh;
        width: auto;
        height: auto;
        object-fit: contain;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 24px 70px rgba(0, 0, 0, 0.6);
    }

    .img-modal-caption {
        font-family: 'Raleway', sans-serif;
        margin-top: 14px;
        color: #e8e8e8;
        font-size: 14px;
        text-align: center;
        max-width: 760px;
    }

    .img-modal-close {
        position: absolute;
        top: 18px;
        right: 22px;
        width: 44px;
        height: 44px;
        border: 0;
        border-radius: 50%;
        background: #fff;
        color: #000000;
        font-size: 35px;
        line-height: 44px;
        text-align: center;
        cursor: pointer;

    }

    .img-modal-close:hover {
        background: #f9f9f9;

    }

    body.img-modal-open {
        overflow: hidden;
    }

    @media (prefers-reduced-motion: reduce) {

        .img-modal,
        .img-modal-figure,
        .hl .zoomable {
            transition: none;
        }
    }
    /* both pictures sit in a frame, so the hover shadow goes on the frame */
    .hl :is(.sb-photo, .rz-contact-photo):hover { box-shadow: 0 16px 48px rgba(122, 13, 125, 0.28); }
</style>

<div class="hl">

<!-- <div class="rev_slider_wrapper">
    <div id="slider1" class="rev_slider" data-version="5.0">
        <ul> -->

<!-- SLIDE 1 -->
<!-- <li data-index="rs-1" data-transition="parallaxtoright" data-delay="6500"> -->

<!-- MAIN IMAGE -->
<!-- <img src="{{asset('dist/images/slide1.png')}}"
                    class="rev-slidebg"
                    data-bgposition="center center"
                    data-bgfit="auto"
                    data-bgrepeat="no-repeat"> -->
<!-- <img src="{{asset('dist/images/elite4_machine.png')}}"
    class="rev-slidebg"
    data-bgposition="center center"
    data-bgfit="contain"
    data-bgrepeat="no-repeat"
    style="width:100%; max-width:900px; height:auto; margin:auto;"> -->
<!-- LAYER 1 -->
<!-- <div class="tp-caption tp-resizeme"
                    data-x="center"
                    data-y="top"
                    data-voffset="120"
                    data-start="1200"
                    data-transform_in="y:[100%];opacity:0;s:800;"
                    data-transform_out="opacity:0;s:300" ;>
                    <span class="sl-italic" style="transition: none; line-height: 28px; border-width: 0px; margin: 0px; padding: 0px; letter-spacing: 0px; font-weight: 400; font-size: 17px;">
                        Go from black to brilliant
                    </span>
                </div> -->

<!-- LAYER 2 -->
<!-- <div class="tp-caption tp-resizeme"
                    data-x="center" data-y="top" data-voffset="190"
                    data-start="1800"
                    data-transform_in="y:[100%];opacity:0;s:800;"
                    data-transform_out="opacity:0;s:300" ;>
                    <div class="text-center heading-rp-small" style="transition: none; line-height: 58px; border-width: 0px; margin: 0px; padding: 0px; letter-spacing: 1px; font-weight: 800; font-size: 50px;">
                        ELITE4 <br>Multicolor Inkjet System
                    </div>
                </div> -->

<!-- LAYER 3 -->
<!-- <div class="tp-caption tp-resizeme"
                    data-x="center" data-y="top" data-voffset="300"
                    data-start="2400" data-transform_in="y:[100%];opacity:0;s:800;"
                    data-transform_out="opacity:0;s:300" ;>
                    <div class="sl-italic sl-italic-2 text-center" style="transition: none; line-height: 28px; border-width: 0px; margin: 0px; padding: 0px; letter-spacing: 0px; font-weight: 400; font-size: 17px;">
                        VDP • Track & Trace • Authentication <br>
                        Optimized for high-throughput color printing
                    </div>
                </div> -->

<!-- LAYER 4 (Buttons) -->
<!-- <div class="tp-caption tp-resizeme"
                    data-x="center" data-y="top" data-voffset="430"
                    data-start="2800" data-transform_in="y:[100%];opacity:0;s:800;"
                    data-transform_out="opacity:0;s:300" ;>
                    <div class="rev-slider-btn text-center">
                        <a a href="{{ url(Auth::check()?myDashboard():'/login') }}">Login</a>
                        <a a href="{{ url(Auth::check()?myDashboard():'/register') }}">Register</a>
                    </div>
                </div> -->

<!-- </li> -->

<!-- SLIDE 2 -->
<!-- <li data-index="rs-2" data-transition="parallaxtoright" data-delay="6500"> -->

<!-- MAIN IMAGE -->
<!-- <img src="{{asset('dist/images/slide2.png')}}"
                    class="rev-slidebg"
                    data-bgposition="center center"
                    data-bgfit="cover"
                    data-bgrepeat="no-repeat"> -->

<!-- LAYER 1 -->
<!-- <div class="tp-caption tp-resizeme"
                    data-x="center" data-y="top" data-voffset="120"
                    data-start="1200"
                    data-transform_in="y:[100%];opacity:0;s:800;"
                    data-transform_out="opacity:0;s:300" ;>
                    <span class="sl-italic" style="transition: none; line-height: 28px; border-width: 0px; margin: 0px; padding: 0px; letter-spacing: 0px; font-weight: 400; font-size: 17px;">
                        Decide smarter. Deliver better
                    </span>
                </div> -->

<!-- LAYER 2 -->
<!-- <div class="tp-caption tp-resizeme"
                    data-x="center" data-y="top" data-voffset="190"
                    data-start="1800" data-transform_in="y:[100%];opacity:0;s:800;"
                    data-transform_out="opacity:0;s:300" ;>
                    <div class="text-center heading-rp-small" style="transition: none; line-height: 58px; border-width: 0px; margin: 0px; padding: 0px; letter-spacing: 1px; font-weight: 800; font-size: 50px;">
                        track, trace & authentication
                    </div>
                </div> -->

<!-- LAYER 3 -->
<!-- <div class="tp-caption tp-resizeme"
                    data-x="center" data-y="top" data-voffset="300"
                    data-start="2400" data-transform_in="y:[100%];opacity:0;s:800;"
                    data-transform_out="opacity:0;s:300" ;>
                    <div class="sl-italic sl-italic-2 text-center" style="transition: none; line-height: 28px; border-width: 0px; margin: 0px; padding: 0px; letter-spacing: 0px; font-weight: 400; font-size: 17px;">
                        We help configure and deploy Elite4,<br> tailored to your production needs
                    </div>
                </div> -->

<!-- LAYER 4 (Buttons) -->
<!-- <div class="tp-caption tp-resizeme"
                    data-x="center" data-y="top" data-voffset="430"
                    data-start="2800" data-transform_in="y:[100%];opacity:0;s:800;"
                    data-transform_out="opacity:0;s:300" ;>
                    <div class="rev-slider-btn text-center">
                        <a href="#">Read More</a>
                        <a href="#">Get Started</a>
                    </div>
                </div> -->

<!-- </li> -->

<!-- SLIDE 3 -->
<!-- <li data-index="rs-3" data-transition="parallaxtoright" data-delay="6500"> -->

<!-- MAIN IMAGE -->
<!-- <img src="{{asset('dist/images/slide3.png')}}"
                    class="rev-slidebg"
                    data-bgposition="center center"
                    data-bgfit="cover"
                    data-bgrepeat="no-repeat"> -->

<!-- LAYER 1 -->
<!-- <div class="tp-caption tp-resizeme"
                    data-x="center" data-y="top" data-voffset="120"
                    data-start="1200" data-transform_in="y:[100%];opacity:0;s:800;"
                    data-transform_out="opacity:0;s:300" ;>
                    <span class="sl-italic" style="transition: none; line-height: 28px; border-width: 0px; margin: 0px; padding: 0px; letter-spacing: 0px; font-weight: 400; font-size: 17px;">
                        VDP • Authentication • Supply Chain Intelligence
                    </span>
                </div> -->

<!-- LAYER 2 -->
<!-- <div class="tp-caption tp-resizeme"
                    data-x="center" data-y="top" data-voffset="190"
                    data-start="1800" data-transform_in="y:[100%];opacity:0;s:800;"
                    data-transform_out="opacity:0;s:300" ;>
                    <div class="text-center heading-rp-small" style="transition: none; line-height: 58px; border-width: 0px; margin: 0px; padding: 0px; letter-spacing: 1px; font-weight: 800; font-size: 50px;">
                        High-Speed Multicolor Inkjet
                    </div>
                </div> -->

<!-- LAYER 3 -->
<!-- <div class="tp-caption tp-resizeme"
                    data-x="center" data-y="top" data-voffset="300"
                    data-start="2400" data-transform_in="y:[100%];opacity:0;s:800;"
                    data-transform_out="opacity:0;s:300" ;>
                    <div class="sl-italic sl-italic-2 text-center" style="transition: none; line-height: 28px; border-width: 0px; margin: 0px; padding: 0px; letter-spacing: 0px; font-weight: 400; font-size: 17px;">
                        Up to 60 m/min • 300–2400 DPI • CMYK UV/Aqueous <br>
                        Seamless Tracesci VDP integration for codes & serialisation
                    </div>
                </div> -->

<!-- LAYER 4 (Buttons) -->
<!-- <div class="tp-caption tp-resizeme"
                    data-x="center" data-y="top" data-voffset="430"
                    data-start="2800" data-transform_in="y:[100%];opacity:0;s:800;"
                    data-transform_out="opacity:0;s:300" ;>
                    <div class="rev-slider-btn text-center">
                        <a href="#">Read More</a>
                        <a href="#">Get Started</a>
                    </div>
                </div> -->

<!-- </li>

        </ul>
    </div>
</div> -->

{{-- BANNER (same design as the Hyperloop page) --}}
<section id="ind26-hero">
    <div class="ind26-bg page-title-area2 aboout-2-head-area"></div>
    <div class="ind26-veil"></div>

    <div class="ind26-inner">
        <div class="ind26-card">
            <div class="ind26-textbox ind26-in" style="animation-delay:.2s">
                <p class="ind26-eyebrow ind26-in" style="animation-delay:.2s">Print. Track. Trace. Authenticate.</p>

                <h1 class="ind26-title ind26-in" style="animation-delay:.4s">
                    Elite4 <span>Multicolor Inkjet System</span>
                </h1>

                <p class="ind26-text ind26-in" style="animation-delay:.6s">
                    We help configure and deploy Elite4, tailored to your production needs.
                </p>

                <div class="ind26-btns ind26-in" style="animation-delay:.8s">
                    <a class="ind26-btn ind26-btn-dark" href="#">Watch in Action</a>
                    <a class="ind26-btn" href="{{ asset('Brochure/Brochure creation - Elite 4.pdf') }}" download>Download Brochure</a>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="solution-area" style="background-color: #f5f5f5;">
    <!-- MAIN TITLE AREA -->
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="ts-head wow fadeInUp">
                    <h2>Core <span>Solutions</span></h2>
                    <p class="ts-sub">Four integrated capabilities built for demanding multicolor production environments — from variable data and code verification to high-speed CMYK inkjet output.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="solution-content" style="margin-bottom: 50px;">
        <div class="container">
            <div class="row">
                <div class="col-sm-6 col-md-4">
                    <div class="solution-single-content solution-single-content-no-border wow fadeInLeft">
                        <h2>High Speed Multicolor Inkjet System</h2>
                        <p>Purpose-built for demanding production environments. Industrial piezoelectric printheads (normal service life of 3 years or more) deliver consistent, high-quality multicolor output at speeds up to 60 m/min with minimal downtime...</p>
                        <a href="#"></a>
                        <span><i class="icon icon-Chart"></i></span>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="solution-single-content wow fadeInUp">
                        <h2>Variable Data Printing Software</h2>
                        <p>Powered by Tracesci VDP Software — print barcodes, QR codes, dates and times, work group numbers, counters, graphics, tables, and databases in real-time. Printheads can be combined arbitrarily with multiple documents printed simultaneously at full production speed...</p>
                        <a href="#"></a>
                        <span><i class="icon icon-Shield"></i></span>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="solution-single-content wow fadeInRight">
                        <h2>Track and Trace Solution</h2>
                        <p>Integrated real-time printing of serialised codes ensures every item is uniquely identified and trackable across the supply chain. Supports full product authentication, anti-counterfeiting, and compliance workflows with centrally controlled print management...</p>
                        <a href="#"></a>
                        <span><i class="icon icon-MessageLeft"></i></span>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="solution-single-content solution-single-content-no-border wow fadeInLeft">
                        <h2>Authenticate Your Product</h2>
                        <p>Leverage the Elite4's multicolor CMYK inkjet capability to print overt and covert security marks, QR codes, and unique identifiers directly onto packaging at full line speed — enabling end-to-end product authentication from factory to consumer...</p>
                        <a href="#"></a>
                        <span><i class="icon icon-Antenna2"></i></span>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="solution-single-content wow fadeInUp">
                        <h2>CMYK UV &amp; Aqueous Inks</h2>
                        <p>Dual ink compatibility — CMYK UV curable and aqueous systems — with continuous ink supply delivering to up to 4 printheads simultaneously. Automatic ink type identification with low ink level alarm. Black, spot colour, and security ink options for pharma, packaging, labels, and security applications...</p>
                        <a href="#"></a>
                        <span><i class="icon icon-Tools"></i></span>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="solution-single-content wow fadeInRight">
                        <h2>Easy Operation &amp; Quick ROI</h2>
                        <p>15-inch industrial-grade capacitive touchscreen (1280×800) running Windows for intuitive operation. PLC, RS485, RS232, WAN and LAN connectivity for seamless system integration. Designed for swift installation and rapid start-up, ensuring fast return on investment...</p>
                        <a href="#"></a>
                        <span><i class="icon icon-Puzzle"></i></span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="all-link solution-btn text-center">

                    </div>
                </div>
            </div>
        </div>
    </div>

    <section id="different" style="background-color: #fff;">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <div class="ts-head wow fadeInUp">
                        <h2>Technical <span>Specifications</span></h2>
                        <p class="ts-sub">Industrial piezoelectric printheads with CMYK UV &amp; aqueous inks for high-speed multicolor output at up to 1200 DPI.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="tech-grid">

            <!-- Print Engine -->
            <div class="reveal">
                <div class="specs-table reveal">
                    <div class="specs-table-header">Specifications</div>

                    <div class="spec-row">
                        <div class="spec-key">Printhead Type</div>
                        <div class="spec-val">
                            Industrial Piezoelectric Printheads<br>
                        </div>
                    </div>

                    <div class="spec-row">
                        <div class="spec-key">Printing Speed</div>
                        <div class="spec-val">Up to <span class="highlight">60 m/min</span></div>
                    </div>

                    <div class="spec-row">
                        <div class="spec-key">Printing DPI</div>
                        <div class="spec-val"><span class="highlight">300–1200 DPI</span> Adjustable</div>
                    </div>

                    <div class="spec-row">
                        <div class="spec-key">Printing Width</div>
                        <div class="spec-val"><span class="highlight">1–33.8 mm</span></div>
                    </div>

                    <div class="spec-row">
                        <div class="spec-key">Printing Method</div>
                        <div class="spec-val">Downspray</div>
                    </div>

                    <div class="spec-row">
                        <div class="spec-key">Printing Distance</div>
                        <div class="spec-val"><span class="highlight">2–4 mm</span></div>
                    </div>

                    <div class="spec-row">
                        <div class="spec-key">No. of Printheads</div>
                        <div class="spec-val">Up to <span class="highlight">4</span></div>
                    </div>
                </div>
            </div>

            <!-- Ink, Media & Machine -->
            <div class="reveal" style="transition-delay:0.1s">
                <div class="specs-table">
                    <div class="specs-table-header">Specifications</div>

                    <div class="spec-row">
                        <div class="spec-key1">Consumable</div>
                        <div class="spec-val1">CMYK UV Ink / Aqueous</div>
                    </div>

                    <div class="spec-row">
                        <div class="spec-key1">Ink Supply</div>
                        <div class="spec-val1">
                            Continuous; supplies up to <span class="highlight">4 printheads</span> simultaneously.
                            Auto ink-type ID &amp; low-level alarm.
                        </div>
                    </div>

                    <div class="spec-row">
                        <div class="spec-key1">Feed Width</div>
                        <div class="spec-val1">45–300 mm</div>
                    </div>

                    <div class="spec-row">
                        <div class="spec-key1">Feed Thickness</div>
                        <div class="spec-val1">Max <span class="highlight">5.0 mm</span></div>
                    </div>

                    <div class="spec-row">
                        <div class="spec-key1">Dimension</div>
                        <div class="spec-val1">2503 × 750 × 805 mm</div>
                    </div>

                    <div class="spec-row">
                        <div class="spec-key1">Weight</div>
                        <div class="spec-val1"><span class="highlight">870 kg</span></div>
                    </div>

                    <div class="spec-row">
                        <div class="spec-key1">Power</div>
                        <div class="spec-val1">6 KW / 220V 50Hz/60Hz</div>
                    </div>
                </div>
            </div>

            <!-- Software, Control & Environment -->
            <div class="reveal" style="transition-delay:0.2s">
                <div class="specs-table">
                    <div class="specs-table-header">Specifications</div>

                    <div class="spec-row">
                        <div class="spec-key2">Controller</div>
                        <div class="spec-val">
                            <span class="highlight">15" Industrial Capacitive Touchscreen</span><br>
                            1280×800 resolution
                        </div>
                    </div>

                    <div class="spec-row">
                        <div class="spec-key2">OS</div>
                        <div class="spec-val">Windows</div>
                    </div>

                    <div class="spec-row">
                        <div class="spec-key2">Connectivity</div>
                        <div class="spec-val">
                            PLC, RS485, RS232, WAN, LAN<br>
                        </div>
                    </div>

                    <div class="spec-row">
                        <div class="spec-key2">USB Ports</div>
                        <div class="spec-val"><span class="highlight">4</span></div>
                    </div>

                    <div class="spec-row">
                        <div class="spec-key2">Language</div>
                        <div class="spec-val">English</div>
                    </div>

                    <div class="spec-row">
                        <div class="spec-key2">Operating Temp.</div>
                        <div class="spec-val"><span class="highlight">15°C – 40°C</span></div>
                    </div>
                </div>
            </div>
        </div>
</div>
</section>

<!-- ── BUILT FOR SPEED / SUITED BEST FOR ── -->
<section class="sb-section">
    <div class="ts-head wow fadeInUp">
        <h2>Built for Speed &amp; <span>Multicolor Precision</span></h2>
        <p class="ts-note">The Elite4 is engineered to deliver exceptional multicolor throughput at up to 60 m/min without sacrificing print quality — even in high-demand continuous production environments running CMYK UV or aqueous inks.</p>
    </div>

    <div class="sb-panel">
        <!-- LEFT: list -->
        <div class="sb-list wow fadeInLeft">
            <h3>Suited Best For</h3>
            <ul>
                <li><span class="sb-icon"><i class="icon icon-Shield"></i></span>Paper &amp; Coated</li>
                <li><span class="sb-icon"><i class="icon icon-ClipboardChart"></i></span>Plastics &amp; PVC</li>
                <li><span class="sb-icon"><i class="icon icon-FileBox"></i></span>Cartons</li>
                <li><span class="sb-icon"><i class="icon icon-Layers"></i></span>Blister Packs</li>
                <li><span class="sb-icon"><i class="icon icon-Heart"></i></span>Pharma &amp; Healthcare Packaging</li>
                <li><span class="sb-icon"><i class="icon icon-Key"></i></span>Secure Substrates</li>
                <li><span class="sb-icon"><i class="icon icon-Tag"></i></span>Labels &amp; Flexible Packaging</li>
            </ul>
        </div>

        <!-- RIGHT: image -->
        <div class="sb-photo wow fadeInRight">
            <picture>
                <source media="(max-width: 767px)" srcset="{{ asset('dist/images/elite4_mobile_new.webp') }}">
                <img src="{{ asset('dist/images/elite4_new.webp') }}" alt="Elite4 multicolor inkjet printing system" class="zoomable">
            </picture>
        </div>
    </div>
</section>

<section id="ancillary">
    <div class="reveal" style="text-align:center; padding: 30px">
        <div class="ts-head wow fadeInUp">
            <h2>Ancillary <span>Equipment</span></h2>
            <p class="ts-sub">Complete your production line</p>
            <p class="ts-note">Ancillary equipment available at additional cost — configure the exact system your production environment demands.</p>
        </div>
    </div>

    <div class="ancillary-grid reveal" style="transition-delay:0.1s">
        <div class="ancillary-item">
            <div class="anc-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                </svg>
            </div>
            <div class="anc-title">Print Head Guarding</div>
            <div class="anc-note">Protection &amp; safety enclosure</div>
        </div>
        <div class="ancillary-item">
            <div class="anc-icon">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="5" />
                    <path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
                </svg>
            </div>
            <div class="anc-title">UV Dryer</div>
            <div class="anc-note">Instant UV ink curing</div>
        </div>
        <div class="ancillary-item">
            <div class="anc-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                </svg>
            </div>
            <div class="anc-title">Web Cleaner</div>
            <div class="anc-note">Inline substrate cleaning</div>
        </div>
        <div class="ancillary-item">
            <div class="anc-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M18 8h1a4 4 0 0 1 0 8h-1" />
                    <path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z" />
                    <line x1="6" y1="1" x2="6" y2="4" />
                    <line x1="10" y1="1" x2="10" y2="4" />
                    <line x1="14" y1="1" x2="14" y2="4" />
                </svg>
            </div>
            <div class="anc-title">Web Guide</div>
            <div class="anc-note">Precision web alignment</div>
        </div>
        <div class="ancillary-item">
            <div class="anc-icon">
                <svg viewBox="0 0 24 24">
                    <polyline points="13 2 3 14 12 14 11 22 21 10 12 10 13 2" />
                </svg>
            </div>
            <div class="anc-title">Anti-Static Bars</div>
            <div class="anc-note">Static elimination system</div>
        </div>
        <div class="ancillary-item">
            <div class="anc-icon">
                <svg viewBox="0 0 24 24">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                </svg>
            </div>
            <div class="anc-title">Sheet Feeder–Stacker</div>
            <div class="anc-note">Automated feed &amp; collection</div>
        </div>
        <div class="ancillary-item">
            <div class="anc-icon">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" />
                    <polyline points="12 6 12 12 16 14" />
                </svg>
            </div>
            <div class="anc-title">Reel to Reel System</div>
            <div class="anc-note">Continuous roll media handling</div>
        </div>
        <div class="ancillary-item">
            <div class="anc-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <polyline points="22 4 12 14.01 9 11.01" />
                </svg>
            </div>
            <div class="anc-title">Corona Treater</div>
            <div class="anc-note">Surface treatment for adhesion</div>
        </div>
        <div class="ancillary-item">
            <div class="anc-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
            </div>
            <div class="anc-title">Inspection System</div>
            <div class="anc-note">100% inline print inspection</div>
        </div>
        <div class="ancillary-item">
            <div class="anc-icon">
                <svg viewBox="0 0 24 24">
                    <polyline points="3 6 5 6 21 6" />
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2" />
                </svg>
            </div>
            <div class="anc-title">Numeric Rejection</div>
            <div class="anc-note">Automated defect rejection</div>
        </div>
    </div>
</section>

<section id="different" style="background-color: #f5f5f5;color:#222222;">
    <div class="different_section" style="align-items: center;">
        <div class="section-wave" style="align-items: center;">
            <div class="ts-head wow fadeInUp">
                <h2>Working <span>Environment</span></h2>
                <p class="ts-sub">Optimised for consistent performance</p>
            </div>
        </div>
    </div>
    <div class="env-grid">
        <div class="env-card reveal">
            <div class="env-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M14 14.76V3.5a2.5 2.5 0 0 0-5 0v11.26a4.5 4.5 0 1 0 5 0z" />
                </svg>
            </div>
            <div class="env-value">15–40°C</div>
            <div class="env-title">Operating Temperature</div>
            <p class="env-body">The Elite4 operates across a wide ambient temperature range of 15–40°C, ensuring reliable ink viscosity and printhead performance in diverse factory and production environments.</p>
        </div>
        <div class="env-card reveal" style="transition-delay:0.1s">
            <div class="env-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z" />
                </svg>
            </div>
            <div class="env-value">5–45°C</div>
            <div class="env-title">Storage Temperature</div>
            <p class="env-body">Storage environment rated at 5–45°C ensures the Elite4 can be safely stored and transported across varying climate conditions without risk to print head or electronic components.</p>
        </div>
        <div class="env-card reveal" style="transition-delay:0.2s">
            <div class="env-icon">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" />
                    <polyline points="12 6 12 12 16 14" />
                </svg>
            </div>
            <div class="env-value">3+ Years</div>
            <div class="env-title">Printhead Service Life</div>
            <p class="env-body">The Elite4's industrial piezoelectric printheads are rated for a normal service life of 3 years or more, delivering long-term reliability and reduced cost of ownership across continuous multicolor production runs.</p>
        </div>
    </div>
</section>

<section class="rz-contact">
    <div class="rz-contact-inner">

        <!-- LEFT: image -->
        <div class="rz-contact-photo reveal">
            <img src="{{ asset('dist/images/elite2_sm.webp') }}" alt="Elite 4 printing" class="zoomable" />
        </div>

        <!-- RIGHT: text -->
        <div class="rz-contact-text reveal" style="transition-delay:0.1s">
            <!-- <div class="rz-eyebrow">Get In Touch</div> -->
            <h2 class="rz-contact-title">Ready to shift into<br><span>production mode?</span></h2>
            <p class="rz-contact-body">Tell us about your production requirements and we'll configure the ideal Elite4 system for your line — including any ancillary equipment needed for a complete multicolor inkjet solution.</p>
            <ul class="rz-contact-list">
                <li>High speed multicolor inkjet — up to 60 m/min</li>
                <li>CMYK UV cured &amp; aqueous ink compatibility</li>
                <li>Tracesci VDP software — barcodes, QR, serialisation</li>
                <li>Track &amp; trace and product authentication built-in</li>
                <li>Full ancillary equipment range available</li>
            </ul>
        </div>

    </div>
</section>
<div class="product_demo">
    <div class="container">
        <div class="row">
            <div class="col-md-12">

                <!-- <div class="demo-badge">
                    Elite4 High-Speed Inkjet System
                </div> -->

                <h2>
                    Multicolor Variable Data Printing &amp; <span style="color: #7a0d7d;">Product Authentication</span>
                </h2>

                <p>
                    Elite4 delivers high-speed CMYK variable data printing with
                    barcode, QR code, serialisation, authentication, and track &amp;
                    trace capabilities — supporting production speeds up to 60 m/min
                    with industrial piezoelectric printheads and centralized multi-head control.
                </p>

                <div class="demo-actions">
                    <a href="{{route('demo-schedule-create')}}" class="enterprise-btn">
                        Schedule Elite4 Demo
                        <i class="fa fa-long-arrow-right"></i>
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
</div>{{-- /.hl --}}

{{-- IMAGE LIGHTBOX MODAL --}}
<div class="img-modal" id="imgModal" role="dialog" aria-modal="true" aria-label="Image preview" aria-hidden="true">
    <button type="button" class="img-modal-close" id="imgModalClose" aria-label="Close image preview">&times;</button>
    <figure class="img-modal-figure">
        <img src="" alt="" id="imgModalImg">
        <figcaption class="img-modal-caption" id="imgModalCaption"></figcaption>
    </figure>
</div>

@section('script')

<script>
{{-- Scroll reveal --}}
const reveals = document.querySelectorAll('.reveal');
const io = new IntersectionObserver(entries => {
entries.forEach(e => {
if (e.isIntersecting) {
e.target.classList.add('visible');
io.unobserve(e.target);
}
});
}, { threshold: 0.1 });
reveals.forEach(el => io.observe(el));

{{-- Word rotator --}}
const words = ['High Speed Multicolor Inkjet', 'CMYK UV & Aqueous Inks', 'Variable Data Printing', 'Track & Trace'];
let idx = 0;
const el = document.getElementById('rotateWord');
if (el) {
el.style.transition = 'opacity 0.3s, transform 0.3s';
setInterval(() => {
el.style.opacity = '0';
el.style.transform = 'translateY(12px)';
setTimeout(() => {
idx = (idx + 1) % words.length;
el.textContent = words[idx];
el.style.opacity = '1';
el.style.transform = 'translateY(0)';
}, 300);
}, 2400);
}
</script>

<script type="text/javascript">
    cash(function() {
        async function contact() {
            cash('.contact__input').removeClass('border-theme-6')
            cash('.contact__input-error').html('')
            cash('#contactError').addClass('hidden')

            let name = cash('#name').val()
            let email = cash('#email').val()
            let mobile = cash('#mobile').val()
            let message = cash('#message').val()

            cash('#contactwait').removeClass('hidden')
            axios.post('{{ url("send_inquiry") }}', {
                name: name,
                email: email,
                mobile: mobile,
                message: message
            }).then(res => {
                cash('#contactSuccess').removeClass('hidden')
                cash('#contactError').addClass('hidden')
                cash('#contactwait').addClass('hidden')
                setTimeout(() => {
                    window.location.reload()
                }, 3000)
            }).catch(err => {
                cash('#contactError').removeClass('hidden')
                cash('#contactSuccess').addClass('hidden')
                cash('#contactwait').addClass('hidden')
                cash('#btn-contact').html('Submit')
                if (err.response.data.errors) {
                    for (const [key, val] of Object.entries(err.response.data.errors)) {
                        cash(`#${key}`).addClass('border-theme-6')
                        cash(`#error-${key}`).html(val)
                    }
                }
            })
        }

        cash('#contact_form').on('keyup', function(e) {
            if (e.keyCode === 13) {
                contact()
            }
        })
        cash('#btn-contact').on('click', function() {
            contact()
        })
    })
</script>

<script>
    var revapi;
    jQuery(document).ready(function() {
        revapi = jQuery("#slider1").show().revolution({
            sliderType: "standard",
            sliderLayout: "fullscreen",
            delay: 6500,
            navigation: {
                arrows: {
                    enable: true
                },
                bullets: {
                    enable: true
                }
            }
        });
    });
</script>


<script>
    // Image lightbox: click a picture to view it full size
    (function() {
        var modal = document.getElementById('imgModal');
        var modalImg = document.getElementById('imgModalImg');
        var caption = document.getElementById('imgModalCaption');
        var closeBtn = document.getElementById('imgModalClose');
        var lastFocus = null;

        function openModal(img) {
            lastFocus = document.activeElement;
            modalImg.src = img.currentSrc || img.src;
            modalImg.alt = img.alt || '';
            caption.textContent = img.alt || '';
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('img-modal-open');
            closeBtn.focus();
        }

        function closeModal() {
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('img-modal-open');
            if (lastFocus && lastFocus.focus) lastFocus.focus();
        }

        document.querySelectorAll('.hl .zoomable').forEach(function(img) {
            img.setAttribute('tabindex', '0');
            img.setAttribute('role', 'button');
            img.addEventListener('click', function() {
                openModal(img);
            });
            img.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openModal(img);
                }
            });
        });

        closeBtn.addEventListener('click', closeModal);

        // Click on the dark backdrop (not the image) closes it
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeModal();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.classList.contains('open')) closeModal();
        });
    })();
</script>
@endsection
@endsection