<?php

declare(strict_types=1);
?>

<section class="page-hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <div class="breadcrumb-ms">
                    <a href="index.php">
                        Home
                    </a>
                    /
                    <a href="index.php#services">
                        Services
                    </a>
                    / Trademark Search
                </div>
                <span class="section-eyebrow">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="M21 21l-4.3-4.3" />
                    </svg>
                    Trademark Search
                </span>
                <h1>
                    Free Trademark Search
                </h1>
                <p class="lede">
                    A preliminary name search can highlight possible conflicts. Results come from a third-party search provider and may be incomplete or out of date. No results does not mean a name is available.
                </p>
                <form id="lookupForm" class="mark-search mt-4">
                    <span class="ms-ic">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="M21 21l-4.3-4.3" />
                        </svg>
                    </span>
                    <input type="text" name="lk_mark" placeholder="Enter a name, slogan, or logo wording…" aria-label="Trademark to search" required maxlength="200" autocomplete="off">
                    <button id="searchButton" type="submit" class="btn btn-primary">
                        Search
                    </button>
                </form>
                <div id="searchResults" class="mark-search-results" hidden>
                    <p id="searchStatus" class="mark-search-status" role="status" aria-live="polite"></p>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0 mark-search-table">
                            <thead>
                                <tr>
                                    <th scope="col">Trademark</th>
                                    <th scope="col">Owner</th>
                                    <th scope="col">Serial No.</th>
                                    <th scope="col">Filing Date</th>
                                </tr>
                            </thead>
                            <tbody id="searchResultsBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-photo reveal in" style="aspect-ratio:16/13;">
                    <img src="assets/img/usatrademark-old/hero/expert-trademark-search.webp" alt="USA Trademark Expert trademark search" loading="eager">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <h2 class="section-title">
                Understand Your Preliminary Search
            </h2>
            <p class="section-lede mx-auto">
                Use this name search as a starting point before a broader pre-filing review.
            </p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card-ms reveal d1">
                    <div class="card-ic">
                        <!-- <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3l7 3v5c0 4.5-3 8.3-7 10-4-1.7-7-5.5-7-10V6l7-3z" />
                            <path d="M9 12l2 2 4-4" />
                        </svg> -->
                        <div class="howto-num">
                            01
                        </div>
                    </div>
                    <h3>
                        Enter Your Proposed Name
                    </h3>
                    <p class="mb-0">
                        Search the words you want to use. Try spelling variations and similar wording separately.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card-ms reveal d2">
                    <div class="card-ic">
                        <div class="howto-num">
                            02
                        </div>
                        <!-- <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 4h8v4a4 4 0 0 1-8 0z" />
                            <path d="M8 6H5a3 3 0 0 0 3 3" />
                            <path d="M16 6h3a3 3 0 0 1-3 3" />
                            <path d="M12 12v4" />
                            <path d="M9 20h6" />
                            <path d="M10 16h4" />
                        </svg> -->
                    </div>
                    <h3>
                        Review Possible Matches
                    </h3>
                    <p class="mb-0">
                        Compare the names and owners returned by the search provider. This interface shows up to five results.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card-ms reveal d3">
                    <div class="card-ic">
                        <div class="howto-num">
                            03
                        </div>
                        <!-- <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="9" r="6" />
                            <path d="M9 14l-2 7 5-3 5 3-2-7" />
                        </svg> -->
                    </div>
                    <h3>
                        Plan a Broader Review
                    </h3>
                    <p class="mb-0">
                        A matching name needs further investigation. No matches does not establish availability or guarantee registration.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-soft">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 reveal">
                <h2 class="section-title">
                    Know the Search Limits
                </h2>
                <p>
                    This preliminary tool requests name matches from a third-party search provider. It is not a comprehensive clearance report and does not establish the right to use or register a mark. Similar sounds, designs, related goods, state records and unregistered uses may require separate research.
                </p>
                <p>
                    <b>BEFORE YOU FILE:</b>
                    Verify records and current status in the official USPTO search system and seek qualified advice about potential conflicts.
                </p>

                <div class="d-flex flex-wrap gap-2">
                    <a href="contact.php" class="btn btn-primary btn-icon ">
                        Discuss a Comprehensive Search
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="M13 6l6 6-6 6" />
                        </svg>
                    </a>
                    <a href="comprehensive-search.php" class="btn btn-outline-navy btn-lg">
                        Explore Search Coverage
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-photo mb-4 reveal" style="aspect-ratio:16/10;">
                    <img src="assets/img/services/extension.webp" alt="USA Trademark Expert about section" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ Why search ============ -->
