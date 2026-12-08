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
    <i data-lucide="sparkles" class="w-3.5 h-3.5 group-hover:rotate-12 transition-transform"></i>
  </button>
</div>

<!-- ==========================================
     GLOBAL CLIENT OFFER & WHATSAPP ENQUIRY MODAL
=========================================== -->
<div
  id="clientOfferModal"
  class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 opacity-0 pointer-events-none transition-all duration-300"
  role="dialog"
  aria-modal="true"
  aria-labelledby="offerModalTitle"
>
  <!-- Backdrop -->
  <div id="offerModalBackdrop" class="absolute inset-0 bg-navy-950/75 backdrop-blur-md transition-opacity duration-300"></div>

  <!-- Dialog Card -->
  <div id="offerModalDialog" class="relative w-full max-w-xl bg-navy-900 border border-white/20 rounded-3xl shadow-2xl shadow-black/90 p-5 sm:p-8 overflow-y-auto max-h-[92vh] z-10 transform scale-95 transition-transform duration-300 text-white">
    <!-- Ambient Glows -->
    <div class="absolute -top-20 -right-20 w-52 h-52 bg-yukt-orange/25 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-20 -left-20 w-52 h-52 bg-electric-500/20 rounded-full blur-3xl pointer-events-none"></div>

    <!-- Close Button -->
    <button
      type="button"
      id="closeOfferModalBtn"
      class="absolute top-4 right-4 text-slate-400 hover:text-white p-2 rounded-xl bg-white/5 hover:bg-white/15 border border-white/10 transition-colors focus:outline-none z-20"
      aria-label="Close Offer Popup"
    >
      <i data-lucide="x" class="w-4 h-4"></i>
    </button>

    <div class="relative z-10 space-y-5">
      <!-- Top Offer Badge -->
      <div class="space-y-2 pr-8">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-yukt-orange/20 border border-yukt-orange/40 text-amber-300 font-mono text-[11px] font-bold uppercase tracking-wider">
          <span class="w-1.5 h-1.5 rounded-full bg-yukt-orange animate-ping"></span>
          <span><?php echo htmlspecialchars(OFFER_BADGE); ?> &bull; CODE: <?php echo htmlspecialchars(OFFER_CODE); ?></span>
        </div>

        <h3 id="offerModalTitle" class="font-display font-bold text-2xl sm:text-3xl text-white tracking-tight leading-tight">
          <?php echo htmlspecialchars(OFFER_HEADLINE); ?>
        </h3>
        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
          <?php echo htmlspecialchars(OFFER_SUBTEXT); ?>
        </p>
      </div>

      <!-- Selectable Offer Packages -->
      <div class="space-y-2">
        <div class="font-mono text-[11px] uppercase tracking-wider text-slate-400">
          1. Select Your Service Offer:
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2" id="offerChoiceGrid">
          <?php foreach ($PROMO_OFFERS as $idx => $offer): ?>
            <button
              type="button"
              data-offer-title="<?php echo htmlspecialchars($offer['title'] . ' (' . $offer['offer_tag'] . ')'); ?>"
              class="offer-choice-btn text-left p-3 rounded-2xl border transition-all <?php echo ($idx === 0) ? 'bg-electric-500/20 border-electric-400 text-white shadow-md shadow-electric-500/20' : 'bg-white/[0.04] border-white/10 text-slate-300 hover:bg-white/[0.08] hover:border-white/25'; ?>"
            >
              <div class="font-mono text-[10px] font-bold text-amber-300 uppercase tracking-wide"><?php echo htmlspecialchars($offer['badge']); ?></div>
              <div class="font-display font-bold text-xs sm:text-sm text-white mt-0.5"><?php echo htmlspecialchars($offer['title']); ?></div>
              <div class="text-[11px] text-slate-300 mt-0.5"><?php echo htmlspecialchars($offer['offer_tag']); ?></div>
            </button>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Quick Client Info for WhatsApp Enquiry -->
      <div class="space-y-2.5 p-4 rounded-2xl bg-navy-950/80 border border-white/10">
        <div class="font-mono text-[11px] uppercase tracking-wider text-slate-400">
          2. Quick Details for Instant WhatsApp Quote:
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
          <div>
            <label for="offerClientName" class="sr-only">Your Name</label>
            <input
              type="text"
              id="offerClientName"
              placeholder="Your Name (e.g. Rahul)"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white/[0.06] border border-white/15 text-xs sm:text-sm text-white placeholder-slate-400 focus:outline-none focus:border-electric-400"
            >
          </div>
          <div>
            <label for="offerClientPhone" class="sr-only">Phone or Business Name</label>
            <input
              type="text"
              id="offerClientPhone"
              placeholder="Phone / Business Name"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white/[0.06] border border-white/15 text-xs sm:text-sm text-white placeholder-slate-400 focus:outline-none focus:border-electric-400"
            >
          </div>
        </div>

        <!-- Primary Claim on WhatsApp CTA -->
        <button
          type="button"
          id="offerClaimWhatsAppBtn"
          class="w-full py-3.5 px-5 rounded-xl font-display font-bold text-sm text-white bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-400 hover:to-teal-500 shadow-xl shadow-emerald-600/30 border border-emerald-300/40 flex items-center justify-center gap-2 transition-all active:scale-[0.99]"
        >
          <i data-lucide="message-circle" class="w-4 h-4"></i>
          <span>Claim Offer &amp; Enquire on WhatsApp</span>
          <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
        </button>
      </div>

      <!-- Brochure Quick Download Bar Inside Offer Modal -->
      <div class="flex flex-col sm:flex-row items-center justify-between gap-2.5 pt-2 border-t border-white/10 text-xs">
        <span class="text-slate-400 font-mono text-[11px]">Want full details first?</span>
        <div class="flex flex-wrap items-center gap-2">
          <a
            href="<?php echo htmlspecialchars(BROCHURE_PDF_URL); ?>"
            download="VIVEK_TECH_Company_Brochure.pdf"
            data-track-brochure="offer_modal_pdf"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white font-medium border border-white/15 transition-colors"
          >
            <i data-lucide="download" class="w-3.5 h-3.5 text-electric-400"></i>
            <span>Download Brochure (PDF)</span>
          </a>
          <a
            href="<?php echo htmlspecialchars(BROCHURE_VIEW_URL); ?>"
            target="_blank"
            rel="noopener noreferrer"
            data-track-brochure="offer_modal_view"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-electric-500/20 hover:bg-electric-500/30 text-electric-300 font-medium border border-electric-400/30 transition-colors"
          >
            <i data-lucide="book-open" class="w-3.5 h-3.5"></i>
            <span>Preview Brochure</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>
