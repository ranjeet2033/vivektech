<?php if (defined('OFFER_ENABLED') && OFFER_ENABLED): ?>
<!-- ==========================================
     FLOATING CLIENT OFFER TRIGGER PILL (BOTTOM-LEFT)
=========================================== -->
<div id="floatingOfferTrigger" class="fixed bottom-5 left-4 sm:left-5 z-40">
  <button
    type="button"
    class="open-offer-modal-btn group flex items-center gap-2 px-3.5 py-2.5 rounded-full bg-gradient-to-r from-yukt-orange to-amber-600 hover:from-yukt-orangeLight hover:to-yukt-orange text-white text-xs font-display font-bold shadow-2xl shadow-yukt-orange/40 border border-amber-300/40 transition-all hover:scale-105 active:scale-95"
    aria-label="View Special Client Offer"
  >
    <span class="relative flex h-2 w-2 shrink-0">
      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-80"></span>
      <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
    </span>
    <span>25% OFF Offer</span>
    <?php echo getIconSvg('sparkles', 'w-3.5 h-3.5 group-hover:rotate-12 transition-transform'); ?>
  </button>
</div>

<!-- ==========================================
     GLOBAL CLIENT OFFER & WHATSAPP ENQUIRY MODAL
=========================================== -->
<div
  id="clientOfferModal"
  class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-5 opacity-0 invisible pointer-events-none transition-all duration-300"
  role="dialog"
  aria-modal="true"
  aria-hidden="true"
  aria-labelledby="offerModalTitle"
