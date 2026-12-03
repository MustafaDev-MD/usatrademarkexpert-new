<?php
declare(strict_types=1);

$groups = $componentData['groups'] ?? [];
if (!is_array($groups)) {
    return;
}
?>
<?php foreach ($groups as $groupIndex => $group): ?>
    <?php if (!is_array($group) || !isset($group['id'], $group['title'], $group['items']) || !is_array($group['items'])) { continue; } ?>
    <?php $groupId = 'faq-group-' . (int) $groupIndex; ?>
    <div id="<?= site_escape($group['id']) ?>" class="mb-5">
        <h2 class="section-title" style="font-size:1.6rem;">
            <?= site_escape($group['title']) ?>
        </h2>
        <?php render_component('faq-items', ['id' => $groupId, 'items' => $group['items']]); ?>
    </div>
<?php endforeach; ?>
