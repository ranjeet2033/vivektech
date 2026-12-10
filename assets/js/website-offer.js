(() => {
    const form = document.getElementById('website-offer-form');
    const callLinks = document.querySelectorAll('[data-offer-call]');
    const whatsappLinks = document.querySelectorAll('[data-offer-whatsapp]');

    function recordConversion(sendTo, parameters = {}) {
        if (sendTo && typeof window.gtag === 'function') {
            window.gtag('event', 'conversion', { send_to: sendTo, ...parameters });
        }
    }

    function openTrackedDestination(destination, sendTo) {
        if (!sendTo || typeof window.gtag !== 'function') {
            window.location.assign(destination);
            return;
        }

        let opened = false;
        const open = () => {
            if (opened) return;
            opened = true;
            window.location.assign(destination);
        };

        window.setTimeout(open, 350);
        recordConversion(sendTo, { event_callback: open, event_timeout: 350 });
    }

    if (form) {
        const button = form.querySelector('button[type="submit"]');
        const feedback = form.querySelector('.website-offer__feedback');

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            if (button.disabled) return;

            const fields = new FormData(form);
            const name = (fields.get('full_name') || '').trim();
            const email = (fields.get('email') || '').trim();
            const phone = (fields.get('phone') || '').trim();
            const details = (fields.get('message') || '').trim();

            if (!name || !email || !details) {
                const missingName = !name ? 'full_name' : (!email ? 'email' : 'message');
                const field = form.elements.namedItem(missingName);
                if (field) {
                    if (!field.value.trim()) field.value = '';
                    field.reportValidity();
                }
                return;
            }

            const message = [
                'Hi Vivek Tech, I would like a quote for the business website offer starting at ₹4,999.',
                'Name: ' + name,
                'Email: ' + email,
                phone && 'Phone / WhatsApp: ' + phone,
                'Website requirements: ' + details,
            ].filter(Boolean).join('\n');

            const baseWhatsApp = form.dataset.whatsappUrl || 'https://wa.me/919334968355';
            const whatsapp = new URL(baseWhatsApp);
            whatsapp.searchParams.set('text', message);

            // Also persist the enquiry to api/contact-submit.php in background without blocking WhatsApp redirect
            try {
                if (form.action && typeof navigator.sendBeacon === 'function') {
                    navigator.sendBeacon(form.action, fields);
                } else if (form.action && typeof fetch === 'function') {
                    fetch(form.action, { method: 'POST', body: fields, keepalive: true }).catch(() => {});
                }
            } catch (_) {}

            if (feedback) {
                feedback.textContent = 'Opening WhatsApp with your quote details...';
                feedback.className = 'website-offer__feedback text-xs font-semibold text-emerald-700 text-center pt-1';
                feedback.hidden = false;
            }

            button.disabled = true;
            openTrackedDestination(whatsapp.href, form.dataset.conversion);
        });

        button.disabled = false;
        window.addEventListener('pageshow', () => {
            button.disabled = false;
            if (feedback) feedback.hidden = true;
        });
    }

    callLinks.forEach((link) => {
        link.addEventListener('click', (event) => {
            if (event.button !== 0 || event.altKey || event.ctrlKey || event.shiftKey || event.metaKey) return;
            event.preventDefault();
            openTrackedDestination(link.href, link.dataset.conversion);
        });
    });

    whatsappLinks.forEach((link) => {
        link.addEventListener('click', () => {
            recordConversion(link.dataset.conversion);
        });
    });
})();