<?php if (false): ?>
    <section class="section">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <span class="section-eyebrow">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3l7 3v5c0 4.5-3 8.3-7 10-4-1.7-7-5.5-7-10V6l7-3z" />
                        <path d="M9 12l2 2 4-4" />
                    </svg>
                    Why it matters
                </span>
                <h2 class="section-title">
                    Understand Your Preliminary Search
                </h2>
                <p class="section-lede mx-auto">
                    Use this name search as a starting point before a broader pre-filing review.
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-ms reveal d1">
                        <div class="card-ic">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 7v5l3 2" />
                            </svg>
                        </div>
                        <h3>
                            Save Time
                        </h3>
                        <p class="mb-0">
                            By registering your trademark, you can avoid lengthy legal battles and disputes in the future, saving you valuable time.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-ms reveal d2">
                        <div class="card-ic">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3v18" />
                                <path d="M6 21h12" />
                                <path d="M3 8l3-4 3 4" />
                                <path d="M15 8l3-4 3 4" />
                                <path d="M3 8a3 3 0 0 0 6 0" />
                                <path d="M15 8a3 3 0 0 0 6 0" />
                            </svg>
                        </div>
                        <h3>
                            Save Money
                        </h3>
                        <p class="mb-0">
                            Securing legal protection reduces the risk of costly legal battles, including litigation expenses and potential damages.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-ms reveal d3">
                        <div class="card-ic">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3l7 3v5c0 4.5-3 8.3-7 10-4-1.7-7-5.5-7-10V6l7-3z" />
                                <path d="M9 12l2 2 4-4" />
                            </svg>
                        </div>
                        <h3>
                            Protect from Infringements
                        </h3>
                        <p class="mb-0">
                            It serves as a strong deterrent against any attempts by individuals or businesses to steal or infringe upon your brand.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- ============ Search packages ============ -->

<?php if (false): ?>
    <section class="section bg-soft">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <span class="section-eyebrow">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3v18" />
                        <path d="M6 21h12" />
                        <path d="M3 8l3-4 3 4" />
                        <path d="M15 8l3-4 3 4" />
                        <path d="M3 8a3 3 0 0 0 6 0" />
                        <path d="M15 8a3 3 0 0 0 6 0" />
                    </svg>
                    Search packages
                </span>
                <h2 class="section-title">
                    Know the Search Limits
                </h2>
                <p class="section-lede mx-auto">
                    This preliminary tool requests name matches from a third-party search provider. It is not a comprehensive clearance report and does not establish the right to use or register a mark. Similar sounds, designs, related goods, state records and unregistered uses may require separate research.
                </p>
            </div>
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-4">
                    <div class="price-card reveal ">
                        <div class="price-name">
                            Federal &amp; State Search
                        </div>
                        <div class="price-badge">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3l7 3v5c0 4.5-3 8.3-7 10-4-1.7-7-5.5-7-10V6l7-3z" />
                                <path d="M9 12l2 2 4-4" />
                            </svg>
                            USA Trademark Expert Guarantee
                        </div>
                        <div class="price-from">
                            Starting from
                        </div>
                        <div class="price-amt">
                            $149
                        </div>
                        <p class="price-desc mt-3 flex-grow-1">
                            Perform a comprehensive search for your name, slogan, or logo through federal and all 50 states. After completion, you will receive a detailed report showing similar trademarks.
                        </p>
                        <a href="comprehensive-search.php" class="btn btn-outline-navy w-100">
                            View More
                        </a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="price-card reveal featured">
                        <div class="price-name">
                            Federal, State &amp; Common Law Search
                        </div>
                        <div class="price-badge">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3l7 3v5c0 4.5-3 8.3-7 10-4-1.7-7-5.5-7-10V6l7-3z" />
                                <path d="M9 12l2 2 4-4" />
                            </svg>
                            USA Trademark Expert Guarantee
                        </div>
                        <div class="price-from">
                            Starting from
                        </div>
                        <div class="price-amt">
                            $299
                        </div>
                        <p class="price-desc mt-3 flex-grow-1">
                            Our comprehensive search explores Federal, State, and Common Law sources to locate potential existing usage of your mark.
                        </p>
                        <a href="comprehensive-search.php" class="btn btn-primary w-100">
                            View More
                        </a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="price-card reveal ">
                        <div class="price-name">
                            Global Search
                        </div>
                        <div class="price-badge">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3l7 3v5c0 4.5-3 8.3-7 10-4-1.7-7-5.5-7-10V6l7-3z" />
                                <path d="M9 12l2 2 4-4" />
                            </svg>
                            USA Trademark Expert Guarantee
                        </div>
                        <div class="price-from">
                            Starting from
                        </div>
                        <div class="price-amt">
                            $499
                        </div>
                        <p class="price-desc mt-3 flex-grow-1">
                            The search includes Federal, State, and Common Law databases, as well as international databases covering Canada, the United Kingdom, the European Union, and WIPO.
                        </p>
                        <a href="comprehensive-search.php" class="btn btn-outline-navy w-100">
                            View More
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- ============ Packages ============ -->

