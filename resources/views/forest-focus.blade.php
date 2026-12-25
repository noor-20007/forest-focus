<!doctype html>
<html lang="en" dir="ltr" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#06110e" id="themeColorMeta">
    <title>Forest Focus · Grow Your Focus</title>
    <script>
        try {
            var savedTheme = localStorage.getItem('ff_theme');
            if (savedTheme === 'light' || savedTheme === 'dark') document.documentElement.dataset.theme = savedTheme;
        } catch (e) {}
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    {{-- Shared SVG icon sprite --}}
    <svg xmlns="http://www.w3.org/2000/svg" style="position:absolute;width:0;height:0;overflow:hidden" aria-hidden="true" focusable="false">
        <symbol id="i-tree" viewBox="0 0 24 24">
            <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22v-7"/>
                <path d="M12 15c-4.4 0-8-3.4-8-7.6C8.2 7.4 12 10.8 12 15Z"/>
                <path d="M12 12.4c0-4.2 3.8-7.6 8-7.6 0 4.2-3.6 7.6-8 7.6Z"/>
                <path d="M12 3.2c-2.2 0-4 1.8-4 4 2.2 0 4-1.8 4-4Z"/>
            </g>
        </symbol>
        <symbol id="i-seed" viewBox="0 0 24 24">
            <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 19c3-2 6-3 9-3s6 1 9 3"/>
                <path d="M12 16c-1.6-1.6-1.8-3.8-.4-5.4 1.8.2 3 2.2 2.2 4"/>
                <path d="M12 16c-1-2.4-3-3.6-5.2-3.2.2 2.2 2.2 3.8 4.6 3.6"/>
            </g>
        </symbol>
        <symbol id="i-sprout" viewBox="0 0 24 24">
            <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 21v-9"/>
                <path d="M12 15C7.6 15 5 12.4 5 8c4.4 0 7 2.6 7 7Z"/>
                <path d="M12 12.5C12 8 14.6 5 19 5c0 4.5-2.6 7.5-7 7.5Z"/>
                <path d="M8 21h8"/>
            </g>
        </symbol>
        <symbol id="i-leaf" viewBox="0 0 24 24">
            <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 4C10 4 4 9.5 4 17c0 1.4.3 2.6.8 3.6L20 4Z"/>
                <path d="M4 20c3-5 7-9 12-12"/>
            </g>
        </symbol>
        <symbol id="i-sparkles" viewBox="0 0 24 24">
            <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="m12 3 1.7 4.8L18.5 9.5l-4.8 1.7L12 16l-1.7-4.8-4.8-1.7 4.8-1.7L12 3Z"/>
                <path d="m18 16 .8 2.2L21 19l-2.2.8L18 22l-.8-2.2L15 19l2.2-.8L18 16Z"/>
                <path d="M5 14v4M3 16h4"/>
            </g>
        </symbol>
        <symbol id="i-flame" viewBox="0 0 24 24">
            <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22c4 0 7-2.8 7-6.6 0-3-2-5-3.4-6.6-.4 1.8-1.5 2.8-2.6 3.2.4-3.4-1-6-3-8-.2 3-1.8 4.6-3.2 6.4C5.6 11.6 5 13.4 5 15.4 5 19.2 8 22 12 22Z"/>
                <path d="M12 22c1.9 0 3.2-1.4 3.2-3.2 0-1.5-1.1-2.5-2.1-3.5-.4 1-1 1.6-1.8 1.9.1-1.6-.5-2.9-1.5-3.8-.2 1.5-1 2.4-1.6 3.2-.2.6-.4 1.3-.4 2.2 0 1.8 1.3 3.2 4.2 3.2Z"/>
            </g>
        </symbol>
        <symbol id="i-clock" viewBox="0 0 24 24">
            <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 7v5l3.2 2"/>
            </g>
        </symbol>
        <symbol id="i-moon" viewBox="0 0 24 24">
            <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5Z"/>
            </g>
        </symbol>
        <symbol id="i-sun" viewBox="0 0 24 24">
            <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="4"/>
                <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>
            </g>
        </symbol>
        <symbol id="i-sound" viewBox="0 0 24 24">
            <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 5 6 9H3v6h3l5 4V5Z"/>
                <path d="M15.5 8.5a5 5 0 0 1 0 7"/>
                <path d="M18.5 5.5a9 9 0 0 1 0 13"/>
            </g>
        </symbol>
        <symbol id="i-mute" viewBox="0 0 24 24">
            <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 5 6 9H3v6h3l5 4V5Z"/>
                <path d="m16 9 5 6M21 9l-5 6"/>
            </g>
        </symbol>
        <symbol id="i-pause" viewBox="0 0 24 24">
            <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="6" y="4" width="4" height="16" rx="1"/>
                <rect x="14" y="4" width="4" height="16" rx="1"/>
            </g>
        </symbol>
        <symbol id="i-check" viewBox="0 0 24 24">
            <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="m8 12.5 2.7 2.7L16.5 9.5"/>
            </g>
        </symbol>
        <symbol id="i-wilt" viewBox="0 0 24 24">
            <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 21v-8c0-2 .6-3.4 2-4.5"/>
                <path d="M13 11c3.5-.2 6-2.5 6-6-3.5 0-6 2.3-6 6Z"/>
                <path d="M12 15C8.4 15 6 12.8 6 9.5c3.4 0 6 2.2 6 5.5Z"/>
                <path d="M9 21h6"/>
            </g>
        </symbol>
        <symbol id="i-warning" viewBox="0 0 24 24">
            <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.3 3.9 2.5 17.5A2 2 0 0 0 4.2 20.5h15.6a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
                <path d="M12 9v4M12 17h.01"/>
            </g>
        </symbol>
        <symbol id="i-reset" viewBox="0 0 24 24">
            <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                <path d="M3 3v5h5"/>
            </g>
        </symbol>
    </svg>

    <div class="ambient" aria-hidden="true">
        <div class="orb orb--one"></div>
        <div class="orb orb--two"></div>
        <div class="starfield" id="starfield"></div>
    </div>

    <div class="shell">
        <!-- Header -->
        <header class="topbar">
            <div class="brand">
                <div class="brand__mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none">
                        <path d="M16 27V13" stroke="var(--mint)" stroke-width="2.4" stroke-linecap="round"/>
                        <path d="M16 18C11 18 7 15 7 10c5 0 9 3 9 8Z" fill="var(--mint)"/>
                        <path d="M16 15c0-5 4-9 9-9 0 5-4 9-9 9Z" fill="var(--gold)"/>
                        <circle cx="16" cy="27" r="2" fill="var(--mint)"/>
                    </svg>
                </div>
                <div>
                    <h1 class="brand__title">Forest <span>Focus</span></h1>
                    <div class="brand__sub">Every focused minute plants a tree that stays</div>
                </div>
            </div>

            <div class="topbar__actions">
                <div class="status-pill" id="statusPill" role="status" aria-live="polite">
                    <span class="status-pill__dot"></span>
                    <span id="statusText">Forest is calm</span>
                </div>
                <button class="icon-btn" id="themeBtn" type="button" title="Toggle theme" aria-label="Switch between dark and light mode" aria-pressed="false">
                    <svg class="icon" aria-hidden="true"><use id="themeIcon" href="#i-sun"/></svg>
                </button>
                <button class="icon-btn" id="soundBtn" type="button" title="Forest ambience" aria-label="Turn forest ambience on or off" aria-pressed="false">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 5 6 9H3v6h3l5 4V5Z"/>
                        <path d="M15.5 8.5a5 5 0 0 1 0 7"/>
                        <path d="M18.5 5.5a9 9 0 0 1 0 13"/>
                    </svg>
                </button>
                <button class="icon-btn" id="helpBtn" type="button" title="How it works" aria-label="How Forest Focus works">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M9.5 9a2.5 2.5 0 1 1 4 2c-.9.7-1.5 1.2-1.5 2.2"/>
                        <path d="M12 17h.01"/>
                    </svg>
                </button>
            </div>
        </header>

        <div class="layout">
            <!-- Main focus card -->
            <section class="card focus-card" aria-label="Focus and tree growing area">
                <div class="focus-card__top">
                    <div>
                        <div class="eyebrow">Focus Space</div>
                        <p class="focus-card__lead">Plant a moment of calm… and watch your forest grow</p>
                        <p class="focus-card__desc">Pick a duration, press start, and stay on the page until your tree is complete</p>
                    </div>
                    <div class="phase-badge" id="phaseBadge">
                        <span class="phase-badge__icon" id="phaseIcon"><svg class="icon" aria-hidden="true"><use href="#i-seed"/></svg></span>
                        <span id="phaseLabel">Fresh seed</span>
                    </div>
                </div>

                <div class="timer-wrap">
                    <div class="timer" id="timeDisplay" aria-label="Time remaining">25:00</div>
                    <div class="timer__label" id="timerLabel">Ready for a new session</div>
                    <div class="rail" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="progressRail">
                        <div class="rail__fill" id="progressFill"></div>
                    </div>
                </div>

                <!-- Illustrated living scene -->
                <div class="scene" id="scene" aria-hidden="true">
                    <svg class="scene__svg" viewBox="0 0 600 420" preserveAspectRatio="xMidYMid slice">
                        <defs>
                            <linearGradient id="skyGrad" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="var(--sky-1)"/>
                                <stop offset="55%" stop-color="var(--sky-2)"/>
                                <stop offset="100%" stop-color="var(--sky-3)"/>
                            </linearGradient>
                            <radialGradient id="moonGrad">
                                <stop offset="0%" stop-color="var(--moon-glow-1)" stop-opacity="0.95"/>
                                <stop offset="40%" stop-color="#ffd88a" stop-opacity="0.55"/>
                                <stop offset="100%" stop-color="#ffd88a" stop-opacity="0"/>
                            </radialGradient>
                            <radialGradient id="haloGrad">
                                <stop offset="0%" stop-color="var(--halo-1)" stop-opacity="0.62"/>
                                <stop offset="60%" stop-color="var(--halo-2)" stop-opacity="0.18"/>
                                <stop offset="100%" stop-color="var(--halo-2)" stop-opacity="0"/>
                            </radialGradient>
                            <linearGradient id="hillFar" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="var(--hill-far-1)"/>
                                <stop offset="100%" stop-color="var(--hill-far-2)"/>
                            </linearGradient>
                            <linearGradient id="hillMid" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="var(--hill-mid-1)"/>
                                <stop offset="100%" stop-color="var(--hill-mid-2)"/>
                            </linearGradient>
                            <linearGradient id="groundGrad" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="var(--ground-1)"/>
                                <stop offset="100%" stop-color="var(--ground-2)"/>
                            </linearGradient>
                            <linearGradient id="trunkGrad" x1="0" y1="0" x2="1" y2="0">
                                <stop offset="0%" stop-color="var(--trunk-1)"/>
                                <stop offset="48%" stop-color="var(--trunk-2)"/>
                                <stop offset="100%" stop-color="var(--trunk-3)"/>
                            </linearGradient>
                            <radialGradient id="leafDark" cx="35%" cy="30%">
                                <stop offset="0%" stop-color="var(--leaf-dark-1)"/>
                                <stop offset="100%" stop-color="var(--leaf-dark-2)"/>
                            </radialGradient>
                            <radialGradient id="leafMid" cx="32%" cy="28%">
                                <stop offset="0%" stop-color="var(--leaf-mid-1)"/>
                                <stop offset="100%" stop-color="var(--leaf-mid-2)"/>
                            </radialGradient>
                            <radialGradient id="leafLight" cx="30%" cy="25%">
                                <stop offset="0%" stop-color="var(--leaf-light-1)"/>
                                <stop offset="100%" stop-color="var(--leaf-light-2)"/>
                            </radialGradient>
                            <radialGradient id="bloomGrad">
                                <stop offset="0%" stop-color="var(--bloom-1)"/>
                                <stop offset="100%" stop-color="var(--bloom-2)"/>
                            </radialGradient>
                            <linearGradient id="ringGrad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="var(--mint)"/>
                                <stop offset="100%" stop-color="var(--ring-2)"/>
                            </linearGradient>
                        </defs>

                        <!-- Sky -->
                        <rect width="600" height="420" fill="url(#skyGrad)"/>

                        <!-- Stars -->
                        <g class="scene__stars" fill="var(--star-fill)" opacity="0.75">
                            <circle cx="68" cy="48" r="1.2"/><circle cx="132" cy="92" r="1"/>
                            <circle cx="188" cy="38" r="1.4"/><circle cx="242" cy="76" r="0.9"/>
                            <circle cx="315" cy="32" r="1.1"/><circle cx="372" cy="64" r="0.9"/>
                            <circle cx="420" cy="34" r="1.3"/><circle cx="535" cy="112" r="1"/>
                            <circle cx="560" cy="52" r="1.2"/><circle cx="95" cy="140" r="0.8"/>
                            <circle cx="490" cy="160" r="0.9"/><circle cx="45" cy="98" r="1"/>
                        </g>

                        <!-- Moon -->
                        <g class="scene__moon-glow">
                            <circle cx="492" cy="88" r="76" fill="url(#moonGrad)"/>
                            <circle cx="492" cy="88" r="24" fill="var(--moon-core)"/>
                            <circle cx="501" cy="80" r="21" fill="var(--moon-cut)" opacity="0.55"/>
                        </g>


                        <!-- Sun (light theme) -->
                        <g class="scene__sun">
                            <circle cx="492" cy="88" r="86" fill="url(#moonGrad)"/>
                            <circle cx="492" cy="88" r="28" fill="#ffe28a"/>
                            <g stroke="#ffd46e" stroke-width="2.5" stroke-linecap="round" opacity="0.8">
                                <path d="M492 42v-10M492 144v-10M446 88h-10M548 88h-10"/>
                                <path d="m459 55-7-7m73 73 7 7m0-73 7-7m-73 73-7 7"/>
                            </g>
                        </g>

                        <!-- Distant hills -->
                        <path d="M0 268 Q90 218 180 252 T360 232 T600 258 L600 420 L0 420Z" fill="url(#hillFar)" opacity="0.85"/>
                        <path d="M0 300 Q110 258 230 288 T470 272 T600 296 L600 420 L0 420Z" fill="url(#hillMid)"/>

                        <!-- Mist -->
                        <ellipse class="scene__mist" cx="300" cy="305" rx="250" ry="26" fill="var(--halo-1)" opacity="0.08"/>

                        <!-- Luminous progress halo & ring -->
                        <circle class="scene__halo" cx="300" cy="228" r="170" fill="url(#haloGrad)"/>
                        <g transform="rotate(-90 300 228)" fill="none">
                            <circle cx="300" cy="228" r="180" stroke="var(--line)" stroke-width="1.5"/>
                            <circle class="scene__ring" id="sceneRing" cx="300" cy="228" r="180" stroke="url(#ringGrad)" stroke-width="2.4" stroke-linecap="round"/>
                        </g>

                        <!-- Ground mound -->
                        <path d="M0 372 Q150 350 300 358 T600 372 L600 420 L0 420Z" fill="url(#groundGrad)"/>
                        <path d="M0 372 Q150 350 300 358 T600 372" fill="none" stroke="var(--mint)" stroke-opacity="0.22" stroke-width="1.5"/>

                        <!-- Decorative grass & stones -->
                        <g stroke="var(--grass)" stroke-opacity="0.35" stroke-width="1.5" stroke-linecap="round" fill="none">
                            <path d="M120 370q-4-12-9-16M124 370q2-14 7-18M128 371q6-9 12-11"/>
                            <path d="M468 370q-3-13-8-17M472 371q2-11 8-14M476 371q6-8 11-9"/>
                            <path d="M205 362q-2-8-6-11M209 362q2-9 6-11"/>
                            <path d="M392 362q-2-9-6-11M396 362q3-8 7-10"/>
                        </g>
                        <g fill="var(--stone)" opacity="0.5">
                            <ellipse cx="160" cy="384" rx="9" ry="3"/>
                            <ellipse cx="446" cy="386" rx="12" ry="3.5"/>
                        </g>

                        <!-- The tree -->
                        <g class="scene__tree">
                            <ellipse cx="300" cy="373" rx="62" ry="10" fill="var(--shadow-drop)" opacity="0.55"/>

                            <!-- Seed -->
                            <g class="scene__seed">
                                <path d="M278 371q22-13 44 0Z" fill="var(--trunk-2)"/>
                                <ellipse cx="300" cy="365" rx="6" ry="4.5" fill="var(--gold)"/>
                                <path d="M300 361q-3-6 1-10" stroke="var(--mint)" stroke-width="1.4" fill="none" stroke-linecap="round"/>
                            </g>

                            <!-- Tiny sprout -->
                            <g class="scene__sprout">
                                <path d="M300 370V346" stroke="var(--leaf-mid-1)" stroke-width="2.4" stroke-linecap="round"/>
                                <path d="M300 352q-15-2-18-14 14 0 18 14Z" fill="var(--leaf-mid-2)"/>
                                <path d="M300 348q14-4 17-16-14 1-17 16Z" fill="var(--leaf-light-1)"/>
                            </g>

                            <!-- Trunk & branches -->
                            <g class="scene__trunk">
                                <path d="M291 372 C293 332 294 296 291 262 C289 242 296 224 300 206 C304 224 311 242 309 262 C306 296 307 332 309 372 Z" fill="url(#trunkGrad)"/>
                                <path d="M298 282 C282 266 268 256 250 248 L253 241 C272 248 286 258 299 271Z" fill="url(#trunkGrad)"/>
                                <path d="M303 268 C320 252 336 243 354 236 L351 229 C332 235 316 245 301 257Z" fill="url(#trunkGrad)"/>
                                <path d="M297 238 C288 224 280 214 268 206 L271 201 C284 207 293 217 300 229Z" fill="url(#trunkGrad)"/>
                                <path d="M296 366 C297 330 297 292 296 260" stroke="var(--trunk-1)" stroke-opacity="0.3" stroke-width="1.4" fill="none"/>
                            </g>

                            <!-- Canopy -->
                            <g class="scene__canopy">
                                <!-- Back dark layer -->
                                <g class="scene__cluster" data-threshold="0.18">
                                    <path d="M205 218c-18-8-22-34-6-47 5-20 31-28 48-16 17-14 44-9 53 10 22-3 38 16 33 36 16 16 7 42-14 45-11 18-38 20-52 7-18 12-45 7-52-12-9-2-14-13-10-23Z" fill="url(#leafDark)"/>
                                </g>

                                <!-- Left cluster -->
                                <g class="scene__cluster" data-threshold="0.30">
                                    <path d="M211 212c-16-6-20-28-7-39-1-19 20-31 37-23 13-14 37-11 46 5 15-2 27 11 25 26 12 12 7 32-9 38-8 14-30 18-43 8-14 8-34 3-39-10-6-1-10-3-10-5Z" fill="url(#leafMid)"/>
                                    <ellipse cx="238" cy="190" rx="20" ry="12" fill="url(#leafLight)" opacity="0.45" transform="rotate(-18 238 190)"/>
                                </g>

                                <!-- Right cluster -->
                                <g class="scene__cluster" data-threshold="0.42">
                                    <path d="M320 204c-8-16 5-34 24-34 10-17 36-20 49-6 18-4 33 11 31 28 14 10 13 32-3 41-6 15-27 21-41 12-16 9-38 2-42-14-11-5-18-16-18-27Z" fill="url(#leafMid)"/>
                                    <ellipse cx="372" cy="188" rx="22" ry="12" fill="url(#leafLight)" opacity="0.48" transform="rotate(14 372 188)"/>
                                </g>

                                <!-- Top crown -->
                                <g class="scene__cluster" data-threshold="0.56">
                                    <path d="M259 166c-8-16 4-36 22-38 8-19 33-26 49-13 19-6 39 8 39 27 16 8 18 31 4 41-2 15-20 25-35 19-15 12-38 9-47-5-17 2-31-13-32-31Z" fill="url(#leafLight)" opacity="0.95"/>
                                    <ellipse cx="303" cy="139" rx="24" ry="11" fill="var(--leaf-light-1)" opacity="0.38" transform="rotate(-12 303 139)"/>
                                </g>

                                <!-- Outer left foliage -->
                                <g class="scene__cluster" data-threshold="0.68">
                                    <path d="M196 232c-14-4-20-24-9-34-4-15 12-27 27-22 11-11 30-8 37 5 13 0 22 12 19 24 10 11 4 28-10 31-6 12-24 15-34 7-12 6-27 1-30-11Z" fill="url(#leafDark)"/>
                                </g>

                                <!-- Outer right foliage -->
                                <g class="scene__cluster" data-threshold="0.78">
                                    <path d="M354 226c-10-11-5-30 9-35 2-16 20-26 35-19 14-9 33-2 36 13 14 5 18 23 8 33 4 14-11 28-26 24-10 11-29 10-37-2-13 1-24-6-25-14Z" fill="url(#leafDark)"/>
                                </g>

                                <!-- Golden blossoms at maturity -->
                                <g class="scene__bloom">
                                    <circle cx="248" cy="182" r="3.2" fill="url(#bloomGrad)"/>
                                    <circle cx="282" cy="148" r="2.6" fill="url(#bloomGrad)"/>
                                    <circle cx="338" cy="158" r="3.4" fill="url(#bloomGrad)"/>
                                    <circle cx="379" cy="196" r="2.8" fill="url(#bloomGrad)"/>
                                    <circle cx="222" cy="218" r="2.4" fill="url(#bloomGrad)"/>
                                    <circle cx="356" cy="222" r="2.6" fill="url(#bloomGrad)"/>
                                    <circle cx="308" cy="120" r="2.2" fill="url(#bloomGrad)"/>
                                </g>
                            </g>
                        </g>
                    </svg>

                    <div class="fireflies" id="fireflies"></div>
                    <div class="scene__caption" id="sceneCaption"><svg class="icon" aria-hidden="true"><use href="#i-sprout"/></svg><span>Choose a focus duration and start growing your tree</span></div>
                </div>

                <!-- Controls -->
                <div class="controls">
                    <div class="duration-row">
                        <span class="duration-row__label">Duration:</span>
                        <button type="button" class="chip" data-minutes="15">15m</button>
                        <button type="button" class="chip is-active" data-minutes="25">25m</button>
                        <button type="button" class="chip" data-minutes="45">45m</button>
                        <button type="button" class="chip" data-minutes="60">60m</button>
                        <label class="custom-min">
                            Custom
                            <input id="minutesInput" type="number" min="1" max="180" value="25" aria-label="Focus duration in minutes">
                            min
                        </label>
                    </div>

                    <div class="action-row">
                        <button type="button" class="btn btn--primary" id="primaryBtn">
                            <svg id="primaryIcon" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M8 5.5v13l11-6.5-11-6.5Z"/>
                            </svg>
                            <span id="primaryLabel">Start focusing</span>
                        </button>
                        <button type="button" class="btn btn--ghost" id="resetBtn" title="Reset timer">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                                <path d="M3 3v5h5"/>
                            </svg>
                            Reset
                        </button>
                        <label class="toggle-guard" title="Leaving the page during a session will wilt your tree">
                            <input type="checkbox" id="focusGuard" checked>
                            <span class="toggle-guard__track"></span>
                            <span>Focus guard</span>
                        </label>
                    </div>
                </div>
            </section>

            <!-- Sidebar -->
            <aside class="sidebar" aria-label="Stats and session history">
                <section class="card" aria-label="Forest statistics">
                    <div class="card__head">
                        <h2 class="card__title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 14 4-4 3 3 5-6"/></svg>
                            Your Forest Growth
                        </h2>
                        <span class="card__hint">Live</span>
                    </div>
                    <div class="stats-grid">
                        <div class="stat stat--mint">
                            <div class="stat__glow"></div>
                            <div class="stat__icon"><svg class="icon" aria-hidden="true"><use href="#i-tree"/></svg></div>
                            <div class="stat__value" id="todayTrees">0</div>
                            <div class="stat__label">Trees today</div>
                        </div>
                        <div class="stat stat--gold">
                            <div class="stat__glow"></div>
                            <div class="stat__icon"><svg class="icon" aria-hidden="true"><use href="#i-flame"/></svg></div>
                            <div class="stat__value" id="currentStreak">0</div>
                            <div class="stat__label">Day streak</div>
                        </div>
                        <div class="stat stat--mint">
                            <div class="stat__glow"></div>
                            <div class="stat__icon"><svg class="icon" aria-hidden="true"><use href="#i-sprout"/></svg></div>
                            <div class="stat__value" id="weekTrees">0</div>
                            <div class="stat__label">This week</div>
                        </div>
                        <div class="stat stat--amber">
                            <div class="stat__glow"></div>
                            <div class="stat__icon"><svg class="icon" aria-hidden="true"><use href="#i-clock"/></svg></div>
                            <div class="stat__value" id="totalMinutes">0</div>
                            <div class="stat__label">Focus minutes</div>
                        </div>
                    </div>
                </section>

                <section class="card" aria-label="Planted trees gallery">
                    <div class="card__head">
                        <h2 class="card__title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22v-7"/><path d="M12 15c-4 0-7-3-7-7 4 0 7 3 7 7Z"/><path d="M12 12c0-4 3-7 7-7 0 4-3 7-7 7Z"/></svg>
                            My Little Forest
                        </h2>
                        <span class="card__hint" id="forestCount">0 trees</span>
                    </div>
                    <div class="forest-strip">
                        <div class="forest-strip__ground" id="miniForest"></div>
                        <div class="forest-strip__note">Every tree here comes from a focus session you actually finished <svg class="icon icon--inline" aria-hidden="true"><use href="#i-seed"/></svg></div>
                    </div>
                </section>

                <section class="card" aria-label="Last 7 days activity">
                    <div class="card__head">
                        <h2 class="card__title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V10"/><path d="M10 20V4"/><path d="M16 20v-7"/><path d="M22 20v-4"/></svg>
                            Weekly Rhythm
                        </h2>
                        <span class="card__hint">Last 7 days</span>
                    </div>
                    <div class="week-chart">
                        <div class="bars" id="weekBars"></div>
                    </div>
                </section>

                <section class="card history-card" aria-label="Session history">
                    <div class="card__head">
                        <h2 class="card__title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                            Achievements
                        </h2>
                    </div>
                    <div class="tabs" role="tablist">
                        <button type="button" class="tab is-active" data-period="day" role="tab" aria-selected="true">Today</button>
                        <button type="button" class="tab" data-period="week" role="tab" aria-selected="false">Week</button>
                        <button type="button" class="tab" data-period="month" role="tab" aria-selected="false">Month</button>
                        <button type="button" class="tab" data-period="year" role="tab" aria-selected="false">Year</button>
                    </div>
                    <div class="history-list" id="historyList" role="tabpanel">
                        <div class="history-empty"><span class="history-empty__icon"><svg class="icon" aria-hidden="true"><use href="#i-seed"/></svg></span>No trees planted in this period yet</div>
                    </div>
                    <div class="history-summary">
                        <div>Trees: <strong id="periodTrees">0</strong></div>
                        <div>Time: <strong id="periodMinutes">0</strong> min</div>
                    </div>
                </section>
            </aside>
        </div>

        <footer class="footer">
            <span class="footer__quote"><svg class="icon icon--inline" aria-hidden="true"><use href="#i-moon"/></svg> A forest doesn’t grow in a minute… but it starts with one</span>
            <span><kbd>Space</kbd> Start / pause &nbsp;·&nbsp; <kbd>R</kbd> Reset</span>
        </footer>
    </div>

    <!-- Help modal -->
    <div class="modal" id="helpModal" role="dialog" aria-modal="true" aria-labelledby="helpTitle">
        <div class="modal__card">
            <div class="modal__head">
                <h2 id="helpTitle"><svg class="icon icon--inline" aria-hidden="true"><use href="#i-tree"/></svg> How Does Your Forest Grow?</h2>
                <button type="button" class="icon-btn" id="closeHelpBtn" aria-label="Close">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>
            <ol class="modal__list">
                <li><span class="modal__num">1</span><span>Choose a focus duration (or enter a custom time from 1 to 180 minutes), then press “Start focusing”.</span></li>
                <li><span class="modal__num">2</span><span>Every second grows your seed: seed → stem → leaves → a full tree sparkling with golden blossoms.</span></li>
                <li><span class="modal__num">3</span><span>With “Focus guard” enabled, leaving the page before the timer ends wilts the tree and logs an incomplete session.</span></li>
                <li><span class="modal__num">4</span><span>Completed sessions are planted in “My Little Forest” and update your streak and stats automatically.</span></li>
            </ol>
        </div>
    </div>

    <div class="toast-stack" id="toastStack" aria-live="polite"></div>
    <div class="confetti-layer" id="confettiLayer" aria-hidden="true"></div>
</body>
</html>
