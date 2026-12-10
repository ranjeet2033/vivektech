<?php
$activePage = 'services';
$pageTitle = 'Professional Business Websites from ₹4,999 | VIVEK TECH';
$pageDesc = 'Get a mobile-friendly, fast business website from Vivek Tech starting at ₹4,999. WhatsApp lead integration, SSL, SEO & 3-5 day launch.';
$showOfferPopup = false;
require_once __DIR__ . '/includes/header.php';

$scriptVersion = filemtime(__DIR__ . '/assets/js/website-offer.js');
$offerMessage = 'Hi Vivek Tech, I am interested in the business website offer starting at ₹4,999. Please share the package details.';
$formConversion = GOOGLE_ADS_ID . '/' . GOOGLE_ADS_FORM_LABEL;
$phoneConversion = GOOGLE_ADS_PHONE_LABEL ? GOOGLE_ADS_ID . '/' . GOOGLE_ADS_PHONE_LABEL : '';
$whatsAppConversion = GOOGLE_ADS_OFFER_WA_LABEL ? GOOGLE_ADS_ID . '/' . GOOGLE_ADS_OFFER_WA_LABEL : '';
?>

<!-- ==========================================================================
     SECTION 1: EXECUTIVE HERO BANNER (FITS CLEANLY ABOVE THE FOLD ON LAPTOPS)
========================================================================== -->
<section
  class="relative pt-8 pb-14 sm:pt-10 sm:pb-16 lg:pt-10 lg:pb-20 bg-navy-950 text-white overflow-hidden"
  style="background-image: radial-gradient(ellipse 75% 55% at 20% 10%, rgba(0, 102, 255, 0.22), transparent 65%), radial-gradient(ellipse 55% 45% at 85% 20%, rgba(255, 107, 0, 0.14), transparent 60%), linear-gradient(to right, rgba(255,255,255,0.03) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.03) 1px, transparent 1px); background-size: 100% 100%, 100% 100%, 48px 48px, 48px 48px;"
