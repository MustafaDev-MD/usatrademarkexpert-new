<?php
declare(strict_types=1);

$section = $componentData['section'] ?? null;
if (!is_array($section) || !isset($section['title'], $section['steps']) || !is_array($section['steps'])) {
    return;
}
?>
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
                <?= site_escape($section['eyebrow'] ?? 'The process') ?>
            </span>
            <h2 class="section-title">
                <?= site_escape($section['title']) ?>
            </h2>
        </div>
        <div class="row g-4 steps">
            <div class="step-connector"></div>
            <?php foreach ($section['steps'] as $index => $step): ?>
                <?php if (!is_array($step) || !isset($step['title'], $step['description'])) { continue; } ?>
                <div class="col-md-6 col-lg-3">
                    <div class="step-card reveal d<?= ($index % 4) + 1 ?>">
                        <div class="step-num">
                            <?= site_escape($index + 1) ?>
                        </div>
                        <h4>
                            <?= site_escape($step['title']) ?>
                        </h4>
                        <p class="mb-0">
                            <?= site_escape($step['description']) ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
