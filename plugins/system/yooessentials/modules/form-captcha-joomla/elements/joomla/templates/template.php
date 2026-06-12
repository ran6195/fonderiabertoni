<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

use Joomla\CMS\Captcha\Captcha;

$plugin = trim((string) ($node->control->props['plugin'] ?? ''));

if ($plugin === '') {
    return;
}

try {
    $captcha = Captcha::getInstance($plugin);
} catch (Throwable) {
    return;
}

if ($captcha === null) {
    return;
}

$control = $this['ye-form']->controlFieldset(
    $node->control->name,
    $node->control->props['label'] ?? '',
    true
);

$captchaId = $node->control->props['id'] ?? $node->control->name;
$captchaHtml = (string) $captcha->display($node->control->name, $captchaId, '');
$el = $this->el('div');
?>

<?= $el($props, $attrs) ?>
<?= $control() ?>
<?= $captchaHtml ?>
<?= $control->end() ?>
<?= $el->end() ?>