>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 relative z-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">

      <!-- Left Column: Executive Offer Copy, WhatsApp CTA, Call CTA & Instagram (7 Cols) -->
      <div class="lg:col-span-7 space-y-4 sm:space-y-5">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-yukt-orange/15 border border-yukt-orange/45 text-amber-300 font-mono text-[10px] sm:text-xs font-bold uppercase tracking-wider">
          <span class="w-1.5 h-1.5 rounded-full bg-yukt-orange animate-ping shrink-0"></span>
          <span>BUSINESS LAUNCH OFFER &bull; CODE: <?php echo htmlspecialchars(OFFER_CODE); ?></span>
        </div>

        <h1
          class="font-display font-extrabold text-[1.75rem] sm:text-4xl lg:text-[2.35rem] xl:text-[2.65rem] text-white tracking-[-0.015em]"
          style="line-height: 1.28; color: #FFFFFF;"
        >
          Get a High-Converting Business Website Starting at <span class="text-amber-300 whitespace-nowrap" style="color: #FCD34D;">₹4,999</span>
        </h1>

        <p class="text-sm sm:text-base text-slate-200 leading-relaxed max-w-xl" style="color: #E2E8F0;">
          Fast, mobile-first websites engineered to convert Google &amp; Instagram Ad visitors into daily <strong class="text-white">WhatsApp enquiries</strong> and <strong class="text-white">phone calls</strong> — launched in 3–5 days.
        </p>

        <!-- Compact Glass Price & Guarantee Highlight Card -->
        <div class="inline-flex flex-wrap items-center gap-3 sm:gap-5 px-4 py-2.5 rounded-2xl bg-white/[0.05] border border-white/15 backdrop-blur-sm">
          <div class="flex items-baseline gap-2">
            <span class="font-display font-extrabold text-2xl sm:text-3xl text-amber-300">₹4,999</span>
            <span class="font-mono text-xs text-slate-400 line-through">₹9,999</span>
            <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 font-mono text-[10px] font-bold">50% OFF</span>
          </div>
          <div class="hidden sm:block h-6 w-px bg-white/15"></div>
          <div class="flex items-center gap-4 text-[11px] sm:text-xs font-mono text-slate-200">
            <span class="flex items-center gap-1.5"><?php echo getIconSvg('clock', 'w-3.5 h-3.5 text-electric-400'); ?> 3–5 Days</span>
            <span class="flex items-center gap-1.5"><?php echo getIconSvg('shield-check', 'w-3.5 h-3.5 text-emerald-400'); ?> No Hidden Fee</span>
          </div>
        </div>

        <!-- Primary Action CTAs: WhatsApp + Calling -->
        <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 sm:gap-3 pt-1">
          <a
            href="<?php echo htmlspecialchars(getWhatsAppUrl($offerMessage), ENT_QUOTES); ?>"
            target="_blank"
            rel="noopener noreferrer"
            data-offer-whatsapp
            data-conversion="<?php echo htmlspecialchars($whatsAppConversion, ENT_QUOTES); ?>"
            style="background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);"
            class="px-3.5 sm:px-6 py-3 sm:py-3.5 rounded-xl font-display font-bold text-xs sm:text-sm text-white shadow-xl shadow-emerald-600/25 border border-emerald-300/40 flex items-center justify-center gap-2 hover:brightness-110 hover:-translate-y-0.5 transition-all whitespace-nowrap"
          >
            <?php echo getIconSvg('whatsapp', 'w-4 h-4 sm:w-5 sm:h-5 text-white shrink-0'); ?>
            <span class="sm:hidden">WhatsApp Us</span>
            <span class="hidden sm:inline">WhatsApp: +91 93349 68355</span>
          </a>

          <a
            href="tel:+<?php echo PHONE_RAW; ?>"
            data-offer-call
            data-conversion="<?php echo htmlspecialchars($phoneConversion, ENT_QUOTES); ?>"
            class="px-3.5 sm:px-6 py-3 sm:py-3.5 rounded-xl font-display font-bold text-xs sm:text-sm text-white bg-gradient-to-r from-electric-600 to-blue-700 hover:from-electric-500 hover:to-blue-600 shadow-xl shadow-electric-600/25 border border-electric-400/40 flex items-center justify-center gap-2 hover:-translate-y-0.5 transition-all whitespace-nowrap"
          >
            <?php echo getIconSvg('phone', 'w-4 h-4 text-white shrink-0'); ?>
            <span class="sm:hidden">Call Now</span>
            <span class="hidden sm:inline">Call: <?php echo PHONE_NUMBER; ?></span>
          </a>
        </div>

        <!-- Secondary Row: Instagram + Brochure PDF + Portfolio -->
        <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5">
          <a
            href="<?php echo htmlspecialchars(INSTAGRAM_URL, ENT_QUOTES); ?>"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-pink-500/15 hover:bg-pink-500/25 border border-pink-400/35 text-pink-200 hover:text-white text-[11px] sm:text-xs font-semibold transition-all whitespace-nowrap"
          >
            <?php echo getIconSvg('instagram', 'w-3.5 h-3.5 text-pink-400 shrink-0'); ?>
            <span class="sm:hidden">@vivektech.online</span>
            <span class="hidden sm:inline">Instagram: @vivektech.online</span>
          </a>

          <a
            href="<?php echo htmlspecialchars(BROCHURE_PDF_URL, ENT_QUOTES); ?>"
            download="VIVEK_TECH_Company_Brochure.pdf"
            data-track-brochure="offer4999_hero_pdf"
            class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/[0.06] hover:bg-white/15 border border-white/15 text-slate-200 hover:text-white text-[11px] sm:text-xs font-semibold transition-all whitespace-nowrap"
          >
            <svg class="w-3.5 h-3.5 text-electric-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
            <span>Brochure (PDF)</span>
          </a>

          <a
            href="portfolio.php"
            class="hidden sm:inline-flex items-center gap-1 text-xs font-mono text-electric-400 hover:text-electric-300 transition-colors ml-1"
          >
            <span>42+ Live Websites &rarr;</span>
          </a>
        </div>
      </div>

      <!-- Right Column: Sleek Elevated Quote Form Card (5 Cols) -->
      <div class="lg:col-span-5">
        <div id="website-quote" style="isolation: isolate;" class="bg-white text-slate-900 rounded-2xl sm:rounded-3xl shadow-2xl shadow-black/60 border border-white/20 overflow-hidden scroll-mt-28">
          <div class="h-1.5 w-full bg-gradient-to-r from-electric-500 via-cyan-400 to-yukt-orange"></div>

          <div class="p-4 sm:p-6 space-y-3.5">
            <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3">
              <div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-mono text-[10px] font-bold uppercase tracking-wider mb-1">
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                  <span>Free 24-Hr Scope &amp; Demo</span>
                </div>
                <h2 class="font-display font-bold text-lg sm:text-xl text-slate-900 tracking-tight">Get Your Free Website Quote</h2>
              </div>
              <span class="px-2.5 py-1 rounded-lg bg-amber-50 border border-amber-200 font-mono text-[11px] font-bold text-yukt-orangeDark shrink-0">₹4,999+</span>
            </div>

            <form
              action="api/contact-submit.php"
              method="post"
              id="website-offer-form"
              data-whatsapp-url="<?php echo htmlspecialchars(WHATSAPP_BASE_URL, ENT_QUOTES); ?>"
              data-conversion="<?php echo htmlspecialchars($formConversion, ENT_QUOTES); ?>"
              class="space-y-2.5"
            >
              <input type="hidden" name="service_needed" value="<?php echo htmlspecialchars(WEBSITE_OFFER_SERVICE, ENT_QUOTES); ?>">
              <div hidden aria-hidden="true">
                <label for="offer-website">Website</label>
                <input id="offer-website" name="website_honey" tabindex="-1" autocomplete="off">
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div>
                  <label for="offerName" class="block text-[10px] font-mono font-bold uppercase tracking-wider text-slate-700 mb-1">Name <span class="text-yukt-orange">*</span></label>
                  <input id="offerName" name="full_name" autocomplete="name" maxlength="150" required placeholder="Your Name" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-electric-600 focus:bg-white transition-all">
                </div>
                <div>
                  <label for="offerPhone" class="block text-[10px] font-mono font-bold uppercase tracking-wider text-slate-700 mb-1">Phone / WhatsApp</label>
                  <input id="offerPhone" name="phone" type="tel" autocomplete="tel" maxlength="40" placeholder="+91 98765 43210" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-electric-600 focus:bg-white transition-all">
                </div>
              </div>

              <div>
                <label for="offerEmail" class="block text-[10px] font-mono font-bold uppercase tracking-wider text-slate-700 mb-1">Email <span class="text-yukt-orange">*</span></label>
                <input id="offerEmail" name="email" type="email" autocomplete="email" maxlength="150" required placeholder="you@company.com" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-electric-600 focus:bg-white transition-all">
              </div>

              <div>
                <label for="offerMessage" class="block text-[10px] font-mono font-bold uppercase tracking-wider text-slate-700 mb-1">What does your business need? <span class="text-yukt-orange">*</span></label>
                <textarea id="offerMessage" name="message" rows="2" maxlength="2500" required placeholder="e.g. 5-page business website with WhatsApp enquiry button..." class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-electric-600 focus:bg-white transition-all resize-y"></textarea>
              </div>

              <button type="submit" class="w-full py-3 px-4 rounded-xl font-display font-bold text-xs sm:text-sm text-white bg-gradient-to-r from-electric-600 to-blue-700 hover:from-electric-500 hover:to-blue-600 shadow-lg shadow-electric-600/25 flex items-center justify-center gap-2 transition-all">
                <span>Send Free Quote Enquiry</span>
                <?php echo getIconSvg('arrow-right', 'w-4 h-4'); ?>
              </button>

              <p class="text-[10px] text-slate-500 text-center">
                Fixed scope &amp; price shared before work starts. <a href="privacy-policy.php" class="text-electric-600 hover:underline font-medium">Privacy policy</a>
              </p>

              <p class="website-offer__feedback hidden" role="status" aria-live="polite" hidden></p>
            </form>

            <!-- Quick Direct Talk Strip Inside Card -->
            <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between text-[11px] sm:text-xs">
              <a
                href="<?php echo htmlspecialchars(getWhatsAppUrl($offerMessage), ENT_QUOTES); ?>"
                target="_blank"
                rel="noopener noreferrer"
                data-offer-whatsapp
                data-conversion="<?php echo htmlspecialchars($whatsAppConversion, ENT_QUOTES); ?>"
                class="inline-flex items-center gap-1.5 font-semibold text-emerald-700 hover:text-emerald-800"
              >
                <?php echo getIconSvg('whatsapp', 'w-3.5 h-3.5 text-emerald-600'); ?>
                <span>Instant WhatsApp</span>
              </a>
              <a
                href="tel:+<?php echo PHONE_RAW; ?>"
                data-offer-call
                data-conversion="<?php echo htmlspecialchars($phoneConversion, ENT_QUOTES); ?>"
                class="inline-flex items-center gap-1.5 font-semibold text-electric-600 hover:text-electric-700"
              >
                <?php echo getIconSvg('phone', 'w-3.5 h-3.5'); ?>
                <span><?php echo PHONE_NUMBER; ?></span>
              </a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Smooth Curved Transition into Light Section -->
  <div class="absolute bottom-0 left-0 right-0 h-6 sm:h-10 overflow-hidden pointer-events-none z-20">
    <svg class="w-full h-full text-white" viewBox="0 0 1440 40" fill="none" preserveAspectRatio="none">
      <path d="M0,40 L1440,40 L1440,12 C1080,36 360,0 0,20 Z" fill="currentColor"/>
    </svg>
  </div>