>
  <!-- Backdrop -->
  <div id="offerModalBackdrop" class="absolute inset-0 bg-navy-950/80 backdrop-blur-md transition-opacity duration-300"></div>

  <!-- Dialog Outer Frame (keeps Close button pinned while body scrolls on tiny screens) -->
  <div
    id="offerModalDialog"
    class="relative w-full max-w-lg bg-navy-900 border border-white/20 rounded-2xl sm:rounded-3xl shadow-2xl shadow-black/95 overflow-hidden max-h-[92dvh] flex flex-col z-10 transform scale-95 transition-transform duration-300 text-white"
  >
    <!-- Top Brand Accent Strip -->
    <div class="h-1 w-full bg-gradient-to-r from-electric-500 via-cyan-400 to-yukt-orange shrink-0"></div>

    <!-- Ambient Glows -->
    <div class="absolute -top-16 -right-16 w-44 h-44 bg-yukt-orange/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-16 -left-16 w-44 h-44 bg-electric-500/20 rounded-full blur-3xl pointer-events-none"></div>

    <!-- Pinned Close Button (never scrolls out of view) -->
    <button
      type="button"
      id="closeOfferModalBtn"
      class="absolute top-3.5 right-3.5 text-white/90 hover:text-white p-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 transition-colors focus:outline-none z-30 shadow-md"
      aria-label="Close Offer Popup"
    >
      <?php echo getIconSvg('x', 'w-4 h-4'); ?>
    </button>

    <!-- Scrollable Inner Body -->
    <div class="relative z-10 p-4 sm:p-6 overflow-y-auto overscroll-contain space-y-3.5 sm:space-y-4">
      <!-- Top Offer Header -->
      <div class="space-y-1.5 pr-9">
        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-yukt-orange/20 border border-yukt-orange/45 text-amber-300 font-mono text-[10px] sm:text-[11px] font-bold uppercase tracking-wider whitespace-nowrap">
          <span class="w-1.5 h-1.5 rounded-full bg-yukt-orange animate-ping shrink-0"></span>
          <span>CODE: <?php echo htmlspecialchars(OFFER_CODE); ?> &bull; UP TO 25% OFF</span>
        </div>

        <h3 id="offerModalTitle" class="font-display font-bold text-lg sm:text-2xl text-white tracking-tight leading-snug">
          Special Client Offer for Your Project
        </h3>
        <p class="text-[11px] sm:text-xs text-slate-300 leading-relaxed">
          Book now to unlock up to <strong class="text-white">25% OFF</strong>, free SEO &amp; WhatsApp lead setup, plus our full company brochure.
        </p>
      </div>

      <!-- Selectable Offer Packages (Compact 2x2 Grid on both Mobile & Desktop) -->
      <div class="space-y-1.5">
        <div class="font-mono text-[10px] uppercase tracking-wider text-slate-400">
          1. Select Service Offer:
        </div>
        <div class="grid grid-cols-2 gap-2" id="offerChoiceGrid">
          <?php
          $compactLabels = [
            'website-growth'  => ['tag' => '25% OFF',   'title' => 'Business Website',     'sub' => 'Free SEO & SSL Setup'],
            'ads-lead-funnel' => ['tag' => 'ADS OFFER', 'title' => 'Google & Meta Ads',    'sub' => 'WhatsApp Lead Funnel'],
            'software-saas'   => ['tag' => '20% OFF',   'title' => 'Software / Mobile App', 'sub' => 'CRM, ERP & Custom Apps'],
            'ai-whatsapp-bot' => ['tag' => 'FREE DEMO', 'title' => 'AI WhatsApp Bot',      'sub' => '24/7 Auto Lead Reply'],
          ];
          ?>
          <?php foreach ($PROMO_OFFERS as $idx => $offer): ?>
            <?php
              $short = $compactLabels[$offer['id']] ?? ['tag' => $offer['badge'], 'title' => $offer['title'], 'sub' => $offer['offer_tag']];
              $isFirst = ($idx === 0);
            ?>
            <button
              type="button"
              data-offer-title="<?php echo htmlspecialchars($offer['title'] . ' (' . $offer['offer_tag'] . ')'); ?>"
              class="offer-choice-btn text-left p-2.5 sm:p-3 rounded-xl border transition-all <?php echo $isFirst ? 'bg-electric-500/20 border-electric-400 text-white shadow-md shadow-electric-500/20' : 'bg-white/[0.04] border-white/10 text-slate-300 hover:bg-white/[0.08] hover:border-white/25'; ?>"
            >
              <div class="flex items-center justify-between gap-1">
                <span class="font-mono text-[9px] sm:text-[10px] font-bold text-amber-300 uppercase tracking-wide truncate"><?php echo htmlspecialchars($short['tag']); ?></span>
                <span class="offer-check w-3.5 h-3.5 rounded-full flex items-center justify-center text-[9px] shrink-0 <?php echo $isFirst ? 'bg-electric-400 text-navy-950 font-bold' : 'border border-white/20 text-transparent'; ?>">&#10003;</span>
              </div>
              <div class="font-display font-bold text-xs sm:text-sm text-white mt-0.5 leading-tight"><?php echo htmlspecialchars($short['title']); ?></div>
              <div class="text-[10px] sm:text-[11px] text-slate-300 mt-0.5 leading-tight truncate"><?php echo htmlspecialchars($short['sub']); ?></div>
            </button>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Quick Client Info + Direct WhatsApp CTA -->
      <div class="space-y-2 p-3 sm:p-3.5 rounded-2xl bg-navy-950/90 border border-white/10">
        <div class="font-mono text-[10px] uppercase tracking-wider text-slate-400">
          2. Instant WhatsApp Enquiry:
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
          <div>
            <label for="offerClientName" class="sr-only">Your Name</label>
            <input
              type="text"
              id="offerClientName"
              placeholder="Your Name (e.g. Rahul)"
              class="w-full px-3 py-2 rounded-xl bg-white/[0.07] border border-white/15 text-xs sm:text-sm text-white placeholder-slate-400 focus:outline-none focus:border-electric-400"
            >
          </div>
          <div>
            <label for="offerClientPhone" class="sr-only">Phone or Business Name</label>
            <input
              type="text"
              id="offerClientPhone"
              placeholder="Phone / Business Name"
              class="w-full px-3 py-2 rounded-xl bg-white/[0.07] border border-white/15 text-xs sm:text-sm text-white placeholder-slate-400 focus:outline-none focus:border-electric-400"
            >
          </div>
        </div>

        <button
          type="button"
          id="offerClaimWhatsAppBtn"
          style="background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);"
          class="w-full py-3 px-4 rounded-xl font-display font-bold text-xs sm:text-sm text-white shadow-xl shadow-emerald-600/30 border border-emerald-300/40 flex items-center justify-center gap-2 transition-all hover:brightness-110 active:scale-[0.99]"
        >
          <?php echo getIconSvg('whatsapp', 'w-4 h-4'); ?>
          <span>Claim Offer on WhatsApp</span>
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
        </button>
      </div>

      <!-- Brochure Quick Download Bar Inside Offer Modal -->
      <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-white/10 text-[11px] sm:text-xs">
        <span class="text-slate-400 font-mono text-[10px] sm:text-[11px] hidden sm:inline">Want full details?</span>
        <div class="flex items-center gap-2 w-full sm:w-auto">
          <a
            href="<?php echo htmlspecialchars(BROCHURE_PDF_URL); ?>"
            download="VIVEK_TECH_Company_Brochure.pdf"
            data-track-brochure="offer_modal_pdf"
            class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white font-medium border border-white/15 transition-colors"
          >
            <svg class="w-3.5 h-3.5 text-electric-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
            <span>Brochure PDF</span>
          </a>
          <a
            href="<?php echo htmlspecialchars(BROCHURE_VIEW_URL); ?>"
            target="_blank"
            rel="noopener noreferrer"
            data-track-brochure="offer_modal_view"
            class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-electric-500/20 hover:bg-electric-500/30 text-electric-300 font-medium border border-electric-400/30 transition-colors"
          >
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
            <span>Preview Brochure</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>
