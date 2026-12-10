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
     SECTION 1: EXECUTIVE HERO BANNER (WEBSITE @ ₹4,999 — CLEAN NO-GLITCH BG)
========================================================================== -->
<section
  class="relative pt-4 pb-12 sm:pt-10 sm:pb-16 lg:pt-14 lg:pb-20 bg-navy-950 bg-grid-dark text-white overflow-hidden"
  style="background-image: radial-gradient(ellipse 80% 50% at 50% 0%, rgba(0, 102, 255, 0.18), transparent 70%), linear-gradient(to right, rgba(255,255,255,0.03) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.03) 1px, transparent 1px); background-size: 100% 100%, 48px 48px, 48px 48px;"
>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 relative z-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-12 items-center">

      <!-- Left Column: Offer Banner Copy, WhatsApp CTA, Call CTA & Instagram (7 Cols) -->
      <div class="lg:col-span-7 space-y-4 sm:space-y-5">
        <!-- Compact Top Badge -->
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-yukt-orange/15 border border-yukt-orange/40 text-amber-300 font-mono text-[10px] sm:text-xs font-bold uppercase tracking-wider">
          <span class="w-1.5 h-1.5 rounded-full bg-yukt-orange animate-ping shrink-0"></span>
          <span>LAUNCH OFFER &bull; CODE: <?php echo htmlspecialchars(OFFER_CODE); ?></span>
        </div>

        <!-- Crisp Mobile & Desktop Headline -->
        <h1 class="font-display font-bold text-[1.85rem] sm:text-5xl lg:text-[3.25rem] text-white tracking-tight leading-[1.12]">
          Business Website Starting at <span class="text-gradient-electric">₹4,999</span>
        </h1>

        <!-- Inline Price & Delivery Strip -->
        <div class="flex flex-wrap items-center gap-2.5 text-xs sm:text-sm">
          <span class="inline-flex items-center gap-2 px-3 py-1 rounded-xl bg-white/[0.06] border border-white/15">
            <span class="font-display font-extrabold text-lg sm:text-xl text-amber-300">₹4,999</span>
            <span class="font-mono text-xs text-slate-400 line-through">₹9,999</span>
            <span class="px-1.5 py-0.5 rounded bg-emerald-500/20 text-emerald-300 font-mono text-[10px] font-bold">50% OFF</span>
          </span>
          <span class="font-mono text-[11px] sm:text-xs text-slate-300">3–5 Days Delivery &bull; Zero Hidden Fees</span>
        </div>

        <p class="text-xs sm:text-base text-slate-300 leading-relaxed max-w-xl">
          Get a fast, mobile-friendly website built for Google &amp; Instagram Ads to bring daily <strong class="text-white">WhatsApp enquiries</strong> &amp; <strong class="text-white">phone calls</strong>.
        </p>

        <!-- Primary CTAs: Symmetric 2-Column Grid on Mobile -->
        <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 sm:gap-3 pt-1">
          <a
            href="<?php echo htmlspecialchars(getWhatsAppUrl($offerMessage), ENT_QUOTES); ?>"
            target="_blank"
            rel="noopener noreferrer"
            data-offer-whatsapp
            data-conversion="<?php echo htmlspecialchars($whatsAppConversion, ENT_QUOTES); ?>"
            style="background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);"
            class="px-3.5 sm:px-5 py-3 sm:py-3.5 rounded-xl font-display font-bold text-xs sm:text-sm text-white shadow-lg shadow-emerald-600/25 border border-emerald-300/40 flex items-center justify-center gap-2 hover:brightness-110 transition-all whitespace-nowrap"
          >
            <?php echo getIconSvg('whatsapp', 'w-4 h-4 sm:w-5 sm:h-5 text-white shrink-0'); ?>
            <span class="sm:hidden">WhatsApp Us</span>
            <span class="hidden sm:inline">WhatsApp: +91 93349 68355</span>
          </a>

          <a
            href="tel:+<?php echo PHONE_RAW; ?>"
            data-offer-call
            data-conversion="<?php echo htmlspecialchars($phoneConversion, ENT_QUOTES); ?>"
            class="px-3.5 sm:px-5 py-3 sm:py-3.5 rounded-xl font-display font-bold text-xs sm:text-sm text-white bg-gradient-to-r from-electric-600 to-blue-700 hover:from-electric-500 hover:to-blue-600 shadow-lg shadow-electric-600/25 border border-electric-400/40 flex items-center justify-center gap-2 transition-all whitespace-nowrap"
          >
            <?php echo getIconSvg('phone', 'w-4 h-4 text-white shrink-0'); ?>
            <span class="sm:hidden">Call Now</span>
            <span class="hidden sm:inline">Call: <?php echo PHONE_NUMBER; ?></span>
          </a>
        </div>

        <!-- Secondary Row: Instagram + Brochure PDF (Symmetric 2-Column on Mobile) -->
        <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5">
          <a
            href="<?php echo htmlspecialchars(INSTAGRAM_URL, ENT_QUOTES); ?>"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-pink-500/15 hover:bg-pink-500/25 border border-pink-400/35 text-pink-200 hover:text-white text-[11px] sm:text-xs font-semibold transition-all whitespace-nowrap"
          >
            <?php echo getIconSvg('instagram', 'w-3.5 h-3.5 text-pink-400 shrink-0'); ?>
            <span class="sm:hidden">@vivektech.online</span>
            <span class="hidden sm:inline">Instagram: @vivektech.online</span>
          </a>

          <a
            href="<?php echo htmlspecialchars(BROCHURE_PDF_URL, ENT_QUOTES); ?>"
            download="VIVEK_TECH_Company_Brochure.pdf"
            data-track-brochure="offer4999_hero_pdf"
            class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-white/[0.06] hover:bg-white/15 border border-white/15 text-slate-200 hover:text-white text-[11px] sm:text-xs font-semibold transition-all whitespace-nowrap"
          >
            <svg class="w-3.5 h-3.5 text-electric-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
            <span>Brochure (PDF)</span>
          </a>
        </div>

        <!-- 4 Compact Guarantees -->
        <div class="pt-3 border-t border-white/10 grid grid-cols-2 sm:grid-cols-4 gap-2 text-[11px] sm:text-xs">
          <div class="flex items-center gap-1.5 text-slate-200">
            <?php echo getIconSvg('check-circle-2', 'w-3.5 h-3.5 text-emerald-400 shrink-0'); ?>
            <span>Mobile Friendly</span>
          </div>
          <div class="flex items-center gap-1.5 text-slate-200">
            <?php echo getIconSvg('check-circle-2', 'w-3.5 h-3.5 text-emerald-400 shrink-0'); ?>
            <span>Free SSL &amp; SEO</span>
          </div>
          <div class="flex items-center gap-1.5 text-slate-200">
            <?php echo getIconSvg('check-circle-2', 'w-3.5 h-3.5 text-emerald-400 shrink-0'); ?>
            <span>WhatsApp Ready</span>
          </div>
          <div class="flex items-center gap-1.5 text-slate-200">
            <?php echo getIconSvg('check-circle-2', 'w-3.5 h-3.5 text-emerald-400 shrink-0'); ?>
            <span>3–5 Days Launch</span>
          </div>
        </div>
      </div>

      <!-- Right Column: Clean Isolated White Quote Form Card (5 Cols) -->
      <div class="lg:col-span-5">
        <div id="website-quote" style="isolation: isolate;" class="bg-white text-slate-900 rounded-2xl sm:rounded-3xl shadow-2xl shadow-black/50 border border-slate-200 overflow-hidden scroll-mt-28">
          <div class="h-1.5 w-full bg-gradient-to-r from-electric-500 via-cyan-400 to-yukt-orange"></div>

          <div class="p-4 sm:p-7 space-y-4">
            <div class="border-b border-slate-100 pb-3">
              <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-mono text-[10px] font-bold uppercase tracking-wider mb-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                <span>Free 24-Hr Scope &amp; Demo</span>
              </div>
              <h2 class="font-display font-bold text-xl sm:text-2xl text-slate-900 tracking-tight">Get Your Free Website Quote</h2>
              <p class="text-[11px] sm:text-xs text-slate-600 mt-0.5">Fixed price confirmed before work starts.</p>
            </div>

            <form action="api/contact-submit.php" method="post" id="website-offer-form" data-conversion="<?php echo htmlspecialchars($formConversion, ENT_QUOTES); ?>" class="space-y-3">
              <input type="hidden" name="service_needed" value="<?php echo htmlspecialchars(WEBSITE_OFFER_SERVICE, ENT_QUOTES); ?>">
              <div hidden aria-hidden="true">
                <label for="offer-website">Website</label>
                <input id="offer-website" name="website_honey" tabindex="-1" autocomplete="off">
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div>
                  <label for="offerName" class="block text-[10px] font-mono font-bold uppercase tracking-wider text-slate-700 mb-1">Name <span class="text-yukt-orange">*</span></label>
                  <input id="offerName" name="full_name" autocomplete="name" maxlength="150" required placeholder="Your Name" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-electric-600 focus:bg-white transition-all">
                </div>
                <div>
                  <label for="offerPhone" class="block text-[10px] font-mono font-bold uppercase tracking-wider text-slate-700 mb-1">Phone / WhatsApp</label>
                  <input id="offerPhone" name="phone" type="tel" autocomplete="tel" maxlength="40" placeholder="+91 98765 43210" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-electric-600 focus:bg-white transition-all">
                </div>
              </div>

              <div>
                <label for="offerEmail" class="block text-[10px] font-mono font-bold uppercase tracking-wider text-slate-700 mb-1">Email <span class="text-yukt-orange">*</span></label>
                <input id="offerEmail" name="email" type="email" autocomplete="email" maxlength="150" required placeholder="you@company.com" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-electric-600 focus:bg-white transition-all">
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
                We’ll use your details to reply about your website. <a href="privacy-policy.php" class="text-electric-600 hover:underline font-medium">Privacy policy</a>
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
</section>