</section>

<!-- ==========================================================================
     SECTION 2: TRUST METRICS & WHAT'S INCLUDED IN EVERY WEBSITE
========================================================================== -->
<section class="py-12 sm:py-16 bg-white text-slate-900 border-b border-slate-200/80">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 space-y-10 sm:space-y-12">

    <!-- 4 Trust Proof Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
      <div class="rounded-2xl p-4 sm:p-5 bg-slate-50 border border-slate-200/80 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-electric-50 text-electric-600 flex items-center justify-center shrink-0">
          <?php echo getIconSvg('globe', 'w-5 h-5'); ?>
        </div>
        <div>
          <div class="font-display font-bold text-base sm:text-xl text-slate-900 leading-tight">42+ Live</div>
          <div class="text-[11px] sm:text-xs text-slate-500">Client Websites</div>
        </div>
      </div>
      <div class="rounded-2xl p-4 sm:p-5 bg-slate-50 border border-slate-200/80 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
          <?php echo getIconSvg('zap', 'w-5 h-5'); ?>
        </div>
        <div>
          <div class="font-display font-bold text-base sm:text-xl text-slate-900 leading-tight">3–5 Days</div>
          <div class="text-[11px] sm:text-xs text-slate-500">Fast Launch</div>
        </div>
      </div>
      <div class="rounded-2xl p-4 sm:p-5 bg-slate-50 border border-slate-200/80 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-amber-50 text-yukt-orange flex items-center justify-center shrink-0">
          <?php echo getIconSvg('shield-check', 'w-5 h-5'); ?>
        </div>
        <div>
          <div class="font-display font-bold text-base sm:text-xl text-slate-900 leading-tight">100% IP</div>
          <div class="text-[11px] sm:text-xs text-slate-500">Full Ownership</div>
        </div>
      </div>
      <div class="rounded-2xl p-4 sm:p-5 bg-slate-50 border border-slate-200/80 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center shrink-0">
          <?php echo getIconSvg('users', 'w-5 h-5'); ?>
        </div>
        <div>
          <div class="font-display font-bold text-base sm:text-xl text-slate-900 leading-tight">Direct Team</div>
          <div class="text-[11px] sm:text-xs text-slate-500">No Middlemen</div>
        </div>
      </div>
    </div>

    <!-- 6-Card Core Features Grid -->
    <div>
      <div class="max-w-2xl mb-7 sm:mb-9 space-y-2">
        <span class="font-mono text-[11px] font-bold uppercase tracking-widest text-electric-600">Built for Enquiries &amp; Speed</span>
        <h2 class="font-display font-bold text-2xl sm:text-3xl lg:text-4xl text-slate-900 tracking-tight">
          Everything Included to Grow Your Business Online
        </h2>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
        <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/90 hover:border-electric-400/50 transition-colors space-y-2">
          <div class="w-9 h-9 rounded-xl bg-electric-500/10 text-electric-600 flex items-center justify-center">
            <?php echo getIconSvg('code-2', 'w-4 h-4'); ?>
          </div>
          <h3 class="font-display font-bold text-base text-slate-900">Mobile-First Responsive Design</h3>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Looks crisp and effortless on phones, tablets, and desktops where 80%+ of ad clicks happen.</p>
        </div>

        <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/90 hover:border-emerald-400/50 transition-colors space-y-2">
          <div class="w-9 h-9 rounded-xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center">
            <?php echo getIconSvg('whatsapp', 'w-4 h-4'); ?>
          </div>
          <h3 class="font-display font-bold text-base text-slate-900">WhatsApp &amp; Click-to-Call Funnels</h3>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Dedicated WhatsApp chat buttons and instant dialler links so customers reach you in 1 tap.</p>
        </div>

        <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/90 hover:border-amber-400/50 transition-colors space-y-2">
          <div class="w-9 h-9 rounded-xl bg-amber-500/10 text-yukt-orange flex items-center justify-center">
            <?php echo getIconSvg('trending-up', 'w-4 h-4'); ?>
          </div>
          <h3 class="font-display font-bold text-base text-slate-900">Google &amp; Meta Ads Ready</h3>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Clean conversion tracking setup (GTM, Google Ads, Meta Pixel) so you measure every enquiry.</p>
        </div>

        <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/90 hover:border-sky-400/50 transition-colors space-y-2">
          <div class="w-9 h-9 rounded-xl bg-sky-500/10 text-sky-600 flex items-center justify-center">
            <?php echo getIconSvg('zap', 'w-4 h-4'); ?>
          </div>
          <h3 class="font-display font-bold text-base text-slate-900">Fast Load Speed &amp; SEO Basics</h3>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Lightweight code, clean meta tags, and fast Core Web Vitals for lower ad CPC and better rankings.</p>
        </div>

        <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/90 hover:border-indigo-400/50 transition-colors space-y-2">
          <div class="w-9 h-9 rounded-xl bg-indigo-500/10 text-indigo-600 flex items-center justify-center">
            <?php echo getIconSvg('lock', 'w-4 h-4'); ?>
          </div>
          <h3 class="font-display font-bold text-base text-slate-900">Free SSL &amp; Security Hardening</h3>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">HTTPS encryption, spam-protected enquiry forms, and clean production deployment included.</p>
        </div>

        <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/90 hover:border-purple-400/50 transition-colors space-y-2">
          <div class="w-9 h-9 rounded-xl bg-purple-500/10 text-purple-600 flex items-center justify-center">
            <?php echo getIconSvg('file-text', 'w-4 h-4'); ?>
          </div>
          <h3 class="font-display font-bold text-base text-slate-900">Clear Scope &amp; Dedicated Support</h3>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Transparent milestone confirmation before starting, plus direct WhatsApp support after launch.</p>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ==========================================================================
     SECTION 3: TRANSPARENT WEBSITE PACKAGES (HORIZONTAL SWIPE ON MOBILE)
