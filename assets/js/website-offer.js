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

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            if (button.disabled) return;

            const fields = new FormData(form);
            const name = fields.get('full_name').trim();
            const details = fields.get('message').trim();
            if (!name || !details) {
                const field = form.elements.namedItem(name ? 'message' : 'full_name');
                field.value = '';
                field.reportValidity();
                return;
            }

            const email = fields.get('email').trim();
            const phone = fields.get('phone').trim();
            const message = [
                'Hi Vivek Tech, I would like a quote for the business website offer starting at ₹4,999.',
                'Name: ' + name,
                email && 'Email: ' + email,
                phone && 'Phone: ' + phone,
                'Website requirements: ' + details,
            ].filter(Boolean).join('\n');

            const whatsapp = new URL(form.dataset.whatsappUrl);
            whatsapp.searchParams.set('text', message);
            button.disabled = true;
            openTrackedDestination(whatsapp.href, form.dataset.conversion);
        });

        button.disabled = false;
        window.addEventListener('pageshow', () => {
            button.disabled = false;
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