<!-- ==========================================================================
     SECTION 2: TRANSPARENT WEBSITE PACKAGES (HORIZONTAL SWIPE ON MOBILE)
========================================================================== -->
<section class="py-12 sm:py-16 lg:py-24 bg-slate-50 text-slate-900 bg-grid-light border-t border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 mb-7 sm:mb-10">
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

    <!-- Horizontal Swipe Carousel on Mobile / 3-Col Grid on Desktop -->
    <div class="flex md:grid md:grid-cols-3 gap-4 sm:gap-6 overflow-x-auto md:overflow-visible snap-x snap-mandatory pb-3 md:pb-0" style="scrollbar-width: none; -ms-overflow-style: none;">
      <!-- Plan 1: ₹4,999 Starter -->
      <article class="w-[85%] sm:w-[70%] md:w-auto shrink-0 snap-start bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-7 border-2 border-yukt-orange shadow-lg shadow-yukt-orange/10 flex flex-col justify-between">
        <div class="space-y-3.5">
          <div class="flex items-center justify-between">
            <span class="px-2.5 py-0.5 rounded-full bg-yukt-orange text-white font-mono text-[10px] font-bold uppercase tracking-wider">MOST POPULAR • 50% OFF</span>
            <span class="font-mono text-xs text-slate-400 line-through">₹9,999</span>
          </div>
          <div>
            <h3 class="font-display font-bold text-lg sm:text-xl text-slate-900">Business Website Starter</h3>
            <div class="flex items-baseline gap-2 mt-1">
              <span class="font-display font-extrabold text-3xl sm:text-4xl text-slate-900">₹4,999</span>
              <span class="text-xs font-mono text-slate-500">/ Starting Price</span>
            </div>
          </div>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
            Ideal for small businesses, clinics, and startups running Google or Instagram Ads.
          </p>
          <ul class="space-y-1.5 pt-2.5 border-t border-slate-100 text-xs sm:text-sm text-slate-700">
            <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>Up to 5 Responsive Pages</span></li>
            <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>Direct WhatsApp &amp; Click-to-Call</span></li>
            <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>Free SSL &amp; Basic On-Page SEO</span></li>
            <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>3–5 Days Fast Delivery</span></li>
          </ul>
        </div>
        <div class="pt-4 mt-4 border-t border-slate-100 grid grid-cols-2 gap-2">
          <a href="<?php echo htmlspecialchars(getWhatsAppUrl('Hi Vivek Tech, I want to book the ₹4,999 Business Website Starter package.'), ENT_QUOTES); ?>" target="_blank" rel="noopener noreferrer" data-offer-whatsapp data-conversion="<?php echo htmlspecialchars($whatsAppConversion, ENT_QUOTES); ?>" class="py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition-colors">
            <?php echo getIconSvg('whatsapp', 'w-3.5 h-3.5 text-white'); ?>
            <span>WhatsApp</span>
          </a>
          <a href="tel:+<?php echo PHONE_RAW; ?>" data-offer-call data-conversion="<?php echo htmlspecialchars($phoneConversion, ENT_QUOTES); ?>" class="py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-electric-600 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition-colors">
            <?php echo getIconSvg('phone', 'w-3.5 h-3.5 text-white'); ?>
            <span>Call Now</span>
          </a>
        </div>
      </article>

      <!-- Plan 2: ₹11,999 Pro Corporate -->
      <article class="w-[85%] sm:w-[70%] md:w-auto shrink-0 snap-start bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-7 border border-slate-200 shadow-md flex flex-col justify-between">
        <div class="space-y-3.5">
          <div class="flex items-center justify-between">
            <span class="px-2.5 py-0.5 rounded-full bg-electric-600 text-white font-mono text-[10px] font-bold uppercase tracking-wider">GROWTH EDITION</span>
            <span class="font-mono text-xs text-slate-400 line-through">₹18,000</span>
          </div>
          <div>
            <h3 class="font-display font-bold text-lg sm:text-xl text-slate-900">Pro Corporate Website</h3>
            <div class="flex items-baseline gap-2 mt-1">
              <span class="font-display font-extrabold text-3xl sm:text-4xl text-slate-900">₹11,999</span>
              <span class="text-xs font-mono text-slate-500">/ Complete Site</span>
            </div>
          </div>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
            Custom brand UI/UX with admin panel, fast Core Web Vitals, and Google/Meta ad pixel setup.
          </p>
          <ul class="space-y-1.5 pt-2.5 border-t border-slate-100 text-xs sm:text-sm text-slate-700">
            <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>Custom UI/UX + Admin CMS</span></li>
            <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>Google Ads, GTM &amp; Meta Pixel Ready</span></li>
            <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>Brochure PDF &amp; Lead Popup Setup</span></li>
            <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>100% Source Code Ownership</span></li>
          </ul>
        </div>
        <div class="pt-4 mt-4 border-t border-slate-100 grid grid-cols-2 gap-2">
          <a href="<?php echo htmlspecialchars(getWhatsAppUrl('Hi Vivek Tech, I want to book the ₹11,999 Pro Corporate Website package.'), ENT_QUOTES); ?>" target="_blank" rel="noopener noreferrer" data-offer-whatsapp data-conversion="<?php echo htmlspecialchars($whatsAppConversion, ENT_QUOTES); ?>" class="py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition-colors">
            <?php echo getIconSvg('whatsapp', 'w-3.5 h-3.5 text-white'); ?>
            <span>WhatsApp</span>
          </a>
          <a href="tel:+<?php echo PHONE_RAW; ?>" data-offer-call data-conversion="<?php echo htmlspecialchars($phoneConversion, ENT_QUOTES); ?>" class="py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-electric-600 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition-colors">
            <?php echo getIconSvg('phone', 'w-3.5 h-3.5 text-white'); ?>
            <span>Call Now</span>
          </a>
        </div>
      </article>

      <!-- Plan 3: ₹14,999 E-Commerce -->
      <article class="w-[85%] sm:w-[70%] md:w-auto shrink-0 snap-start bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-7 border border-slate-200 shadow-md flex flex-col justify-between">
        <div class="space-y-3.5">
          <div class="flex items-center justify-between">
            <span class="px-2.5 py-0.5 rounded-full bg-emerald-600 text-white font-mono text-[10px] font-bold uppercase tracking-wider">D2C / E-COMMERCE</span>
            <span class="font-mono text-xs text-slate-400 line-through">₹24,000</span>
          </div>
          <div>
            <h3 class="font-display font-bold text-lg sm:text-xl text-slate-900">E-Commerce Online Store</h3>
            <div class="flex items-baseline gap-2 mt-1">
              <span class="font-display font-extrabold text-3xl sm:text-4xl text-slate-900">₹14,999</span>
              <span class="text-xs font-mono text-slate-500">/ Ready Store</span>
            </div>
          </div>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
            Sell products online 24/7 with Razorpay/UPI checkout, product dashboard, and WhatsApp alerts.
          </p>
          <ul class="space-y-1.5 pt-2.5 border-t border-slate-100 text-xs sm:text-sm text-slate-700">
            <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>Product Catalog, Cart &amp; Checkout</span></li>
            <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>Razorpay / UPI Payment Gateway</span></li>
            <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>WhatsApp Order Notifications</span></li>
            <li class="flex items-center gap-2"><?php echo getIconSvg('check-circle-2', 'w-4 h-4 text-emerald-600 shrink-0'); ?><span>Order &amp; Inventory Dashboard</span></li>
          </ul>
        </div>
        <div class="pt-4 mt-4 border-t border-slate-100 grid grid-cols-2 gap-2">
          <a href="<?php echo htmlspecialchars(getWhatsAppUrl('Hi Vivek Tech, I want to launch the ₹14,999 E-Commerce Online Store.'), ENT_QUOTES); ?>" target="_blank" rel="noopener noreferrer" data-offer-whatsapp data-conversion="<?php echo htmlspecialchars($whatsAppConversion, ENT_QUOTES); ?>" class="py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition-colors">
            <?php echo getIconSvg('whatsapp', 'w-3.5 h-3.5 text-white'); ?>
            <span>WhatsApp</span>
          </a>
          <a href="tel:+<?php echo PHONE_RAW; ?>" data-offer-call data-conversion="<?php echo htmlspecialchars($phoneConversion, ENT_QUOTES); ?>" class="py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-electric-600 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition-colors">
            <?php echo getIconSvg('phone', 'w-3.5 h-3.5 text-white'); ?>
            <span>Call Now</span>
          </a>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 3: DIRECT CONNECT BAR (COMPACT ON MOBILE)
