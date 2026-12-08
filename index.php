<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" type="image/x-icon" sizes="20x20" href="assets/images/fav.png">
        <title>Uniqbizz</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link rel="stylesheet" type="text/css" href="assets/css/homePageStyle.css">
        <link rel="preload" as="image" href="assets/images/banner.webp">
    </head>
    <body>
        <div class="homeBackshape">
            <img src="assets/images/Shape-2.png" alt="" class="homeBackShapeImg">
            <header class="header" id="header">
                <div class="bar">
                    <a class="logo" href="index.php">
                        <img src="assets/images/uniqbizz.png" alt="Uniqbizz" width="140" height="42" class="uniqbizzLoogIndexPage">
                    </a>
                    <button class="toggle" id="toggle" aria-label="Open menu" aria-expanded="false" aria-controls="nav">
                        <svg class="burger" viewBox="0 0 26 26" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M9 7h14M3 13h20M3 19h14"/></svg>
                        <svg class="x" viewBox="0 0 26 26" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M5 5l16 16M21 5 5 21"/></svg>
                    </button>
                    <ul class="nav" id="nav">
                        <li class="item">
                            <a href="#home" aria-expanded="false">Home</a>
                        </li>
                        <!-- <li class="item">
                            <a href="#" aria-expanded="false">Pages</a>
                        </li> -->
                        <!-- <li class="item">
                            <a href="#" aria-expanded="false">Portfolio</a>
                        </li> -->
                        <li class="item">
                            <a href="#features" aria-expanded="false">Our Solution</a>
                        </li>
                        <li class="item">
                            <a href="#about" aria-expanded="false">About Us</a>
                        </li>
                        <li class="item">
                            <a href="#contact-cta" aria-expanded="false">Contact</a>
                        </li>
                    </ul>
                </div>
            </header>
            <div class="mainSection">
                <!-- Section card 1 Start -->
                <section class="hero" id="home">
                    <div class="hero-dots" aria-hidden="true">
                        <img class="dot dot-1" src="assets/images/hero/Ellipse04-7.png" width="9" height="9" alt="">
                        <img class="dot dot-2" src="assets/images/hero/Rectangle01-7.png" width="29" height="29" alt="">
                        <img class="dot dot-3" src="assets/images/hero/Ellipse06-7.png" width="9" height="9" alt="">
                        <img class="dot dot-4" src="assets/images/hero/Ellipse05-7.png" width="9" height="9" alt="">
                        <img class="dot dot-5" src="assets/images/hero/Ellipse03-7.png" width="23" height="23" alt="">
                        <img class="dot dot-6" src="assets/images/hero/Ellipse02-7.png" width="9" height="9" alt="">
                        <img class="dot dot-7" src="assets/images/hero/Ellipse01-7.png" width="94" height="94" alt="">
                    </div>

                    <div class="hero-inner">
                        <h1 class="hero-title">Empowering Businesses Enabling <span class="blueText">Growth</span></h1>
                        <p class="hero-text">
                            Innovative technology, integrated business systems and strategic support to help entrepreneurs build, manage and scale.
                        </p>
                        <div class="hero-actions">
                            <a class="btn btn-orange" href="#features">
                                Explore Solutions
                            </a>
                            <a class="btn btn-outline" href="#contact-cta">
                                Talk to Our Team
                            </a>
                        </div>

                        <div class="showcase">
                            <div class="stage">
                                <img class="shape-card shape01" src="assets/images/shape01.png" width="182" height="181" alt="" loading="lazy">
                                <!-- Card 1: Total users -->
                                <div class="stage-card stage-card-1 stat-card" style="--accent:#3b6cf4; --tint:#e4ecff">
                                    <span class="sc-icon">
                                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="7.5" r="3"/><path d="M6.8 19v-1.6a4 4 0 0 1 4-4h2.4a4 4 0 0 1 4 4V19z"/><circle cx="5" cy="9.5" r="2"/><path d="M1.5 17.2a2.8 2.8 0 0 1 2.8-2.8h.4A5 5 0 0 0 3.6 17v.4z"/><circle cx="19" cy="9.5" r="2"/><path d="M22.5 17.2a2.8 2.8 0 0 0-2.8-2.8h-.4a5 5 0 0 1 1.1 2.6v.4z"/></svg>
                                    </span>
                                    <strong class="sc-value">14.8k</strong>
                                    <span class="sc-label">Total users</span>
                                    <svg class="sc-chart" viewBox="0 0 200 60" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="gradFirst" x1="0" y1="0" x2="0" y2="1">
                                                <stop offset="0" style="stop-color: var(--accent); stop-opacity: .22"/>
                                                <stop offset="1" style="stop-color: var(--accent); stop-opacity: 0"/>
                                            </linearGradient>
                                        </defs>
                                        <path class="sc-area" fill="url(#gradFirst)" d="M0,34 C10,26 20,22 32,26 C44,30 50,42 66,44 C82,46 88,36 100,34 C112,32 118,12 134,12 C150,12 154,30 168,36 C180,40 190,38 200,44 L200,60 L0,60 Z"/>
                                        <path class="sc-line" pathLength="1" d="M0,34 C10,26 20,22 32,26 C44,30 50,42 66,44 C82,46 88,36 100,34 C112,32 118,12 134,12 C150,12 154,30 168,36 C180,40 190,38 200,44"/>
                                    </svg>
                                </div>
                                <div class="dash-wrap">
                                    <div class="dash">
                                        <div class="dash-screen">

                                            <!-- Sidebar (static) -->
                                            <aside class="dash-side">
                                                <span class="dash-logo">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3c3 2 5 5.5 5 9l-2 3.5H9L7 12c0-3.5 2-7 5-9Z"/><circle cx="12" cy="10" r="1.6"/><path d="M9 15.5 7 19m8-3.5 2 3.5M12 17.5V21"/></svg>
                                                </span>
                                                <nav class="dash-nav" aria-hidden="true">
                                                    <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11.5 12 4l9 7.5M5.5 10v9.5h13V10"/></svg></span>
                                                    <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 16V11a6 6 0 0 1 12 0v5l1.5 2h-15L6 16ZM10 20.5h4"/></svg></span>
                                                    <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/></svg></span>
                                                </nav>
                                            </aside>
                                            <div class="dash-main">

                                                <!-- EDITABLE: top cards. Use class "up" or "down" on the trend. -->
                                                <div class="kpis">
                                                    <div class="kpi">
                                                        <span class="kpi-label">Total Sales</span>
                                                        <div class="kpi-row">
                                                            <strong class="kpi-value">&#8377; 24,80,000/-</strong>
                                                            <span class="kpi-trend up">+14%</span>
                                                        </div>
                                                    </div>
                                                    <div class="kpi">
                                                        <span class="kpi-label">Sales Today</span>
                                                        <div class="kpi-row">
                                                            <strong class="kpi-value">&#8377; 80,000/-</strong>
                                                            <span class="kpi-trend down">-6%</span>
                                                        </div>
                                                    </div>
                                                    <div class="kpi">
                                                        <span class="kpi-label">Commission Earned</span>
                                                        <div class="kpi-row">
                                                            <strong class="kpi-value">9,00,000</strong>
                                                            <span class="kpi-trend up">+0,36%</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- STATIC: chart -->
                                                <div class="chart">
                                                    <div class="chart-head">
                                                        <h3 class="chart-title">New client statistic</h3>
                                                        <span class="chart-range">This week
                                                            <svg viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 3.5 3 3 3-3"/></svg>
                                                        </span>
                                                    </div>
                                                    <svg class="chart-svg" viewBox="0 0 702 242" role="img" aria-label="New client statistic chart">
                                                    <defs>
                                                        <path id="wave" fill="none" pathLength="1" d="M41,156 C91,156 107,168 152,168 C200,168 210,81 258,81 C314,81 326,151 382,151 C422,151 430,96 470,96 C513,96 523,114 566,114 C602,114 609,83 645,83 C657,83 665,91 675,96"/>
                                                    </defs>

                                                    <g stroke="#cfd5ea" stroke-width="1" stroke-dasharray="1.5 3.5">
                                                        <line x1="45" y1="89" x2="675" y2="89"/>
                                                        <line x1="45" y1="110" x2="675" y2="110"/>
                                                        <line x1="45" y1="131" x2="675" y2="131"/>
                                                        <line x1="45" y1="152" x2="675" y2="152"/>
                                                    </g>

                                                    <use href="#wave" class="band-wide"/>
                                                    <use href="#wave" class="band-mid"/>
                                                    <use href="#wave" class="line"/>

                                                    <circle class="ping" cx="258" cy="81" r="13"/>
                                                    <circle class="peak-ring" cx="258" cy="81" r="13"/>
                                                    <circle cx="258" cy="81" r="7" fill="#0a9bff"/>
                                                    <text class="tip" x="258" y="49" text-anchor="middle">+85</text>
                                                    <text class="tip-sub" x="258" y="61" text-anchor="middle">members</text>

                                                    <g fill="#555a6e">
                                                        <circle cx="58" cy="191" r="1.6"/><circle cx="158" cy="191" r="1.6"/><circle cx="258" cy="191" r="1.6"/><circle cx="358" cy="191" r="1.6"/><circle cx="458" cy="191" r="1.6"/><circle cx="558" cy="191" r="1.6"/><circle cx="658" cy="191" r="1.6"/>
                                                    </g>
                                                    <g class="axis" text-anchor="middle">
                                                        <text x="58" y="214">S</text><text x="158" y="214">M</text><text x="258" y="214">T</text><text x="358" y="214">W</text><text x="458" y="214">T</text><text x="558" y="214">F</text><text x="658" y="214">S</text>
                                                    </g>
                                                </svg>
                                                </div>

                                                <!-- EDITABLE: bottom tiles. Change the colour, icon, text and link. -->
                                                <div class="tiles">
                                                    <a class="tile" style="--c:#0a4fa5">
                                                        <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 22 24 6l18 16"/><path d="M10 20v22h28V20"/><circle cx="24" cy="26" r="3.5"/><path d="M18 40v-6a6 6 0 0 1 12 0v6"/></svg>
                                                        <span>User Panel</span>
                                                    </a>
                                                    <a class="tile" style="--c:#d985fb">
                                                        <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 24c5-9 12-13 20-13s15 4 20 13c-5 9-12 13-20 13S9 33 4 24Z"/><circle cx="24" cy="24" r="7"/><circle cx="24" cy="24" r="3"/></svg>
                                                        <span>Web Visits</span>
                                                    </a>
                                                    <a class="tile" style="--c:#524bd0">
                                                        <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 36h-1a8 8 0 0 1-1-15.9A12 12 0 0 1 35 18a9 9 0 0 1-1 18h-2"/><path d="M24 41V24m-6 5 6-6 6 6"/></svg>
                                                        <span>Cloud Storage</span>
                                                    </a>
                                                    <a class="tile" style="--c:#9b78fb">
                                                        <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M24 8v32m-11-11 11 11 11-11"/></svg>
                                                        <span>Updates</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 2: Average reach -->
                                <div class="stage-card stage-card-2 stat-card" style="--accent:#f2b400; --tint:#fff3c9">
                                    <span class="sc-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="13" r="7.5"/><circle cx="11" cy="13" r="3.8"/><path d="M11 13 20 4m0 0h-3.2M20 4v3.2"/></svg>
                                    </span>
                                    <strong class="sc-value">32.6k</strong>
                                    <span class="sc-label">Average reach per post</span>
                                    <svg class="sc-chart" viewBox="0 0 200 60" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="gradSecond" x1="0" y1="0" x2="0" y2="1">
                                                <stop offset="0" style="stop-color: var(--accent); stop-opacity: .22"/>
                                                <stop offset="1" style="stop-color: var(--accent); stop-opacity: 0"/>
                                            </linearGradient>
                                        </defs>
                                        <path class="sc-area" fill="url(#gradSecond)" d="M0,34 C8,30 14,38 24,42 C34,46 40,44 52,36 C64,28 72,12 86,12 C100,12 106,32 116,34 C126,36 130,26 142,26 C154,26 158,38 170,40 C182,42 190,44 200,50 L200,60 L0,60 Z"/>
                                        <path class="sc-line" pathLength="1" d="M0,34 C8,30 14,38 24,42 C34,46 40,44 52,36 C64,28 72,12 86,12 C100,12 106,32 116,34 C126,36 130,26 142,26 C154,26 158,38 170,40 C182,42 190,44 200,50"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Section card 1 End -->
            </div>
        </div>
        <section class="features" id="features">
            <div class="features-inner">
                <span class="features-label">Our Solutions</span>
                <h2 class="features-title">Everything Your Business Needs to Grow</h2>

                <div class="features-grid">

                    <article class="fc-card reveal" style="--a:#ffa21f; --b:#ff4b3a; --d:0s">
                        <span class="fc-icon">
                            <img src="assets/images/features/code.png" alt="">
                        </span>
                        <h3 class="fc-title">IT <br> Solutions</h3>
                        <span class="fc-line"></span>
                        <p class="fc-text">Custom software, system integration and technology support for your business.</p>
                    </article>

                    <article class="fc-card reveal" style="--a:#e75bff; --b:#8f2fe6; --d:.15s">
                        <span class="fc-icon">
                            <img src="assets/images/features/travel-agency.png" alt="">
                        </span>
                        <h3 class="fc-title">Travel <br> Technology</h3>
                        <span class="fc-line"></span>
                        <p class="fc-text">End-to-end technology solutions for travel  businesses and tour operators.</p>
                    </article>

                    <article class="fc-card reveal" style="--a:#8ddc3a; --b:#38b94a; --d:.3s">
                        <span class="fc-icon">
                            <img src="assets/images/features/briefcase.png" alt="">
                        </span>
                        <h3 class="fc-title">Business Management</h3>
                        <span class="fc-line"></span>
                        <p class="fc-text">CRM, sales, operations and performance management in one place.</p>
                    </article>

                    <article class="fc-card reveal" style="--a:#35b6ff; --b:#1b6fd6; --d:.45s">
                        <span class="fc-icon">
                            <img src="assets/images/features/promotion.png" alt="">
                        </span>
                        <h3 class="fc-title">Digital Business Enablement</h3>
                        <span class="fc-line"></span>
                        <p class="fc-text">Tools, automation and digital ecosystems to launch and scale new business models.</p>
                    </article>

                </div>
            </div>
        </section>

        <section class="about" id="about">
            <div class="about-inner">

                <!-- Left: text -->
                <div class="about-text reveal">
                    <span class="about-label">About Us</span>
                    <h2 class="about-title">A Technology Partner for <span class="blueText">Business Growth</span></h2>
                    <p class="about-lead">
                        We build innovative technology solutions, industry-focused systems and growth platforms that empower businesses in travel, tourism and beyond.
                    </p>

                    <div class="about-points">
                        <div class="ab-point">
                            <span class="ab-icon">
                                <svg viewBox="0 0 37 36" aria-hidden="true">
                                    <defs>
                                        <linearGradient id="gradBars" gradientUnits="userSpaceOnUse" x1="0" y1="32.981" x2="37" y2="3.019">
                                            <stop offset="0" stop-color="#ff3834"/>
                                            <stop offset="1" stop-color="#ff9732"/>
                                        </linearGradient>
                                    </defs>
                                    <path fill="url(#gradBars)" d="M0 14.69L0 36L7.69 36L7.69 14.69L0 14.69ZM6.21 34.54L1.48 34.54L1.48 16.15L6.21 16.15L6.21 34.54ZM9.77 22.2L9.77 36L17.46 36L17.46 22.2L9.77 22.2ZM15.98 34.54L11.25 34.54L11.25 23.66L15.98 23.66L15.98 34.54ZM19.54 9.25L19.54 36L27.23 36L27.23 9.25L19.54 9.25ZM25.75 34.54L21.02 34.54L21.02 10.71L25.75 10.71L25.75 34.54ZM29.31 0L29.31 36L37 36L37 0L29.31 0ZM35.52 34.54L30.79 34.54L30.79 1.46L35.52 1.46L35.52 34.54Z"/>
                                </svg>
                            </span>
                            <div>
                                <h3>Our Vision</h3>
                                <p>To be a trusted technology partner for businesses across the globe.</p>
                            </div>
                        </div>

                        <div class="ab-point">
                            <span class="ab-icon">
                                <svg viewBox="0 0 98 110" aria-hidden="true">
                                    <defs>
                                        <linearGradient id="gradCoin" x1="36.754" y1="9.02148" x2="36.754" y2="106.5" gradientUnits="userSpaceOnUse">
                                            <stop offset="0.0377767" stop-color="#52B9FB"/>
                                            <stop offset="0.775712" stop-color="#2472E1"/>
                                        </linearGradient>
                                    </defs>
                                    <path fill="url(#gradCoin)" fill-rule="evenodd" clip-rule="evenodd" d="M52.0906 1.80432V18.9453C52.0906 19.9418 51.2827 20.7497 50.2863 20.7497C49.2898 20.7497 48.4819 19.9418 48.4819 18.9453V1.80432C48.4819 0.80789 49.2898 0 50.2863 0C51.2827 0 52.0906 0.80789 52.0906 1.80432ZM65.6228 10.8258V18.9452C65.6228 19.9417 64.8149 20.7495 63.8185 20.7495C62.822 20.7495 62.0142 19.9417 62.0142 18.9452V10.8258C62.0142 9.82937 62.822 9.02148 63.8185 9.02148C64.8149 9.02148 65.6228 9.82937 65.6228 10.8258ZM38.5583 18.9452V10.8258C38.5583 9.82937 37.7505 9.02148 36.754 9.02148C35.7576 9.02148 34.9497 9.82937 34.9497 10.8258V18.9452C34.9497 19.9417 35.7576 20.7495 36.754 20.7495C37.7505 20.7495 38.5583 19.9417 38.5583 18.9452ZM50.2862 76.3473C35.8358 76.3473 24.1218 64.6333 24.1218 50.1829C24.1386 35.7396 35.8428 24.0344 50.2862 24.0186C64.7366 24.0186 76.4505 35.7325 76.4505 50.1829C76.4505 64.6333 64.7366 76.3473 50.2862 76.3473ZM72.8419 50.1829C72.8419 37.7254 62.7437 27.6272 50.2862 27.6272C37.8348 27.6413 27.7446 37.7315 27.7305 50.1829C27.7305 62.6405 37.8286 72.7386 50.2862 72.7386C62.7437 72.7386 72.8419 62.6405 72.8419 50.1829ZM85.3453 80.7953L71.2112 87.4734C69.2597 83.8436 65.5163 81.5336 61.3967 81.4173L48.3488 81.0588C46.2829 80.9997 44.2556 80.4764 42.4187 79.5276L41.091 78.8395C34.2931 75.296 26.1904 75.3049 19.3996 78.8624L19.4824 75.8546C19.5097 74.8582 18.7247 74.0283 17.7283 74.001L3.42062 73.6071C2.42419 73.5798 1.59516 74.3648 1.56785 75.3612L0.703572 106.759C0.676261 107.755 1.46124 108.585 2.45767 108.612L16.7653 109.006H16.8147C17.7926 109.006 18.5926 108.228 18.619 107.251L18.6604 105.749L22.3774 103.759C23.8364 102.974 25.542 102.787 27.1358 103.238L49.332 109.468C49.3708 109.479 49.4096 109.488 49.4492 109.497C51.0535 109.833 52.6887 110.001 54.3274 110C57.7986 110.002 61.2293 109.254 64.3842 107.805C64.4617 107.77 64.5366 107.729 64.6079 107.682L96.7905 86.8655C97.5922 86.3466 97.8513 85.2938 97.3817 84.4621C94.9924 80.2227 89.6931 78.6078 85.3453 80.7953ZM4.36066 105.055L5.12538 77.2642L15.8253 77.5585L15.0606 105.35L4.36066 105.055ZM62.7587 104.583C58.8391 106.352 54.4613 106.84 50.2483 105.979L28.1119 99.7653C25.6204 99.0614 22.9536 99.353 20.6744 100.579L18.7749 101.596L19.2833 83.1186C25.3024 79.1152 33.0218 78.7038 39.4321 82.0437L40.7598 82.7318C43.0804 83.93 45.6397 84.5907 48.2502 84.6665L61.2989 85.0251C64.9639 85.1308 68.0765 87.7404 68.8201 91.3314L49.384 90.7948C48.3876 90.7675 47.5586 91.5534 47.5304 92.549C47.5031 93.5454 48.2889 94.3753 49.2845 94.4026L70.7336 94.9929H70.7839C71.7609 94.992 72.56 94.2141 72.5864 93.2379C72.6084 92.4538 72.5503 91.6688 72.412 90.897L86.9091 84.0472C86.9232 84.041 86.9373 84.0339 86.9514 84.0269C89.0076 82.9864 91.4939 83.3344 93.1854 84.9L62.7587 104.583ZM49.8176 60.012C50.0238 59.9812 50.2326 59.9891 50.4361 60.0332C52.6668 59.9521 54.4218 58.0985 54.3804 55.8669C54.3399 53.6352 52.5188 51.8477 50.2864 51.8477C46.4266 51.8485 43.1625 48.9932 42.6497 45.1678C42.137 41.3424 44.5333 37.7276 48.2565 36.711V34.9586C48.2565 33.9622 49.0644 33.1543 50.0608 33.1543C51.0572 33.1543 51.8651 33.9622 51.8651 34.9586V36.6008C55.4324 37.3532 57.9864 40.4976 57.9917 44.1432C57.9917 45.1396 57.1838 45.9475 56.1874 45.9475C55.191 45.9475 54.3831 45.1396 54.3831 44.1432C54.3831 41.8807 52.5488 40.0465 50.2864 40.0465C48.0239 40.0465 46.1896 41.8807 46.1896 44.1432C46.1896 46.4056 48.0239 48.2399 50.2864 48.2399C54.2342 48.2408 57.5424 51.2248 57.9494 55.1515C58.3556 59.0782 55.7293 62.6771 51.8651 63.4859V65.1809C51.8651 66.1774 51.0572 66.9853 50.0608 66.9853C49.0644 66.9853 48.2565 66.1774 48.2565 65.1809V63.3766C44.9086 62.4577 42.5863 59.4165 42.581 55.9444C42.581 54.948 43.3889 54.1401 44.3853 54.1401C45.3817 54.1401 46.1896 54.948 46.1896 55.9444C46.1932 58.0236 47.7517 59.7715 49.8176 60.012Z"/>
                                </svg>
                            </span>
                            <div>
                                <h3>Our Mission</h3>
                                <p>To deliver practical, innovative and scalable solutions that drive business growth.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: image collage -->
                <div class="ab-visual reveal" style="--d:.2s">
                    <img class="ab-dot ab-dot-1" src="assets/images/about/dot-02-7.png" width="10" height="10" alt="">
                    <img class="ab-dot ab-dot-2" src="assets/images/about/dot-01-7.png" width="8" height="8" alt="">
                    <img class="ab-dot ab-dot-3" src="assets/images/about/dot-03-7.png" width="10" height="10" alt="">

                    <img class="ab-blob" src="assets/images/about/pale_blob.webp" width="508" height="500" alt="" loading="lazy">
                    <img class="ab-img ab-phone" src="assets/images/about/wallet_phone.webp" width="270" height="506" alt="Wallet app preview" loading="lazy">
                    <img class="ab-img ab-woman" src="assets/images/about/woman.webp" width="218" height="387" alt="" loading="lazy">
                </div>
            </div>
        </section>

        <section class="cta" id="get-started">
            <div class="cta-box reveal">
                <h2 class="cta-title">Transform Your Travel Business <br>with the Right Technology</h2>
                <a class="btn btn-orange1" href="https://ca.uniqbizz.com/" target="_blank" rel="noopener noreferrer"> Explore Our Solutions </a>
            </div>
        </section>

        <section class="dev" id="development">
            <!-- Checkmark icon, defined once and reused below -->
            <svg class="sprite" width="0" height="0" aria-hidden="true" focusable="false">
                <defs>
                    <linearGradient id="gradCheck" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#ff3834"/>
                        <stop offset="100%" stop-color="#ff7133"/>
                    </linearGradient>
                    <symbol id="icon-check" viewBox="0 0 191 156">
                        <path d="M14 70.5L66.5 129L178 13.5" fill="none" stroke="url(#gradCheck)" stroke-width="36"/>
                    </symbol>
                </defs>
            </svg>

            <div class="dev-inner">
                <!-- Left: image collage -->
                <div class="dev-visual reveal">
                    <img class="dv-orbit" src="assets/images/dev/dashed_orbit.webp" width="568" height="554" alt="" loading="lazy">
                    <img class="dv-img dv-board" src="assets/images/dev/dashboard.webp" width="508" height="414" alt="Dashboard with performance statistics" loading="lazy">
                    <img class="dv-img dv-gears" src="assets/images/dev/gears_man.png" width="398" height="217" alt="" loading="lazy">
                </div>

                <!-- Right: text -->
                <div class="dev-text reveal" style="--d:.2s">
                    <span class="about-label">Why Choose Us</span>
                    <h2 class="about-title">Just What Your <br> Business Needs</h2>
                    <p class="about-lead">
                        From travel agencies to tour operators, we provide technology solutions that simplify operations, increase efficiency and help you grow faster.
                    </p>

                    <ul class="dev-list">
                        <li><svg class="chk" aria-hidden="true"><use href="#icon-check"/></svg>Flexible & Scalable</li>
                        <li><svg class="chk" aria-hidden="true"><use href="#icon-check"/></svg>Secure & Reliable</li>
                        <li><svg class="chk" aria-hidden="true"><use href="#icon-check"/></svg>Expert Support</li>
                        <li><svg class="chk" aria-hidden="true"><use href="#icon-check"/></svg>Future-Ready Technology</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="why" id="why-us">
            <div class="why-inner">
                <div class="why-grid">
                    <article class="wc-card reveal" style="--a:#1dd67b; --b:#1ce783; --d:.1s">
                        <span class="wc-icon" aria-hidden="true"></span>
                        <h3 class="wc-title">Travel CRM</h3>
                        <p class="wc-text">Manage leads, customers and bookings in one place.</p>
                    </article>
                    
                    <article class="wc-card reveal" style="--a:#00bcef; --b:#14cafb; --d:.25s">
                        <span class="wc-icon" aria-hidden="true"></span>
                        <h3 class="wc-title">Booking Engine</h3>
                        <p class="wc-text">Create, customize and manage holiday packages.</p>
                    </article>
                    
                    <article class="wc-card reveal" style="--a:#ff3834; --b:#ff7133; --d:.4s">
                        <span class="wc-icon" aria-hidden="true"></span>
                        <h3 class="wc-title">Team Management</h3>
                        <p class="wc-text">Build, track and grow your sales team effortlessly.</p>
                    </article>
                    
                    <article class="wc-card reveal" style="--a:#5020d9; --b:#6531fa; --d:.55s">
                        <span class="wc-icon" aria-hidden="true"></span>
                        <h3 class="wc-title">Business Reports</h3>
                        <p class="wc-text">Get real-time insights into sales, performance and revenue.</p>
                    </article>
                </div>
                <div class="why-head reveal">
                    <span class="about-label">The Uniqbizz Advantage</span>
                    <h2 class="about-title">Everything You Need to Run & Grow Your Business</h2>
                    <p class="about-lead">
                        A unified platform with the right tools, automation and support to manage your operations efficiently and scale faster.
                    </p>
                </div>
            </div>
        </section>

        <section class="pd" id="connectivity">
            <div class="pd-inner">
                <!-- Left: numbered list (numbers are generated by CSS, so adding an item renumbers automatically) -->
                <div class="pd-text">
                    <ol class="pd-list">
                        <li class="pd-item reveal" style="--d:.1s">
                            <div>
                                <h3 class="pd-title">End-to-End Business Operations</h3>
                                <p>Manage customers, bookings, products, teams, payments and more in one integrated platform.</p>
                            </div>
                        </li>
                        <li class="pd-item alt reveal" style="--d:.25s">
                            <div>
                                <h3 class="pd-title">Real-Time Business Insights</h3>
                                <p>Track sales, revenue, performance and growth with powerful reports and dashboards.</p>
                            </div>
                        </li>
                        <li class="pd-item reveal" style="--d:.4s">
                            <div>
                                <h3 class="pd-title">Scale with a Proven Model</h3>
                                <p>Expand Your network and business through a structured and commission-based model.</p>
                            </div>
                        </li>
                    </ol>
                </div>

                <!-- Right: image collage -->
                <div class="pd-visual reveal" style="--d:.2s">
                    <span class="pd-dot pd-dot-1" aria-hidden="true"></span>
                    <span class="pd-dot pd-dot-2" aria-hidden="true"></span>
                    <span class="pd-dot pd-dot-3" aria-hidden="true"></span>

                    <img class="pd-img pd-phone" src="assets/images/connect/third-phone.webp" width="250" height="506" alt="Bitcoin wallet app preview" loading="lazy">
                    <img class="pd-img pd-people" src="assets/images/connect/image-09-7.png" width="534" height="389" alt="" loading="lazy">
                </div>

            </div>
        </section>

        <!-- <section class="pricing" id="pricing">
            <div class="pricing-inner">

                <div class="why-head reveal">
                    <span class="about-label">Our Pricing Plan</span>
                    <h2 class="about-title">Great Price Plan For You!</h2>
                    <p class="about-lead">
                        Passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words.
                    </p>
                </div>

                <div class="pc-grid">

                    //Basic
                    <article class="pc-card reveal" style="--d:.1s">
                        <h3 class="pc-name">Basic Plan</h3>
                        <img class="pc-icon" src="assets/images/pricing/pricing-image01-7.png" width="140" height="138" alt="" loading="lazy">
                        <p class="pc-price"><sup>$</sup>39<sub>/ Per Month</sub></p>
                        <ul class="pc-list">
                            <li><strong>Mobile</strong> Application</li>
                            <li><strong>Android</strong> App Design</li>
                            <li><strong>Mobile App</strong> Development</li>
                            <li>Software Development</li>
                        </ul>
                        <a class="pc-btn" href="#">Purchase Basic</a>
                    </article>

                    //Professional (most popular)
                    <article class="pc-card pc-featured reveal" style="--d:.25s">
                        <span class="pc-ribbon" aria-hidden="true"><span>Most Popular</span></span>
                        <h3 class="pc-name">Professional Plan</h3>
                        <img class="pc-icon" src="assets/images/pricing/pricing-image02-7.png" width="140" height="138" alt="" loading="lazy">
                        <p class="pc-price"><sup>$</sup>59<sub>/ Per Month</sub></p>
                        <ul class="pc-list">
                            <li>Android App Design</li>
                            <li>Mobile App Development</li>
                            <li>Software Development</li>
                            <li>Data Security</li>
                        </ul>
                        <a class="pc-btn" href="#">Purchase Professional</a>
                    </article>

                    //Advance
                    <article class="pc-card reveal" style="--d:.4s">
                        <h3 class="pc-name">Advance Plan</h3>
                        <img class="pc-icon" src="assets/images/pricing/pricing-image03-7.png" width="140" height="139" alt="" loading="lazy">
                        <p class="pc-price"><sup>$</sup>79<sub>/ Per Month</sub></p>
                        <ul class="pc-list">
                            <li><strong>Mobile</strong> Application</li>
                            <li><strong>Android</strong> App Design</li>
                            <li><strong>Mobile App</strong> Development</li>
                            <li>Software Development</li>
                        </ul>
                        <a class="pc-btn" href="#">Purchase Advance</a>
                    </article>

                </div>
            </div>
        </section> -->

        <section class="cw" id="contact-cta">

            <!-- World map background (path is relative to your HTML file, like your other images) -->
            <img class="cw-map" src="assets/images/world-map.webp" width="1054" height="517" alt="" aria-hidden="true">

            <!-- Floating shapes (drawn in CSS and SVG, no image files needed) -->
            <div class="cw-shapes" aria-hidden="true">
                <span class="cw-shape cw-square"></span>
                <span class="cw-shape cw-ring"></span>
                <span class="cw-shape cw-dot cw-dot-y"></span>
                <svg class="cw-shape cw-tri" viewBox="0 0 28 28"><path d="M4 22 14 5l10 17Z"/></svg>
                <span class="cw-shape cw-dot cw-dot-p"></span>
            </div>

            <div class="cw-inner reveal">
                <h2 class="cw-title">Let’s Get To Work</h2>
                <span class="cw-line"></span>
                <p class="cw-text">Contact Us for information or a personalized demo!</p>
                <div><a class="cw-phone" href="tel:+91 8080785714">+91 8080785714</a></div>
                <a class="cw-btn" href="tel:+91 8080785714">Contact Us</a>
            </div>

        </section>

        <footer class="ft" id="footer">
            <div class="ft-inner">
                <!-- Column 1: logo, address, social -->
                <div class="ft-col">
                    <a class="ft-logo" href="index.php">
                        <img src="assets/images/uniqbizz.png" alt="Uniqbizz">
                    </a>
                    <p class="ft-address text-dark">Address: 304 - 306, 3rd Floor, Dempo Tower, Oppt. Shram Shakti Bhavan, Patto Panaji, Goa 403001</p>
                </div>
                <p class="ft-bottom">© 2026 Uniqbizz. All Rights Reserved.</p>
            </div>
        </footer>

        <script>
            (function () {
                var header = document.getElementById('header');
                var toggle = document.getElementById('toggle');
                var links = document.querySelectorAll('.nav a');
                var mq = window.matchMedia('(min-width:992px)');

                function setMenu(open) {
                    header.classList.toggle('open', open);
                    toggle.setAttribute('aria-expanded', open);
                    toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
                }

                toggle.addEventListener('click', function () {
                    setMenu(!header.classList.contains('open'));
                });

                links.forEach(function (link) {
                    link.addEventListener('click', function () {
                        setMenu(false);
                    });
                });

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') setMenu(false);
                });

                mq.addEventListener('change', function () {
                    setMenu(false);
                });
                // Sticky header: add .is-scrolled once the page has moved
                function onScroll() {
                    header.classList.toggle('is-scrolled', window.scrollY > 20);
                }
                onScroll();
                window.addEventListener('scroll', onScroll, { passive: true });
            })();
        </script>
        <script>
            (function () {
                if (!('IntersectionObserver' in window)) return;
                document.documentElement.classList.add('js');

                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('in');
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.2 });

                document.querySelectorAll('.reveal').forEach(function (el) {
                    io.observe(el);
                });
            })();
        </script>
    </body>
</html>