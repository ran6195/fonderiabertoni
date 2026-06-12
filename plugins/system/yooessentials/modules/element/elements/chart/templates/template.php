<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

$el = $this->el('div', [
    'data-width' => $node->props['chart_width'] ?? null,
    'data-height' => $node->props['chart_height'] ?? null,
    'uk-yooessentials-chart' => base64_encode(json_encode($node->config)),
]);

?>

<?= $el($props, $attrs) ?><?= $el->end() ?>

<?php if ($node->debug) : ?>
<pre class="uk-hidden">
    <?= json_encode($node->config, JSON_PRETTY_PRINT); ?>
</pre>
<?php endif; ?>
