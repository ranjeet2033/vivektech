/**
 * VIVEK TECH — Ad Attribution, Conversion Tracking & Client Offer Popup
 */
(function () {
  const WHATSAPP_PHONE = '919334968355';
  const OFFER_CODE = 'VIVEK25';
  const ATTR_KEY = 'vt_ad_attribution';
  const OFFER_SEEN_KEY = 'vt_offer_popup_seen';
  const BANNER_DISMISSED_KEY = 'vt_offer_banner_dismissed';

  // 1. Capture UTM / Ad Click Attribution (Google Ads gclid, Meta fbclid, utm_*)
  function captureAdAttribution() {
    try {
      const params = new URLSearchParams(window.location.search);
      const keys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'gclid', 'fbclid'];
      const found = {};
      let hasAny = false;

      keys.forEach((k) => {
        const val = params.get(k);
        if (val) {
          found[k] = val;
          hasAny = true;
        }
      });

      if (hasAny) {
        found.landing_page = window.location.pathname;
        found.captured_at = new Date().toISOString();
        sessionStorage.setItem(ATTR_KEY, JSON.stringify(found));
      }
      return getAdAttribution();
    } catch (e) {
      return null;
    }
  }

  function getAdAttribution() {
    try {
      const raw = sessionStorage.getItem(ATTR_KEY);
      return raw ? JSON.parse(raw) : null;
    } catch (e) {
      return null;
    }
  }

  function getAttributionTag() {
    const attr = getAdAttribution();
    if (!attr) return '';
    const parts = [];
    if (attr.utm_source) parts.push(`Source: ${attr.utm_source}`);
    if (attr.utm_campaign) parts.push(`Campaign: ${attr.utm_campaign}`);
    if (attr.gclid && !attr.utm_source) parts.push('Google Ad');
    if (attr.fbclid && !attr.utm_source) parts.push('Meta Ad');
    return parts.length ? ` [${parts.join(' | ')}]` : '';
  }

  // 2. Unified Conversion Event Dispatcher (GTM dataLayer + GA4/Google Ads gtag + Meta Pixel fbq)
  function trackEvent(eventName, payload) {
    const attr = getAdAttribution();
    const detail = Object.assign({}, payload || {}, attr ? { ad_attribution: attr } : {});

    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push(Object.assign({ event: eventName }, detail));

    if (typeof window.gtag === 'function') {
      try {
        window.gtag('event', eventName, detail);
        if (window.VT_GADS_WA_SEND_TO && (eventName === 'whatsapp_enquiry' || eventName === 'offer_claim_whatsapp')) {
          window.gtag('event', 'conversion', { send_to: window.VT_GADS_WA_SEND_TO });
        }
      } catch (e) {
        // silent
      }
    }

    if (typeof window.fbq === 'function') {
      try {
        if (eventName === 'whatsapp_enquiry' || eventName === 'offer_claim_whatsapp' || eventName === 'lead_form_submit') {
          window.fbq('track', 'Lead', { content_name: detail.label || eventName });
        } else if (eventName === 'brochure_download' || eventName === 'brochure_view') {
          window.fbq('track', 'ViewContent', { content_name: 'VIVEK TECH Company Brochure' });
        }
      } catch (e) {
        // silent
      }
    }
  }

  window.vtTrackEvent = trackEvent;

  // 3. Global WhatsApp & Brochure Click Tracking
  function initConversionListeners() {
    document.addEventListener('click', (e) => {
      const waLink = e.target.closest('a[href*="wa.me/"]');
      if (waLink) {
        const label = waLink.textContent.trim().slice(0, 80) || waLink.getAttribute('aria-label') || 'WhatsApp Link';
        trackEvent('whatsapp_enquiry', {
          label: label,
          href: waLink.href,
          page: window.location.pathname
        });
      }

      const brochureLink = e.target.closest('[data-track-brochure]');
      if (brochureLink) {
        const actionType = brochureLink.getAttribute('data-track-brochure') || 'brochure_action';
        const isPdf = brochureLink.getAttribute('href')?.toLowerCase().includes('.pdf');
        trackEvent(isPdf ? 'brochure_download' : 'brochure_view', {
          label: actionType,
          page: window.location.pathname
        });
      }
    });
  }

  // 4. Top Offer Announcement Ribbon
  function initTopPromoBanner() {
    const banner = document.getElementById('topOfferBanner');
    const closeBtn = document.getElementById('dismissTopOfferBanner');
    if (!banner) return;

    try {
      if (sessionStorage.getItem(BANNER_DISMISSED_KEY) === '1') {
        banner.classList.add('hidden');
      }
    } catch (e) {
      // silent
    }

    if (closeBtn) {
      closeBtn.addEventListener('click', () => {
        banner.classList.add('hidden');
        try {
          sessionStorage.setItem(BANNER_DISMISSED_KEY, '1');
        } catch (e) {
          // silent
        }
      });
    }
  }

  // 5. Client Offer Modal & Direct WhatsApp Offer Claim
  function initOfferModal() {
    const modal = document.getElementById('clientOfferModal');
    const dialog = document.getElementById('offerModalDialog');
    const backdrop = document.getElementById('offerModalBackdrop');
    const closeBtn = document.getElementById('closeOfferModalBtn');
    const choiceBtns = document.querySelectorAll('.offer-choice-btn');
    const claimBtn = document.getElementById('offerClaimWhatsAppBtn');
    const nameInput = document.getElementById('offerClientName');
    const phoneInput = document.getElementById('offerClientPhone');

    if (!modal) return;

    let selectedOffer = choiceBtns[0]?.getAttribute('data-offer-title') || 'High-Converting Business Website (Up to 25% OFF)';

    function selectOfferBtn(targetBtn) {
      choiceBtns.forEach((btn) => {
        btn.className = 'offer-choice-btn text-left p-2.5 sm:p-3 rounded-xl border transition-all bg-white/[0.04] border-white/10 text-slate-300 hover:bg-white/[0.08] hover:border-white/25';
        const chk = btn.querySelector('.offer-check');
        if (chk) {
          chk.className = 'offer-check w-3.5 h-3.5 rounded-full flex items-center justify-center text-[9px] shrink-0 border border-white/20 text-transparent';
        }
      });
      if (targetBtn) {
        targetBtn.className = 'offer-choice-btn text-left p-2.5 sm:p-3 rounded-xl border transition-all bg-electric-500/20 border-electric-400 text-white shadow-md shadow-electric-500/20';
        const chk = targetBtn.querySelector('.offer-check');
        if (chk) {
          chk.className = 'offer-check w-3.5 h-3.5 rounded-full flex items-center justify-center text-[9px] shrink-0 bg-electric-400 text-navy-950 font-bold';
        }
        selectedOffer = targetBtn.getAttribute('data-offer-title') || selectedOffer;
      }
    }

    choiceBtns.forEach((btn) => {
      btn.addEventListener('click', () => selectOfferBtn(btn));
    });

    function openOfferModal(preselectOfferText) {
      if (preselectOfferText) {
        const match = Array.from(choiceBtns).find((b) =>
          (b.getAttribute('data-offer-title') || '').toLowerCase().includes(preselectOfferText.toLowerCase())
        );
        if (match) {
          selectOfferBtn(match);
        } else {
          selectedOffer = preselectOfferText;
        }
      }

      modal.classList.remove('opacity-0', 'invisible', 'pointer-events-none');
      modal.classList.add('opacity-100', 'visible', 'pointer-events-auto');
      modal.setAttribute('aria-hidden', 'false');
      if (dialog) {
        dialog.classList.remove('scale-95');
        dialog.classList.add('scale-100');
      }
      document.body.style.overflow = 'hidden';

      trackEvent('offer_popup_view', {
        selected_offer: selectedOffer,
        page: window.location.pathname
      });
    }

    function closeOfferModal() {
      modal.classList.remove('opacity-100', 'visible', 'pointer-events-auto');
      modal.classList.add('opacity-0', 'invisible', 'pointer-events-none');
      modal.setAttribute('aria-hidden', 'true');
      if (dialog) {
        dialog.classList.add('scale-95');
        dialog.classList.remove('scale-100');
      }
      document.body.style.overflow = '';
      try {
        sessionStorage.setItem(OFFER_SEEN_KEY, '1');
      } catch (e) {
        // silent
      }
    }

    document.querySelectorAll('.open-offer-modal-btn').forEach((btn) => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        const preset = btn.getAttribute('data-offer') || '';
        openOfferModal(preset);
      });
    });

    closeBtn?.addEventListener('click', closeOfferModal);
    backdrop?.addEventListener('click', closeOfferModal);

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && modal.classList.contains('opacity-100')) {
        closeOfferModal();
      }
    });

    if (claimBtn) {
      const submitOfferWhatsApp = () => {
        const name = nameInput ? nameInput.value.trim() : '';
        const phoneOrBiz = phoneInput ? phoneInput.value.trim() : '';
        const attrTag = getAttributionTag();

        let msg = `Hi Vivek Tech, I want to claim Offer Code ${OFFER_CODE} for: ${selectedOffer}.`;
        if (name) msg += ` Name: ${name}.`;
        if (phoneOrBiz) msg += ` Contact/Business: ${phoneOrBiz}.`;
        msg += ' Please share details & pricing.';
        if (attrTag) msg += attrTag;

        trackEvent('offer_claim_whatsapp', {
          label: selectedOffer,
          offer_code: OFFER_CODE,
          has_name: Boolean(name),
          page: window.location.pathname
        });

        const waUrl = `https://wa.me/${WHATSAPP_PHONE}?text=${encodeURIComponent(msg)}`;
        window.open(waUrl, '_blank', 'noopener,noreferrer');
        closeOfferModal();
      };

      claimBtn.addEventListener('click', submitOfferWhatsApp);
      [nameInput, phoneInput].forEach((inp) => {
        inp?.addEventListener('keydown', (e) => {
          if (e.key === 'Enter') {
            e.preventDefault();
            submitOfferWhatsApp();
          }
        });
      });
    }

    // Auto-show offer modal once per session (faster if landing from an ad or ?offer=1)
    try {
      const params = new URLSearchParams(window.location.search);
      const forceOffer = params.get('offer') === '1';
      const isAdTraffic = Boolean(getAdAttribution());
      const alreadySeen = sessionStorage.getItem(OFFER_SEEN_KEY) === '1';
      const skipRoutes = ['partner-login.php', 'partner-dashboard.php', 'admin-partners.php', '404.php'];
      const isSkippedPage = skipRoutes.some((r) => window.location.pathname.includes(r));

      if (!isSkippedPage && (forceOffer || !alreadySeen)) {
        const delayMs = (forceOffer || isAdTraffic) ? 1200 : 3500;
        setTimeout(() => {
          // Only auto-open if no other modal is open
          const quoteModalOpen = document.getElementById('quoteModal')?.classList.contains('opacity-100');
          if (!quoteModalOpen && modal.classList.contains('opacity-0')) {
            openOfferModal();
          }
        }, delayMs);
      }
    } catch (e) {
      // silent
    }
  }

  function bootAdsAndOffers() {
    captureAdAttribution();
    initConversionListeners();
    initTopPromoBanner();
    initOfferModal();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootAdsAndOffers);
  } else {
    bootAdsAndOffers();
  }
})();
