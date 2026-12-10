<?php if (defined('OFFER_ENABLED') && OFFER_ENABLED && (!isset($showOfferPopup) || $showOfferPopup !== false)): ?>
<!-- ==========================================
     FLOATING CLIENT OFFER TRIGGER PILL (BOTTOM-LEFT)
=========================================== -->
<div id="floatingOfferTrigger" class="fixed bottom-5 left-4 sm:left-5 z-40">
  <button
    type="button"
    class="open-offer-modal-btn group flex items-center gap-2 px-3.5 py-2 rounded-full bg-gradient-to-r from-yukt-orange to-amber-600 hover:from-yukt-orangeLight hover:to-yukt-orange text-white text-xs font-display font-bold shadow-xl shadow-yukt-orange/35 border border-amber-300/40 transition-all hover:scale-105 active:scale-95"
    aria-label="View Special Client Offer"
  >
    <span class="relative flex h-2 w-2 shrink-0">
      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-80"></span>
      <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
    </span>
    <span>₹4,999 Offer</span>
  </button>
</div>

<!-- ==========================================
     SMALL & SIMPLE CLIENT OFFER POPUP
=========================================== -->
<div
  id="clientOfferModal"
  class="fixed inset-0 z-50 flex items-center justify-center p-4 opacity-0 invisible pointer-events-none transition-all duration-300"
  role="dialog"
  aria-modal="true"
  aria-hidden="true"
  aria-labelledby="offerModalTitle"
>
  <!-- Backdrop -->
  <div id="offerModalBackdrop" class="absolute inset-0 bg-navy-950/75 backdrop-blur-sm transition-opacity duration-300"></div>

  <!-- Compact Small Card -->
  <div
    id="offerModalDialog"
    class="relative w-full max-w-sm bg-navy-900 border border-white/20 rounded-2xl shadow-2xl shadow-black/90 overflow-hidden z-10 transform scale-95 transition-transform duration-300 text-white"
  >
    <div class="h-1 w-full bg-gradient-to-r from-electric-500 via-cyan-400 to-yukt-orange"></div>

    <!-- Close Button -->
    <button
      type="button"
      id="closeOfferModalBtn"
      class="absolute top-3 right-3 text-slate-300 hover:text-white p-1.5 rounded-lg bg-white/10 hover:bg-white/20 transition-colors focus:outline-none z-20"
      aria-label="Close Offer Popup"
    >
      <?php echo getIconSvg('x', 'w-4 h-4'); ?>
    </button>

    <div class="p-5 sm:p-6 space-y-3.5">
      <!-- Badge & Short Title -->
      <div class="space-y-1.5 pr-7">
        <span class="inline-block px-2.5 py-0.5 rounded-full bg-yukt-orange/20 border border-yukt-orange/40 text-amber-300 font-mono text-[10px] font-bold uppercase tracking-wider">
          CODE: <?php echo htmlspecialchars(OFFER_CODE); ?> &bull; STARTING ₹4,999
        </span>
        <h3 id="offerModalTitle" class="font-display font-bold text-xl text-white leading-snug">
          Website Starting @ ₹4,999!
        </h3>
        <p class="text-xs text-slate-300 leading-relaxed">
          Launch your business website, software, or Google Ads funnel with up to <strong class="text-white">25% OFF</strong>.
        </p>
      </div>

      <!-- Simple 2-Field Form -->
      <div class="space-y-2.5">
        <div>
          <label for="offerServiceSelect" class="sr-only">Select Service</label>
          <select
            id="offerServiceSelect"
            class="w-full px-3 py-2.5 rounded-xl bg-navy-950 border border-white/15 text-xs sm:text-sm text-white focus:outline-none focus:border-electric-400 cursor-pointer"
          >
            <option value="<?php echo htmlspecialchars(defined('WEBSITE_OFFER_SERVICE') ? WEBSITE_OFFER_SERVICE : 'Business Website — ₹4,999 offer'); ?>">
              <?php echo htmlspecialchars(defined('WEBSITE_OFFER_SERVICE') ? WEBSITE_OFFER_SERVICE : 'Business Website — ₹4,999 offer'); ?>
            </option>
            <?php foreach ($PROMO_OFFERS as $offer): ?>
              <option value="<?php echo htmlspecialchars($offer['title'] . ' (' . $offer['offer_tag'] . ')'); ?>">
                <?php echo htmlspecialchars($offer['title']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label for="offerClientContact" class="sr-only">Your Name or Phone</label>
          <input
            type="text"
            id="offerClientContact"
            placeholder="Your Name / Phone (Optional)"
            class="w-full px-3 py-2.5 rounded-xl bg-white/[0.06] border border-white/15 text-xs sm:text-sm text-white placeholder-slate-400 focus:outline-none focus:border-electric-400"
          >
        </div>

        <button
          type="button"
          id="offerClaimWhatsAppBtn"
          style="background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);"
          class="w-full py-2.5 px-4 rounded-xl font-display font-bold text-sm text-white shadow-lg shadow-emerald-600/25 border border-emerald-300/40 flex items-center justify-center gap-2 transition-all hover:brightness-110 active:scale-[0.99]"
        >
          <?php echo getIconSvg('whatsapp', 'w-4 h-4'); ?>
          <span>Claim Offer on WhatsApp</span>
        </button>
      </div>

      <!-- Subtle Brochure Link -->
      <div class="pt-2 border-t border-white/10 text-center">
        <a
          href="<?php echo htmlspecialchars(BROCHURE_PDF_URL); ?>"
          download="VIVEK_TECH_Company_Brochure.pdf"
          data-track-brochure="offer_modal_pdf"
          class="inline-flex items-center gap-1.5 text-xs text-electric-400 hover:text-electric-300 font-medium transition-colors"
        >
          <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
          <span>Download Brochure (PDF)</span>
        </a>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>