<?php render_component('packages', ['apply_link' => '#request']); ?>


<!-- ============ Request a free search ============ -->

<section class="section" id="request">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5 reveal">
                <span class="section-eyebrow">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <path d="M3 7l9 6 9-6" />
                    </svg>
                    Get started
                </span>
                <h2 class="section-title">
                    Request your free trademark search
                </h2>
                <p class="section-lede">
                    Tell us what you want to protect and we'll check its availability — free.
                </p>
                <ul class="ticklist mt-3">
                    <li>
                        Direct-hit results at no cost
                    </li>
                    <li>
                        No obligation to file with us
                    </li>
                    <li>
                        Your idea stays confidential
                    </li>
                </ul>
            </div>
            <div class="col-lg-7">
                <form class="form-shell" action="form-submit.php" method="POST" data-server-submit novalidate>
                    <?php render_form_security_fields('trademark-search'); ?>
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
                                    <span class="text-danger">
                                        *
                                    </span>
                                </label>
                                <input type="tel" class="form-control" name="phone" required placeholder="(555) 123-4567">
                                <div class="invalid-feedback">
                                    Enter a valid phone number.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    Mark to search
                                    <span class="text-danger">
                                        *
                                    </span>
                                </label>
                                <input type="text" class="form-control" name="mark" id="markField" required placeholder="e.g. Bloom &amp; Co">
                                <div class="invalid-feedback">
                                    This field is required.
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">
                                    How can we help?
                                </label>
                                <textarea class="form-control" name="message" id="searchNotes" placeholder="Tell us a bit about your brand or situation…"></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="c1" name="consent" required>
                                    <label class="form-check-label form-note" for="c1">
                                        I agree to the
                                        <a href="terms.php">
                                            Terms
                                        </a>
                                        and
                                        <a href="privacy-policy.php">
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
                                    Run My Free Search
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14" />
                                        <path d="M13 6l6 6-6 6" />
                                    </svg>
                                </button>
                                <p class="form-note text-center mt-2">
                                    No obligation. A specialist replies within one business day.
                                </p>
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
                            Request received!
                        </h3>
                        <p class="mb-1">
                            Thanks — we'll be in touch within one business day.
                        </p>
                        <p class="form-note">
                            A confirmation is on its way to your inbox.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<!-- ============ Testimonials ============ -->

