<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

use function YOOtheme\App;
use YOOtheme\Metadata;

/** @var Metadata $metadata */
$metadata = app(Metadata::class);

$sitekey = $node->control->props['site_key'] ?? '';
$secretkey = $node->control->props['secret_key'] ?? '';

if (!$sitekey or !$secretkey) {
    return;
}

$lang = $node->control->props['language'] ?? '';
$theme = $node->control->props['theme'] ?? '';
$endpoint = $node->control->props['endpoint'] ?? '';

$el = $this->el('div');
$control = $this['ye-form']->controlFieldset($node->control->name, $node->control->props['label'] ?? '', true);
?>

<?= $el($props, $attrs) ?>
<?= $control() ?>

<div data-ye-form-captcha="frcaptcha"
    class="frc-captcha<?= $theme ? " $theme" : '' ?>"
    data-sitekey="<?= $sitekey ?>"
    data-start="none"
    data-lang="<?= $lang ?>"
    data-endpoint="<?= $endpoint ?>">
</div>

<?= $control->end() ?>
<?= $el->end() ?>
