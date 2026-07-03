<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profile->name ?? 'Ardika Surya Permadani' }} — Professional Portfolio</title>
    <meta name="description" content="{{ $profile->biography ?? 'Tax Administration & Finance Professional Portfolio' }}">
    

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ── CSS RESET & VARIABLES ── */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            /* Professional Corporate Theme (Dark Mode Only) */
            --bg-dark: #070b13;
            --bg-card: rgba(13, 20, 38, 0.7);
            --bg-card-hover: rgba(22, 33, 62, 0.85);
            --accent: #10b981; /* Emerald Green - trust, wealth, growth */
            --accent-light: #3b82f6; /* Slate Blue - security, corporate, precision */
            --accent-rgb: 16, 185, 129;
            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --text-muted: #64748b;
            --border: rgba(255, 255, 255, 0.06);
            --border-hover: rgba(16, 185, 129, 0.4);
            --glow: rgba(16, 185, 129, 0.2);
            --bg-badge: rgba(255, 255, 255, 0.03);
            --bg-chip: rgba(255, 255, 255, 0.02);
            --bg-dock: rgba(10, 15, 30, 0.7);
            --shadow: 0 30px 60px rgba(0, 0, 0, 0.5);
            
            --font-display: 'Outfit', sans-serif;
            --font-body: 'Plus Jakarta Sans', sans-serif;

            --bg-gradient: linear-gradient(180deg, rgba(13, 20, 38, 0.6) 0%, rgba(7, 11, 19, 0.97) 20%, rgba(7, 11, 19, 0.97) 80%, rgba(13, 20, 38, 0.6) 100%);
            --body-bg: radial-gradient(circle at 50% 30%, #0d1a30 0%, var(--bg-dark) 75%);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-body);
            background: var(--body-bg);
            color: var(--text-primary);
            line-height: 1.7;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
            padding: 1rem;
        }

        /* Ambient Orbs disabled in favor of plexus background */
        .orb {
            display: none;
        }

        .container {
            max-width: 680px;
            margin: 1rem auto;
            padding: 2rem 1.5rem;
            background: var(--bg-gradient), 
                        url('/images/accountant_bg.png') no-repeat center top,
                        url('/images/accountant_bg_bottom.png') no-repeat center bottom;
            background-size: auto, 100% auto, 100% auto;
            border: 1px solid var(--border);
            border-radius: 24px;
            box-shadow: var(--shadow);
            position: relative;
            z-index: 10;
        }

        @media (min-width: 768px) {
            body {
                padding: 3rem 1rem;
            }
            .container {
                margin: 0 auto;
                padding: 3rem 2.5rem;
            }
        }

        /* ── HEADER ── */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-bottom: 1px solid var(--border);
        }
        .header-logo {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 0.9rem;
            letter-spacing: 4px;
            color: var(--text-primary);
            text-transform: uppercase;
        }
        .header-logo span {
            color: var(--accent);
        }

        .admin-btn {
            font-size: 0.75rem;
            font-weight: 600;
            text-decoration: none;
            color: var(--text-secondary);
            border: 1px solid var(--border);
            padding: 0.4rem 0.9rem;
            border-radius: 30px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(5px);
        }
        .admin-btn:hover {
            color: var(--accent);
            border-color: var(--accent);
            box-shadow: 0 0 15px var(--glow);
            transform: translateY(-1px);
        }

        /* ── PROFILE HERO ── */
        .profile-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 2.5rem 2rem;
            text-align: center;
            backdrop-filter: blur(20px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            margin-bottom: 3rem;
            transition: border-color 0.3s;
        }
        .profile-card:hover {
            border-color: var(--border-hover);
        }
        .profile-avatar-wrapper {
            position: relative;
            display: inline-block;
            margin-bottom: 1.5rem;
            padding: 5px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            border-radius: 50%;
            box-shadow: 0 10px 30px rgba(var(--accent-rgb), 0.3);
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .profile-card:hover .profile-avatar-wrapper {
            box-shadow: 0 15px 45px rgba(var(--accent-rgb), 0.55);
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid var(--bg-dark);
            object-fit: cover;
            display: block;
            transition: transform 0.5s ease;
        }
        .profile-avatar-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid var(--bg-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: 700;
            color: var(--text-primary);
            background: rgba(var(--accent-rgb), 0.2);
        }
        .profile-name {
            font-family: var(--font-display);
            font-size: 2.2rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--text-primary) 30%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .profile-title {
            font-family: var(--font-display);
            font-size: 1.05rem;
            color: var(--accent);
            font-weight: 500;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 2rem;
        }
        .contact-grid {
            display: grid;
            grid-template-cols: 1fr;
            gap: 0.75rem;
            max-width: 420px;
            margin: 0 auto;
        }
        @media (min-width: 480px) {
            .contact-grid {
                grid-template-cols: 1fr 1fr;
            }
            .contact-item-full {
                grid-column: span 2;
            }
        }
        .contact-badge {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            background: var(--bg-badge);
            border: 1px solid var(--border);
            border-radius: 16px;
            color: var(--text-secondary);
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .contact-badge:hover {
            background: rgba(var(--accent-rgb), 0.08);
            border-color: var(--accent);
            color: var(--text-primary);
            transform: translateY(-2px);
        }
        .contact-badge svg {
            width: 18px;
            height: 18px;
            color: var(--accent);
            flex-shrink: 0;
        }

        /* ── SECTION CORE ── */
        .section {
            margin-bottom: 4rem;
        }
        .section-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .section-title {
            font-family: var(--font-display);
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--text-primary);
            white-space: nowrap;
        }
        .section-title span {
            color: var(--accent);
        }
        .section-line {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, var(--border) 0%, transparent 100%);
        }

        /* ── BIOGRAPHY ── */
        .bio-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2rem;
            font-size: 0.95rem;
            color: var(--text-secondary);
            line-height: 1.8;
            text-align: justify;
            position: relative;
        }
        .bio-card::before {
            content: '"';
            position: absolute;
            top: 0.5rem;
            left: 1rem;
            font-size: 4rem;
            font-family: var(--font-display);
            color: rgba(var(--accent-rgb), 0.08);
            line-height: 1;
        }

        /* ── TIMELINE (CAREER) ── */
        .timeline {
            position: relative;
            padding-left: 2rem;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 5px;
            top: 10px;
            bottom: 10px;
            width: 2px;
            background: linear-gradient(180deg, var(--accent) 0%, rgba(var(--accent-rgb), 0.1) 100%);
        }
        .timeline-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            position: relative;
            transition: all 0.3s ease;
        }
        .timeline-card:last-child {
            margin-bottom: 0;
        }
        .timeline-card:hover {
            border-color: var(--border-hover);
            transform: translateX(5px);
        }
        .timeline-card::before {
            content: '';
            position: absolute;
            left: -2rem;
            top: 2rem;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--accent);
            border: 3px solid var(--bg-dark);
            box-shadow: 0 0 10px var(--accent);
            transform: translateX(-5px);
        }
        .timeline-header {
            display: flex;
            flex-direction: column;
            margin-bottom: 1rem;
        }
        @media (min-width: 480px) {
            .timeline-header {
                flex-direction: row;
                justify-content: space-between;
                align-items: flex-start;
            }
        }
        .timeline-title-group {
            flex: 1;
        }
        .timeline-role {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--text-primary);
            font-family: var(--font-display);
        }
        .timeline-company {
            font-size: 0.85rem;
            color: var(--accent);
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 0.15rem;
        }
        .timeline-date {
            font-size: 0.75rem;
            font-weight: 600;
            background: rgba(var(--accent-rgb), 0.1);
            color: var(--accent);
            padding: 0.35rem 0.85rem;
            border-radius: 30px;
            border: 1px solid rgba(var(--accent-rgb), 0.2);
            width: fit-content;
            margin-top: 0.5rem;
        }
        @media (min-width: 480px) {
            .timeline-date {
                margin-top: 0;
            }
        }
        .timeline-desc {
            font-size: 0.9rem;
            color: var(--text-secondary);
            line-height: 1.8;
            white-space: pre-line;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding-top: 1rem;
        }

        /* ── SKILLS ── */
        .skills-container {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }
        .skills-category-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 1.75rem;
        }
        .skills-category-title {
            font-family: var(--font-display);
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: var(--accent);
            text-transform: uppercase;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .skills-category-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255, 255, 255, 0.05);
        }
        .skills-flex {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
        }
        .skill-chip {
            background: var(--bg-chip);
            border: 1px solid var(--border);
            padding: 0.55rem 1.15rem;
            border-radius: 12px;
            font-size: 0.85rem;
            color: var(--text-secondary);
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .skill-chip:hover {
            background: rgba(var(--accent-rgb), 0.08);
            border-color: var(--accent);
            color: var(--text-primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(var(--accent-rgb), 0.1);
        }

        /* ── EDUCATION ── */
        .edu-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 1.75rem;
            display: flex;
            gap: 1.25rem;
            align-items: center;
            transition: all 0.3s ease;
        }
        .edu-card:hover {
            border-color: var(--border-hover);
            transform: translateY(-2px);
        }
        .edu-icon-container {
            width: 48px;
            height: 48px;
            background: rgba(var(--accent-rgb), 0.1);
            border: 1px solid rgba(var(--accent-rgb), 0.2);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            flex-shrink: 0;
        }
        .edu-icon-container svg {
            width: 24px;
            height: 24px;
        }
        .edu-details {
            flex: 1;
        }
        .edu-degree {
            font-family: var(--font-display);
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text-primary);
        }
        .edu-institution {
            font-size: 0.88rem;
            color: var(--accent);
            font-weight: 600;
            margin-top: 0.15rem;
        }
        .edu-meta {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-top: 0.4rem;
            font-size: 0.78rem;
            color: var(--text-muted);
        }
        .edu-divider {
            width: 3px;
            height: 3px;
            background: var(--text-muted);
            border-radius: 50%;
        }

        /* ── CERTIFICATIONS ── */
        .cert-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 1.75rem;
        }
        .cert-list {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        .cert-row {
            display: flex;
            gap: 1.25rem;
            align-items: flex-start;
        }
        .cert-row:not(:last-child) {
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            padding-bottom: 1.5rem;
        }
        .cert-badge-icon {
            width: 40px;
            height: 40px;
            background: rgba(var(--accent-rgb), 0.1);
            border: 1px solid rgba(var(--accent-rgb), 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            flex-shrink: 0;
        }
        .cert-badge-icon svg {
            width: 20px;
            height: 20px;
        }
        .cert-details {
            flex: 1;
        }
        .cert-name {
            font-family: var(--font-display);
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-primary);
        }
        .cert-issuer {
            font-size: 0.82rem;
            color: var(--accent);
            font-weight: 600;
            margin-top: 0.15rem;
        }
        .cert-description {
            font-size: 0.82rem;
            color: var(--text-secondary);
            margin-top: 0.5rem;
            line-height: 1.6;
        }

        /* ── FOOTER NAVIGATION ── */
        .footer {
            padding: 4rem 0 6rem;
            border-top: 1px solid var(--border);
            text-align: center;
            font-size: 0.8rem;
            color: var(--text-muted);
        }
        .footer-logo {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 0.85rem;
            letter-spacing: 3px;
            color: var(--text-secondary);
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }
        .footer-logo span {
            color: var(--accent);
        }

        /* Mobile Dock Nav */
        .mobile-dock {
            position: fixed;
            bottom: 1.5rem;
            left: 50%;
            transform: translateX(-50%);
            background: var(--bg-dock);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: 30px;
            padding: 0.5rem 1.25rem;
            display: flex;
            gap: 1.5rem;
            z-index: 999;
            box-shadow: var(--shadow);
        }
        .dock-item {
            color: var(--text-secondary);
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            padding: 0.25rem 0.5rem;
        }
        .dock-item svg {
            width: 20px;
            height: 20px;
            margin-bottom: 0.2rem;
            transition: transform 0.3s;
        }
        .dock-item:hover, .dock-item.active {
            color: var(--accent);
        }
        .dock-item:hover svg {
            transform: translateY(-2px);
        }

        /* Scroll Animations */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>

    <!-- Ambient Orbs -->
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="container">
        <!-- Header -->
        <header class="header">
            <div class="header-logo">PORTF<span>O</span>LIO</div>
        </header>

        <!-- Profile Hero -->
        <section class="reveal" id="profile" style="opacity: 1; transform: translateY(0);">
            <div class="profile-card">
                <div class="profile-avatar-wrapper">
                    @if($profile && $profile->avatar)
                        <img src="{{ asset('storage/' . $profile->avatar) }}" alt="{{ $profile->name }}" class="profile-avatar">
                    @else
                        <div class="profile-avatar-placeholder">
                            {{ $profile ? strtoupper(substr($profile->name, 0, 1)) : 'A' }}
                        </div>
                    @endif
                </div>
                <h1 class="profile-name">{{ $profile->name ?? 'Ardika Surya Permadani' }}</h1>
                <p class="profile-title">{{ $profile->title ?? 'Tax Administration & Finance' }}</p>

                <div class="contact-grid">
                    @if($profile && $profile->email)
                    <a href="mailto:{{ $profile->email }}" class="contact-badge">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        {{ $profile->email }}
                    </a>
                    @endif
                    
                    @if($profile && $profile->phone)
                    <a href="tel:{{ $profile->phone }}" class="contact-badge">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ $profile->phone }}
                    </a>
                    @endif
                    
                    @if($profile && $profile->linkedin_url)
                    <a href="{{ $profile->linkedin_url }}" target="_blank" class="contact-badge contact-item-full">
                        <svg fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        {{ str_replace('https://', '', $profile->linkedin_url) }}
                    </a>
                    @endif
                </div>
            </div>
        </section>

        <!-- Biography -->
        @if($profile && $profile->biography)
        <section class="section reveal" id="biography">
            <div class="section-header">
                <h2 class="section-title"><span>#</span> Profil</h2>
                <div class="section-line"></div>
            </div>
            <div class="bio-card">
                {{ $profile->biography }}
            </div>
        </section>
        @endif

        <!-- Career Milestones -->
        @if($experiences->count())
        <section class="section reveal" id="experience">
            <div class="section-header">
                <h2 class="section-title"><span>#</span> Pengalaman Kerja</h2>
                <div class="section-line"></div>
            </div>
            <div class="timeline">
                @foreach($experiences as $exp)
                <div class="timeline-card">
                    <div class="timeline-header">
                        <div class="timeline-title-group">
                            <h3 class="timeline-role">{{ $exp->job_title }}</h3>
                            <div class="timeline-company">{{ $exp->company }}</div>
                        </div>
                        <div class="timeline-date">{{ $exp->start_year }} — {{ $exp->end_year ?? 'Present' }}</div>
                    </div>
                    @if($exp->description)
                    <div class="timeline-desc">{{ $exp->description }}</div>
                    @endif
                </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Core Expertise -->
        @if($skills->count())
        <section class="section reveal" id="skills">
            <div class="section-header">
                <h2 class="section-title"><span>#</span> Keahlian & Skill</h2>
                <div class="section-line"></div>
            </div>
            <div class="skills-container">
                @foreach($skills->groupBy('category') as $category => $groupedSkills)
                <div class="skills-category-card">
                    <h3 class="skills-category-title">{{ $category ?? 'General' }}</h3>
                    <div class="skills-flex">
                        @foreach($groupedSkills as $skill)
                        <div class="skill-chip">{{ $skill->name }}</div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Academic Background -->
        @if($educations->count())
        <section class="section reveal" id="education">
            <div class="section-header">
                <h2 class="section-title"><span>#</span> Riwayat Pendidikan</h2>
                <div class="section-line"></div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                @foreach($educations as $edu)
                <div class="edu-card">
                    <div class="edu-icon-container">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                    </div>
                    <div class="edu-details">
                        <h3 class="edu-degree">{{ $edu->degree }}</h3>
                        <div class="edu-institution">{{ $edu->institution }}</div>
                        <div class="edu-meta">
                            <span>{{ $edu->year }}</span>
                            @if($edu->description)
                            <span class="edu-divider"></span>
                            <span>{{ $edu->description }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Professional Credentials -->
        @if($certifications->count())
        <section class="section reveal" id="certifications">
            <div class="section-header">
                <h2 class="section-title"><span>#</span> Pelatihan & Sertifikasi</h2>
                <div class="section-line"></div>
            </div>
            <div class="cert-card">
                <div class="cert-list">
                    @foreach($certifications as $cert)
                    <div class="cert-row">
                        <div class="cert-badge-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                        </div>
                        <div class="cert-details">
                            <h3 class="cert-name">{{ $cert->name }}</h3>
                            <div class="cert-issuer">{{ $cert->issuer }}</div>
                            @if($cert->year)
                            <p class="cert-description">{{ $cert->year }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- Footer -->
        <footer class="footer">
            <div class="footer-logo">PORTF<span>O</span>LIO</div>
            <p>&copy; {{ date('Y') }} {{ $profile->name ?? 'Ardika Surya Permadani' }}. All rights reserved.</p>
        </footer>
    </div>

    <!-- Mobile Dock Navigation -->
    <div class="mobile-dock">
        <a href="#profile" class="dock-item active">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            PROFILE
        </a>
        <a href="#experience" class="dock-item">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            KARIR
        </a>
        <a href="#skills" class="dock-item">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
            SKILLS
        </a>
        <a href="/admin" class="dock-item">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            ADMIN
        </a>
    </div>

    <!-- Interactive Scripts -->
    <script>
        // Smooth scroll and active dock state
        const dockItems = document.querySelectorAll('.dock-item');
        const sections = document.querySelectorAll('section');

        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (pageYOffset >= (sectionTop - 200)) {
                    current = section.getAttribute('id');
                }
            });

            dockItems.forEach(item => {
                item.classList.remove('active');
                const href = item.getAttribute('href');
                if (href.startsWith('#') && href.slice(1) === current) {
                    item.classList.add('active');
                }
            });
        });

        // Intersection Observer for scroll animation (reveal)
        const revealCallback = (entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        };

        const revealObserver = new IntersectionObserver(revealCallback, {
            threshold: 0.05,
            rootMargin: '0px 0px -50px 0px'
        });

        document.querySelectorAll('.reveal').forEach(el => {
            revealObserver.observe(el);
        });
    </script>
</body>
</html>
