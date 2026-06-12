<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

$el = $this->el('fieldset', [
    'class' => ['uk-fieldset', 'uk-form-{layout}'],
]); ?>

<?= $el($props, $attrs) ?>

    <?php if ($props['caption']): ?>
    <legend class="uk-legend"><?= $props['caption'] ?></legend>
    <?php endif; ?>

    <?php echo $builder->render($children); ?>

<?= $el->end() ?>
