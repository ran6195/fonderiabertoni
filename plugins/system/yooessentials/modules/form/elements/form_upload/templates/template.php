<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

$el = $this->el('div');

$control = $this['ye-form']->control(
    $node->control->name,
    $node->control->props['label'],
    $node->control->props['required']
);

$layout = $node->props['layout'] ?? '';
?>

<?= $el($props, $attrs) ?>

    <?= $control() ?>
        <?= $this->render("{$__dir}/styles/{$layout}", ['node' => $node, 'props' => $props]) ?>
    <?= $control->end() ?>

<?= $el->end() ?>
