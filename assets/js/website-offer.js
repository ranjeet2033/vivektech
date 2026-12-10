(() => {
    const form = document.getElementById('website-offer-form');
    const callLinks = document.querySelectorAll('[data-offer-call]');
    const whatsappLinks = document.querySelectorAll('[data-offer-whatsapp]');
    const feedback = form ? form.querySelector('.website-offer__feedback') : null;
    const button = form ? form.querySelector('button[type="submit"]') : null;

    function recordConversion(sendTo, parameters = {}) {
        if (!sendTo || typeof window.gtag !== 'function') return false;
        window.gtag('event', 'conversion', { send_to: sendTo, ...parameters });
        return true;
    }

    if (form && feedback && button) {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (button.disabled) return;
            button.disabled = true;
            feedback.hidden = true;
            feedback.classList.add('hidden');
            feedback.removeAttribute('data-error');
            try {
                const response = await fetch(form.action, { method: 'POST', body: new FormData(form) });
                const result = await response.json();
                if (!response.ok || result.success !== true || !Number.isInteger(result.inquiry_id) || result.inquiry_id < 1) {
                    feedback.setAttribute('data-error', '');
                    feedback.className = 'website-offer__feedback mt-3 p-3 rounded-xl text-xs sm:text-sm font-medium bg-red-50 text-red-700 border border-red-200';
                    feedback.textContent = !response.ok && result.message
                        ? result.message
                        : 'We could not confirm your enquiry. Please try again, call us or message us on WhatsApp.';
                    return;
                }
                feedback.className = 'website-offer__feedback mt-3 p-3 rounded-xl text-xs sm:text-sm font-medium bg-emerald-50 text-emerald-800 border border-emerald-200';
                feedback.textContent = result.message;
                form.reset();
                recordConversion(form.dataset.conversion, { transaction_id: 'inquiry-' + result.inquiry_id });
            } catch {
                feedback.setAttribute('data-error', '');
                feedback.className = 'website-offer__feedback mt-3 p-3 rounded-xl text-xs sm:text-sm font-medium bg-red-50 text-red-700 border border-red-200';
                feedback.textContent = 'The enquiry service could not be reached. Please try again, call us or message us on WhatsApp.';
            } finally {
                feedback.hidden = false;
                feedback.classList.remove('hidden');
                button.disabled = false;
            }
        });
    }

    callLinks.forEach((callLink) => {
        callLink.addEventListener('click', (event) => {
            if (event.button !== 0 || event.altKey || event.ctrlKey || event.shiftKey || event.metaKey) return;
            let opened = false;
            const openDialler = () => {
                if (opened) return;
                opened = true;
                window.location.href = callLink.href;
            };
            if (recordConversion(callLink.dataset.conversion, { event_callback: openDialler, event_timeout: 350 })) {
                event.preventDefault();
                window.setTimeout(openDialler, 350);
            }
        });
    });

    whatsappLinks.forEach((whatsappLink) => {
        whatsappLink.addEventListener('click', () => {
            recordConversion(whatsappLink.dataset.conversion);
        });
    });
})();