========================================================================== -->
<section class="py-12 sm:py-16 lg:py-20 bg-navy-950 text-white bg-grid-dark border-t border-white/10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
    <div class="glass-dark rounded-2xl sm:rounded-3xl p-5 sm:p-10 border border-white/15 shadow-2xl">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-center">
        <div class="lg:col-span-6 space-y-2.5">
          <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/[0.06] border border-white/10 font-mono text-[10px] sm:text-[11px] text-electric-400 uppercase tracking-wider">
            Direct Engineering &amp; Social Channels
          </span>
          <h2 class="font-display font-bold text-2xl sm:text-3xl lg:text-4xl text-white tracking-tight">
            Ready to Launch Your Website Today?
          </h2>
          <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
            Message us on WhatsApp, call directly, or check out our latest client builds &amp; reels on Instagram.
          </p>
        </div>

        <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-3 gap-2.5 sm:gap-3">
          <!-- WhatsApp Channel -->
          <a
            href="<?php echo htmlspecialchars(getWhatsAppUrl($offerMessage), ENT_QUOTES); ?>"
            target="_blank"
            rel="noopener noreferrer"
            data-offer-whatsapp
            data-conversion="<?php echo htmlspecialchars($whatsAppConversion, ENT_QUOTES); ?>"
            class="p-3.5 sm:p-4 rounded-2xl bg-emerald-500/15 hover:bg-emerald-500/25 border border-emerald-400/35 flex items-center sm:flex-col sm:items-start gap-3 transition-all"
          >
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center shadow-lg shrink-0">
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
            class="p-3.5 sm:p-4 rounded-2xl bg-electric-500/15 hover:bg-electric-500/25 border border-electric-400/35 flex items-center sm:flex-col sm:items-start gap-3 transition-all"
          >
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-electric-600 text-white flex items-center justify-center shadow-lg shrink-0">
              <?php echo getIconSvg('phone', 'w-5 h-5'); ?>
            </div>
            <div>
              <div class="font-display font-bold text-sm text-white">Direct Call</div>
              <div class="font-mono text-[11px] text-electric-300"><?php echo PHONE_NUMBER; ?></div>
            </div>
          </a>

          <!-- Instagram Channel -->
          <a
            href="<?php echo htmlspecialchars(INSTAGRAM_URL, ENT_QUOTES); ?>"
            target="_blank"
            rel="noopener noreferrer"
            class="p-3.5 sm:p-4 rounded-2xl bg-pink-500/15 hover:bg-pink-500/25 border border-pink-400/35 flex items-center sm:flex-col sm:items-start gap-3 transition-all"
          >
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-pink-500 to-purple-600 text-white flex items-center justify-center shadow-lg shrink-0">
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
