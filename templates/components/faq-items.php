<?php
declare(strict_types=1);

$faqId = $componentData['id'] ?? 'faq-accordion';
$items = $componentData['items'] ?? [];
$accordionClass = $componentData['accordion_class'] ?? 'accordion accordion-ms';
$openFirst = ($componentData['open_first'] ?? false) === true;
if (!is_string($faqId) || !is_array($items) || !is_string($accordionClass)) {
    return;
}
?>
<div class="<?= site_escape($accordionClass) ?>" id="<?= site_escape($faqId) ?>">
    <?php foreach ($items as $itemIndex => $item): ?>
        <?php if (!is_array($item) || !isset($item['question'], $item['answer_html'])) { continue; } ?>
        <?php $questionId = $faqId . '-item-' . (int) $itemIndex; ?>
        <?php $isOpen = $openFirst && $itemIndex === 0; ?>
        <div class="accordion-item">
            <h3 class="accordion-header">
                <button class="accordion-button<?= $isOpen ? '' : ' collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?= site_escape($questionId) ?>" aria-expanded="<?= $isOpen ? 'true' : 'false' ?>" aria-controls="<?= site_escape($questionId) ?>">
                    <?= site_escape($item['question']) ?>
                </button>
            </h3>
            <div id="<?= site_escape($questionId) ?>" class="accordion-collapse collapse<?= $isOpen ? ' show' : '' ?>" data-bs-parent="#<?= site_escape($faqId) ?>">
                <div class="accordion-body">
                    <?= $item['answer_html'] ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