========================================================================== -->
<section class="py-14 sm:py-16 lg:py-20 bg-slate-50 text-slate-900 bg-grid-light border-b border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 mb-8 sm:mb-10">
      <div class="space-y-2 max-w-2xl">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-electric-500/10 border border-electric-500/20 text-electric-600 font-mono text-[10px] sm:text-xs font-bold uppercase tracking-widest">
          <span>Transparent Website Packages</span>
        </div>
        <h2 class="font-display font-bold text-2xl sm:text-4xl text-slate-900 tracking-tight">
          Choose the Right Plan for <span class="text-gradient-brand">Your Business</span>
        </h2>
        <p class="text-xs sm:text-base text-slate-600">
          Start at ₹4,999 or scale with custom CMS, Razorpay checkout, and Google/Meta Ads tracking.
        </p>
      </div>
      <span class="md:hidden font-mono text-[11px] text-slate-500">Swipe plans &rarr;</span>
    </div>

    <!-- Horizontal Swipe Carousel on Mobile / Equal-Height 3-Col Grid on Desktop -->
    <div class="flex md:grid md:grid-cols-3 gap-4 sm:gap-6 overflow-x-auto md:overflow-visible snap-x snap-mandatory pb-3 md:pb-0 items-stretch" style="scrollbar-width: none; -ms-overflow-style: none;">
      <!-- Plan 1: ₹4,999 Starter -->
      <article class="w-[85%] sm:w-[70%] md:w-auto shrink-0 snap-start bg-white rounded-2xl sm:rounded-3xl border-2 border-yukt-orange shadow-xl shadow-yukt-orange/10 flex flex-col justify-between overflow-hidden">
        <div class="bg-gradient-to-r from-yukt-orange to-amber-500 text-white text-center py-1.5 px-3 font-mono text-[10px] font-bold uppercase tracking-widest">
          MOST POPULAR &bull; 50% LAUNCH DISCOUNT
        </div>
        <div class="p-5 sm:p-7 flex-1 flex flex-col justify-between">
          <div class="space-y-3.5">
            <div class="flex items-center justify-between">
              <span class="font-mono text-[11px] font-bold uppercase text-yukt-orangeDark">Starter Plan</span>
              <span class="font-mono text-xs text-slate-400 line-through">₹9,999</span>
            </div>
            <div>
              <h3 class="font-display font-bold text-xl text-slate-900">Business Website Starter</h3>
              <div class="flex items-baseline gap-2 mt-1">
                <span class="font-display font-extrabold text-3xl sm:text-4xl text-slate-900">₹4,999</span>
                <span class="text-xs font-mono text-slate-500">/ Starting Price</span>
              </div>
            </div>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
              Ideal for local businesses, clinics, and startups running Google or Instagram Ads.
            </p>
            <ul class="space-y-2 pt-3 border-t border-slate-100 text-xs sm:text-sm text-slate-700">
              <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>Up to 5 Responsive Pages</span></li>
              <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>Direct WhatsApp &amp; Click-to-Call</span></li>
              <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>Free SSL &amp; Basic On-Page SEO</span></li>
              <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>3–5 Days Fast Delivery</span></li>
            </ul>
          </div>
          <div class="pt-5 mt-5 border-t border-slate-100 grid grid-cols-2 gap-2">
            <a href="<?php echo htmlspecialchars(getWhatsAppUrl('Hi Vivek Tech, I want to book the ₹4,999 Business Website Starter package.'), ENT_QUOTES); ?>" target="_blank" rel="noopener noreferrer" data-offer-whatsapp data-conversion="<?php echo htmlspecialchars($whatsAppConversion, ENT_QUOTES); ?>" class="py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition-colors">
              <?php echo getIconSvg('whatsapp', 'w-3.5 h-3.5 text-white'); ?>
              <span>WhatsApp</span>
            </a>
            <a href="tel:+<?php echo PHONE_RAW; ?>" data-offer-call data-conversion="<?php echo htmlspecialchars($phoneConversion, ENT_QUOTES); ?>" class="py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-electric-600 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition-colors">
              <?php echo getIconSvg('phone', 'w-3.5 h-3.5 text-white'); ?>
              <span>Call Now</span>
            </a>
          </div>
        </div>
      </article>

      <!-- Plan 2: ₹11,999 Pro Corporate -->
      <article class="w-[85%] sm:w-[70%] md:w-auto shrink-0 snap-start bg-white rounded-2xl sm:rounded-3xl border border-slate-200 shadow-md hover:shadow-xl transition-all flex flex-col justify-between overflow-hidden">
        <div class="bg-electric-600 text-white text-center py-1.5 px-3 font-mono text-[10px] font-bold uppercase tracking-widest">
          GROWTH EDITION &bull; CMS + ADS READY
        </div>
        <div class="p-5 sm:p-7 flex-1 flex flex-col justify-between">
          <div class="space-y-3.5">
            <div class="flex items-center justify-between">
              <span class="font-mono text-[11px] font-bold uppercase text-electric-600">Business Growth</span>
              <span class="font-mono text-xs text-slate-400 line-through">₹18,000</span>
            </div>
            <div>
              <h3 class="font-display font-bold text-xl text-slate-900">Pro Corporate Website</h3>
              <div class="flex items-baseline gap-2 mt-1">
                <span class="font-display font-extrabold text-3xl sm:text-4xl text-slate-900">₹11,999</span>
                <span class="text-xs font-mono text-slate-500">/ Complete Site</span>
              </div>
            </div>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
              Custom brand UI/UX with admin panel, fast Core Web Vitals, and Google/Meta ad pixel setup.
            </p>
            <ul class="space-y-2 pt-3 border-t border-slate-100 text-xs sm:text-sm text-slate-700">
              <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>Custom UI/UX + Admin CMS</span></li>
              <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>Google Ads, GTM &amp; Meta Pixel Ready</span></li>
              <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>Brochure PDF &amp; Lead Popup Setup</span></li>
              <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>100% Source Code Ownership</span></li>
            </ul>
          </div>
          <div class="pt-5 mt-5 border-t border-slate-100 grid grid-cols-2 gap-2">
            <a href="<?php echo htmlspecialchars(getWhatsAppUrl('Hi Vivek Tech, I want to book the ₹11,999 Pro Corporate Website package.'), ENT_QUOTES); ?>" target="_blank" rel="noopener noreferrer" data-offer-whatsapp data-conversion="<?php echo htmlspecialchars($whatsAppConversion, ENT_QUOTES); ?>" class="py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition-colors">
              <?php echo getIconSvg('whatsapp', 'w-3.5 h-3.5 text-white'); ?>
              <span>WhatsApp</span>
            </a>
            <a href="tel:+<?php echo PHONE_RAW; ?>" data-offer-call data-conversion="<?php echo htmlspecialchars($phoneConversion, ENT_QUOTES); ?>" class="py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-electric-600 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition-colors">
              <?php echo getIconSvg('phone', 'w-3.5 h-3.5 text-white'); ?>
              <span>Call Now</span>
            </a>
          </div>
        </div>
      </article>

      <!-- Plan 3: ₹14,999 E-Commerce -->
      <article class="w-[85%] sm:w-[70%] md:w-auto shrink-0 snap-start bg-white rounded-2xl sm:rounded-3xl border border-slate-200 shadow-md hover:shadow-xl transition-all flex flex-col justify-between overflow-hidden">
        <div class="bg-emerald-600 text-white text-center py-1.5 px-3 font-mono text-[10px] font-bold uppercase tracking-widest">
          D2C / E-COMMERCE &bull; RAZORPAY / UPI
        </div>
        <div class="p-5 sm:p-7 flex-1 flex flex-col justify-between">
          <div class="space-y-3.5">
            <div class="flex items-center justify-between">
              <span class="font-mono text-[11px] font-bold uppercase text-emerald-700">Online Store</span>
              <span class="font-mono text-xs text-slate-400 line-through">₹24,000</span>
            </div>
            <div>
              <h3 class="font-display font-bold text-xl text-slate-900">E-Commerce Online Store</h3>
              <div class="flex items-baseline gap-2 mt-1">
                <span class="font-display font-extrabold text-3xl sm:text-4xl text-slate-900">₹14,999</span>
                <span class="text-xs font-mono text-slate-500">/ Ready Store</span>
              </div>
            </div>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
              Sell products online 24/7 with Razorpay/UPI checkout, product dashboard, and WhatsApp alerts.
            </p>
            <ul class="space-y-2 pt-3 border-t border-slate-100 text-xs sm:text-sm text-slate-700">
              <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>Product Catalog, Cart &amp; Checkout</span></li>
              <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>Razorpay / UPI Payment Gateway</span></li>
              <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>WhatsApp Order Notifications</span></li>
              <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>Order &amp; Inventory Dashboard</span></li>
            </ul>
          </div>
          <div class="pt-5 mt-5 border-t border-slate-100 grid grid-cols-2 gap-2">
            <a href="<?php echo htmlspecialchars(getWhatsAppUrl('Hi Vivek Tech, I want to launch the ₹14,999 E-Commerce Online Store.'), ENT_QUOTES); ?>" target="_blank" rel="noopener noreferrer" data-offer-whatsapp data-conversion="<?php echo htmlspecialchars($whatsAppConversion, ENT_QUOTES); ?>" class="py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition-colors">
              <?php echo getIconSvg('whatsapp', 'w-3.5 h-3.5 text-white'); ?>
              <span>WhatsApp</span>
            </a>
            <a href="tel:+<?php echo PHONE_RAW; ?>" data-offer-call data-conversion="<?php echo htmlspecialchars($phoneConversion, ENT_QUOTES); ?>" class="py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-electric-600 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition-colors">
              <?php echo getIconSvg('phone', 'w-3.5 h-3.5 text-white'); ?>
              <span>Call Now</span>
            </a>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 4: 3-STEP LAUNCH PROCESS & CLIENT FAQS
