(() => {
    const form = document.getElementById('website-offer-form');
    const callLink = document.querySelector('[data-offer-call]');
    const whatsappLink = document.querySelector('[data-offer-whatsapp]');
    const feedback = form.querySelector('.website-offer__feedback');
    const button = form.querySelector('button[type="submit"]');

    function recordConversion(sendTo, parameters = {}) {
        if (!sendTo || typeof window.gtag !== 'function') return false;
        window.gtag('event', 'conversion', { send_to: sendTo, ...parameters });
        return true;
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (button.disabled) return;
        button.disabled = true;
        feedback.hidden = true;
        feedback.removeAttribute('data-error');
        try {
            const response = await fetch(form.action, { method: 'POST', body: new FormData(form) });
            const result = await response.json();
            if (!response.ok || result.success !== true || !Number.isInteger(result.inquiry_id) || result.inquiry_id < 1) {
                feedback.setAttribute('data-error', '');
                feedback.textContent = !response.ok && result.message
                    ? result.message
                    : 'We could not confirm your enquiry. Please try again, call us or message us on WhatsApp.';
                return;
            }
            feedback.textContent = result.message;
            form.reset();
            recordConversion(form.dataset.conversion, { transaction_id: 'inquiry-' + result.inquiry_id });
        } catch {
            feedback.setAttribute('data-error', '');
            feedback.textContent = 'The enquiry service could not be reached. Please try again, call us or message us on WhatsApp.';
        } finally {
            feedback.hidden = false;
            button.disabled = false;
        }
    });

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

    whatsappLink.addEventListener('click', () => {
        recordConversion(whatsappLink.dataset.conversion);
    });
})();

