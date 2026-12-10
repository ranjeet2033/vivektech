<?php
$activePage = 'services';
$pageTitle = 'Professional Business Websites from ₹4,999 | VIVEK TECH';
$pageDesc = 'Get a free quote for a mobile-friendly business website from Vivek Tech. Website development starts at ₹4,999.';
$showOfferPopup = false;
require_once __DIR__ . '/includes/header.php';

$cssVersion = filemtime(__DIR__ . '/assets/css/website-offer.css');
$scriptVersion = filemtime(__DIR__ . '/assets/js/website-offer.js');
$offerMessage = 'Hi Vivek Tech, I am interested in the business website offer starting at ₹4,999. Please share the package details.';
$formConversion = GOOGLE_ADS_ID . '/' . GOOGLE_ADS_FORM_LABEL;
$phoneConversion = GOOGLE_ADS_PHONE_LABEL ? GOOGLE_ADS_ID . '/' . GOOGLE_ADS_PHONE_LABEL : '';
$whatsAppConversion = GOOGLE_ADS_OFFER_WA_LABEL ? GOOGLE_ADS_ID . '/' . GOOGLE_ADS_OFFER_WA_LABEL : '';
?>
<link rel="stylesheet" href="assets/css/website-offer.css?v=<?= $cssVersion ?>">
<section class="website-offer" aria-labelledby="offer-title">
    <div class="website-offer__layout">
        <div class="website-offer__intro">
            <h1 id="offer-title">A professional website for your business</h1>
            <p class="website-offer__price">Starting at <strong>₹4,999</strong></p>
            <p>Get a mobile-friendly website that helps customers find your business and get in touch. Share what you need and we’ll confirm the scope and total price before work starts.</p>
            <div class="website-offer__actions">
                <a href="#website-quote" class="website-offer__button">Get a free quote</a>
                <a href="tel:+<?= PHONE_RAW ?>" data-offer-call data-conversion="<?= $phoneConversion ?>">Call <?= PHONE_NUMBER ?></a>
                <a href="<?= htmlspecialchars(getWhatsAppUrl($offerMessage), ENT_QUOTES) ?>" target="_blank" rel="noopener noreferrer" data-offer-whatsapp data-conversion="<?= $whatsAppConversion ?>">Ask on WhatsApp</a>
            </div>
        </div>
        <div class="website-offer__panel" id="website-quote">
            <h2>Get your free website quote</h2>
            <form action="api/contact-submit.php" method="post" id="website-offer-form" data-conversion="<?= $formConversion ?>">
                <input type="hidden" name="service_needed" value="<?= htmlspecialchars(WEBSITE_OFFER_SERVICE, ENT_QUOTES) ?>">
                <div hidden aria-hidden="true">
                    <label for="offer-website">Website</label>
                    <input id="offer-website" name="website_honey" tabindex="-1" autocomplete="off">
                </div>
                <div class="website-offer__fields">
                    <label>Name <input name="full_name" autocomplete="name" maxlength="150" required></label>
                    <label>Email <input name="email" type="email" autocomplete="email" maxlength="150" required></label>
                    <label>Phone or WhatsApp <small>(optional)</small><input name="phone" type="tel" autocomplete="tel" maxlength="40"></label>
                    <label>What does your business need? <textarea name="message" rows="3" maxlength="2500" required></textarea></label>
                </div>
                <p class="website-offer__privacy">We’ll use your details to reply about your website. <a href="privacy-policy.php">Privacy policy</a></p>
                <button type="submit" class="website-offer__button">Send enquiry</button>
                <p class="website-offer__feedback" role="status" aria-live="polite" hidden></p>
            </form>
        </div>
    </div>
</section>
<script defer src="assets/js/website-offer.js?v=<?= $scriptVersion ?>"></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