========================================================================== -->
<section class="py-14 sm:py-16 bg-white text-slate-900">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 space-y-12">
    <!-- 3-Step Process -->
    <div>
      <div class="text-center max-w-2xl mx-auto mb-8 space-y-2">
        <span class="font-mono text-[11px] font-bold uppercase tracking-widest text-electric-600">How It Works</span>
        <h2 class="font-display font-bold text-2xl sm:text-3xl text-slate-900">From Enquiry to Live Website in 3 Simple Steps</h2>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
        <div class="p-5 sm:p-6 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
          <span class="inline-block px-2.5 py-0.5 rounded-md bg-electric-600 text-white font-mono text-xs font-bold">STEP 01</span>
          <h3 class="font-display font-bold text-base sm:text-lg text-slate-900">Share Your Business Details</h3>
          <p class="text-xs sm:text-sm text-slate-600">Message us on WhatsApp, call us, or submit the form above. We confirm exact scope &amp; fixed price within 24 hours.</p>
        </div>
        <div class="p-5 sm:p-6 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
          <span class="inline-block px-2.5 py-0.5 rounded-md bg-yukt-orange text-white font-mono text-xs font-bold">STEP 02</span>
          <h3 class="font-display font-bold text-base sm:text-lg text-slate-900">Design &amp; Staging Preview</h3>
          <p class="text-xs sm:text-sm text-slate-600">We build your mobile-friendly layout, connect WhatsApp &amp; enquiry forms, and share a live preview link for your feedback.</p>
        </div>
        <div class="p-5 sm:p-6 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
          <span class="inline-block px-2.5 py-0.5 rounded-md bg-emerald-600 text-white font-mono text-xs font-bold">STEP 03</span>
          <h3 class="font-display font-bold text-base sm:text-lg text-slate-900">Go Live &amp; Run Ads</h3>
          <p class="text-xs sm:text-sm text-slate-600">We deploy with SSL, basic SEO, and ad tracking ready so you can immediately launch Google/Meta Ads and receive leads.</p>
        </div>
      </div>
    </div>

    <!-- Quick Client FAQs -->
    <div class="pt-6 border-t border-slate-200">
      <h3 class="font-display font-bold text-xl sm:text-2xl text-slate-900 mb-5 text-center">Quick Questions Before You Start</h3>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200/80">
          <h4 class="font-display font-bold text-sm sm:text-base text-slate-900">What is included in the ₹4,999 starter plan?</h4>
          <p class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">A clean, mobile-friendly website (up to 5 pages), direct WhatsApp &amp; call buttons, enquiry form, free SSL setup, and basic on-page SEO.</p>
        </div>
        <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200/80">
          <h4 class="font-display font-bold text-sm sm:text-base text-slate-900">How fast will my website be ready?</h4>
          <p class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">Standard starter websites are delivered within 3 to 5 business days after receiving your business details, logo, and content.</p>
        </div>
        <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200/80">
          <h4 class="font-display font-bold text-sm sm:text-base text-slate-900">Can I run Google Ads &amp; Instagram Ads on this website?</h4>
          <p class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">Yes! Every website is speed-optimized and ready for Google Ads, Meta Pixel, and WhatsApp lead tracking from day one.</p>
        </div>
        <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200/80">
          <h4 class="font-display font-bold text-sm sm:text-base text-slate-900">Are domain and hosting included?</h4>
          <p class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">If you already have a domain/hosting, we deploy directly on yours. If you need new ones, we guide or bundle them transparently with zero markup.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 5: HIGH-CONTRAST DIRECT CONNECT BANNER (DISTINCT FROM FOOTER)
