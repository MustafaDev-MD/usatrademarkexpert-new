<?php
declare(strict_types=1);
?>

<section class="page-hero">
    <div class="container text-center">
        <div class="breadcrumb-ms">
            <a href="./">
                Home
            </a>
            / Contact
        </div>
        <span class="section-eyebrow">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 12a8 8 0 0 1-11.5 7.2L4 21l1.8-5.5A8 8 0 1 1 21 12z" />
            </svg>
            Contact us
        </span>
        <h1>
            Start Protecting Your Brand Today
        </h1>
        <p class="lede mx-auto">
            Connect with our team to request a clearance search, start a new federal filing, or check the status of your pending application.
        </p>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card-ms text-center reveal d1">
                    <div class="card-ic mx-auto">
                        <img src="assets/img/usatrademark-old/contact/phone.svg" alt="Phone contact" width="26" height="26">
                    </div>
                    <h3>
                        Phone
                    </h3>
                    <p class="mb-1">
                        <a href="tel:+14243672040" style="font-weight:600;">
                            +1 (424) 367-2040
                        </a>
                    </p>
                    <p class="form-note mb-0">
                        Mon-Fri (9AM-6PM PST)
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-ms text-center reveal d2">
                    <div class="card-ic mx-auto">
                        <img src="assets/img/usatrademark-old/contact/email.svg" alt="Email contact" width="26" height="26">
                    </div>
                    <h3>
                        Email us
                    </h3>
                    <p class="mb-1">
                        <a href="mailto:legal@usatrademarkexpert.com" style="font-weight:600;">
                            legal@usatrademarkexpert.com
                        </a>
                    </p>
                    <p class="form-note mb-0">
                        Email us anytime
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-ms text-center reveal d3">

                    <div class="card-ic mx-auto">
                        <img src="assets/img/usatrademark-old/contact/live-chat.svg"
                            alt="Live chat" width="26" height="26">
                    </div>

                    <h3>Live chat</h3>

                    <p class="mb-1">
                        <a href="javascript:void(0);"
                            style="font-weight:600;"
                            style="cursor:pointer;" 
                            onclick="Tawk_API.maximize();">
                            We'd love to talk
                        </a>
                    </p>

                    <p class="form-note mb-0" style="cursor:pointer;" onclick="Tawk_API.maximize();">
                        Click here for a live session
                    </p>
                </div>
            </div>
            <!-- </div>
            <div class="col-md-3">
                <div class="card-ms text-center reveal d3">
                    <div class="card-ic mx-auto">
                        <img src="assets/img/usatrademark-old/contact/live-chat.svg" alt="Live chat" width="26" height="26">
                    </div>
                    <h3>
                        Address
                    </h3>
                    <p class="mb-1">
                        <a href="#" style="font-weight:600;">
                            3550 Watt Ave,
                        </a>
                    </p>
                    <p class="form-note mb-0">
                        Sacramento, CA 95821
                    </p>
                </div>
            </div> -->
        </div>
        <div class="row g-5 align-items-start">
            <div class="col-lg-5 reveal">
                <span class="section-eyebrow">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <path d="M3 7l9 6 9-6" />
                    </svg>
                    Send a message
                </span>
                <h2 class="section-title">
                    Send a message
                </h2>
                <p class="section-lede">
                    Tell us about your brand and the support you need. You can also reach us at 3550 Watt Ave, Sacramento, CA 95821.
                </p>
                <ul class="ticklist mt-3">
                    <li>
                        Free, no-obligation consultation
                    </li>
                    <li>
                        Talk to a real specialist, not a bot
                    </li>
                    <li>
                        Honest guidance on your best next step
                    </li>
                </ul>
                <!-- <div class="hero-photo mt-4 reveal" style="aspect-ratio:16/10;">
                    <img src="assets/photo.php?p=businesswoman&w=800" alt="A USA Trademark Expert trademark specialist ready to help" loading="lazy">
                </div> -->
                <div class="guarantee mt-4">
                    <span class="g-ic">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 21s-7-6.3-7-11a7 7 0 0 1 14 0c0 4.7-7 11-7 11z" />
                            <circle cx="12" cy="10" r="2.5" />
                        </svg>
                    </span>
                    <div>
                        <h4 class="mb-1" style="font-size:1rem;">
                            Headquarters
                        </h4>
                        <p class="mb-0 form-note">
                            3550 Watt Ave,
                            <br>
                            Sacramento, CA 95821
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <form id="contact-form" class="form-shell" action="form-submit" method="POST" data-server-submit novalidate>
                    <?php render_form_security_fields('contact'); ?>
                    <div class="form-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    Full name
                                    <span class="text-danger">
                                        *
                                    </span>
                                </label>
                                <input type="text" class="form-control" name="name" required placeholder="Jane Founder">
                                <div class="invalid-feedback">
                                    Please enter your name.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    Email
                                    <span class="text-danger">
                                        *
                                    </span>
                                </label>
                                <input type="email" class="form-control" name="email" required placeholder="you@company.com">
                                <div class="invalid-feedback">
                                    Enter a valid email.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    Phone
                                </label>
                                <input type="tel" class="form-control" name="phone" placeholder="(555) 123-4567">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    What do you need help with?
                                </label>
                                <select class="form-select" name="topic">
                                    <option>
                                        New trademark registration
                                    </option>
                                    <option>
                                        Trademark search
                                    </option>
                                    <option>
                                        Office action response
                                    </option>
                                    <option>
                                        Monitoring or renewal
                                    </option>
                                    <option>
                                        International registration
                                    </option>
                                    <option>
                                        Something else
                                    </option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">
                                    Message
                                    <span class="text-danger">
                                        *
                                    </span>
                                </label>
                                <textarea class="form-control" name="message" required placeholder="Tell us about your brand and how we can help…"></textarea>
                                <div class="invalid-feedback">
                                    Please include a short message.
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="c1" name="consent" required>
                                    <label class="form-check-label form-note" for="c1">
                                        I agree to the
                                        <a href="terms">
                                            Terms
                                        </a>
                                        and
                                        <a href="privacy-policy">
                                            Privacy Policy
                                        </a>
                                        .
                                    </label>
                                    <div class="invalid-feedback">
                                        Please accept to continue.
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg w-100 btn-icon">
                                    Send Message
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14" />
                                        <path d="M13 6l6 6-6 6" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="form-success">
                        <div class="fs-ic">
                            <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 6L9 17l-5-5" />
                            </svg>
                        </div>
                        <h3>
                            Message sent!
                        </h3>
                        <p class="mb-1">
                            Thanks for reaching out — a specialist will reply within one business day.
                        </p>
                        <p class="form-note">
                            Check your inbox for our confirmation.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="section bg-soft" id="faq">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5 reveal">
                <span class="section-eyebrow">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 12a8 8 0 0 1-11.5 7.2L4 21l1.8-5.5A8 8 0 1 1 21 12z" />
                    </svg>
                    FAQ
                </span>
                <h2 class="section-title">
                    Frequently Asked Questions
                </h2>
            </div>
            <div class="col-lg-7">
                <?php render_page_faq('contact'); ?>
            </div>
        </div>
    </div>
</section>
<!-- ============ CTA band (shared) ============ -->