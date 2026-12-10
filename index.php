<?php
$activePage = 'home';
$pageTitle = 'VIVEK TECH | Website Development, Software & AI Solutions';
$pageDesc = 'VIVEK TECH builds modern websites, custom software, mobile apps, AI automation, and digital marketing solutions to help businesses grow.';

require_once __DIR__ . '/includes/header.php';
?>

  <!-- ==========================================
       SECTION 1: FULL-SCREEN INTERACTIVE 3D HERO (WITH ADVERT WAVE SHADER)
  =========================================== -->
  <section id="hero" class="advert-wave-hero relative pt-20 pb-12 sm:pt-24 sm:pb-16 lg:pt-28 lg:pb-20 lg:min-h-[calc(100vh-4.5rem)] lg:flex lg:items-center overflow-hidden bg-navy-950 bg-grid-dark">
    <!-- Ambient Lighting Glows Behind 3D Visual -->
    <div class="absolute top-1/3 left-1/4 -translate-x-1/2 -translate-y-1/2 w-[350px] sm:w-[500px] h-[350px] sm:h-[500px] bg-electric-500/18 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute top-1/2 right-10 sm:right-1/4 translate-x-1/4 -translate-y-1/2 w-[320px] sm:w-[480px] h-[320px] sm:h-[480px] bg-gradient-to-tr from-electric-600/20 via-cyan-500/15 to-yukt-orange/20 rounded-full blur-[130px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 w-full relative z-10 pt-2 pb-6 sm:py-6 lg:py-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 sm:gap-10 lg:gap-8 xl:gap-12 items-center">
        
        <!-- Left Column: High-Impact Copy & Actions (7 Cols on large screens, instant LCP at 0ms) -->
        <div class="lg:col-span-7 space-y-5 sm:space-y-6 text-left z-20">
          <!-- Compact Eyebrow Badge -->
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/[0.04] border border-white/10 backdrop-blur-md max-w-full">
            <span class="relative flex h-2 w-2 shrink-0">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yukt-orange opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2 w-2 bg-yukt-orange"></span>
            </span>
            <span class="font-mono text-[11px] sm:text-xs uppercase tracking-wider text-slate-300 truncate">
              Next-Gen Digital Engineering
            </span>
            <span class="hidden sm:inline-block w-1 h-1 rounded-full bg-slate-500"></span>
            <span class="hidden sm:inline-block font-mono text-[11px] text-electric-400 font-medium">
              VIVEK TECH
            </span>
          </div>

          <!-- Main Headline with Responsive Fluid Clamp -->
          <h1 class="font-display font-bold tracking-tight text-white leading-[1.08] text-[clamp(2.15rem,6.8vw,3.75rem)] sm:text-[clamp(2.5rem,5.5vw,3.75rem)] lg:text-5xl xl:text-6xl max-w-2xl">
            Technology That Moves Your <span class="bg-gradient-to-r from-electric-400 via-cyan-400 to-electric-500 bg-clip-text text-transparent">Business Forward</span><span class="text-yukt-orange">.</span>
          </h1>

          <!-- Supporting Description -->
          <p class="text-sm sm:text-base lg:text-lg text-slate-300/95 max-w-xl leading-relaxed font-normal">
            We engineer <strong class="text-white font-semibold">high-performance websites</strong>, <strong class="text-white font-semibold">custom software</strong>, and <strong class="text-white font-semibold">AI automation</strong> that accelerate business growth.
          </p>

   

          <!-- Primary & Secondary CTA Buttons (Clean 2-Col Grid on Mobile) -->
          <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 sm:gap-3.5 pt-0.5">
            <a 
              href="#services"
              class="inline-flex items-center justify-center gap-1.5 sm:gap-2 px-3.5 sm:px-6 py-3 sm:py-3.5 rounded-xl font-display font-semibold text-xs sm:text-sm text-white bg-gradient-to-r from-electric-600 via-electric-500 to-blue-700 hover:from-electric-500 hover:to-blue-600 shadow-xl shadow-electric-600/30 border border-electric-400/40 transition-all duration-200 hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-electric-400 group whitespace-nowrap"
            >
              <span>Explore Services</span>
              <?php echo getIconSvg('arrow-right', 'w-3.5 h-3.5 sm:w-4 sm:h-4 group-hover:translate-x-0.5 transition-transform'); ?>
            </a>

            <a 
              href="<?php echo getWhatsAppUrl('Hi VIVEK TECH, I want to discuss a project.'); ?>"
              target="_blank"
              rel="noopener noreferrer"
              class="inline-flex items-center justify-center gap-1.5 sm:gap-2 px-3.5 sm:px-6 py-3 sm:py-3.5 rounded-xl font-display font-semibold text-xs sm:text-sm text-white bg-gradient-to-r from-yukt-orange to-amber-600 hover:from-yukt-orangeLight hover:to-yukt-orange shadow-xl shadow-yukt-orange/25 border border-amber-400/40 transition-all duration-200 hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-yukt-orange group whitespace-nowrap"
            >
              <?php echo getIconSvg('whatsapp', 'w-4 h-4 text-white shrink-0'); ?>
              <span class="sm:hidden">WhatsApp Us</span>
              <span class="hidden sm:inline">Start Project — WhatsApp</span>
              <?php echo getIconSvg('arrow-up-right', 'w-3.5 h-3.5 sm:w-4 sm:h-4 hidden sm:inline group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform'); ?>
            </a>
          </div>

          <!-- Quick Offer & Brochure Action Strip (Symmetric 2-Col on Mobile) -->
          <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 sm:gap-3">
            <button
              type="button"
              class="open-offer-modal-btn inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-amber-500/15 hover:bg-amber-500/25 border border-amber-400/35 text-amber-300 text-[11px] sm:text-xs font-semibold transition-all whitespace-nowrap"
            >
              <?php echo getIconSvg('sparkles', 'w-3.5 h-3.5 text-yukt-orange shrink-0'); ?>
              <span>₹4,999 Launch Offer</span>
            </button>
            <a
              href="<?php echo htmlspecialchars(BROCHURE_PDF_URL); ?>"
              download="VIVEK_TECH_Company_Brochure.pdf"
              data-track-brochure="hero_pdf"
              class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-white/[0.06] hover:bg-white/15 border border-white/15 text-slate-200 hover:text-white text-[11px] sm:text-xs font-semibold transition-all whitespace-nowrap"
            >
              <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
              <span>Brochure (PDF)</span>
            </a>
            <a
              href="<?php echo htmlspecialchars(BROCHURE_VIEW_URL); ?>"
              target="_blank"
              rel="noopener noreferrer"
              data-track-brochure="hero_view"
              class="hidden sm:inline-flex items-center gap-1.5 text-xs font-mono text-electric-400 hover:text-electric-300 transition-colors"
            >
              <span>View 8-Page Brochure &rarr;</span>
            </a>
          </div>

          <!-- Interactive Capability Tags (Symmetric 2x2 Grid on Mobile) -->
          <div class="pt-3 border-t border-white/10 grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2 text-xs">
            <span class="font-mono uppercase tracking-wider text-[11px] text-slate-400 mr-1 hidden sm:inline">Capabilities:</span>
            <span class="px-2.5 py-1.5 sm:py-1 rounded-lg bg-white/[0.04] border border-white/[0.08] text-slate-300 font-mono text-[11px] flex items-center gap-1.5 hover:bg-white/[0.08] transition-colors">
              <?php echo getIconSvg('globe', 'w-3.5 h-3.5 text-electric-400 shrink-0'); ?> <span>Web &amp; SaaS</span>
            </span>
            <span class="px-2.5 py-1.5 sm:py-1 rounded-lg bg-white/[0.04] border border-white/[0.08] text-slate-300 font-mono text-[11px] flex items-center gap-1.5 hover:bg-white/[0.08] transition-colors">
              <?php echo getIconSvg('cpu', 'w-3.5 h-3.5 text-yukt-orange shrink-0'); ?> <span>AI Automation</span>
            </span>
            <span class="px-2.5 py-1.5 sm:py-1 rounded-lg bg-white/[0.04] border border-white/[0.08] text-slate-300 font-mono text-[11px] flex items-center gap-1.5 hover:bg-white/[0.08] transition-colors">
              <?php echo getIconSvg('code-2', 'w-3.5 h-3.5 text-emerald-400 shrink-0'); ?> <span>Custom Apps</span>
            </span>
            <span class="px-2.5 py-1.5 sm:py-1 rounded-lg bg-white/[0.04] border border-white/[0.08] text-slate-300 font-mono text-[11px] flex items-center gap-1.5 hover:bg-white/[0.08] transition-colors">
              <?php echo getIconSvg('trending-up', 'w-3.5 h-3.5 text-cyan-400 shrink-0'); ?> <span>Google Ads</span>
            </span>
          </div>
        </div>

        <!-- Right Column: Live IT Cyber-Code & Terminal Animation (5 Cols) -->
        <div class="lg:col-span-5 relative w-full flex items-center justify-center">
          <div id="hero-code-stage" class="relative w-full rounded-3xl overflow-hidden border border-electric-400/25 bg-navy-900/90 shadow-2xl shadow-electric-600/20">
            <!-- Lightweight Matrix / Binary Code Rain Canvas Backdrop -->
            <canvas id="hero-matrix-canvas" class="absolute inset-0 w-full h-full opacity-35 pointer-events-none"></canvas>
            <div class="absolute inset-0 bg-gradient-to-b from-navy-950/60 via-navy-900/80 to-navy-950/95 pointer-events-none"></div>

            <!-- Interactive Engineering IDE + Cyber Terminal -->
            <div class="relative z-10 p-3.5 sm:p-5 flex flex-col gap-3">
              <!-- Window Header Chrome -->
              <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-white/10">
                <div class="flex items-center gap-2 min-w-0">
                  <div class="flex items-center gap-1.5 shrink-0">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                  </div>
                  <span class="font-mono text-[10px] sm:text-[11px] text-slate-300 truncate ml-1">vivektech-core // <span id="hero-code-filename" class="text-cyan-400">deploy.ts</span></span>
                </div>
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 font-mono text-[9px] sm:text-[10px] font-semibold shrink-0">
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                  <span>SYSTEM LIVE</span>
                </span>
              </div>

              <!-- Interactive File / Stack Tabs -->
              <div class="flex items-center gap-1.5 font-mono text-[10px] sm:text-[11px]">
                <button type="button" data-code-tab="web" class="hero-code-tab px-2.5 py-1 rounded-lg bg-electric-500 text-white font-semibold transition-all">
                  Web &amp; API
                </button>
                <button type="button" data-code-tab="ai" class="hero-code-tab px-2.5 py-1 rounded-lg bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white transition-all">
                  AI &amp; Bots
                </button>
                <button type="button" data-code-tab="sec" class="hero-code-tab px-2.5 py-1 rounded-lg bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white transition-all">
                  Cyber &amp; Cloud
                </button>
              </div>

              <!-- Animated Live Code Editor Window -->
              <div class="rounded-2xl bg-navy-950/95 border border-white/10 p-3 sm:p-4 font-mono text-[11px] sm:text-xs leading-relaxed min-h-[168px] sm:min-h-[190px] overflow-hidden shadow-inner">
                <div id="hero-code-lines" class="space-y-1 text-slate-200"></div>
                <div class="inline-flex items-center gap-1 mt-1 text-emerald-400">
                  <span id="hero-typing-line"></span><span class="inline-block w-2 h-3.5 bg-emerald-400 animate-pulse"></span>
                </div>
              </div>

              <!-- Live Cyber / DevOps Terminal Output -->
              <div class="rounded-2xl bg-black/70 border border-emerald-500/25 p-3 font-mono text-[10px] sm:text-[11px] space-y-1.5">
                <div class="flex items-center justify-between text-slate-400 border-b border-white/10 pb-1">
                  <span class="text-emerald-400 font-semibold">root@vivektech:~$ ./ship-prod.sh</span>
                  <span class="text-[9px] text-cyan-400">LATENCY &lt;40ms</span>
                </div>
                <div id="hero-terminal-logs" class="space-y-1 text-slate-300 min-h-[58px]"></div>
              </div>

              <!-- Bottom Status Bar -->
              <div class="flex items-center justify-between text-[10px] font-mono text-slate-400 pt-0.5">
                <span class="flex items-center gap-1.5">
                  <span class="w-1.5 h-1.5 rounded-full bg-electric-400"></span>
                  <span>100% IP &bull; Strict NDA</span>
                </span>
                <span class="text-yukt-orange font-semibold">42+ Live Builds</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Seamless Section Transition Bridge into Slate-50 -->
    <div class="absolute bottom-0 left-0 right-0 h-8 sm:h-12 overflow-hidden pointer-events-none z-20">
      <svg class="w-full h-full text-slate-50" viewBox="0 0 1440 48" fill="none" preserveAspectRatio="none">
        <path d="M0,48 L1440,48 L1440,16 C1080,40 360,0 0,24 Z" fill="currentColor"/>
      </svg>
    </div>
  </section>

  <!-- ==========================================
       SECTION 1B: AD-READY OFFER & PRICING SLIDER (STARTING ₹4,999)
  =========================================== -->
  <?php
  $sliderPackages = [
    [
      'badge' => 'HOT OFFER • 50% OFF',
      'badgeClass' => 'bg-yukt-orange text-white',
      'title' => 'Business Website Starter',
      'price' => '₹4,999',
      'oldPrice' => '₹9,999',
      'period' => 'Starting Price',
      'desc' => 'Perfect for small businesses & Google Ads landing pages to start getting daily WhatsApp enquiries.',
      'features' => ['Up to 5 Mobile-Friendly Pages', 'Direct WhatsApp & Call Button', 'Free SSL & Basic SEO Setup', '3–5 Days Fast Delivery'],
      'wa' => 'Hi Vivek Tech, I want to book the Business Website Starter package starting at ₹4,999.',
      'detailsUrl' => 'website-4999.php',
      'featured' => true,
    ],
    [
      'badge' => 'MOST POPULAR',
      'badgeClass' => 'bg-electric-600 text-white',
      'title' => 'Pro Corporate Website',
      'price' => '₹11,999',
      'oldPrice' => '₹18,000',
      'period' => 'Complete Package',
      'desc' => 'Custom modern UI/UX with admin CMS, speed optimization, and full ad conversion tracking.',
      'features' => ['Custom Design + Admin Panel', 'Google & Meta Pixel Ready', 'Sub-Second Core Web Vitals', 'Lead Popup & Brochure Setup'],
      'wa' => 'Hi Vivek Tech, I am interested in the Pro Corporate Website package (₹11,999).',
      'detailsUrl' => 'service-website-development.php',
      'featured' => false,
    ],
    [
      'badge' => 'ADS & LEADS',
      'badgeClass' => 'bg-emerald-600 text-white',
      'title' => 'Google & Meta Ads Funnel',
      'price' => '₹6,999',
      'oldPrice' => '₹12,000',
      'period' => 'Campaign Setup',
      'desc' => 'Targeted Google Search & Meta ad campaigns engineered to bring verified WhatsApp enquiries.',
      'features' => ['Google & Meta Ad Setup', 'GTM & Conversion Tracking', 'WhatsApp Lead Attribution', 'Ad Copy & Keyword Research'],
      'wa' => 'Hi Vivek Tech, I want to run Google & Meta Ads (₹6,999 Funnel Setup).',
      'detailsUrl' => 'service-digital-marketing.php',
      'featured' => false,
    ],
    [
      'badge' => 'D2C / RETAIL',
      'badgeClass' => 'bg-purple-600 text-white',
      'title' => 'E-Commerce Online Store',
      'price' => '₹14,999',
      'oldPrice' => '₹24,000',
      'period' => 'Ready Store',
      'desc' => 'Complete online shopping store with Razorpay/UPI checkout and instant WhatsApp order alerts.',
      'features' => ['Product Catalog & Smart Cart', 'Razorpay / UPI Payment Gateway', 'WhatsApp Order Notifications', 'Admin Inventory Dashboard'],
      'wa' => 'Hi Vivek Tech, I want to launch an E-Commerce Online Store (₹14,999).',
      'detailsUrl' => 'service-ecommerce-solutions.php',
      'featured' => false,
    ],
  ];
  ?>
  <section id="pricing-offers" class="relative py-10 sm:py-14 bg-slate-50 text-slate-900 border-b border-slate-200/80 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
      <!-- Slider Header & Controls -->
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 sm:mb-8">
        <div class="space-y-1.5">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-yukt-orange/15 border border-yukt-orange/30 text-yukt-orangeDark font-mono text-[10px] sm:text-xs font-bold uppercase tracking-wider">
            <span class="w-1.5 h-1.5 rounded-full bg-yukt-orange animate-ping"></span>
            <span>LIMITED TIME OFFER &bull; CODE: <?php echo htmlspecialchars(OFFER_CODE); ?></span>
          </div>
          <h2 class="font-display font-bold text-2xl sm:text-3xl lg:text-4xl text-slate-900 tracking-tight">
            Professional Websites Starting at <span class="text-electric-600">₹4,999</span>
          </h2>
          <p class="text-xs sm:text-sm text-slate-600">
            Transparent starter packages for businesses ready to launch fast and run Google &amp; Meta Ads.
          </p>
        </div>

        <div class="flex items-center justify-between sm:justify-end gap-2.5 shrink-0">
          <a href="website-4999.php" class="text-xs font-semibold text-electric-600 hover:text-yukt-orange transition-colors mr-1">
            Full ₹4,999 Offer &rarr;
          </a>
          <div class="flex items-center gap-1.5">
            <button type="button" id="offerSliderPrev" class="w-9 h-9 rounded-xl bg-white border border-slate-200 hover:border-electric-500 text-slate-700 hover:text-electric-600 flex items-center justify-center shadow-sm transition-colors" aria-label="Previous offer slide">
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
            </button>
            <button type="button" id="offerSliderNext" class="w-9 h-9 rounded-xl bg-white border border-slate-200 hover:border-electric-500 text-slate-700 hover:text-electric-600 flex items-center justify-center shadow-sm transition-colors" aria-label="Next offer slide">
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Horizontal Snap-Scroll Slider Track -->
      <div
        id="offerSliderTrack"
        class="flex gap-4 sm:gap-5 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-3"
        style="scrollbar-width: none; -ms-overflow-style: none;"
      >
        <?php foreach ($sliderPackages as $idx => $pkg): ?>
          <article class="offer-slide-card w-[85%] sm:w-[48%] lg:w-[32%] shrink-0 snap-start rounded-2xl bg-white <?php echo $pkg['featured'] ? 'border-2 border-yukt-orange shadow-xl shadow-yukt-orange/10' : 'border border-slate-200/90 shadow-md'; ?> p-5 sm:p-6 flex flex-col justify-between transition-all hover:-translate-y-0.5">
            <div class="space-y-3.5">
              <div class="flex items-center justify-between gap-2">
                <span class="px-2.5 py-0.5 rounded-full font-mono text-[10px] font-bold uppercase tracking-wider <?php echo $pkg['badgeClass']; ?>">
                  <?php echo htmlspecialchars($pkg['badge']); ?>
                </span>
                <span class="font-mono text-[11px] text-slate-400 line-through"><?php echo htmlspecialchars($pkg['oldPrice']); ?></span>
              </div>

              <div>
                <h3 class="font-display font-bold text-lg text-slate-900 leading-snug">
                  <?php echo htmlspecialchars($pkg['title']); ?>
                </h3>
                <div class="flex items-baseline gap-2 mt-1">
                  <span class="font-display font-extrabold text-3xl text-slate-900 tracking-tight"><?php echo htmlspecialchars($pkg['price']); ?></span>
                  <span class="text-xs font-mono text-slate-500">/ <?php echo htmlspecialchars($pkg['period']); ?></span>
                </div>
              </div>

              <p class="text-xs text-slate-600 leading-relaxed">
                <?php echo htmlspecialchars($pkg['desc']); ?>
              </p>

              <ul class="space-y-1.5 pt-2.5 border-t border-slate-100 text-xs text-slate-700">
                <?php foreach ($pkg['features'] as $feat): ?>
                  <li class="flex items-center gap-2">
                    <?php echo getIconSvg('check-circle-2', 'w-3.5 h-3.5 text-emerald-600 shrink-0'); ?>
                    <span><?php echo htmlspecialchars($feat); ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>

            <div class="pt-4 mt-4 border-t border-slate-100 flex items-center gap-2">
              <a
                href="<?php echo getWhatsAppUrl($pkg['wa']); ?>"
                target="_blank"
                rel="noopener noreferrer"
                data-offer-claim-wa="true"
                class="flex-1 py-2.5 px-3.5 rounded-xl font-display font-bold text-xs text-white bg-emerald-600 hover:bg-emerald-500 shadow-md shadow-emerald-600/20 flex items-center justify-center gap-1.5 transition-colors whitespace-nowrap"
              >
                <?php echo getIconSvg('whatsapp', 'w-3.5 h-3.5 text-white shrink-0'); ?>
                <span>Book on WhatsApp</span>
              </a>
              <a
                href="<?php echo htmlspecialchars($pkg['detailsUrl']); ?>"
                class="px-3 py-2.5 rounded-xl font-mono text-[11px] font-semibold text-slate-700 hover:text-electric-600 bg-slate-100 hover:bg-electric-50 transition-colors whitespace-nowrap"
              >
                Details &rarr;
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <!-- Slider Dots -->
      <div class="flex items-center justify-center gap-2 mt-3" id="offerSliderDots">
        <?php foreach ($sliderPackages as $idx => $pkg): ?>
          <button
            type="button"
            data-slide-idx="<?php echo $idx; ?>"
            class="offer-slider-dot h-2 rounded-full transition-all <?php echo ($idx === 0) ? 'w-6 bg-yukt-orange' : 'w-2 bg-slate-300 hover:bg-slate-400'; ?>"
            aria-label="Go to slide <?php echo $idx + 1; ?>"
          ></button>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION 2: TRUST BAR & 8 CORE TECHNICAL DISCIPLINES
  =========================================== -->
  <section id="services" class="relative pt-10 pb-20 sm:pt-14 sm:pb-24 lg:py-24 bg-slate-50 text-slate-900 bg-grid-light overflow-hidden">
    <!-- Subtle Top Ambient Glow -->
    <div class="absolute top-0 right-1/4 w-96 h-96 bg-electric-400/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-10 left-10 w-96 h-96 bg-yukt-orange/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 relative z-10">

      <!-- Google Ads Conversion & Trust Proof Strip (Clean Non-Truncated Mobile Labels) -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4 mb-12 sm:mb-14">
        <div class="bg-white rounded-2xl p-3 sm:p-4 border border-slate-200/90 shadow-sm flex items-center gap-2.5 sm:gap-3">
          <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-electric-50 text-electric-600 flex items-center justify-center shrink-0">
            <?php echo getIconSvg('globe', 'w-4 h-4 sm:w-5 sm:h-5'); ?>
          </div>
          <div class="min-w-0">
            <div class="font-display font-bold text-sm sm:text-lg text-slate-900 leading-tight">42+ Live Sites</div>
            <div class="text-[11px] text-slate-500 leading-tight">Client Deployments</div>
          </div>
        </div>
        <div class="bg-white rounded-2xl p-3 sm:p-4 border border-slate-200/90 shadow-sm flex items-center gap-2.5 sm:gap-3">
          <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <?php echo getIconSvg('clock', 'w-4 h-4 sm:w-5 sm:h-5'); ?>
          </div>
          <div class="min-w-0">
            <div class="font-display font-bold text-sm sm:text-lg text-slate-900 leading-tight">24-Hr Scope</div>
            <div class="text-[11px] text-slate-500 leading-tight">Fast Proposal Plan</div>
          </div>
        </div>
        <div class="bg-white rounded-2xl p-3 sm:p-4 border border-slate-200/90 shadow-sm flex items-center gap-2.5 sm:gap-3">
          <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-amber-50 text-yukt-orange flex items-center justify-center shrink-0">
            <?php echo getIconSvg('shield-check', 'w-4 h-4 sm:w-5 sm:h-5'); ?>
          </div>
          <div class="min-w-0">
            <div class="font-display font-bold text-sm sm:text-lg text-slate-900 leading-tight">100% IP Rights</div>
            <div class="text-[11px] text-slate-500 leading-tight">Source Ownership</div>
          </div>
        </div>
        <div class="bg-white rounded-2xl p-3 sm:p-4 border border-slate-200/90 shadow-sm flex items-center gap-2.5 sm:gap-3">
          <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
            <?php echo getIconSvg('users', 'w-4 h-4 sm:w-5 sm:h-5'); ?>
          </div>
          <div class="min-w-0">
            <div class="font-display font-bold text-sm sm:text-lg text-slate-900 leading-tight">Senior Team</div>
            <div class="text-[11px] text-slate-500 leading-tight">Direct WhatsApp</div>
          </div>
        </div>
      </div>

      <!-- Section Header -->
      <div class="max-w-3xl mx-auto text-center space-y-4 mb-12 lg:mb-14 reveal-up">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-electric-500/10 border border-electric-500/20 text-electric-600 font-mono text-xs uppercase tracking-widest font-semibold">
          <?php echo getIconSvg('layers', 'w-3.5 h-3.5'); ?>
          <span>8 Core Technical Disciplines</span>
        </div>
        <h2 class="font-display font-bold text-3xl sm:text-4xl lg:text-5xl tracking-tight text-slate-900">
          Solutions Engineered for <span class="text-gradient-brand">Exponential Growth</span>
        </h2>
        <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
          Enterprise-grade websites, custom software, AI automation, and high-ROI Google &amp; Meta ad funnels built to convert visitors into real client enquiries.
        </p>
      </div>

      <?php
      $coreDisciplines = [
        [
          'num' => '01',
          'tag' => 'WEB ENGINEERING',
          'title' => 'Website Development',
          'desc' => 'High-converting corporate websites, landing pages, and fast web portals built for Core Web Vitals.',
          'icon' => 'globe',
          'url' => 'service-website-development.php',
          'wa' => 'Hi VIVEK TECH, I\'m interested in Website Development.',
          'accentBar' => 'from-electric-500 to-blue-600',
          'iconWrap' => 'bg-electric-50 text-electric-600 ring-electric-500/20',
          'tagColor' => 'text-electric-600',
          'bullets' => ['Mobile-First Responsive UI/UX', 'Sub-Second Load Speed & SEO', 'Direct WhatsApp & Ad Tracking'],
          'stack' => ['React', 'Next.js', 'PHP', 'Laravel'],
        ],
        [
          'num' => '02',
          'tag' => 'CUSTOM SOFTWARE',
          'title' => 'Software & Mobile Apps',
          'desc' => 'Bespoke CRM, ERP, SaaS platforms, and iOS/Android mobile apps tailored to your operations.',
          'icon' => 'code-2',
          'url' => 'service-software-applications.php',
          'wa' => 'Hi VIVEK TECH, I\'m interested in Software & App Development.',
          'accentBar' => 'from-indigo-500 to-electric-500',
          'iconWrap' => 'bg-indigo-50 text-indigo-600 ring-indigo-500/20',
          'tagColor' => 'text-indigo-600',
          'bullets' => ['Role-Based Admin Dashboards', 'Cross-Platform Mobile Apps', 'Secure REST & Cloud APIs'],
          'stack' => ['Node.js', 'Flutter', 'PostgreSQL'],
        ],
        [
          'num' => '03',
          'tag' => 'AI & AUTOMATION',
          'title' => 'AI & WhatsApp Bots',
          'desc' => '24/7 autonomous AI agents, WhatsApp Business automation, and intelligent lead qualification.',
          'icon' => 'bot',
          'url' => 'service-ai-automation.php',
          'wa' => 'Hi VIVEK TECH, I\'m interested in AI Automation solutions.',
          'accentBar' => 'from-yukt-orange to-amber-500',
          'iconWrap' => 'bg-amber-50 text-yukt-orange ring-yukt-orange/20',
          'tagColor' => 'text-yukt-orangeDark',
          'bullets' => ['24/7 WhatsApp Auto-Responder', 'Custom Knowledge Base RAG', 'Automated CRM Sheet Sync'],
          'stack' => ['WhatsApp API', 'OpenAI', 'Webhooks'],
        ],
        [
          'num' => '04',
          'tag' => 'PAID GROWTH',
          'title' => 'Digital Marketing & Ads',
          'desc' => 'Google Ads, Meta Ads, technical SEO, and lead funnels engineered to drive daily WhatsApp enquiries.',
          'icon' => 'trending-up',
          'url' => 'service-digital-marketing.php',
          'wa' => 'Hi VIVEK TECH, I\'m interested in Digital Marketing & Google/Meta Ads.',
          'accentBar' => 'from-emerald-500 to-teal-600',
          'iconWrap' => 'bg-emerald-50 text-emerald-600 ring-emerald-500/20',
          'tagColor' => 'text-emerald-700',
          'bullets' => ['Google Search & Meta Campaigns', 'GTM & Conversion Attribution', 'High-ROI Landing Pages'],
          'stack' => ['Google Ads', 'Meta CAPI', 'GA4'],
        ],
        [
          'num' => '05',
          'tag' => 'CREATIVE STUDIO',
          'title' => 'AI Marketing Studio',
          'desc' => 'Scroll-stopping ad creatives, product visuals, and promotional videos optimized for paid campaigns.',
          'icon' => 'sparkles',
          'url' => 'service-ai-marketing.php',
          'wa' => 'Hi VIVEK TECH, I\'m interested in AI Marketing & Creative Studio.',
          'accentBar' => 'from-purple-500 to-fuchsia-600',
          'iconWrap' => 'bg-purple-50 text-purple-600 ring-purple-500/20',
          'tagColor' => 'text-purple-700',
          'bullets' => ['High-CTR Ad Creatives & Reels', 'AI Product & Brand Visuals', 'Multi-Format Campaign Kits'],
          'stack' => ['4K Video', 'Ad Creatives', 'AI Media'],
        ],
        [
          'num' => '06',
          'tag' => 'IT ADVISORY',
          'title' => 'IT Consulting & Pods',
          'desc' => 'Architecture audits, cloud scaling, DevOps pipelines, and dedicated senior engineering support.',
          'icon' => 'graduation-cap',
          'url' => 'service-it-consulting.php',
          'wa' => 'Hi VIVEK TECH, I\'m interested in IT Consulting & Training.',
          'accentBar' => 'from-sky-500 to-blue-700',
          'iconWrap' => 'bg-sky-50 text-sky-600 ring-sky-500/20',
          'tagColor' => 'text-sky-700',
          'bullets' => ['Cloud & Security Architecture', 'Speed & Core Web Vitals Audit', 'Team Training & SLA Support'],
          'stack' => ['AWS', 'Docker', 'CI/CD'],
        ],
        [
          'num' => '07',
          'tag' => 'COMMERCE',
          'title' => 'E-Commerce Solutions',
          'desc' => 'High-conversion D2C & B2B stores with fast checkout, Razorpay/Stripe, and WhatsApp order flows.',
          'icon' => 'shopping-bag',
          'url' => 'service-ecommerce-solutions.php',
          'wa' => 'Hi VIVEK TECH, I\'m interested in E-Commerce Solutions.',
          'accentBar' => 'from-teal-500 to-emerald-600',
          'iconWrap' => 'bg-teal-50 text-teal-600 ring-teal-500/20',
          'tagColor' => 'text-teal-700',
          'bullets' => ['Frictionless Mobile Checkout', 'Payment & Shipping Integrations', 'WhatsApp Order & Cart Alerts'],
          'stack' => ['Shopify', 'WooCommerce', 'Razorpay'],
        ],
        [
          'num' => '08',
          'tag' => 'BRAND SYSTEMS',
          'title' => 'Branding & UI/UX',
          'desc' => 'Executive visual identities, company brochures, pitch decks, and scalable UI design systems.',
          'icon' => 'palette',
          'url' => 'service-branding-creative.php',
          'wa' => 'Hi VIVEK TECH, I\'m interested in Branding & Creative.',
          'accentBar' => 'from-yukt-orange to-rose-500',
          'iconWrap' => 'bg-rose-50 text-rose-600 ring-rose-500/20',
          'tagColor' => 'text-rose-700',
          'bullets' => ['Logo & Brand Identity Systems', 'Figma Web & App UI/UX', 'Company Brochures & Pitch Decks'],
          'stack' => ['Figma', 'Brand Kit', 'Print PDF'],
        ],
      ];
      ?>

      <!-- 8 Executive Service Cards Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6" id="services-grid">
        <?php foreach ($coreDisciplines as $item): ?>
          <article class="group relative bg-white rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-xl hover:shadow-slate-900/[0.08] hover:border-electric-500/40 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between overflow-hidden">
            <!-- Top Accent Bar -->
            <div class="h-1 w-full bg-gradient-to-r <?php echo $item['accentBar']; ?>"></div>

            <div class="p-5 sm:p-6 space-y-4 flex-1 flex flex-col justify-between">
              <div class="space-y-4">
                <!-- Icon + Discipline Tag -->
                <div class="flex items-center justify-between gap-2">
                  <a href="<?php echo $item['url']; ?>" class="w-11 h-11 rounded-xl <?php echo $item['iconWrap']; ?> ring-1 flex items-center justify-center group-hover:scale-105 transition-transform" aria-label="<?php echo htmlspecialchars($item['title']); ?>">
                    <?php echo getIconSvg($item['icon'], 'w-5 h-5'); ?>
                  </a>
                  <span class="font-mono text-[10px] font-bold uppercase tracking-wider <?php echo $item['tagColor']; ?> bg-slate-50 border border-slate-200/80 px-2.5 py-1 rounded-full">
                    <?php echo $item['num']; ?> &middot; <?php echo $item['tag']; ?>
                  </span>
                </div>

                <!-- Title & Description -->
                <div>
                  <h3 class="font-display font-bold text-lg text-slate-900 group-hover:text-electric-600 transition-colors leading-snug">
                    <a href="<?php echo $item['url']; ?>"><?php echo htmlspecialchars($item['title']); ?></a>
                  </h3>
                  <p class="text-slate-600 text-xs sm:text-[13px] leading-relaxed mt-1.5">
                    <?php echo htmlspecialchars($item['desc']); ?>
                  </p>
                </div>

                <!-- Concrete Deliverables -->
                <ul class="space-y-1.5 pt-3 border-t border-slate-100 text-xs text-slate-700">
                  <?php foreach ($item['bullets'] as $bullet): ?>
                    <li class="flex items-center gap-2">
                      <?php echo getIconSvg('check-circle-2', 'w-3.5 h-3.5 text-emerald-600 shrink-0'); ?>
                      <span><?php echo htmlspecialchars($bullet); ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>

              <!-- Tech Stack Pills -->
              <div class="flex flex-wrap gap-1.5 pt-2">
                <?php foreach ($item['stack'] as $tech): ?>
                  <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-mono text-[10px] font-medium">
                    <?php echo htmlspecialchars($tech); ?>
                  </span>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Card Footer Actions -->
            <div class="px-5 sm:px-6 py-3.5 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between gap-2">
              <a
                href="<?php echo $item['url']; ?>"
                class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-800 hover:text-electric-600 transition-colors group/link"
              >
                <span>View Details</span>
                <?php echo getIconSvg('arrow-right', 'w-3.5 h-3.5 group-hover/link:translate-x-0.5 transition-transform'); ?>
              </a>
              <a
                href="<?php echo getWhatsAppUrl($item['wa']); ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-[11px] font-semibold inline-flex items-center gap-1.5 shadow-sm transition-colors"
                title="Enquire on WhatsApp"
              >
                <?php echo getIconSvg('whatsapp', 'w-3.5 h-3.5 text-white'); ?>
                <span>WhatsApp</span>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <!-- Bottom Capabilities Strip -->
      <div class="mt-10 sm:mt-12 p-6 sm:p-8 rounded-2xl bg-navy-950 text-white border border-white/10 flex flex-col md:flex-row items-center justify-between gap-6 reveal-up">
        <div class="space-y-1 text-center md:text-left">
          <div class="text-xs font-mono uppercase tracking-wider text-electric-400">Full-Stack Digital Engineering</div>
          <h4 class="font-display font-bold text-lg sm:text-xl text-white">Need an integrated multi-discipline solution?</h4>
          <p class="text-xs sm:text-sm text-slate-300 max-w-2xl">
            We provide synchronized engineering pods spanning software, web platforms, AI automation, and digital performance.
          </p>
        </div>
        <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto flex-shrink-0">
          <a href="services.php" class="w-full sm:w-auto px-5 py-3 rounded-xl font-display font-semibold text-xs sm:text-sm text-white bg-electric-600 hover:bg-electric-500 transition-all flex items-center justify-center gap-2 shadow-lg shadow-electric-500/25">
            <span>View All 8 Disciplines</span>
            <?php echo getIconSvg('arrow-right', 'w-4 h-4'); ?>
          </a>
          <button type="button" class="open-quote-modal-btn w-full sm:w-auto px-5 py-3 rounded-xl font-display font-semibold text-xs sm:text-sm text-slate-200 bg-white/10 hover:bg-white/15 border border-white/15 transition-all flex items-center justify-center gap-2">
            <?php echo getIconSvg('calculator', 'w-4 h-4 text-yukt-orange'); ?>
            <span>Instant Project Estimator</span>
          </button>
        </div>
      </div>

    </div>
  </section>

  <!-- ==========================================
       SECTION 3: INTERACTIVE 3D PROCESS SECTION
       “From Vision to Digital Reality”
  =========================================== -->
  <section id="process" class="relative py-24 lg:py-32 bg-navy-950 text-white bg-grid-dark overflow-hidden">
    <!-- Ambient Lighting -->
    <div class="absolute top-1/3 left-10 w-96 h-96 bg-electric-500/15 rounded-full blur-[130px] pointer-events-none"></div>
    <div class="absolute bottom-10 right-10 w-96 h-96 bg-yukt-orange/15 rounded-full blur-[130px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 relative z-10">
      <!-- Header -->
      <div class="max-w-3xl mx-auto text-center space-y-4 mb-16 reveal-up">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/[0.05] border border-white/10 text-electric-400 font-mono text-xs uppercase tracking-widest">
          <i data-lucide="git-branch" class="w-3.5 h-3.5 text-yukt-orange"></i>
          <span>Interactive Execution Pipeline</span>
        </div>
        <h2 class="font-display font-bold text-3xl sm:text-4xl lg:text-5xl tracking-tight">
          From Vision to <span class="text-gradient-electric">Digital Reality</span>
        </h2>
        <p class="text-slate-400 text-base sm:text-lg">
          Select any stage below to inspect our engineering workflow and watch the 3D neural node transform in real time.
        </p>
      </div>

      <!-- Glowing Node Progress Track -->
      <div class="relative max-w-4xl mx-auto mb-14">
        <div class="h-1.5 w-full bg-white/10 rounded-full overflow-hidden">
          <div id="process-progress-bar" class="h-full bg-gradient-to-r from-electric-500 via-electric-400 to-yukt-orange w-1/4 transition-all duration-500 rounded-full"></div>
        </div>
        <div class="grid grid-cols-4 gap-2 -mt-4">
          <button type="button" data-stage="0" class="process-node-btn group flex flex-col items-center focus:outline-none">
            <span class="w-7 h-7 rounded-full bg-electric-500 border-4 border-navy-950 shadow-lg shadow-electric-500/50 flex items-center justify-center font-mono text-[11px] font-bold text-white transition-transform scale-125">1</span>
            <span class="mt-2 font-display text-xs sm:text-sm font-semibold text-white">Discover</span>
          </button>
          <button type="button" data-stage="1" class="process-node-btn group flex flex-col items-center focus:outline-none">
            <span class="w-7 h-7 rounded-full bg-navy-800 border-2 border-white/20 flex items-center justify-center font-mono text-[11px] font-bold text-slate-400 transition-transform">2</span>
            <span class="mt-2 font-display text-xs sm:text-sm font-semibold text-slate-400">Design</span>
          </button>
          <button type="button" data-stage="2" class="process-node-btn group flex flex-col items-center focus:outline-none">
            <span class="w-7 h-7 rounded-full bg-navy-800 border-2 border-white/20 flex items-center justify-center font-mono text-[11px] font-bold text-slate-400 transition-transform">3</span>
            <span class="mt-2 font-display text-xs sm:text-sm font-semibold text-slate-400">Develop</span>
          </button>
          <button type="button" data-stage="3" class="process-node-btn group flex flex-col items-center focus:outline-none">
            <span class="w-7 h-7 rounded-full bg-navy-800 border-2 border-white/20 flex items-center justify-center font-mono text-[11px] font-bold text-slate-400 transition-transform">4</span>
            <span class="mt-2 font-display text-xs sm:text-sm font-semibold text-slate-400">Launch &amp; Grow</span>
          </button>
        </div>
      </div>

      <!-- Main Interactive Process Grid: Left 4 Stages + Right 3D Morphing Visualizer -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
        
        <!-- Left Column: 4 Interactive Stage Cards (7 Cols) -->
        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
          
          <!-- Stage 01: Discover -->
          <div data-stage-card="0" class="process-stage-card cursor-pointer rounded-2xl p-6 glass-dark border-electric-500/60 bg-electric-500/[0.08] transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
              <span class="px-2.5 py-1 rounded-md bg-electric-500/20 text-electric-400 font-mono text-xs font-semibold">STAGE 01</span>
              <i data-lucide="compass" class="w-5 h-5 text-electric-400"></i>
            </div>
            <h3 class="font-display font-bold text-xl text-white mb-2">Discover</h3>
            <p class="text-slate-300 text-sm leading-relaxed mb-4">
              Understand the business and goals.
            </p>
            <ul class="space-y-1.5 text-xs text-slate-400 font-mono">
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-electric-400"></span> Technical Feasibility &amp; Scope</li>
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-electric-400"></span> Audience &amp; Workflow Mapping</li>
            </ul>
          </div>

          <!-- Stage 02: Design -->
          <div data-stage-card="1" class="process-stage-card cursor-pointer rounded-2xl p-6 glass-dark hover:border-white/25 transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
              <span class="px-2.5 py-1 rounded-md bg-white/10 text-slate-300 font-mono text-xs font-semibold">STAGE 02</span>
              <i data-lucide="pen-tool" class="w-5 h-5 text-yukt-orange"></i>
            </div>
            <h3 class="font-display font-bold text-xl text-white mb-2">Design</h3>
            <p class="text-slate-300 text-sm leading-relaxed mb-4">
              Create the user experience and visual direction.
            </p>
            <ul class="space-y-1.5 text-xs text-slate-400 font-mono">
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-yukt-orange"></span> Interactive Wireframes &amp; UI Systems</li>
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-yukt-orange"></span> 3D Motion &amp; Conversion Architecture</li>
            </ul>
          </div>

          <!-- Stage 03: Develop -->
          <div data-stage-card="2" class="process-stage-card cursor-pointer rounded-2xl p-6 glass-dark hover:border-white/25 transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
              <span class="px-2.5 py-1 rounded-md bg-white/10 text-slate-300 font-mono text-xs font-semibold">STAGE 03</span>
              <i data-lucide="terminal" class="w-5 h-5 text-emerald-400"></i>
            </div>
            <h3 class="font-display font-bold text-xl text-white mb-2">Develop</h3>
            <p class="text-slate-300 text-sm leading-relaxed mb-4">
              Build reliable digital solutions.
            </p>
            <ul class="space-y-1.5 text-xs text-slate-400 font-mono">
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Clean Full-Stack &amp; API Engineering</li>
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> AI Automation &amp; Security Audits</li>
            </ul>
          </div>

          <!-- Stage 04: Launch & Grow -->
          <div data-stage-card="3" class="process-stage-card cursor-pointer rounded-2xl p-6 glass-dark hover:border-white/25 transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
              <span class="px-2.5 py-1 rounded-md bg-white/10 text-slate-300 font-mono text-xs font-semibold">STAGE 04</span>
              <i data-lucide="rocket" class="w-5 h-5 text-purple-400"></i>
            </div>
            <h3 class="font-display font-bold text-xl text-white mb-2">Launch &amp; Grow</h3>
            <p class="text-slate-300 text-sm leading-relaxed mb-4">
              Deploy, optimize, and scale.
            </p>
            <ul class="space-y-1.5 text-xs text-slate-400 font-mono">
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span> Cloud Deployment &amp; Performance Tuning</li>
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span> Continuous Growth &amp; Support</li>
            </ul>
          </div>

        </div>

        <!-- Right Column: Interactive 3D Stage Visualizer Canvas (5 Cols) -->
        <div class="lg:col-span-5">
          <div class="glass-dark rounded-3xl p-6 border border-white/10 relative overflow-hidden">
            <div class="flex items-center justify-between mb-3">
              <div>
                <span id="process-3d-badge" class="font-mono text-xs uppercase tracking-widest text-electric-400">STAGE 01 // DISCOVER</span>
                <h4 id="process-3d-title" class="font-display font-bold text-lg text-white">Goal &amp; Architecture Mapping</h4>
              </div>
              <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
            </div>

            <!-- 3D Process Canvas -->
            <div id="process-canvas-wrapper" class="w-full h-[290px] sm:h-[320px] rounded-2xl bg-navy-950/80 border border-white/5 relative overflow-hidden">
              <canvas id="process-3d-canvas" class="w-full h-full block"></canvas>
            </div>

            <p id="process-3d-desc" class="mt-4 text-xs sm:text-sm text-slate-300 leading-relaxed">
              We analyze your business model, target audience, and operational bottlenecks to craft a clear technical blueprint.
            </p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION 4: FEATURED WORK / CONCEPT PORTFOLIO
  =========================================== -->
  <section id="portfolio" class="relative py-24 lg:py-32 bg-white text-slate-900 bg-grid-light overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 relative z-10">
      
      <!-- Section Header with Transparent Concept Labeling -->
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12 reveal-up">
        <div class="space-y-3 max-w-2xl">
          <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-yukt-orange/10 border border-yukt-orange/25 text-yukt-orangeDark font-mono text-xs uppercase tracking-widest">
            <i data-lucide="layers-3" class="w-3.5 h-3.5"></i>
            <span>Interactive Concept Showcase &amp; Capabilities</span>
          </div>
          <h2 class="font-display font-bold text-3xl sm:text-4xl lg:text-5xl tracking-tight text-slate-900">
            Featured <span class="text-gradient-brand">Digital Architecture</span>
          </h2>
          <p class="text-slate-600 text-base sm:text-lg">
            Explore interactive concept previews demonstrating how VIVEK TECH engineers modern interfaces, AI automation dashboards, and digital campaigns.
          </p>
        </div>

        <!-- Category Filter Pills -->
        <div class="flex flex-wrap gap-2" id="portfolio-filters">
          <button type="button" data-filter="all" class="portfolio-filter-btn px-4 py-2 rounded-xl text-xs font-semibold bg-slate-900 text-white shadow-md transition-all">
            All Previews (6)
          </button>
          <button type="button" data-filter="web-ecom" class="portfolio-filter-btn px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-all">
            Web &amp; E-Commerce
          </button>
          <button type="button" data-filter="saas-ai" class="portfolio-filter-btn px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-all">
            SaaS &amp; AI Systems
          </button>
          <button type="button" data-filter="mobile-growth" class="portfolio-filter-btn px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-all">
            Mobile &amp; Growth
          </button>
        </div>
      </div>

      <!-- Interactive 3D Perspective Portfolio Cards Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="portfolio-grid">

        <!-- Concept 1: Business Websites -->
        <div data-category="web-ecom" class="portfolio-item perspective-stage group bg-slate-50 rounded-3xl p-6 border border-slate-200/90 hover:border-electric-500/40 shadow-lg hover:shadow-2xl transition-all flex flex-col justify-between">
          <div>
            <!-- Top Meta Badge -->
            <div class="flex items-center justify-between mb-4">
              <span class="px-2.5 py-1 rounded-md bg-electric-500/10 text-electric-600 font-mono text-[11px] font-semibold">CONCEPT ARCHITECTURE</span>
              <span class="font-mono text-xs text-slate-400">Business Website</span>
            </div>

            <!-- 3D Floating Browser Window Mockup -->
            <div class="device-3d-frame rounded-2xl bg-navy-950 border border-slate-800 shadow-2xl overflow-hidden mb-6">
              <div class="px-3 py-2 bg-navy-900 border-b border-white/10 flex items-center justify-between">
                <div class="flex items-center gap-1.5">
                  <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                  <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                  <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                </div>
                <span class="font-mono text-[10px] text-slate-400">enterprise.vivektech.concept</span>
                <i data-lucide="external-link" class="w-3 h-3 text-slate-500"></i>
              </div>
              <div class="p-4 space-y-3 bg-gradient-to-br from-navy-950 via-navy-900 to-electric-600/20">
                <div class="w-2/3 h-4 rounded bg-gradient-to-r from-white to-electric-400"></div>
                <div class="w-1/2 h-2.5 rounded bg-white/30"></div>
                <div class="grid grid-cols-3 gap-2 pt-2">
                  <div class="h-14 rounded-lg bg-white/5 border border-white/10 p-2 flex flex-col justify-between">
                    <span class="w-4 h-4 rounded bg-electric-500/40"></span>
                    <span class="w-full h-1.5 rounded bg-white/20"></span>
                  </div>
                  <div class="h-14 rounded-lg bg-white/5 border border-white/10 p-2 flex flex-col justify-between">
                    <span class="w-4 h-4 rounded bg-yukt-orange/40"></span>
                    <span class="w-full h-1.5 rounded bg-white/20"></span>
                  </div>
                  <div class="h-14 rounded-lg bg-white/5 border border-white/10 p-2 flex flex-col justify-between">
                    <span class="w-4 h-4 rounded bg-emerald-500/40"></span>
                    <span class="w-full h-1.5 rounded bg-white/20"></span>
                  </div>
                </div>
              </div>
            </div>

            <h3 class="font-display font-bold text-xl text-slate-900 mb-2">Next-Gen Corporate Web Portal</h3>
            <p class="text-slate-600 text-sm leading-relaxed">
              High-converting corporate web architecture featuring interactive 3D product storytelling, sub-second page loads, and multilingual SEO structure.
            </p>
          </div>

          <div class="pt-5 mt-5 border-t border-slate-200/80 flex items-center justify-between">
            <button type="button" data-preview-idx="0" class="preview-modal-btn text-xs font-mono font-semibold text-slate-700 hover:text-electric-600 flex items-center gap-1.5">
              <i data-lucide="maximize-2" class="w-3.5 h-3.5"></i> Inspect Interactive UI
            </button>
            <a 
              href="<?php echo getWhatsAppUrl('Hi VIVEK TECH, I want to build a Business Website like your Corporate Web Portal concept.'); ?>"
              target="_blank"
              rel="noopener noreferrer"
              class="text-xs font-semibold text-electric-600 hover:text-yukt-orange flex items-center gap-1"
            >
              <span>Build Similar</span>
              <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
            </a>
          </div>
        </div>

        <!-- Concept 2: E-commerce Platforms -->
        <div data-category="web-ecom" class="portfolio-item perspective-stage group bg-slate-50 rounded-3xl p-6 border border-slate-200/90 hover:border-electric-500/40 shadow-lg hover:shadow-2xl transition-all flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="px-2.5 py-1 rounded-md bg-yukt-orange/10 text-yukt-orangeDark font-mono text-[11px] font-semibold">CONCEPT ARCHITECTURE</span>
              <span class="font-mono text-xs text-slate-400">E-Commerce Platform</span>
            </div>

            <!-- 3D Floating Storefront Mockup -->
            <div class="device-3d-frame rounded-2xl bg-navy-950 border border-slate-800 shadow-2xl overflow-hidden mb-6">
              <div class="px-3 py-2 bg-navy-900 border-b border-white/10 flex items-center justify-between">
                <div class="flex items-center gap-1.5">
                  <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                  <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                  <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                </div>
                <span class="font-mono text-[10px] text-slate-400">commerce.vivektech.concept</span>
                <i data-lucide="shopping-bag" class="w-3 h-3 text-yukt-orange"></i>
              </div>
              <div class="p-4 space-y-3 bg-gradient-to-br from-navy-950 via-navy-900 to-yukt-orange/20">
                <div class="flex items-center justify-between">
                  <div class="w-1/2 h-3.5 rounded bg-white/80"></div>
                  <span class="px-2 py-0.5 rounded bg-yukt-orange text-[10px] font-mono text-white">Fast Checkout</span>
                </div>
                <div class="grid grid-cols-2 gap-2.5 pt-1">
                  <div class="h-20 rounded-xl bg-white/5 border border-white/10 p-2.5 flex flex-col justify-between">
                    <div class="w-full h-8 rounded bg-gradient-to-r from-yukt-orange/30 to-amber-500/20"></div>
                    <div class="flex justify-between items-center">
                      <span class="w-10 h-2 rounded bg-white/40"></span>
                      <span class="w-4 h-4 rounded-full bg-yukt-orange"></span>
                    </div>
                  </div>
                  <div class="h-20 rounded-xl bg-white/5 border border-white/10 p-2.5 flex flex-col justify-between">
                    <div class="w-full h-8 rounded bg-gradient-to-r from-electric-500/30 to-cyan-500/20"></div>
                    <div class="flex justify-between items-center">
                      <span class="w-10 h-2 rounded bg-white/40"></span>
                      <span class="w-4 h-4 rounded-full bg-electric-500"></span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <h3 class="font-display font-bold text-xl text-slate-900 mb-2">Headless E-Commerce Storefront</h3>
            <p class="text-slate-600 text-sm leading-relaxed">
              Custom omnichannel commerce system with real-time inventory sync, instant search filtering, and streamlined payment gateway integration.
            </p>
          </div>

          <div class="pt-5 mt-5 border-t border-slate-200/80 flex items-center justify-between">
            <button type="button" data-preview-idx="1" class="preview-modal-btn text-xs font-mono font-semibold text-slate-700 hover:text-electric-600 flex items-center gap-1.5">
              <i data-lucide="maximize-2" class="w-3.5 h-3.5"></i> Inspect Interactive UI
            </button>
            <a 
              href="<?php echo getWhatsAppUrl('Hi VIVEK TECH, I want to build an E-commerce Platform.'); ?>"
              target="_blank"
              rel="noopener noreferrer"
              class="text-xs font-semibold text-electric-600 hover:text-yukt-orange flex items-center gap-1"
            >
              <span>Build Similar</span>
              <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
            </a>
          </div>
        </div>

        <!-- Concept 3: SaaS Dashboards -->
        <div data-category="saas-ai" class="portfolio-item perspective-stage group bg-slate-50 rounded-3xl p-6 border border-slate-200/90 hover:border-electric-500/40 shadow-lg hover:shadow-2xl transition-all flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="px-2.5 py-1 rounded-md bg-indigo-500/10 text-indigo-600 font-mono text-[11px] font-semibold">CONCEPT ARCHITECTURE</span>
              <span class="font-mono text-xs text-slate-400">SaaS Dashboard</span>
            </div>

            <!-- 3D Floating SaaS Mockup -->
            <div class="device-3d-frame rounded-2xl bg-navy-950 border border-slate-800 shadow-2xl overflow-hidden mb-6">
              <div class="px-3 py-2 bg-navy-900 border-b border-white/10 flex items-center justify-between">
                <div class="flex items-center gap-1.5">
                  <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                  <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                  <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                </div>
                <span class="font-mono text-[10px] text-slate-400">analytics.vivektech.concept</span>
                <i data-lucide="bar-chart-2" class="w-3 h-3 text-electric-400"></i>
              </div>
              <div class="p-4 space-y-3 bg-gradient-to-br from-navy-950 via-navy-900 to-indigo-600/20">
                <div class="grid grid-cols-3 gap-2">
                  <div class="p-2 rounded-lg bg-white/5 border border-white/10">
                    <div class="text-[9px] font-mono text-slate-400">THROUGHPUT</div>
                    <div class="text-xs font-bold text-emerald-400 font-mono">REALTIME</div>
                  </div>
                  <div class="p-2 rounded-lg bg-white/5 border border-white/10">
                    <div class="text-[9px] font-mono text-slate-400">LATENCY</div>
                    <div class="text-xs font-bold text-electric-400 font-mono">LOW-MS</div>
                  </div>
                  <div class="p-2 rounded-lg bg-white/5 border border-white/10">
                    <div class="text-[9px] font-mono text-slate-400">CLUSTERS</div>
                    <div class="text-xs font-bold text-yukt-orange font-mono">ACTIVE</div>
                  </div>
                </div>
                <div class="h-14 rounded-lg bg-white/5 border border-white/10 p-2 flex items-end gap-1.5">
                  <div class="flex-1 bg-electric-500/40 h-5 rounded-sm"></div>
                  <div class="flex-1 bg-electric-500/60 h-8 rounded-sm"></div>
                  <div class="flex-1 bg-electric-400 h-10 rounded-sm"></div>
                  <div class="flex-1 bg-yukt-orange h-9 rounded-sm"></div>
                  <div class="flex-1 bg-emerald-400 h-11 rounded-sm"></div>
                </div>
              </div>
            </div>

            <h3 class="font-display font-bold text-xl text-slate-900 mb-2">Enterprise BI &amp; SaaS Control Center</h3>
            <p class="text-slate-600 text-sm leading-relaxed">
              Role-based executive command dashboard with real-time data visualization, automated reporting exports, and multi-tenant architecture.
            </p>
          </div>

          <div class="pt-5 mt-5 border-t border-slate-200/80 flex items-center justify-between">
            <button type="button" data-preview-idx="2" class="preview-modal-btn text-xs font-mono font-semibold text-slate-700 hover:text-electric-600 flex items-center gap-1.5">
              <i data-lucide="maximize-2" class="w-3.5 h-3.5"></i> Inspect Interactive UI
            </button>
            <a 
              href="<?php echo getWhatsAppUrl('Hi VIVEK TECH, I want to build a custom SaaS Dashboard or Software Platform.'); ?>"
              target="_blank"
              rel="noopener noreferrer"
              class="text-xs font-semibold text-electric-600 hover:text-yukt-orange flex items-center gap-1"
            >
              <span>Build Similar</span>
              <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
            </a>
          </div>
        </div>

        <!-- Concept 4: AI Automation Systems -->
        <div data-category="saas-ai" class="portfolio-item perspective-stage group bg-slate-50 rounded-3xl p-6 border border-slate-200/90 hover:border-yukt-orange/50 shadow-lg hover:shadow-2xl transition-all flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="px-2.5 py-1 rounded-md bg-yukt-orange/15 text-yukt-orangeDark font-mono text-[11px] font-semibold">CONCEPT ARCHITECTURE</span>
              <span class="font-mono text-xs text-slate-400">AI Automation</span>
            </div>

            <!-- 3D Floating AI Pipeline Mockup -->
            <div class="device-3d-frame rounded-2xl bg-navy-950 border border-slate-800 shadow-2xl overflow-hidden mb-6">
              <div class="px-3 py-2 bg-navy-900 border-b border-white/10 flex items-center justify-between">
                <div class="flex items-center gap-1.5">
                  <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                  <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                  <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                </div>
                <span class="font-mono text-[10px] text-slate-400">ai-agent.vivektech.concept</span>
                <i data-lucide="cpu" class="w-3 h-3 text-yukt-orange"></i>
              </div>
              <div class="p-4 space-y-3 bg-gradient-to-br from-navy-950 via-navy-900 to-yukt-orange/25">
                <div class="flex items-center justify-between text-[10px] font-mono text-yukt-orangeLight">
                  <span>WORKFLOW ORCHESTRATOR</span>
                  <span>AUTONOMOUS</span>
                </div>
                <div class="flex items-center justify-between gap-2 py-3">
                  <div class="px-2.5 py-2 rounded-lg bg-white/10 border border-white/15 font-mono text-[10px] text-white">WhatsApp / CRM</div>
                  <div class="flex-1 h-0.5 bg-gradient-to-r from-electric-400 to-yukt-orange"></div>
                  <div class="px-2.5 py-2 rounded-lg bg-yukt-orange/30 border border-yukt-orange text-[10px] font-mono text-white">AI Agent</div>
                  <div class="flex-1 h-0.5 bg-gradient-to-r from-yukt-orange to-emerald-400"></div>
                  <div class="px-2.5 py-2 rounded-lg bg-emerald-500/20 border border-emerald-400/40 text-[10px] font-mono text-emerald-300">Action</div>
                </div>
              </div>
            </div>

            <h3 class="font-display font-bold text-xl text-slate-900 mb-2">Autonomous AI Support &amp; Lead Engine</h3>
            <p class="text-slate-600 text-sm leading-relaxed">
              Intelligent multi-agent workflow connecting customer chat, document knowledge bases, and automated CRM pipeline updates.
            </p>
          </div>

          <div class="pt-5 mt-5 border-t border-slate-200/80 flex items-center justify-between">
            <button type="button" data-preview-idx="3" class="preview-modal-btn text-xs font-mono font-semibold text-slate-700 hover:text-electric-600 flex items-center gap-1.5">
              <i data-lucide="maximize-2" class="w-3.5 h-3.5"></i> Inspect Interactive UI
            </button>
            <a 
              href="<?php echo getWhatsAppUrl('Hi VIVEK TECH, I want to build an AI Automation System.'); ?>"
              target="_blank"
              rel="noopener noreferrer"
              class="text-xs font-semibold text-electric-600 hover:text-yukt-orange flex items-center gap-1"
            >
              <span>Build Similar</span>
              <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
            </a>
          </div>
        </div>

        <!-- Concept 5: Mobile Applications -->
        <div data-category="mobile-growth" class="portfolio-item perspective-stage group bg-slate-50 rounded-3xl p-6 border border-slate-200/90 hover:border-electric-500/40 shadow-lg hover:shadow-2xl transition-all flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="px-2.5 py-1 rounded-md bg-emerald-500/10 text-emerald-700 font-mono text-[11px] font-semibold">CONCEPT ARCHITECTURE</span>
              <span class="font-mono text-xs text-slate-400">Mobile Application</span>
            </div>

            <!-- 3D Floating Mobile Device Mockup -->
            <div class="device-3d-frame rounded-2xl bg-navy-950 border border-slate-800 shadow-2xl overflow-hidden mb-6">
              <div class="px-3 py-2 bg-navy-900 border-b border-white/10 flex items-center justify-between">
                <span class="font-mono text-[10px] text-emerald-400">iOS &amp; Android Native Feel</span>
                <i data-lucide="smartphone" class="w-3.5 h-3.5 text-slate-400"></i>
              </div>
              <div class="p-4 bg-gradient-to-br from-navy-950 via-navy-900 to-emerald-600/20 flex items-center justify-center">
                <div class="w-44 rounded-2xl bg-navy-900 border border-white/15 p-3 space-y-2 shadow-inner">
                  <div class="w-10 h-1 mx-auto rounded-full bg-white/20"></div>
                  <div class="h-10 rounded-xl bg-gradient-to-r from-electric-500 to-emerald-400 p-2 flex items-center justify-between">
                    <span class="font-mono text-[9px] text-white font-bold">VIVEK TECH MOBILE</span>
                    <span class="w-3 h-3 rounded-full bg-white/30"></span>
                  </div>
                  <div class="grid grid-cols-2 gap-1.5">
                    <div class="h-8 rounded-lg bg-white/5 border border-white/10"></div>
                    <div class="h-8 rounded-lg bg-white/5 border border-white/10"></div>
                  </div>
                </div>
              </div>
            </div>

            <h3 class="font-display font-bold text-xl text-slate-900 mb-2">On-Demand Service &amp; Booking App</h3>
            <p class="text-slate-600 text-sm leading-relaxed">
              Sleek mobile application concept with real-time order tracking, push notifications, biometric login, and offline-first sync.
            </p>
          </div>

          <div class="pt-5 mt-5 border-t border-slate-200/80 flex items-center justify-between">
            <button type="button" data-preview-idx="4" class="preview-modal-btn text-xs font-mono font-semibold text-slate-700 hover:text-electric-600 flex items-center gap-1.5">
              <i data-lucide="maximize-2" class="w-3.5 h-3.5"></i> Inspect Interactive UI
            </button>
            <a 
              href="<?php echo getWhatsAppUrl('Hi VIVEK TECH, I want to build a Mobile Application.'); ?>"
              target="_blank"
              rel="noopener noreferrer"
              class="text-xs font-semibold text-electric-600 hover:text-yukt-orange flex items-center gap-1"
            >
              <span>Build Similar</span>
              <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
            </a>
          </div>
        </div>

        <!-- Concept 6: Digital Marketing Campaigns -->
        <div data-category="mobile-growth" class="portfolio-item perspective-stage group bg-slate-50 rounded-3xl p-6 border border-slate-200/90 hover:border-purple-500/40 shadow-lg hover:shadow-2xl transition-all flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="px-2.5 py-1 rounded-md bg-purple-500/10 text-purple-700 font-mono text-[11px] font-semibold">CONCEPT ARCHITECTURE</span>
              <span class="font-mono text-xs text-slate-400">Growth Campaign</span>
            </div>

            <!-- 3D Floating Campaign Studio Mockup -->
            <div class="device-3d-frame rounded-2xl bg-navy-950 border border-slate-800 shadow-2xl overflow-hidden mb-6">
              <div class="px-3 py-2 bg-navy-900 border-b border-white/10 flex items-center justify-between">
                <span class="font-mono text-[10px] text-purple-400">growth-studio.vivektech.concept</span>
                <i data-lucide="megaphone" class="w-3.5 h-3.5 text-yukt-orange"></i>
              </div>
              <div class="p-4 space-y-3 bg-gradient-to-br from-navy-950 via-navy-900 to-purple-600/20">
                <div class="flex items-center justify-between">
                  <span class="font-mono text-[10px] text-slate-300">MULTI-CHANNEL FUNNEL</span>
                  <span class="px-2 py-0.5 rounded bg-purple-500/30 text-purple-300 font-mono text-[9px]">AI CREATIVE</span>
                </div>
                <div class="space-y-1.5 pt-1">
                  <div class="w-full h-4 rounded bg-gradient-to-r from-electric-500 to-purple-500 flex items-center px-2 text-[9px] font-mono text-white">Search &amp; Social Discovery</div>
                  <div class="w-4/5 mx-auto h-4 rounded bg-gradient-to-r from-purple-500 to-yukt-orange flex items-center px-2 text-[9px] font-mono text-white">Interactive Landing Experience</div>
                  <div class="w-3/5 mx-auto h-4 rounded bg-emerald-500 flex items-center justify-center text-[9px] font-mono text-navy-950 font-bold">Direct WhatsApp Lead</div>
                </div>
              </div>
            </div>

            <h3 class="font-display font-bold text-xl text-slate-900 mb-2">Full-Funnel Growth &amp; Creative Campaign</h3>
            <p class="text-slate-600 text-sm leading-relaxed">
              Integrated SEO, paid media, and AI-assisted video creative system engineered to capture qualified leads directly into your sales pipeline.
            </p>
          </div>

          <div class="pt-5 mt-5 border-t border-slate-200/80 flex items-center justify-between">
            <button type="button" data-preview-idx="5" class="preview-modal-btn text-xs font-mono font-semibold text-slate-700 hover:text-electric-600 flex items-center gap-1.5">
              <i data-lucide="maximize-2" class="w-3.5 h-3.5"></i> Inspect Interactive UI
            </button>
            <a 
              href="<?php echo getWhatsAppUrl('Hi VIVEK TECH, I want to launch a Digital Marketing & AI Creative Campaign.'); ?>"
              target="_blank"
              rel="noopener noreferrer"
              class="text-xs font-semibold text-electric-600 hover:text-yukt-orange flex items-center gap-1"
            >
              <span>Build Similar</span>
              <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
            </a>
          </div>
        </div>

      </div>

      <!-- 42+ Live Production Client Deployments Preview Banner -->
      <div class="mt-14 p-8 rounded-3xl bg-slate-50 border border-slate-200/90 shadow-md reveal-up">
        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
          <div class="space-y-2 max-w-2xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-mono font-semibold">
              <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
              <span>42+ Live Production Websites Deployed</span>
            </div>
            <h3 class="font-display font-bold text-2xl text-slate-900 tracking-tight">
              Looking for Real-World Client Work?
            </h3>
            <p class="text-sm text-slate-600 leading-relaxed">
              Explore our live production registry of 42+ active commercial client websites across E-Commerce, Logistics, Healthcare, B2B Trading, and Corporate Portals.
            </p>
          </div>
          <div class="flex flex-wrap items-center gap-3 flex-shrink-0">
            <a href="portfolio.php#live-registry" class="px-6 py-3 rounded-xl font-display font-semibold text-xs sm:text-sm text-white bg-slate-900 hover:bg-electric-600 transition-colors shadow-md flex items-center gap-2">
              <span>View 42+ Live Client Websites</span>
              <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
          </div>
        </div>

        <!-- Featured Live Domain Badges Preview -->
        <div class="mt-6 pt-5 border-t border-slate-200 flex flex-wrap items-center gap-2">
          <span class="text-xs font-mono text-slate-500 mr-2">Featured Live Deployments:</span>
          <?php 
          $sampleDomains = ['bettersupplytrading.com', 'onestallcargo.com', 'kavexcourier.in', 'zenvixalaboratories.com', 'norvastore.in', 'scan2freight.com', 'muskaninteriors.in', 'mediskyindia.com'];
          foreach ($sampleDomains as $sd): ?>
            <a href="https://<?php echo $sd; ?>" target="_blank" rel="noopener noreferrer" class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-xs font-mono text-slate-700 hover:text-electric-600 hover:border-electric-400 transition-colors inline-flex items-center gap-1 shadow-xs">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
              <span><?php echo $sd; ?></span>
              <i data-lucide="external-link" class="w-3 h-3 text-slate-400"></i>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

    </div>
  </section>

  <!-- ==========================================
       SECTION 5: WHY CHOOSE VIVEK TECH?
  =========================================== -->
  <section id="why-vivektech" class="relative py-24 lg:py-32 bg-navy-950 text-white bg-grid-dark overflow-hidden">
    <!-- Subtle 3D Geometric Background Accents -->
    <div class="absolute -top-24 right-1/3 w-96 h-96 bg-electric-500/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-0 left-1/4 w-96 h-96 bg-yukt-orange/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        
        <!-- Left Sticky Intro Column (5 Cols) -->
        <div class="lg:col-span-5 space-y-6 reveal-up">
          <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/[0.05] border border-white/10 text-yukt-orange font-mono text-xs uppercase tracking-widest">
            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
            <span>The VIVEK TECH Advantage</span>
          </div>

          <h2 class="font-display font-bold text-3xl sm:text-4xl lg:text-5xl leading-tight tracking-tight">
            Why Partner With <span class="text-gradient-electric">VIVEK TECH?</span>
          </h2>

          <p class="text-slate-300 text-base sm:text-lg leading-relaxed">
            We bridge the gap between creative digital agency craftsmanship and rigorous software engineering—delivering solutions built around real commercial outcomes.
          </p>

          <!-- Decorative 3D-inspired Architecture Card -->
          <div class="p-6 rounded-3xl glass-dark border border-white/10 space-y-4">
            <div class="flex items-center gap-3">
              <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-electric-500 to-yukt-orange flex items-center justify-center text-white font-display font-bold">
                3D
              </div>
              <div>
                <div class="font-display font-semibold text-white">Direct Engineering Communication</div>
                <div class="font-mono text-xs text-slate-400">Zero bloated layers &bull; Fast execution</div>
              </div>
            </div>
            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
              Connect straight with our technical architects and creative strategists on WhatsApp for transparent milestones and rapid iterations.
            </p>
          </div>
        </div>

        <!-- Right 6 Core Pillars Grid (7 Cols) -->
        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5">
          
          <!-- Pillar 1 -->
          <div class="glass-dark rounded-2xl p-6 border border-white/10 hover:border-electric-400/50 transition-all group">
            <div class="w-11 h-11 rounded-xl bg-electric-500/15 border border-electric-400/30 flex items-center justify-center text-electric-400 mb-4 group-hover:scale-110 transition-transform">
              <i data-lucide="target" class="w-5 h-5"></i>
            </div>
            <h3 class="font-display font-bold text-lg text-white mb-2">Business-Focused Solutions</h3>
            <p class="text-sm text-slate-400 leading-relaxed">
              Every line of code and interface component is aligned with your customer acquisition, operational efficiency, and revenue goals.
            </p>
          </div>

          <!-- Pillar 2 -->
          <div class="glass-dark rounded-2xl p-6 border border-white/10 hover:border-electric-400/50 transition-all group">
            <div class="w-11 h-11 rounded-xl bg-yukt-orange/15 border border-yukt-orange/30 flex items-center justify-center text-yukt-orange mb-4 group-hover:scale-110 transition-transform">
              <i data-lucide="cpu" class="w-5 h-5"></i>
            </div>
            <h3 class="font-display font-bold text-lg text-white mb-2">Modern Technology</h3>
            <p class="text-sm text-slate-400 leading-relaxed">
              We build with future-ready web frameworks, cloud-native APIs, interactive 3D WebGL graphics, and secure databases.
            </p>
          </div>

          <!-- Pillar 3 -->
          <div class="glass-dark rounded-2xl p-6 border border-white/10 hover:border-electric-400/50 transition-all group">
            <div class="w-11 h-11 rounded-xl bg-emerald-500/15 border border-emerald-400/30 flex items-center justify-center text-emerald-400 mb-4 group-hover:scale-110 transition-transform">
              <i data-lucide="smartphone" class="w-5 h-5"></i>
            </div>
            <h3 class="font-display font-bold text-lg text-white mb-2">Responsive Design</h3>
            <p class="text-sm text-slate-400 leading-relaxed">
              Fluid, mobile-first layouts and touch-optimized interactions that look and perform flawlessly across smartphones, tablets, and desktops.
            </p>
          </div>

          <!-- Pillar 4 -->
          <div class="glass-dark rounded-2xl p-6 border border-white/10 hover:border-electric-400/50 transition-all group">
            <div class="w-11 h-11 rounded-xl bg-sky-500/15 border border-sky-400/30 flex items-center justify-center text-sky-400 mb-4 group-hover:scale-110 transition-transform">
              <i data-lucide="zap" class="w-5 h-5"></i>
            </div>
            <h3 class="font-display font-bold text-lg text-white mb-2">Performance and Scalability</h3>
            <p class="text-sm text-slate-400 leading-relaxed">
              Optimized assets, clean modular codebases, and scalable infrastructure built to grow smoothly alongside your user base.
            </p>
          </div>

          <!-- Pillar 5 -->
          <div class="glass-dark rounded-2xl p-6 border border-white/10 hover:border-yukt-orange/50 transition-all group">
            <div class="w-11 h-11 rounded-xl bg-purple-500/15 border border-purple-400/30 flex items-center justify-center text-purple-400 mb-4 group-hover:scale-110 transition-transform">
              <i data-lucide="sparkles" class="w-5 h-5"></i>
            </div>
            <h3 class="font-display font-bold text-lg text-white mb-2">AI-Powered Innovation</h3>
            <p class="text-sm text-slate-400 leading-relaxed">
              Practical integration of AI chatbots, intelligent workflows, and generative media to save time and amplify your competitive edge.
            </p>
          </div>

          <!-- Pillar 6 -->
          <div class="glass-dark rounded-2xl p-6 border border-white/10 hover:border-electric-400/50 transition-all group">
            <div class="w-11 h-11 rounded-xl bg-amber-500/15 border border-amber-400/30 flex items-center justify-center text-amber-400 mb-4 group-hover:scale-110 transition-transform">
              <i data-lucide="life-buoy" class="w-5 h-5"></i>
            </div>
            <h3 class="font-display font-bold text-lg text-white mb-2">Ongoing Technical Support</h3>
            <p class="text-sm text-slate-400 leading-relaxed">
              Dedicated post-launch maintenance, security updates, performance monitoring, and team training whenever you need us.
            </p>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION 6: VERIFIED LEADERSHIP & FOUNDERS
       “Meet the Technical Architects Behind Vivek Tech”
  =========================================== -->
  <section id="leadership" class="relative py-20 lg:py-28 bg-navy-950 text-white bg-grid-dark border-t border-white/10 overflow-hidden">
    <!-- Ambient Lighting Glows Behind Cards -->
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-electric-500/15 rounded-full blur-[130px] pointer-events-none"></div>
    <div class="absolute bottom-10 right-10 w-96 h-96 bg-yukt-orange/15 rounded-full blur-[130px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 relative z-10">
      
      <div class="max-w-3xl mx-auto text-center space-y-3 mb-14 reveal-up">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/[0.05] border border-white/10 text-electric-400 font-mono text-xs uppercase tracking-widest">
          <i data-lucide="shield-check" class="w-3.5 h-3.5 text-yukt-orange"></i>
          <span>Verified Leadership</span>
        </div>
        <h2 class="font-display font-bold text-3xl sm:text-4xl lg:text-5xl tracking-tight text-white">
          Meet the <span class="bg-gradient-to-r from-electric-400 via-cyan-400 to-electric-500 bg-clip-text text-transparent">Technical Architects</span> Behind Vivek Tech
        </h2>
        <p class="text-sm sm:text-base text-slate-300 max-w-2xl mx-auto leading-relaxed">
          Direct senior engineering access without junior hand-offs or middlemen. Connect directly with the Founders and lead architects who design and deploy your solutions.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
        <!-- Vivek Card (Founder) -->
        <div class="bg-navy-900/90 border border-white/15 rounded-3xl p-6 sm:p-8 text-white relative overflow-hidden shadow-2xl group hover:border-yukt-orange/60 transition-all reveal-up">
          <div class="absolute -top-16 -right-16 w-40 h-40 bg-yukt-orange/20 rounded-full blur-3xl pointer-events-none"></div>
          
          <div class="flex items-start justify-between gap-4 relative z-10">
            <div class="flex items-center gap-4">
              <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-yukt-orange to-amber-600 flex items-center justify-center text-white font-display font-bold text-2xl shadow-lg shadow-yukt-orange/30 group-hover:scale-105 transition-transform">
                AS
              </div>
              <div>
                <div class="flex items-center gap-2">
                  <h3 class="font-display font-bold text-xl sm:text-2xl text-white">Vivek</h3>
                  <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-semibold uppercase tracking-wider bg-yukt-orange/20 text-amber-300 border border-yukt-orange/30">Founder</span>
                </div>
                <div class="text-xs font-mono text-yukt-orange mt-0.5">Founder &amp; Lead Technical Architect</div>
                <div class="text-xs text-slate-300 mt-1">Web Applications &bull; High-Performance Backends &bull; DevOps</div>
              </div>
            </div>
          </div>

          <div class="mt-6 pt-5 border-t border-white/10 space-y-2.5 text-xs sm:text-sm relative z-10">
            <div class="flex items-center justify-between">
              <span class="text-slate-400 font-mono text-xs">Direct Line:</span>
              <a href="tel:+919334968355" class="font-mono text-slate-200 hover:text-white transition-colors font-medium">+91 93349 68355</a>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-slate-400 font-mono text-xs">WhatsApp Desk:</span>
              <a href="https://wa.me/919334968355?text=Hi%20Vivek%2C%20I%20would%20like%20to%20discuss%20a%20project%20with%20Vivek%20Tech." target="_blank" rel="noopener noreferrer" class="text-emerald-400 hover:text-emerald-300 font-mono text-xs flex items-center gap-1 font-semibold">
                <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
                <span>Direct WhatsApp &rarr;</span>
              </a>
            </div>
          </div>

          <div class="mt-5 pt-4 border-t border-white/10 flex flex-wrap items-center gap-2.5 relative z-10">
            <a href="<?php echo VIVEK_GITHUB; ?>" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-xl bg-white/5 hover:bg-white/15 border border-white/10 flex items-center gap-2 text-xs text-slate-300 hover:text-white transition-colors group">
              <?php echo getIconSvg('github', 'w-3.5 h-3.5 text-white group-hover:scale-110 transition-transform'); ?>
              <span class="font-mono">github.com/ranjeet2033</span>
            </a>
            <a href="<?php echo VIVEK_LINKEDIN; ?>" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-xl bg-white/5 hover:bg-blue-500/20 border border-white/10 flex items-center gap-2 text-xs text-slate-300 hover:text-white transition-colors group">
              <?php echo getIconSvg('linkedin', 'w-3.5 h-3.5 text-blue-400 group-hover:scale-110 transition-transform'); ?>
              <span>LinkedIn Profile</span>
            </a>
          </div>
        </div>

        <!-- Ranjeet Card (Co-Founder) -->
        <div class="bg-navy-900/90 border border-white/15 rounded-3xl p-6 sm:p-8 text-white relative overflow-hidden shadow-2xl group hover:border-electric-400/60 transition-all reveal-up">
          <div class="absolute -top-16 -right-16 w-40 h-40 bg-electric-500/20 rounded-full blur-3xl pointer-events-none"></div>
          
          <div class="flex items-start justify-between gap-4 relative z-10">
            <div class="flex items-center gap-4">
              <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-electric-600 to-blue-700 flex items-center justify-center text-white font-display font-bold text-2xl shadow-lg shadow-electric-600/30 group-hover:scale-105 transition-transform">
                RM
              </div>
              <div>
                <div class="flex items-center gap-2">
                  <h3 class="font-display font-bold text-xl sm:text-2xl text-white">Ranjeet</h3>
                  <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-semibold uppercase tracking-wider bg-electric-500/20 text-electric-300 border border-electric-400/30">Co-Founder</span>
                </div>
                <div class="text-xs font-mono text-electric-400 mt-0.5">Co-Founder &amp; Lead Solutions Architect</div>
                <div class="text-xs text-slate-300 mt-1">Cloud Systems &bull; Full-Stack Architecture &bull; AI Pipelines</div>
              </div>
            </div>
          </div>

          <div class="mt-6 pt-5 border-t border-white/10 space-y-2.5 text-xs sm:text-sm relative z-10">
            <div class="flex items-center justify-between">
              <span class="text-slate-400 font-mono text-xs">Direct Line:</span>
              <a href="tel:+917217645059" class="font-mono text-slate-200 hover:text-white transition-colors font-medium">+91 72176 45059</a>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-slate-400 font-mono text-xs">WhatsApp Desk:</span>
              <a href="https://wa.me/917217645059?text=Hi%20Ranjeet%2C%20I%20would%20like%20to%20discuss%20a%20project%20with%20Vivek%20Tech." target="_blank" rel="noopener noreferrer" class="text-emerald-400 hover:text-emerald-300 font-mono text-xs flex items-center gap-1 font-semibold">
                <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
                <span>Direct WhatsApp &rarr;</span>
              </a>
            </div>
          </div>

          <div class="mt-5 pt-4 border-t border-white/10 flex flex-wrap items-center gap-2.5 relative z-10">
            <a href="<?php echo RANJEET_GITHUB; ?>" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-xl bg-white/5 hover:bg-white/15 border border-white/10 flex items-center gap-2 text-xs text-slate-300 hover:text-white transition-colors group">
              <?php echo getIconSvg('github', 'w-3.5 h-3.5 text-white group-hover:scale-110 transition-transform'); ?>
              <span class="font-mono">github.com/ranjeet2033</span>
            </a>
            <a href="<?php echo RANJEET_LINKEDIN; ?>" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-xl bg-white/5 hover:bg-electric-500/20 border border-white/10 flex items-center gap-2 text-xs text-slate-300 hover:text-white transition-colors group">
              <?php echo getIconSvg('linkedin', 'w-3.5 h-3.5 text-electric-400 group-hover:scale-110 transition-transform'); ?>
              <span>LinkedIn Profile</span>
            </a>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ==========================================
       SECTION 6B: CLIENT SPECIAL OFFERS & AD LANDING DEALS
  =========================================== -->
  <section id="offers" class="relative py-20 lg:py-28 bg-slate-50 text-slate-900 bg-grid-light border-t border-slate-200 overflow-hidden">
    <div class="absolute top-0 right-1/4 w-96 h-96 bg-yukt-orange/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-1/4 w-96 h-96 bg-electric-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 relative z-10">
      <div class="max-w-3xl mx-auto text-center space-y-4 mb-14 reveal-up">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-yukt-orange/15 border border-yukt-orange/30 text-yukt-orangeDark font-mono text-xs uppercase tracking-widest font-bold">
          <span class="w-2 h-2 rounded-full bg-yukt-orange animate-ping"></span>
          <span><?php echo htmlspecialchars(OFFER_BADGE); ?> &bull; CODE: <?php echo htmlspecialchars(OFFER_CODE); ?></span>
        </div>
        <h2 class="font-display font-bold text-3xl sm:text-4xl lg:text-5xl tracking-tight text-slate-900">
          Exclusive <span class="text-gradient-brand">Client Launch Offers</span>
        </h2>
        <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
          <?php echo htmlspecialchars(OFFER_SUBTEXT); ?>
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($PROMO_OFFERS as $offer): ?>
          <?php
            $accentBorder = 'hover:border-electric-500/50';
            $badgeClass = 'bg-electric-500/10 text-electric-700 border-electric-500/25';
            if ($offer['accent'] === 'orange') {
              $accentBorder = 'border-yukt-orange/40 hover:border-yukt-orange';
              $badgeClass = 'bg-yukt-orange/15 text-yukt-orangeDark border-yukt-orange/30';
            } elseif ($offer['accent'] === 'emerald') {
              $accentBorder = 'hover:border-emerald-500/50';
              $badgeClass = 'bg-emerald-500/10 text-emerald-700 border-emerald-500/25';
            } elseif ($offer['accent'] === 'purple') {
              $accentBorder = 'hover:border-purple-500/50';
              $badgeClass = 'bg-purple-500/10 text-purple-700 border-purple-500/25';
            }
          ?>
          <article class="bg-white rounded-3xl p-6 border-2 border-slate-200/90 <?php echo $accentBorder; ?> shadow-xl shadow-slate-900/[0.04] flex flex-col justify-between transition-all hover:-translate-y-1 reveal-up">
            <div class="space-y-4">
              <div class="inline-flex items-center px-2.5 py-1 rounded-full border text-[10px] font-mono font-bold uppercase tracking-wider <?php echo $badgeClass; ?>">
                <?php echo htmlspecialchars($offer['badge']); ?>
              </div>

              <div>
                <h3 class="font-display font-bold text-xl text-slate-900 leading-snug">
                  <?php echo htmlspecialchars($offer['title']); ?>
                </h3>
                <div class="text-xs font-mono font-bold text-emerald-700 mt-1">
                  <?php echo htmlspecialchars($offer['offer_tag']); ?>
                </div>
              </div>

              <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                <?php echo htmlspecialchars($offer['desc']); ?>
              </p>

              <ul class="space-y-2 pt-2 border-t border-slate-100 text-xs text-slate-700">
                <?php foreach ($offer['highlights'] as $item): ?>
                  <li class="flex items-start gap-2">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                    <span><?php echo htmlspecialchars($item); ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>

            <div class="pt-5 mt-5 border-t border-slate-100 space-y-2">
              <a
                href="<?php echo getWhatsAppUrl($offer['wa_message']); ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="w-full py-3 px-4 rounded-xl font-display font-semibold text-xs sm:text-sm text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 shadow-lg shadow-emerald-600/20 flex items-center justify-center gap-2 transition-all"
              >
                <i data-lucide="message-circle" class="w-4 h-4"></i>
                <span>Claim on WhatsApp</span>
              </a>
              <button
                type="button"
                data-offer="<?php echo htmlspecialchars($offer['title']); ?>"
                class="open-offer-modal-btn w-full py-2 px-3 rounded-xl font-mono text-[11px] font-semibold text-slate-600 hover:text-electric-600 bg-slate-100 hover:bg-electric-50 transition-colors"
              >
                Customize Quote &rarr;
              </button>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION 6C: OFFICIAL COMPANY BROCHURE SHOWCASE
  =========================================== -->
  <section id="brochure" class="relative py-20 lg:py-28 bg-navy-950 text-white bg-grid-dark border-t border-white/10 overflow-hidden">
    <div class="absolute top-1/3 left-0 w-96 h-96 bg-electric-500/15 rounded-full blur-[130px] pointer-events-none"></div>
    <div class="absolute bottom-0 right-10 w-96 h-96 bg-yukt-orange/15 rounded-full blur-[130px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

        <!-- Left Column: Brochure Copy & Download Actions (6 Cols) -->
        <div class="lg:col-span-6 space-y-6 reveal-up">
          <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/[0.05] border border-white/10 text-electric-400 font-mono text-xs uppercase tracking-widest">
            <i data-lucide="book-open" class="w-3.5 h-3.5 text-yukt-orange"></i>
            <span>Official 2026 Company Profile</span>
          </div>

          <h2 class="font-display font-bold text-3xl sm:text-4xl lg:text-5xl tracking-tight text-white leading-tight">
            Download the <span class="text-gradient-electric">VIVEK TECH Brochure</span>
          </h2>

          <p class="text-slate-300 text-base sm:text-lg leading-relaxed">
            Explore our complete 8-page corporate brochure covering web architecture, custom software &amp; ERP/CRM, AI &amp; WhatsApp automation, performance marketing, and direct leadership contact QR codes.
          </p>

          <!-- Brochure Highlights -->
          <div class="grid grid-cols-2 gap-3 text-xs sm:text-sm">
            <div class="p-3.5 rounded-2xl bg-white/[0.04] border border-white/10 flex items-center gap-2.5">
              <i data-lucide="file-text" class="w-4 h-4 text-electric-400 shrink-0"></i>
              <span>8-Page Print-Ready A4 PDF</span>
            </div>
            <div class="p-3.5 rounded-2xl bg-white/[0.04] border border-white/10 flex items-center gap-2.5">
              <i data-lucide="layers" class="w-4 h-4 text-yukt-orange shrink-0"></i>
              <span>All 8 Core Tech Services</span>
            </div>
            <div class="p-3.5 rounded-2xl bg-white/[0.04] border border-white/10 flex items-center gap-2.5">
              <i data-lucide="qr-code" class="w-4 h-4 text-emerald-400 shrink-0"></i>
              <span>Direct WhatsApp &amp; Web QR</span>
            </div>
            <div class="p-3.5 rounded-2xl bg-white/[0.04] border border-white/10 flex items-center gap-2.5">
              <i data-lucide="shield-check" class="w-4 h-4 text-cyan-400 shrink-0"></i>
              <span>100% IP &amp; NDA Standards</span>
            </div>
          </div>

          <!-- Brochure Action Buttons -->
          <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 pt-2">
            <a
              href="<?php echo htmlspecialchars(BROCHURE_PDF_URL); ?>"
              download="VIVEK_TECH_Company_Brochure.pdf"
              data-track-brochure="section_pdf_download"
              class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-xl font-display font-bold text-sm text-white bg-gradient-to-r from-electric-600 to-blue-700 hover:from-electric-500 hover:to-blue-600 shadow-xl shadow-electric-600/30 border border-electric-400/30 transition-all hover:-translate-y-0.5"
            >
              <i data-lucide="download" class="w-4 h-4"></i>
              <span>Download Brochure (PDF)</span>
            </a>

            <a
              href="<?php echo htmlspecialchars(BROCHURE_VIEW_URL); ?>"
              target="_blank"
              rel="noopener noreferrer"
              data-track-brochure="section_interactive_view"
              class="inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl font-display font-semibold text-sm text-white bg-white/10 hover:bg-white/20 border border-white/15 transition-all"
            >
              <i data-lucide="external-link" class="w-4 h-4 text-electric-400"></i>
              <span>View Interactive Edition</span>
            </a>

            <a
              href="<?php echo getWhatsAppUrl('Hi VIVEK TECH, I downloaded your Company Brochure and would like to discuss a project.'); ?>"
              target="_blank"
              rel="noopener noreferrer"
              class="inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl font-display font-semibold text-sm text-white bg-emerald-600 hover:bg-emerald-500 border border-emerald-400/30 shadow-lg shadow-emerald-600/20 transition-all"
            >
              <i data-lucide="message-circle" class="w-4 h-4"></i>
              <span>Discuss on WhatsApp</span>
            </a>
          </div>
        </div>

        <!-- Right Column: Brochure Visual Preview Spread (6 Cols) -->
        <div class="lg:col-span-6 reveal-up">
          <div class="glass-dark rounded-3xl p-4 sm:p-6 border border-white/15 shadow-2xl space-y-4">
            <div class="flex items-center justify-between text-xs font-mono text-slate-400 pb-2 border-b border-white/10">
              <span>VIVEK_TECH_Company_Brochure.pdf</span>
              <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">2026 Edition</span>
            </div>

            <div class="grid grid-cols-12 gap-3 items-stretch">
              <!-- Main Cover Preview -->
              <a
                href="<?php echo htmlspecialchars(BROCHURE_VIEW_URL); ?>"
                target="_blank"
                rel="noopener noreferrer"
                data-track-brochure="preview_cover_click"
                class="col-span-8 rounded-2xl overflow-hidden border border-white/15 hover:border-electric-400 transition-all group shadow-xl block bg-navy-900"
              >
                <img
                  src="brochure/previews/page-1.png"
                  alt="VIVEK TECH Company Brochure Cover Preview"
                  loading="lazy"
                  class="w-full h-auto object-cover group-hover:scale-[1.02] transition-transform duration-300"
                >
              </a>

              <!-- Stacked Page Thumbnails -->
              <div class="col-span-4 flex flex-col justify-between gap-2.5">
                <a href="<?php echo htmlspecialchars(BROCHURE_VIEW_URL); ?>#page-3" target="_blank" rel="noopener noreferrer" data-track-brochure="preview_p3" class="rounded-xl overflow-hidden border border-white/15 hover:border-electric-400 transition-colors block bg-white">
                  <img src="brochure/previews/page-3.png" alt="Brochure Web Services Page" loading="lazy" class="w-full h-auto object-cover">
                </a>
                <a href="<?php echo htmlspecialchars(BROCHURE_VIEW_URL); ?>#page-5" target="_blank" rel="noopener noreferrer" data-track-brochure="preview_p5" class="rounded-xl overflow-hidden border border-white/15 hover:border-electric-400 transition-colors block bg-white">
                  <img src="brochure/previews/page-5.png" alt="Brochure AI Automation Page" loading="lazy" class="w-full h-auto object-cover">
                </a>
                <a href="<?php echo htmlspecialchars(BROCHURE_VIEW_URL); ?>#page-8" target="_blank" rel="noopener noreferrer" data-track-brochure="preview_p8" class="rounded-xl overflow-hidden border border-white/15 hover:border-electric-400 transition-colors block bg-navy-900">
                  <img src="brochure/previews/page-8.png" alt="Brochure Contact and QR Codes Page" loading="lazy" class="w-full h-auto object-cover">
                </a>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION 7: CONTACT SECTION — WHATSAPP LEAD GENERATION
  =========================================== -->
  <section id="contact" class="relative py-24 lg:py-32 bg-gradient-to-b from-navy-950 via-navy-900 to-navy-950 text-white overflow-hidden">
    <!-- Dramatic Spotlight Glows -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[350px] bg-gradient-to-r from-electric-500/25 via-electric-400/15 to-yukt-orange/25 rounded-full blur-[140px] pointer-events-none"></div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-10 relative z-10">
      <div class="glass-dark rounded-[32px] p-8 sm:p-12 lg:p-16 border border-white/15 shadow-2xl relative overflow-hidden">
        
        <!-- Top Decorative Corner Accent -->
        <div class="absolute -top-24 -right-24 w-56 h-56 rounded-full bg-gradient-to-br from-electric-500/30 to-yukt-orange/30 blur-2xl pointer-events-none"></div>

        <div class="text-center max-w-2xl mx-auto space-y-5 mb-10">
          <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-400/30 text-emerald-300 font-mono text-xs uppercase tracking-widest">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
            <span>Instant WhatsApp Consultation &bull; +91 93349 68355</span>
          </div>

          <h2 class="font-display font-bold text-4xl sm:text-5xl lg:text-6xl tracking-tight text-white">
            Have an Idea? <span class="text-gradient-electric">Let’s Build It.</span>
          </h2>

          <p class="text-slate-300 text-base sm:text-lg leading-relaxed">
            Tell us what you want to build. Let’s turn your idea into a powerful digital solution.
          </p>
        </div>

        <!-- Primary Direct WhatsApp CTA Button -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-12">
          <a 
            href="<?php echo getWhatsAppUrl('Hi VIVEK TECH, I want to discuss a project.'); ?>"
            target="_blank"
            rel="noopener noreferrer"
            class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-8 py-5 rounded-2xl font-display font-bold text-base sm:text-lg text-white bg-gradient-to-r from-yukt-orange via-amber-500 to-yukt-orange hover:from-yukt-orangeLight hover:to-amber-400 shadow-2xl shadow-yukt-orange/30 border border-amber-300/40 transition-all duration-300 hover:-translate-y-1 group"
          >
            <i data-lucide="message-circle" class="w-6 h-6"></i>
            <span>Discuss Your Project on WhatsApp</span>
            <i data-lucide="arrow-up-right" class="w-5 h-5 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform"></i>
          </a>
        </div>

        <!-- Interactive Custom WhatsApp Message Builder -->
        <div class="pt-10 border-t border-white/10">
          <div class="flex items-center justify-between flex-wrap gap-2 mb-4">
            <span class="font-mono text-xs uppercase tracking-wider text-slate-400">
              Optional: Customize Your Project Brief Before Opening WhatsApp
            </span>
            <span class="font-mono text-xs text-electric-400">Direct-to-Engineer Chat</span>
          </div>

          <!-- Selectable Service Pills -->
          <div class="flex flex-wrap gap-2 mb-5" id="wa-service-pills">
            <button type="button" data-service-pill="Website Development" class="wa-pill px-3.5 py-2 rounded-xl text-xs font-medium bg-white/[0.06] hover:bg-white/10 border border-white/10 text-slate-200 transition-all">
              + Website Development
            </button>
            <button type="button" data-service-pill="Software &amp; Mobile App" class="wa-pill px-3.5 py-2 rounded-xl text-xs font-medium bg-white/[0.06] hover:bg-white/10 border border-white/10 text-slate-200 transition-all">
              + Software &amp; App Development
            </button>
            <button type="button" data-service-pill="AI Automation" class="wa-pill px-3.5 py-2 rounded-xl text-xs font-medium bg-white/[0.06] hover:bg-white/10 border border-white/10 text-slate-200 transition-all">
              + AI Automation
            </button>
            <button type="button" data-service-pill="Digital Marketing" class="wa-pill px-3.5 py-2 rounded-xl text-xs font-medium bg-white/[0.06] hover:bg-white/10 border border-white/10 text-slate-200 transition-all">
              + Digital Marketing
            </button>
            <button type="button" data-service-pill="AI Creative Studio" class="wa-pill px-3.5 py-2 rounded-xl text-xs font-medium bg-white/[0.06] hover:bg-white/10 border border-white/10 text-slate-200 transition-all">
              + AI Marketing &amp; Creative Studio
            </button>
            <button type="button" data-service-pill="IT Consulting &amp; Training" class="wa-pill px-3.5 py-2 rounded-xl text-xs font-medium bg-white/[0.06] hover:bg-white/10 border border-white/10 text-slate-200 transition-all">
              + IT Consulting &amp; Training
            </button>
          </div>

          <div class="flex flex-col sm:flex-row gap-3">
            <label for="wa-custom-note" class="sr-only">Brief project description</label>
            <input 
              id="wa-custom-note" 
              type="text" 
              placeholder="Briefly describe your idea or timeline (e.g., E-commerce app with AI chatbot)..." 
              class="flex-1 px-4 py-3.5 rounded-xl bg-navy-950/90 border border-white/15 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-electric-400"
            />
            <button 
              id="wa-custom-send-btn" 
              type="button"
              class="px-6 py-3.5 rounded-xl font-display font-semibold text-sm text-white bg-electric-500 hover:bg-electric-400 transition-colors flex items-center justify-center gap-2 shrink-0 shadow-lg shadow-electric-500/25"
            >
              <span>Launch Custom Chat</span>
              <i data-lucide="send" class="w-4 h-4"></i>
            </button>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==========================================
       INTERACTIVE CONCEPT PREVIEW MODAL
  =========================================== -->
  <div id="portfolio-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-navy-950/80 backdrop-blur-md">
    <div class="glass-dark rounded-3xl max-w-2xl w-full p-6 sm:p-8 border border-white/15 shadow-2xl space-y-5 text-white">
      <div class="flex items-center justify-between border-b border-white/10 pb-4">
        <div>
          <span id="modal-category" class="font-mono text-xs text-electric-400 uppercase">CONCEPT ARCHITECTURE PREVIEW</span>
          <h3 id="modal-title" class="font-display font-bold text-2xl mt-0.5">Concept Title</h3>
        </div>
        <button type="button" id="close-modal-btn" class="p-2 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300" aria-label="Close Preview Modal">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <p id="modal-desc" class="text-slate-300 text-sm sm:text-base leading-relaxed"></p>

      <div class="p-4 rounded-2xl bg-navy-950/90 border border-white/10 space-y-2">
        <div class="font-mono text-xs text-yukt-orange uppercase">Key Architectural Highlights:</div>
        <ul id="modal-highlights" class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs sm:text-sm text-slate-300 font-mono"></ul>
      </div>

      <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2">
        <span class="text-xs text-slate-400 font-mono">Illustrative Concept &bull; Customizable for Your Brand</span>
        <a 
          id="modal-wa-link"
          href="<?php echo getWhatsAppUrl('Hi VIVEK TECH, I want to discuss a project.'); ?>"
          target="_blank"
          rel="noopener noreferrer"
          class="w-full sm:w-auto px-6 py-3 rounded-xl font-display font-semibold text-sm text-white bg-gradient-to-r from-electric-500 to-yukt-orange flex items-center justify-center gap-2 shadow-lg"
        >
          <span>Request This Architecture on WhatsApp</span>
          <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
        </a>
      </div>
    </div>
  </div>

  <!-- ==========================================
       APPLICATION LOGIC & THREE.JS 3D SCENES
  =========================================== -->
  <script>
    // Initialize Lucide icons
    if (window.lucide) {
      lucide.createIcons();
    }

    /* -----------------------------------------------------------
       1. SCROLL REVEAL & 3D TILT CARDS
    ----------------------------------------------------------- */
    const revealElements = document.querySelectorAll('.reveal-up');
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('active');
        }
      });
    }, { threshold: 0.12 });
    revealElements.forEach(el => revealObserver.observe(el));

    // 3D Perspective Tilt + Spotlight effect on Service Cards
    const tiltCards = document.querySelectorAll('.tilt-card');
    tiltCards.forEach(card => {
      card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        const centerX = rect.width / 2;
        const centerY = rect.height / 2;

        const rotateX = ((y - centerY) / centerY) * -6;
        const rotateY = ((x - centerX) / centerX) * 6;

        card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-4px)`;
        card.style.setProperty('--mouse-x', `${x}px`);
        card.style.setProperty('--mouse-y', `${y}px`);
      });

      card.addEventListener('mouseleave', () => {
        card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) translateY(0px)';
      });
    });

    /* -----------------------------------------------------------
       2. HERO LIVE CYBER-CODE MATRIX & TERMINAL ANIMATION
    ----------------------------------------------------------- */
    function initHeroCodeStage() {
      const stage = document.getElementById('hero-code-stage');
      const matrixCanvas = document.getElementById('hero-matrix-canvas');
      const codeLinesEl = document.getElementById('hero-code-lines');
      const typingEl = document.getElementById('hero-typing-line');
      const terminalEl = document.getElementById('hero-terminal-logs');
      const filenameEl = document.getElementById('hero-code-filename');
      const tabs = document.querySelectorAll('.hero-code-tab');

      if (!stage) return;

      // Lightweight Matrix Binary/Code Rain (pauses when off-screen)
      if (matrixCanvas) {
        const ctx = matrixCanvas.getContext('2d');
        const chars = '01<>{}[]/=$#VIVEKTECH';
        let cols = 0;
        let drops = [];
        let isVisible = true;
        let lastFrame = 0;
        let rafId = null;

        function resizeMatrix() {
          const w = stage.clientWidth || 460;
          const h = stage.clientHeight || 420;
          matrixCanvas.width = w;
          matrixCanvas.height = h;
          cols = Math.max(12, Math.floor(w / 18));
          drops = Array.from({ length: cols }, () => Math.floor(Math.random() * 20));
        }
        resizeMatrix();
        window.addEventListener('resize', resizeMatrix, { passive: true });

        function drawMatrix(ts) {
          rafId = null;
          if (!isVisible) return;
          if (ts - lastFrame > 65) {
            lastFrame = ts;
            ctx.fillStyle = 'rgba(4, 9, 20, 0.16)';
            ctx.fillRect(0, 0, matrixCanvas.width, matrixCanvas.height);
            ctx.font = '12px "JetBrains Mono", monospace';
            for (let i = 0; i < drops.length; i++) {
              const ch = chars[Math.floor(Math.random() * chars.length)];
              ctx.fillStyle = (i % 5 === 0) ? '#38BDF8' : ((i % 7 === 0) ? '#FF6B00' : '#10B981');
              ctx.fillText(ch, i * 18, drops[i] * 18);
              if (drops[i] * 18 > matrixCanvas.height && Math.random() > 0.975) {
                drops[i] = 0;
              }
              drops[i]++;
            }
          }
          rafId = requestAnimationFrame(drawMatrix);
        }

        if ('IntersectionObserver' in window) {
          const mObs = new IntersectionObserver((entries) => {
            isVisible = entries[0].isIntersecting;
            if (isVisible && !rafId) rafId = requestAnimationFrame(drawMatrix);
          }, { threshold: 0.02 });
          mObs.observe(stage);
        }
        rafId = requestAnimationFrame(drawMatrix);
      }

      // Live Code Snippets & Cyber Terminal Presets
      const codePresets = {
        web: {
          filename: 'deploy.ts',
          lines: [
            '<span class="text-slate-500">01</span> <span class="text-purple-400">import</span> { createApp } <span class="text-purple-400">from</span> <span class="text-emerald-400">"@vivektech/core"</span>;',
            '<span class="text-slate-500">02</span> <span class="text-purple-400">const</span> app = <span class="text-cyan-400">createApp</span>({ ssr: <span class="text-yukt-orange">true</span>, lcp: <span class="text-emerald-400">"0.4s"</span> });',
            '<span class="text-slate-500">03</span> app.<span class="text-cyan-400">connectAds</span>(<span class="text-emerald-400">"GoogleAds"</span>, <span class="text-emerald-400">"WhatsApp"</span>);',
            '<span class="text-slate-500">04</span> app.<span class="text-cyan-400">shield</span>({ ssl: <span class="text-yukt-orange">true</span>, nda: <span class="text-emerald-400">"strict"</span> });'
          ],
          typing: 'await app.deploy("vivektech.online"); // 99/100',
          logs: [
            '<span class="text-emerald-400">[OK]</span> Production bundle compiled (0 errors)',
            '<span class="text-cyan-400">[OK]</span> GTM-W34FPB97 &amp; WhatsApp Lead Active',
            '<span class="text-amber-300">[LIVE]</span> Edge node deployed in 38ms'
          ]
        },
        ai: {
          filename: 'ai-agent.py',
          lines: [
            '<span class="text-slate-500">01</span> <span class="text-purple-400">from</span> vivektech <span class="text-purple-400">import</span> WhatsAppAgent',
            '<span class="text-slate-500">02</span> bot = <span class="text-cyan-400">WhatsAppAgent</span>(reply_24x7=<span class="text-yukt-orange">True</span>)',
            '<span class="text-slate-500">03</span> bot.<span class="text-cyan-400">sync_crm</span>(brochure=<span class="text-emerald-400">"pdf"</span>)',
            '<span class="text-slate-500">04</span> lead = bot.<span class="text-cyan-400">qualify</span>(client_msg)'
          ],
          typing: 'bot.send_quote(client, code="VIVEK25")',
          logs: [
            '<span class="text-emerald-400">[AI]</span> Vector RAG synced (140+ services)',
            '<span class="text-cyan-400">[BOT]</span> WhatsApp auto-reply speed: 0.4s',
            '<span class="text-amber-300">[SYNC]</span> Hot lead routed to founder desk'
          ]
        },
        sec: {
          filename: 'security.sh',
          lines: [
            '<span class="text-slate-500">01</span> <span class="text-slate-400"># Zero-Trust &amp; 100% IP Pipeline</span>',
            '<span class="text-slate-500">02</span> vt-sec --tls=<span class="text-emerald-400">1.3</span> --waf=<span class="text-yukt-orange">strict</span>',
            '<span class="text-slate-500">03</span> vt-git --ip-rights=<span class="text-emerald-400">"100%"</span> --nda',
            '<span class="text-slate-500">04</span> vt-uptime --sla=<span class="text-cyan-400">99.98%</span> --alert'
          ],
          typing: 'echo "[PASS] Zero threats • IP Secured"',
          logs: [
            '<span class="text-emerald-400">[PASS]</span> TLS 1.3 + Security Headers active',
            '<span class="text-cyan-400">[PASS]</span> SQLi &amp; CSRF shields verified',
            '<span class="text-amber-300">[LOCK]</span> Full source &amp; DB IP ready'
          ]
        }
      };

      let activeKey = 'web';
      let charIdx = 0;
      let typeTimer = null;
      const tabKeys = ['web', 'ai', 'sec'];

      function renderCodeTab(key) {
        activeKey = key;
        const data = codePresets[key];
        if (!data) return;

        tabs.forEach(t => {
          const isMatch = t.getAttribute('data-code-tab') === key;
          t.className = isMatch
            ? 'hero-code-tab px-2.5 py-1 rounded-lg bg-electric-500 text-white font-semibold transition-all'
            : 'hero-code-tab px-2.5 py-1 rounded-lg bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white transition-all';
        });

        if (filenameEl) filenameEl.textContent = data.filename;
        if (codeLinesEl) codeLinesEl.innerHTML = data.lines.map(l => `<div class="truncate">${l}</div>`).join('');
        if (terminalEl) terminalEl.innerHTML = data.logs.map(l => `<div class="truncate">${l}</div>`).join('');

        if (typeTimer) clearInterval(typeTimer);
        charIdx = 0;
        if (typingEl) typingEl.textContent = '';
        typeTimer = setInterval(() => {
          if (!typingEl) return;
          charIdx++;
          typingEl.textContent = data.typing.slice(0, charIdx);
          if (charIdx >= data.typing.length) {
            clearInterval(typeTimer);
          }
        }, 28);
      }

      tabs.forEach(tab => {
        tab.addEventListener('click', () => {
          renderCodeTab(tab.getAttribute('data-code-tab'));
        });
      });

      renderCodeTab('web');

      // Gentle auto-cycle every 6s unless user interacts
      let autoPaused = false;
      stage.addEventListener('click', () => { autoPaused = true; }, { once: true });
      setInterval(() => {
        if (autoPaused) return;
        const nextIdx = (tabKeys.indexOf(activeKey) + 1) % tabKeys.length;
        renderCodeTab(tabKeys[nextIdx]);
      }, 6000);
    }

    /* -----------------------------------------------------------
       3. INTERACTIVE 3D PROCESS SECTION VISUALIZER
    ----------------------------------------------------------- */
    const processStageData = [
      {
        badge: 'STAGE 01 // DISCOVER',
        title: 'Understand the Business & Goals',
        desc: 'We deep-dive into your business model, target audience, and operational workflows to define a clear technical roadmap.',
        color: 0x0066ff,
        progress: '25%'
      },
      {
        badge: 'STAGE 02 // DESIGN',
        title: 'User Experience & Visual Direction',
        desc: 'We craft high-converting UI systems, interactive prototypes, and futuristic 3D brand visuals tailored to your customers.',
        color: 0xff6b00,
        progress: '50%'
      },
      {
        badge: 'STAGE 03 // DEVELOP',
        title: 'Build Reliable Digital Solutions',
        desc: 'Our engineers build fast, secure web platforms, custom software, and AI automation pipelines using modern architectures.',
        color: 0x10b981,
        progress: '75%'
      },
      {
        badge: 'STAGE 04 // LAUNCH & GROW',
        title: 'Deploy, Optimize, and Scale',
        desc: 'We launch with rigorous performance optimization, analytics telemetry, and ongoing technical & marketing growth support.',
        color: 0xa855f7,
        progress: '100%'
      }
    ];

    let updateProcess3DStage = null;

    function initProcess3DScene() {
      const wrapper = document.getElementById('process-canvas-wrapper');
      const canvas = document.getElementById('process-3d-canvas');
      if (!wrapper || !canvas || typeof THREE === 'undefined') return;

      let renderer;
      try {
        renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
      } catch (e) {
        return;
      }

      const w = wrapper.clientWidth || 400;
      const h = wrapper.clientHeight || 300;
      renderer.setSize(w, h);
      renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

      const scene = new THREE.Scene();
      const camera = new THREE.PerspectiveCamera(45, w / h, 0.1, 50);
      camera.position.set(0, 0, 4.8);

      const ambient = new THREE.AmbientLight(0xffffff, 0.7);
      scene.add(ambient);

      const pointLight = new THREE.PointLight(0x0066ff, 3, 15);
      pointLight.position.set(3, 3, 4);
      scene.add(pointLight);

      const accentLight = new THREE.PointLight(0xff6b00, 2, 15);
      accentLight.position.set(-3, -2, 3);
      scene.add(accentLight);

      const stageGeometries = [
        new THREE.OctahedronGeometry(1.25, 0),          // Stage 1: Discover
        new THREE.TorusKnotGeometry(0.8, 0.25, 80, 16), // Stage 2: Design
        new THREE.IcosahedronGeometry(1.25, 1),         // Stage 3: Develop
        new THREE.DodecahedronGeometry(1.3, 1)          // Stage 4: Launch & Grow
      ];

      const meshMat = new THREE.MeshStandardMaterial({
        color: 0x0066ff,
        roughness: 0.2,
        metalness: 0.8,
        wireframe: false,
        flatShading: true
      });
      const stageMesh = new THREE.Mesh(stageGeometries[0], meshMat);
      scene.add(stageMesh);

      const outerWireMat = new THREE.MeshBasicMaterial({
        color: 0x38bdf8,
        wireframe: true,
        transparent: true,
        opacity: 0.35
      });
      const outerWire = new THREE.Mesh(stageGeometries[0], outerWireMat);
      outerWire.scale.set(1.2, 1.2, 1.2);
      scene.add(outerWire);

      updateProcess3DStage = function(stageIdx) {
        const info = processStageData[stageIdx];
        if (!info) return;
        stageMesh.geometry = stageGeometries[stageIdx];
        outerWire.geometry = stageGeometries[stageIdx];
        meshMat.color.setHex(info.color);
        pointLight.color.setHex(info.color);
        stageMesh.scale.set(0.75, 0.75, 0.75);
      };

      window.addEventListener('resize', () => {
        const nw = wrapper.clientWidth || 400;
        const nh = wrapper.clientHeight || 300;
        camera.aspect = nw / nh;
        camera.updateProjectionMatrix();
        renderer.setSize(nw, nh);
      });

      let procVisible = true;
      let procRafId = null;

      if ('IntersectionObserver' in window) {
        const procObs = new IntersectionObserver((entries) => {
          procVisible = entries[0].isIntersecting;
          if (procVisible && !procRafId) {
            animateProcess();
          }
        }, { threshold: 0.02 });
        procObs.observe(wrapper);
      }

      function animateProcess() {
        procRafId = null;
        if (!procVisible) return;
        stageMesh.rotation.y += 0.008;
        stageMesh.rotation.x += 0.005;
        outerWire.rotation.y -= 0.005;
        stageMesh.scale.lerp(new THREE.Vector3(1, 1, 1), 0.08);
        renderer.render(scene, camera);
        procRafId = requestAnimationFrame(animateProcess);
      }
      animateProcess();
    }

    // Bind Process Stage UI Selection
    function selectProcessStage(index) {
      const data = processStageData[index];
      if (!data) return;

      document.getElementById('process-3d-badge').textContent = data.badge;
      document.getElementById('process-3d-title').textContent = data.title;
      document.getElementById('process-3d-desc').textContent = data.desc;
      document.getElementById('process-progress-bar').style.width = data.progress;

      // Update Cards
      document.querySelectorAll('.process-stage-card').forEach((card, idx) => {
        if (idx === index) {
          card.classList.add('border-electric-500/60', 'bg-electric-500/[0.08]');
        } else {
          card.classList.remove('border-electric-500/60', 'bg-electric-500/[0.08]');
        }
      });

      // Update Top Nodes
      document.querySelectorAll('.process-node-btn').forEach((btn, idx) => {
        const circle = btn.querySelector('span:first-child');
        const label = btn.querySelector('span:last-child');
        if (idx <= index) {
          circle.className = 'w-7 h-7 rounded-full bg-electric-500 border-4 border-navy-950 shadow-lg shadow-electric-500/50 flex items-center justify-center font-mono text-[11px] font-bold text-white transition-transform scale-125';
          label.className = 'mt-2 font-display text-xs sm:text-sm font-semibold text-white';
        } else {
          circle.className = 'w-7 h-7 rounded-full bg-navy-800 border-2 border-white/20 flex items-center justify-center font-mono text-[11px] font-bold text-slate-400 transition-transform';
          label.className = 'mt-2 font-display text-xs sm:text-sm font-semibold text-slate-400';
        }
      });

      if (updateProcess3DStage) updateProcess3DStage(index);
    }

    document.querySelectorAll('.process-stage-card').forEach(card => {
      card.addEventListener('click', () => {
        selectProcessStage(parseInt(card.getAttribute('data-stage-card'), 10));
      });
    });
    document.querySelectorAll('.process-node-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        selectProcessStage(parseInt(btn.getAttribute('data-stage'), 10));
      });
    });

    /* -----------------------------------------------------------
       4. PORTFOLIO FILTERING & INTERACTIVE MODAL
    ----------------------------------------------------------- */
    const filterBtns = document.querySelectorAll('.portfolio-filter-btn');
    const portfolioItems = document.querySelectorAll('.portfolio-item');

    filterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        const filter = btn.getAttribute('data-filter');

        filterBtns.forEach(b => {
          b.className = 'portfolio-filter-btn px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-all';
        });
        btn.className = 'portfolio-filter-btn px-4 py-2 rounded-xl text-xs font-semibold bg-slate-900 text-white shadow-md transition-all';

        portfolioItems.forEach(item => {
          if (filter === 'all' || item.getAttribute('data-category') === filter) {
            item.classList.remove('hidden');
            item.classList.add('flex');
          } else {
            item.classList.add('hidden');
            item.classList.remove('flex');
          }
        });
      });
    });

    // Concept Modal Data
    const conceptModalData = [
      {
        category: 'CONCEPT ARCHITECTURE // BUSINESS WEBSITE',
        title: 'Next-Gen Corporate Web Portal',
        desc: 'Designed for high-growth enterprises seeking an unforgettable digital presence. Combines interactive 3D WebGL storytelling, ultra-fast page transitions, and direct WhatsApp & CRM lead capture.',
        highlights: ['✓ Interactive 3D Hero Visuals', '✓ Mobile-First Responsive Grid', '✓ Technical SEO & Schema Ready', '✓ Direct WhatsApp Lead Funnels'],
        waText: 'Hi VIVEK TECH, I want to discuss building a Business Website like your Corporate Web Portal concept.'
      },
      {
        category: 'CONCEPT ARCHITECTURE // E-COMMERCE PLATFORM',
        title: 'Headless E-Commerce Storefront',
        desc: 'Engineered for high conversion rates and effortless product discovery. Features instant category filtering, streamlined checkout flows, and automated WhatsApp order notifications.',
        highlights: ['✓ Sub-Second Product Filtering', '✓ Multi-Currency & Payment Ready', '✓ Automated Inventory Sync', '✓ WhatsApp Cart Recovery'],
        waText: 'Hi VIVEK TECH, I want to discuss building an E-Commerce Platform.'
      },
      {
        category: 'CONCEPT ARCHITECTURE // SAAS DASHBOARD',
        title: 'Enterprise BI & SaaS Control Center',
        desc: 'A modular software interface concept for SaaS products and internal business operations, featuring real-time telemetry charts, role-based access control, and automated reporting.',
        highlights: ['✓ Real-Time Data Visualization', '✓ Role-Based Access Permissions', '✓ Dark & Light Theme Architecture', '✓ Custom API & Webhook Integrations'],
        waText: 'Hi VIVEK TECH, I want to discuss building a custom SaaS Dashboard or Software Platform.'
      },
      {
        category: 'CONCEPT ARCHITECTURE // AI AUTOMATION',
        title: 'Autonomous AI Support & Lead Engine',
        desc: 'An end-to-end AI workflow system that qualifies incoming inquiries 24/7, answers complex product questions using your company knowledge base, and routes hot leads to your team.',
        highlights: ['✓ Custom LLM Knowledge Retrieval', '✓ WhatsApp & Web Chat Integration', '✓ Automated CRM Pipeline Sync', '✓ 24/7 Instant Lead Qualification'],
        waText: 'Hi VIVEK TECH, I want to discuss implementing an AI Automation System.'
      },
      {
        category: 'CONCEPT ARCHITECTURE // MOBILE APPLICATION',
        title: 'On-Demand Service & Booking App',
        desc: 'Cross-platform mobile application concept for iOS and Android featuring smooth native animations, live order status tracking, push notifications, and secure payments.',
        highlights: ['✓ iOS & Android Native Experience', '✓ Real-Time Status & GPS Tracking', '✓ Push Notifications & Alerts', '✓ Secure Cloud Backend API'],
        waText: 'Hi VIVEK TECH, I want to discuss building a Mobile Application.'
      },
      {
        category: 'CONCEPT ARCHITECTURE // DIGITAL MARKETING',
        title: 'Full-Funnel Growth & Creative Campaign',
        desc: 'Combines high-converting landing pages, SEO authority building, paid ad campaigns, and AI-assisted video creatives to generate consistent, qualified business inquiries.',
        highlights: ['✓ Search & Social Ad Funnels', '✓ AI-Assisted Video & Ad Creatives', '✓ Conversion Rate Optimization', '✓ Direct WhatsApp Lead Attribution'],
        waText: 'Hi VIVEK TECH, I want to discuss a Digital Marketing & AI Creative Campaign.'
      }
    ];

    const portfolioModal = document.getElementById('portfolio-modal');
    const closeModalBtn = document.getElementById('close-modal-btn');

    document.querySelectorAll('.preview-modal-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const idx = parseInt(btn.getAttribute('data-preview-idx'), 10);
        const item = conceptModalData[idx];
        if (!item) return;

        document.getElementById('modal-category').textContent = item.category;
        document.getElementById('modal-title').textContent = item.title;
        document.getElementById('modal-desc').textContent = item.desc;

        const listEl = document.getElementById('modal-highlights');
        listEl.innerHTML = item.highlights.map(h => `<li class="text-slate-300">${h}</li>`).join('');

        document.getElementById('modal-wa-link').href = `https://wa.me/919334968355?text=${encodeURIComponent(item.waText)}`;

        portfolioModal.classList.remove('hidden');
        portfolioModal.classList.add('flex');
      });
    });

    if (closeModalBtn) {
      closeModalBtn.addEventListener('click', () => {
        portfolioModal.classList.add('hidden');
        portfolioModal.classList.remove('flex');
      });
    }
    if (portfolioModal) {
      portfolioModal.addEventListener('click', (e) => {
        if (e.target === portfolioModal) {
          portfolioModal.classList.add('hidden');
          portfolioModal.classList.remove('flex');
        }
      });
    }

    /* -----------------------------------------------------------
       5. INTERACTIVE WHATSAPP PROJECT CONFIGURATOR
    ----------------------------------------------------------- */
    const selectedServices = new Set();
    const servicePills = document.querySelectorAll('.wa-pill');

    servicePills.forEach(pill => {
      pill.addEventListener('click', () => {
        const serviceName = pill.getAttribute('data-service-pill');
        if (selectedServices.has(serviceName)) {
          selectedServices.delete(serviceName);
          pill.className = 'wa-pill px-3.5 py-2 rounded-xl text-xs font-medium bg-white/[0.06] hover:bg-white/10 border border-white/10 text-slate-200 transition-all';
        } else {
          selectedServices.add(serviceName);
          pill.className = 'wa-pill px-3.5 py-2 rounded-xl text-xs font-medium bg-electric-500 text-white border border-electric-400 shadow-md shadow-electric-500/25 transition-all';
        }
      });
    });

    const customSendBtn = document.getElementById('wa-custom-send-btn');
    const customNoteInput = document.getElementById('wa-custom-note');

    if (customSendBtn) {
      customSendBtn.addEventListener('click', () => {
        const servicesList = Array.from(selectedServices);
        const note = customNoteInput ? customNoteInput.value.trim() : '';

        let message = 'Hi VIVEK TECH, I want to discuss a project.';
        if (servicesList.length > 0) {
          message += ` Services needed: ${servicesList.join(', ')}.`;
        }
        if (note) {
          message += ` Project details: ${note}`;
        }

        const waUrl = `https://wa.me/919334968355?text=${encodeURIComponent(message)}`;
        window.open(waUrl, '_blank', 'noopener,noreferrer');
      });
    }

    /* -----------------------------------------------------------
       6. START CODE ANIMATION, OFFER SLIDER & LAZY-LOAD PROCESS 3D
    ----------------------------------------------------------- */
    function initOfferSlider() {
      const track = document.getElementById('offerSliderTrack');
      const prevBtn = document.getElementById('offerSliderPrev');
      const nextBtn = document.getElementById('offerSliderNext');
      const dots = document.querySelectorAll('.offer-slider-dot');
      if (!track) return;

      const cards = track.querySelectorAll('.offer-slide-card');
      let currentIdx = 0;

      function updateDots(idx) {
        dots.forEach((d, i) => {
          d.className = (i === idx)
            ? 'offer-slider-dot h-2 rounded-full transition-all w-6 bg-yukt-orange'
            : 'offer-slider-dot h-2 rounded-full transition-all w-2 bg-slate-300 hover:bg-slate-400';
        });
      }

      function goToSlide(idx) {
        if (!cards.length) return;
        currentIdx = (idx + cards.length) % cards.length;
        const target = cards[currentIdx];
        track.scrollTo({ left: target.offsetLeft - track.offsetLeft, behavior: 'smooth' });
        updateDots(currentIdx);
      }

      prevBtn?.addEventListener('click', () => goToSlide(currentIdx - 1));
      nextBtn?.addEventListener('click', () => goToSlide(currentIdx + 1));
      dots.forEach((dot) => {
        dot.addEventListener('click', () => goToSlide(parseInt(dot.getAttribute('data-slide-idx'), 10) || 0));
      });

      let sliderPaused = false;
      track.addEventListener('mouseenter', () => { sliderPaused = true; });
      track.addEventListener('mouseleave', () => { sliderPaused = false; });
      track.addEventListener('touchstart', () => { sliderPaused = true; }, { passive: true });

      setInterval(() => {
        if (!sliderPaused && window.innerWidth < 1024) {
          goToSlide(currentIdx + 1);
        }
      }, 4500);
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', () => {
        initHeroCodeStage();
        initOfferSlider();
      });
    } else {
      initHeroCodeStage();
      initOfferSlider();
    }

    function bootLazyProcess3D() {
      const processSection = document.getElementById('process');
      if (!processSection) return;

      const loadThreeAndMount = () => {
        if (typeof THREE !== 'undefined') {
          initProcess3DScene();
          return;
        }
        const script = document.createElement('script');
        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js';
        script.async = true;
        script.onload = initProcess3DScene;
        document.body.appendChild(script);
      };

      if ('IntersectionObserver' in window) {
        let mounted = false;
        const pObs = new IntersectionObserver((entries) => {
          if (entries[0].isIntersecting && !mounted) {
            mounted = true;
            pObs.disconnect();
            loadThreeAndMount();
          }
        }, { rootMargin: '250px 0px' });
        pObs.observe(processSection);
      } else {
        loadThreeAndMount();
      }
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', bootLazyProcess3D);
    } else {
      bootLazyProcess3D();
    }
  </script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