========================================================================== -->
<section class="py-12 sm:py-16 bg-slate-100 text-slate-900 border-t border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
    <div
      class="rounded-3xl p-6 sm:p-10 bg-gradient-to-br from-navy-900 via-electric-900 to-navy-950 text-white border border-electric-400/30 shadow-2xl"
      style="background: linear-gradient(135deg, #070E20 0%, #1E3A8A 55%, #040914 100%); color: #FFFFFF;"
    >
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-center">
        <div class="lg:col-span-5 space-y-2.5">
          <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/25 font-mono text-[10px] sm:text-[11px] text-amber-300 uppercase tracking-wider font-semibold">
            Direct Engineering &amp; Social Desk
          </span>
          <h2 class="font-display font-bold text-2xl sm:text-3xl text-white tracking-tight leading-snug">
            Ready to Launch Your Website Today?
          </h2>
          <p class="text-xs sm:text-sm text-slate-100 leading-relaxed">
            Talk directly with Vivek or Ranjeet on WhatsApp, call our helpline, or follow our work on Instagram.
          </p>
        </div>

        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-3">
          <!-- WhatsApp Channel -->
          <a
            href="<?php echo htmlspecialchars(getWhatsAppUrl($offerMessage), ENT_QUOTES); ?>"
            target="_blank"
            rel="noopener noreferrer"
            data-offer-whatsapp
            data-conversion="<?php echo htmlspecialchars($whatsAppConversion, ENT_QUOTES); ?>"
            class="p-4 rounded-2xl bg-navy-950/60 hover:bg-emerald-500/25 border border-emerald-400/45 text-white flex items-center sm:flex-col sm:items-start gap-3 transition-all"
          >
            <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center shadow-lg shrink-0">
              <?php echo getIconSvg('whatsapp', 'w-5 h-5'); ?>
            </div>
            <div>
              <div class="font-display font-bold text-sm text-white">WhatsApp Desk</div>
              <div class="font-mono text-[11px] text-emerald-300">+91 93349 68355</div>
            </div>
          </a>

          <!-- Calling Channel -->
          <a
            href="tel:+<?php echo PHONE_RAW; ?>"
            data-offer-call
            data-conversion="<?php echo htmlspecialchars($phoneConversion, ENT_QUOTES); ?>"
            class="p-4 rounded-2xl bg-navy-950/60 hover:bg-electric-500/25 border border-electric-400/45 text-white flex items-center sm:flex-col sm:items-start gap-3 transition-all"
          >
            <div class="w-10 h-10 rounded-xl bg-electric-500 text-white flex items-center justify-center shadow-lg shrink-0">
              <?php echo getIconSvg('phone', 'w-5 h-5'); ?>
            </div>
            <div>
              <div class="font-display font-bold text-sm text-white">Direct Call</div>
              <div class="font-mono text-[11px] text-electric-200"><?php echo PHONE_NUMBER; ?></div>
            </div>
          </a>

          <!-- Instagram Channel -->
          <a
            href="<?php echo htmlspecialchars(INSTAGRAM_URL, ENT_QUOTES); ?>"
            target="_blank"
            rel="noopener noreferrer"
            class="p-4 rounded-2xl bg-navy-950/60 hover:bg-pink-500/25 border border-pink-400/45 text-white flex items-center sm:flex-col sm:items-start gap-3 transition-all"
          >
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-500 to-purple-600 text-white flex items-center justify-center shadow-lg shrink-0">
              <?php echo getIconSvg('instagram', 'w-5 h-5'); ?>
            </div>
            <div class="min-w-0">
              <div class="font-display font-bold text-sm text-white">Instagram</div>
              <div class="font-mono text-[11px] text-pink-200 truncate">@vivektech.online</div>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<script defer src="assets/js/website-offer.js?v=<?php echo $scriptVersion; ?>"></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
