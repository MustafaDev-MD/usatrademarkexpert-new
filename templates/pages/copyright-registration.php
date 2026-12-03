<?php

declare(strict_types=1);

$copyrightProcessCards = [
    [
        'title' => 'Required for Federal Lawsuits',
        'description' => 'You cannot sue unauthorized copiers in U.S. federal court without an official copyright registration.',
    ],
    [
        'title' => 'Claim Up to $150k in Damages',
        'description' => 'Timely registration qualifies you for statutory damages up to $150,000 per infringement plus legal fees.',
    ],
    [
        'title' => 'Customs Import Protection',
        'description' => 'Record your copyright with U.S. Customs to seize counterfeit goods at the border.',
    ],
];

$copyrightTestimonials = [
    [
        'review' => 'Registering our software source code was smooth and simple. USA Trademark Expert handled our deposit files correctly and got our official registration certificate fast.',
        'name' => 'N. Vance',
        'designation' => 'SaaS Company Founder',
    ],
    [
        'review' => 'When a competitor ripped off our original graphic illustrations, having our federal copyright registered early allowed us to take immediate legal action and receive compensation.',
        'name' => 'E. Harper',
        'designation' => 'Illustrator & Digital Artist',
    ],
    [
        'review' => 'They made registering my manuscript completely stress-free. Clear instructions on deposit requirements and continuous updates until the certificate arrived.',
        'name' => 'G. Mercer',
        'designation' => 'Published Author',
    ],
];
?>

<section class="page-hero tm-registration">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <div class="breadcrumb-ms">
                    <a href="index.php">Home</a> / <a href="index.php#services">Services</a> / Copyright Registration
                </div>
                <span class="section-eyebrow">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3l7 3v5c0 4.5-3 8.3-7 10-4-1.7-7-5.5-7-10V6l7-3z" />
                        <path d="M9 12l2 2 4-4" />
                    </svg>
                    Copyright Registration
                </span>
                <h1>Federal Copyright Registration</h1>
                <p class="lede">Secure official ownership and legal protection for your creative works, software, and content.</p>
                <ul class="ticklist mt-3">
                    <li>Official Legal Record: Establish public proof of<br> ownership with the U.S. Copyright Office.</li>
                    <li>Litigation Eligibility: Unlock federal lawsuit rights<br> and statutory damages for infringement.</li>
                    <li>Deposit Copy Filing: Professional submission of<br> work descriptions and deposit copies.</li>
                </ul>
                <div class="hero-cta-row mt-4">
                    <a href="contact.php" class="btn btn-primary btn-lg btn-icon">Register Copyright Now
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="M13 6l6 6-6 6" />
                        </svg>
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-photo reveal in" style="aspect-ratio:16/13;">
                    <img src="assets/img/services/service-banner.webp" alt="Creative work prepared for copyright registration" loading="eager">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <h2 class="section-title">Why Secure Federal Copyright Registration?</h2>
            <p class="section-lede mx-auto">While copyright exists upon creation, federal registration provides essential legal enforcement power.</p>
        </div>
        <div class="row g-4">
            <?php foreach ($copyrightProcessCards as $index => $card): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card-ms reveal d<?= $index + 1 ?>">
                        <div class="card-ic">
                            <div class="howto-num">0<?= $index + 1 ?></div>
                        </div>
                        <h3><?= site_escape($card['title']) ?></h3>
                        <p class="mb-0"><?= site_escape($card['description']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section bg-soft">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 reveal">
                <h2 class="section-title">Protecting Original Works</h2>
                <p>From literary works, software code, and graphic designs to digital media, official copyright registration shields your creative output from unauthorized copying and distribution. It establishes an indisputable public record of ownership, deters potential infringers, and empowers you to legally enforce your rights and claim monetary damages.</p>
                <p><b>KEY INSIGHT:</b> Registering within 3 months of publication entitles you to up to $150k in statutory damages plus legal fee recovery.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="contact.php" class="btn btn-primary btn-icon">Protect Your Content
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="M13 6l6 6-6 6" />
                        </svg>
                    </a>
                    <a href="about.php" class="btn btn-outline-navy btn-lg">Learn More</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-photo mb-4 reveal" style="aspect-ratio:16/10;">
                    <img src="assets/img/services/extension.webp" alt="Original creative work protected by copyright registration" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

<?php render_component('packages', ['apply_link' => 'contact.php#contact-form']); ?>

<section class="section bg-soft">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <h2 class="section-title">Unregistered Creation vs. Federal Copyright Registration</h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card-ms h-100 reveal d1">
                    <h3>Unregistered Creation Rights</h3>
                    <ul class="mt-3">
                        <li>Applies automatically upon creation.</li>
                        <li>No federal lawsuit eligibility.</li>
                        <li>Lacks public proof and forfeits statutory damages.</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card-ms h-100 reveal d2">
                    <h3>Official Federal Registration</h3>
                    <p class="mb-0">Formal registration with the U.S. Copyright Office creates a legally recognized public record of ownership. It unlocks full federal court enforcement, empowers U.S. Customs to halt imported knockoffs, and serves as a powerful legal deterrent against unauthorized commercial copiers.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-eyebrow">Client testimonials</span>
            <h2 class="section-title">Maximum Legal Defense for Creative Works</h2>
        </div>
        <div class="row g-4">
            <?php foreach ($copyrightTestimonials as $index => $testimonial): ?>
                <?php $initials = implode('', array_map(static fn(string $part): string => strtoupper($part[0]), explode(' ', $testimonial['name']))); ?>
                <div class="col-md-6 col-lg-4">
                    <div class="tst-card reveal d<?= ($index % 3) + 1 ?>">
                        <div class="tst-stars">★★★★★</div>
                        <p><?= site_escape($testimonial['review']) ?></p>
                        <div class="tst-who"><span class="tst-avatar"><?= site_escape($initials) ?></span>
                            <div>
                                <div class="tst-name"><?= site_escape($testimonial['name']) ?></div>
                                <div class="tst-role"><?= site_escape($testimonial['designation']) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section bg-soft">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="text-center mb-5 reveal">
                    <span class="section-eyebrow">FAQ</span>
                    <h2 class="section-title">Frequently Asked Questions</h2>
                </div>
                <?php render_page_faq('copyright-registration'); ?>
            </div>
        </div>
    </div>
</section>