<?php if (false): ?>
    <section class="section bg-soft">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <span class="section-eyebrow">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7 7h4v6a4 4 0 0 1-4 4" />
                        <path d="M15 7h4v6a4 4 0 0 1-4 4" />
                    </svg>
                    Client testimonials
                </span>
                <h2 class="section-title">
                    What our clients say
                </h2>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="tst-card reveal d1">
                        <div class="tst-stars">
                            ★★★★★
                        </div>
                        <p>
                            “Incredible team! USA Trademark Expert&rsquo; expert guidance made the trademark registration process a breeze. If you&rsquo;re looking for trademark registration expertise, look no further!”
                        </p>
                        <div class="tst-who">
                            <span class="tst-avatar">
                                JS
                            </span>
                            <div>
                                <div class="tst-name">
                                    Jenny Smith
                                </div>
                                <div class="tst-role">
                                    CEO of Diversion
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="tst-card reveal d2">
                        <div class="tst-stars">
                            ★★★★★
                        </div>
                        <p>
                            “We were worried about trademark infringements, and that&rsquo;s when we stumbled upon USA Trademark Expert. Their thorough examination helped us find potential conflicts. I couldn&rsquo;t be happier!”
                        </p>
                        <div class="tst-who">
                            <span class="tst-avatar">
                                SB
                            </span>
                            <div>
                                <div class="tst-name">
                                    Simon Blake
                                </div>
                                <div class="tst-role">
                                    Manager at Pixel City
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="tst-card reveal d3">
                        <div class="tst-stars">
                            ★★★★★
                        </div>
                        <p>
                            “USA Trademark Expert provided an exceptional experience, demonstrating professionalism and expertise throughout the consultation and registration process. Highly recommended!”
                        </p>
                        <div class="tst-who">
                            <span class="tst-avatar">
                                EL
                            </span>
                            <div>
                                <div class="tst-name">
                                    Eleanor Louis
                                </div>
                                <div class="tst-role">
                                    Team Lead at Infinite Tech
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="tst-card reveal d1">
                        <div class="tst-stars">
                            ★★★★★
                        </div>
                        <p>
                            “USA Trademark Expert has done an exceptional job! Their team expertly navigated complex regulations, addressing concerns through clear communication and proactive measures for a successful resolution.”
                        </p>
                        <div class="tst-who">
                            <span class="tst-avatar">
                                PR
                            </span>
                            <div>
                                <div class="tst-name">
                                    Peter Richard
                                </div>
                                <div class="tst-role">
                                    Owner of Southern Sea
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="tst-card reveal d2">
                        <div class="tst-stars">
                            ★★★★★
                        </div>
                        <p>
                            “I had a great experience with USA Trademark Expert. Their timely alerts and comprehensive reports provided valuable insights, allowing proactive protection against potential threats.”
                        </p>
                        <div class="tst-who">
                            <span class="tst-avatar">
                                MG
                            </span>
                            <div>
                                <div class="tst-name">
                                    Melissa Gabrielle
                                </div>
                                <div class="tst-role">
                                    CEO of Hive Studio
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- ============ FAQ ============ -->

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="text-center mb-5 reveal">
                    <span class="section-eyebrow">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 12a8 8 0 0 1-11.5 7.2L4 21l1.8-5.5A8 8 0 1 1 21 12z" />
                        </svg>
                        FAQ
                    </span>
                    <h2 class="section-title">
                        Frequently asked questions
                    </h2>
                </div>
                <?php
                render_page_faq('trademark-search');
                ?>
            </div>
        </div>
    </div>
</section>

<!-- ============ Closing CTA ============ -->

<?php if (false): ?>
    <section class="section pt-0">
        <div class="container">
            <div class="cta-band reveal">
                <h2>
                    Ready to protect your brand?
                </h2>
                <p class="mb-4">
                    Register your trademark with USA Trademark Expert starting at $35 only.
                </p>
                <a href="trademark-registration.php" class="btn btn-accent btn-lg btn-icon">
                    Get Started Now
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="M13 6l6 6-6 6" />
                    </svg>
                </a>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php /* Source service pages do not include this extra CTA. */ if (false): render_component('default-cta');
endif; ?>